<?php
/** public/orders.php - customer order history. */
require __DIR__ . '/../app/bootstrap.php';

require_customer();

$pageTitle = 'My orders';
$status = field('status', $_GET);
$data = [
    'status' => $status,
    'orders' => Order::allForCustomer(current_user_id(), $status),
];

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/orders/index.php';
require __DIR__ . '/../views/layouts/footer.php';
