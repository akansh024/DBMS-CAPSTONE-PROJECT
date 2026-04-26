<?php
require_once __DIR__ . '/includes.php';

if (is_post() && ($_POST['action'] ?? '') === 'add_item') {
    verify_csrf();
    execute_query(
        'INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image, is_featured, is_available) VALUES (?, ?, ?, ?, ?, ?, ?, 1)',
        'iissdsi',
        [
            (int) ($_POST['restaurant_id'] ?? 0),
            (int) ($_POST['category_id'] ?? 0),
            trim($_POST['name'] ?? ''),
            trim($_POST['description'] ?? ''),
            (float) ($_POST['price'] ?? 0),
            trim($_POST['image'] ?? ''),
            isset($_POST['is_featured']) ? 1 : 0,
        ]
    );
    flash('success', 'Menu item added successfully.');
    redirect_to('admin/menu-items.php');
}

$restaurants = fetch_all('SELECT id, name FROM restaurants ORDER BY name');
$categories = get_categories();
$items = fetch_all(
    'SELECT m.*, r.name AS restaurant_name, c.name AS category_name
     FROM menu_items m
     INNER JOIN restaurants r ON r.id = m.restaurant_id
     INNER JOIN categories c ON c.id = m.category_id
     ORDER BY m.id DESC'
);

admin_header('Manage Menu Items', 'menu');
?>
<h1 class="section-title mb-4">Manage Menu Items</h1>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="table-card p-4">
            <h4 class="mb-3">Add Menu Item</h4>
            <form method="post" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="action" value="add_item">
                <div class="col-md-6">
                    <select name="restaurant_id" class="form-select" required>
                        <option value="">Restaurant</option>
                        <?php foreach ($restaurants as $restaurant): ?><option value="<?= (int) $restaurant['id'] ?>"><?= h($restaurant['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <select name="category_id" class="form-select" required>
                        <option value="">Category</option>
                        <?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>"><?= h($category['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12"><input type="text" class="form-control" name="name" placeholder="Item name" required></div>
                <div class="col-12"><textarea class="form-control" name="description" rows="3" placeholder="Description"></textarea></div>
                <div class="col-md-6"><input type="number" step="0.01" class="form-control" name="price" placeholder="Price" required></div>
                <div class="col-md-6"><input type="text" class="form-control" name="image" placeholder="Image URL" required></div>
                <div class="col-12 form-check ms-2"><input type="checkbox" class="form-check-input" name="is_featured" id="itemFeatured"><label class="form-check-label" for="itemFeatured">Featured item</label></div>
                <div class="col-12 d-grid"><button class="btn btn-brand">Add Item</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="table-card p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Item</th><th>Restaurant</th><th>Category</th><th>Price</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= h($item['name']) ?></td>
                            <td><?= h($item['restaurant_name']) ?></td>
                            <td><?= h($item['category_name']) ?></td>
                            <td><?= money((float) $item['price']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php admin_footer(); ?>

