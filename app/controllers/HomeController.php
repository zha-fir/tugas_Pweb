<?php
// app/controllers/HomeController.php

class HomeController {
    public function index() {
        // Ambil header template
        include "app/views/templates/header.php";

        // Konten utama halaman beranda
        include "app/views/home/index.php";

        // Ambil footer template
        include "app/views/templates/footer.php";
    }
}