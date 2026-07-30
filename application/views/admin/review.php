<div class="container-fluid p-4">

    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-star-fill text-warning me-2"></i>Kelola Review & Rating Customer</h3>
            <p class="text-muted small mb-0">Pantau ulasan pelanggan, moderasi penayangan, dan berikan balasan apresiasi.</p>
        </div>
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

    <!-- 5 Dashboard Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white h-100">
                <small class="text-muted fw-bold d-block mb-1">Total Review</small>
                <h3 class="fw-extrabold text-dark mb-0"><?= $stats['total_reviews']; ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-warning-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">Rating Rata-Rata Total</small>
                <h3 class="fw-extrabold text-warning-emphasis mb-0"><?= $stats['avg_rating_total']; ?> ⭐</h3>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-info-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">Review Hari Ini</small>
                <h3 class="fw-extrabold text-info-emphasis mb-0"><?= $stats['reviews_today']; ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-success-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">Rating Tertinggi</small>
                <strong class="text-success d-block small text-truncate" title="<?= htmlspecialchars($stats['top_product_name']); ?>"><?= htmlspecialchars($stats['top_product_name']); ?></strong>
                <small class="fw-bold text-dark"><?= $stats['top_product_rating']; ?></small>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-danger-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">Rating Terendah</small>
                <strong class="text-danger d-block small text-truncate" title="<?= htmlspecialchars($stats['low_product_name']); ?>"><?= htmlspecialchars($stats['low_product_name']); ?></strong>
                <small class="fw-bold text-dark"><?= $stats['low_product_rating']; ?></small>
            </div>
        </div>
    </div>

    <!-- Main Data Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Daftar Ulasan & Rating Customer</h5>
            
            <div>
                <select id="filterStatusReview" class="form-select form-select-sm rounded-pill px-3" style="width: 200px;" onchange="location = this.value;">
                    <?php 
                        $cur_st = $this->input->get('status') ?: 'Semua';
                        $opts = ['Semua', 'tampil', 'sembunyi'];
                        foreach($opts as $o):
                    ?>
                        <option value="<?= base_url('admin/review' . ($o !== 'Semua' ? '?status=' . $o : '')); ?>" <?= $cur_st == $o ? 'selected' : ''; ?>>
                            Status: <?= ucfirst($o); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tableReviewAdmin">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">Customer</th>
                            <th class="py-3">Produk</th>
                            <th class="py-3 text-center">Rating</th>
                            <th class="py-3" style="min-width: 250px;">Ulasan & Lampiran</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-end" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($reviews)): foreach($reviews as $r): ?>
                            <tr>
                                <td class="px-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= !empty($r->foto_customer) ? base_url('assets/img/profil/' . $r->foto_customer) : 'https://ui-avatars.com/api/?name=' . urlencode($r->nama_customer ?: 'User'); ?>" class="rounded-circle border" width="36" height="36" style="object-fit:cover;">
                                        <strong class="text-dark small"><?= htmlspecialchars($r->nama_customer ?: 'Customer Maseko'); ?></strong>
                                    </div>
                                </td>
                                <td>
                                    <strong class="text-dark small d-block"><?= htmlspecialchars($r->nama_produk ?: 'Produk Maseko'); ?></strong>
                                </td>
                                <td class="text-center">
                                    <div class="text-warning small fw-bold">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="bi bi-star<?= ($i <= $r->rating) ? '-fill' : ''; ?>"></i>
                                        <?php endfor; ?>
                                        <span class="text-dark ms-1">(<?= (int)$r->rating; ?>)</span>
                                    </div>
                                </td>
                                <td>
                                    <p class="mb-1 text-dark small"><?= nl2br(htmlspecialchars($r->review)); ?></p>
                                    
                                    <?php if(!empty($r->gambar)): ?>
                                        <a href="<?= base_url('assets/images/reviews/' . $r->gambar); ?>" target="_blank" class="d-inline-block me-2">
                                            <img src="<?= base_url('assets/images/reviews/' . $r->gambar); ?>" class="rounded-3 border" width="50" height="50" style="object-fit:cover;">
                                        </a>
                                    <?php endif; ?>

                                    <?php if(!empty($r->video)): ?>
                                        <a href="<?= base_url('assets/images/reviews/' . $r->video); ?>" target="_blank" class="badge bg-dark text-white text-decoration-none rounded-pill px-2 py-1 small">
                                            <i class="bi bi-play-circle-fill me-1"></i> Video
                                        </a>
                                    <?php endif; ?>

                                    <?php if(!empty($r->balasan_admin)): ?>
                                        <div class="bg-light border-start border-4 border-primary p-2 mt-2 rounded-2 small">
                                            <strong class="text-primary-custom d-block" style="font-size:0.75rem;"><i class="bi bi-reply-fill me-1"></i> Balasan Admin:</strong>
                                            <span class="text-muted" style="font-size:0.75rem;"><?= htmlspecialchars($r->balasan_admin); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted"><?= date('d/m/Y H:i', strtotime($r->created_at)); ?></small>
                                </td>
                                <td class="text-center">
                                    <?php if($r->status == 'tampil'): ?>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1"><i class="bi bi-eye-fill me-1"></i> Tampil</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1"><i class="bi bi-eye-slash-fill me-1"></i> Sembunyi</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 text-end">
                                    <div class="btn-group gap-1">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalBalasReview<?= $r->id; ?>" title="Balas Review">
                                            <i class="bi bi-reply-fill"></i>
                                        </button>
                                        <a href="<?= base_url('admin/toggle_status_review/' . $r->id); ?>" class="btn btn-sm <?= $r->status == 'tampil' ? 'btn-outline-warning' : 'btn-outline-success'; ?>" title="Toggle Tampil/Sembunyi">
                                            <i class="bi bi-power"></i>
                                        </a>
                                        <a href="<?= base_url('admin/hapus_review_admin/' . $r->id); ?>" class="btn btn-sm btn-outline-danger btn-hapus-review" title="Hapus Review">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Balas Review -->
                            <div class="modal fade" id="modalBalasReview<?= $r->id; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                        <form action="<?= base_url('admin/balas_review/' . $r->id); ?>" method="post">
                                            <div class="modal-header bg-pastel-pink border-0">
                                                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-reply-fill me-2"></i>Balas Review Customer</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3 bg-light p-3 rounded-3">
                                                    <strong class="text-dark d-block"><?= htmlspecialchars($r->nama_customer ?: 'Customer'); ?></strong>
                                                    <div class="text-warning small mb-1">
                                                        <?php for($i=1; $i<=5; $i++): ?>
                                                            <i class="bi bi-star<?= ($i <= $r->rating) ? '-fill' : ''; ?>"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                    <p class="text-muted small mb-0">"<?= htmlspecialchars($r->review); ?>"</p>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold small">Isi Balasan Admin</label>
                                                    <textarea name="balasan_admin" class="form-control rounded-3" rows="4" placeholder="Tuliskan apresiasi atau penjelasan balasan admin..." required><?= htmlspecialchars($r->balasan_admin ?: ''); ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 bg-light">
                                                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary-custom rounded-pill px-4 fw-bold">Kirim Balasan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-star display-1 d-block mb-2 text-muted opacity-50"></i>
                                    Belum ada data ulasan customer.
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
    if (typeof $.fn.DataTable !== 'undefined') {
        $('#tableReviewAdmin').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json' },
            order: [[4, 'desc']]
        });
    }

    document.querySelectorAll('.btn-hapus-review').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            Swal.fire({
                title: 'Hapus Review Customer?',
                text: "Review yang dihapus tidak dapat dikembalikan.",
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
