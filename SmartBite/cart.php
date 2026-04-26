<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();
$coupon = null;

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $cartId = (int) ($_POST['cart_id'] ?? 0);

    if ($action === 'update_quantity') {
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
        execute_query('UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ? AND user_id = ?', 'iii', [$quantity, $cartId, (int) $user['id']]);
        flash('success', 'Cart updated.');
        redirect_to('cart.php');
    }

    if ($action === 'remove') {
        execute_query('DELETE FROM cart WHERE id = ? AND user_id = ?', 'ii', [$cartId, (int) $user['id']]);
        flash('success', 'Item removed from cart.');
        redirect_to('cart.php');
    }

    if ($action === 'coupon') {
        $coupon = find_coupon($_POST['coupon_code'] ?? '');
        if ($coupon) {
            $_SESSION['coupon_code'] = $coupon['code'];
            flash('success', 'Coupon applied successfully.');
        } else {
            unset($_SESSION['coupon_code']);
            flash('error', 'Invalid or expired coupon.');
        }
        redirect_to('cart.php');
    }
}

if (!empty($_SESSION['coupon_code'])) {
    $coupon = find_coupon($_SESSION['coupon_code']);
}

$totals = cart_totals((int) $user['id'], $coupon);
$pageTitle = 'My Cart';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="badge-soft mb-2 d-inline-block">Cart System</span>
        <h1 class="section-title">Review your selected dishes</h1>
        <p class="text-secondary">Quantities are stored in MySQL for persistence across sessions.</p>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <?php if (!$totals['items']): ?>
                    <div class="glass-card p-5 text-center">
                        <h4>Your cart is empty</h4>
                        <p class="text-secondary">Browse restaurants and add your favorite dishes.</p>
                        <a href="<?= h(base_url('restaurants.php')) ?>" class="btn btn-brand">Explore Restaurants</a>
                    </div>
                <?php endif; ?>
                <?php foreach ($totals['items'] as $item): ?>
                    <div class="cart-card p-4 mb-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-2">
                                <img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>" class="img-fluid rounded-4">
                            </div>
                            <div class="col-md-4">
                                <h5 class="mb-1"><?= h($item['name']) ?></h5>
                                <small class="text-secondary"><?= h($item['restaurant_name']) ?></small>
                            </div>
                            <div class="col-md-3">
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="update_quantity">
                                    <input type="hidden" name="cart_id" value="<?= (int) $item['id'] ?>">
                                    <input type="number" min="1" name="quantity" class="form-control" value="<?= (int) $item['quantity'] ?>" data-quantity-target>
                                </form>
                            </div>
                            <div class="col-md-2">
                                <strong><?= money((float) $item['price'] * (int) $item['quantity']) ?></strong>
                            </div>
                            <div class="col-md-1 text-end">
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="cart_id" value="<?= (int) $item['id'] ?>">
                                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-4">
                <div class="checkout-panel p-4 sticky-top" style="top: 110px;">
                    <h4>Order Summary</h4>
                    <form method="post" class="my-3">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="action" value="coupon">
                        <label class="form-label">Coupon Code</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="coupon_code" value="<?= h($_SESSION['coupon_code'] ?? '') ?>" placeholder="SMART50">
                            <button class="btn btn-soft">Apply</button>
                        </div>
                    </form>
                    <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong><?= money($totals['subtotal']) ?></strong></div>
                    <div class="d-flex justify-content-between mb-2"><span>Discount</span><strong>- <?= money($totals['discount']) ?></strong></div>
                    <div class="d-flex justify-content-between mb-2"><span>Tax</span><strong><?= money($totals['tax']) ?></strong></div>
                    <div class="d-flex justify-content-between mb-3"><span>Delivery Fee</span><strong><?= money($totals['delivery']) ?></strong></div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4"><h5>Total</h5><h5><?= money($totals['total']) ?></h5></div>
                    <a href="<?= h(base_url('checkout.php')) ?>" class="btn btn-brand w-100 <?= !$totals['items'] ? 'disabled' : '' ?>">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

