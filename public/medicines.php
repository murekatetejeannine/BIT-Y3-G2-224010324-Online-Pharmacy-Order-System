<?php
/** public/medicines.php - searchable medicine catalogue. */
require __DIR__ . '/../app/bootstrap.php';

$pageTitle = 'Medicines';
$data = MedicineController::catalogueData();

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/medicines/index.php';
require __DIR__ . '/../views/layouts/footer.php';
