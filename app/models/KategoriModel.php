<?php
require_once "app/config/database.php";

class KategoriModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $query = "SELECT * FROM kategori_wisata ORDER BY nama_kategori ASC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM kategori_wisata WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambah($nama_kategori) {
        $stmt = $this->conn->prepare("INSERT INTO kategori_wisata (nama_kategori) VALUES (?)");
        $stmt->bind_param("s", $nama_kategori);
        return $stmt->execute();
    }

    public function update($id, $nama_kategori) {
        $stmt = $this->conn->prepare("UPDATE kategori_wisata SET nama_kategori = ? WHERE id = ?");
        $stmt->bind_param("si", $nama_kategori, $id);
        return $stmt->execute();
    }

    public function hapus($id) {
        $stmt = $this->conn->prepare("DELETE FROM kategori_wisata WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>