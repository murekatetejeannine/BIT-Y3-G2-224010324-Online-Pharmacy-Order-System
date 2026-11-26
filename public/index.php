<?php
/** public/index.php - public home page. */
require __DIR__ . '/../app/bootstrap.php';

$pageTitle = 'Home';
$featured = array_slice(Medicine::all(['availability' => 'in_stock']), 0, 6);

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/home.php';
require __DIR__ . '/../views/layouts/footer.php';
