<?php
// index.php

session_start();

require_once "app/config/database.php";

// Autoload semua controller dan model
spl_autoload_register(function ($class) {
    $controllerPath = "app/controllers/" . $class . ".php";
    $modelPath = "app/models/" . $class . ".php";

    if (file_exists($controllerPath)) {
        require_once $controllerPath;
    } elseif (file_exists($modelPath)) {
        require_once $modelPath;
    }
});

// Jalankan sistem routing
require_once "app/config/routes.php";

// Tentukan halaman default
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Routing sederhana
switch ($page) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;

    // Nanti bisa tambah route lain seperti:
    // case 'login': (AuthController)
    // case 'admin': (AdminController)
    // case 'wisata': (WisataController)
    
    default:
        echo "<h2>Halaman tidak ditemukan!</h2>";
        break;

case 'login':
    $controller = new AuthController();
    $controller->login();
    break;

case 'register':
    $controller = new AuthController();
    $controller->register();
    break;

case 'logout':
    $controller = new AuthController();
    $controller->logout();
    break;

case 'dashboard':
    if (isset($_SESSION['peran']) && $_SESSION['peran'] === 'admin') {
        include "app/views/admin/dashboard.php";
    } else {
        echo "<h2>Akses ditolak! Hanya admin yang dapat membuka halaman ini.</h2>";
    }
    break;

}