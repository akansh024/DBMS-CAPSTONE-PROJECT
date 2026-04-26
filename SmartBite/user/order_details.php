<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user();
$orderId = (int) ($_GET['id'] ?? 0);
$order = fetch_one(
    'SELECT o.*, r.name AS restaurant_name, r.image AS restaurant_image
     FROM orders o
     INNER JOIN restaurants r ON r.id = o.restaurant_id
     WHERE o.id = ? AND o.user_id = ?
     LIMIT 1',
    'ii',
    [$orderId, (int) $user['id']]
);

if (!$order) {
    flash('error', 'Order not found.');
    redirect_to('user/orders.php');
}

$items = fetch_all(
    'SELECT oi.*, m.name
     FROM order_items oi
     INNER JOIN menu_items m ON m.id = oi.menu_item_id
     WHERE oi.order_id = ?',
    'i',
    [$orderId]
);
$tracking = fetch_all('SELECT * FROM delivery_tracking WHERE order_id = ? ORDER BY updated_at DESC', 'i', [$orderId]);
$payment = fetch_one('SELECT * FROM payments WHERE order_id = ? LIMIT 1', 'i', [$orderId]);

$pageTitle = 'Order Details';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="badge-soft mb-2 d-inline-block">Live Tracking</span>
        <h1 class="section-title">Order #<?= (int) $order['id'] ?> from <?= h($order['restaurant_name']) ?></h1>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="order-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="order-status status-<?= h(status_class($order['order_status'])) ?>"><?= h($order['order_status']) ?></span>
                        <strong><?= money((float) $order['total_amount']) ?></strong>
                    </div>
                    <div class="progress smart-progress mb-4">
                        <div class="progress-bar" style="width: <?= order_progress($order['order_status']) ?>%"></div>
                    </div>
                    <h5>Ordered Items</h5>
                    <?php foreach ($items as $item): ?>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span><?= h($item['name']) ?> x <?= (int) $item['quantity'] ?></span>
                            <strong><?= money((float) $item['total_price']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <div class="row g-3 mt-3">
                        <div class="col-md-6"><div class="glass-card p-3 h-100"><small class="text-secondary d-block">Payment Method</small><strong><?= h($payment['payment_method'] ?? 'N/A') ?></strong></div></div>
                        <div class="col-md-6"><div class="glass-card p-3 h-100"><small class="text-secondary d-block">Payment Status</small><strong><?= h($payment['payment_status'] ?? 'N/A') ?></strong></div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="order-card p-4 mb-4">
                    <h5 class="mb-3">Tracking Timeline</h5>
                    <?php foreach ($tracking as $step): ?>
                        <div class="notification-item p-3 mb-3 rounded-4 bg-body-tertiary">
                            <strong><?= h($step['status']) ?></strong>
                            <div class="text-secondary small"><?= h($step['current_location']) ?></div>
                            <small class="text-secondary"><?= date('d M Y, h:i A', strtotime($step['updated_at'])) ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-card p-4">
                    <h5 class="mb-3">Delivery Address</h5>
                    <p class="mb-1"><?= h($order['delivery_address']) ?></p>
                    <p class="mb-0 text-secondary"><?= h($order['city']) ?> - <?= h($order['postal_code']) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
