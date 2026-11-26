<?php
/** views/layouts/header.php - shared HTML head, navigation and flash messages. */
$pageTitle = $pageTitle ?? 'Online Pharmacy';
$currentUser = current_user();
$cartCount = CartController::count();
$activeFile = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <meta name="description" content="Online Pharmacy Order Management System">
    <title><?= e($pageTitle) ?> | Medicare Online Pharmacy</title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body data-base-url="<?= e(BASE_URL) ?>" data-active-nav="<?= e($activeFile) ?>">
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>">
            <span class="brand-mark"><?= icon('cross') ?></span>
            <span>Medicare <span class="muted small">Pharmacy</span></span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false"><?= icon('menu') ?></button>

        <nav class="site-nav" aria-label="Main navigation">
            <a href="<?= e(url('index.php')) ?>"><?= icon('home') ?> Home</a>
            <a href="<?= e(url('medicines.php')) ?>"><?= icon('pill') ?> Medicines</a>

            <?php if ($currentUser === null || $currentUser['role'] === 'customer'): ?>
                <a href="<?= e(url('cart.php')) ?>"><?= icon('cart') ?> Cart
                    <?php if ($cartCount > 0): ?>
                        <span class="badge badge-processing"><?= (int) $cartCount ?></span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <?php if ($currentUser === null): ?>
                <a href="<?= e(url('login.php')) ?>"><?= icon('login') ?> Login</a>
                <a class="btn btn-primary btn-small" href="<?= e(url('register.php')) ?>"><?= icon('user-plus') ?> Register</a>
            <?php else: ?>
                <?php if ($currentUser['role'] === 'customer'): ?>
                    <a href="<?= e(url('customer/dashboard.php')) ?>"><?= icon('dashboard') ?> Dashboard</a>
                    <a href="<?= e(url('orders.php')) ?>"><?= icon('clipboard-check') ?> Orders</a>
                    <a href="<?= e(url('addresses.php')) ?>"><?= icon('map-pin') ?> Addresses</a>
                <?php else: ?>
                    <a href="<?= e(url('pharmacist/dashboard.php')) ?>"><?= icon('dashboard') ?> Dashboard</a>
                    <a href="<?= e(url('pharmacist/medicines.php')) ?>"><?= icon('box') ?> Inventory</a>
                    <a href="<?= e(url('pharmacist/orders.php')) ?>"><?= icon('clipboard-check') ?> Orders</a>
                    <a href="<?= e(url('pharmacist/prescriptions.php')) ?>"><?= icon('file-text') ?> Prescriptions</a>
                    <a href="<?= e(url('pharmacist/customers.php')) ?>"><?= icon('users') ?> Customers</a>
                <?php endif; ?>
                <a href="<?= e(url('profile.php')) ?>"><?= icon('user') ?> Profile</a>
                <span class="nav-user">
                    <span class="role-pill"><?= e($currentUser['role']) ?></span>
                    <span class="small"><?= e($currentUser['username']) ?></span>
                </span>
                <form class="logout-form" method="post" action="<?= e(url('auth-action.php')) ?>" data-confirm="Log out of this account?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="logout">
                    <button class="btn btn-secondary btn-small" type="submit"><?= icon('logout') ?> Log out</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="content-section">
    <div class="container">
        <?php render_flashes(); ?>
