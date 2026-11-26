<?php
/** public/profile-action.php - POST router for profile updates. */
require __DIR__ . '/../app/bootstrap.php';

$action = field('action');

if ($action === 'update') {
    AuthController::updateProfile();
}

http_response_code(400);
exit('Unknown profile action.');
