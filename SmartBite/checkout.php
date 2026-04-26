<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();
$coupon = !empty($_SESSION['coupon_code']) ? find_coupon($_SESSION['coupon_code']) : null;
$totals = cart_totals((int) $user['id'], $coupon);

if (!$totals['items']) {
    flash('error', 'Your cart is empty.');
    redirect_to('cart.php');
}

if (is_post()) {
    verify_csrf();

    global $mysqli;
    $address = trim($_POST['delivery_address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $postalCode = trim($_POST['postal_code'] ?? '');
    $paymentMethod = $_POST['payment_method'] ?? 'Cash on Delivery';
    $paymentStatus = $paymentMethod === 'Cash on Delivery' ? 'Pending' : 'Paid';

    if (!$address || !$city || !$postalCode) {
        flash('error', 'Please complete the delivery form.');
        redirect_to('checkout.php');
    }

    $mysqli->begin_transaction();
    try {
        $restaurantId = (int) $totals['items'][0]['menu_item_id'];
        $restaurantRow = fetch_one(
            'SELECT m.restaurant_id FROM menu_items m WHERE m.id = ? LIMIT 1',
            'i',
            [$restaurantId]
        );
        $actualRestaurantId = (int) ($restaurantRow['restaurant_id'] ?? 0);

        $stmt = $mysqli->prepare(
            'INSERT INTO orders (user_id, restaurant_id, coupon_id, subtotal, discount_amount, tax_amount, delivery_fee, total_amount, delivery_address, city, postal_code, order_status, payment_status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "Preparing", ?)'
        );
        $couponId = $coupon['id'] ?? null;
        $stmt->bind_param(
            'iiidddddssss',
            $user['id'],
            $actualRestaurantId,
            $couponId,
            $totals['subtotal'],
            $totals['discount'],
            $totals['tax'],
            $totals['delivery'],
            $totals['total'],
            $address,
            $city,
            $postalCode,
            $paymentStatus
        );
        $stmt->execute();
        $orderId = $stmt->insert_id;
        $stmt->close();

        foreach ($totals['items'] as $item) {
            $lineTotal = (float) $item['price'] * (int) $item['quantity'];
            execute_query(
                'INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?)',
                'iiidd',
                [$orderId, (int) $item['menu_item_id'], (int) $item['quantity'], (float) $item['price'], $lineTotal]
            );
        }

        execute_query(
            'INSERT INTO payments (order_id, payment_method, transaction_reference, payment_status, amount) VALUES (?, ?, ?, ?, ?)',
            'isssd',
            [$orderId, $paymentMethod, 'TXN' . str_pad((string) $orderId, 6, '0', STR_PAD_LEFT), $paymentStatus, $totals['total']]
        );

        execute_query(
            'INSERT INTO delivery_tracking (order_id, status, current_location, updated_by) VALUES (?, "Preparing", "Kitchen Queue", "System")',
            'i',
            [$orderId]
        );

        execute_query('UPDATE users SET loyalty_points = loyalty_points + ? WHERE id = ?', 'ii', [max(10, (int) floor($totals['total'] / 20)), (int) $user['id']]);
        execute_query('DELETE FROM cart WHERE user_id = ?', 'i', [(int) $user['id']]);

        add_notification((int) $user['id'], 'Order Placed', 'Your order #' . $orderId . ' has been placed successfully.');

        $mysqli->commit();
        unset($_SESSION['coupon_code']);
        flash('success', 'Order placed successfully.');
        redirect_to('user/order_details.php?id=' . $orderId);
    } catch (Throwable $exception) {
        $mysqli->rollback();
        flash('error', 'Unable to place order. Please try again.');
        redirect_to('checkout.php');
    }
}

$pageTitle = 'Checkout';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="badge-soft mb-2 d-inline-block">Checkout System</span>
        <h1 class="section-title">Secure your order and payment</h1>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="checkout-panel p-4">
                    <form method="post" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <div class="col-12">
                            <label class="form-label">Delivery Address</label>
                            <textarea name="delivery_address" class="form-control" rows="4" required><?= h($user['address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="<?= h($user['city'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Postal Code</label>
                            <input type="text" name="postal_code" class="form-control" value="<?= h($user['postal_code'] ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Payment Method</label>
                            <div class="row g-3">
                                <?php foreach (['Cash on Delivery', 'UPI', 'Card'] as $method): ?>
                                    <div class="col-md-4">
                                        <label class="glass-card p-3 d-block h-100">
                                            <input type="radio" name="payment_method" value="<?= h($method) ?>" class="form-check-input me-2" <?= $method === 'Cash on Delivery' ? 'checked' : '' ?>>
                                            <strong><?= h($method) ?></strong>
                                            <small class="d-block text-secondary"><?= $method === 'UPI' ? 'Scan & pay UI ready' : ($method === 'Card' ? 'Card payment UI ready' : 'Pay at doorstep') ?></small>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12 d-grid mt-4">
                            <button class="btn btn-brand btn-lg">Place Order</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="checkout-panel p-4">
                    <h4>Order Summary</h4>
                    <?php foreach ($totals['items'] as $item): ?>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <div>
                                <strong><?= h($item['name']) ?></strong>
                                <div class="text-secondary small">Qty: <?= (int) $item['quantity'] ?></div>
                            </div>
                            <span><?= money((float) $item['price'] * (int) $item['quantity']) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between mt-3"><span>Subtotal</span><strong><?= money($totals['subtotal']) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Discount</span><strong>- <?= money($totals['discount']) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Tax</span><strong><?= money($totals['tax']) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Delivery</span><strong><?= money($totals['delivery']) ?></strong></div>
                    <hr>
                    <div class="d-flex justify-content-between"><h5>Total</h5><h5><?= money($totals['total']) ?></h5></div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
