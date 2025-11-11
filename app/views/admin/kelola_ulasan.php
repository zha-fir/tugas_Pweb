<h2>Kelola Tempat Wisata</h2>
<a href="index.php?page=tambah_wisata" class="btn">+ Tambah Wisata</a>
<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama Tempat</th>
        <th>Deskripsi</th>
        <th>Lokasi</th>
        <th>Kategori</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = $wisata->fetch_assoc()): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama_tempat']; ?></td>
        <td><?= substr($row['deskripsi'], 0, 50) . '...'; ?></td>
        <td><?= $row['lokasi']; ?></td>
        <td><?= $row['nama_kategori']; ?></td>
        <td><img src="public/img/<?= $row['gambar_utama']; ?>" width="80"></td>
        <td>
            <a href="index.php?page=edit_wisata&id=<?= $row['id']; ?>">Edit</a> |
            <a href="index.php?page=hapus_wisata&id=<?= $row['id']; ?>"
                onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>