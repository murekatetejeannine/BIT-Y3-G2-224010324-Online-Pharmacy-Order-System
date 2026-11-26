<?php
/** public/medicine.php - single medicine details. */
require __DIR__ . '/../app/bootstrap.php';

$id = (int) field('id', $_GET);
$medicine = Medicine::find($id);

if (!$medicine || (int) $medicine['is_active'] !== 1) {
    flash('error', 'Medicine not found.');
    redirect('medicines.php');
}

$pageTitle = $medicine['name'];
$data = ['medicine' => $medicine];

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/medicines/show.php';
require __DIR__ . '/../views/layouts/footer.php';
