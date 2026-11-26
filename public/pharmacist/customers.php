<?php
/** public/pharmacist/customers.php - protected customer list. */
require __DIR__ . '/../../app/bootstrap.php';

require_pharmacist();

$pageTitle = 'Customers';
$data = CustomerController::customersData();

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/pharmacist/customers.php';
require __DIR__ . '/../../views/layouts/footer.php';
