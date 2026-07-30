<div class="container-fluid p-4">

    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-box-seam text-danger me-2"></i>Manajemen Pemesanan Catering</h3>
            <p class="text-muted small mb-0">Kelola permintaan catering, konfirmasi status, dan pantau pendapatan catering.</p>
        </div>
        <a href="<?= base_url('admin/laporan_catering'); ?>" class="btn btn-outline-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan Catering
        </a>
    </div>

    <!-- Alert Notifications -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- 6 Dashboard Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white h-100">
                <small class="text-muted fw-bold d-block mb-1">Total Permintaan</small>
                <h3 class="fw-extrabold text-dark mb-0" id="stat-total"><?= $stats['total_permintaan']; ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-warning-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">Menunggu</small>
                <h3 class="fw-extrabold text-warning-emphasis mb-0" id="stat-menunggu"><?= $stats['menunggu_konfirmasi']; ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-info-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">Diproses</small>
                <h3 class="fw-extrabold text-info-emphasis mb-0" id="stat-diproses"><?= $stats['diproses']; ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-success-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">Selesai</small>
                <h3 class="fw-extrabold text-success mb-0" id="stat-selesai"><?= $stats['selesai']; ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-danger-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">Ditolak</small>
                <h3 class="fw-extrabold text-danger mb-0" id="stat-ditolak"><?= $stats['ditolak']; ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-primary-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">Pendapatan Catering</small>
                <h5 class="fw-extrabold text-primary-custom mb-0 mt-1" id="stat-pendapatan"><?= $stats['total_pendapatan_formatted']; ?></h5>
            </div>
        </div>
    </div>

    <!-- Main Data Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Daftar Pemesanan Catering</h5>
            
            <div class="d-flex gap-2">
                <select id="filterStatus" class="form-select form-select-sm rounded-pill px-3" style="width: 200px;" onchange="location = this.value;">
                    <?php 
                        $cur_stat = $this->input->get('status') ?: 'Semua';
                        $options = ['Semua', 'Menunggu Konfirmasi', 'Disetujui', 'Diproses', 'Siap Dikirim', 'Selesai', 'Ditolak'];
                        foreach($options as $opt):
                    ?>
                        <option value="<?= base_url('admin/catering' . ($opt !== 'Semua' ? '?status=' . urlencode($opt) : '')); ?>" <?= $cur_stat == $opt ? 'selected' : ''; ?>>
                            Status: <?= $opt; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tableCateringAdmin">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">No. Catering</th>
                            <th class="py-3">Customer</th>
                            <th class="py-3">Paket</th>
                            <th class="py-3 text-center">Porsi</th>
                            <th class="py-3">Total Harga</th>
                            <th class="py-3">Tanggal Acara</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-end" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($catering_list)): foreach($catering_list as $c): ?>
                            <tr>
                                <td class="px-4 fw-bold text-dark">
                                    <?= htmlspecialchars($c->no_catering ?: ('CAT-' . $c->id_catering)); ?>
                                    <small class="d-block text-muted fw-normal" style="font-size:0.75rem;"><?= date('d/m/Y H:i', strtotime($c->created_at ?: date('Y-m-d H:i:s'))); ?></small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block"><?= htmlspecialchars($c->nama_pemesan); ?></strong>
                                    <small class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i> <?= htmlspecialchars($c->no_telp); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-pastel-pink text-primary-custom rounded-pill px-3 py-1"><?= htmlspecialchars($c->nama_paket); ?></span>
                                    <small class="d-block text-muted" style="font-size:0.75rem;"><?= htmlspecialchars($c->jenis_acara); ?></small>
                                </td>
                                <td class="text-center fw-bold">
                                    <?= (int)$c->jumlah_porsi; ?> Porsi
                                </td>
                                <td>
                                    <strong class="text-primary-custom">Rp <?= number_format($c->total_harga, 0, ',', '.'); ?></strong>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark"><?= date('d M Y', strtotime($c->tgl_acara)); ?></span>
                                    <small class="d-block text-muted" style="font-size:0.75rem;">Jam: <?= htmlspecialchars($c->jam_acara ?: '10:00'); ?></small>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        $badge = 'bg-secondary';
                                        $st = $c->status ?: 'Menunggu Konfirmasi';
                                        if ($st == 'Selesai') $badge = 'bg-success';
                                        else if ($st == 'Diproses' || $st == 'Disetujui') $badge = 'bg-warning text-dark';
                                        else if ($st == 'Siap Dikirim') $badge = 'bg-info text-dark';
                                        else if ($st == 'Menunggu Konfirmasi' || $st == 'Menunggu Konfirmasi Admin') $badge = 'bg-primary';
                                        else if ($st == 'Ditolak') $badge = 'bg-danger';
                                    ?>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-sm <?= $badge; ?> rounded-pill px-3 py-1 dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown">
                                            <?= $st; ?>
                                        </button>
                                        <ul class="dropdown-menu shadow rounded-3">
                                            <li><a class="dropdown-item text-primary" href="#" onclick="updateCateringStatus(<?= $c->id_catering; ?>, 'Menunggu Konfirmasi'); return false;">Menunggu Konfirmasi</a></li>
                                            <li><a class="dropdown-item text-info" href="#" onclick="updateCateringStatus(<?= $c->id_catering; ?>, 'Disetujui'); return false;">✔ Setujui</a></li>
                                            <li><a class="dropdown-item text-warning" href="#" onclick="updateCateringStatus(<?= $c->id_catering; ?>, 'Diproses'); return false;">🔥 Diproses</a></li>
                                            <li><a class="dropdown-item text-primary" href="#" onclick="updateCateringStatus(<?= $c->id_catering; ?>, 'Siap Dikirim'); return false;">🛵 Siap Dikirim</a></li>
                                            <li><a class="dropdown-item text-success fw-bold" href="#" onclick="updateCateringStatus(<?= $c->id_catering; ?>, 'Selesai'); return false;">✅ Selesai</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="#" onclick="updateCateringStatus(<?= $c->id_catering; ?>, 'Ditolak'); return false;">✖ Tolak</a></li>
                                        </ul>
                                    </div>
                                </td>
                                <td class="px-4 text-end">
                                    <div class="btn-group gap-1">
                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalDetailCatering<?= $c->id_catering; ?>" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditCatering<?= $c->id_catering; ?>" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="<?= base_url('admin/hapus_catering/' . $c->id_catering); ?>" class="btn btn-sm btn-outline-danger btn-hapus-catering" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Detail Catering -->
                            <div class="modal fade" id="modalDetailCatering<?= $c->id_catering; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                        <div class="modal-header bg-pastel-pink border-0">
                                            <h5 class="modal-title fw-bold text-dark"><i class="bi bi-box-seam me-2"></i>Detail Pemesanan Catering</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="row g-3 mb-4">
                                                <div class="col-md-6">
                                                    <small class="text-muted d-block">Nomor Catering</small>
                                                    <strong class="text-dark fs-6"><?= htmlspecialchars($c->no_catering ?: ('CAT-' . $c->id_catering)); ?></strong>
                                                </div>
                                                <div class="col-md-6 text-md-end">
                                                    <small class="text-muted d-block">Status Pemesanan</small>
                                                    <span class="badge <?= $badge; ?> rounded-pill px-3 py-2 fs-6"><?= $c->status; ?></span>
                                                </div>
                                            </div>

                                            <div class="card bg-light border-0 rounded-3 p-3 mb-4">
                                                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person-fill text-primary-custom me-2"></i>Biodata Pemesan</h6>
                                                <div class="row g-2 small">
                                                    <div class="col-md-6"><strong>Nama Pemesan:</strong> <?= htmlspecialchars($c->nama_pemesan); ?></div>
                                                    <div class="col-md-6"><strong>Nomor WhatsApp:</strong> <?= htmlspecialchars($c->no_telp); ?></div>
                                                    <div class="col-md-6"><strong>Email Pemesan:</strong> <?= htmlspecialchars($c->email ?: '-'); ?></div>
                                                    <div class="col-md-6"><strong>Jenis Acara:</strong> <?= htmlspecialchars($c->jenis_acara); ?></div>
                                                </div>
                                            </div>

                                            <div class="card bg-light border-0 rounded-3 p-3 mb-4">
                                                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-bag-check-fill text-primary-custom me-2"></i>Rincian Paket & Harga</h6>
                                                <div class="row g-2 small">
                                                    <div class="col-md-6"><strong>Paket Catering:</strong> <?= htmlspecialchars($c->nama_paket); ?></div>
                                                    <div class="col-md-6"><strong>Jumlah Porsi:</strong> <?= (int)$c->jumlah_porsi; ?> Porsi</div>
                                                    <div class="col-md-6"><strong>Harga Per Porsi:</strong> Rp <?= number_format($c->harga_satuan, 0, ',', '.'); ?></div>
                                                    <div class="col-md-6"><strong>Total Harga:</strong> <strong class="text-primary-custom fs-6">Rp <?= number_format($c->total_harga, 0, ',', '.'); ?></strong></div>
                                                    <div class="col-md-6"><strong>Tanggal Acara:</strong> <?= date('d F Y', strtotime($c->tgl_acara)); ?></div>
                                                    <div class="col-md-6"><strong>Jam Acara:</strong> <?= htmlspecialchars($c->jam_acara ?: '10:00'); ?> WIB</div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <strong class="d-block mb-1 small">Alamat Lengkap Acara:</strong>
                                                <p class="text-muted bg-light p-3 rounded-3 small mb-0"><?= nl2br(htmlspecialchars($c->alamat_lengkap)); ?></p>
                                            </div>

                                            <?php if(!empty($c->lokasi_maps)): ?>
                                            <div class="mb-3">
                                                <strong class="d-block mb-1 small">Lokasi Google Maps:</strong>
                                                <a href="<?= htmlspecialchars($c->lokasi_maps); ?>" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill">
                                                    <i class="bi bi-geo-alt-fill me-1"></i> Buka Google Maps
                                                </a>
                                            </div>
                                            <?php endif; ?>

                                            <?php if(!empty($c->catatan_tambahan)): ?>
                                            <div class="mb-0">
                                                <strong class="d-block mb-1 small">Catatan Tambahan:</strong>
                                                <p class="text-muted bg-light p-3 rounded-3 small mb-0"><?= nl2br(htmlspecialchars($c->catatan_tambahan)); ?></p>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="modal-footer border-0 bg-light">
                                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                            <a href="https://wa.me/62<?= preg_replace('/^0/', '', $c->no_telp); ?>?text=<?= urlencode('Halo Kak ' . $c->nama_pemesan . ', kami dari Ayam Geprek Maseko mengonfirmasi pesanan catering ' . $c->no_catering . '.'); ?>" target="_blank" class="btn btn-success rounded-pill px-4 fw-bold">
                                                <i class="bi bi-whatsapp me-1"></i> Hubungi Pemesan
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Edit Catering -->
                            <div class="modal fade" id="modalEditCatering<?= $c->id_catering; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                        <form action="<?= base_url('admin/edit_catering/' . $c->id_catering); ?>" method="post">
                                            <div class="modal-header bg-pastel-pink border-0">
                                                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square me-2"></i>Edit Pemesanan Catering</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Paket Catering</label>
                                                        <input type="text" name="nama_paket" class="form-control rounded-3" value="<?= htmlspecialchars($c->nama_paket); ?>" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Jumlah Porsi</label>
                                                        <input type="number" name="jumlah_porsi" class="form-control rounded-3" value="<?= (int)$c->jumlah_porsi; ?>" required min="1">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Harga Per Porsi (Rp)</label>
                                                        <input type="number" name="harga_satuan" class="form-control rounded-3" value="<?= (int)$c->harga_satuan; ?>" required min="0">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Status Pesanan</label>
                                                        <select name="status" class="form-select rounded-3">
                                                            <option value="Menunggu Konfirmasi" <?= $c->status == 'Menunggu Konfirmasi' ? 'selected' : ''; ?>>Menunggu Konfirmasi</option>
                                                            <option value="Disetujui" <?= $c->status == 'Disetujui' ? 'selected' : ''; ?>>Disetujui</option>
                                                            <option value="Diproses" <?= $c->status == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                                            <option value="Siap Dikirim" <?= $c->status == 'Siap Dikirim' ? 'selected' : ''; ?>>Siap Dikirim</option>
                                                            <option value="Selesai" <?= $c->status == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                                            <option value="Ditolak" <?= $c->status == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Tanggal Acara</label>
                                                        <input type="date" name="tgl_acara" class="form-control rounded-3" value="<?= $c->tgl_acara; ?>" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Jam Acara</label>
                                                        <input type="time" name="jam_acara" class="form-control rounded-3" value="<?= $c->jam_acara ?: '10:00'; ?>" required>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-bold small">Catatan Tambahan</label>
                                                        <textarea name="catatan_tambahan" class="form-control rounded-3" rows="3"><?= htmlspecialchars($c->catatan_tambahan); ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 bg-light">
                                                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary-custom rounded-pill px-4 fw-bold">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-seam display-1 d-block mb-2 text-muted opacity-50"></i>
                                    Belum ada data pemesanan catering.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. DataTables Init if available
    if (typeof $.fn.DataTable !== 'undefined') {
        $('#tableCateringAdmin').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json' },
            order: [[0, 'desc']]
        });
    }

    // 2. SweetAlert2 Delete Confirmation
    document.querySelectorAll('.btn-hapus-catering').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            Swal.fire({
                title: 'Yakin ingin menghapus data catering?',
                text: "Data yang dihapus tidak dapat dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
});

// 3. Quick Status Update via AJAX
function updateCateringStatus(idCatering, statusText) {
    Swal.fire({
        title: 'Ubah Status Catering?',
        text: `Ubah status pesanan menjadi "${statusText}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#B76E79',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Ubah',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('<?= base_url("admin/update_status_catering"); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id_catering=${idCatering}&status=${encodeURIComponent(statusText)}`
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        confirmButtonColor: '#B76E79'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: res.message,
                        confirmButtonColor: '#B76E79'
                    });
                }
            })
            .catch(err => console.error(err));
        }
    });
}
</script>
