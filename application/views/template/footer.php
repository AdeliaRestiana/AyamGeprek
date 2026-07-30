    </div> <!-- End Main Content -->
    
        <style>
    .footer-section {
        background-color: #FAF5F5;
        border-top: 3px solid #FCE4EC;
        color: #4E342E;
    }
    .footer-brand {
        color: #B76E79;
        transition: color 0.2s ease-in-out;
    }
    .footer-brand:hover {
        color: #F78FB3;
    }
    .footer-desc {
        color: #5D4037;
        font-size: 0.88rem;
        line-height: 1.65;
    }
    .footer-heading {
        color: #4E342E;
        font-weight: 700;
        font-size: 1.05rem;
        margin-bottom: 1.25rem;
        position: relative;
        padding-bottom: 0.5rem;
    }
    .footer-heading::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 35px;
        height: 3px;
        background: #F78FB3;
        border-radius: 2px;
    }
    .footer-links li a {
        color: #5D4037;
        text-decoration: none;
        transition: all 0.25s ease-in-out;
        font-size: 0.92rem;
        display: inline-block;
    }
    .footer-links li a:hover {
        color: #F78FB3;
        transform: translateX(5px);
    }
    .footer-contact-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 0.9rem;
        color: #5D4037;
        font-size: 0.9rem;
    }
    .footer-contact-link {
        color: #5D4037;
        text-decoration: none;
        transition: color 0.2s ease-in-out;
    }
    .footer-contact-link:hover {
        color: #F78FB3;
    }
    .social-icon-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ffffff;
        color: #B76E79;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        text-decoration: none;
        border: 1px solid #FCE4EC;
    }
    .social-icon-btn:hover {
        transform: scale(1.1);
        background-color: #F78FB3;
        color: #ffffff !important;
        box-shadow: 0 6px 15px rgba(247, 143, 179, 0.4);
        border-color: #F78FB3;
    }
    .copyright-section {
        background-color: #FCE4EC;
        color: #4E342E;
        border-top: 1px solid rgba(183, 110, 121, 0.15);
    }
    </style>

    <!-- Footer Section -->
    <footer class="footer-section mt-5 pt-5 position-relative overflow-hidden" data-aos="fade-up" data-aos-duration="800">
        <!-- Decorative Top Gradient Line -->
        <div style="position:absolute;top:0;left:0;width:100%;height:4px;background:linear-gradient(90deg,#FCE4EC,#B76E79,#D48C9A,#FCE4EC);"></div>
        <div style="position:absolute;top:-60px;right:-60px;width:200px;height:200px;background:radial-gradient(circle,rgba(183,110,121,0.06) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>

        <div class="container">
            <div class="row g-4 mb-4">

                <!-- Col 1: Brand & Deskripsi + Social -->
                <div class="col-lg-4 col-md-6">
                    <a class="footer-brand text-decoration-none d-flex align-items-center gap-2 mb-3" href="<?= base_url(); ?>">
                        <div style="width:42px;height:42px;background:linear-gradient(135deg,#B76E79,#D48C9A);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-shop text-white fs-5"></i>
                        </div>
                        <span class="fs-4 fw-bold" style="color:#4E342E;">Ayam Geprek <span style="color:#B76E79;">Maseko</span></span>
                    </a>
                    <p class="footer-desc mb-3 pe-lg-3">
                        UMKM kuliner yang menyajikan berbagai menu ayam geprek, ayam goreng, ayam bakar, lele, snack, dan minuman dengan cita rasa khas serta pelayanan cepat dan berkualitas.
                    </p>
                    <!-- Social Media -->
                    <div class="d-flex gap-2 mb-3">
                        <a href="https://wa.me/6285211427272" target="_blank" class="social-icon-btn" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="https://instagram.com/ayamgeprekmaseko" target="_blank" class="social-icon-btn" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://facebook.com/ayamgeprekmaseko" target="_blank" class="social-icon-btn" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="https://tiktok.com/@ayamgeprekmaseko" target="_blank" class="social-icon-btn" title="TikTok"><i class="bi bi-tiktok"></i></a>
                    </div>
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background:linear-gradient(135deg,#FCE4EC,#FFF5F6);border:1px solid #F5E6E8;">
                        <i class="bi bi-shield-check text-success"></i>
                        <small class="text-muted fw-medium" style="font-size:0.78rem;">100% Aman &amp; Terpercaya</small>
                    </div>
                </div>

                <!-- Col 2: Menu Footer -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h5 class="footer-heading">Menu</h5>
                    <ul class="list-unstyled footer-links mb-0">
                        <li class="mb-2"><a href="<?= base_url(); ?>"><i class="bi bi-chevron-right me-1 small opacity-50"></i>Beranda</a></li>
                        <li class="mb-2"><a href="<?= base_url('katalog'); ?>"><i class="bi bi-chevron-right me-1 small opacity-50"></i>Semua Menu</a></li>
                        <li class="mb-2"><a href="<?= base_url('catering'); ?>"><i class="bi bi-chevron-right me-1 small opacity-50"></i>Katering</a></li>
                        <li class="mb-2"><a href="<?= base_url('promo'); ?>"><i class="bi bi-chevron-right me-1 small opacity-50"></i>Promo</a></li>
                        <li class="mb-2"><a href="<?= base_url('tentang'); ?>"><i class="bi bi-chevron-right me-1 small opacity-50"></i>Tentang Kami</a></li>
                    </ul>
                </div>

                <!-- Col 3: Bantuan -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h5 class="footer-heading">Bantuan</h5>
                    <ul class="list-unstyled footer-links mb-0">
                        <li class="mb-2"><a href="#" data-bs-toggle="modal" data-bs-target="#modalCaraPesan"><i class="bi bi-chevron-right me-1 small opacity-50"></i>Cara Pemesanan</a></li>
                        <li class="mb-2"><a href="<?= base_url('bantuan'); ?>"><i class="bi bi-chevron-right me-1 small opacity-50"></i>Hubungi Admin</a></li>
                        <li class="mb-2"><a href="#" data-bs-toggle="modal" data-bs-target="#modalKebijakanPrivasi"><i class="bi bi-chevron-right me-1 small opacity-50"></i>Kebijakan Privasi</a></li>
                        <li class="mb-2"><a href="#" data-bs-toggle="modal" data-bs-target="#modalSyaratKetentuan"><i class="bi bi-chevron-right me-1 small opacity-50"></i>Syarat &amp; Ketentuan</a></li>
                        <li class="mb-2"><a href="#" data-bs-toggle="modal" data-bs-target="#modalFAQ"><i class="bi bi-chevron-right me-1 small opacity-50"></i>FAQ</a></li>
                    </ul>
                </div>

                <!-- Col 4: Informasi Toko -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-heading">Informasi Toko</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="footer-contact-item">
                            <a href="https://www.google.com/maps/search/?api=1&amp;query=Jl.+Raya+Serang+No.Km.18+No.02,+Bojong,+Kec.+Cikupa,+Kabupaten+Tangerang,+Banten+15710" target="_blank" class="footer-contact-link d-flex align-items-start gap-2">
                                <div style="width:32px;height:32px;background:#FFEBEE;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
                                    <i class="bi bi-geo-alt-fill text-danger" style="font-size:0.9rem;"></i>
                                </div>
                                <span style="font-size:0.87rem;">Jl. Raya Serang No.Km.18 No.02, Bojong, Kec. Cikupa, Kab. Tangerang, Banten 15710 <i class="bi bi-box-arrow-up-right ms-1 small opacity-50"></i></span>
                            </a>
                        </li>
                        <li class="footer-contact-item">
                            <div class="d-flex align-items-start gap-2">
                                <div style="width:32px;height:32px;background:#FCE4EC;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
                                    <i class="bi bi-clock-fill text-primary-custom" style="font-size:0.9rem;"></i>
                                </div>
                                <div style="font-size:0.87rem;">
                                    <strong class="text-dark d-block">Jam Operasional:</strong>
                                    <span>Senin – Minggu (09.00 – 21.00 WIB)</span>
                                </div>
                            </div>
                        </li>
                        <li class="footer-contact-item">
                            <a href="mailto:admin@ayamgeprekmaseko.com" class="footer-contact-link d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;background:#FCE4EC;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="bi bi-envelope-fill text-primary-custom" style="font-size:0.9rem;"></i>
                                </div>
                                <span style="font-size:0.87rem;">admin@ayamgeprekmaseko.com</span>
                            </a>
                        </li>
                        <li class="footer-contact-item">
                            <a href="https://wa.me/6285211427272" target="_blank" class="footer-contact-link d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;background:#E8F5E9;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="bi bi-whatsapp text-success" style="font-size:0.9rem;"></i>
                                </div>
                                <span style="font-size:0.87rem;">+62 852-1142-7272</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Newsletter / CTA Banner -->
            <div class="rounded-4 p-4 mb-4" style="background:linear-gradient(135deg,#B76E79 0%,#D48C9A 50%,#E8A0B0 100%);">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-7 mb-3 mb-md-0">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:48px;height:48px;background:rgba(255,255,255,0.2);border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="bi bi-bell-fill text-white fs-4"></i>
                            </div>
                            <div>
                                <h6 class="text-white fw-bold mb-1" style="font-size:1rem;">Jangan Lewatkan Promo Terbaru!</h6>
                                <p class="text-white mb-0 opacity-75" style="font-size:0.82rem;">Dapatkan info promo, menu baru, dan voucher diskon langsung ke WhatsApp Anda.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-5 text-md-end">
                        <a href="https://wa.me/6285211427272?text=Halo%20Admin%2C%20saya%20ingin%20mendapatkan%20info%20promo%20terbaru%20Ayam%20Geprek%20Maseko" target="_blank" class="btn btn-light rounded-pill px-4 py-2 fw-bold shadow-sm" style="color:#B76E79;border:none;">
                            <i class="bi bi-whatsapp me-2"></i>Gabung Sekarang
                        </a>
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 py-3 mb-2">
                <small class="text-muted fw-semibold me-2" style="font-size:0.78rem;">Metode Pembayaran:</small>
                <div class="d-flex gap-2 flex-wrap justify-content-center">
                    <span class="badge rounded-pill px-3 py-2" style="background:#fff;border:1px solid #E8D5D7;color:#4E342E;font-size:0.75rem;font-weight:600;"><i class="bi bi-bank me-1"></i>Transfer Bank</span>
                    <span class="badge rounded-pill px-3 py-2" style="background:#fff;border:1px solid #E8D5D7;color:#4E342E;font-size:0.75rem;font-weight:600;"><i class="bi bi-wallet2 me-1"></i>E-Wallet</span>
                    <span class="badge rounded-pill px-3 py-2" style="background:#fff;border:1px solid #E8D5D7;color:#4E342E;font-size:0.75rem;font-weight:600;"><i class="bi bi-credit-card me-1"></i>Midtrans</span>
                    <span class="badge rounded-pill px-3 py-2" style="background:#fff;border:1px solid #E8D5D7;color:#4E342E;font-size:0.75rem;font-weight:600;"><i class="bi bi-cash-coin me-1"></i>COD</span>
                    <span class="badge rounded-pill px-3 py-2" style="background:#fff;border:1px solid #E8D5D7;color:#4E342E;font-size:0.75rem;font-weight:600;"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                </div>
            </div>
        </div>

        <!-- Copyright Bottom Bar -->
        <div class="copyright-section py-3">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                        <p class="mb-0 fw-semibold" style="font-size:0.88rem;">&copy; 2026 Ayam Geprek Maseko. Seluruh Hak Cipta Dilindungi.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <small class="opacity-75" style="font-size:0.8rem;">Dikembangkan dengan <i class="bi bi-heart-fill text-danger" style="font-size:0.7rem;"></i> menggunakan CodeIgniter 3</small>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})" id="btnBackToTop" class="btn position-fixed shadow-lg" style="bottom:24px;right:24px;z-index:1050;width:44px;height:44px;border-radius:14px;background:linear-gradient(135deg,#B76E79,#D48C9A);color:#fff;border:none;display:none;align-items:center;justify-content:center;transition:all 0.3s;">
        <i class="bi bi-chevron-up fw-bold"></i>
    </button>
    <script>
    window.addEventListener('scroll', function() {
        var btn = document.getElementById('btnBackToTop');
        if (btn) {
            if (window.scrollY > 400) {
                btn.style.display = 'flex';
                btn.style.opacity = '1';
            } else {
                btn.style.opacity = '0';
                setTimeout(function(){ if (window.scrollY <= 400 && btn) btn.style.display = 'none'; }, 300);
            }
        }
    });
    </script>

    <!-- Modal Cara Pemesanan -->
    <div class="modal fade" id="modalCaraPesan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-pastel-pink border-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-cart-check me-2"></i>Cara Pemesanan Online</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100 border">
                                <h6 class="fw-bold text-primary-custom mb-2">1. Pilih Menu & Variasi</h6>
                                <p class="small text-muted mb-0">Buka halaman <strong>Semua Menu</strong> atau <strong>Beranda</strong>. Pilih varian menu, tentukan level pedas sambal, jenis nasi, topping, dan jumlah pesanan.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100 border">
                                <h6 class="fw-bold text-primary-custom mb-2">2. Tambah ke Keranjang</h6>
                                <p class="small text-muted mb-0">Klik tombol <strong>+ Tambah</strong>. Anda dapat menambahkan beberapa menu favorit lainnya sekaligus ke keranjang belanja.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100 border">
                                <h6 class="fw-bold text-primary-custom mb-2">3. Checkout & Alamat</h6>
                                <p class="small text-muted mb-0">Buka keranjang, pilih menu yang akan dipesan, lalu klik <strong>Checkout</strong>. Tentukan titik lokasi pengiriman dan klaim voucher promo diskon.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100 border">
                                <h6 class="fw-bold text-primary-custom mb-2">4. Pembayaran & Pelacakan</h6>
                                <p class="small text-muted mb-0">Pilih metode pembayaran (Transfer, E-Wallet, Midtrans, atau COD), selesaikan transaksi, dan pantau posisi pesanan secara real-time di menu <strong>Tracking Pesanan</strong>.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    <a href="<?= base_url('katalog'); ?>" class="btn btn-primary-custom rounded-pill px-4 fw-bold">Pesan Sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Kebijakan Privasi -->
    <div class="modal fade" id="modalKebijakanPrivasi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-pastel-pink border-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-shield-lock me-2"></i>Kebijakan Privasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted">Ayam Geprek Maseko berkomitmen untuk menjaga dan melindungi privasi serta keamanan data pribadi seluruh pengguna dan pelanggan kami.</p>
                    <h6 class="fw-bold text-dark">1. Pengumpulan Informasi</h6>
                    <p class="small text-muted">Informasi pribadi seperti nama lengkap, nomor telepon, alamat email, dan alamat pengiriman dikumpulkan saat Anda mendaftar akun atau melakukan pemesanan.</p>
                    <h6 class="fw-bold text-dark">2. Penggunaan Informasi</h6>
                    <p class="small text-muted">Informasi Anda hanya digunakan untuk memproses pesanan, pengiriman makanan, konfirmasi pembayaran, serta penyampaian notifikasi promo dan kompensasi.</p>
                    <h6 class="fw-bold text-dark">3. Keamanan Data</h6>
                    <p class="small text-muted">Kami tidak pernah menjual, menyewakan, atau membagikan data pribadi Anda kepada pihak ketiga di luar kepentingan transaksi pengiriman dan pembayaran.</p>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Syarat & Ketentuan -->
    <div class="modal fade" id="modalSyaratKetentuan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-pastel-pink border-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-file-text me-2"></i>Syarat & Ketentuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <h6 class="fw-bold text-dark">1. Jam Operasional Pemesanan</h6>
                    <p class="small text-muted">Pemesanan online diproses setiap hari pukul <strong>09.00 – 21.00 WIB</strong>. Pesanan yang dibuat di luar jam operasional akan dijadwalkan secara otomatis untuk diproses keesokan harinya mulai pukul 09.00 WIB.</p>
                    <h6 class="fw-bold text-dark">2. Ketentuan Pembayaran</h6>
                    <p class="small text-muted">Pelanggan wajib menyelesaikan pembayaran sesuai metode yang dipilih. Pesanan yang belum dibayar dalam batas waktu tertentu dapat dibatalkan otomatis oleh sistem.</p>
                    <h6 class="fw-bold text-dark">3. Pengiriman & Pembatalan</h6>
                    <p class="small text-muted">Pengiriman dilakukan oleh kurir internal atau pengantar resmi toko. Pesanan yang sudah dalam status 'Sedang Diproses' atau 'Sedang Diantar' tidak dapat dibatalkan secara sepihak.</p>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal FAQ -->
    <div class="modal fade" id="modalFAQ" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-pastel-pink border-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-question-circle me-2"></i>Pertanyaan Umum (FAQ)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="accordion accordion-flush" id="faqAccordion">
                        <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Berapa lama estimasi pengiriman pesanan?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small text-muted">
                                    Estimasi waktu pengiriman berkisar antara 20 hingga 45 menit tergantung jarak lokasi pengiriman dari outlet kami di Cikupa dan kepadatan antrean pesanan di dapur.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Apakah saya bisa meminta tingkat pedas sambal khusus?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small text-muted">
                                    Tentu saja! Anda dapat memilih tingkat pedas sambal dari Level 0 (Tidak Pedas) hingga Level 5+ pada opsi detail pesanan sebelum memasukkan produk ke keranjang.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Apakah Ayam Geprek Maseko melayani pesanan Katering partai besar?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small text-muted">
                                    Ya, kami siap melayani pesanan katering untuk acara kantor, syukuran, ulang tahun, dan event lainnya. Anda dapat memesan melalui halaman <strong>Katering</strong> atau menghubungi Admin via WhatsApp.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    <a href="<?= base_url('bantuan'); ?>" class="btn btn-primary-custom rounded-pill px-4 fw-bold">Pusat Bantuan</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Custom JS -->
    <script src="<?= base_url('assets/js/script.js'); ?>"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // Search Realtime feature
        const searchInput = document.querySelector('#searchModal input[name="q"]');
        const searchModalBody = document.querySelector('#searchModal .modal-body');
        
        // Buat container untuk hasil
        const resultContainer = document.createElement('div');
        resultContainer.className = 'mt-3 search-results';
        searchModalBody.appendChild(resultContainer);

        let searchTimeout;
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            let q = e.target.value;
            
            if (q.length < 2) {
                resultContainer.innerHTML = '';
                return;
            }

            searchTimeout = setTimeout(() => {
                fetch('<?= base_url('home/get_search_produk'); ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'q=' + encodeURIComponent(q)
                })
                .then(response => response.json())
                .then(data => {
                    resultContainer.innerHTML = '';
                    if(data.length > 0) {
                        let html = '<div class="list-group list-group-flush">';
                        data.forEach(p => {
                            let price = new Intl.NumberFormat('id-ID').format(p.harga);
                            html += `
                            <a href="<?= base_url('katalog/detail/'); ?>${p.id_produk}" class="list-group-item list-group-item-action d-flex align-items-center border-0 mb-2 rounded-3 bg-light hover-scale">
                                <img src="<?= base_url('assets/images/'); ?>${p.gambar}" class="rounded-3 me-3 object-fit-cover" width="60" height="60" onerror="this.src='<?= base_url('assets/images/default.jpg'); ?>'">
                                <div>
                                    <h6 class="mb-0 fw-bold">${p.nama_produk}</h6>
                                    <small class="text-muted">${p.nama_kategori} &bull; Rp ${price}</small>
                                </div>
                            </a>
                            `;
                        });
                        html += '</div>';
                        resultContainer.innerHTML = html;
                    } else {
                        resultContainer.innerHTML = '<div class="text-center text-muted py-3">Tidak ada produk ditemukan.</div>';
                    }
                });
            }, 300);
        });

        // Kategori Filter AJAX
        document.querySelectorAll('#kategori a, .kat-filter-btn').forEach(function(el) {
            el.addEventListener('click', function(e) {
                e.preventDefault();
                let kat = this.getAttribute('data-kategori');
                if(!kat && this.href.includes('?kat=')) {
                    let urlParams = new URLSearchParams(this.href.split('?')[1]);
                    kat = urlParams.get('kat');
                }
                
                let container = document.querySelector('.menu-favorit .row, #menu-grid-container');
                if(!container) return;

                // Apply Fade In & Slide Up Animation
                container.style.opacity = '0';
                container.style.transform = 'translateY(20px)';
                container.style.transition = 'all 0.4s ease';

                fetch('<?= base_url('home/get_produk_by_kategori'); ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'kategori=' + encodeURIComponent(kat)
                })
                .then(response => response.json())
                .then(data => {
                    container.innerHTML = '';
                    
                    if(data && data.length > 0) {
                        data.forEach(p => {
                            let price = new Intl.NumberFormat('id-ID').format(p.harga);
                            let rating = p.rating > 0 ? p.rating : '4.8';
                            let html = `
                            <div class="col-md-3 col-sm-6 mb-4">
                                <div class="card card-product bg-white border-0 shadow-sm rounded-4 h-100 overflow-hidden position-relative hover-scale">
                                    <div class="position-absolute top-0 start-0 p-3 z-1">
                                        <span class="badge bg-danger rounded-pill">Spesial</span>
                                    </div>
                                    <div class="product-img-wrapper overflow-hidden" style="height: 180px;">
                                        <img src="<?= base_url('assets/images/'); ?>${p.gambar || 'default.jpg'}" class="card-img-top w-100 h-100 object-fit-cover transition-transform" onerror="this.src='<?= base_url('assets/images/default.jpg'); ?>'">
                                    </div>
                                    <div class="card-body p-4 d-flex flex-column">
                                        <small class="text-primary-custom fw-bold mb-1">${p.nama_kategori || 'Kategori'}</small>
                                        <h5 class="card-title fw-bold mb-2 text-dark">${p.nama_produk}</h5>
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="bi bi-star-fill text-warning me-1"></i>
                                            <span class="fw-medium">${rating}</span>
                                        </div>
                                        <div class="mt-auto d-flex justify-content-between align-items-center">
                                            <h5 class="text-primary-custom fw-bold mb-0">Rp ${price}</h5>
                                        </div>
                                        <div class="d-flex gap-2 mt-3">
                                            <a href="<?= base_url('katalog/detail/'); ?>${p.id_produk}" class="btn btn-outline-primary-custom rounded-pill flex-grow-1">Detail</a>
                                            <button onclick="addCartHome(this, ${p.id_produk})" class="btn btn-primary-custom rounded-circle p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                                <i class="bi bi-plus-lg"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            `;
                            container.insertAdjacentHTML('beforeend', html);
                        });
                    } else {
                        container.innerHTML = `
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted mb-3 d-block"></i>
                            <h5 class="fw-bold text-muted mb-1">Belum ada menu pada kategori ini.</h5>
                            <p class="text-muted small mb-0">Silakan pilih kategori lainnya untuk menjelajahi kelezatan Maseko.</p>
                        </div>`;
                    }

                    // Trigger Slide Up + Fade In
                    requestAnimationFrame(() => {
                        container.style.opacity = '1';
                        container.style.transform = 'translateY(0)';
                    });
                });
            });
        });
    </script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php if($this->session->flashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= $this->session->flashdata('success'); ?>',
            confirmButtonColor: '#B76E79'
        });
        <?php endif; ?>

        <?php if(isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Logout Berhasil',
            text: 'Terima kasih telah menggunakan Ayam Geprek Maseko.',
            confirmButtonColor: '#B76E79',
            timer: 3000,
            timerProgressBar: true
        }).then(() => {
            window.history.replaceState({}, document.title, window.location.pathname);
        });
        <?php endif; ?>
    </script>

    <?php if($this->session->userdata('customer_login')): ?>
    <script>
        function checkNotifications() {
            fetch('<?= base_url('tracking/check_notifications'); ?>')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success' && data.notifications.length > 0) {
                    data.notifications.forEach(notif => {
                        let iconVal = 'info';
                        let titleVal = 'Info Pesanan';
                        if(notif.status === 'Pesanan Diterima') { iconVal = 'success'; titleVal = '📝 Pesanan Diterima'; }
                        if(notif.status === 'Sedang Diproses') { iconVal = 'info'; titleVal = '👨‍🍳 Sedang Diproses'; }
                        if(notif.status === 'Sedang Disiapkan') { iconVal = 'info'; titleVal = '🍽️ Sedang Disiapkan'; }
                        if(notif.status === 'Sedang Diantar') { iconVal = 'info'; titleVal = '🛵 Sedang Diantar'; }
                        if(notif.status === 'Mengalami Keterlambatan') { iconVal = 'warning'; titleVal = '⚠️ Pesanan Terlambat'; }
                        if(notif.status === 'Kompensasi') { 
                            iconVal = 'success'; 
                            titleVal = '🎁 Anda Mendapat Voucher!'; 
                            Swal.fire({
                                icon: 'success',
                                title: titleVal,
                                text: 'Sebagai permohonan maaf atas keterlambatan, Anda mendapatkan voucher yang dapat digunakan pada pembelian berikutnya. Cek menu Voucher Saya!',
                                confirmButtonColor: '#F48FB1'
                            });
                            return; // Stop standard toast for compensation
                        }
                        if(notif.status === 'Pesanan Selesai') { iconVal = 'success'; titleVal = '✅ Pesanan Selesai'; }
                        if(notif.status === 'Dibatalkan') { iconVal = 'error'; titleVal = '❌ Pesanan Dibatalkan'; }
                        
                        let textVal = notif.keterangan;
                        if(notif.status === 'Mengalami Keterlambatan') {
                            try {
                                let ket = JSON.parse(notif.keterangan);
                                textVal = "Pesanan Anda terlambat. Alasan: " + ket.alasan;
                            } catch(e) {}
                        }
                        
                        Swal.fire({
                            icon: iconVal,
                            title: titleVal,
                            text: textVal,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 5000,
                            timerProgressBar: true,
                            customClass: {
                                popup: 'colored-toast'
                            }
                        });
                        
                        // Notification displayed via Toast/SweetAlert without page reload
                    });
                }
            })
            .catch(e => console.error(e));
        }
        
        // Cek setiap 10 detik
        setInterval(checkNotifications, 10000);
        // Cek saat awal load
        setTimeout(checkNotifications, 1500);
    </script>
    <?php endif; ?>
    <!-- CountUp.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.8.0/countUp.umd.js"></script>

    <!-- Global Fetch Interceptor untuk Session Expiration & Redirect Otomatis -->
    <script>
        (function() {
            var origFetch = window.fetch;
            if (origFetch) {
                window.fetch = function() {
                    return origFetch.apply(this, arguments).then(function(response) {
                        var clone = response.clone();
                        clone.json().then(function(data) {
                            if (data && data.status === 'error' && data.redirect) {
                                window.location.href = data.redirect;
                            }
                        }).catch(function() {});
                        return response;
                    });
                };
            }
        })();
    </script>
</body>
</html>
