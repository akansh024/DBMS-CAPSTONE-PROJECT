<?php
require_once __DIR__ . '/includes.php';

if (is_post()) {
    verify_csrf();
    execute_query('UPDATE payments SET payment_status = ? WHERE id = ?', 'si', [$_POST['payment_status'] ?? 'Paid', (int) ($_POST['payment_id'] ?? 0)]);
    flash('success', 'Payment status updated.');
    redirect_to('admin/payments.php');
}

$payments = fetch_all(
    'SELECT p.*, o.id AS order_id, u.full_name
     FROM payments p
     INNER JOIN orders o ON o.id = p.order_id
     INNER JOIN users u ON u.id = o.user_id
     ORDER BY p.created_at DESC'
);

admin_header('Manage Payments', 'payments');
?>
<h1 class="section-title mb-4">Manage Payments</h1>
<div class="table-card p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Order</th><th>Customer</th><th>Method</th><th>Reference</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($payments as $payment): ?>
                <tr>
                    <td>#<?= (int) $payment['order_id'] ?></td>
                    <td><?= h($payment['full_name']) ?></td>
                    <td><?= h($payment['payment_method']) ?></td>
                    <td><?= h($payment['transaction_reference']) ?></td>
                    <td><?= money((float) $payment['amount']) ?></td>
                    <td>
                        <form method="post" class="d-flex gap-2">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="payment_id" value="<?= (int) $payment['id'] ?>">
                            <select name="payment_status" class="form-select form-select-sm">
                                <?php foreach (['Pending', 'Paid', 'Failed', 'Refunded'] as $status): ?>
                                    <option value="<?= h($status) ?>" <?= $payment['payment_status'] === $status ? 'selected' : '' ?>><?= h($status) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-brand btn-sm">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php admin_footer(); ?>

