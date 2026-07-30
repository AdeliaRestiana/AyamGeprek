<div class="container-fluid p-4">

    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-images text-danger me-2"></i>Kelola Hero Banner Slider</h3>
            <p class="text-muted small mb-0">Atur slider banner utama pada halaman beranda customer tanpa perlu mengubah kode.</p>
        </div>
        <button class="btn btn-primary-custom rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBanner">
            <i class="bi bi-plus-lg me-1"></i> Tambah Banner Baru
        </button>
    </div>

    <!-- Alert Success / Error -->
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

    <!-- Banner Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-center" style="width: 70px;">Urutan</th>
                            <th class="py-3" style="width: 120px;">Gambar</th>
                            <th class="py-3">Informasi Slide</th>
                            <th class="py-3 text-center">Warna BG</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-end" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($banners)): foreach($banners as $b): ?>
                            <tr>
                                <td class="px-4 text-center fw-bold text-muted">
                                    <span class="badge bg-secondary rounded-pill px-3 py-2">#<?= $b->urutan; ?></span>
                                </td>
                                <td>
                                    <img src="<?= base_url('assets/images/' . ($b->gambar ?: 'default.jpg')); ?>" 
                                         class="rounded-3 shadow-sm object-fit-cover" 
                                         width="90" height="60" 
                                         onerror="this.src='<?= base_url('assets/images/default.jpg'); ?>'">
                                </td>
                                <td>
                                    <div class="mb-1">
                                        <span class="badge bg-pastel-pink text-primary-custom rounded-pill px-2 py-1 small me-2"><?= htmlspecialchars($b->badge ?: 'Banner'); ?></span>
                                        <strong class="text-dark fs-6"><?= htmlspecialchars($b->judul); ?></strong>
                                    </div>
                                    <?php if(!empty($b->subjudul)): ?>
                                        <small class="fw-bold text-primary-custom d-block mb-1"><?= htmlspecialchars($b->subjudul); ?></small>
                                    <?php endif; ?>
                                    <p class="text-muted small mb-0 text-truncate" style="max-width: 380px;"><?= htmlspecialchars($b->deskripsi); ?></p>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded-3 border" style="background-color: <?= $b->warna_bg ?: '#FFF0F5'; ?>;">
                                        <span class="rounded-circle border" style="width: 16px; height: 16px; background-color: <?= $b->warna_bg ?: '#FFF0F5'; ?>;"></span>
                                        <small class="fw-mono text-dark"><?= $b->warna_bg ?: '#FFF0F5'; ?></small>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php if($b->status == 'aktif'): ?>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i> Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2"><i class="bi bi-x-circle-fill me-1"></i> Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 text-end">
                                    <div class="btn-group gap-1">
                                        <a href="<?= base_url('admin/toggle_hero_banner/' . $b->id); ?>" class="btn btn-sm <?= $b->status == 'aktif' ? 'btn-outline-warning' : 'btn-outline-success'; ?>" title="Ubah Status">
                                            <i class="bi bi-power"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditBanner<?= $b->id; ?>" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="<?= base_url('admin/hapus_hero_banner/' . $b->id); ?>" class="btn btn-sm btn-outline-danger btn-hapus-banner" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Edit Banner -->
                            <div class="modal fade" id="modalEditBanner<?= $b->id; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                        <form action="<?= base_url('admin/edit_hero_banner/' . $b->id); ?>" method="post" enctype="multipart/form-data">
                                            <div class="modal-header bg-pastel-pink border-0">
                                                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square me-2"></i>Edit Hero Banner Slider</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold small">Urutan Slide</label>
                                                        <input type="number" name="urutan" class="form-control rounded-3" value="<?= $b->urutan; ?>" required min="1">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold small">Status Banner</label>
                                                        <select name="status" class="form-select rounded-3">
                                                            <option value="aktif" <?= $b->status == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                                            <option value="nonaktif" <?= $b->status == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold small">Warna Background</label>
                                                        <input type="color" name="warna_bg" class="form-control form-control-color w-100 rounded-3" value="<?= $b->warna_bg ?: '#FFF0F5'; ?>">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Badge Text (Opsional)</label>
                                                        <input type="text" name="badge" class="form-control rounded-3" value="<?= htmlspecialchars($b->badge); ?>" placeholder="Contoh: 🔥 #1 Ayam Geprek Favorit">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Judul Utama Slide</label>
                                                        <input type="text" name="judul" class="form-control rounded-3" value="<?= htmlspecialchars($b->judul); ?>" required placeholder="Contoh: Nikmati Kelezatan">
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label class="form-label fw-bold small">Sub-judul / Highlight Text</label>
                                                        <input type="text" name="subjudul" class="form-control rounded-3" value="<?= htmlspecialchars($b->subjudul); ?>" placeholder="Contoh: Ayam Geprek Autentik Dengan Sambal Legendaris">
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label class="form-label fw-bold small">Deskripsi</label>
                                                        <textarea name="deskripsi" class="form-control rounded-3" rows="3" placeholder="Masukkan deskripsi singkat slide..."><?= htmlspecialchars($b->deskripsi); ?></textarea>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Nama Tombol CTA</label>
                                                        <input type="text" name="nama_tombol" class="form-control rounded-3" value="<?= htmlspecialchars($b->nama_tombol ?: 'Pesan Sekarang'); ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small">Link Tombol CTA</label>
                                                        <input type="text" name="link_tombol" class="form-control rounded-3" value="<?= htmlspecialchars($b->link_tombol ?: 'katalog'); ?>" placeholder="katalog / promo / catering">
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label class="form-label fw-bold small">Ganti Gambar Slide (Opsional)</label>
                                                        <input type="file" name="gambar" class="form-control rounded-3" accept="image/*">
                                                        <small class="text-muted">Gambar saat ini: <?= $b->gambar; ?></small>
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
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-images display-1 d-block mb-2 text-muted opacity-50"></i>
                                    Belum ada banner slider tersimpan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Banner Baru -->
