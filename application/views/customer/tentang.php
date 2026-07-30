<!-- Leaflet CSS for Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
/* Theme & Animation Styles */
.bg-pastel-gradient {
    background: linear-gradient(135deg, #FFF5F7 0%, #F8B6C8 100%);
}
.bg-pink-soft {
    background-color: #FFF0F3;
}
.text-pink-custom {
    color: #d63384 !important;
}
.btn-pink-primary {
    background-color: #F8B6C8;
    color: #4A1525;
    font-weight: 700;
    border: none;
    transition: all 0.3s ease;
}
.btn-pink-primary:hover {
    background-color: #f39db4;
    color: #2b0b15;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(248, 182, 200, 0.4);
}
.card-hover-up {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-hover-up:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(214, 51, 132, 0.12) !important;
}
.fade-up-init {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}
.fade-up-init.in-view {
    opacity: 1;
    transform: translateY(0);
}
#map-tentang {
    height: 380px;
    width: 100%;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}
</style>

<!-- 1. HERO SECTION -->
<section class="py-5 bg-pastel-gradient position-relative overflow-hidden">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 fade-up-init">
                <span class="badge bg-white text-pink-custom px-3 py-2 rounded-pill shadow-sm mb-3 fw-bold">
                    <i class="bi bi-shop me-1"></i> Restoran Geprek Favorit Tangerang
                </span>
                <h1 class="display-4 fw-black text-dark mb-3">Tentang <span class="text-pink-custom">Ayam Geprek Maseko</span></h1>
                <p class="lead text-muted mb-4">
                    Sajian Ayam Geprek Crispy khas Tangerang dengan racikan ulek sambal bawang asli yang pedas, gurih, lezat, & bikin selalu ketagihan sejak 2020!
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('katalog'); ?>" class="btn btn-pink-primary px-4 py-3 rounded-pill shadow-sm">
                        <i class="bi bi-journal-bookmark-fill me-2"></i>Lihat Menu
                    </a>
                    <a href="<?= base_url('katalog'); ?>" class="btn btn-outline-danger px-4 py-3 rounded-pill fw-bold border-2">
                        <i class="bi bi-cart-plus-fill me-2"></i>Pesan Sekarang
                    </a>
                </div>
            </div>
            <div class="col-lg-6 fade-up-init">
                <div class="position-relative">
                    <?php 
                    $hero_img = !empty($galeri_images[0]) ? base_url('assets/images/' . $galeri_images[0]) : base_url('assets/images/default.jpg');
                    ?>
                    <img src="<?= $hero_img; ?>" alt="Restoran Ayam Geprek Maseko" class="img-fluid rounded-4 shadow-lg w-100" style="max-height: 420px; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 bg-white p-3 rounded-3 shadow ms-3 mb-3 d-flex align-items-center gap-3">
                        <div class="bg-pink-soft p-3 rounded-circle text-pink-custom fs-3"><i class="bi bi-star-fill"></i></div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">4.9 / 5.0</h5>
                            <small class="text-muted">Kepuasan Pelanggan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. CERITA KAMI SECTION -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2 fade-up-init">
                <span class="text-pink-custom fw-bold text-uppercase tracking-wider">Perjalanan Kami</span>
                <h2 class="fw-bold text-dark mb-4 display-6">Cerita Di Balik Cita Rasa Autentik Ayam Geprek Maseko</h2>
                <p class="text-muted mb-3">
                    Berawal dari kecintaan kami terhadap kuliner pedas nusantara di Cikupa, Kabupaten Tangerang pada tahun 2020, <strong>Ayam Geprek Maseko</strong> didirikan dengan semangat menyajikan ayam geprek bermutu tinggi yang ramah di kantong.
                </p>
                <p class="text-muted mb-4">
                    Kami percaya bahwa kunci kenikmatan ayam geprek terletak pada kesegaran daging ayam pilihan yang digoreng crispy sempurna, serta ulekan sambal bawang asli tanpa pemanis buatan maupun pengawet. Hingga kini, Ayam Geprek Maseko terus berinovasi menyajikan varian rasa lezat dan siap melayani ratusan pesanan setiap harinya!
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="border-start border-4 border-danger ps-3">
                            <h4 class="fw-bold mb-0 text-dark">100%</h4>
                            <small class="text-muted">Cabai & Rempah Asli</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border-start border-4 border-danger ps-3">
                            <h4 class="fw-bold mb-0 text-dark">Fresh</h4>
                            <small class="text-muted">Digoreng Khas Dadakan</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1 fade-up-init">
                <?php 
                $cerita_img = !empty($galeri_images[1]) ? base_url('assets/images/' . $galeri_images[1]) : base_url('assets/images/default.jpg');
                ?>
                <img src="<?= $cerita_img; ?>" alt="Proses Dapur Ayam Geprek Maseko" class="img-fluid rounded-4 shadow w-100" style="max-height: 400px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- 3. KENAPA MEMILIH KAMI SECTION -->
