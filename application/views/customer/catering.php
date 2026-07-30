<style>
    /* CSS Styling specifically for Catering Landing Page */
    :root {
        --primary-pink: #B76E79;
        --soft-pink: #F48FB1;
        --light-pink: #FCE4EC;
        --cream: #FFFDD0;
        --dark-brown: #4E342E;
    }

    /* Hero Section */
    .catering-hero {
        position: relative;
        background: url('<?= base_url("assets/images/default.jpg"); ?>') no-repeat center center/cover;
        min-height: 55vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        background-attachment: fixed;
        overflow: hidden;
        border-radius: 0 0 32px 32px;
    }
    
    .catering-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(135deg, rgba(183, 110, 121, 0.88), rgba(244, 143, 177, 0.75));
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        padding: 0 20px;
    }

    /* Cards & Badges */
    .hover-lift {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        border-radius: 24px;
        border: none;
    }
    .hover-lift:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 35px rgba(247, 143, 179, 0.25) !important;
    }
    
    .feature-icon-wrapper {
        width: 70px; height: 70px;
        background: var(--light-pink);
        color: var(--primary-pink);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 18px;
        font-size: 1.8rem;
        transition: 0.3s;
    }
    .hover-lift:hover .feature-icon-wrapper {
        transform: scale(1.1);
        background: var(--primary-pink);
        color: white;
    }

    /* Packages */
    .paket-card {
        border: 2px solid transparent;
        transition: all 0.3s ease;
        border-radius: 24px;
    }
    .paket-card.active-paket {
        border-color: #F78FB3 !important;
        background: #FFF5F8 !important;
    }
    .paket-img-wrapper {
        height: 180px; overflow: hidden;
        border-radius: 24px 24px 0 0;
        position: relative;
    }
    .paket-img-wrapper img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform 0.5s ease;
    }
    .hover-lift:hover .paket-img-wrapper img {
        transform: scale(1.08);
    }

    /* Buttons */
    .btn-cta {
        background: linear-gradient(135deg, var(--primary-pink), var(--soft-pink));
        color: white; border: none; font-weight: bold;
        padding: 14px 30px; border-radius: 50px;
        transition: 0.3s;
    }
    .btn-cta:hover {
        transform: scale(1.03) translateY(-2px);
        box-shadow: 0 10px 25px rgba(183, 110, 121, 0.4);
        color: white;
    }
</style>

<!-- External Libraries -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

<!-- Hero Section -->
<section class="catering-hero mb-5">
    <div class="hero-content" data-aos="fade-up">
        <span class="badge bg-white text-dark rounded-pill px-3 py-2 fw-semibold mb-3 shadow-sm">🍱 Layanan Prasmanan & Rice Box</span>
        <h1 class="display-4 fw-extrabold text-white mb-3">Layanan Catering Prasmanan & Acara Special</h1>
        <p class="lead text-white-50 mb-4">Sajikan kelezatan Ayam Geprek Maseko autentik dengan sambal dadak dadakan untuk acara pernikahan, syukuran, ulang tahun, & rapat kantor Anda!</p>
        <a href="#form-pemesanan" class="btn btn-cta btn-lg shadow-lg"><i class="bi bi-calendar-event me-2"></i> Pesan Catering Sekarang</a>
    </div>
</section>

