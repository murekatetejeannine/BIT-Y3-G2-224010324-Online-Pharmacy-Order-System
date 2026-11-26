<?php
/** public/order-action.php - POST router for checkout, cancellation and status changes. */
require __DIR__ . '/../app/bootstrap.php';

$action = field('action');
$orderId = (int) field('order_id');

switch ($action) {
    case 'checkout':
        OrderController::checkout();
        break;
    case 'cancel':
        OrderController::cancel($orderId);
        break;
    case 'update_status':
        OrderController::updateStatus($orderId);
        break;
    default:
        http_response_code(400);
        exit('Unknown order action.');
}