<section class="py-5 bg-pink-soft">
    <div class="container py-4">
        <div class="text-center mb-5 fade-up-init">
            <span class="badge bg-white text-pink-custom px-3 py-2 rounded-pill shadow-sm mb-2 fw-bold">Keunggulan Kami</span>
            <h2 class="fw-bold text-dark display-6">Kenapa Memilih Ayam Geprek Maseko?</h2>
            <p class="text-muted">Komitmen kami untuk memberikan pengalaman kuliner terbaik bagi setiap pelanggan.</p>
        </div>

        <div class="row g-4">
            <!-- 1. Bahan Berkualitas -->
            <div class="col-md-4 col-lg fade-up-init">
                <div class="card border-0 rounded-4 p-4 text-center h-100 shadow-sm card-hover-up">
                    <div class="rounded-circle bg-pink-soft text-pink-custom mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; fs-2;">
                        <i class="bi bi-shield-check fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Bahan Berkualitas</h5>
                    <p class="text-muted small mb-0">Daging ayam potong segar harian dan bumbu ulek rempah pilihan berkualitas tinggi.</p>
                </div>
            </div>
            <!-- 2. Pengiriman Cepat -->
            <div class="col-md-4 col-lg fade-up-init">
                <div class="card border-0 rounded-4 p-4 text-center h-100 shadow-sm card-hover-up">
                    <div class="rounded-circle bg-pink-soft text-pink-custom mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; fs-2;">
                        <i class="bi bi-lightning-charge fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Pengiriman Cepat</h5>
                    <p class="text-muted small mb-0">Pesanan diproses kilat dan dikirim dalam keadaan hangat hangat ke lokasi Anda.</p>
                </div>
            </div>
            <!-- 3. Pembayaran Aman -->
            <div class="col-md-4 col-lg fade-up-init">
                <div class="card border-0 rounded-4 p-4 text-center h-100 shadow-sm card-hover-up">
                    <div class="rounded-circle bg-pink-soft text-pink-custom mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; fs-2;">
                        <i class="bi bi-credit-card-2-front fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Pembayaran Aman</h5>
                    <p class="text-muted small mb-0">Integrasi Midtrans resmi: QRIS, GoPay, ShopeePay, Transfer Bank, & Cash.</p>
                </div>
            </div>
            <!-- 4. Promo Menarik -->
            <div class="col-md-4 col-lg fade-up-init">
                <div class="card border-0 rounded-4 p-4 text-center h-100 shadow-sm card-hover-up">
                    <div class="rounded-circle bg-pink-soft text-pink-custom mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; fs-2;">
                        <i class="bi bi-tags fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Promo Menarik</h5>
                    <p class="text-muted small mb-0">Voucher diskon spesial, cashback, dan potongan ongkir hemat setiap minggunya.</p>
                </div>
            </div>
            <!-- 5. Rating Pelanggan -->
            <div class="col-md-4 col-lg fade-up-init">
                <div class="card border-0 rounded-4 p-4 text-center h-100 shadow-sm card-hover-up">
                    <div class="rounded-circle bg-pink-soft text-pink-custom mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; fs-2;">
                        <i class="bi bi-star-fill fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Rating Pelanggan</h5>
                    <p class="text-muted small mb-0">Mendapatkan ulasan positif ribuan konsumen dengan bintang 4.9/5.0.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. STATISTIK SECTION (WITH ANIMATED COUNTER) -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row g-4 text-center justify-content-center">
            <!-- Total Menu -->
            <div class="col-6 col-md-4 fade-up-init">
                <div class="p-4 rounded-4 bg-pastel-gradient shadow-sm card-hover-up">
                    <div class="fs-1 text-pink-custom mb-2"><i class="bi bi-journal-check"></i></div>
                    <h2 class="fw-black text-dark mb-1 counter-number" data-target="<?= $total_menu; ?>">0</h2>
                    <span class="text-muted fw-semibold">Total Varian Menu</span>
                </div>
            </div>
            <!-- Rating -->
            <div class="col-6 col-md-4 fade-up-init">
                <div class="p-4 rounded-4 bg-pastel-gradient shadow-sm card-hover-up">
                    <div class="fs-1 text-pink-custom mb-2"><i class="bi bi-award-fill"></i></div>
                    <h2 class="fw-black text-dark mb-1">4.9 / 5.0</h2>
                    <span class="text-muted fw-semibold">Rating Kepuasan</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. VISI DAN MISI SECTION -->
