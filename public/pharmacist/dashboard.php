<?php
/** public/pharmacist/dashboard.php - protected pharmacist dashboard. */
require __DIR__ . '/../../app/bootstrap.php';

require_pharmacist();

$pageTitle = 'Pharmacist dashboard';
$data = [
    'orderStats'          => Order::stats(),
    'inventory'           => [
        'total' => Medicine::countAll(),
        'low'   => Medicine::countLowStock(),
        'out'   => Medicine::countOutOfStock(),
    ],
    'pendingPrescriptions' => Prescription::countPending(),
    'customers'            => User::countCustomers(),
];

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/pharmacist/dashboard.php';
require __DIR__ . '/../../views/layouts/footer.php';
