<?php
/** public/pharmacist/medicines.php - protected inventory page. */
require __DIR__ . '/../../app/bootstrap.php';

require_pharmacist();

$pageTitle = 'Inventory';
$data = MedicineController::inventoryData();

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/pharmacist/medicines.php';
require __DIR__ . '/../../views/layouts/footer.php';
