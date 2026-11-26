<?php
/**
 * app/config/database.php
 * Purpose: hold database settings and return one shared PDO connection.
 * PDO + prepared statements are used everywhere else in the project.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'online_pharmacy');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP default. Change for your own server.
define('DB_CHARSET', 'utf8mb4');

/**
 * Return the application's single PDO connection.
 * A static variable means the database is opened only once per request.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // real prepared statements
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Never show credentials or SQL details to a visitor.
            error_log('Database connection failed: ' . $e->getMessage());
            throw new RuntimeException('The application cannot connect to the database.');
        }
    }

    return $pdo;
}
