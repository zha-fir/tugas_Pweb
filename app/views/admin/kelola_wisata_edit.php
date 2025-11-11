<h2>Edit Tempat Wisata</h2>

<form action="index.php?page=edit_wisata&id=<?= $data['id']; ?>" method="POST" enctype="multipart/form-data">
    <label>Nama Tempat:</label><br>
    <input type="text" name="nama_tempat" value="<?= $data['nama_tempat']; ?>" required><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi" required><?= $data['deskripsi']; ?></textarea><br><br>

    <label>Lokasi:</label><br>
    <input type="text" name="lokasi" value="<?= $data['lokasi']; ?>" required><br><br>

    <label>Kategori Wisata:</label><br>
    <select name="kategori_id" required>
        <?php foreach ($kategori as $k): ?>
        <option value="<?= $k['id']; ?>" <?= ($data['kategori_id'] == $k['id']) ? 'selected' : ''; ?>>
            <?= $k['nama_kategori']; ?>
        </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Gambar Saat Ini:</label><br>
    <img src="public/img/<?= $data['gambar_utama']; ?>" width="120"><br><br>

    <label>Ganti Gambar (Opsional):</label><br>
    <input type="file" name="gambar_utama" accept="image/*"><br><br>

    <button type="submit">Perbarui</button>
    <a href="index.php?page=kelola_wisata">Batal</a>
</form>