<section class="py-5 bg-pink-soft">
    <div class="container py-4">
        <div class="text-center mb-5 fade-up-init">
            <span class="badge bg-white text-pink-custom px-3 py-2 rounded-pill shadow-sm mb-2 fw-bold">Prinsip Utama</span>
            <h2 class="fw-bold text-dark display-6">Visi & Misi Kami</h2>
        </div>

        <div class="row g-4">
            <!-- Visi -->
            <div class="col-md-6 fade-up-init">
                <div class="card border-0 rounded-4 p-4 shadow-sm h-100 bg-white border-start border-5 border-danger card-hover-up">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-pink-soft text-pink-custom p-3 rounded-circle me-3"><i class="bi bi-eye-fill fs-3"></i></div>
                        <h4 class="fw-bold text-dark mb-0">Visi Kami</h4>
                    </div>
                    <p class="text-muted leading-relaxed mb-0">
                        Menjadi restoran cepat saji Ayam Geprek terfavorit dan paling dicintai di Indonesia dengan konsistensi cita rasa autentik yang lezat, higienis, serta memberikan pelayanan ramah & terbaik bagi setiap konsumen.
                    </p>
                </div>
            </div>
            <!-- Misi -->
            <div class="col-md-6 fade-up-init">
                <div class="card border-0 rounded-4 p-4 shadow-sm h-100 bg-white border-start border-5 border-primary card-hover-up">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-pink-soft text-primary p-3 rounded-circle me-3"><i class="bi bi-rocket-takeoff-fill fs-3"></i></div>
                        <h4 class="fw-bold text-dark mb-0">Misi Kami</h4>
                    </div>
                    <ul class="list-unstyled text-muted mb-0">
                        <li class="mb-2 d-flex align-items-start"><i class="bi bi-check-circle-fill text-success me-2 mt-1"></i> Menggunakan bahan-bahan baku lokal segar bermutu tinggi tanpa bahan pengawet sintesis.</li>
                        <li class="mb-2 d-flex align-items-start"><i class="bi bi-check-circle-fill text-success me-2 mt-1"></i> Menyajikan aneka racikan sambal khas nusantara dengan tingkat kepedasan yang dapat disesuaikan pelanggan.</li>
                        <li class="d-flex align-items-start"><i class="bi bi-check-circle-fill text-success me-2 mt-1"></i> Memberikan pelayanan penyajian kilat, bersih, higienis, serta harga terjangkau bagi semua lapisan masyarakat.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. LOKASI KAMI & 7. JAM OPERASIONAL SECTION -->
