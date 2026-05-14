<?php

// Database connection
$dbFile = __DIR__ . '/database.sqlite';
$db = new PDO("sqlite:$dbFile");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Simple routing
$route = $_GET['route'] ?? '';
$route = rtrim($route, '/');

$view = 'home'; // default view
switch ($route) {
    case '':
    case 'home':
        $view = 'home';
        break;
    case 'catalogo':
        $view = 'catalogo';
        break;
    case 'sobre':
        $view = 'sobre';
        break;
    case 'contato':
        $view = 'contato';
        break;
    default:
        $view = '404';
        break;
}

// Check if view file exists
if (!file_exists(__DIR__ . "/views/$view.php")) {
    $view = '404';
}

// Buffer output to allow sending headers if needed
ob_start();
include __DIR__ . '/includes/header.php';

if ($view !== '404') {
    include __DIR__ . "/views/$view.php";
} else {
    echo '<div class="container mx-auto px-4 py-16 text-center"><h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200 mb-4">404</h1><p class="text-xl text-gray-600 dark:text-gray-400">Página não encontrada.</p></div>';
}

include __DIR__ . '/includes/footer.php';
$content = ob_get_clean();

echo $content;
