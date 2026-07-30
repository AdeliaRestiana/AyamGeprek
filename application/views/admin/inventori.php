<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-boxes text-primary-custom me-2"></i>Manajemen Inventori Produk & Bahan</h3>
    <button type="button" class="btn btn-primary-custom rounded-pill px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahInventori">
        <i class="bi bi-plus-lg me-1"></i> Tambah Inventori
    </button>
</div>

<!-- Header Summary Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-2">
        <div class="card card-custom p-3 border-start border-4 border-primary shadow-sm h-100">
            <small class="text-muted text-uppercase fw-bold">Total Inventori</small>
            <h4 class="fw-bold mb-0 mt-1" id="stat_total_inventori"><?= count($inventori); ?> Item</h4>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card card-custom p-3 border-start border-4 border-success shadow-sm h-100">
            <small class="text-muted text-uppercase fw-bold">Total Nilai Inventori</small>
            <h4 class="fw-bold text-success mb-0 mt-1" id="stat_total_nilai"><?= isset($inventory_stats['total_nilai_inventori_formatted']) ? $inventory_stats['total_nilai_inventori_formatted'] : 'Rp 0'; ?></h4>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card card-custom p-3 border-start border-4 border-warning shadow-sm h-100">
            <small class="text-muted text-uppercase fw-bold">Stok Menipis (≤ Min Stok)</small>
            <h4 class="fw-bold text-warning mb-0 mt-1" id="stat_hampir_habis">
                <?= isset($inventory_stats['hampir_habis']) ? $inventory_stats['hampir_habis'] : 0; ?> Item
            </h4>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card card-custom p-3 border-start border-4 border-danger shadow-sm h-100">
            <small class="text-muted text-uppercase fw-bold">Stok Habis</small>
            <h4 class="fw-bold text-danger mb-0 mt-1" id="stat_habis">
                <?= isset($inventory_stats['habis']) ? $inventory_stats['habis'] : 0; ?> Item
            </h4>
        </div>
    </div>
</div>

<div class="card card-custom p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="inventoriTable">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Inventori</th>
                    <th>Kategori</th>
                    <th>Stok Saat Ini</th>
                    <th>Harga Satuan</th>
                    <th>Total Nilai</th>
                    <th>Supplier</th>
                    <th>Tgl Masuk</th>
                    <th>Status Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="inventoriTableBody">
                <?php if(!empty($inventori)): ?>
                    <?php foreach($inventori as $i): ?>
                    <?php 
                        $stk = (int)$i->stok;
                        $min = (int)($i->min_stok ?? 10);
                        $hrg = (int)($i->harga_satuan ?? 0);
                        $total_nilai = $stk * $hrg;
                        $satuan = htmlspecialchars($i->satuan ?: 'pcs');
                        $supplier = htmlspecialchars($i->supplier ?: '-');
                        $kategori = htmlspecialchars($i->kategori ?: ($i->nama_kategori ?: 'Bahan Baku'));
                        $nama_bahan = htmlspecialchars($i->nama_bahan ?: ($i->nama_produk ?: 'N/A'));
                        $tgl_masuk = !empty($i->tgl_masuk) ? date('d M Y', strtotime($i->tgl_masuk)) : (!empty($i->tgl_update) ? date('d M Y', strtotime($i->tgl_update)) : '-');
                    ?>
                    <tr id="row-inv-<?= $i->id_inventori; ?>">
                        <td class="fw-bold">#INV-<?= str_pad($i->id_inventori, 3, '0', STR_PAD_LEFT); ?></td>
                        <td class="fw-semibold text-dark">
                            <?= $nama_bahan; ?>
                            <?php if(!empty($i->keterangan)): ?>
                                <br><small class="text-muted fw-normal"><?= htmlspecialchars($i->keterangan); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= $kategori; ?></span></td>
                        <td class="fs-6 fw-bold <?= ($stk <= 0) ? 'text-danger' : (($stk <= $min) ? 'text-warning' : 'text-success'); ?>">
                            <?= number_format($stk); ?> <?= $satuan; ?>
                            <br><small class="text-muted fw-normal" style="font-size:0.75rem;">Min: <?= number_format($min); ?> <?= $satuan; ?></small>
                        </td>
                        <td>Rp <?= number_format($hrg, 0, ',', '.'); ?></td>
                        <td class="fw-bold text-dark">Rp <?= number_format($total_nilai, 0, ',', '.'); ?></td>
                        <td class="small text-muted"><?= $supplier; ?></td>
                        <td class="small text-muted"><?= $tgl_masuk; ?></td>
                        <td>
                            <?php if($stk <= 0): ?>
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 fw-semibold"><i class="bi bi-x-circle me-1"></i>Stok Habis</span>
                            <?php elseif($stk <= $min): ?>
                                <span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-semibold animate__animated animate__pulse animate__infinite">🔴 Stok Menipis</span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-semibold"><i class="bi bi-check-circle me-1"></i>Tersedia</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary rounded-pill me-1 btn-edit-inv" data-id="<?= $i->id_inventori; ?>" onclick="openEditById(<?= $i->id_inventori; ?>)" title="Edit Inventori">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </button>
                                <button type="button" class="btn btn-outline-danger rounded-pill" onclick="confirmHapusInventori(<?= $i->id_inventori; ?>, '<?= addslashes($nama_bahan); ?>')" title="Hapus Inventori">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr id="emptyRow"><td colspan="10" class="text-center text-muted py-4">Belum ada data inventori. Silakan tambah data baru.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Inventori -->
