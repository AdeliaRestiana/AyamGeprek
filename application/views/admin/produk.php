<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manajemen Produk</h3>
    <button class="btn btn-primary-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahProdukModal">
        <i class="bi bi-plus-lg me-2"></i> Tambah Produk
    </button>
</div>

<!-- Filter Card -->
<div class="card card-custom p-3 mb-4 shadow-sm">
    <div class="row g-3 align-items-center">
        <div class="col-md-3">
            <label class="form-label text-muted fw-semibold small mb-1">Filter Kategori</label>
            <select class="form-select border-2" id="filterKategori">
                <option value="">Semua Kategori</option>
                <?php foreach($kategori as $k): ?>
                    <option value="<?= $k->nama_kategori; ?>"><?= $k->nama_kategori; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label text-muted fw-semibold small mb-1">Filter Status Menu</label>
            <select class="form-select border-2" id="filterStatus">
                <option value="">Semua Status</option>
                <option value="Tersedia">Tersedia</option>
                <option value="Kosong">Kosong</option>
            </select>
        </div>
    </div>
</div>

<div class="card card-custom p-4 shadow-sm mb-5">
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="produkTable" style="width: 100%;">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 80px;">Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status Menu</th>
                    <th style="width: 150px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach($produk as $p): ?>
                <tr id="produk-row-<?= $p->id_produk; ?>">
                    <td><?= $no++; ?></td>
                    <td>
                        <img src="<?= base_url('assets/images/'.$p->gambar); ?>" class="img-thumbnail rounded-3" style="width: 60px; height: 60px; object-fit: cover;">
                    </td>
                    <td class="fw-semibold text-dark"><?= $p->nama_produk; ?></td>
                    <td><span class="badge bg-pastel-pink text-dark"><?= $p->nama_kategori; ?></span></td>
                    <td class="fw-semibold">Rp <?= number_format($p->harga, 0, ',', '.'); ?></td>
                    <td>
                        <?php if($p->status_menu == 'tersedia'): ?>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">Tersedia</span>
                        <?php else: ?>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill">Kosong</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-sm btn-info text-white btn-detail" data-id="<?= $p->id_produk; ?>" title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning text-white btn-edit" data-id="<?= $p->id_produk; ?>" title="Edit Produk">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="<?= $p->id_produk; ?>" title="Hapus Produk">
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

