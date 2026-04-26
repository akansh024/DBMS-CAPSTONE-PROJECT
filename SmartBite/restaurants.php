<?php
require_once __DIR__ . '/includes/header.php';

$search = trim($_GET['search'] ?? '');
$categoryId = isset($_GET['category']) && $_GET['category'] !== '' ? (int) $_GET['category'] : null;
$restaurants = get_restaurants($search ?: null, $categoryId);
?>
<section class="page-banner">
    <div class="container">
        <span class="badge-soft mb-2 d-inline-block">Restaurant Discovery</span>
        <h1 class="section-title">Find the perfect kitchen for every craving</h1>
        <p class="text-secondary">Filter by cuisine, location, category, and featured menu strength.</p>
        <div class="glass-card p-4 mt-4">
            <form class="row g-3" method="get">
                <div class="col-lg-6">
                    <input type="text" class="form-control form-control-lg" name="search" value="<?= h($search) ?>" placeholder="Search restaurants or cuisines">
                </div>
                <div class="col-md-4 col-lg-3">
                    <select class="form-select form-select-lg" name="category">
                        <option value="">All categories</option>
                        <?php foreach (get_categories() as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>><?= h($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 col-lg-3">
                    <button class="btn btn-brand btn-lg w-100">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>
</section>
<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($restaurants as $restaurant): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="restaurant-card h-100">
                        <img src="<?= h($restaurant['image']) ?>" class="card-image" alt="<?= h($restaurant['name']) ?>">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <h5><?= h($restaurant['name']) ?></h5>
                                    <small class="text-secondary"><?= h($restaurant['cuisine_type']) ?></small>
                                </div>
                                <span class="badge-soft"><?= number_format((float) $restaurant['avg_rating'], 1) ?> <i class="bi bi-star-fill"></i></span>
                            </div>
                            <p class="text-secondary"><?= h($restaurant['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small><?= h($restaurant['location']) ?></small>
                                <a href="<?= h(base_url('menu.php?restaurant=' . (int) $restaurant['id'])) ?>" class="btn btn-brand btn-sm">Browse Menu</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

