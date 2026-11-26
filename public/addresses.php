<?php
/** public/addresses.php - customer address book. */
require __DIR__ . '/../app/bootstrap.php';

require_customer();

$pageTitle = 'Addresses';
$data = CustomerController::addressesData();

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/addresses/index.php';
require __DIR__ . '/../views/layouts/footer.php';
