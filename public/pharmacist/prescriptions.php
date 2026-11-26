<?php
/** public/pharmacist/prescriptions.php - protected verification queue. */
require __DIR__ . '/../../app/bootstrap.php';

require_pharmacist();

$pageTitle = 'Prescription review';
$orderId = (int) field('order_id', $_GET);
$data = [
    'prescriptions' => $orderId > 0 ? Prescription::forOrder($orderId) : Prescription::pendingQueue(),
    'order_id'      => $orderId,
];

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/pharmacist/prescriptions.php';
require __DIR__ . '/../../views/layouts/footer.php';
