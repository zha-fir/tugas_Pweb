<?php include "app/views/templates/header.php"; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kelola Tempat Wisata</h1>
    <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambah">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Wisata
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Tempat Wisata</h6>
    </div>
    <div class="card-body">
        <?php if (!empty($data)) : ?>
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Tempat</th>
                        <th>Deskripsi</th>
                        <th>Lokasi</th>
                        <th>Kategori</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    foreach ($data as $row):
                        // encode seluruh baris menjadi JSON lalu escape untuk atribut HTML
                        $jsonRow = htmlspecialchars(json_encode($row, JSON_HEX_APOS|JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8');
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_tempat']); ?></td>
                        <td><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></td>
                        <td><?= htmlspecialchars($row['lokasi']); ?></td>
                        <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td>
                            <?php if (!empty($row['gambar_utama'])): ?>
                            <img src="public/img/<?= htmlspecialchars($row['gambar_utama']); ?>" width="80"
                                class="img-thumbnail">
                            <?php else: ?>
                            <span class="text-muted">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-warning btn-sm btn-edit" data-row='<?= $jsonRow ?>'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="index.php?page=hapus_wisata&id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data ini?');">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="alert alert-info text-center">Belum ada data tempat wisata.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="index.php?page=tambah_wisata" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Tempat Wisata</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Tempat</label>
                        <input type="text" name="nama_tempat" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id']; ?>"><?= htmlspecialchars($k['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Gambar Utama</label>
                        <input type="file" name="gambar_utama" class="form-control-file">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="index.php?page=edit_wisata" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">Edit Tempat Wisata</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Tempat</label>
                        <input type="text" name="nama_tempat" id="edit-nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="edit-deskripsi" class="form-control" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" id="edit-lokasi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori_id" id="edit-kategori" class="form-control" required>
                            <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id']; ?>"><?= htmlspecialchars($k['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Gambar Baru (opsional)</label>
                        <input type="file" name="gambar_utama" class="form-control-file">
                        <div class="mt-2">
                            <img id="edit-preview" src="" width="150" class="img-thumbnail" style="display:none;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).on('click', '.btn-edit', function() {
    let rowJson = $(this).attr('data-row');
    if (!rowJson) return;

    let row;
    try {
        row = JSON.parse(rowJson);
    } catch (e) {
        console.error('JSON parse error', e, rowJson);
        return;
    }

    $('#edit-id').val(row.id ?? '');
    $('#edit-nama').val(row.nama_tempat ?? '');
    $('#edit-deskripsi').val(row.deskripsi ?? '');
    $('#edit-lokasi').val(row.lokasi ?? '');
    $('#edit-kategori').val(row.kategori_id ?? '');

    if (row.gambar_utama) {
        $('#edit-preview').attr('src', 'public/img/' + row.gambar_utama).show();
    } else {
        $('#edit-preview').hide();
    }

    $('#modalEdit').modal('show');
});
</script>

<?php include "app/views/templates/footer.php"; ?>