<?php
/** public/pharmacist/orders.php - protected order management list. */
require __DIR__ . '/../../app/bootstrap.php';

require_pharmacist();

$pageTitle = 'Order management';
$status = field('status', $_GET);
$search = field('search', $_GET);
$data = [
    'orders' => Order::all($status, $search),
    'status' => $status,
    'search' => $search,
];

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/pharmacist/orders.php';
require __DIR__ . '/../../views/layouts/footer.php';
