<h2>Tambah Tempat Wisata</h2>

<form action="index.php?page=tambah_wisata" method="POST" enctype="multipart/form-data">
    <label>Nama Tempat:</label><br>
    <input type="text" name="nama_tempat" required><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi" required></textarea><br><br>

    <label>Lokasi:</label><br>
    <input type="text" name="lokasi" required><br><br>

    <label>Kategori Wisata:</label><br>
    <select name="kategori_id" required>
        <option value="">-- Pilih Kategori --</option>
        <?php foreach ($kategori as $k): ?>
        <option value="<?= $k['id']; ?>"><?= $k['nama_kategori']; ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Gambar Utama:</label><br>
    <input type="file" name="gambar_utama" accept="image/*" required><br><br>

    <button type="submit">Simpan</button>
    <a href="index.php?page=kelola_wisata">Batal</a>
</form>