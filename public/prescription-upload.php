<?php
/** public/prescription-upload.php - secure prescription upload endpoint. */
require __DIR__ . '/../app/bootstrap.php';

$orderId = (int) field('order_id', $_GET);
PrescriptionController::upload($orderId);