<div class="modal fade" id="modalTambahInventori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form id="formTambahInventori" action="<?= base_url('admin/ajax_tambah_inventori'); ?>" method="post">
                <div class="modal-header bg-primary-custom text-white" style="border-radius: 20px 20px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Data Inventori Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Inventori / Bahan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_bahan" class="form-control rounded-3" placeholder="Contoh: Beras Super, Ayam Potong" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori Inventori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select rounded-3" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Bahan Utama">Bahan Utama</option>
                                <option value="Bumbu & Rempah">Bumbu & Rempah</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Kemasan">Kemasan</option>
                                <option value="Lauk Tambahan">Lauk Tambahan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jumlah / Stok <span class="text-danger">*</span></label>
                            <input type="text" name="stok" class="form-control rounded-3" placeholder="Contoh: 50" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Minimum Stok <span class="text-danger">*</span></label>
                            <input type="text" name="min_stok" class="form-control rounded-3" value="10" placeholder="Contoh: 10" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-select rounded-3" required>
                                <option value="pcs">pcs</option>
                                <option value="kg">kg</option>
                                <option value="gram">gram</option>
                                <option value="liter">liter</option>
                                <option value="bungkus">bungkus</option>
                                <option value="botol">botol</option>
                                <option value="pack">pack</option>
                                <option value="ikat">ikat</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                            <input type="text" name="harga_satuan" class="form-control rounded-3" placeholder="Contoh: 15000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                            <input type="text" name="supplier" class="form-control rounded-3" placeholder="Contoh: PT Sumber Pangan" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_masuk" class="form-control rounded-3" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                            <input type="text" name="keterangan" class="form-control rounded-3" placeholder="Contoh: Kualitas Grade A">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light" style="border-radius: 0 0 20px 20px;">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom rounded-pill px-4 fw-bold" id="btnSimpanTambahInventori">
                        <span class="btn-text"><i class="bi bi-check-lg me-1"></i>Simpan</span>
                        <span class="btn-spinner d-none"><span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Inventori -->
