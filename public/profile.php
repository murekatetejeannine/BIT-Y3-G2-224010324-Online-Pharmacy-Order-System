<?php
/** public/profile.php - account profile for both roles. */
require __DIR__ . '/../app/bootstrap.php';

require_login();

$pageTitle = 'My profile';
$data = CustomerController::profileData();

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/profile/index.php';
require __DIR__ . '/../views/layouts/footer.php';
