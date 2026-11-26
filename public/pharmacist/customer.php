<?php
/** public/pharmacist/customer.php - protected single-customer view. */
require __DIR__ . '/../../app/bootstrap.php';

require_pharmacist();

$id = (int) field('id', $_GET);
$pageTitle = 'Customer details';
$data = CustomerController::customerDetail($id);

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/pharmacist/customer.php';
require __DIR__ . '/../../views/layouts/footer.php';
