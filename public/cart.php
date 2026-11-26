<?php
/** public/cart.php - session cart page. */
require __DIR__ . '/../app/bootstrap.php';

$pageTitle = 'Cart';
$data = CartController::items();

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/cart/index.php';
require __DIR__ . '/../views/layouts/footer.php';
