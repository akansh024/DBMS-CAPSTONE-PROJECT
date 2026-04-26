<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user();
$payments = fetch_all(
    'SELECT p.*, o.id AS order_id
     FROM payments p
     INNER JOIN orders o ON o.id = p.order_id
     WHERE o.user_id = ?
     ORDER BY p.created_at DESC',
    'i',
    [(int) $user['id']]
);

$pageTitle = 'Payment History';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="badge-soft mb-2 d-inline-block">Payment Module</span>
        <h1 class="section-title">Payment history and transaction status</h1>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="table-card p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Order</th><th>Method</th><th>Reference</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td>#<?= (int) $payment['order_id'] ?></td>
                            <td><?= h($payment['payment_method']) ?></td>
                            <td><?= h($payment['transaction_reference']) ?></td>
                            <td><?= money((float) $payment['amount']) ?></td>
                            <td><?= h($payment['payment_status']) ?></td>
                            <td><?= date('d M Y, h:i A', strtotime($payment['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
