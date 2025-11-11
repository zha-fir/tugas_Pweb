<!-- Load jQuery dulu -->
<script src="public/sb-admin-2/vendor/jquery/jquery.min.js"></script>

<!-- Lalu Bootstrap -->
<script src="public/sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Lalu plugin tambahan -->
<script src="public/sb-admin-2/vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- SB Admin 2 core script -->
<script src="public/sb-admin-2/js/sb-admin-2.min.js"></script>

<!-- DataTables JS (setelah jQuery) -->
<script src="public/sb-admin-2/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="public/sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.js"></script>

<!-- Inisialisasi DataTable -->
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "language": {
            "emptyTable": "Tidak ada data yang tersedia"
        }
    });
});
</script>

<!-- Script Edit Modal -->
<script>
$(document).ready(function() {
    $('.btn-edit').on('click', function() {
        let rowData = $(this).attr('data-row');
        if (!rowData) {
            console.error("Data tidak ditemukan di tombol edit!");
            return;
        }

        let row;
        try {
            row = JSON.parse(rowData);
        } catch (e) {
            console.error("Gagal parse JSON:", e, rowData);
            return;
        }

        console.log("Data edit:", row);

        $('#edit-id').val(row.id || '');
        $('#edit-nama').val(row.nama_tempat || '');
        $('#edit-deskripsi').val(row.deskripsi || '');
        $('#edit-lokasi').val(row.lokasi || '');
        $('#edit-kategori').val(row.kategori_id || '');

        if (row.gambar_utama) {
            $('#edit-preview')
                .attr('src', 'public/img/' + row.gambar_utama)
                .show();
        } else {
            $('#edit-preview').hide();
        }

        $('#modalEdit').modal('show');
    });
});
</script>

</div> <!-- end container-fluid -->
</div> <!-- end content -->

<footer class="sticky-footer bg-white">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>Copyright &copy; <?= date('Y') ?> - Wisata Daerah</span>
        </div>
    </div>
</footer>

</div> <!-- End of Content Wrapper -->
</div> <!-- End of Page Wrapper -->
</body>

</html>