<div class="modal fade" id="modalEditInventori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form id="formEditInventori" action="<?= base_url('admin/ajax_edit_inventori'); ?>" method="post">
                <input type="hidden" name="id_inventori" id="edit_id_inventori">
                <div class="modal-header bg-primary text-white" style="border-radius: 20px 20px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Inventori</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Inventori / Bahan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_bahan" id="edit_nama_bahan" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori Inventori <span class="text-danger">*</span></label>
                            <select name="kategori" id="edit_kategori" class="form-select rounded-3" required>
                                <option value="Bahan Utama">Bahan Utama</option>
                                <option value="Bumbu & Rempah">Bumbu & Rempah</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Kemasan">Kemasan</option>
                                <option value="Lauk Tambahan">Lauk Tambahan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jumlah / Stok <span class="text-danger">*</span></label>
                            <input type="text" name="stok" id="edit_stok" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Minimum Stok <span class="text-danger">*</span></label>
                            <input type="text" name="min_stok" id="edit_min_stok" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" id="edit_satuan" class="form-select rounded-3" required>
                                <option value="pcs">pcs</option>
                                <option value="kg">kg</option>
                                <option value="gram">gram</option>
                                <option value="liter">liter</option>
                                <option value="bungkus">bungkus</option>
                                <option value="botol">botol</option>
                                <option value="pack">pack</option>
                                <option value="ikat">ikat</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                            <input type="text" name="harga_satuan" id="edit_harga_satuan" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                            <input type="text" name="supplier" id="edit_supplier" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_masuk" id="edit_tgl_masuk" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                            <input type="text" name="keterangan" id="edit_keterangan" class="form-control rounded-3">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light" style="border-radius: 0 0 20px 20px;">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" id="btnSimpanEditInventori">
                        <span class="btn-text"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</span>
                        <span class="btn-spinner d-none"><span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
window.inventoriMap = <?= json_encode(array_column($inventori, null, 'id_inventori')); ?> || {};

function openEditById(id) {
    let item = window.inventoriMap[id];

    if (!item) {
        // Fetch via AJAX if not in map
        $.ajax({
            url: "<?= base_url('admin/ajax_get_inventori_list'); ?>",
            type: "GET",
            dataType: "JSON",
            success: function(res) {
                if (res.status === 'success' && res.inventori) {
                    res.inventori.forEach(i => { window.inventoriMap[i.id_inventori] = i; });
                    item = window.inventoriMap[id];
                    if (item) populateAndShowEditModal(item);
                }
            }
        });
        return;
    }

    populateAndShowEditModal(item);
}

function populateAndShowEditModal(item) {
    document.getElementById('edit_id_inventori').value = item.id_inventori || '';
    document.getElementById('edit_nama_bahan').value = item.nama_bahan || item.nama_produk || '';
    
    const katSelect = document.getElementById('edit_kategori');
    const itemKat = item.kategori || item.nama_kategori || 'Bahan Utama';
    katSelect.value = itemKat;
    if(!katSelect.value) {
        let opt = document.createElement('option');
        opt.value = itemKat;
        opt.innerText = itemKat;
        katSelect.appendChild(opt);
        katSelect.value = itemKat;
    }

    document.getElementById('edit_stok').value = item.stok !== undefined ? item.stok : '';
    document.getElementById('edit_min_stok').value = item.min_stok !== undefined ? item.min_stok : 10;
    
    const satSelect = document.getElementById('edit_satuan');
    const itemSat = item.satuan || 'pcs';
    satSelect.value = itemSat;
    if(!satSelect.value) {
        let opt = document.createElement('option');
        opt.value = itemSat;
        opt.innerText = itemSat;
        satSelect.appendChild(opt);
        satSelect.value = itemSat;
    }

    document.getElementById('edit_harga_satuan').value = item.harga_satuan !== undefined ? item.harga_satuan : 0;
    document.getElementById('edit_supplier').value = item.supplier || '-';
    
    let tgl = item.tgl_masuk ? item.tgl_masuk.split(' ')[0] : new Date().toISOString().split('T')[0];
    document.getElementById('edit_tgl_masuk').value = tgl;
    document.getElementById('edit_keterangan').value = item.keterangan || '';

    const modalEl = document.getElementById('modalEditInventori');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
}

