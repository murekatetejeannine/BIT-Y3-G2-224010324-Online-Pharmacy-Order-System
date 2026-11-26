<?php
/** public/cart-action.php - POST router for cart actions. */
require __DIR__ . '/../app/bootstrap.php';

$action = $_GET['action'] ?? field('action');

switch ($action) {
    case 'add':
        CartController::add();
        break;
    case 'update':
        CartController::update();
        break;
    case 'remove':
        CartController::remove();
        break;
    case 'clear':
        CartController::clear();
        break;
    default:
        http_response_code(400);
        exit('Unknown cart action.');
}
