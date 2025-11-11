<?php
require_once "app/config/database.php";

class TempatWisataModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
    $sql = "SELECT tw.*, k.nama_kategori
            FROM tempat_wisata tw
            LEFT JOIN kategori_wisata k ON tw.kategori_id = k.id
            ORDER BY tw.id DESC";
    $res = $this->conn->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }


    public function getById($id) {
    $stmt = $this->conn->prepare("SELECT * FROM tempat_wisata WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
    }


    public function tambah($nama, $deskripsi, $lokasi, $kategori_id, $gambar) {
        $stmt = $this->conn->prepare("
            INSERT INTO tempat_wisata (nama_tempat, deskripsi, lokasi, kategori_id, gambar_utama)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssis", $nama, $deskripsi, $lokasi, $kategori_id, $gambar);
        return $stmt->execute();
    }

    public function update($id, $nama, $deskripsi, $lokasi, $kategori_id, $gambar = null) {
    if ($gambar !== null && $gambar !== '') {
        $stmt = $this->conn->prepare("
            UPDATE tempat_wisata
            SET nama_tempat = ?, deskripsi = ?, lokasi = ?, kategori_id = ?, gambar_utama = ?
            WHERE id = ?
        ");
        $stmt->bind_param("sssisi", $nama, $deskripsi, $lokasi, $kategori_id, $gambar, $id);
    } else {
        $stmt = $this->conn->prepare("
            UPDATE tempat_wisata
            SET nama_tempat = ?, deskripsi = ?, lokasi = ?, kategori_id = ?
            WHERE id = ?
        ");
        $stmt->bind_param("sssii", $nama, $deskripsi, $lokasi, $kategori_id, $id);
    }
    return $stmt->execute();
}


    public function hapus($id) {
        $stmt = $this->conn->prepare("DELETE FROM tempat_wisata WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}