<div class="container my-5">

    <!-- Keunggulan Catering -->
    <div class="text-center mb-5" data-aos="fade-up">
        <h3 class="fw-bold text-dark">Mengapa Memilih Catering Maseko?</h3>
        <p class="text-muted">Komitmen kami menyajikan makanan lezat, hangat, dan higienis tepat waktu.</p>
    </div>

    <div class="row g-4 mb-5 text-center">
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card hover-lift shadow-sm p-4 h-100 bg-white">
                <div class="feature-icon-wrapper"><i class="bi bi-shield-check"></i></div>
                <h6 class="fw-bold text-dark mb-1">100% Halal & Fresh</h6>
                <p class="text-muted small mb-0">Bahan segar pilihan dimasak langsung di hari H acara.</p>
            </div>
        </div>
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card hover-lift shadow-sm p-4 h-100 bg-white">
                <div class="feature-icon-wrapper"><i class="bi bi-clock-history"></i></div>
                <h6 class="fw-bold text-dark mb-1">Tepat Waktu</h6>
                <p class="text-muted small mb-0">Pengantaran aman dan siap tepat sebelum acara dimulai.</p>
            </div>
        </div>
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
            <div class="card hover-lift shadow-sm p-4 h-100 bg-white">
                <div class="feature-icon-wrapper"><i class="bi bi-fire"></i></div>
                <h6 class="fw-bold text-dark mb-1">Sambal Dadak Level</h6>
                <p class="text-muted small mb-0">Bebas sesuaikan tingkat kepedasan sesuai selera tamu.</p>
            </div>
        </div>
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="400">
            <div class="card hover-lift shadow-sm p-4 h-100 bg-white">
                <div class="feature-icon-wrapper"><i class="bi bi-wallet2"></i></div>
                <h6 class="fw-bold text-dark mb-1">Harga Terjangkau</h6>
                <p class="text-muted small mb-0">Paket hemat dengan varian rasa terlengkap & bonus menarik.</p>
            </div>
        </div>
    </div>

    <!-- Pilihan Paket Catering -->
    <div class="text-center mb-4" id="pilihan-paket" data-aos="fade-up">
        <h3 class="fw-bold text-dark mb-1">Pilihan Paket Catering</h3>
        <p class="text-muted">Pilih paket sesuai kebutuhan acara Anda atau sesuaikan porsi kustom.</p>
    </div>

    <div class="row g-4 mb-5">
        <!-- Paket Silver -->
        <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="card hover-lift shadow-sm h-100 paket-card bg-white" id="card-paket-silver">
                <div class="paket-img-wrapper">
                    <img src="<?= base_url('assets/images/default.jpg'); ?>" alt="Paket Silver">
                    <span class="badge bg-secondary position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">Min 30 Porsi</span>
                </div>
                <div class="card-body p-4 d-flex flex-column text-center">
                    <h5 class="fw-bold text-dark mb-1">Paket Silver</h5>
                    <h4 class="fw-bold mb-3 text-primary-custom">Rp 25.000 <span class="fs-6 text-muted fw-normal">/porsi</span></h4>
                    <ul class="list-unstyled text-muted small text-start mb-4 flex-grow-1">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Nasi Putih Pulen</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Ayam Geprek Original</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Tahu & Tempe Goreng</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Lalapan Segar + Sambal</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Es Teh Manis Segar</li>
                    </ul>
                    <button class="btn btn-outline-primary rounded-pill w-100 fw-bold btn-pilih-paket" data-paket="Paket Silver" data-price="25000">Pilih Paket Ini</button>
                </div>
            </div>
        </div>

        <!-- Paket Gold -->
        <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="card hover-lift shadow-sm h-100 paket-card bg-white position-relative overflow-hidden" id="card-paket-gold">
                <div class="bg-danger text-white text-center py-1 fw-bold small">BEST SELLER 🔥</div>
                <div class="paket-img-wrapper">
                    <img src="<?= base_url('assets/images/default.jpg'); ?>" alt="Paket Gold">
                    <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill fw-bold">Min 30 Porsi</span>
                </div>
                <div class="card-body p-4 d-flex flex-column text-center">
                    <h5 class="fw-bold text-dark mb-1">Paket Gold</h5>
                    <h4 class="fw-bold mb-3 text-primary-custom">Rp 35.000 <span class="fs-6 text-muted fw-normal">/porsi</span></h4>
                    <ul class="list-unstyled text-muted small text-start mb-4 flex-grow-1">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Nasi Putih / Uduk</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Ayam Geprek Keju Mozzarella / Bakar</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Telur Dadar & Tahu Tempe</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Dimsum Steamed</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Es Jeruk / Teh Manis</li>
                    </ul>
                    <button class="btn btn-primary-custom rounded-pill w-100 fw-bold btn-pilih-paket" data-paket="Paket Gold" data-price="35000">Pilih Paket Ini</button>
                </div>
            </div>
        </div>

        <!-- Paket Platinum -->
        <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="card hover-lift shadow-sm h-100 paket-card bg-white" id="card-paket-platinum">
                <div class="paket-img-wrapper">
                    <img src="<?= base_url('assets/images/default.jpg'); ?>" alt="Paket Platinum">
                    <span class="badge bg-dark position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">Min 50 Porsi</span>
                </div>
                <div class="card-body p-4 d-flex flex-column text-center">
                    <h5 class="fw-bold text-dark mb-1">Paket Platinum</h5>
                    <h4 class="fw-bold mb-3 text-primary-custom">Rp 45.000 <span class="fs-6 text-muted fw-normal">/porsi</span></h4>
                    <ul class="list-unstyled text-muted small text-start mb-4 flex-grow-1">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Nasi Uduk / Kuning Spesial</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Ayam Bakar Rempah / Geprek Combo</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Telur Balado & Tahu Tempe</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Snack Box Dessert</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Fruit Tea Cold Drink</li>
                    </ul>
                    <button class="btn btn-outline-primary rounded-pill w-100 fw-bold btn-pilih-paket" data-paket="Paket Platinum" data-price="45000">Pilih Paket Ini</button>
                </div>
            </div>
        </div>

        <!-- Custom Paket -->
        <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="card hover-lift shadow-sm h-100 paket-card bg-white" id="card-paket-custom">
                <div class="paket-img-wrapper">
                    <img src="<?= base_url('assets/images/default.jpg'); ?>" alt="Custom Paket">
                    <span class="badge bg-info text-dark position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill fw-bold">Min 20 Porsi</span>
                </div>
                <div class="card-body p-4 d-flex flex-column text-center">
                    <h5 class="fw-bold text-dark mb-1">Custom Paket</h5>
                    <h4 class="fw-bold mb-3 text-primary-custom">Rp 30.000 <span class="fs-6 text-muted fw-normal">/porsi</span></h4>
                    <ul class="list-unstyled text-muted small text-start mb-4 flex-grow-1">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Bebas Pilih Varian Ayam</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Bebas Pilih Varian Sambal</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Bebas Pilih Lauk Sampingan</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Bebas Pilih Minuman</li>
                    </ul>
                    <button class="btn btn-outline-primary rounded-pill w-100 fw-bold btn-pilih-paket" data-paket="Custom Paket" data-price="30000">Pilih Paket Ini</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pemesanan Catering -->
    <div class="row mb-5" id="form-pemesanan">
        <!-- Form Left -->
        <div class="col-lg-8 mb-4 mb-lg-0" data-aos="fade-right">
            <div class="card hover-lift shadow-sm p-4 p-md-5 bg-white">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-pastel-pink text-primary-custom p-3 rounded-circle fs-4">
                        <i class="bi bi-clipboard-data-fill"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold text-dark mb-0">Form Pemesanan Catering</h4>
                        <small class="text-muted">Isi formulir lengkap di bawah ini untuk pemesanan catering.</small>
                    </div>
                </div>

                <form id="formCateringAjax" action="<?= base_url('catering/proses_ajax'); ?>" method="post">
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Nama Pemesan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_pemesan" id="input-nama" class="form-control rounded-3" value="<?= htmlspecialchars($customer->nama ?? ''); ?>" placeholder="Masukkan nama pemesan" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="no_telp" id="input-telp" class="form-control rounded-3" value="<?= htmlspecialchars($customer->no_hp ?? ''); ?>" placeholder="Contoh: 085211427272" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Email Pemesan <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="input-email" class="form-control rounded-3" value="<?= htmlspecialchars($customer->email ?? ''); ?>" placeholder="name@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Jenis Acara <span class="text-danger">*</span></label>
                            <select name="jenis_acara" id="input-jenis-acara" class="form-select rounded-3" required>
                                <option value="" disabled selected>-- Pilih Jenis Acara --</option>
                                <option value="Pernikahan">Pernikahan</option>
                                <option value="Ulang Tahun">Ulang Tahun</option>
                                <option value="Arisan">Arisan</option>
                                <option value="Syukuran">Syukuran</option>
                                <option value="Kantor">Kantor / Meeting</option>
                                <option value="Seminar">Seminar / Gathering</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Tanggal Acara <span class="text-danger">*</span></label>
                            <input type="text" id="tgl_acara" name="tgl_acara" class="form-control rounded-3 bg-white" placeholder="Pilih Tanggal Acara" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Jam Acara <span class="text-danger">*</span></label>
                            <input type="time" name="jam_acara" id="input-jam" class="form-control rounded-3 bg-white" value="10:00" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Pilihan Paket Catering <span class="text-danger">*</span></label>
                            <select id="input-paket" name="nama_paket" class="form-select rounded-3" required>
                                <option value="Paket Silver">Paket Silver (Rp 25.000/porsi)</option>
                                <option value="Paket Gold" selected>Paket Gold (Rp 35.000/porsi)</option>
                                <option value="Paket Platinum">Paket Platinum (Rp 45.000/porsi)</option>
                                <option value="Custom Paket">Custom Paket (Rp 30.000/porsi)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Jumlah Porsi <span class="text-danger">*</span></label>
                            <input type="number" id="input-jumlah" name="jumlah_porsi" class="form-control rounded-3" min="20" value="30" placeholder="Masukkan jumlah porsi" required>
                            <small class="text-muted" style="font-size:0.75rem;" id="min-porsi-hint">Minimal 30 porsi</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alamat Lengkap Acara <span class="text-danger">*</span></label>
                        <textarea name="alamat_lengkap" id="input-alamat" class="form-control rounded-3" rows="3" placeholder="Masukkan detail alamat lokasi acara..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Lokasi Google Maps (Opsional)</label>
                        <input type="text" name="lokasi_maps" id="input-maps" class="form-control rounded-3" placeholder="Paste link Google Maps lokasi (misal: https://maps.app.goo.gl/...)">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan_tambahan" id="input-catatan" class="form-control rounded-3" rows="2" placeholder="Misal: Sambal dipisah 10 porsi, request tanpa es, dll..."></textarea>
                    </div>
                    
                    <button type="submit" id="btn-submit-catering" class="btn btn-cta w-100 py-3 shadow">
                        <i class="bi bi-send-fill me-2"></i> Kirim Permintaan Catering
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Widget Live Calculator & Info -->
        <div class="col-lg-4" data-aos="fade-left">
            <div class="card hover-lift shadow-sm p-4 mb-4 text-center text-white rounded-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #F78FB3 0%, #B76E79 100%);">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="bi bi-calculator display-1"></i>
                </div>
                <h6 class="fw-bold mb-1 opacity-75 text-uppercase">Estimasi Biaya Catering</h6>
                <p class="small mb-3 text-white-50">Dihitung otomatis secara real-time</p>
                <div class="badge bg-white text-dark rounded-pill px-3 py-1 mb-2 fw-bold" id="label-live-paket">Paket Gold</div>
                <div class="fs-6 fw-medium mb-1" id="label-live-per-porsi">30 Porsi × Rp 35.000</div>
                <h2 class="fw-extrabold display-5 mb-1" id="total-harga-display">Rp 1.050.000</h2>
                <small class="text-white-50">*Belum termasuk ongkos kirim jika di luar area Cikupa</small>
            </div>

            <!-- Steps Card -->
            <div class="card hover-lift shadow-sm p-4 bg-white rounded-4">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-primary-custom me-2"></i>Alur Proses Pemesanan</h6>
                <div class="d-flex align-items-start gap-3 mb-3">
                    <span class="badge bg-pastel-pink text-primary-custom rounded-circle p-2 fs-6">1</span>
                    <div>
                        <strong class="text-dark small d-block">Form Dikirim</strong>
                        <small class="text-muted" style="font-size: 0.78rem;">Data masuk ke sistem dengan status <em>Menunggu Konfirmasi</em>.</small>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3 mb-3">
                    <span class="badge bg-pastel-pink text-primary-custom rounded-circle p-2 fs-6">2</span>
                    <div>
                        <strong class="text-dark small d-block">Admin Konfirmasi WA</strong>
                        <small class="text-muted" style="font-size: 0.78rem;">Admin memverifikasi jadwal & perincian via WA.</small>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3 mb-3">
                    <span class="badge bg-pastel-pink text-primary-custom rounded-circle p-2 fs-6">3</span>
                    <div>
                        <strong class="text-dark small d-block">Persiapan & Pengiriman</strong>
                        <small class="text-muted" style="font-size: 0.78rem;">Dapur memasak di hari H dan mengantar tepat waktu.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Flatpickr JS & AJAX Handler -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Flatpickr Datepicker
    flatpickr("#tgl_acara", {
        minDate: "today",
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d F Y"
    });

    const inputPaket   = document.getElementById('input-paket');
    const inputJumlah  = document.getElementById('input-jumlah');
    const displayTotal = document.getElementById('total-harga-display');
    const displayPaket = document.getElementById('label-live-paket');
    const displayPerPorsi = document.getElementById('label-live-per-porsi');
    const minPorsiHint    = document.getElementById('min-porsi-hint');

    // 2. Realtime Price Calculation
    function calculateRealtimePrice() {
        const namaPaket  = inputPaket.value;
        const jumlahPorsi = parseInt(inputJumlah.value) || 0;

        displayPaket.textContent = namaPaket;

        fetch('<?= base_url("catering/hitung_harga_ajax"); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `nama_paket=${encodeURIComponent(namaPaket)}&jumlah_porsi=${jumlahPorsi}`
        })
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success') {
                displayTotal.textContent = res.formatted_total_harga;
                displayPerPorsi.textContent = `${res.jumlah_porsi} Porsi × ${res.formatted_harga_satuan}`;
                minPorsiHint.textContent = `Minimal ${res.min_porsi} porsi`;
            }
        })
        .catch(err => console.error(err));
    }

    inputPaket.addEventListener('change', function() {
        calculateRealtimePrice();
        // Highlight active package card
        document.querySelectorAll('.paket-card').forEach(c => c.classList.remove('active-paket'));
        const val = this.value.toLowerCase();
        if (val.includes('silver')) document.getElementById('card-paket-silver')?.classList.add('active-paket');
        if (val.includes('gold')) document.getElementById('card-paket-gold')?.classList.add('active-paket');
        if (val.includes('platinum')) document.getElementById('card-paket-platinum')?.classList.add('active-paket');
        if (val.includes('custom')) document.getElementById('card-paket-custom')?.classList.add('active-paket');
    });

    inputJumlah.addEventListener('input', calculateRealtimePrice);
    
    // Select package from button click
    document.querySelectorAll('.btn-pilih-paket').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const pkt = this.getAttribute('data-paket');
            inputPaket.value = pkt;
            inputPaket.dispatchEvent(new Event('change'));

            const formSection = document.getElementById('form-pemesanan');
            formSection.scrollIntoView({ behavior: 'smooth' });
        });
    });

    // Initial Calc
    calculateRealtimePrice();

    // 3. Form Submit via AJAX & SweetAlert2 Validation
    const formCatering = document.getElementById('formCateringAjax');
    formCatering.addEventListener('submit', function(e) {
        e.preventDefault();

        const nama     = document.getElementById('input-nama').value.trim();
        const telp     = document.getElementById('input-telp').value.trim();
        const email    = document.getElementById('input-email').value.trim();
        const tgl      = document.getElementById('tgl_acara').value.trim();
        const jam      = document.getElementById('input-jam').value.trim();
        const jenis    = document.getElementById('input-jenis-acara').value;
        const porsiVal = document.getElementById('input-jumlah').value.trim();
        const alamat   = document.getElementById('input-alamat').value.trim();

        // Validasi Frontend SweetAlert2
        if (!nama || !telp || !email || !tgl || !jam || !jenis || !porsiVal || !alamat) {
            Swal.fire({
                icon: 'warning',
                title: 'Data Belum Lengkap',
                text: 'Silakan lengkapi seluruh data pemesanan catering.',
                confirmButtonColor: '#B76E79'
            });
            return;
        }

        if (isNaN(porsiVal) || parseInt(porsiVal) <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Jumlah Tidak Valid',
                text: 'Jumlah porsi hanya boleh berupa angka.',
                confirmButtonColor: '#B76E79'
            });
            return;
        }

        const btnSubmit = document.getElementById('btn-submit-catering');
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span> Mengirim Permintaan...`;

        const formData = new FormData(formCatering);

        fetch(formCatering.action, {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = `<i class="bi bi-send-fill me-2"></i> Kirim Permintaan Catering`;

            if (res.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: res.title || 'Berhasil',
                    text: res.message || 'Permintaan catering berhasil dikirim.',
                    confirmButtonColor: '#B76E79'
                }).then(() => {
                    if (res.redirect) {
                        window.location.href = res.redirect;
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: res.title || 'Gagal',
                    text: res.message || 'Terjadi kesalahan.',
                    confirmButtonColor: '#B76E79'
                }).then(() => {
                    if (res.redirect) {
                        window.location.href = res.redirect;
                    }
                });
            }
        })
        .catch(err => {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = `<i class="bi bi-send-fill me-2"></i> Kirim Permintaan Catering`;
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi masalah jaringan atau server.',
                confirmButtonColor: '#B76E79'
            });
        });
    });
});
</script>
