<?php
/** public/medicine-action.php - POST router for pharmacist inventory actions. */
require __DIR__ . '/../app/bootstrap.php';

$action = field('action');

switch ($action) {
    case 'save':
        MedicineController::save();
        break;
    case 'toggle':
        MedicineController::toggle();
        break;
    case 'delete':
        MedicineController::delete();
        break;
    default:
        http_response_code(400);
        exit('Unknown medicine action.');
}
