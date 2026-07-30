<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manajemen Kategori</h3>
    <button class="btn btn-primary-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
        <i class="bi bi-plus-lg me-2"></i> Tambah Kategori
    </button>
</div>

<div class="card card-custom p-4 shadow-sm mb-5">
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="kategoriTable" style="width: 100%;">
            <thead class="table-light">
                <tr>
                    <th style="width: 80px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Tanggal Dibuat</th>
                    <th style="width: 150px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach($kategori as $k): ?>
                <tr id="kategori-row-<?= $k->id_kategori; ?>">
                    <td><?= $no++; ?></td>
                    <td class="fw-semibold text-dark text-kategori-name"><?= $k->nama_kategori; ?></td>
                    <td><?= isset($k->created_at) ? date('d M Y H:i', strtotime($k->created_at)) : '-'; ?></td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-sm btn-warning text-white btn-edit-kategori" data-id="<?= $k->id_kategori; ?>" title="Edit Kategori">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btn-delete-kategori" data-id="<?= $k->id_kategori; ?>" title="Hapus Kategori">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ==================== MODAL TAMBAH KATEGORI ==================== -->
<div class="modal fade" id="tambahKategoriModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-pastel-pink p-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-tag-fill me-2 text-primary-custom"></i> Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambahKategori">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control border-2" name="nama_kategori" required placeholder="Contoh: Dimsum">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm" id="btnSimpanKategori">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== MODAL EDIT KATEGORI ==================== -->
<div class="modal fade" id="editKategoriModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-pastel-pink p-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square me-2 text-primary-custom"></i> Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditKategori">
                <input type="hidden" id="edit_id_kategori">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control border-2" id="edit_nama_kategori" name="nama_kategori" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm" id="btnUpdateKategori">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Inisialisasi DataTable
    var table = $('#kategoriTable').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.5/i18n/id.json'
        },
        columnDefs: [
            { orderable: false, targets: [3] }
        ]
    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    // AJAX TAMBAH KATEGORI
    $('#formTambahKategori').on('submit', function(e) {
        e.preventDefault();
        var nama = $('input[name="nama_kategori"]', this).val();

        $.ajax({
            url: "<?= base_url('kategori/tambah'); ?>",
            type: "POST",
            data: { nama_kategori: nama },
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    $('#tambahKategoriModal').modal('hide');
                    $('#formTambahKategori')[0].reset();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message
                    });
                }
            }
        });
    });

    // AJAX LOAD EDIT KATEGORI
    $(document).on('click', '.btn-edit-kategori', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "<?= base_url('kategori/get_kategori/'); ?>" + id,
            type: "GET",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    $('#edit_id_kategori').val(response.data.id_kategori);
                    $('#edit_nama_kategori').val(response.data.nama_kategori);
                    $('#editKategoriModal').modal('show');
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message
                    });
                }
            }
        });
    });

    // AJAX EDIT KATEGORI SAVE
    $('#formEditKategori').on('submit', function(e) {
        e.preventDefault();
        var id = $('#edit_id_kategori').val();
        var nama = $('#edit_nama_kategori').val();

        $.ajax({
            url: "<?= base_url('kategori/edit/'); ?>" + id,
            type: "POST",
            data: { nama_kategori: nama },
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    $('#editKategoriModal').modal('hide');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message
                    });
                }
            }
        });
    });

    // AJAX HAPUS KATEGORI
    $(document).on('click', '.btn-delete-kategori', function() {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Kategori ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#F8B6C8',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('kategori/hapus/'); ?>" + id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(response) {
                        if (response.status === 'success') {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                            $('#kategori-row-' + id).fadeOut(500, function() {
                                table.row($(this)).remove().draw();
                            });
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: response.message
                            });
                        }
                    }
                });
            }
        });
    });
});
</script>
