<?php
require_once __DIR__ . '/includes/functions.php';

$restaurantId = (int) ($_GET['restaurant'] ?? 0);
$restaurant = fetch_one('SELECT * FROM restaurants WHERE id = ? LIMIT 1', 'i', [$restaurantId]);

if (!$restaurant) {
    flash('error', 'Restaurant not found.');
    redirect_to('restaurants.php');
}

if (is_post()) {
    require_login();
    verify_csrf();

    $action = $_POST['action'] ?? '';
    $menuItemId = (int) ($_POST['menu_item_id'] ?? 0);
    $userId = (int) current_user()['id'];

    if ($action === 'add_cart') {
        $existingRestaurant = fetch_one(
            'SELECT m.restaurant_id
             FROM cart c
             INNER JOIN menu_items m ON m.id = c.menu_item_id
             WHERE c.user_id = ?
             LIMIT 1',
            'i',
            [$userId]
        );
        $selectedItem = fetch_one('SELECT restaurant_id FROM menu_items WHERE id = ? LIMIT 1', 'i', [$menuItemId]);

        if ($existingRestaurant && $selectedItem && (int) $existingRestaurant['restaurant_id'] !== (int) $selectedItem['restaurant_id']) {
            flash('error', 'Your cart already contains items from another restaurant. Please complete or clear that cart first.');
            redirect_to('menu.php?restaurant=' . $restaurantId);
        }

        $existing = fetch_one('SELECT id, quantity FROM cart WHERE user_id = ? AND menu_item_id = ? LIMIT 1', 'ii', [$userId, $menuItemId]);
        if ($existing) {
            execute_query('UPDATE cart SET quantity = quantity + 1, updated_at = NOW() WHERE id = ?', 'i', [(int) $existing['id']]);
        } else {
            execute_query('INSERT INTO cart (user_id, menu_item_id, quantity) VALUES (?, ?, 1)', 'ii', [$userId, $menuItemId]);
        }
        flash('success', 'Item added to cart.');
        redirect_to('menu.php?restaurant=' . $restaurantId);
    }

    if ($action === 'wishlist') {
        $wish = fetch_one('SELECT id FROM wishlist WHERE user_id = ? AND menu_item_id = ? LIMIT 1', 'ii', [$userId, $menuItemId]);
        if ($wish) {
            execute_query('DELETE FROM wishlist WHERE id = ?', 'i', [(int) $wish['id']]);
            flash('success', 'Removed from wishlist.');
        } else {
            execute_query('INSERT INTO wishlist (user_id, menu_item_id) VALUES (?, ?)', 'ii', [$userId, $menuItemId]);
            flash('success', 'Added to wishlist.');
        }
        redirect_to('menu.php?restaurant=' . $restaurantId);
    }

    if ($action === 'review') {
        $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
        $comment = trim($_POST['comment'] ?? '');
        execute_query(
            'INSERT INTO reviews (user_id, restaurant_id, menu_item_id, rating, comment) VALUES (?, ?, ?, ?, ?)',
            'iiiis',
            [$userId, $restaurantId, $menuItemId, $rating, $comment]
        );
        flash('success', 'Thanks for sharing your review.');
        redirect_to('menu.php?restaurant=' . $restaurantId);
    }
}

$pageTitle = $restaurant['name'] . ' Menu';
require_once __DIR__ . '/includes/header.php';

