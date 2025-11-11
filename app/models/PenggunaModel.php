<?php
// app/models/PenggunaModel.php
require_once "app/config/database.php";

class PenggunaModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Registrasi pengguna baru
    public function register($nama, $email, $kata_sandi, $peran = 'pengguna') {
        $hashed = password_hash($kata_sandi, PASSWORD_DEFAULT);
        $sql = "INSERT INTO pengguna (nama, email, kata_sandi, peran, dibuat_pada) 
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $nama, $email, $hashed, $peran);
        return $stmt->execute();
    }

    // Login pengguna
    public function login($email, $kata_sandi) {
        $sql = "SELECT * FROM pengguna WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($kata_sandi, $user['kata_sandi'])) {
                return $user;
            }
        }
        return false;
    }

    // Cek apakah email sudah terdaftar
    public function cekEmail($email) {
        $sql = "SELECT * FROM pengguna WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
}