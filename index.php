<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\HomeController;

$page = $_GET['page'] ?? 'home';

if ($page === 'home') {
    $controller = new HomeController();
    $controller->index();
} else {
    echo "404 - Page not found";
}
