<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wisata Daerah</title>

    <!-- FontAwesome -->
    <link href="public/sb-admin-2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- DataTables CSS -->
    <link href="public/sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <!-- SB Admin 2 CSS -->
    <link href="public/sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php?page=home">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Wisata Daerah</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?= ($_GET['page'] ?? 'home') == 'home' ? 'active' : '' ?>">
                <a class="nav-link" href="index.php?page=home">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Beranda</span></a>
            </li>

            <!-- Nav Item - Kelola Wisata -->
            <li class="nav-item <?= ($_GET['page'] ?? '') == 'kelola_wisata' ? 'active' : '' ?>">
                <a class="nav-link" href="index.php?page=kelola_wisata">
                    <i class="fas fa-fw fa-map"></i>
                    <span>Kelola Wisata</span></a>
            </li>

            <!-- Nav Item - Kategori -->
            <li class="nav-item <?= ($_GET['page'] ?? '') == 'kategori' ? 'active' : '' ?>">
                <a class="nav-link" href="index.php?page=kategori">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Kategori</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Logout -->
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=logout">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span></a>
            </li>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <h5 class="m-0 font-weight-bold text-primary">Sistem Informasi Wisata Daerah</h5>
                </nav>
                <!-- End of Topbar -->

                <div class="container-fluid">