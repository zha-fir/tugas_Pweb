<?php
require_once "app/models/TempatWisataModel.php";
require_once "app/models/KategoriModel.php";

class WisataController {
    private $wisataModel;
    private $kategoriModel;

    public function __construct() {
        $this->wisataModel = new TempatWisataModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function kelola() {
    $data = $this->wisataModel->getAll();        // harus array of assoc
    $kategori = $this->kategoriModel->getAll();  // array of assoc
    include "app/views/admin/kelola_wisata.php";
    }


    public function tambah() {
        $kategori = $this->kategoriModel->getAll();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $gambar = $_FILES['gambar_utama']['name'];
            $tmp = $_FILES['gambar_utama']['tmp_name'];

            // Pastikan folder img ada
            if (!is_dir("public/img")) {
                mkdir("public/img", 0777, true);
            }

            move_uploaded_file($tmp, "public/img/" . $gambar);

            $this->wisataModel->tambah(
                $_POST['nama_tempat'],
                $_POST['deskripsi'],
                $_POST['lokasi'],
                $_POST['kategori_id'],
                $gambar
            );
            header("Location: index.php?page=kelola_wisata");
        } else {
            include "app/views/admin/kelola_wisata_tambah.php";
        }
    }

    public function edit() {
    // Jika form modal submit via POST -> proses update
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        $nama = $_POST['nama_tempat'] ?? '';
        $deskripsi = $_POST['deskripsi'] ?? '';
        $lokasi = $_POST['lokasi'] ?? '';
        $kategori_id = intval($_POST['kategori_id'] ?? 0);

        // ambil data lama untuk mendapatkan nama gambar lama
        $old = $this->wisataModel->getById($id);
        $gambarName = $old['gambar_utama'] ?? '';

        // jika ada file baru diupload
        if (isset($_FILES['gambar_utama']) && !empty($_FILES['gambar_utama']['name'])) {
            // validasi sederhana nama file dan extension (opsional: tambahkan validasi lebih kuat)
            $uploadName = time() . '_' . basename($_FILES['gambar_utama']['name']);
            $target = "public/img/" . $uploadName;
            if (move_uploaded_file($_FILES['gambar_utama']['tmp_name'], $target)) {
                // hapus file lama jika ada
                if (!empty($gambarName) && file_exists("public/img/" . $gambarName)) {
                    @unlink("public/img/" . $gambarName);
                }
                $gambarName = $uploadName;
            }
        }

        // panggil model update
        $this->wisataModel->update($id, $nama, $deskripsi, $lokasi, $kategori_id, $gambarName);

        header("Location: index.php?page=kelola_wisata");
        exit;
    }

    // jika dipanggil tanpa POST (tidak terjadi di modal flow) → redirect
    header("Location: index.php?page=kelola_wisata");
    exit;
}


    public function hapus() {
        $id = $_GET['id'];
        $data = $this->wisataModel->getById($id);

        // Hapus file gambar jika ada
        if (file_exists("public/img/" . $data['gambar_utama'])) {
            unlink("public/img/" . $data['gambar_utama']);
        }

        $this->wisataModel->hapus($id);
        header("Location: index.php?page=kelola_wisata");
    }
}