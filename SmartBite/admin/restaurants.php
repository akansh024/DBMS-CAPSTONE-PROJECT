<?php
require_once __DIR__ . '/includes.php';

if (is_post() && ($_POST['action'] ?? '') === 'add_restaurant') {
    verify_csrf();
    execute_query(
        'INSERT INTO restaurants (name, cuisine_type, location, delivery_time, rating, image, description, is_featured, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)',
        'ssssdssi',
        [
            trim($_POST['name'] ?? ''),
            trim($_POST['cuisine_type'] ?? ''),
            trim($_POST['location'] ?? ''),
            trim($_POST['delivery_time'] ?? ''),
            (float) ($_POST['rating'] ?? 4.5),
            trim($_POST['image'] ?? ''),
            trim($_POST['description'] ?? ''),
            isset($_POST['is_featured']) ? 1 : 0,
        ]
    );
    flash('success', 'Restaurant added successfully.');
    redirect_to('admin/restaurants.php');
}

$restaurants = fetch_all('SELECT * FROM restaurants ORDER BY id DESC');
admin_header('Manage Restaurants', 'restaurants');
?>
<h1 class="section-title mb-4">Manage Restaurants</h1>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="table-card p-4">
            <h4 class="mb-3">Add Restaurant</h4>
            <form method="post" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="action" value="add_restaurant">
                <div class="col-12"><input type="text" class="form-control" name="name" placeholder="Restaurant name" required></div>
                <div class="col-md-6"><input type="text" class="form-control" name="cuisine_type" placeholder="Cuisine" required></div>
                <div class="col-md-6"><input type="text" class="form-control" name="delivery_time" placeholder="Delivery time" required></div>
                <div class="col-12"><input type="text" class="form-control" name="location" placeholder="Location" required></div>
                <div class="col-md-6"><input type="number" step="0.1" class="form-control" name="rating" placeholder="Rating"></div>
                <div class="col-md-6"><input type="text" class="form-control" name="image" placeholder="Image URL" required></div>
                <div class="col-12"><textarea class="form-control" name="description" rows="3" placeholder="Description"></textarea></div>
                <div class="col-12 form-check ms-2"><input type="checkbox" class="form-check-input" name="is_featured" id="isFeatured"><label for="isFeatured" class="form-check-label">Featured restaurant</label></div>
                <div class="col-12 d-grid"><button class="btn btn-brand">Add Restaurant</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="table-card p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Name</th><th>Cuisine</th><th>Location</th><th>Rating</th></tr></thead>
                    <tbody>
                    <?php foreach ($restaurants as $restaurant): ?>
                        <tr>
                            <td><?= h($restaurant['name']) ?></td>
                            <td><?= h($restaurant['cuisine_type']) ?></td>
                            <td><?= h($restaurant['location']) ?></td>
                            <td><?= number_format((float) $restaurant['rating'], 1) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php admin_footer(); ?>
