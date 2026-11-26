<?php
/** public/login.php - login form for both roles. */
require __DIR__ . '/../app/bootstrap.php';

if (is_logged_in()) {
    redirect(current_role() === 'pharmacist' ? 'pharmacist/dashboard.php' : 'customer/dashboard.php');
}

$pageTitle = 'Log in';
require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/auth/login.php';
require __DIR__ . '/../views/layouts/footer.php';
