<?php
require_once __DIR__ . '/includes/header.php';

$counts = app_setting_counts();
$featuredItems = fetch_all(
    'SELECT m.*, r.name AS restaurant_name, c.name AS category_name
     FROM menu_items m
     INNER JOIN restaurants r ON r.id = m.restaurant_id
     INNER JOIN categories c ON c.id = m.category_id
     WHERE m.is_available = 1
     ORDER BY m.is_featured DESC, m.id DESC
     LIMIT 6'
);
$popularRestaurants = array_slice(get_restaurants(), 0, 6);
$testimonials = [
    ['name' => 'Aarav Mehta', 'role' => 'Final Year Student', 'text' => 'SmartBite feels like a startup-grade platform. The delivery timeline and clean checkout flow make it great for a DBMS viva.'],
    ['name' => 'Riya Sharma', 'role' => 'Campus Food Club', 'text' => 'The UI is polished, the filters are practical, and the admin reporting makes the whole project feel complete.'],
    ['name' => 'Kabir Joshi', 'role' => 'College Fest Coordinator', 'text' => 'We used the demo data for presentations and the faculty loved the live order tracking and analytics screens.'],
];
?>
<section class="section-space pt-4">
    <div class="container">
        <div class="hero-section p-4 p-lg-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="hero-badge mb-3"><i class="bi bi-lightning-charge-fill"></i> AI-inspired food commerce for modern campuses</span>
                    <h1 class="hero-title mb-3">Order smarter with <span class="gradient-text">SmartBite</span>.</h1>
                    <p class="lead text-secondary mb-4">A production-ready food ordering and delivery system with dynamic menus, secure checkout, live tracking, loyalty rewards, and a premium admin command center.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= h(base_url('restaurants.php')) ?>" class="btn btn-brand btn-lg">Explore Restaurants</a>
                        <a href="<?= h(base_url('admin/login.php')) ?>" class="btn btn-soft btn-lg">Admin Demo</a>
                    </div>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <span class="stat-badge"><i class="bi bi-shop"></i> <?= $counts['restaurants'] ?> Restaurants</span>
                        <span class="stat-badge"><i class="bi bi-cup-hot"></i> <?= $counts['menu_items'] ?> Menu Items</span>
                        <span class="stat-badge"><i class="bi bi-bag-check"></i> <?= $counts['orders'] ?> Orders Managed</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="glass-card p-4 position-relative">
                        <span class="floating-badge badge text-bg-warning text-dark rounded-pill px-3 py-2">Live ETA 18 mins</span>
                        <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1200&q=80" class="img-fluid rounded-4 mb-4" alt="Pizza">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="mb-1">Chef's Signature Combo</h5>
                                <small class="text-secondary">Woodfired pizza, dip duo, fizz</small>
                            </div>
                            <span class="badge-soft">4.9 <i class="bi bi-star-fill"></i></span>
                        </div>
                        <div class="avatar-stack mb-3">
                            <span>AM</span><span>RS</span><span>KJ</span>
                        </div>
                        <div class="progress smart-progress">
                            <div class="progress-bar" style="width: 78%"></div>
                        </div>
                        <small class="text-secondary mt-2 d-block">Trending across campus hostels and faculty quarters.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="search-panel">
            <div class="glass-card p-4">
                <form class="row g-3 align-items-end" action="<?= h(base_url('restaurants.php')) ?>" method="get">
                    <div class="col-lg-6">
                        <label class="form-label">Search restaurants, cuisines, dishes</label>
                        <input type="text" class="form-control form-control-lg" name="search" placeholder="Try biryani, pizza, asian bowls...">
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <label class="form-label">Category</label>
                        <select class="form-select form-select-lg" name="category">
                            <option value="">All categories</option>
                            <?php foreach (get_categories() as $category): ?>
                                <option value="<?= (int) $category['id'] ?>"><?= h($category['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <button class="btn btn-brand btn-lg w-100" type="submit">Discover Food</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="badge-soft mb-2 d-inline-block">Featured Menu</span>
                <h2 class="section-title">Best sellers from top-rated kitchens</h2>
            </div>
            <a href="<?= h(base_url('restaurants.php')) ?>" class="text-decoration-underline">View all</a>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredItems as $item): ?>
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
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary"><?= h($item['restaurant_name']) ?></small>
                                <a href="<?= h(base_url('menu.php?restaurant=' . (int) $item['restaurant_id'])) ?>" class="btn btn-sm btn-soft">Order Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-space pt-0">
    <div class="container">
        <div class="row g-4">
            <?php foreach ([
                ['icon' => 'bi-funnel', 'title' => 'Advanced Filters', 'text' => 'Search by restaurant, cuisine, category, and price in a few clicks.'],
                ['icon' => 'bi-qr-code-scan', 'title' => 'UPI & Card Payments', 'text' => 'Flexible checkout experience with payment history and status updates.'],
                ['icon' => 'bi-geo-alt', 'title' => 'Delivery Tracking', 'text' => 'Customers can watch every order move from preparing to delivered.'],
                ['icon' => 'bi-gift', 'title' => 'Loyalty Engine', 'text' => 'Points, referrals, coupons, and favorites improve retention and repeat orders.'],
            ] as $feature): ?>
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card h-100 p-4">
                        <span class="icon-chip mb-3"><i class="bi <?= h($feature['icon']) ?>"></i></span>
                        <h5><?= h($feature['title']) ?></h5>
                        <p class="text-secondary mb-0"><?= h($feature['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-space pt-0">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="badge-soft mb-2 d-inline-block">Top Restaurants</span>
                <h2 class="section-title">Popular delivery partners</h2>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($popularRestaurants as $restaurant): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="restaurant-card h-100">
                        <img src="<?= h($restaurant['image']) ?>" class="card-image" alt="<?= h($restaurant['name']) ?>">
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <h5><?= h($restaurant['name']) ?></h5>
                                    <p class="text-secondary mb-0"><?= h($restaurant['cuisine_type']) ?> • <?= h($restaurant['location']) ?></p>
                                </div>
                                <span class="badge-soft"><?= number_format((float) $restaurant['avg_rating'], 1) ?> <i class="bi bi-star-fill"></i></span>
                            </div>
                            <p class="text-secondary"><?= h($restaurant['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small><?= (int) $restaurant['menu_count'] ?> dishes listed</small>
                                <a href="<?= h(base_url('menu.php?restaurant=' . (int) $restaurant['id'])) ?>" class="btn btn-sm btn-brand">View Menu</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-space pt-0">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="col-md-4">
                    <div class="testimonial-card h-100 p-4">
                        <span class="badge-soft mb-3 d-inline-block"><i class="bi bi-quote"></i> Verified Feedback</span>
                        <p>"<?= h($testimonial['text']) ?>"</p>
                        <div class="mt-4">
                            <strong><?= h($testimonial['name']) ?></strong>
                            <div class="text-secondary"><?= h($testimonial['role']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-space pt-0">
    <div class="container">
        <div class="glass-card p-4 p-lg-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <span class="badge-soft mb-2 d-inline-block">Contact & Offers</span>
                    <h2 class="section-title">Need support, campus catering, or a faculty demo?</h2>
                    <p class="text-secondary mb-0">Reach our operations desk for collaborations, app walkthroughs, and bulk food fulfilment inquiries.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="mailto:support@smartbite.local" class="btn btn-brand me-2">Email Us</a>
                    <a href="<?= h(base_url('restaurants.php')) ?>" class="btn btn-soft">Browse Offers</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

