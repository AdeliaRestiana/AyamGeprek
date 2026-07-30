<style>
    .promo-hero {
        background: linear-gradient(135deg, #FFF8FA 0%, #FDCEDF 50%, #F78FB3 100%);
        border-radius: 24px;
        padding: 3rem 2rem;
        box-shadow: 0 10px 30px rgba(247, 143, 179, 0.15);
    }
    .promo-card {
        border-radius: 20px;
        border: none;
        transition: all 0.3s ease;
        background: #ffffff;
        box-shadow: 0 8px 25px rgba(0,0,0,0.04);
        overflow: hidden;
    }
    .promo-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(247, 143, 179, 0.2);
    }
    .promo-card-expired {
        opacity: 0.6;
        filter: grayscale(40%);
    }
    .promo-card-img {
        height: 200px;
        object-fit: cover;
        width: 100%;
        transition: transform 0.5s ease;
    }
    .promo-card:hover .promo-card-img {
        transform: scale(1.05);
    }
    .badge-promo-tag {
        background: linear-gradient(135deg, #F78FB3, #F36FA3);
        color: white;
        font-weight: 600;
        padding: 0.4rem 1rem;
        border-radius: 50px;
        font-size: 0.8rem;
    }
    .btn-klaim-voucher {
        background: linear-gradient(135deg, #F78FB3 0%, #F36FA3 100%);
        color: white;
        border: none;
        font-weight: 600;
        border-radius: 50px;
        padding: 0.5rem 1.25rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(247, 143, 179, 0.3);
    }
    .btn-klaim-voucher:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(247, 143, 179, 0.45);
        color: white;
    }
    .guide-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #FCE4EC;
        color: #B76E79;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin: 0 auto 1rem;
    }
</style>

