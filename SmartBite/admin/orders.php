<?php
require_once __DIR__ . '/includes.php';

if (is_post()) {
    verify_csrf();
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $status = $_POST['order_status'] ?? 'Preparing';
    execute_query('UPDATE orders SET order_status = ? WHERE id = ?', 'si', [$status, $orderId]);
    execute_query('INSERT INTO delivery_tracking (order_id, status, current_location, updated_by) VALUES (?, ?, ?, "Admin")', 'iss', [$orderId, $status, trim($_POST['current_location'] ?? 'Operations Desk')]);
    flash('success', 'Order status updated.');
    redirect_to('admin/orders.php');
}

$orders = fetch_all(
    'SELECT o.*, u.full_name, r.name AS restaurant_name
     FROM orders o
     INNER JOIN users u ON u.id = o.user_id
     INNER JOIN restaurants r ON r.id = o.restaurant_id
     ORDER BY o.created_at DESC'
);

admin_header('Manage Orders', 'orders');
?>
<h1 class="section-title mb-4">Manage Orders</h1>
<div class="table-card p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>ID</th><th>Customer</th><th>Restaurant</th><th>Total</th><th>Status</th><th>Update</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= (int) $order['id'] ?></td>
                    <td><?= h($order['full_name']) ?></td>
                    <td><?= h($order['restaurant_name']) ?></td>
                    <td><?= money((float) $order['total_amount']) ?></td>
                    <td><span class="order-status status-<?= h(status_class($order['order_status'])) ?>"><?= h($order['order_status']) ?></span></td>
                    <td>
                        <form method="post" class="row g-2">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                            <div class="col-5">
                                <select name="order_status" class="form-select form-select-sm">
                                    <?php foreach (['Preparing', 'Cooking', 'Out for Delivery', 'Delivered', 'Cancelled'] as $status): ?>
                                        <option value="<?= h($status) ?>" <?= $order['order_status'] === $status ? 'selected' : '' ?>><?= h($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-4"><input type="text" class="form-control form-control-sm" name="current_location" placeholder="Location"></div>
                            <div class="col-3"><button class="btn btn-brand btn-sm w-100">Save</button></div>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php admin_footer(); ?>
