<?php
/** public/pharmacist/order.php - protected order detail and processing. */
require __DIR__ . '/../../app/bootstrap.php';

require_pharmacist();

$id = (int) field('id', $_GET);
$pageTitle = 'Order #' . $id;
$data = OrderController::pharmacistDetail($id);

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/pharmacist/order.php';
require __DIR__ . '/../../views/layouts/footer.php';
