<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user();
$notifications = fetch_all('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC', 'i', [(int) $user['id']]);

$pageTitle = 'Notifications';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="badge-soft mb-2 d-inline-block">Notifications</span>
        <h1 class="section-title">Updates across orders, rewards, and account activity</h1>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <?php foreach ($notifications as $notification): ?>
            <div class="order-card p-4 mb-3 notification-item">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="mb-1"><?= h($notification['title']) ?></h5>
                        <p class="text-secondary mb-1"><?= h($notification['message']) ?></p>
                        <small class="text-secondary"><?= date('d M Y, h:i A', strtotime($notification['created_at'])) ?></small>
                    </div>
                    <?php if (!(int) $notification['is_read']): ?><span class="badge text-bg-danger">New</span><?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
