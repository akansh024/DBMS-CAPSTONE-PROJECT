<?php
require_once __DIR__ . '/includes.php';

$revenueByRestaurant = fetch_all('SELECT restaurant_name, total_revenue, total_orders FROM vw_restaurant_revenue ORDER BY total_revenue DESC');
$paymentSummary = fetch_all('SELECT payment_status, COUNT(*) AS total, SUM(amount) AS amount FROM payments GROUP BY payment_status');

admin_header('Reports & Analytics', 'reports');
?>
<h1 class="section-title mb-4">Reports & Analytics</h1>
<div class="row g-4">
    <div class="col-xl-7">
        <div class="table-card p-4">
            <h4 class="mb-3">Revenue Summary by Restaurant</h4>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Restaurant</th><th>Orders</th><th>Revenue</th></tr></thead>
                    <tbody>
                    <?php foreach ($revenueByRestaurant as $report): ?>
                        <tr>
                            <td><?= h($report['restaurant_name']) ?></td>
                            <td><?= (int) $report['total_orders'] ?></td>
                            <td><?= money((float) $report['total_revenue']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="table-card p-4">
            <h4 class="mb-3">Payment Status Mix</h4>
            <?php foreach ($paymentSummary as $item): ?>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span><?= h($item['payment_status']) ?></span>
                    <strong><?= (int) $item['total'] ?> payments • <?= money((float) $item['amount']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php admin_footer(); ?>