$categoryId = isset($_GET['category']) && $_GET['category'] !== '' ? (int) $_GET['category'] : null;
$maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float) $_GET['max_price'] : null;
$items = get_menu_items($restaurantId, $categoryId, $maxPrice);
$wishlistIds = [];
if ($user = current_user()) {
    foreach (fetch_all('SELECT menu_item_id FROM wishlist WHERE user_id = ?', 'i', [(int) $user['id']]) as $row) {
        $wishlistIds[] = (int) $row['menu_item_id'];
    }
}
?>
<section class="page-banner">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="badge-soft mb-2 d-inline-block"><?= h($restaurant['cuisine_type']) ?></span>
                <h1 class="section-title"><?= h($restaurant['name']) ?></h1>
                <p class="text-secondary"><?= h($restaurant['description']) ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <span class="chip"><i class="bi bi-geo-alt"></i> <?= h($restaurant['location']) ?></span>
                    <span class="chip"><i class="bi bi-clock-history"></i> <?= h($restaurant['delivery_time']) ?> mins</span>
                    <span class="chip"><i class="bi bi-star-fill"></i> <?= number_format((float) $restaurant['rating'], 1) ?></span>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="<?= h($restaurant['image']) ?>" alt="<?= h($restaurant['name']) ?>" class="img-fluid rounded-4 shadow">
            </div>
        </div>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="glass-card p-4 mb-4">
            <form class="row g-3" method="get">
                <input type="hidden" name="restaurant" value="<?= $restaurantId ?>">
                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category">
                        <option value="">All categories</option>
                        <?php foreach (get_categories() as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>><?= h($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Max Price</label>
                    <input type="number" class="form-control" step="0.01" name="max_price" value="<?= h((string) $maxPrice) ?>" placeholder="e.g. 300">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-brand w-100">Filter Menu</button>
                </div>
            </form>
        </div>
        <div class="row g-4">
            <?php foreach ($items as $item): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="food-card h-100">
                        <img src="<?= h($item['image']) ?>" class="card-image" alt="<?= h($item['name']) ?>">
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="badge-soft mb-2 d-inline-block"><?= h($item['category_name']) ?></span>
                                    <h5><?= h($item['name']) ?></h5>
                                </div>
                                <strong><?= money((float) $item['price']) ?></strong>
                            </div>
                            <p class="text-secondary"><?= h($item['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small><?= number_format((float) $item['avg_rating'], 1) ?> <i class="bi bi-star-fill text-warning"></i> (<?= (int) $item['review_count'] ?> reviews)</small>
                                <button class="btn btn-sm btn-soft" data-bs-toggle="modal" data-bs-target="#itemModal<?= (int) $item['id'] ?>">Details</button>
                            </div>
                            <div class="d-flex gap-2">
                                <form method="post" class="flex-fill">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="add_cart">
                                    <input type="hidden" name="menu_item_id" value="<?= (int) $item['id'] ?>">
                                    <button class="btn btn-brand w-100">Add to Cart</button>
                                </form>
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="wishlist">
                                    <input type="hidden" name="menu_item_id" value="<?= (int) $item['id'] ?>">
                                    <button class="btn btn-soft"><i class="bi <?= in_array((int) $item['id'], $wishlistIds, true) ? 'bi-heart-fill text-danger' : 'bi-heart' ?>"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="itemModal<?= (int) $item['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4">
                            <div class="modal-body p-0">
                                <div class="row g-0">
                                    <div class="col-lg-5">
                                        <img src="<?= h($item['image']) ?>" class="img-fluid h-100 w-100 rounded-start-4" style="object-fit: cover;" alt="<?= h($item['name']) ?>">
                                    </div>
                                    <div class="col-lg-7 p-4">
                                        <h4><?= h($item['name']) ?></h4>
                                        <p class="text-secondary"><?= h($item['description']) ?></p>
                                        <p><strong><?= money((float) $item['price']) ?></strong></p>
                                        <form method="post" class="row g-3">
                                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="review">
                                            <input type="hidden" name="menu_item_id" value="<?= (int) $item['id'] ?>">
                                            <div class="col-md-4">
                                                <label class="form-label">Rating</label>
                                                <select name="rating" class="form-select">
                                                    <option value="5">5</option>
                                                    <option value="4">4</option>
                                                    <option value="3">3</option>
                                                    <option value="2">2</option>
                                                    <option value="1">1</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Review</label>
                                                <textarea class="form-control" name="comment" rows="3" placeholder="Share your experience"></textarea>
                                            </div>
                                            <div class="col-12 d-flex justify-content-between">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                                                <button class="btn btn-brand">Submit Review</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
