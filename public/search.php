<?php
/** public/search.php - JSON endpoint for the Fetch/AJAX live search. */
require __DIR__ . '/../app/bootstrap.php';

MedicineController::searchApi();
