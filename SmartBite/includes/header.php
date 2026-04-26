<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? APP_NAME;
$user = current_user();
$cartCountRow = $user ? fetch_one('SELECT COALESCE(SUM(quantity), 0) AS total FROM cart WHERE user_id = ?', 'i', [$user['id']]) : ['total' => 0];
$cartCount = (int) ($cartCountRow['total'] ?? 0);
$isDarkMode = $_COOKIE['smartbite_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= h($isDarkMode) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> | <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= h(asset_url('css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="site-shell">
    <nav class="navbar navbar-expand-lg navbar-dark smartbite-nav sticky-top">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= h(base_url('index.php')) ?>">
                <span class="brand-mark"><i class="bi bi-bag-heart-fill"></i></span>
                <span><?= APP_NAME ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="<?= h(base_url('restaurants.php')) ?>">Restaurants</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= h(base_url('user/orders.php')) ?>">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= h(base_url('user/wishlist.php')) ?>">Wishlist</a></li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?= h(base_url('cart.php')) ?>">
                            Cart
                            <span class="badge rounded-pill text-bg-warning"><?= $cartCount ?></span>
                        </a>
                    </li>
                    <?php if ($user): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <?= h($user['full_name']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= h(base_url('user/profile.php')) ?>">Profile</a></li>
                                <li><a class="dropdown-item" href="<?= h(base_url('user/notifications.php')) ?>">Notifications</a></li>
                                <li><a class="dropdown-item" href="<?= h(base_url('auth/logout.php')) ?>">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="btn btn-light btn-sm px-3" href="<?= h(base_url('auth/login.php')) ?>">Login</a></li>
                    <?php endif; ?>
                    <li class="nav-item ms-lg-2">
                        <button class="theme-toggle btn btn-outline-light btn-sm" type="button" id="themeToggle">
                            <i class="bi bi-moon-stars"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main>
        <?php if ($message = flash('success')): ?>
            <div class="container pt-4"><div class="alert alert-success alert-dismissible fade show"><?= h($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
        <?php endif; ?>
        <?php if ($message = flash('error')): ?>
            <div class="container pt-4"><div class="alert alert-danger alert-dismissible fade show"><?= h($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
        <?php endif; ?>

