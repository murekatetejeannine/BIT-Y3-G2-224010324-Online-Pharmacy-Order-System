<?php
/** public/register.php - public customer registration form. */
require __DIR__ . '/../app/bootstrap.php';

if (is_logged_in()) {
    redirect('index.php');
}

$pageTitle = 'Register';
require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/auth/register.php';
require __DIR__ . '/../views/layouts/footer.php';
