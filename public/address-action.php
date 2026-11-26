<?php
/** public/address-action.php - POST router for address book actions. */
require __DIR__ . '/../app/bootstrap.php';

$action = field('action');

switch ($action) {
    case 'save':
        CustomerController::saveAddress();
        break;
    case 'delete':
        CustomerController::deleteAddress();
        break;
    default:
        http_response_code(400);
        exit('Unknown address action.');
}