<div class="container py-4">
    <!-- Hero Section -->
    <section class="promo-hero mb-5" data-aos="fade-up">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <span class="badge badge-promo-tag mb-3">🔥 Penawaran Spesial</span>
                <h1 class="display-5 fw-bold text-dark mb-3">Promo & Voucher Eksklusif Ayam Geprek Maseko</h1>
                <p class="lead text-muted mb-4">Nikmati kelezatan hidangan Ayam Geprek Maseko dengan penawaran diskon terbaik. Klaim voucher promo favorit Anda sekarang!</p>
                <div class="d-flex gap-3">
                    <a href="<?= base_url('katalog'); ?>" class="btn btn-primary-custom px-4 py-2 rounded-pill shadow-sm fw-bold">Jelajahi Menu</a>
                    <a href="#daftar-promo" class="btn btn-outline-primary-custom px-4 py-2 rounded-pill fw-bold">Lihat Semua Promo</a>
                </div>
            </div>
            <div class="col-lg-5 text-center" data-aos="zoom-in" data-aos-delay="200">
                <img src="<?= base_url('assets/images/hero-ayam.png'); ?>" alt="Promo Ayam Geprek Maseko" class="img-fluid rounded-4" style="max-height: 280px; object-fit: contain;" onerror="this.src='<?= base_url('assets/images/default.jpg'); ?>'">
            </div>
        </div>
    </section>

    <!-- Grid Daftar Promo & Voucher -->
    <section id="daftar-promo" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1" style="color: #4E342E;">🎁 Promo & Voucher Terbaru</h3>
                <p class="text-muted small mb-0">Status promo diperbarui otomatis secara realtime berdasarkan tanggal.</p>
            </div>
        </div>

        <div class="row g-4">
            <?php 
            $today = date('Y-m-d');
            if(!empty($promos)): 
                foreach($promos as $p): 
                    $is_claimed = in_array((int)$p->id_promo, $claimed_ids);
                    
                    // Determine Status automatically based on DB dates
                    $status_type = 'active';
                    if ($today < $p->tanggal_mulai) {
                        $status_type = 'upcoming';
                    } else if ($today > $p->tanggal_selesai) {
                        $status_type = 'expired';
                    }
            ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
                    <div class="card promo-card h-100 <?= $status_type == 'expired' ? 'promo-card-expired' : ''; ?>">
                        <div class="position-relative overflow-hidden">
                            <img src="<?= base_url('assets/images/promo/'.($p->gambar ?: 'default.jpg')); ?>" class="promo-card-img" alt="<?= htmlspecialchars($p->judul_promo); ?>" onerror="this.src='<?= base_url('assets/images/default.jpg'); ?>'">
                            
                            <!-- Automatic Status Badge -->
                            <div class="position-absolute top-0 end-0 m-3 d-flex flex-column align-items-end gap-1">
                                <?php if($status_type == 'active'): ?>
                                    <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-check-circle me-1"></i> Promo Aktif</span>
                                <?php elseif($status_type == 'upcoming'): ?>
                                    <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-clock me-1"></i> Segera Hadir</span>
                                <?php else: ?>
                                    <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-x-circle me-1"></i> Promo Berakhir</span>
                                <?php endif; ?>
                            </div>

                            <span class="position-absolute bottom-0 start-0 m-3 badge bg-danger rounded-pill px-3 py-2 shadow-sm">
                                Diskon <?= htmlspecialchars($p->diskon); ?><?= ($p->diskon <= 100) ? '%' : ''; ?>
                            </span>
                        </div>

                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 small"><?= htmlspecialchars($p->jenis_promo); ?></span>
                                <small class="text-muted"><i class="bi bi-calendar-event me-1"></i> <?= date('d M', strtotime($p->tanggal_mulai)); ?> - <?= date('d M Y', strtotime($p->tanggal_selesai)); ?></small>
                            </div>
                            <h5 class="card-title fw-bold text-dark mb-2"><?= htmlspecialchars($p->judul_promo); ?></h5>
                            <p class="card-text text-muted small flex-grow-1 mb-4"><?= htmlspecialchars($p->deskripsi); ?></p>
                            
                            <div class="d-flex gap-2 align-items-center mt-auto">
                                <?php if($status_type == 'upcoming'): ?>
                                    <button class="btn btn-secondary rounded-pill px-4 w-100 fw-bold" disabled>
                                        <i class="bi bi-clock me-1"></i> Belum Dimulai
                                    </button>
                                <?php elseif($status_type == 'expired'): ?>
                                    <button class="btn btn-secondary rounded-pill px-4 w-100 fw-bold" disabled>
                                        <i class="bi bi-x-circle me-1"></i> Promo Berakhir
                                    </button>
                                <?php else: ?>
                                    <?php if($is_claimed): ?>
                                        <button class="btn btn-secondary rounded-pill px-4 w-100 fw-bold" disabled>
                                            <i class="bi bi-check-circle-fill me-1"></i> Sudah Diklaim
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-klaim-voucher w-100 fw-bold btn-claim-<?= $p->id_promo; ?>" onclick="klaimVoucher(<?= $p->id_promo; ?>, this)">
                                            <i class="bi bi-ticket-perforated me-1"></i> Klaim Voucher
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-ticket-detailed display-1 text-muted mb-3 d-block"></i>
                    <h5 class="fw-bold text-muted">Belum Ada Promo Saat Ini</h5>
                    <p class="text-muted">Pantau terus halaman ini untuk mendapatkan promo dan voucher menarik berikutnya!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Guide Section -->
    <section class="bg-white rounded-4 p-4 p-md-5 border shadow-sm my-5" data-aos="fade-up">
        <h4 class="fw-bold text-center mb-4" style="color: #4E342E;">💡 Cara Menggunakan Voucher Promo</h4>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="guide-icon"><i class="bi bi-card-checklist"></i></div>
                <h6 class="fw-bold">1. Pilih Promo</h6>
                <p class="text-muted small mb-0">Temukan promo atau voucher diskon yang sedang aktif.</p>
            </div>
            <div class="col-md-4">
                <div class="guide-icon"><i class="bi bi-hand-index-thumb"></i></div>
                <h6 class="fw-bold">2. Klaim Voucher</h6>
                <p class="text-muted small mb-0">Klik tombol "Klaim Voucher" untuk menyimpan voucher ke akun Anda.</p>
            </div>
            <div class="col-md-4">
                <div class="guide-icon"><i class="bi bi-cart-check"></i></div>
                <h6 class="fw-bold">3. Gunakan saat Checkout</h6>
                <p class="text-muted small mb-0">Pilih voucher yang sudah diklaim saat checkout dan dapatkan diskonnya!</p>
            </div>
        </div>
    </section>
</div>

<script>
function klaimVoucher(idPromo, btnElement) {
    <?php if(!$this->session->userdata('customer_login')): ?>
        Swal.fire({
            title: 'Login Diperlukan',
            text: 'Silakan login terlebih dahulu untuk mengklaim voucher promo ini.',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Login Sekarang',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#F78FB3'
        }).then((res) => {
            if (res.isConfirmed) {
                window.location.href = '<?= base_url('login'); ?>';
            }
        });
        return;
    <?php endif; ?>

    btnElement.disabled = true;
    const originalText = btnElement.innerHTML;
    btnElement.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengklaim...';

    const formData = new FormData();
    formData.append('id_promo', idPromo);

    fetch('<?= base_url('promo/klaim_voucher'); ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Klaim! 🎁',
                text: 'Voucher berhasil diklaim.',
                timer: 2000,
                showConfirmButton: false
            });

            // Update UI Realtime without reload
            btnElement.className = 'btn btn-secondary rounded-pill px-4 w-100 fw-bold';
            btnElement.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Sudah Diklaim';
            btnElement.disabled = true;
        } else {
            btnElement.disabled = false;
            btnElement.innerHTML = originalText;
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: data.message });
        }
    }).catch(err => {
        console.error(err);
        btnElement.disabled = false;
        btnElement.innerHTML = originalText;
        Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem.' });
    });
}
</script>
