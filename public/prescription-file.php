<?php
/** public/prescription-file.php - private, authorized prescription download. */
require __DIR__ . '/../app/bootstrap.php';

$id = (int) field('id', $_GET);
PrescriptionController::download($id);