function updateSummaryCards(stats) {
    if(!stats) return;
    if(stats.total_inventori !== undefined) $('#stat_total_inventori').text(stats.total_inventori + ' Item');
    if(stats.total_nilai_inventori_formatted !== undefined) $('#stat_total_nilai').text(stats.total_nilai_inventori_formatted);
    if(stats.hampir_habis !== undefined) $('#stat_hampir_habis').text(stats.hampir_habis + ' Item');
    if(stats.habis !== undefined) $('#stat_habis').text(stats.habis + ' Item');
}

function reloadInventoriTable() {
    $.ajax({
        url: "<?= base_url('admin/ajax_get_inventori_list'); ?>",
        type: "GET",
        dataType: "JSON",
        success: function(res) {
            if(res.status === 'success') {
                window.inventoriMap = {};
                res.inventori.forEach(i => { window.inventoriMap[i.id_inventori] = i; });
                updateSummaryCards(res.stats);
                renderTableRows(res.inventori);
            }
        }
    });
}

function renderTableRows(items) {
    const tbody = document.getElementById('inventoriTableBody');
    if(!items || items.length === 0) {
        tbody.innerHTML = '<tr id="emptyRow"><td colspan="10" class="text-center text-muted py-4">Belum ada data inventori. Silakan tambah data baru.</td></tr>';
        return;
    }

    let html = '';
    items.forEach(function(i) {
        const stk = parseInt(i.stok || 0);
        const min = parseInt(i.min_stok || 10);
        const hrg = parseInt(i.harga_satuan || 0);
        const totalNilai = stk * hrg;
        const satuan = i.satuan || 'pcs';
        const supplier = i.supplier || '-';
        const kategori = i.kategori || i.nama_kategori || 'Bahan Baku';
        const namaBahan = i.nama_bahan || i.nama_produk || 'N/A';
        const tglMasuk = i.tgl_masuk ? new Date(i.tgl_masuk).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' }) : '-';
        const invIdPad = String(i.id_inventori).padStart(3, '0');

        let statusBadge = '';
        if(stk <= 0) {
            statusBadge = '<span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 fw-semibold"><i class="bi bi-x-circle me-1"></i>Stok Habis</span>';
        } else if(stk <= min) {
            statusBadge = '<span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-semibold animate__animated animate__pulse animate__infinite">🔴 Stok Menipis</span>';
        } else {
            statusBadge = '<span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-semibold"><i class="bi bi-check-circle me-1"></i>Tersedia</span>';
        }

        let stokColor = (stk <= 0) ? 'text-danger' : ((stk <= min) ? 'text-warning' : 'text-success');
        let ketHtml = i.keterangan ? `<br><small class="text-muted fw-normal">${escapeHtml(i.keterangan)}</small>` : '';

        html += `
        <tr id="row-inv-${i.id_inventori}">
            <td class="fw-bold">#INV-${invIdPad}</td>
            <td class="fw-semibold text-dark">${escapeHtml(namaBahan)}${ketHtml}</td>
            <td><span class="badge bg-light text-dark border">${escapeHtml(kategori)}</span></td>
            <td class="fs-6 fw-bold ${stokColor}">
                ${stk.toLocaleString('id-ID')} ${escapeHtml(satuan)}
                <br><small class="text-muted fw-normal" style="font-size:0.75rem;">Min: ${min.toLocaleString('id-ID')} ${escapeHtml(satuan)}</small>
            </td>
            <td>Rp ${hrg.toLocaleString('id-ID')}</td>
            <td class="fw-bold text-dark">Rp ${totalNilai.toLocaleString('id-ID')}</td>
            <td class="small text-muted">${escapeHtml(supplier)}</td>
            <td class="small text-muted">${tglMasuk}</td>
            <td>${statusBadge}</td>
            <td class="text-center">
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-primary rounded-pill me-1 btn-edit-inv" onclick="openEditById(${i.id_inventori})" title="Edit Inventori">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </button>
                    <button type="button" class="btn btn-outline-danger rounded-pill" onclick="confirmHapusInventori(${i.id_inventori}, '${escapeHtml(namaBahan)}')" title="Hapus Inventori">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </div>
            </td>
        </tr>`;
    });

    tbody.innerHTML = html;
}

