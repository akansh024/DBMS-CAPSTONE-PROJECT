<?php
require_once __DIR__ . '/includes.php';

$deliveries = fetch_all(
    'SELECT dt.*, o.user_id, u.full_name
     FROM delivery_tracking dt
     INNER JOIN orders o ON o.id = dt.order_id
     INNER JOIN users u ON u.id = o.user_id
     ORDER BY dt.updated_at DESC'
);

admin_header('Delivery Tracking', 'delivery');
?>
<h1 class="section-title mb-4">Delivery Tracking</h1>
<div class="table-card p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Location</th><th>Updated By</th><th>Updated At</th></tr></thead>
            <tbody>
            <?php foreach ($deliveries as $delivery): ?>
                <tr>
                    <td>#<?= (int) $delivery['order_id'] ?></td>
                    <td><?= h($delivery['full_name']) ?></td>
                    <td><span class="order-status status-<?= h(status_class($delivery['status'])) ?>"><?= h($delivery['status']) ?></span></td>
                    <td><?= h($delivery['current_location']) ?></td>
                    <td><?= h($delivery['updated_by']) ?></td>
                    <td><?= date('d M Y, h:i A', strtotime($delivery['updated_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php admin_footer(); ?>