<div class="modal fade" id="modalTambahBanner" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?= base_url('admin/tambah_hero_banner'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-header bg-pastel-pink border-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-plus-circle me-2"></i>Tambah Hero Banner Slider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Urutan Slide</label>
                            <input type="number" name="urutan" class="form-control rounded-3" value="1" required min="1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Status Banner</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="aktif" selected>Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Warna Background</label>
                            <input type="color" name="warna_bg" class="form-control form-control-color w-100 rounded-3" value="#FFF0F5">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Badge Text (Opsional)</label>
                            <input type="text" name="badge" class="form-control rounded-3" placeholder="Contoh: 🆕 Menu Baru">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Judul Utama Slide</label>
                            <input type="text" name="judul" class="form-control rounded-3" required placeholder="Contoh: Ayam Bakar Bumbu Spesial">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold small">Sub-judul / Highlight Text</label>
                            <input type="text" name="subjudul" class="form-control rounded-3" placeholder="Contoh: Dengan Aroma Rempah Nusantara">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold small">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control rounded-3" rows="3" placeholder="Masukkan deskripsi singkat slide..."></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nama Tombol CTA</label>
                            <input type="text" name="nama_tombol" class="form-control rounded-3" value="Pesan Sekarang">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Link Tombol CTA</label>
                            <input type="text" name="link_tombol" class="form-control rounded-3" value="katalog" placeholder="katalog / promo / catering">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold small">Upload Gambar Slide</label>
                            <input type="file" name="gambar" class="form-control rounded-3" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom rounded-pill px-4 fw-bold">Tambah Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-hapus-banner').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            Swal.fire({
                title: 'Hapus Hero Banner?',
                text: "Banner yang dihapus tidak dapat dikembalikan.",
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
</script>