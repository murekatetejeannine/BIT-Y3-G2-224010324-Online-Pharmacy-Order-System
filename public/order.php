<?php
/** public/order.php - customer order details. */
require __DIR__ . '/../app/bootstrap.php';

require_customer();

$id = (int) field('id', $_GET);
$pageTitle = 'Order #' . $id;
$data = OrderController::customerDetail($id);

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/orders/show.php';
require __DIR__ . '/../views/layouts/footer.php';
