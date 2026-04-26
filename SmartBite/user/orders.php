<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user();

if (is_post()) {
    verify_csrf();
    $orderId = (int) ($_POST['order_id'] ?? 0);
    execute_query('UPDATE orders SET order_status = "Cancelled" WHERE id = ? AND user_id = ? AND order_status NOT IN ("Delivered", "Cancelled")', 'ii', [$orderId, (int) $user['id']]);
    execute_query('INSERT INTO delivery_tracking (order_id, status, current_location, updated_by) VALUES (?, "Cancelled", "Order cancelled by user", "Customer")', 'i', [$orderId]);
    add_notification((int) $user['id'], 'Order Cancelled', 'Order #' . $orderId . ' has been cancelled.');
    flash('success', 'Order updated successfully.');
    redirect_to('user/orders.php');
}

$orders = fetch_all(
    'SELECT o.*, r.name AS restaurant_name
     FROM orders o
     INNER JOIN restaurants r ON r.id = o.restaurant_id
     WHERE o.user_id = ?
     ORDER BY o.created_at DESC',
    'i',
    [(int) $user['id']]
);

$pageTitle = 'My Orders';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="badge-soft mb-2 d-inline-block">Order Management</span>
        <h1 class="section-title">Track current and past orders</h1>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($orders as $order): ?>
                <div class="col-lg-6">
                    <div class="order-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="mb-1">Order #<?= (int) $order['id'] ?></h5>
                                <small class="text-secondary"><?= h($order['restaurant_name']) ?> • <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></small>
                            </div>
                            <span class="order-status status-<?= h(status_class($order['order_status'])) ?>"><?= h($order['order_status']) ?></span>
                        </div>
                        <div class="progress smart-progress mb-3">
                            <div class="progress-bar" style="width: <?= order_progress($order['order_status']) ?>%"></div>
                        </div>
                        <div class="d-flex justify-content-between mb-2"><span>Total Paid</span><strong><?= money((float) $order['total_amount']) ?></strong></div>
                        <div class="d-flex justify-content-between mb-2"><span>Payment</span><strong><?= h($order['payment_status']) ?></strong></div>
                        <div class="d-flex justify-content-between mb-4"><span>Delivery To</span><strong><?= h($order['city']) ?></strong></div>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="<?= h(base_url('user/order_details.php?id=' . (int) $order['id'])) ?>" class="btn btn-brand btn-sm">View Details</a>
                            <a href="<?= h(base_url('user/receipt.php?id=' . (int) $order['id'])) ?>" class="btn btn-soft btn-sm">Download Receipt</a>
                            <?php if (!in_array($order['order_status'], ['Delivered', 'Cancelled'], true)): ?>
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                    <button class="btn btn-outline-danger btn-sm">Cancel Order</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