function escapeHtml(text) {
    if(!text) return '';
    return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
}

function confirmHapusInventori(id, nama) {
    Swal.fire({
        title: 'Hapus Inventori?',
        text: 'Data yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "<?= base_url('admin/ajax_hapus_inventori'); ?>",
                type: "POST",
                data: { id_inventori: id },
                dataType: "JSON",
                success: function(res) {
                    if(res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: res.title || 'Berhasil',
                            text: res.message || 'Data inventori berhasil dihapus.',
                            confirmButtonColor: '#F78FB3'
                        });
                        reloadInventoriTable();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: res.title || 'Gagal',
                            text: res.message || 'Gagal menghapus data inventori.',
                            confirmButtonColor: '#d33'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan sistem saat menghapus data inventori.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
}

document.addEventListener("DOMContentLoaded", function() {
    // 1. Submit Handler for Form Tambah Inventori
    const formTambah = document.getElementById('formTambahInventori');
    if (formTambah) {
        formTambah.addEventListener('submit', function(e) {
            e.preventDefault();

            const btnSimpan = document.getElementById('btnSimpanTambahInventori');
            const nama = formTambah.querySelector('input[name="nama_bahan"]').value.trim();
            const kategori = formTambah.querySelector('select[name="kategori"]').value.trim();
            const stok = formTambah.querySelector('input[name="stok"]').value.trim();
            const satuan = formTambah.querySelector('select[name="satuan"]').value.trim();
            const harga = formTambah.querySelector('input[name="harga_satuan"]').value.trim();
            const supplier = formTambah.querySelector('input[name="supplier"]').value.trim();
            const tglMasuk = formTambah.querySelector('input[name="tgl_masuk"]').value.trim();

            // Validate Empty Fields
            if (!nama || !kategori || !stok || !satuan || !harga || !supplier || !tglMasuk) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap',
                    text: 'Silakan lengkapi seluruh data inventori.',
                    confirmButtonColor: '#f39c12'
                });
                return;
            }

            // Validate Jumlah / Stok (numeric non-negative)
            if (isNaN(stok) || Number(stok) < 0 || !/^\d+$/.test(stok)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Jumlah Tidak Valid',
                    text: 'Jumlah inventori hanya boleh berupa angka.',
                    confirmButtonColor: '#d33'
                });
                return;
            }

            // Validate Harga (numeric non-negative)
            if (isNaN(harga) || Number(harga) < 0 || !/^\d+$/.test(harga)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format Harga Tidak Valid',
                    text: 'Harga hanya boleh berupa angka.',
                    confirmButtonColor: '#d33'
                });
                return;
            }

            // Prevent Double Submit
            btnSimpan.disabled = true;
            btnSimpan.querySelector('.btn-text').classList.add('d-none');
            btnSimpan.querySelector('.btn-spinner').classList.remove('d-none');

            const formData = $(formTambah).serialize();

            $.ajax({
                url: formTambah.action,
                type: "POST",
                data: formData,
                dataType: "JSON",
                success: function(res) {
                    btnSimpan.disabled = false;
                    btnSimpan.querySelector('.btn-text').classList.remove('d-none');
                    btnSimpan.querySelector('.btn-spinner').classList.add('d-none');

                    if (res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: res.title || 'Berhasil',
                            text: res.message || 'Data inventori berhasil ditambahkan.',
                            confirmButtonColor: '#F78FB3'
                        });
                        const modalEl = document.getElementById('modalTambahInventori');
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if(modal) modal.hide();
                        formTambah.reset();
                        reloadInventoriTable();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: res.title || 'Gagal',
                            text: res.message || 'Gagal menambahkan data inventori.',
                            confirmButtonColor: '#d33'
                        });
                    }
                },
                error: function(xhr) {
                    btnSimpan.disabled = false;
                    btnSimpan.querySelector('.btn-text').classList.remove('d-none');
                    btnSimpan.querySelector('.btn-spinner').classList.add('d-none');

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan sistem saat menyimpan data inventori.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        });
    }

    // 2. Submit Handler for Form Edit Inventori
    const formEdit = document.getElementById('formEditInventori');
    if (formEdit) {
        formEdit.addEventListener('submit', function(e) {
            e.preventDefault();

            const btnSimpan = document.getElementById('btnSimpanEditInventori');
            const idInv = formEdit.querySelector('input[name="id_inventori"]').value.trim();
            const nama = formEdit.querySelector('input[name="nama_bahan"]').value.trim();
            const kategori = formEdit.querySelector('select[name="kategori"]').value.trim();
            const stok = formEdit.querySelector('input[name="stok"]').value.trim();
            const satuan = formEdit.querySelector('select[name="satuan"]').value.trim();
            const harga = formEdit.querySelector('input[name="harga_satuan"]').value.trim();
            const supplier = formEdit.querySelector('input[name="supplier"]').value.trim();
            const tglMasuk = formEdit.querySelector('input[name="tgl_masuk"]').value.trim();

            if (!idInv) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'ID Inventori tidak ditemukan.',
                    confirmButtonColor: '#d33'
                });
                return;
            }

            // Validate Empty Fields
            if (!nama || !kategori || !stok || !satuan || !harga || !supplier || !tglMasuk) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap',
                    text: 'Silakan lengkapi seluruh data inventori.',
                    confirmButtonColor: '#f39c12'
                });
                return;
            }

            // Validate Jumlah / Stok (numeric non-negative)
            if (isNaN(stok) || Number(stok) < 0 || !/^\d+$/.test(stok)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Jumlah Tidak Valid',
                    text: 'Jumlah inventori hanya boleh berupa angka.',
                    confirmButtonColor: '#d33'
                });
                return;
            }

            // Validate Harga (numeric non-negative)
            if (isNaN(harga) || Number(harga) < 0 || !/^\d+$/.test(harga)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format Harga Tidak Valid',
                    text: 'Harga hanya boleh berupa angka.',
                    confirmButtonColor: '#d33'
                });
                return;
            }

            // Prevent Double Submit
            btnSimpan.disabled = true;
            btnSimpan.querySelector('.btn-text').classList.add('d-none');
            btnSimpan.querySelector('.btn-spinner').classList.remove('d-none');

            const formData = $(formEdit).serialize();

            $.ajax({
                url: formEdit.action,
                type: "POST",
                data: formData,
                dataType: "JSON",
                success: function(res) {
                    btnSimpan.disabled = false;
                    btnSimpan.querySelector('.btn-text').classList.remove('d-none');
                    btnSimpan.querySelector('.btn-spinner').classList.add('d-none');

                    if (res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: res.title || 'Berhasil',
                            text: res.message || 'Data inventori berhasil diperbarui.',
                            confirmButtonColor: '#F78FB3'
                        });
                        const modalEl = document.getElementById('modalEditInventori');
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if(modal) modal.hide();
                        reloadInventoriTable();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: res.title || 'Gagal',
                            text: res.message || 'Gagal memperbarui data inventori.',
                            confirmButtonColor: '#d33'
                        });
                    }
                },
                error: function() {
                    btnSimpan.disabled = false;
                    btnSimpan.querySelector('.btn-text').classList.remove('d-none');
                    btnSimpan.querySelector('.btn-spinner').classList.add('d-none');

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan sistem saat memperbarui data inventori.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        });
    }
});
</script>