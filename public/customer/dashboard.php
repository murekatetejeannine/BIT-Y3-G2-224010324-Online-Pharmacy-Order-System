<?php
/** public/customer/dashboard.php - protected customer dashboard. */
require __DIR__ . '/../../app/bootstrap.php';

require_customer();

$pageTitle = 'Customer dashboard';
$data = [
    'stats'  => Order::customerStats(current_user_id()),
    'orders' => Order::allForCustomer(current_user_id()),
];

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/customer/dashboard.php';
require __DIR__ . '/../../views/layouts/footer.php';
