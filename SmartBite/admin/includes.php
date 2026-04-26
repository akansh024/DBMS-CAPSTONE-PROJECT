<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

function admin_header(string $title, string $active): void
{
    $admin = current_admin();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= h($title) ?> | Admin | <?= APP_NAME ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <link href="<?= h(asset_url('css/style.css')) ?>" rel="stylesheet">
    </head>
    <body>
        <div class="container-fluid">
            <div class="row">
                <aside class="col-lg-2 p-4 admin-sidebar">
                    <a class="navbar-brand text-white fw-bold mb-4 d-inline-block" href="<?= h(base_url('admin/dashboard.php')) ?>"><?= APP_NAME ?> Admin</a>
                    <?php
                    $links = [
                        'dashboard' => ['Dashboard', 'dashboard.php'],
                        'users' => ['Users', 'users.php'],
                        'restaurants' => ['Restaurants', 'restaurants.php'],
                        'menu' => ['Menu Items', 'menu-items.php'],
                        'orders' => ['Orders', 'orders.php'],
                        'payments' => ['Payments', 'payments.php'],
                        'delivery' => ['Delivery', 'delivery.php'],
                        'reports' => ['Reports', 'reports.php'],
                    ];
                    foreach ($links as $key => [$label, $path]): ?>
                        <a href="<?= h(base_url('admin/' . $path)) ?>" class="<?= $active === $key ? 'active' : '' ?>"><?= h($label) ?></a>
                    <?php endforeach; ?>
                    <hr class="border-secondary">
                    <p class="small text-white-50 mb-2">Signed in as <?= h($admin['username']) ?></p>
                    <a href="<?= h(base_url('admin/logout.php')) ?>">Logout</a>
                </aside>
                <main class="col-lg-10 p-4 p-lg-5">
                    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
                    <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= h($message) ?></div><?php endif; ?>
    <?php
}

function admin_footer(): void
{
    ?>
                </main>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
}

