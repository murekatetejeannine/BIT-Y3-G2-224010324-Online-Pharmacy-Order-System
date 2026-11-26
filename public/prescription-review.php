<?php
/** public/prescription-review.php - POST router for pharmacist verification. */
require __DIR__ . '/../app/bootstrap.php';

$action = field('action');
$prescriptionId = (int) field('prescription_id');

if ($action === 'review') {
    PrescriptionController::review($prescriptionId);
}

http_response_code(400);
exit('Unknown prescription action.');