<section class="py-5 bg-white" id="tentang-lokasi">
    <div class="container py-4">
        <div class="row g-5 align-items-center">
            <!-- Left: Address & Map -->
            <div class="col-lg-7 fade-up-init">
                <span class="badge bg-pink-soft text-pink-custom px-3 py-2 rounded-pill shadow-sm mb-2 fw-bold">
                    <i class="bi bi-geo-alt-fill me-1"></i> Lokasi Outlet
                </span>
                <h2 class="fw-bold text-dark mb-3 display-6">Kunjungi Outlet Ayam Geprek Maseko</h2>
                <p class="text-muted mb-3">
                    <i class="bi bi-geo-alt text-danger me-2 fs-5"></i>
                    <strong>Alamat:</strong> Jl. Raya Serang No.Km.18 No.02, Bojong, Kec. Cikupa, Kabupaten Tangerang, Banten 15710.
                </p>

                <!-- OpenStreetMap Container -->
                <div id="map-tentang" class="mb-3"></div>

                <a href="https://maps.google.com/?q=Jl.+Raya+Serang+No.Km.18+No.02,+Bojong,+Kec.+Cikupa,+Kabupaten+Tangerang,+Banten+15710" target="_blank" class="btn btn-danger rounded-pill px-4 py-2.5 shadow-sm fw-semibold">
                    <i class="bi bi-google me-2"></i>Lihat di Google Maps
                </a>
            </div>

            <!-- Right: Jam Operasional Card -->
            <div class="col-lg-5 fade-up-init">
                <div class="card border-0 rounded-4 p-4 shadow-lg bg-pastel-gradient card-hover-up">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-danger me-2"></i>Jam Operasional</h4>
                        <span class="badge bg-success text-white px-3 py-2 rounded-pill shadow-sm"><i class="bi bi-circle-fill me-1" style="font-size:0.6rem;"></i> Buka Sekarang</span>
                    </div>

                    <div class="bg-white p-3 rounded-3 mb-3 shadow-sm d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Senin - Jumat</span>
                        <span class="badge bg-pink-soft text-pink-custom fw-bold px-3 py-2 fs-6">09:00 - 21:00 WIB</span>
                    </div>

                    <div class="bg-white p-3 rounded-3 mb-3 shadow-sm d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Sabtu - Minggu</span>
                        <span class="badge bg-pink-soft text-pink-custom fw-bold px-3 py-2 fs-6">09:00 - 22:00 WIB</span>
                    </div>

                    <div class="p-3 rounded-3 bg-white border-start border-4 border-warning">
                        <small class="text-muted d-block fw-semibold"><i class="bi bi-info-circle text-warning me-1"></i> Layanan Dine-in, Takeaway, & Delivery Katering buka setiap hari melayani Anda!</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. GALERI FOTO RESTORAN DAN MENU -->