<!-- ==================== MODAL TAMBAH PRODUK ==================== -->
<div class="modal fade" id="tambahProdukModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-pastel-pink p-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-plus-circle-fill me-2 text-primary-custom"></i> Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambahProduk" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control border-2" name="nama_produk" required placeholder="Contoh: Ayam Geprek Sambal Korek">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select border-2 dropdown-kategori-db" name="id_kategori" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($kategori as $k): ?>
                                    <option value="<?= $k->id_kategori; ?>"><?= $k->nama_kategori; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-2 border-end-0">Rp</span>
                                <input type="number" class="form-control border-2 border-start-0" name="harga" required placeholder="Contoh: 15000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stok <span class="text-muted">(Opsional)</span></label>
                            <input type="number" class="form-control border-2" name="stok" placeholder="Contoh: 50">
                        </div>
                        <div class="col-md-4" id="container_tambah_sambal">
                            <label class="form-label fw-semibold">Opsi Level Sambal <span class="text-danger">*</span></label>
                            <select class="form-select border-2" name="level_sambal" required>
                                <option value="Ya" selected>Ya (Bisa pilih level)</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="container_tambah_topping">
                            <label class="form-label fw-semibold">Opsi Topping <span class="text-danger">*</span></label>
                            <select class="form-select border-2" name="topping" required>
                                <option value="Ya" selected>Ya (Bisa tambah topping)</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="container_tambah_status">
                            <label class="form-label fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                            <select class="form-select border-2" name="status_menu" required>
                                <option value="tersedia" selected>Tersedia</option>
                                <option value="kosong">Kosong</option>
                            </select>
                        </div>
                        <div class="col-12" id="info_tambah_kategori" style="display:none;"></div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
                            <textarea class="form-control border-2" name="deskripsi" rows="3" required placeholder="Jelaskan deskripsi produk..."></textarea>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Upload Gambar Produk</label>
                            <input type="file" class="form-control border-2 file-gambar-input" name="gambar" accept="image/jpeg,image/png,image/jpg" data-preview="#previewTambah">
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal ukuran 2MB.</small>
                        </div>
                        <div class="col-md-4 text-center">
                            <label class="form-label fw-semibold d-block">Preview Gambar</label>
                            <img id="previewTambah" src="<?= base_url('assets/images/default.jpg'); ?>" class="img-thumbnail rounded-3" style="width: 120px; height: 120px; object-fit: cover;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm" id="btnSimpanTambah">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status" id="spinnerTambah"></span>
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== MODAL EDIT PRODUK ==================== -->
<div class="modal fade" id="editProdukModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-pastel-pink p-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square me-2 text-primary-custom"></i> Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditProduk" enctype="multipart/form-data">
                <input type="hidden" name="id_produk" id="edit_id_produk">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control border-2" name="nama_produk" id="edit_nama_produk" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select border-2 dropdown-kategori-db" name="id_kategori" id="edit_id_kategori" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($kategori as $k): ?>
                                    <option value="<?= $k->id_kategori; ?>"><?= $k->nama_kategori; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-2 border-end-0">Rp</span>
                                <input type="number" class="form-control border-2 border-start-0" name="harga" id="edit_harga" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stok <span class="text-muted">(Opsional)</span></label>
                            <input type="number" class="form-control border-2" name="stok" id="edit_stok">
                        </div>
                        <div class="col-md-4" id="container_edit_sambal">
                            <label class="form-label fw-semibold">Opsi Level Sambal <span class="text-danger">*</span></label>
                            <select class="form-select border-2" name="level_sambal" id="edit_level_sambal" required>
                                <option value="Ya">Ya (Bisa pilih level)</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="container_edit_topping">
                            <label class="form-label fw-semibold">Opsi Topping <span class="text-danger">*</span></label>
                            <select class="form-select border-2" name="topping" id="edit_topping" required>
                                <option value="Ya">Ya (Bisa tambah topping)</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="container_edit_status">
                            <label class="form-label fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                            <select class="form-select border-2" name="status_menu" id="edit_status_menu" required>
                                <option value="tersedia">Tersedia</option>
                                <option value="kosong">Kosong</option>
                            </select>
                        </div>
                        <div class="col-12" id="info_edit_kategori" style="display:none;"></div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
                            <textarea class="form-control border-2" name="deskripsi" id="edit_deskripsi" rows="3" required></textarea>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Upload Gambar Baru <span class="text-muted">(Kosongkan jika tidak diubah)</span></label>
                            <input type="file" class="form-control border-2 file-gambar-input" name="gambar" accept="image/jpeg,image/png,image/jpg" data-preview="#previewEdit">
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal ukuran 2MB.</small>
                        </div>
                        <div class="col-md-4 text-center">
                            <label class="form-label fw-semibold d-block">Preview Gambar</label>
                            <img id="previewEdit" src="<?= base_url('assets/images/default.jpg'); ?>" class="img-thumbnail rounded-3" style="width: 120px; height: 120px; object-fit: cover;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom px-4 shadow-sm" id="btnSimpanEdit">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status" id="spinnerEdit"></span>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== MODAL DETAIL PRODUK ==================== -->
