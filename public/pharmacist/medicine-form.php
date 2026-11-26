<?php
/** public/pharmacist/medicine-form.php - add/edit medicine form. */
require __DIR__ . '/../../app/bootstrap.php';

require_pharmacist();

$id = (int) field('id', $_GET);
$medicine = $id > 0 ? Medicine::find($id) : null;
if ($id > 0 && !$medicine) {
    flash('error', 'Medicine not found.');
    redirect('pharmacist/medicines.php');
}

$pageTitle = $id > 0 ? 'Edit medicine' : 'Add medicine';
$data = ['medicine' => $medicine];

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/pharmacist/medicine-form.php';
require __DIR__ . '/../../views/layouts/footer.php';