<section class="py-5 bg-pink-soft">
    <div class="container py-4">
        <div class="text-center mb-5 fade-up-init">
            <span class="badge bg-white text-pink-custom px-3 py-2 rounded-pill shadow-sm mb-2 fw-bold">Dokumentasi</span>
            <h2 class="fw-bold text-dark display-6">Galeri Restoran & Menu</h2>
            <p class="text-muted">Intip suasana outlet dan sajian hidangan lezat Ayam Geprek Maseko.</p>
        </div>

        <div class="row justify-content-center fade-up-init">
            <div class="col-lg-10">
                <div id="carouselGaleriResto" class="carousel slide shadow-lg rounded-4 overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <?php foreach($galeri_images as $idx => $img): ?>
                            <button type="button" data-bs-target="#carouselGaleriResto" data-bs-slide-to="<?= $idx; ?>" class="<?= $idx === 0 ? 'active' : ''; ?>" aria-label="Slide <?= $idx+1; ?>"></button>
                        <?php endforeach; ?>
                    </div>

                    <div class="carousel-inner">
                        <?php foreach($galeri_images as $idx => $img): ?>
                            <div class="carousel-item <?= $idx === 0 ? 'active' : ''; ?>">
                                <img src="<?= base_url('assets/images/' . $img); ?>" class="d-block w-100" style="height: 480px; object-fit: cover;" alt="Galeri Ayam Geprek Maseko">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded-3">
                                    <h5 class="fw-bold text-white mb-0">Ayam Geprek Maseko - Cikupa Tangerang</h5>
                                    <small class="text-white-50">Kelezatan Geprek Crispy Sambal Bawang Asli</small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselGaleriResto" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-pink-custom rounded-circle p-3" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselGaleriResto" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-pink-custom rounded-circle p-3" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. TESTIMONI PELANGGAN -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5 fade-up-init">
            <span class="badge bg-pink-soft text-pink-custom px-3 py-2 rounded-pill shadow-sm mb-2 fw-bold">Ulasan Jujur</span>
            <h2 class="fw-bold text-dark display-6">Apa Kata Pelanggan Kami?</h2>
            <p class="text-muted">Pengalaman memuaskan para penikmat Ayam Geprek Maseko.</p>
        </div>

        <div class="row g-4 fade-up-init">
            <?php if(!empty($reviews)): foreach($reviews as $rev): ?>
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-4 shadow-sm h-100 bg-pastel-gradient card-hover-up">
                        <div class="d-flex align-items-center mb-3">
                            <?php 
                            $avatar = !empty($rev->foto) ? base_url('assets/images/' . $rev->foto) : base_url('assets/images/default.jpg');
                            ?>
                            <img src="<?= $avatar; ?>" class="rounded-circle me-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" alt="Pelanggan">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($rev->nama ?: 'Pelanggan Setia'); ?></h6>
                                <div class="text-warning small">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="bi bi-star-fill<?= $i <= $rev->rating ? '' : '-half text-muted'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted fst-italic mb-0">"<?= htmlspecialchars($rev->review ?: 'Ayam gepreknya sangat gurih, renyah, dan sambal bawangnya juara pedasnya!'); ?>"</p>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <!-- Default Sample Reviews -->
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-4 shadow-sm h-100 bg-pastel-gradient card-hover-up">
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?= base_url('assets/images/default.jpg'); ?>" class="rounded-circle me-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" alt="Pelanggan">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Rian Saputra</h6>
                                <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                            </div>
                        </div>
                        <p class="text-muted fst-italic mb-0">"Ayam Geprek Sambal Bawangnya benar-benar juara! Pedasnya nendang, daging ayamnya empuk, dan porsinya sangat mengenyangkan."</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-4 shadow-sm h-100 bg-pastel-gradient card-hover-up">
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?= base_url('assets/images/default.jpg'); ?>" class="rounded-circle me-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" alt="Pelanggan">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Siti Nurhaliza</h6>
                                <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                            </div>
                        </div>
                        <p class="text-muted fst-italic mb-0">"Nasi Daun Jeruknya wangi banget! Ditambah topping Keju Mozzarella yang lumer. Pengiriman cepat dan tetap hangat pas sampai."</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-4 shadow-sm h-100 bg-pastel-gradient card-hover-up">
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?= base_url('assets/images/default.jpg'); ?>" class="rounded-circle me-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" alt="Pelanggan">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Budi Santoso</h6>
                                <div class="text-warning small"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                            </div>
                        </div>
                        <p class="text-muted fst-italic mb-0">"Langganan katering kantor dengan Ayam Geprek Maseko. Harganya terjangkau, rasanya konsisten enak, dan pelayanannya sangat ramah!"</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 10. CALL TO ACTION SECTION -->
<section class="py-5 bg-pastel-gradient text-center fade-up-init">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="display-6 fw-black text-dark mb-3">Lapar? Yuk Pesan Ayam Geprek Maseko Sekarang!</h2>
                <p class="lead text-muted mb-4">Nikmati kelezatan ayam geprek crispy khas racikan sambal bawang ulek pilihan langsung di lokasi Anda.</p>
                <a href="<?= base_url('katalog'); ?>" class="btn btn-pink-primary btn-lg rounded-pill px-5 py-3 shadow-lg fs-5">
                    <i class="bi bi-cart-fill me-2"></i>Pesan Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Leaflet JS for OpenStreetMap -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Leaflet OpenStreetMap Initialization
    const mapLat = -6.2307;
    const mapLng = 106.5225;
    
    const map = L.map('map-tentang').setView([mapLat, mapLng], 16);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    const marker = L.marker([mapLat, mapLng]).addTo(map);
    marker.bindPopup("<b>Ayam Geprek Maseko</b><br>Jl. Raya Serang No.Km.18 Bojong, Cikupa, Tangerang").openPopup();

    // 2. Animated Counters on Scroll
    const counters = document.querySelectorAll('.counter-number');
    let animated = false;

    function runCounters() {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            let count = 0;
            const speed = target / 50; // increment step

            const updateCount = () => {
                count += speed;
                if (count < target) {
                    counter.innerText = Math.ceil(count);
                    setTimeout(updateCount, 30);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    }

    // 3. Intersection Observer for Scroll Fade-up & Counter Trigger
    const observerOptions = { threshold: 0.15 };
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                if (!animated && entry.target.querySelector('.counter-number')) {
                    animated = true;
                    runCounters();
                }
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-up-init').forEach(el => observer.observe(el));
});
</script>
