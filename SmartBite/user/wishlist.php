<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user();
$items = fetch_all(
    'SELECT w.id, m.*, r.name AS restaurant_name
     FROM wishlist w
     INNER JOIN menu_items m ON m.id = w.menu_item_id
     INNER JOIN restaurants r ON r.id = m.restaurant_id
     WHERE w.user_id = ?
     ORDER BY w.created_at DESC',
    'i',
    [(int) $user['id']]
);

$pageTitle = 'Wishlist';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <span class="badge-soft mb-2 d-inline-block">Favorites</span>
        <h1 class="section-title">Saved dishes for your next order</h1>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($items as $item): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="food-card h-100">
                        <img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>" class="card-image">
                        <div class="p-4">
                            <h5><?= h($item['name']) ?></h5>
                            <p class="text-secondary"><?= h($item['restaurant_name']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <strong><?= money((float) $item['price']) ?></strong>
                                <a href="<?= h(base_url('menu.php?restaurant=' . (int) $item['restaurant_id'])) ?>" class="btn btn-brand btn-sm">Order Again</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

