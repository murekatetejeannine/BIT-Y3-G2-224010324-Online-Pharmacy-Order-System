<?php
/** public/checkout.php - customer checkout page. */
require __DIR__ . '/../app/bootstrap.php';

require_customer();

$pageTitle = 'Checkout';
$data = OrderController::checkoutData();

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/cart/checkout.php';
require __DIR__ . '/../views/layouts/footer.php';
