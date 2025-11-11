<?php
// app/controllers/AuthController.php

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new PenggunaModel();
    }

    public function login() {
        include "app/views/templates/header.php";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->model->login($email, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['peran'] = $user['peran'];

                // Arahkan berdasarkan peran
                if ($user['peran'] === 'admin') {
                    header("Location: index.php?page=dashboard");
                } else {
                    header("Location: index.php?page=home");
                }
                exit;
            } else {
                $error = "Email atau kata sandi salah!";
            }
        }

        include "app/views/auth/login.php";
        include "app/views/templates/footer.php";
    }

    public function register() {
        include "app/views/templates/header.php";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->model->cekEmail($email)) {
                $error = "Email sudah terdaftar!";
            } else {
                if ($this->model->register($nama, $email, $password)) {
                    $success = "Registrasi berhasil! Silakan login.";
                } else {
                    $error = "Terjadi kesalahan, coba lagi.";
                }
            }
        }

        include "app/views/auth/register.php";
        include "app/views/templates/footer.php";
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}