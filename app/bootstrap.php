<?php
/**
 * app/bootstrap.php
 * Purpose: the single file every public page includes first.
 * It defines paths, configures secure sessions, loads helpers/models and
 * registers a friendly error handler.
 */

define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('PRESCRIPTION_DIR', STORAGE_PATH . '/prescriptions');
define('LOG_DIR', STORAGE_PATH . '/logs');

/**
 * The public URL prefix is detected from the current request, so links keep
 * working when the project folder is moved (e.g. out of the old WP folder).
 * Set the APP_BASE_URL environment variable to override detection if needed.
 */
$appBaseUrl = getenv('APP_BASE_URL');
if ($appBaseUrl === false || $appBaseUrl === '') {
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $publicMarker = '/public/';
    $markerPosition = strrpos($scriptName, $publicMarker);

    if ($markerPosition !== false) {
        $appBaseUrl = substr($scriptName, 0, $markerPosition + strlen($publicMarker) - 1);
    } elseif (strpos(
        str_replace('\\', '/', (string) ($_SERVER['SCRIPT_FILENAME'] ?? '')),
        str_replace('\\', '/', PUBLIC_PATH)
    ) === 0) {
        // Apache document root already points at public/.
        $appBaseUrl = '';
    } else {
        $appBaseUrl = '/online-pharmacy/public'; // fallback for CLI / unusual setups
    }
}
define('BASE_URL', rtrim($appBaseUrl, '/'));

// Keep raw errors away from visitors; log them privately instead.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', LOG_DIR . '/app.log');

// Secure session cookie settings (Day 4 + Day 10).
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Shared code. require_once prevents duplicate declarations.
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/icons.php';
require_once __DIR__ . '/helpers/validation.php';
require_once __DIR__ . '/helpers/csrf.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/models/OrderStatusHistory.php';
require_once __DIR__ . '/models/CustomerAddress.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Medicine.php';
require_once __DIR__ . '/models/OrderItem.php';
require_once __DIR__ . '/models/Order.php';
require_once __DIR__ . '/models/Prescription.php';
require_once __DIR__ . '/controllers/CartController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/MedicineController.php';
require_once __DIR__ . '/controllers/PrescriptionController.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/CustomerController.php';

// A final safety net: log details, show a generic message.
set_exception_handler(function (Throwable $exception) {
    error_log('Uncaught ' . get_class($exception) . ': ' . $exception->getMessage()
        . ' in ' . $exception->getFile() . ':' . $exception->getLine());

    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
       . '<title>Error | Online Pharmacy</title></head><body>'
       . '<h1>Something went wrong</h1><p>The request could not be completed. '
       . 'Please try again later.</p></body></html>';
});
