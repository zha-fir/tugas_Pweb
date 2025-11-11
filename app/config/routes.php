<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    // HOME
    case 'home':
        $controller = new HomeController();
        $controller->index();
        exit;

    // CRUD TEMPAT WISATA
    case 'kelola_wisata':
        $controller = new WisataController();
        $controller->kelola();
        exit;

    case 'tambah_wisata':
        $controller = new WisataController();
        $controller->tambah();
        exit;

    case 'edit_wisata':
        $controller = new WisataController();
        $controller->edit();
        exit;

    case 'hapus_wisata':
        $controller = new WisataController();
        $controller->hapus();
        exit;

    // AUTENTIKASI
    case 'login':
        $controller = new AuthController();
        $controller->login();
        exit;

    case 'register':
        $controller = new AuthController();
        $controller->register();
        exit;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        exit;

    case 'dashboard':
        if (isset($_SESSION['peran']) && $_SESSION['peran'] === 'admin') {
            include "app/views/admin/dashboard.php";
        } else {
            echo "<h2>Akses ditolak! Hanya admin yang dapat membuka halaman ini.</h2>";
        }
        exit;

    // DEFAULT
    default:
        echo "<h2>Halaman tidak ditemukan!</h2>";
        exit;
}