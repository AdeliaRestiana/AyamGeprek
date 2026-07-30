<!-- Swiper.js CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<div class="container mt-4">
    
    <style>
    /* Modern Swiper Hero Custom Styles */
    .hero-swiper-container {
        border-radius: 32px !important;
        overflow: hidden;
        position: relative;
    }
    .hero-card-container {
        border: 1px solid rgba(248, 187, 208, 0.4);
        border-radius: 32px;
        padding: 3.5rem 3rem;
        box-shadow: 0 20px 50px rgba(247, 143, 179, 0.12);
        position: relative;
        overflow: hidden;
        min-height: 520px;
        display: flex;
        align-items: center;
    }
    .hero-glow-bg {
        position: absolute;
        width: 380px;
        height: 380px;
        background: radial-gradient(circle, rgba(247, 143, 179, 0.22) 0%, rgba(255, 255, 255, 0) 70%);
        top: -60px;
        right: -60px;
        border-radius: 50%;
        pointer-events: none;
        z-index: 0;
    }
    .hero-badge-pill {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid #FCE4EC;
        color: #B76E79;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 8px 18px;
        border-radius: 50rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(248, 187, 208, 0.2);
    }
    .hero-title-gradient {
        background: linear-gradient(135deg, #E91E63 0%, #B76E79 40%, #FF4081 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
        font-weight: 800;
    }
    .hero-main-title {
        font-size: 2.85rem;
        line-height: 1.22;
        letter-spacing: -0.5px;
    }
    @media (max-width: 768px) {
        .hero-card-container {
            padding: 2.2rem 1.5rem;
            border-radius: 24px;
            min-height: auto;
        }
        .hero-main-title {
            font-size: 1.95rem;
        }
    }
    .hero-desc {
        color: #6D4C41;
        font-size: 1.05rem;
        line-height: 1.65;
    }
    .btn-hero-primary {
        background: linear-gradient(135deg, #F78FB3 0%, #B76E79 100%);
        color: #ffffff !important;
        border: none;
        padding: 12px 30px;
        font-weight: 700;
        border-radius: 50rem;
        box-shadow: 0 8px 25px rgba(247, 143, 179, 0.4);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-hero-primary:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 12px 30px rgba(247, 143, 179, 0.6);
        color: #ffffff !important;
    }
    .btn-hero-outline {
        background: #ffffff;
        color: #B76E79 !important;
        border: 2px solid #F8BBD0;
        padding: 12px 28px;
        font-weight: 700;
        border-radius: 50rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }
    .btn-hero-outline:hover {
        background: #FCE4EC;
        color: #B76E79 !important;
        border-color: #F78FB3;
        transform: translateY(-3px);
    }
    .hero-trust-bar {
        border-top: 1px solid rgba(248, 187, 208, 0.4);
        padding-top: 1.25rem;
        margin-top: 2rem;
    }
    .trust-item {
        font-size: 0.85rem;
        font-weight: 600;
        color: #5D4037;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    /* Floating Hero Badges & Ken Burns Image Zoom */
    .hero-img-wrapper {
        position: relative;
        z-index: 1;
    }
    .hero-img-main {
        border-radius: 28px;
        box-shadow: 0 20px 45px rgba(78, 52, 46, 0.15);
        object-fit: cover;
        width: 100%;
        max-height: 460px;
        transform: scale(1.0);
        transition: transform 6s ease-out;
    }
    .swiper-slide-active .hero-img-main {
        transform: scale(1.06);
    }
    .glass-badge {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-radius: 20px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1);
        padding: 12px 18px;
        position: absolute;
        z-index: 2;
        animation: floatBadge 4s ease-in-out infinite;
    }
    .glass-badge-rating {
        bottom: -15px;
        left: -10px;
    }
    .glass-badge-delivery {
        top: 20px;
        right: -10px;
        animation-delay: 2s;
    }
    .glass-badge-fresh {
        bottom: 35px;
        right: -15px;
        animation-delay: 1s;
    }
    @keyframes floatBadge {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    @media (max-width: 991px) {
        .glass-badge-delivery, .glass-badge-fresh {
            display: none !important;
        }
        .glass-badge-rating {
            bottom: 10px;
            left: 10px;
        }
    }

    /* Swiper Controls Custom Styling */
    .hero-swiper-pagination {
        bottom: 20px !important;
    }
    .hero-swiper-pagination .swiper-pagination-bullet {
        width: 12px;
        height: 12px;
        background: #D7CCC8;
        opacity: 0.6;
        transition: all 0.4s ease;
        margin: 0 6px !important;
    }
    .hero-swiper-pagination .swiper-pagination-bullet-active {
        width: 34px;
        border-radius: 12px;
        background: #F78FB3 !important;
        opacity: 1;
        box-shadow: 0 4px 14px rgba(247, 143, 179, 0.5);
    }
    .hero-swiper-button-prev,
    .hero-swiper-button-next {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(10px);
        border: 1px solid #FCE4EC;
        color: #B76E79;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        z-index: 10;
    }
    .hero-swiper-button-prev::after,
    .hero-swiper-button-next::after {
        font-size: 1.15rem;
        font-weight: bold;
    }
    .hero-swiper-button-prev:hover,
    .hero-swiper-button-next:hover {
        transform: scale(1.15);
        background: #F78FB3 !important;
        color: #ffffff !important;
        border-color: #F78FB3;
        box-shadow: 0 10px 25px rgba(247, 143, 179, 0.5);
    }
    </style>

    <!-- Dynamic Hero Slider Section -->
    <section class="hero-section mb-5 position-relative overflow-hidden" data-aos="fade-up" data-aos-duration="900">
        <div class="swiper hero-swiper-container rounded-4 shadow-sm" style="border-radius: 32px !important;">
            <div class="swiper-wrapper">

                <?php if(!empty($banners)): ?>
                    <?php foreach($banners as $b): ?>
                    <div class="swiper-slide">
                        <div class="hero-card-container" style="background: linear-gradient(135deg, <?= $b->warna_bg ?: '#FFF0F5'; ?> 0%, #FFFFFF 100%);">
                            <div class="hero-glow-bg"></div>
                            <div class="row align-items-center position-relative w-100 mx-0" style="z-index: 1;">
                                
                                <!-- Left Column: Content -->
                                <div class="col-lg-6 mb-4 mb-lg-0 pe-lg-4">
                                    <?php if(!empty($b->badge)): ?>
                                    <div class="hero-badge-pill mb-3" data-aos="fade-down">
                                        <span><?= htmlspecialchars($b->badge); ?></span>
                                    </div>
                                    <?php endif; ?>

                                    <h1 class="hero-main-title fw-extrabold mb-3 text-dark" data-aos="fade-right">
                                        <?= htmlspecialchars($b->judul); ?> <br>
                                        <?php if(!empty($b->subjudul)): ?>
                                            <span class="hero-title-gradient"><?= htmlspecialchars($b->subjudul); ?></span>
                                        <?php endif; ?>
                                    </h1>

                                    <?php if(!empty($b->deskripsi)): ?>
                                    <p class="hero-desc mb-4" data-aos="fade-right">
                                        <?= htmlspecialchars($b->deskripsi); ?>
                                    </p>
                                    <?php endif; ?>

                                    <div class="d-flex flex-wrap gap-3 mb-2" data-aos="fade-up">
                                        <a href="<?= base_url($b->link_tombol ?: 'katalog'); ?>" class="btn-hero-primary">
                                            <?= htmlspecialchars($b->nama_tombol ?: 'Pesan Sekarang'); ?> <i class="bi bi-arrow-right-circle-fill fs-5"></i>
                                        </a>
                                        <a href="<?= base_url('katalog'); ?>" class="btn-hero-outline">
                                            <i class="bi bi-journal-bookmark fs-5"></i> Lihat Menu
                                        </a>
                                    </div>
                                    
                                    <!-- Trust Badges Strip -->
                                    <div class="hero-trust-bar d-flex flex-wrap align-items-center gap-3 gap-md-4">
                                        <div class="trust-item">
                                            <span class="fs-5">🛵</span> Pengiriman 25 Mnt
                                        </div>
                                        <div class="trust-item">
                                            <span class="fs-5">🌶️</span> Sambal Level 0 - 5+
                                        </div>
                                        <div class="trust-item">
                                            <span class="fs-5">💯</span> 100% Halal & Fresh
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column: Hero Image & Floating Glass Badges -->
                                <div class="col-lg-6" data-aos="zoom-in">
                                    <div class="hero-img-wrapper text-center">
                                        <img src="<?= base_url('assets/images/' . ($b->gambar ?: 'hero-ayam.png')); ?>" alt="<?= htmlspecialchars($b->judul); ?>" class="img-fluid hero-img-main" onerror="this.src='<?= base_url('assets/images/default.jpg'); ?>'">
                                        
                                        <!-- Floating Glass Badges -->
                                        <div class="glass-badge glass-badge-rating d-flex align-items-center gap-3">
                                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px;">
                                                <i class="bi bi-star-fill fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="d-flex align-items-center gap-1">
                                                    <strong class="text-dark fs-6 mb-0">Rating 4.9</strong>
                                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-0" style="font-size: 0.7rem;">Superb</span>
                                                </div>
                                                <small class="text-muted" style="font-size: 0.8rem;">1.000+ Pelanggan Puas</small>
                                            </div>
                                        </div>

                                        <div class="glass-badge glass-badge-delivery d-flex align-items-center gap-2">
                                            <span class="fs-4">🚀</span>
                                            <div>
                                                <strong class="text-dark d-block" style="font-size: 0.85rem;">Proses Cepat</strong>
                                                <small class="text-muted" style="font-size: 0.75rem;">Langsung Dimasak</small>
                                            </div>
                                        </div>

                                        <div class="glass-badge glass-badge-fresh d-flex align-items-center gap-2">
                                            <span class="fs-4">🌶️</span>
                                            <div>
                                                <strong class="text-dark d-block" style="font-size: 0.85rem;">Sambal Dadak</strong>
                                                <small class="text-muted" style="font-size: 0.75rem;">100% Cabai Segar</small>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>

            <!-- Swiper Navigation Arrows (← and →) -->
            <div class="hero-swiper-button-prev swiper-button-prev"></div>
            <div class="hero-swiper-button-next swiper-button-next"></div>

            <!-- Swiper Pagination Bullets (● ○ ○ ○) -->
            <div class="hero-swiper-pagination swiper-pagination"></div>
        </div>
    </section>

<!-- Swiper.js Script Initialization -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Swiper !== 'undefined') {
        const heroSwiper = new Swiper('.hero-swiper-container', {
            loop: true,
            speed: 900,
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.hero-swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.hero-swiper-button-next',
                prevEl: '.hero-swiper-button-prev',
            }
        });
    }
});
</script>

    <!-- Promo Dinamis -->
    <?php if(!empty($promo)): ?>
    <section id="promo" class="promo-section mb-5" data-aos="fade-up">
        <div id="promoCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-inner rounded-4 shadow-sm">
                <?php $i = 0; foreach($promo as $p): ?>
                <div class="carousel-item <?= $i == 0 ? 'active' : ''; ?>">
                    <div class="p-5" style="background-color: <?= $p->warna_banner ?: '#FCE4EC'; ?>;">
                        <div class="row align-items-center">
                            <div class="col-md-7 mb-4 mb-md-0">
                                <div class="badge bg-danger text-white rounded-pill px-3 py-2 mb-3">
                                    🔥 <?= $p->jenis_promo; ?>
                                </div>
                                <h2 class="fw-bold mb-3"><?= $p->judul_promo; ?></h2>
                                <h3 class="text-danger fw-bold mb-3">Diskon <?= $p->diskon; ?>%</h3>
                                <p class="mb-4"><?= $p->deskripsi; ?></p>
                                <div class="bg-white rounded-pill d-inline-block px-4 py-2 mb-4 shadow-sm">
                                    <span class="text-muted me-2">Berlaku sampai:</span>
                                    <strong class="text-dark"><i class="bi bi-calendar-event text-primary-custom"></i> <?= date('d F Y', strtotime($p->tanggal_selesai)); ?></strong>
                                </div>
                                <br>
                                <a href="<?= base_url('katalog'); ?>" class="btn btn-primary-custom px-4 py-2 rounded-pill shadow">Pesan Sekarang</a>
                            </div>
                            <div class="col-md-5 text-center">
                                <img src="<?= base_url('assets/images/promo/'.$p->gambar); ?>" class="img-fluid rounded-4 shadow" alt="Promo" onerror="this.src='<?= base_url('assets/images/default.jpg'); ?>'">
                            </div>
                        </div>
                    </div>
                </div>
                <?php $i++; endforeach; ?>
            </div>
            <?php if(count($promo) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
            </button>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Kategori Menu -->
    <section id="kategori" class="kategori-section mb-5 text-center" data-aos="fade-up">
        <h3 class="fw-bold mb-4" style="color: #4E342E;">Kategori Menu</h3>
        <div class="row justify-content-center gap-3">
            <?php if(!empty($kategori)): foreach($kategori as $kat): ?>
            <div class="col-auto">
                <a href="<?= base_url('katalog?kat=' . urlencode($kat->nama_kategori)); ?>" class="text-decoration-none text-dark kat-filter-btn" data-kategori="<?= htmlspecialchars($kat->nama_kategori); ?>">
                    <div class="kategori-card p-3 rounded-4 shadow-sm bg-white hover-scale transition-all border border-light text-center" style="min-width: 120px;">
                        <div class="kategori-icon bg-secondary-custom rounded-circle mb-2 mx-auto d-flex align-items-center justify-content-center fs-2" style="width: 60px; height: 60px;">
                            <?= $kat->icon; ?>
                        </div>
                        <span class="fw-bold d-block text-dark small mb-1"><?= htmlspecialchars($kat->nama_kategori); ?></span>
                        <span class="badge bg-primary-custom text-white rounded-pill px-2 py-1" style="font-size: 0.7rem;"><?= (int)$kat->total_produk; ?> Menu</span>
                    </div>
                </a>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </section>

<style>
/* Menu Favorit Section Animation */
.section-title-line {
    width: 0;
    height: 4px;
    background: var(--accent);
    margin: 10px auto 0;
    border-radius: 2px;
    transition: width 1s ease-out;
}
.aos-animate .section-title-line {
    width: 100px;
}
.floating-decor {
    position: absolute;
    z-index: 0;
    opacity: 0.15;
    animation: floatDecor 6s ease-in-out infinite;
    pointer-events: none;
}
.decor-1 { top: -20px; left: -30px; font-size: 3rem; animation-delay: 0s; transform: rotate(-15deg); }
.decor-2 { bottom: 50px; right: -40px; font-size: 4rem; animation-delay: 2s; transform: rotate(20deg); }
.decor-3 { top: 50%; right: 10%; font-size: 2.5rem; animation-delay: 4s; }
@keyframes floatDecor {
    0% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(10deg); }
    100% { transform: translateY(0) rotate(0deg); }
}
.menu-card-modern {
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    border: 2px solid transparent !important;
    z-index: 1;
}
.menu-card-modern:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 15px 30px rgba(244, 143, 177, 0.3) !important;
    border-color: #F8BBD0 !important;
    z-index: 2;
}
.menu-card-modern .img-wrapper {
    overflow: hidden;
    position: relative;
}
.menu-card-modern .img-wrapper img {
    transition: all 0.5s ease;
}
.menu-card-modern:hover .img-wrapper img {
    transform: scale(1.08);
}
.menu-card-modern .img-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(244, 143, 177, 0.15);
    opacity: 0;
    transition: 0.3s ease;
    display: flex;
    justify-content: center;
    align-items: center;
}
.menu-card-modern:hover .img-overlay {
    opacity: 1;
}
.menu-card-modern:hover .card-title {
    color: var(--accent) !important;
}
.menu-card-modern:hover .harga-text {
    background-color: rgba(244, 143, 177, 0.1);
    padding: 0 5px;
    border-radius: 4px;
}
.btn-action-modern {
    transition: all 0.3s ease;
}
.btn-action-modern:hover {
    transform: scale(1.05);
    filter: brightness(1.1);
    box-shadow: 0 5px 15px rgba(244, 143, 177, 0.4);
}
.btn-action-modern:active {
    transform: scale(0.95) !important;
}
.badge-pulse-modern {
    animation: pulseModern 2s infinite;
}
@keyframes pulseModern {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}
.fav-btn-modern {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 35px; height: 35px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    border: none;
    z-index: 10;
    transition: all 0.3s ease;
}
.fav-btn-modern i {
    color: #ccc;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.fav-btn-modern:hover {
    transform: scale(1.1);
}
.fav-btn-modern.active i {
    color: #F48FB1;
    animation: bounceHeart 0.5s;
}
@keyframes bounceHeart {
    0% { transform: scale(1); }
    50% { transform: scale(1.4); }
    100% { transform: scale(1.1); }
}
@keyframes shakeNavCart {
    0% { transform: rotate(0deg); }
    25% { transform: rotate(-15deg); }
    50% { transform: rotate(15deg); }
    75% { transform: rotate(-15deg); }
    100% { transform: rotate(0deg); }
}
.shake-cart {
    animation: shakeNavCart 0.5s ease;
}
@keyframes badgeBounce {
    0% { transform: scale(1); }
    50% { transform: scale(1.5); }
    100% { transform: scale(1); }
}
.badge-bounce {
    animation: badgeBounce 0.5s ease;
}
/* Parallax on hover logic managed by JS but needs perspective */
.card-perspective {
    perspective: 1000px;
}
</style>

    <!-- Menu Terfavorit -->
    <section class="menu-favorit mb-5 position-relative" style="padding-top: 2rem;">
        <!-- Floating Decor -->
        <div class="floating-decor decor-1">🌶️</div>
        <div class="floating-decor decor-2">🍗</div>
        <div class="floating-decor decor-3">🌿</div>
        
        <div class="text-center mb-5" data-aos="fade-up">
            <h3 class="fw-bold mb-2">Menu Favorit Kami</h3>
            <p class="text-muted mb-0" data-aos="fade-up" data-aos-delay="200">Pilihan favorit pelanggan yang pastinya bikin nagih</p>
            <div class="section-title-line" data-aos="fade-in" data-aos-delay="100"></div>
        </div>
        
        <div class="row card-perspective">
            <?php if(!empty($produk)): ?>
                <?php $delay = 100; ?>
                <?php foreach($produk as $p): ?>
                <?php 
                    $is_promo = (rand(1, 10) > 7);
                    $is_baru = (rand(1, 10) > 8);
                    $is_terlaris = (rand(1, 10) > 6);
                ?>
                <div class="col-md-3 col-sm-6 mb-4" data-aos="zoom-in-up" data-aos-delay="<?= $delay ?>">
                    <div class="card card-product menu-card-modern bg-white border-0 shadow-sm rounded-4 h-100 position-relative">
                        
                        <!-- Badges -->
                        <div class="position-absolute top-0 start-0 p-2 z-1 d-flex flex-column gap-1">
                            <?php if((isset($p->stok) && (int)$p->stok <= 0) || (isset($p->status_menu) && in_array(strtolower($p->status_menu), ['kosong', 'habis']))): ?>
                                <span class="badge bg-danger rounded-pill shadow-sm"><i class="bi bi-x-circle me-1"></i>Stok Habis</span>
                            <?php else: ?>
                                <?php if($is_terlaris): ?><span class="badge bg-warning text-dark rounded-pill badge-pulse-modern shadow-sm">🔥 Terlaris</span><?php endif; ?>
                                <?php if($is_baru): ?><span class="badge bg-info text-white rounded-pill badge-pulse-modern shadow-sm">🆕 Baru</span><?php endif; ?>
                                <?php if($is_promo): ?><span class="badge bg-danger rounded-pill badge-pulse-modern shadow-sm">💰 Promo</span><?php endif; ?>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Favorit -->
                        <button class="fav-btn-modern" onclick="toggleFavHome(this, <?= $p->id_produk ?>)">
                            <i class="bi bi-heart"></i>
                        </button>
                        
                        <div class="img-wrapper rounded-top-4" style="height: 200px;">
                            <img src="<?= base_url('assets/images/'.($p->gambar ?: 'default.jpg')); ?>" class="card-img-top w-100 h-100 object-fit-cover" alt="<?= $p->nama_produk; ?>">
                            <div class="img-overlay">
                                <a href="<?= base_url('katalog/detail/'.$p->id_produk); ?>" class="btn btn-light rounded-pill btn-sm fw-bold shadow-sm btn-action-modern text-primary-custom">
                                    <i class="bi bi-eye me-1"></i>Lihat Detail
                                </a>
                            </div>
                        </div>
                        
                        <div class="card-body p-4 d-flex flex-column">
                            <small class="text-primary-custom fw-bold mb-1 d-block" style="font-size: 0.75rem;"><?= $p->nama_kategori ?: 'Kategori'; ?></small>
                            <h5 class="card-title fw-bold mb-2 text-dark transition-all"><?= $p->nama_produk; ?></h5>
                            
                            <!-- Rating -->
                            <?php 
                                $rating = (isset($p->rating) && $p->rating > 0) ? $p->rating : 5.0; 
                            ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="text-warning small me-1">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="bi bi-star<?= ($i <= round($rating)) ? '-fill' : '' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="fw-medium text-muted small ms-1"><?= number_format($rating, 1); ?></span>
                            </div>
                            
                            <div class="mt-auto pt-2">
                                <?php if($is_promo): ?>
                                    <small class="text-muted text-decoration-line-through d-block lh-1" style="font-size:0.75rem;">Rp <?= number_format($p->harga + ($p->harga * 0.2), 0, ',', '.'); ?></small>
                                    <h5 class="text-danger fw-bold mb-0 harga-text transition-all d-inline-block">Rp <?= number_format($p->harga, 0, ',', '.'); ?></h5>
                                <?php else: ?>
                                    <h5 class="text-dark fw-bold mb-0 harga-text transition-all d-inline-block">Rp <?= number_format($p->harga, 0, ',', '.'); ?></h5>
                                <?php endif; ?>
                            </div>
                            
                            <?php if((isset($p->stok) && (int)$p->stok <= 0) || (isset($p->status_menu) && in_array(strtolower($p->status_menu), ['kosong', 'habis']))): ?>
                                <button class="btn btn-secondary rounded-pill w-100 mt-3 py-2 border-0 fw-bold shadow-sm" disabled style="background-color: #e9ecef; color: #6c757d; cursor: not-allowed;">
                                    <i class="bi bi-x-circle me-1"></i> Stok Habis
                                </button>
                            <?php else: ?>
                                <button onclick="addCartHome(this, <?= $p->id_produk ?>)" class="btn btn-primary-custom rounded-pill w-100 mt-3 py-2 shadow-sm btn-action-modern fw-bold">
                                    <i class="bi bi-cart-plus me-1"></i> Tambah
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php $delay += 150; if($delay > 700) $delay = 100; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada menu yang ditambahkan.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-3">
            <a href="<?= base_url('katalog'); ?>" class="btn btn-outline-primary-custom rounded-pill px-4 py-2 hover-scale fw-bold">
                Lihat Semua Menu <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Parallax Hover Effect
    const cards = document.querySelectorAll('.menu-card-modern');
    cards.forEach(card => {
        card.addEventListener('mousemove', function(e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left; 
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = ((y - centerY) / centerY) * -5;
            const rotateY = ((x - centerX) / centerX) * 5;
            
            card.style.transform = `perspective(1000px) scale(1.03) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px)`;
        });
        
        card.addEventListener('mouseleave', function() {
            card.style.transform = `perspective(1000px) scale(1) rotateX(0deg) rotateY(0deg) translateY(0)`;
        });
    });
});

