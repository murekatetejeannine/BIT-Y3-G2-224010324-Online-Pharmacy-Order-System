<?php
/** public/auth-action.php - POST router for authentication actions. */
require __DIR__ . '/../app/bootstrap.php';

$action = field('action');

switch ($action) {
    case 'register':
        AuthController::register();
        break;
    case 'login':
        AuthController::login();
        break;
    case 'logout':
        AuthController::logout();
        break;
    default:
        http_response_code(400);
        exit('Unknown authentication action.');
}
