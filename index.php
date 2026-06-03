<?php

// Session start for CSRF
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Database connection
$dbFile = __DIR__ . '/database.sqlite';
$db = new PDO("sqlite:$dbFile");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Simple routing
$route = $_GET['route'] ?? '';
$route = rtrim($route, '/');

// Admin Logic
$isAdminRoute = strpos($route, 'admin') === 0;

if ($isAdminRoute) {
    $view = 'admin/index'; // default admin view

    // CRUD Logic handling before rendering view
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        $csrf_token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            die('Token CSRF inválido.');
        }

        $action = $_POST['action'];
        $nome = filter_var($_POST['nome'] ?? '', FILTER_SANITIZE_STRING);
        $descricao = filter_var($_POST['descricao'] ?? '', FILTER_SANITIZE_STRING);
        $preco = filter_var($_POST['preco'] ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $imagem = filter_var($_POST['imagem'] ?? '', FILTER_SANITIZE_URL);
        $categoria = filter_var($_POST['categoria'] ?? '', FILTER_SANITIZE_STRING);
        $cor = filter_var($_POST['cor'] ?? '', FILTER_SANITIZE_STRING);

        if ($action === 'create') {
            $stmt = $db->prepare("INSERT INTO produtos (nome, descricao, preco, imagem, categoria, cor) VALUES (:nome, :descricao, :preco, :imagem, :categoria, :cor)");
            $stmt->execute([':nome' => $nome, ':descricao' => $descricao, ':preco' => $preco, ':imagem' => $imagem, ':categoria' => $categoria, ':cor' => $cor]);
            header("Location: /admin");
            exit;
        } elseif ($action === 'update' && isset($_POST['id'])) {
            $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
            if ($id) {
                $stmt = $db->prepare("UPDATE produtos SET nome = :nome, descricao = :descricao, preco = :preco, imagem = :imagem, categoria = :categoria, cor = :cor WHERE id = :id");
                $stmt->execute([':nome' => $nome, ':descricao' => $descricao, ':preco' => $preco, ':imagem' => $imagem, ':categoria' => $categoria, ':cor' => $cor, ':id' => $id]);
            }
            header("Location: /admin");
            exit;
        } elseif ($action === 'delete' && isset($_POST['id'])) {
            $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
            if ($id) {
                $stmt = $db->prepare("DELETE FROM produtos WHERE id = :id");
                $stmt->execute([':id' => $id]);
            }
            header("Location: /admin");
            exit;
        }
    }

    // Determine admin view based on route
    if ($route === 'admin') {
        $view = 'admin/index';
    } elseif ($route === 'admin/criar') {
        $view = 'admin/form';
    } elseif ($route === 'admin/editar' && isset($_GET['id'])) {
        $view = 'admin/form';
    } else {
        $view = '404';
    }
} else {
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
