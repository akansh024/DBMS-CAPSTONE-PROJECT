<?php
require_once __DIR__ . '/includes.php';

$summary = [
    'users' => fetch_one('SELECT COUNT(*) AS total FROM users'),
    'restaurants' => fetch_one('SELECT COUNT(*) AS total FROM restaurants'),
    'orders' => fetch_one('SELECT COUNT(*) AS total FROM orders'),
    'revenue' => fetch_one('SELECT COALESCE(SUM(total_amount), 0) AS total FROM orders WHERE order_status <> "Cancelled"'),
];
$recentOrders = fetch_all(
    'SELECT o.id, o.order_status, o.total_amount, o.created_at, u.full_name, r.name AS restaurant_name
     FROM orders o
     INNER JOIN users u ON u.id = o.user_id
     INNER JOIN restaurants r ON r.id = o.restaurant_id
     ORDER BY o.created_at DESC
     LIMIT 8'
);
$topFoods = fetch_all('SELECT * FROM vw_top_food_analysis LIMIT 5');

admin_header('Dashboard', 'dashboard');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="badge-soft mb-2 d-inline-block">Admin Dashboard</span>
        <h1 class="section-title">Platform analytics and control</h1>
    </div>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3"><div class="metric-card p-4"><small class="text-secondary">Users</small><h3><?= (int) $summary['users']['total'] ?></h3></div></div>
    <div class="col-md-6 col-xl-3"><div class="metric-card p-4"><small class="text-secondary">Restaurants</small><h3><?= (int) $summary['restaurants']['total'] ?></h3></div></div>
    <div class="col-md-6 col-xl-3"><div class="metric-card p-4"><small class="text-secondary">Orders</small><h3><?= (int) $summary['orders']['total'] ?></h3></div></div>
    <div class="col-md-6 col-xl-3"><div class="metric-card p-4"><small class="text-secondary">Revenue</small><h3><?= money((float) $summary['revenue']['total']) ?></h3></div></div>
</div>
<div class="row g-4">
    <div class="col-xl-8">
        <div class="table-card p-4">
            <h4 class="mb-3">Recent Orders</h4>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>ID</th><th>Customer</th><th>Restaurant</th><th>Status</th><th>Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>#<?= (int) $order['id'] ?></td>
                            <td><?= h($order['full_name']) ?></td>
                            <td><?= h($order['restaurant_name']) ?></td>
                            <td><span class="order-status status-<?= h(status_class($order['order_status'])) ?>"><?= h($order['order_status']) ?></span></td>
                            <td><?= money((float) $order['total_amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="table-card p-4">
            <h4 class="mb-3">Most Ordered Food</h4>
            <?php foreach ($topFoods as $food): ?>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <div>
                        <strong><?= h($food['food_name']) ?></strong>
                        <div class="text-secondary small"><?= h($food['restaurant_name']) ?></div>
                    </div>
                    <span><?= (int) $food['times_ordered'] ?> orders</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php admin_footer(); ?>
