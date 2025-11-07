<?php
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';
require_once __DIR__ . '/../config/database.php';

use Src\Router;
use Src\Controllers\UserController;

// Set header agar response dalam bentuk JSON
header('Content-Type: application/json');

// Inisialisasi router dan controller
$router = new Router();
$userController = new UserController();

// =======================
// ✅ ROUTE DEFAULT
// =======================
$router->add('GET', '/', function() {
    echo json_encode([
        'success' => true,
        'message' => '✅ API aktif! Gunakan endpoint /users atau /users/{id}'
    ]);
});

// =======================
// ✅ ROUTES USER (CRUD)
// =======================

// GET semua user
$router->add('GET', '/users', [$userController, 'index']);

// GET user berdasarkan ID
$router->add('GET', '/users/(\d+)', function($matches) use ($userController) {
    $userController->show($matches[1]);
});

// POST tambah user baru
$router->add('POST', '/users', [$userController, 'store']);

// PUT update user berdasarkan ID
$router->add('PUT', '/users/(\d+)', function($matches) use ($userController) {
    $userController->update($matches[1]);
});

// DELETE hapus user berdasarkan ID
$router->add('DELETE', '/users/(\d+)', function($matches) use ($userController) {
    $userController->destroy($matches[1]);
});

// =======================
// ✅ AMBIL METHOD & URI
// =======================
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Hapus prefix path project kamu
// Ganti "/api-php-native2/public" sesuai nama folder kamu di Laragon
$basePath = '/api-php-native2/public';
$uri = preg_replace("#^{$basePath}#", '', $uri);

// Kalau kosong, arahkan ke root
if ($uri === '' || $uri === false) {
    $uri = '/';
}

// =======================
// ✅ JALANKAN ROUTER
// =======================
$router->dispatch($method, $uri);