function toggleFavHome(btn, id) {
    <?php if(!$this->session->userdata('customer_login')): ?>
        window.location.href = '<?= base_url('login') ?>';
        return;
    <?php endif; ?>
    
    const icon = btn.querySelector('i');
    const isActive = btn.classList.contains('active');
    
    if(isActive) {
        btn.classList.remove('active');
        icon.classList.remove('bi-heart-fill');
        icon.classList.add('bi-heart');
    } else {
        btn.classList.add('active');
        icon.classList.remove('bi-heart');
        icon.classList.add('bi-heart-fill');
    }
    
    fetch('<?= base_url('favorit/toggle'); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'product_id=' + id
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success' && data.total_favorit !== undefined) {
            const favCountEl = document.getElementById('count-favorit');
            if (favCountEl) favCountEl.innerText = data.total_favorit;
        }
    })
    .catch(e => console.error(e));
}

function addCartHome(btn, id) {
    <?php if(!$this->session->userdata('customer_login')): ?>
        Swal.fire({
            title: 'Login Diperlukan',
            text: "Silakan login terlebih dahulu untuk menambah ke keranjang.",
            icon: 'info',
            confirmButtonText: 'Login Sekarang',
            confirmButtonColor: '#F48FB1'
        }).then((res) => {
            if (res.isConfirmed) { window.location.href = '<?= base_url('login') ?>'; }
        });
        return;
    <?php endif; ?>
    
    // Pulse effect on card
    const card = btn.closest('.menu-card-modern');
    card.classList.add('badge-bounce');
    setTimeout(() => { card.classList.remove('badge-bounce'); }, 500);
    
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>...';
    btn.disabled = true;
    
    const fd = new FormData();
    fd.append('id_produk', id);
    fd.append('qty', 1);
    
    fetch('<?= base_url('keranjang/add_ajax') ?>', {
        method: 'POST',
        body: fd
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            btn.innerHTML = '<i class="bi bi-check2 me-1"></i> Sukses';
            btn.classList.replace('btn-primary-custom', 'btn-success');
            
            // Shake navbar cart
            const navCart = document.querySelector('.bi-cart3');
            if(navCart) {
                navCart.classList.add('shake-cart');
                setTimeout(() => { navCart.classList.remove('shake-cart'); }, 500);
                
                // Add badge if doesn't exist, or update
                let badge = navCart.parentNode.querySelector('.badge');
                if(!badge) {
                    navCart.parentNode.insertAdjacentHTML('beforeend', `<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger badge-bounce" style="font-size:0.6rem;">${data.total_items}</span>`);
                } else {
                    badge.textContent = data.total_items;
                    badge.classList.remove('badge-bounce');
                    void badge.offsetWidth; // trigger reflow
                    badge.classList.add('badge-bounce');
                }
            }
            
            Swal.fire({
                icon: 'success',
                title: 'Ditambahkan',
                text: 'Produk berhasil ditambahkan ke keranjang.',
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });

            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.classList.replace('btn-success', 'btn-primary-custom');
                btn.disabled = false;
            }, 2000);
        } else {
            btn.innerHTML = originalText;
            btn.disabled = false;
            if (data.message && (
                data.message.includes('level kepedasan') || 
                data.message.includes('jenis nasi') || 
                data.message.includes('bagian') ||
                data.message.includes('minuman') ||
                data.message.includes('kemanisan') ||
                data.message.includes('Suhu')
            )) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Variasi Menu',
                    text: data.message,
                    showCancelButton: true,
                    confirmButtonText: 'Pilih Variasi Menu',
                    confirmButtonColor: '#F48FB1',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '<?= base_url('produk/detail/') ?>' + id;
                    }
                });
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        }
    });
}
</script>

    <!-- Layanan -->
    <section class="layanan-section mb-5 py-5 rounded-4 position-relative" style="background-color: var(--secondary);" data-aos="fade-up">
        <div class="container px-4">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="row g-4">
                        <div class="col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                            <div class="card bg-white border-0 shadow-sm p-4 rounded-4 h-100 hover-scale">
                                <div class="bg-primary-custom bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-rocket-takeoff text-primary-custom fs-3"></i>
                                </div>
                                <h5 class="fw-bold">Pengiriman Cepat</h5>
                                <p class="text-muted mb-0 small">Pesanan sampai dalam waktu kurang dari 30 menit.</p>
                            </div>
                        </div>
                        <div class="col-sm-6" data-aos="zoom-in" data-aos-delay="200">
                            <div class="card bg-white border-0 shadow-sm p-4 rounded-4 h-100 hover-scale mt-lg-4">
                                <div class="bg-primary-custom bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-geo-alt text-primary-custom fs-3"></i>
                                </div>
                                <h5 class="fw-bold">Lokasi Terjangkau</h5>
                                <p class="text-muted mb-0 small">Lebih dekat dengan Anda, gratis ongkir area tertentu.</p>
                            </div>
                        </div>
                        <div class="col-sm-6" data-aos="zoom-in" data-aos-delay="300">
                            <div class="card bg-white border-0 shadow-sm p-4 rounded-4 h-100 hover-scale">
                                <div class="bg-primary-custom bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-credit-card text-primary-custom fs-3"></i>
                                </div>
                                <h5 class="fw-bold">Pembayaran Mudah</h5>
                                <p class="text-muted mb-0 small">Berbagai metode pembayaran mulai dari tunai hingga e-wallet.</p>
                            </div>
                        </div>
                        <div class="col-sm-6" data-aos="zoom-in" data-aos-delay="400">
                            <div class="card bg-white border-0 shadow-sm p-4 rounded-4 h-100 hover-scale mt-lg-4">
                                <div class="bg-primary-custom bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-patch-check text-primary-custom fs-3"></i>
                                </div>
                                <h5 class="fw-bold">Kualitas Terjamin</h5>
                                <p class="text-muted mb-0 small">Rasa dan kebersihan prioritas utama dapur kami.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1" data-aos="fade-left">
                    <h2 class="fw-bold mb-4">Layanan Pesan Antar Tanpa Ribet</h2>
                    <p class="text-muted mb-4">Lagi mager keluar rumah? Tenang, Ayam Geprek Maseko siap meluncur ke depan pintu Anda. Dengan armada pengiriman cepat, kami pastikan ayam Anda tetap hangat dan renyah.</p>
                    
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-primary-custom me-3 fs-5"></i>
                            <span class="fw-medium">Gratis Ongkir area tertentu</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-primary-custom me-3 fs-5"></i>
                            <span class="fw-medium">Makanan selalu fresh</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-primary-custom me-3 fs-5"></i>
                            <span class="fw-medium">Proses cepat</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-primary-custom me-3 fs-5"></i>
                            <span class="fw-medium">Pelayanan ramah</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni & Artikel -->
    <div class="row mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-up">
            <h3 class="fw-bold mb-4">Apa Kata Mereka?</h3>
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div id="testimoniCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php if(!empty($recent_reviews)): ?>
                            <?php $i = 0; foreach($recent_reviews as $rev): ?>
                            <div class="carousel-item <?= $i == 0 ? 'active' : ''; ?>">
                                <div class="d-flex mb-3 align-items-center">
                                    <img src="<?= base_url('assets/images/'.($rev->foto_customer ?: 'default_user.png')); ?>" class="rounded-circle me-3" width="60" height="60" alt="Customer" style="object-fit: cover;">
                                    <div>
                                        <h5 class="fw-bold mb-0"><?= htmlspecialchars($rev->nama_customer ?: 'Pelanggan'); ?></h5>
                                        <div class="text-warning small mt-1">
                                            <?php for($s=1; $s<=5; $s++): ?>
                                                <i class="bi bi-star<?= ($s <= $rev->rating) ? '-fill' : '' ?>"></i>
                                            <?php endfor; ?>
                                            <span class="text-muted ms-2" style="font-size: 0.75rem;"><?= htmlspecialchars($rev->nama_produk); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-muted fst-italic mb-0">"<?= htmlspecialchars($rev->review); ?>"</p>
                            </div>
                            <?php $i++; endforeach; ?>
                        <?php else: ?>
                            <div class="carousel-item active">
                                <div class="text-center py-4">
                                    <i class="bi bi-chat-quote fs-1 text-muted opacity-50 mb-3 d-block"></i>
                                    <p class="text-muted fst-italic">Belum ada ulasan. Jadilah yang pertama memberikan review!</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex justify-content-end mt-3 gap-2">
                        <button class="btn btn-outline-primary-custom rounded-circle p-2" type="button" data-bs-target="#testimoniCarousel" data-bs-slide="prev">
                            <i class="bi bi-arrow-left"></i>
                        </button>
                        <button class="btn btn-primary-custom rounded-circle p-2" type="button" data-bs-target="#testimoniCarousel" data-bs-slide="next">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <h3 class="fw-bold mb-0">Artikel Terbaru</h3>
                <a href="#" class="text-primary-custom text-decoration-none fw-medium">Lihat Semua</a>
            </div>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3 hover-scale">
                <div class="row g-0">
                    <div class="col-4">
                        <img src="<?= base_url('assets/images/default.jpg'); ?>" class="img-fluid h-100 w-100 object-fit-cover" alt="Artikel">
                    </div>
                    <div class="col-8">
                        <div class="card-body">
                            <span class="badge bg-primary-custom bg-opacity-10 text-primary-custom mb-2">Tips Kuliner</span>
                            <h5 class="fw-bold mb-2">Rahasia Ayam Geprek Krispi Tahan Lama</h5>
                            <p class="text-muted small mb-0">Penasaran kenapa ayam geprek kami bisa krispi seharian? Simak tips berikut...</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden hover-scale">
                <div class="row g-0">
                    <div class="col-4">
                        <img src="<?= base_url('assets/images/default.jpg'); ?>" class="img-fluid h-100 w-100 object-fit-cover" alt="Artikel">
                    </div>
                    <div class="col-8">
                        <div class="card-body">
                            <span class="badge bg-warning bg-opacity-10 text-warning mb-2">Promo</span>
                            <h5 class="fw-bold mb-2">Promo Akhir Bulan Makan Kenyang</h5>
                            <p class="text-muted small mb-0">Dapatkan diskon hingga 50% untuk semua menu Ayam Geprek khusus akhir bulan!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
