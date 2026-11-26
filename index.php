<?php
/**
 * Root entry point.
 * The application itself lives in public/; this file only redirects visitors
 * there so http://localhost/online-pharmacy/ opens the site correctly.
 */
$prefix = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
header('Location: ' . $prefix . '/public/index.php');
exit;
