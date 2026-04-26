<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user();
$orderId = (int) ($_GET['id'] ?? 0);
$order = fetch_one(
    'SELECT o.*, r.name AS restaurant_name, p.payment_method, p.transaction_reference
     FROM orders o
     INNER JOIN restaurants r ON r.id = o.restaurant_id
     LEFT JOIN payments p ON p.order_id = o.id
     WHERE o.id = ? AND o.user_id = ?
     LIMIT 1',
    'ii',
    [$orderId, (int) $user['id']]
);
$items = fetch_all('SELECT oi.*, m.name FROM order_items oi INNER JOIN menu_items m ON m.id = oi.menu_item_id WHERE oi.order_id = ?', 'i', [$orderId]);

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #<?= (int) $orderId ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; color: #1a1a1a; }
        .box { border: 1px solid #ddd; padding: 24px; border-radius: 16px; max-width: 820px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        .right { text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <div class="box">
        <h2>SmartBite Receipt</h2>
        <p><strong>Order #<?= (int) $order['id'] ?></strong><br><?= h($order['restaurant_name']) ?><br><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
        <p><strong>Customer:</strong> <?= h($user['full_name']) ?><br><strong>Delivery Address:</strong> <?= h($order['delivery_address']) ?>, <?= h($order['city']) ?> - <?= h($order['postal_code']) ?></p>
        <p><strong>Payment:</strong> <?= h($order['payment_method'] ?? 'N/A') ?> | <strong>Reference:</strong> <?= h($order['transaction_reference'] ?? 'N/A') ?></p>
        <table>
            <thead><tr><th>Item</th><th>Qty</th><th class="right">Total</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr><td><?= h($item['name']) ?></td><td><?= (int) $item['quantity'] ?></td><td class="right"><?= money((float) $item['total_price']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p class="right"><strong>Grand Total: <?= money((float) $order['total_amount']) ?></strong></p>
    </div>
</body>
</html>