<div class="modal fade" id="detailProdukModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-pastel-pink p-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-info-circle-fill me-2 text-primary-custom"></i> Detail Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
                    <img id="detail_gambar" src="<?= base_url('assets/images/default.jpg'); ?>" class="w-100" style="max-height: 250px; object-fit: cover;">
                </div>
                <h3 class="fw-bold mb-1" id="detail_nama"></h3>
                <span class="badge bg-pastel-pink text-dark mb-3 px-3 py-2 rounded-3 fs-6" id="detail_kategori"></span>
                
                <h4 class="text-primary-custom fw-bold mb-4" id="detail_harga"></h4>

                <div class="text-start bg-light p-3 rounded-3 mb-3">
                    <h6 class="fw-bold border-bottom pb-2 mb-2"><i class="bi bi-card-text me-2"></i> Deskripsi</h6>
                    <p class="text-muted mb-0 small" id="detail_deskripsi" style="white-space: pre-line;"></p>
                </div>

                <div class="row g-2 text-start small">
                    <div class="col-6">
                        <div class="p-2 border rounded-3 bg-white">
                            <span class="text-muted d-block">Status Ketersediaan</span>
                            <span class="fw-bold" id="detail_status"></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded-3 bg-white">
                            <span class="text-muted d-block">Stok Tersedia</span>
                            <span class="fw-bold" id="detail_stok"></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded-3 bg-white">
                            <span class="text-muted d-block">Opsi Level Sambal</span>
                            <span class="fw-bold" id="detail_sambal"></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded-3 bg-white">
                            <span class="text-muted d-block">Opsi Topping Tambahan</span>
                            <span class="fw-bold" id="detail_topping"></span>
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        <div class="p-2 border rounded-3 bg-white text-center">
                            <span class="text-muted d-block">Tanggal Ditambahkan</span>
                            <span class="fw-bold text-dark" id="detail_tgl"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3">
                <button type="button" class="btn btn-primary-custom w-100 rounded-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Inisialisasi DataTable
    var table = $('#produkTable').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.5/i18n/id.json'
        },
        dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        columnDefs: [
            { orderable: false, targets: [1, 6] }
        ]
    });

    // 2. Filter Kategori & Status
    $('#filterKategori').on('change', function() {
        table.column(3).search(this.value).draw();
    });

    $('#filterStatus').on('change', function() {
        table.column(5).search(this.value).draw();
    });

    // SweetAlert2 Toast Mixin
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    // 3. Image Preview Before Upload
    $('.file-gambar-input').on('change', function() {
        const preview = $(this).data('preview');
        const file = this.files[0];
        if (file) {
            // Validasi file type
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!validTypes.includes(file.type)) {
                Toast.fire({
                    icon: 'error',
                    title: 'Hanya file JPG, JPEG, dan PNG yang diperbolehkan.'
                });
                $(this).val('');
                return;
            }
            // Validasi file size (2MB)
            if (file.size > 2 * 1024 * 1024) {
                Toast.fire({
                    icon: 'error',
                    title: 'Ukuran file maksimal 2 MB.'
                });
                $(this).val('');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                $(preview).attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    function validateProductForm(formId) {
        var form = $(formId);
        form.find('.form-control, .form-select').removeClass('is-invalid border-danger');

        var namaInput = form.find('input[name="nama_produk"]');
        var namaVal = namaInput.val() ? namaInput.val().trim() : '';

        var katInput = form.find('select[name="id_kategori"]');
        var katVal = katInput.val();

        var hargaInput = form.find('input[name="harga"]');
        var hargaVal = hargaInput.val() ? hargaInput.val().trim() : '';

        var statusInput = form.find('select[name="status_menu"]');
        var statusVal = statusInput.val();

        var deskInput = form.find('textarea[name="deskripsi"]');
        var deskVal = deskInput.val() ? deskInput.val().trim() : '';

        var fileInput = form.find('input[name="gambar"]');

        // 1. Validasi Field Wajib Kosong
        if (!namaVal || !katVal || !hargaVal || !statusVal || !deskVal) {
            if (!namaVal) namaInput.addClass('is-invalid border-danger');
            if (!katVal) katInput.addClass('is-invalid border-danger');
            if (!hargaVal) hargaInput.addClass('is-invalid border-danger');
            if (!statusVal) statusInput.addClass('is-invalid border-danger');
            if (!deskVal) deskInput.addClass('is-invalid border-danger');

            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan',
                text: 'Mohon lengkapi semua data yang wajib diisi.'
            });
            return false;
        }

        // 2. Validasi Nama Produk (min 3 karakter)
        if (namaVal.length < 3) {
            namaInput.addClass('is-invalid border-danger').focus();
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: 'Nama produk tidak valid.'
            });
            return false;
        }

        // 3. Validasi Harga (Hanya Angka & > 0)
        var numericRegex = /^[0-9]+$/;
        if (!numericRegex.test(hargaVal) || parseInt(hargaVal) <= 0) {
            hargaInput.addClass('is-invalid border-danger').focus();
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: 'Harga hanya boleh diisi dengan angka.'
            });
            return false;
        }

        // 4. Validasi Gambar (Wajib untuk Tambah, Opsional untuk Edit)
        if (formId === '#formTambahProduk') {
            if (!fileInput[0].files || fileInput[0].files.length === 0) {
                fileInput.addClass('is-invalid border-danger');
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menyimpan',
                    text: 'Mohon lengkapi semua data yang wajib diisi.'
                });
                return false;
            }
        }

        if (fileInput[0].files && fileInput[0].files.length > 0) {
            var file = fileInput[0].files[0];
            var allowedExts = ['jpg', 'jpeg', 'png'];
            var fileName = file.name;
            var fileExt = fileName.split('.').pop().toLowerCase();

            if (!allowedExts.includes(fileExt) || file.size > 2097152) { // 2MB
                fileInput.addClass('is-invalid border-danger').focus();
                Swal.fire({
                    icon: 'error',
                    title: 'Gambar Tidak Valid',
                    text: 'Format gambar harus JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB.'
                });
                return false;
            }
        }

        return true;
    }

    // Dynamic input border reset on typing
    $(document).on('input change', '#formTambahProduk .form-control, #formTambahProduk .form-select, #formEditProduk .form-control, #formEditProduk .form-select', function() {
        $(this).removeClass('is-invalid border-danger');
    });

    // 4. AJAX TAMBAH PRODUK
    $('#formTambahProduk').on('submit', function(e) {
        e.preventDefault();
        
        if (!validateProductForm('#formTambahProduk')) {
            return;
        }

        var formData = new FormData(this);

        $('#btnSimpanTambah').prop('disabled', true);
        $('#spinnerTambah').removeClass('d-none');

        $.ajax({
            url: "<?= base_url('produk/tambah'); ?>",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            success: function(response) {
                $('#btnSimpanTambah').prop('disabled', false);
                $('#spinnerTambah').addClass('d-none');

                if (response.status === 'success') {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    $('#tambahProdukModal').modal('hide');
                    $('#formTambahProduk')[0].reset();
                    $('#previewTambah').attr('src', "<?= base_url('assets/images/default.jpg'); ?>");
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    if (response.field) {
                        $('#formTambahProduk input[name="' + response.field + '"]').addClass('is-invalid border-danger').focus();
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        html: response.message
                    });
                }
            },
            error: function() {
                $('#btnSimpanTambah').prop('disabled', false);
                $('#spinnerTambah').addClass('d-none');
                Toast.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan sistem.'
                });
            }
        });
    });

    function toggleAdminCategoryFields(selectEl, mode) {
        var catId = $(selectEl).val();
        var catText = $(selectEl).find('option:selected').text().toLowerCase();
        
        var containerSambal = $('#container_' + mode + '_sambal');
        var containerTopping = $('#container_' + mode + '_topping');
        var infoBox = $('#info_' + mode + '_kategori');

        var inputSambal = containerSambal.find('select');
        var inputTopping = containerTopping.find('select');

        if (catId == '4' || catText.includes('minuman')) {
            containerSambal.hide();
            containerTopping.hide();
            inputSambal.val('Tidak');
            inputTopping.val('Tidak');
            infoBox.html('<div class="alert alert-info py-2 px-3 small rounded-3 mb-0"><i class="bi bi-info-circle me-1"></i> <strong>Kategori Minuman:</strong> Opsi Pilihan Suhu (Ice / Hot) & Tingkat Gula (Less, Normal, Sweet) aktif otomatis untuk pelanggan. Field Sambal & Topping disembunyikan.</div>').show();
        } else if (catId == '5' || catText.includes('snack')) {
            containerSambal.hide();
            containerTopping.hide();
            inputSambal.val('Tidak');
            inputTopping.val('Tidak');
            infoBox.html('<div class="alert alert-info py-2 px-3 small rounded-3 mb-0"><i class="bi bi-info-circle me-1"></i> <strong>Kategori Snack:</strong> Opsi Tingkat Kepedasan (Pedas / Tidak Pedas) aktif otomatis untuk pelanggan. Field Nasi, Bagian, Ice/Hot, Sugar, & Topping disembunyikan.</div>').show();
        } else if (catId == '1' || catText.includes('ayam')) {
            containerSambal.show();
            containerTopping.show();
            infoBox.html('<div class="alert alert-success py-2 px-3 small rounded-3 mb-0"><i class="bi bi-check-circle me-1"></i> <strong>Kategori Ayam:</strong> Opsi Level Sambal (0-5), Jenis Nasi, Bagian Ayam (Dada, Paha Atas, Paha Bawah, Sayap), & Topping aktif untuk pelanggan.</div>').show();
        } else if (catId == '2' || catText.includes('ikan')) {
            containerSambal.show();
            containerTopping.show();
            infoBox.html('<div class="alert alert-success py-2 px-3 small rounded-3 mb-0"><i class="bi bi-check-circle me-1"></i> <strong>Kategori Ikan:</strong> Opsi Level Sambal (0-5), Jenis Nasi, Bagian Ikan (Lele, Nila, Mujair), & Topping aktif untuk pelanggan.</div>').show();

        } else {
            containerSambal.show();
            containerTopping.show();
            infoBox.hide();
        }
    }

    $(document).on('change', 'select[name="id_kategori"]', function() {
        var mode = ($(this).attr('id') === 'edit_id_kategori') ? 'edit' : 'tambah';
        toggleAdminCategoryFields(this, mode);
    });

    // 5. AJAX LOAD EDIT PRODUK DATA
    $(document).on('click', '.btn-edit', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "<?= base_url('produk/get_produk/'); ?>" + id,
            type: "GET",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    var data = response.data;
                    $('#edit_id_produk').val(data.id_produk);
                    $('#edit_nama_produk').val(data.nama_produk);
                    $('#edit_id_kategori').val(data.id_kategori);
                    $('#edit_harga').val(data.harga);
                    $('#edit_stok').val(data.stok);
                    $('#edit_level_sambal').val(data.level_sambal);
                    $('#edit_topping').val(data.topping);
                    $('#edit_status_menu').val(data.status_menu);
                    $('#edit_deskripsi').val(data.deskripsi);
                    $('#previewEdit').attr('src', "<?= base_url('assets/images/'); ?>" + (data.gambar ? data.gambar : 'default.jpg'));
                    
                    toggleAdminCategoryFields('#edit_id_kategori', 'edit');
                    $('#editProdukModal').modal('show');
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message
                    });
                }
            }
        });
    });

    // 6. AJAX EDIT PRODUK SAVE
    $('#formEditProduk').on('submit', function(e) {
        e.preventDefault();

        if (!validateProductForm('#formEditProduk')) {
            return;
        }

        var id = $('#edit_id_produk').val();
        var formData = new FormData(this);

        $('#btnSimpanEdit').prop('disabled', true);
        $('#spinnerEdit').removeClass('d-none');

        $.ajax({
            url: "<?= base_url('produk/edit/'); ?>" + id,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            success: function(response) {
                $('#btnSimpanEdit').prop('disabled', false);
                $('#spinnerEdit').addClass('d-none');

                if (response.status === 'success') {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    $('#editProdukModal').modal('hide');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    if (response.field) {
                        $('#formEditProduk input[name="' + response.field + '"]').addClass('is-invalid border-danger').focus();
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        html: response.message
                    });
                }
            },
            error: function() {
                $('#btnSimpanEdit').prop('disabled', false);
                $('#spinnerEdit').addClass('d-none');
                Toast.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan sistem.'
                });
            }
        });
    });

    // 7. AJAX DETAIL PRODUK
    $(document).on('click', '.btn-detail', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "<?= base_url('produk/get_produk/'); ?>" + id,
            type: "GET",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    var data = response.data;
                    $('#detail_gambar').attr('src', "<?= base_url('assets/images/'); ?>" + (data.gambar ? data.gambar : 'default.jpg'));
                    $('#detail_nama').text(data.nama_produk);
                    $('#detail_kategori').text(data.nama_kategori);
                    $('#detail_harga').text('Rp ' + parseInt(data.harga).toLocaleString('id-ID'));
                    $('#detail_deskripsi').text(data.deskripsi);
                    
                    var statusBadge = data.status_menu === 'tersedia' 
                        ? '<span class="badge bg-success">Tersedia</span>' 
                        : '<span class="badge bg-danger">Kosong</span>';
                    $('#detail_status').html(statusBadge);
                    $('#detail_stok').text(data.stok !== null && data.stok !== '' ? data.stok + ' Porsi' : '-');
                    $('#detail_sambal').text(data.level_sambal === 'Ya' ? 'Tersedia' : 'Tidak Ada');
                    $('#detail_topping').text(data.topping === 'Ya' ? 'Tersedia' : 'Tidak Ada');
                    $('#detail_tgl').text(data.tgl_ditambahkan ? data.tgl_ditambahkan : '-');

                    $('#detailProdukModal').modal('show');
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message
                    });
                }
            }
        });
    });

    // 8. AJAX HAPUS PRODUK
    $(document).on('click', '.btn-delete', function() {
        var id = $(this).data('id');
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Produk ini akan dihapus secara permanen dari sistem!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#F8B6C8',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('produk/hapus/'); ?>" + id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(response) {
                        if (response.status === 'success') {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                            $('#produk-row-' + id).fadeOut(500, function() {
                                table.row($(this)).remove().draw();
                            });
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: response.message
                            });
                        }
                    },
                    error: function() {
                        Toast.fire({
                            icon: 'error',
                            title: 'Terjadi kesalahan sistem saat menghapus data.'
                        });
                    }
                });
            }
        });
    });
});
</script>
