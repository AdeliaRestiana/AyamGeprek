<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    body {
        background-color: #FAF5F5;
    }
    .profile-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        background: #fff;
    }
    .profile-img-container {
        position: relative;
        display: inline-block;
        margin-bottom: 15px;
    }
    .profile-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #FCE4EC;
    }
    .edit-badge {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #B76E79;
        color: white;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        cursor: pointer;
        border: 2px solid white;
        transition: 0.2s;
    }
    .edit-badge:hover {
        background: #FF80AB;
    }
    
    .menu-list .list-group-item {
        border: none;
        padding: 12px 20px;
        margin-bottom: 5px;
        border-radius: 8px;
        color: #4E342E;
        font-weight: 500;
        display: flex;
        align-items: center;
        transition: 0.2s;
        background: transparent;
    }
    .menu-list .list-group-item i {
        margin-right: 12px;
        font-size: 1.1rem;
        color: #8D6E63;
    }
    .menu-list .list-group-item:hover {
        background: #FCE4EC;
        color: #B76E79;
    }
    .menu-list .list-group-item:hover i {
        color: #B76E79;
    }
    .menu-list .list-group-item.active {
        background: #FCE4EC;
        color: #B76E79;
    }
    .menu-list .list-group-item.active i {
        color: #B76E79;
    }
    .menu-list .text-danger {
        color: #dc3545 !important;
    }
    .menu-list .text-danger i {
        color: #dc3545 !important;
    }
    
    .poin-card {
        background: linear-gradient(135deg, #B76E79 0%, #D48C9A 100%);
        border-radius: 16px;
        color: white;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(183,110,121,0.2);
    }
    .poin-progress {
        height: 6px;
        background: rgba(255,255,255,0.3);
        border-radius: 3px;
        margin: 15px 0 10px;
    }
    .poin-progress-bar {
        height: 100%;
        background: white;
        border-radius: 3px;
        width: 75%;
    }
    
    .stat-card {
        background: #FDF4F6;
        border-radius: 16px;
        padding: 20px;
        border: none;
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #FCE4EC;
        color: #B76E79;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    
    .section-title {
        font-weight: 700;
        color: #4E342E;
        margin-bottom: 15px;
        font-size: 1.1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .section-title a {
        font-size: 0.85rem;
        color: #B76E79;
        text-decoration: none;
        font-weight: 500;
    }
    
    .order-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }
    .order-item:last-child {
        border-bottom: none;
    }
    .order-img {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        object-fit: cover;
        margin-right: 15px;
    }
    
    .address-card, .voucher-card {
        border: 1px solid #FCE4EC;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 10px;
        transition: 0.2s;
    }
    .address-card:hover, .voucher-card:hover {
        border-color: #B76E79;
    }
    
    .settings-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .setting-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex: 1;
        padding: 15px;
        text-align: center;
        cursor: pointer;
        transition: 0.2s;
        border-radius: 12px;
    }
    .setting-item:hover {
        background: #FCE4EC;
    }
    .setting-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #FDF4F6;
        color: #B76E79;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 10px;
    }
    .badge-soft-pink {
        background: #FCE4EC;
        color: #B76E79;
    }
    .badge-soft-gray {
        background: #F5F5F5;
        color: #666;
    }
</style>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="profile-card p-4 text-center mb-4">
                <div class="profile-img-container" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                    <img src="<?= base_url('assets/images/'.(isset($customer->foto) && $customer->foto ? $customer->foto : 'default_user.png')); ?>" class="profile-img" alt="Profile Picture" onerror="this.src='https://via.placeholder.com/150';">
                    <div class="edit-badge">
                        <i class="bi bi-pencil-fill"></i>
                    </div>
                </div>
                <h5 class="fw-bold mb-1" style="color:#4E342E;"><?= $customer->nama; ?></h5>
                <p class="text-muted small mb-2"><?= $customer->email; ?></p>
                <div class="d-inline-block px-3 py-1 bg-light rounded-pill small fw-medium text-muted mb-4 border" id="sidebar-member-badge">
                    <i class="bi bi-award text-warning me-1"></i> <span id="sidebar-member-level">Memuat...</span>
                </div>
                
                <div class="list-group menu-list text-start">
                    <a href="#" class="list-group-item tab-link active" data-tab="profil" onclick="switchTab('profil', this); return false;"><i class="bi bi-person"></i> Profil Saya</a>
                    <a href="#" class="list-group-item tab-link" data-tab="pesanan" onclick="switchTab('pesanan', this); return false;"><i class="bi bi-bag"></i> Pesanan Saya</a>
                    <a href="<?= base_url('favorit'); ?>" class="list-group-item"><i class="bi bi-heart"></i> Favorit Saya</a>
                    <a href="#" class="list-group-item tab-link" data-tab="alamat" onclick="switchTab('alamat', this); return false;"><i class="bi bi-geo-alt"></i> Alamat Tersimpan</a>
                    <a href="#" class="list-group-item"><i class="bi bi-ticket-perforated"></i> Voucher Saya</a>
                    <a href="#" class="list-group-item tab-link" data-tab="review" onclick="switchTab('review', this); return false;"><i class="bi bi-star"></i> Review Saya</a>
                    <a href="#" class="list-group-item" data-bs-toggle="modal" data-bs-target="#editProfileModal"><i class="bi bi-gear"></i> Pengaturan Akun</a>
                    <hr class="my-2" style="border-color:#eee;">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModalCustomer" class="list-group-item text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
                </div>
            </div>
            
            <!-- Poin Card -->
            <div class="poin-card">
                <p class="small fw-bold mb-1 text-uppercase" style="letter-spacing:1px; opacity:0.9;">Poin Maseko</p>
                <h2 class="fw-bold mb-0"><span id="sidebar-poin">0</span> <span class="fs-6 fw-normal">Poin</span></h2>
                <div class="poin-progress">
                    <div class="poin-progress-bar" style="width: 100%;"></div>
                </div>
                <p class="small mb-0" style="opacity:0.9;">Tukarkan poin saat checkout</p>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <!-- Skeleton Loading -->
            <div id="dashboard-skeleton">
                <div class="mb-4">
                    <div class="skeleton skeleton-title"></div>
                    <div class="skeleton skeleton-text" style="width: 40%"></div>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-3"><div class="skeleton" style="height: 120px;"></div></div>
                    <div class="col-3"><div class="skeleton" style="height: 120px;"></div></div>
                    <div class="col-3"><div class="skeleton" style="height: 120px;"></div></div>
                    <div class="col-3"><div class="skeleton" style="height: 120px;"></div></div>
                </div>
                <div class="mb-4"><div class="skeleton" style="height: 150px;"></div></div>
                <div class="row g-4">
                    <div class="col-6"><div class="skeleton" style="height: 250px;"></div></div>
                    <div class="col-6"><div class="skeleton" style="height: 250px;"></div></div>
                </div>
            </div>

            <!-- Actual Dashboard Content -->
            <div id="tab-profil" class="profile-tab" style="display: none;">
                <!-- Header -->
                <div class="mb-4" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="fw-bold" style="color:#4E342E;">Halo, <?= explode(' ', $customer->nama)[0]; ?>! 👋</h2>
                    <p class="text-muted mb-1">Selamat datang kembali di Ayam Geprek Maseko.</p>
                    <small class="text-secondary fw-medium"><i class="bi bi-calendar3 me-1"></i> <?= date('l, d F Y'); ?></small>
                </div>

                <!-- 4 Stat Cards -->
                <div class="row mb-4 g-3">
                    <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="150">
                        <div class="dashboard-card p-3 h-100 text-center">
                            <div class="fs-1 mb-2">📦</div>
                            <h3 class="fw-bold mb-0 text-primary-custom" id="count-pesanan">0</h3>
                            <p class="small text-muted mb-0 fw-medium mt-1">Total Pesanan</p>
                            <small style="font-size: 0.65rem;" class="text-secondary">Telah Selesai</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="dashboard-card p-3 h-100 text-center">
                            <div class="fs-1 mb-2">❤️</div>
                            <h3 class="fw-bold mb-0 text-danger" id="count-favorit">0</h3>
                            <p class="small text-muted mb-0 fw-medium mt-1">Menu Favorit</p>
                            <small style="font-size: 0.65rem;" class="text-secondary">Tersimpan</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="250">
                        <div class="dashboard-card p-3 h-100 text-center">
                            <div class="fs-1 mb-2">🎁</div>
                            <h3 class="fw-bold mb-0 text-warning" id="count-voucher">0</h3>
                            <p class="small text-muted mb-0 fw-medium mt-1">Voucher Aktif</p>
                            <small style="font-size: 0.65rem;" class="text-secondary">Siap digunakan</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="dashboard-card p-3 h-100 text-center">
                            <div class="fs-1 mb-2">🏆</div>
                            <h5 class="fw-bold mb-1 text-info mt-2" style="font-size: 1rem;" id="stat-member-level">-</h5>
                            <small style="font-size: 0.65rem;" class="text-secondary d-block fw-bold" id="stat-member-completed">0 Pesanan</small>
                            <small style="font-size: 0.65rem;" class="text-secondary" id="stat-member-remaining">-</small>
                        </div>
                    </div>
                </div>

                <!-- Progress Member -->
                <div class="dashboard-card p-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <h6 class="fw-bold mb-0 text-primary-custom" id="prog-member-level">🥇 -</h6>
                        <small class="text-muted fw-bold" id="prog-member-text">0 / 0 Pesanan</small>
                    </div>
                    <div class="progress shadow-sm" style="height: 12px; border-radius: 10px; background-color: #fce4ec;">
                        <div class="progress-bar bg-primary-custom progress-member-bar" id="prog-member-bar" role="progressbar" style="width: 0%; border-radius: 10px; transition: width 1.5s ease-out;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="text-muted small mt-2 mb-0" id="prog-member-desc">-</p>
                </div>

                <div id="container-pesanan-aktif"></div>

                <!-- Promo Banner -->
                <?php if(!empty($promos)): ?>
                <div class="mb-4 position-relative rounded-4 overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="200" style="height: 150px; background: #fff;">
                    <?php foreach($promos as $i => $promo): ?>
                        <div class="promo-slide position-absolute w-100 h-100 animate__animated <?= $i===0 ? 'animate__fadeIn' : 'd-none'; ?>" id="promo-slide-<?= $i; ?>" style="background-color: <?= $promo->warna_banner ?: '#F78FB3'; ?>;">
                            <div class="row h-100 align-items-center">
                                <div class="col-8 ps-4 text-white">
                                    <h5 class="fw-bold mb-1"><?= $promo->judul_promo; ?></h5>
                                    <p class="small mb-0 opacity-75"><?= $promo->deskripsi; ?></p>
                                </div>
                                <div class="col-4 text-end pe-0 h-100">
                                    <img src="<?= base_url('assets/images/'.($promo->gambar ?: 'default.jpg')); ?>" class="h-100 w-100" style="object-fit: cover; object-position: left; opacity: 0.8;" alt="Promo">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="row g-4 mb-4">
                    <!-- Voucher Saya -->
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="250">
                        <div class="dashboard-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">🎁 Voucher Saya</h6>
                                <?php if(!empty($vouchers) && count($vouchers)>3): ?>
                                    <a href="#" class="small text-decoration-none">Lihat Semua</a>
                                <?php endif; ?>
                            </div>
                            <div id="container-voucher"></div>
                        </div>
                    </div>

                    <!-- Menu Favorit -->
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="dashboard-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">❤️ Menu Favorit</h6>
                                <a href="<?= base_url('favorit'); ?>" class="small text-decoration-none">Lihat Semua</a>
                            </div>
                            <div id="container-favorit" class="row g-2"></div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <!-- Rekomendasi Untuk Anda -->
                    <div class="col-12" data-aos="fade-up" data-aos-delay="100">
                        <div class="dashboard-card p-4">
                            <h6 class="fw-bold mb-3">✨ Rekomendasi Untuk Anda</h6>
                            <div class="row g-3">
                                <?php if(!empty($rekomendasi)): foreach($rekomendasi as $rk): ?>
                                    <div class="col-md-3 col-6">
                                        <div class="fav-menu-card dashboard-card bg-white position-relative border border-light h-100">
                                            <div class="fav-img-wrapper" style="height: 110px;">
                                                <img src="<?= base_url('assets/images/'.($rk->gambar ?: 'default.jpg')); ?>" class="w-100 h-100" style="object-fit: cover;" alt="<?= $rk->nama_produk; ?>">
                                                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-25 d-flex justify-content-center align-items-center fav-detail-btn" style="border-radius: 20px 20px 0 0;">
                                                    <a href="<?= base_url('home#menu'); ?>" class="btn btn-sm btn-light rounded-pill px-3 fw-bold btn-hover-effect">Pesan</a>
                                                </div>
                                            </div>
                                            <div class="p-2 text-center border-top">
                                                <h6 class="mb-0 fw-bold small text-truncate text-dark"><?= $rk->nama_produk; ?></h6>
                                                <small class="text-primary-custom fw-bold">Rp <?= number_format($rk->harga,0,',','.'); ?></small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <!-- Riwayat Pesanan Singkat -->
                    <div class="col-md-8" data-aos="fade-up" data-aos-delay="150">
                        <div class="dashboard-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">📜 Riwayat Pesanan Singkat</h6>
                                <a href="<?= base_url('tracking'); ?>" class="small text-decoration-none">Lihat Semua</a>
                            </div>
                            <div id="container-riwayat-singkat"></div>
                        </div>
                    </div>

                    <!-- Bantuan -->
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="dashboard-card p-4 h-100 text-center d-flex flex-column justify-content-center align-items-center" style="background: linear-gradient(135deg, #FCE4EC 0%, #fff 100%); position: relative;">
                            <div class="bg-white rounded-circle d-flex justify-content-center align-items-center shadow-sm mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-chat-dots fs-2 text-primary-custom"></i>
                            </div>
                            <h6 class="fw-bold mb-1">💬 Butuh Bantuan?</h6>
                            <p class="small text-muted mb-3" style="font-size: 0.8rem;">Jika Anda memiliki pertanyaan mengenai pesanan, pembayaran, voucher, atau layanan kami, silakan hubungi Admin melalui Pusat Bantuan.</p>
                            
                            <!-- Bantuan Stats -->
                            <div class="d-flex justify-content-center gap-3 w-100 mb-3" id="bantuanStats" style="display: none !important;">
                                <div class="bg-white rounded-3 p-2 shadow-sm flex-fill border border-light">
                                    <small class="d-block text-muted" style="font-size: 0.7rem;">Aktif</small>
                                    <span class="fw-bold text-dark" id="statAktif">0</span>
                                </div>
                                <div class="bg-white rounded-3 p-2 shadow-sm flex-fill border border-light position-relative">
                                    <small class="d-block text-muted" style="font-size: 0.7rem;">Belum Dibaca</small>
                                    <span class="fw-bold text-danger" id="statUnread">0</span>
                                </div>
                            </div>

                            <a href="<?= base_url('bantuan'); ?>" class="btn btn-primary-custom rounded-pill btn-sm w-100 fw-bold btn-hover-effect py-2 shadow-sm mt-auto"><i class="bi bi-chat-dots me-2"></i>Hubungi Admin</a>
                        </div>
                    </div>
                    <script>
    const BASE_URL = '<?= base_url(); ?>';
    // --- TAB & AJAX LOGIC ---
    function switchTab(tabId, el) {
        const skel = document.getElementById('dashboard-skeleton');
        if (skel) skel.style.display = 'none';

        document.querySelectorAll('.profile-tab').forEach(t => t.style.display = 'none');
        const target = document.getElementById('tab-' + tabId);
        if (target) target.style.display = 'block';

        document.querySelectorAll('.tab-link').forEach(l => l.classList.remove('active'));
        if (!el) el = document.querySelector(`.tab-link[data-tab="${tabId}"]`);
        if (el) el.classList.add('active');

        if (tabId === 'pesanan') fetchPesanan('Semua', document.querySelector('#pesanan-filters .nav-link'));
        else if (tabId === 'alamat') fetchAlamat();
        else if (tabId === 'review') fetchReview();
    }

    function formatRupiah(angka) {
        return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
    }

    // --- ALAMAT LOGIC ---
    const LABEL_ICONS = {'Rumah': 'bi-house-fill', 'Kantor': 'bi-briefcase-fill', 'Kos': 'bi-building-fill', 'Lainnya': 'bi-geo-alt-fill'};
    const LABEL_COLORS = {'Rumah': '#B76E79', 'Kantor': '#5C6BC0', 'Kos': '#26A69A', 'Lainnya': '#8D6E63'};

    function fetchAlamat() {
        if(!document.getElementById('container-alamat-list')) return;
        document.getElementById('container-alamat-list').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary-custom" style="width:2.5rem;height:2.5rem;"></div><p class="text-muted small mt-3">Memuat alamat...</p></div>';
        fetch(BASE_URL + 'profile/get_alamat_ajax', {headers: {'X-Requested-With': 'XMLHttpRequest'}})
            .then(res => res.json())
            .then(data => {
                let html = '';
                if(data.status === 'success' && data.data && data.data.length > 0) {
                    const sorted = [...data.data].sort((a, b) => b.is_utama - a.is_utama);
                    sorted.forEach(a => {
                        const labelIcon  = LABEL_ICONS[a.label_alamat] || 'bi-geo-alt-fill';
                        const labelColor = LABEL_COLORS[a.label_alamat] || '#8D6E63';
                        const jsonStr    = JSON.stringify(a).replace(/'/g, "&apos;").replace(/"/g, "&quot;");
                        const badgeHtml   = a.is_utama == 1 ? `<span class="badge ms-2 px-2 py-1" style="background:#B76E79;font-size:0.68rem;border-radius:20px;"><i class="bi bi-star-fill me-1"></i>Utama</span>` : '';
                        const catatanHtml  = a.catatan_kurir ? `<div class="mt-2 px-2 py-1 rounded-3 d-inline-flex align-items-center gap-1" style="background:#FFF3E0;font-size:0.82rem;color:#795548;"><i class="bi bi-sticky-fill text-warning"></i>&nbsp;${a.catatan_kurir}</div>` : '';
                        const alamatDetail = [a.kelurahan, a.kecamatan, a.kota_kabupaten, a.provinsi].filter(Boolean).join(', ') + (a.kode_pos ? ' ' + a.kode_pos : '');
                        html += `
                        <div class="mb-3 border position-relative" style="border-radius:16px;overflow:hidden;background:#fff;border-color:${a.is_utama==1?'#B76E79':'#e9ecef'}!important;box-shadow:${a.is_utama==1?'0 4px 20px rgba(183,110,121,0.15)':'0 2px 8px rgba(0,0,0,0.05)'}">
                            ${a.is_utama == 1 ? '<div class="position-absolute top-0 start-0 w-100" style="height:3px;background:linear-gradient(90deg,#B76E79,#D48C9A);"></div>' : ''}
                            <div class="p-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-circle d-flex justify-content-center align-items-center flex-shrink-0" style="width:46px;height:46px;background:${labelColor}18;">
                                        <i class="bi ${labelIcon} fs-5" style="color:${labelColor};"></i>
                                    </div>
                                    <div class="flex-grow-1" style="min-width:0;">
                                        <div class="d-flex align-items-center flex-wrap gap-1 mb-1">
                                            <span class="fw-bold text-dark" style="font-size:0.95rem;">${a.label_alamat || 'Alamat'}</span>
                                            ${badgeHtml}
                                        </div>
                                        <div class="mb-1">
                                            <span class="fw-semibold" style="color:#4E342E;font-size:0.92rem;">${a.nama_penerima}</span>
                                            <span class="text-muted mx-2">&middot;</span>
                                            <span class="text-muted" style="font-size:0.9rem;">${a.no_telp}</span>
                                        </div>
                                        <p class="small text-secondary mb-1 lh-base">${a.alamat_lengkap}</p>
                                        ${alamatDetail ? `<p class="small text-muted mb-0">${alamatDetail}</p>` : ''}
                                        ${catatanHtml}
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end align-items-center mt-3 pt-3 border-top gap-2 flex-wrap">
                                    ${a.is_utama == 0 ? `<button class="btn btn-sm fw-medium rounded-pill px-3" style="border:1.5px solid #B76E79;color:#B76E79;font-size:0.83rem;" onclick="setAlamatUtama(${a.id_alamat})"><i class="bi bi-star me-1"></i>Jadikan Utama</button>` : '<span class="small text-muted me-auto"><i class="bi bi-check-circle-fill text-success me-1"></i>Alamat Utama Aktif</span>'}
                                    <button class="btn btn-sm fw-medium rounded-pill px-3" style="border:1.5px solid #5C6BC0;color:#5C6BC0;font-size:0.83rem;" data-bs-toggle="modal" data-bs-target="#alamatModal" data-alamat="${jsonStr}"><i class="bi bi-pencil me-1"></i>Edit</button>
                                    <button class="btn btn-sm fw-medium rounded-pill px-3" style="border:1.5px solid #ef5350;color:#ef5350;font-size:0.83rem;" onclick="hapusAlamat(${a.id_alamat})"><i class="bi bi-trash me-1"></i>Hapus</button>
                                </div>
                            </div>
                        </div>`;
                    });
                } else {
                    html = `
                    <div class="text-center py-5 px-3" style="background:#fff;border-radius:20px;border:2px dashed #FCE4EC;">
                        <div style="width:90px;height:90px;background:linear-gradient(135deg,#FCE4EC,#F8BBD9);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                            <i class="bi bi-geo-alt" style="font-size:2.5rem;color:#B76E79;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color:#4E342E;">Belum Ada Alamat Tersimpan</h5>
                        <p class="text-muted small mb-4 mx-auto" style="max-width:340px;">Tambahkan alamat pengiriman Anda agar proses pemesanan Ayam Geprek Maseko menjadi lebih cepat dan mudah.</p>
                        <button class="btn rounded-pill px-4 py-2 fw-bold shadow-sm" style="background:linear-gradient(135deg,#B76E79,#D48C9A);color:#fff;border:none;" data-bs-toggle="modal" data-bs-target="#alamatModal">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Alamat Pertama
                        </button>
                    </div>`;
                }
                document.getElementById('container-alamat-list').innerHTML = html;
            })
            .catch(err => {
                console.error('fetchAlamat error:', err);
                document.getElementById('container-alamat-list').innerHTML = '<div class="alert alert-danger rounded-3">Gagal memuat alamat. Cek koneksi internet Anda.</div>';
            });
    }

    function submitAlamat(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        const requiredFields = ['nama_penerima', 'no_telp', 'label_alamat', 'provinsi', 'kota_kabupaten', 'kecamatan', 'kelurahan', 'kode_pos', 'alamat_lengkap'];
        let isValid = true;
        
        requiredFields.forEach(field => {
            if(!formData.get(field) || formData.get(field).trim() === '') {
                isValid = false;
            }
        });

        if(!isValid) {
            Swal.fire({icon: 'error', title: 'Alamat Belum Lengkap', text: 'Silakan lengkapi seluruh data alamat (kecuali Catatan Kurir).', confirmButtonColor: '#B76E79'});
            return;
        }
        
        const noTelp = formData.get('no_telp').trim();
        if(!/^[0-9]+$/.test(noTelp)) {
            Swal.fire({icon: 'error', title: 'Nomor Telepon Tidak Valid', text: 'Nomor telepon hanya boleh berisi angka.', confirmButtonColor: '#B76E79'});
            return;
        }

        const kodePos = formData.get('kode_pos').trim();
        if(!/^\d{5}$/.test(kodePos)) {
            Swal.fire({icon: 'error', title: 'Kode Pos Tidak Valid', text: 'Kode pos harus terdiri dari tepat 5 digit angka.', confirmButtonColor: '#B76E79'});
            return;
        }

        Swal.fire({title: 'Menyimpan alamat...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});

        fetch(BASE_URL + 'profile/simpan_alamat_ajax', {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                const isEdit = formData.get('id_alamat') && formData.get('id_alamat') !== '';
                Swal.fire({icon: 'success', title: 'Berhasil!', text: isEdit ? 'Alamat berhasil diperbarui.' : 'Alamat berhasil disimpan.', showConfirmButton: false, timer: 1500});
                const modalEl = document.getElementById('alamatModal');
                if(modalEl) {
                    const inst = bootstrap.Modal.getInstance(modalEl);
                    if(inst) inst.hide();
                }
                setTimeout(() => fetchAlamat(), 300);
            } else {
                Swal.fire({icon: 'error', title: 'Gagal Menyimpan', text: data.message || 'Terjadi kesalahan pada server.', confirmButtonColor: '#B76E79'});
            }
        })
        .catch(err => {
            console.error('Error submit alamat:', err);
            Swal.fire({icon: 'error', title: 'Oops...', text: 'Terjadi kesalahan koneksi. Pastikan server berjalan.', confirmButtonColor: '#B76E79'});
        });
    }

    // Step indicator logic
    function updateStepIndicator() {
        const nama = document.getElementById('nama_penerima')?.value.trim();
        const telp = document.getElementById('no_telp')?.value.trim();
        const alamat = document.getElementById('alamat_lengkap')?.value.trim();
        const s1 = document.getElementById('step-ind-1');
        const s2 = document.getElementById('step-ind-2');
        const s3 = document.getElementById('step-ind-3');
        if (!s1 || !s2 || !s3) return;
        // Step 1: Kontak filled
        if (nama && telp) {
            s1.className = 'step-item done';
            s2.className = 'step-item active';
            if (alamat) {
                s2.className = 'step-item done';
                s3.className = 'step-item active';
            } else {
                s3.className = 'step-item';
            }
        } else {
            s1.className = 'step-item active';
            s2.className = 'step-item';
            s3.className = 'step-item';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Attach step indicator updates to form fields
        ['nama_penerima','no_telp','alamat_lengkap','provinsi','kota_kabupaten','kecamatan','kelurahan','kode_pos'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', updateStepIndicator);
        });

        const alamatModalEl = document.getElementById('alamatModal');
        if (alamatModalEl) {
            alamatModalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const form = document.getElementById('formAlamat');
                if (form) form.reset();
                // Reset label radio to Rumah
                const lblRumah = document.getElementById('lbl_rumah');
                if (lblRumah) lblRumah.checked = true;
                
                if (button && button.hasAttribute('data-alamat')) {
                    try {
                        const a = JSON.parse(button.getAttribute('data-alamat'));
                        document.getElementById('id_alamat').value = a.id_alamat || '';
                        document.getElementById('nama_penerima').value = a.nama_penerima || '';
                        document.getElementById('no_telp').value = a.no_telp || '';
                        document.getElementById('provinsi').value = a.provinsi || 'Banten';
                        document.getElementById('kota_kabupaten').value = a.kota_kabupaten || 'Kabupaten Tangerang';
                        document.getElementById('kecamatan').value = a.kecamatan || 'Cikupa';
                        document.getElementById('kelurahan').value = a.kelurahan || '';
                        document.getElementById('kode_pos').value = a.kode_pos || '';
                        document.getElementById('alamat_lengkap').value = a.alamat_lengkap || '';
                        document.getElementById('catatan_kurir').value = a.catatan_kurir || '';
                        document.getElementById('latitude').value = a.latitude || '';
                        document.getElementById('longitude').value = a.longitude || '';
                        document.getElementById('is_utama').checked = (a.is_utama == 1);
                        // Select the right label radio
                        const labelVal = a.label_alamat || 'Rumah';
                        const labelMap = {'Rumah':'lbl_rumah','Kantor':'lbl_kantor','Kos':'lbl_kos','Lainnya':'lbl_lainnya'};
                        const radioId = labelMap[labelVal] || 'lbl_rumah';
                        const radioEl = document.getElementById(radioId);
                        if (radioEl) radioEl.checked = true;
                        
                        document.getElementById('alamatModalTitle').textContent = 'Edit Alamat';
                        const sub = document.getElementById('alamatModalSubtitle');
                        if (sub) sub.textContent = 'Perbarui informasi alamat ' + labelVal;
                    } catch(e) {
                        console.error('Parse data-alamat error:', e);
                    }
                } else {
                    document.getElementById('id_alamat').value = '';
                    document.getElementById('nama_penerima').value = '<?= isset($customer->nama) ? htmlspecialchars($customer->nama, ENT_QUOTES, 'UTF-8') : ''; ?>';
                    document.getElementById('no_telp').value = '<?= isset($customer->no_telp) ? htmlspecialchars($customer->no_telp, ENT_QUOTES, 'UTF-8') : ''; ?>';
                    document.getElementById('provinsi').value = 'Banten';
                    document.getElementById('kota_kabupaten').value = 'Kabupaten Tangerang';
                    document.getElementById('kecamatan').value = 'Cikupa';
                    document.getElementById('alamatModalTitle').textContent = 'Tambah Alamat Baru';
                    const sub = document.getElementById('alamatModalSubtitle');
                    if (sub) sub.textContent = 'Lengkapi informasi pengiriman Anda';
                }
                setTimeout(updateStepIndicator, 100);
            });
        }
    });

    function hapusAlamat(id) {
        Swal.fire({
            title: 'Hapus Alamat?',
            text: 'Alamat ini akan dihapus permanen dan tidak bisa dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#B76E79',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({title: 'Menghapus...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
                let fd = new FormData();
                fd.append('id_alamat', id);
                fetch(BASE_URL + 'profile/hapus_alamat_ajax', {
                    method: 'POST',
                    headers: {'X-Requested-With': 'XMLHttpRequest'},
                    body: fd
                })
                .then(res => res.json())
                .then(data => {
                    if(data.status === 'success') {
                        Swal.fire({icon: 'success', title: 'Dihapus!', text: 'Alamat berhasil dihapus.', showConfirmButton: false, timer: 1200});
                        setTimeout(() => fetchAlamat(), 400);
                    } else {
                        Swal.fire({icon: 'error', title: 'Gagal', text: data.message || 'Gagal menghapus alamat.', confirmButtonColor: '#B76E79'});
                    }
                })
                .catch(() => Swal.fire({icon: 'error', title: 'Error', text: 'Koneksi bermasalah.', confirmButtonColor: '#B76E79'}));
            }
        });
    }

    function setAlamatUtama(id) {
        Swal.fire({title: 'Memperbarui...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
        let fd = new FormData();
        fd.append('id_alamat', id);
        fetch(BASE_URL + 'profile/set_utama_alamat_ajax', {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            body: fd
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                Swal.fire({icon: 'success', title: 'Berhasil!', text: 'Alamat utama berhasil diperbarui.', showConfirmButton: false, timer: 1000});
                setTimeout(() => fetchAlamat(), 300);
            } else {
                Swal.fire({icon: 'error', title: 'Gagal', text: data.message || 'Gagal mengubah alamat utama.', confirmButtonColor: '#B76E79'});
            }
        })
        .catch(() => Swal.fire({icon: 'error', title: 'Error', text: 'Koneksi bermasalah.', confirmButtonColor: '#B76E79'}));
    }

    function toggleMetodeInput() {
        const isMap = document.getElementById('metode_map').checked;
        if (isMap) {
            document.getElementById('section_map').style.display = 'block';
            if (mapAlamat) {
                setTimeout(() => mapAlamat.invalidateSize(), 300);
            }
        } else {
            document.getElementById('section_map').style.display = 'none';
        }
    }

    let mapAlamat, markerAlamat;
    const defaultLat = <?= RESTO_LATITUDE ?>;
    const defaultLng = <?= RESTO_LONGITUDE ?>;
    const ORS_API_KEY = '<?= ORS_API_KEY ?>';

    document.addEventListener('DOMContentLoaded', function() {
        const alamatModalEl = document.getElementById('alamatModal');
        if (alamatModalEl) {
            alamatModalEl.addEventListener('shown.bs.modal', function () {
                if(!mapAlamat) {
                    mapAlamat = L.map('mapAlamat').setView([defaultLat, defaultLng], 13);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap'
                    }).addTo(mapAlamat);
                    
                    markerAlamat = L.marker([defaultLat, defaultLng], {draggable: true}).addTo(mapAlamat);
                    
                    markerAlamat.on('dragend', function(e) {
                        const pos = e.target.getLatLng();
                        updateLocationInputs(pos.lat, pos.lng);
                        reverseGeocode(pos.lat, pos.lng);
                    });

                    mapAlamat.on('click', function(e) {
                        markerAlamat.setLatLng(e.latlng);
                        updateLocationInputs(e.latlng.lat, e.latlng.lng);
                        reverseGeocode(e.latlng.lat, e.latlng.lng);
                    });
                }
                setTimeout(() => {
                    mapAlamat.invalidateSize();
                    const latInput = document.getElementById('latitude').value;
                    const lngInput = document.getElementById('longitude').value;
                    if(latInput && lngInput) {
                        const pos = [parseFloat(latInput), parseFloat(lngInput)];
                        mapAlamat.setView(pos, 15);
                        markerAlamat.setLatLng(pos);
                    } else {
                        mapAlamat.setView([defaultLat, defaultLng], 13);
                        markerAlamat.setLatLng([defaultLat, defaultLng]);
                    }
                }, 100);
            });
        }
    });

    function updateLocationInputs(lat, lng) {
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    }

    function getLocation() {
        if (navigator.geolocation) {
            Swal.fire({title: 'Mencari lokasi...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                updateLocationInputs(lat, lng);
                if(mapAlamat && markerAlamat) {
                    mapAlamat.setView([lat, lng], 15);
                    markerAlamat.setLatLng([lat, lng]);
                    reverseGeocode(lat, lng);
                }
                Swal.close();
            }, function(error) {
                Swal.fire({icon: 'error', title: 'Gagal', text: 'Izinkan akses lokasi pada browser Anda.'});
            });
        } else {
            Swal.fire({icon: 'error', title: 'Oops', text: 'Geolocation tidak didukung.'});
        }
    }

    function cariLokasi() {
        const query = document.getElementById('cari_alamat').value.trim();
        if (!query) { Swal.fire({icon: 'warning', title: 'Kosong', text: 'Masukkan nama jalan atau lokasi terlebih dahulu.', confirmButtonColor: '#B76E79'}); return; }
        
        Swal.fire({title: 'Mencari alamat...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
        
        // Use ORS Geocode Search API
        fetch(`https://api.openrouteservice.org/geocode/search?api_key=${ORS_API_KEY}&text=${encodeURIComponent(query)}&boundary.country=ID&size=1`)
            .then(response => response.json())
            .then(data => {
                if(data && data.features && data.features.length > 0) {
                    const feature = data.features[0];
                    const coords = feature.geometry.coordinates; // [lng, lat]
                    const props = feature.properties || {};
                    const lat = coords[1];
                    const lng = coords[0];

                    updateLocationInputs(lat, lng);
                    if(mapAlamat && markerAlamat) {
                        mapAlamat.setView([lat, lng], 16);
                        markerAlamat.setLatLng([lat, lng]);
                    }

                    document.getElementById('alamat_lengkap').value = props.label || props.name || '';
                    document.getElementById('kelurahan').value = props.neighbourhood || props.locality || props.borough || '';
                    document.getElementById('kecamatan').value = props.county || props.localadmin || '';
                    document.getElementById('kota_kabupaten').value = props.region || props.macrocounty || '';
                    document.getElementById('provinsi').value = props.macroregion || props.country_a || '';
                    document.getElementById('kode_pos').value = props.postalcode || '';

                    Swal.close();
                } else {
                    // Fallback to Nominatim if ORS returns nothing
                    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=id&addressdetails=1`)
                        .then(r => r.json())
                        .then(d => {
                            if(d && d.length > 0) {
                                const lat = d[0].lat, lng = d[0].lon, p = d[0].address || {};
                                updateLocationInputs(lat, lng);
                                if(mapAlamat && markerAlamat) { mapAlamat.setView([lat, lng], 15); markerAlamat.setLatLng([lat, lng]); }
                                document.getElementById('alamat_lengkap').value = d[0].display_name || '';
                                document.getElementById('kelurahan').value = p.village || p.suburb || p.neighbourhood || '';
                                document.getElementById('kecamatan').value = p.county || p.city_district || '';
                                document.getElementById('kota_kabupaten').value = p.city || p.town || p.county || '';
                                document.getElementById('provinsi').value = p.state || '';
                                document.getElementById('kode_pos').value = p.postcode || '';
                                Swal.close();
                            } else {
                                Swal.fire({icon: 'error', title: 'Tidak Ditemukan', text: 'Alamat tidak ditemukan. Coba kata kunci lain.', confirmButtonColor: '#B76E79'});
                            }
                        });
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire({icon: 'error', title: 'Error', text: 'Gagal mencari alamat. Periksa koneksi internet Anda.', confirmButtonColor: '#B76E79'});
            });
    }

    function reverseGeocode(lat, lng) {
        document.getElementById('alamat_lengkap').value = 'Mencari alamat...';
        // Use ORS Reverse Geocode API
        fetch(`https://api.openrouteservice.org/geocode/reverse?api_key=${ORS_API_KEY}&point.lon=${lng}&point.lat=${lat}&size=1`)
            .then(response => response.json())
            .then(data => {
                if(data && data.features && data.features.length > 0) {
                    const props = data.features[0].properties || {};
                    document.getElementById('alamat_lengkap').value = props.label || props.name || '';
                    document.getElementById('kelurahan').value = props.neighbourhood || props.locality || props.borough || '';
                    document.getElementById('kecamatan').value = props.county || props.localadmin || '';
                    document.getElementById('kota_kabupaten').value = props.region || props.macrocounty || '';
                    document.getElementById('provinsi').value = props.macroregion || '';
                    document.getElementById('kode_pos').value = props.postalcode || '';
                } else {
                    // Fallback to Nominatim
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`)
                        .then(r => r.json())
                        .then(d => {
                            if(d && d.display_name) {
                                const p = d.address || {};
                                document.getElementById('alamat_lengkap').value = d.display_name;
                                document.getElementById('kelurahan').value = p.village || p.suburb || p.neighbourhood || '';
                                document.getElementById('kecamatan').value = p.county || p.city_district || '';
                                document.getElementById('kota_kabupaten').value = p.city || p.town || p.county || '';
                                document.getElementById('provinsi').value = p.state || '';
                                document.getElementById('kode_pos').value = p.postcode || '';
                            } else {
                                document.getElementById('alamat_lengkap').value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                            }
                        });
                }
            })
            .catch(err => {
                console.error('reverseGeocode error:', err);
                document.getElementById('alamat_lengkap').value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            });
    }

    // --- PESANAN LOGIC ---
    let currentPesananStatus = '';
    let currentPesananOffset = 0;
    const PESANAN_LIMIT = 10;
    function fetchPesanan(status, linkEl) {
        if(linkEl) {
            document.querySelectorAll('#pesanan-filters .nav-link').forEach(l => l.classList.remove('active', 'bg-primary-custom', 'text-white'));
            linkEl.classList.add('active', 'bg-primary-custom', 'text-white');
        }
        
        if (status !== currentPesananStatus) {
            currentPesananOffset = 0;
            document.getElementById('container-pesanan-list').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary-custom"></div></div>';
        }
        currentPesananStatus = status;

        fetch(BASE_URL + `profile/pesanan_ajax?status=${encodeURIComponent(status)}&limit=${PESANAN_LIMIT}&offset=${currentPesananOffset}`)
            .then(res => res.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch(e) {
                    console.error("Server returned non-JSON response:", text);
                    throw new Error("Invalid JSON response from server");
                }
            }))
            .then(data => {
                let html = '';
                if(data.status === 'success' && data.data && data.data.length > 0) {
                    data.data.forEach(p => {
                        let btnHtml = '';
                        if(p.status_pesanan === 'Menunggu Pembayaran') {
                            btnHtml = `<a href="${BASE_URL}pembayaran/konfirmasi" class="btn btn-sm btn-primary-custom rounded-pill px-4 fw-medium shadow-sm">Bayar Sekarang</a>`;
                        } else if(p.status_pesanan === 'Diproses' || p.status_pesanan === 'Pesanan Diterima') {
                            btnHtml = `<button class="btn btn-sm btn-outline-primary-custom rounded-pill px-4 fw-medium" onclick="alert('Pesanan Anda sedang diproses oleh admin')">Pesanan Diproses</button>`;
                        } else if(p.status_pesanan === 'Diantar' || p.status_pesanan === 'Dikirim') {
                            btnHtml = `<button class="btn btn-sm btn-outline-primary-custom rounded-pill px-4 fw-medium" onclick="alert('Pesanan Anda sedang dalam perjalanan')">Lacak Kurir</button>`;
                        } else if(p.status_pesanan === 'Selesai' || p.status_pesanan === 'Pesanan Selesai') {
                            btnHtml = `<button class="btn btn-sm btn-primary-custom rounded-pill px-4 fw-medium shadow-sm" onclick="window.location.href='${BASE_URL}home#menu'">Beli Lagi</button>`;
                        } else if(p.status_pesanan === 'Dibatalkan') {
                            btnHtml = `<button class="btn btn-sm btn-outline-primary-custom rounded-pill px-4 fw-medium" onclick="window.location.href='${BASE_URL}home#menu'">Pesan Lagi</button>`;
                        }
                        
                        let detailHtml = '';
                        if(p.detail && Array.isArray(p.detail)) {
                            p.detail.forEach(d => {
                                let reviewBtn = '';
                                if(p.status_pesanan === 'Selesai' || p.status_pesanan === 'Pesanan Selesai') {
                                    if(d.is_reviewed) {
                                        reviewBtn = `<button class="btn btn-sm btn-light text-primary-custom mt-2 px-3 fw-medium" style="font-size:0.75rem" disabled>Sudah Dinilai</button>`;
                                    } else {
                                        let cleanName = (d.nama_produk || 'Produk').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
                                        reviewBtn = `<button class="btn btn-sm btn-outline-primary-custom mt-2 px-3 rounded-pill fw-medium" style="font-size:0.75rem" onclick='openAddReviewModal(${p.id_pesanan}, ${d.id_produk}, "${cleanName}")'>Beri Nilai</button>`;
                                    }
                                }

                                detailHtml += `
                                    <div class="d-flex align-items-start mb-3 bg-light p-3 rounded-4">
                                        <div class="bg-white rounded-3 d-flex justify-content-center align-items-center me-3 border shadow-sm" style="width: 50px; height: 50px; flex-shrink: 0;">
                                            <i class="bi bi-box-seam text-secondary fs-4"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.95rem;">${d.nama_produk || 'Produk'}</h6>
                                            <p class="small text-muted mb-0">${d.qty} barang x ${formatRupiah(d.harga_satuan)}</p>
                                        </div>
                                        <div class="text-end ms-3">
                                            <p class="mb-1 fw-bold text-dark">${formatRupiah(d.harga_satuan * d.qty)}</p>
                                            ${reviewBtn}
                                        </div>
                                    </div>
                                `;
                            });
                        }

                        let statusColor = 'bg-secondary';
                        let s = p.status_pesanan;
                        if(s === 'Selesai' || s === 'Pesanan Selesai') statusColor = 'bg-success text-white border-success';
                        else if(s === 'Dibatalkan') statusColor = 'bg-danger text-white border-danger';
                        else if(s === 'Menunggu Pembayaran' || s === 'Menunggu Konfirmasi') statusColor = 'bg-warning text-dark border-warning';
                        else statusColor = 'bg-primary-custom text-white border-0';

                        html += `
                        <div class="dashboard-card p-4 mb-4 border border-light shadow-sm" style="border-radius: 16px;">
                            <div class="d-flex justify-content-between align-items-center pb-3 border-bottom mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-shop text-primary-custom fs-4 me-2"></i>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark">Ayam Geprek Maseko</h6>
                                        <small class="text-muted"><i class="bi bi-clock me-1"></i>${p.tgl_pesan} <span class="mx-2">•</span> <span class="text-primary-custom fw-medium">${p.no_pesanan}</span></small>
                                    </div>
                                </div>
                                <span class="badge ${statusColor} px-3 py-2 rounded-pill shadow-sm border" style="font-weight: 600;">${p.status_pesanan}</span>
                            </div>
                            
                            <div class="pesanan-items mb-3">
                                ${detailHtml}
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                <div>
                                    <span class="text-muted small">Total Belanja</span>
                                    <h5 class="fw-bold text-primary-custom mb-0 mt-1">${formatRupiah(p.total_harga)}</h5>
                                </div>
                                <div class="d-flex gap-2">
                                    ${btnHtml}
                                </div>
                            </div>
                        </div>`;
                    });

                    if(currentPesananOffset === 0) {
                        document.getElementById('container-pesanan-list').innerHTML = html;
                    } else {
                        document.getElementById('container-pesanan-list').insertAdjacentHTML('beforeend', html);
                    }

                    if(data.total > currentPesananOffset + PESANAN_LIMIT) {
                        document.getElementById('btn-load-more-pesanan').style.display = 'inline-block';
                    } else {
                        document.getElementById('btn-load-more-pesanan').style.display = 'none';
                    }

                } else {
                    if(currentPesananOffset === 0) {
                        document.getElementById('container-pesanan-list').innerHTML = `
                            <div class="dashboard-card p-5 text-center border border-light bg-white shadow-sm" style="border-radius: 16px;">
                                <i class="bi bi-bag-x display-1 mb-3 mx-auto d-block" style="color: #FCE4EC;"></i>
                                <h5 class="fw-bold text-dark mb-2">Belum ada pesanan</h5>
                                <p class="text-muted small mb-4">Anda belum memiliki riwayat pesanan dengan status ini.</p>
                                <a href="${BASE_URL}home#menu" class="btn btn-primary-custom rounded-pill px-4 py-2 fw-bold shadow-sm">Mulai Belanja</a>
                            </div>`;
                        document.getElementById('btn-load-more-pesanan').style.display = 'none';
                    }
                }
            })
            .catch(error => {
                console.error("fetchPesanan Error:", error);
                document.getElementById('container-pesanan-list').innerHTML = `
                    <div class="dashboard-card p-5 text-center border border-danger bg-white shadow-sm" style="border-radius: 16px;">
                        <i class="bi bi-exclamation-triangle display-1 text-danger mb-3 mx-auto d-block"></i>
                        <h5 class="fw-bold text-dark mb-2">Terjadi Kesalahan</h5>
                        <p class="text-muted small mb-4">Gagal memuat daftar pesanan dari server. Pastikan Anda sudah login atau coba muat ulang halaman.</p>
                        <button onclick="fetchPesanan('${status}', null)" class="btn btn-outline-danger rounded-pill px-4 py-2 fw-bold shadow-sm"><i class="bi bi-arrow-clockwise me-2"></i>Coba Lagi</button>
                    </div>`;
                document.getElementById('btn-load-more-pesanan').style.display = 'none';
            });
    }

    function loadMorePesanan() {
        currentPesananOffset += PESANAN_LIMIT;
        fetchPesanan(currentPesananStatus, null);
    }

    // --- REVIEW LOGIC ---
    function fetchReview() {
        document.getElementById('container-review-list').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary-custom"></div></div>';
        fetch(BASE_URL + 'profile/review_ajax')
            .then(res => res.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch(e) {
                    console.error("fetchReview JSON Parse Error:", text);
                    throw new Error("Invalid JSON response from server");
                }
            }))
            .then(data => {
                let html = '';
                if(data.status === 'success' && data.data && data.data.length > 0) {
                    data.data.forEach(r => {
                        let stars = '';
                        for(let i=1; i<=5; i++) {
                            stars += `<i class="bi bi-star${i <= r.rating ? '-fill text-warning' : ''}"></i> `;
                        }
                        html += `
                        <div class="dashboard-card p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex align-items-center">
                                    <img src="${BASE_URL}assets/images/${r.gambar_produk || 'default.jpg'}" alt="${r.nama_produk}" class="rounded-3 shadow-sm me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                    <div>
                                        <h6 class="fw-bold mb-1">${r.nama_produk}</h6>
                                        <div class="small mb-1">${stars}</div>
                                        <small class="text-muted">${r.created_at}</small>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-light" onclick='editReviewModalHandler(${JSON.stringify(r).replace(/'/g, "&apos;")})'><i class="bi bi-pencil"></i> Edit</button>
                            </div>
                            <div class="mt-3 bg-light p-3 rounded-3">
                                <p class="mb-0 text-dark small fst-italic">"${r.review}"</p>
                            </div>
                        </div>`;
                    });
                } else {
                    html = `
                    <div class="text-center py-5">
                        <i class="bi bi-star display-1 text-muted"></i>
                        <p class="mt-3 text-muted">Anda belum memberikan review.</p>
                        <button class="btn btn-primary-custom rounded-pill mt-2" onclick="switchTab('pesanan', document.querySelectorAll('.tab-link')[1])">Lihat Pesanan Selesai</button>
                    </div>`;
                }
                document.getElementById('container-review-list').innerHTML = html;
            })
            .catch(error => {
                console.error("fetchReview Error:", error);
                document.getElementById('container-review-list').innerHTML = `
                    <div class="dashboard-card p-5 text-center border border-danger bg-white shadow-sm" style="border-radius: 16px;">
                        <i class="bi bi-exclamation-triangle display-1 text-danger mb-3 mx-auto d-block"></i>
                        <h5 class="fw-bold text-dark mb-2">Terjadi Kesalahan</h5>
                        <p class="text-muted small mb-4">Gagal memuat daftar review dari server. Pastikan Anda sudah login atau coba muat ulang halaman.</p>
                        <button onclick="fetchReview()" class="btn btn-outline-danger rounded-pill px-4 py-2 fw-bold shadow-sm"><i class="bi bi-arrow-clockwise me-2"></i>Coba Lagi</button>
                    </div>`;
            });
    }

    function openAddReviewModal(id_pesanan, id_produk, nama_produk) {
        document.getElementById('addRevProductName').innerText = nama_produk;
        document.getElementById('add_rev_id_pesanan').value = id_pesanan;
        document.getElementById('add_rev_id_produk').value = id_produk;
        document.getElementById('add_rev_rating').value = 0;
        document.getElementById('add_rev_review').value = '';
        
        // Reset stars
        document.querySelectorAll('.add-star-icon').forEach(s => {
            s.classList.remove('bi-star-fill', 'text-warning');
            s.classList.add('bi-star');
        });
        
        new bootstrap.Modal(document.getElementById('addReviewModal')).show();
    }

    function editReviewModalHandler(r) {
        document.getElementById('editRevProductName').innerText = r.nama_produk;
        document.getElementById('edit_rev_id').value = r.id;
        document.getElementById('edit_rev_rating').value = r.rating;
        document.getElementById('edit_rev_review').value = r.review;
        
        currentEditRating = r.rating;
        const stars = document.querySelectorAll('.edit-star-icon');
        stars.forEach(s => {
            if(s.getAttribute('data-rating') <= currentEditRating) {
                s.classList.remove('bi-star');
                s.classList.add('bi-star-fill', 'text-warning');
            } else {
                s.classList.remove('bi-star-fill', 'text-warning');
                s.classList.add('bi-star');
            }
        });
        
        new bootstrap.Modal(document.getElementById('editReviewModal')).show();
    }


    // --- DASHBOARD LOGIC (RESTORED) ---
    function fetchStats() {
        fetch(BASE_URL + 'profile/stats_ajax')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const d = data.data;
                    document.getElementById('count-pesanan').innerText = d.total_pesanan;
                    document.getElementById('count-favorit').innerText = d.total_favorit;
                    document.getElementById('count-voucher').innerText = d.total_voucher;
                    if(document.getElementById('count-pengeluaran')) document.getElementById('count-pengeluaran').innerText = d.total_pengeluaran_formatted;

                    document.getElementById('sidebar-member-level').innerText = d.member.level;
                    document.getElementById('sidebar-poin').innerText = d.poin;

                    document.getElementById('stat-member-level').innerText = d.member.level;
                    document.getElementById('stat-member-completed').innerText = d.member.completed + ' Pesanan Selesai';
                    document.getElementById('stat-member-remaining').innerText = d.member.text;

                    document.getElementById('prog-member-level').innerText = '🥇 ' + d.member.level;
                    document.getElementById('prog-member-text').innerText = d.member.completed + ' / ' + d.member.target + ' Pesanan';
                    document.getElementById('prog-member-desc').innerText = d.member.text;

                    setTimeout(() => {
                        document.getElementById('prog-member-bar').style.width = d.member.progress_percent + '%';
                    }, 500);
                }
            })
            .finally(() => {
                checkAllLoaded();
            });
    }

    function formatDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        return d.toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' });
    }

    function getBadge(status) {
        if(status === 'Selesai' || status === 'Pesanan Selesai') return { badge: 'bg-success', text: 'Selesai' };
        if(status === 'Menunggu Pembayaran') return { badge: 'bg-warning text-dark', text: 'Menunggu' };
        if(status === 'Dibatalkan') return { badge: 'bg-danger', text: 'Batal' };
        return { badge: 'bg-info', text: 'Diproses' };
    }

    function fetchRiwayatSingkat() {
        fetch(BASE_URL + 'profile/riwayat_ajax')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const d = data.data;

                    if (d.pesanan_aktif) {
                        const pa = d.pesanan_aktif;
                        document.getElementById('container-pesanan-aktif').innerHTML = `
                        <div class="dashboard-card p-4 mb-4 border border-primary-custom" style="background-color: #fff9fa;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="fw-bold mb-0 text-primary-custom">🚚 Pesanan Sedang Berjalan</h6>
                                    <small class="text-muted">#ORD-${String(pa.id_pesanan).padStart(4, '0')}</small>
                                </div>
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">${pa.status_pesanan}</span>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar bg-primary-custom progress-bar-striped progress-bar-animated" role="progressbar" style="width: 50%"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted fw-bold">Estimasi: ${pa.estimasi_waktu || 30} Menit</small>
                                <a href="${BASE_URL}tracking" class="btn btn-sm btn-primary-custom rounded-pill px-4 shadow-sm">Lacak</a>
                            </div>
                        </div>`;
                    } else {
                        document.getElementById('container-pesanan-aktif').innerHTML = '';
                    }

                    // Riwayat Singkat
                    let rsHtml = '';
                    if (d.riwayat_pesanan && d.riwayat_pesanan.length > 0) {
                        d.riwayat_pesanan.forEach(rp => {
                            let rsInfo = getBadge(rp.status_pesanan);
                            rsHtml += `
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-0 text-dark" style="font-size:0.9rem;">#ORD-${String(rp.id_pesanan).padStart(4, '0')}</h6>
                                    <small class="text-muted" style="font-size:0.75rem;">${formatDate(rp.tgl_pesan)}</small>
                                </div>
                                <div class="text-center mx-2">
                                    <span class="badge ${rsInfo.badge} rounded-pill px-3" style="font-size:0.7rem;">${rsInfo.text}</span>
                                </div>
                                <div class="text-end">
                                    <h6 class="fw-bold mb-0 text-primary-custom" style="font-size:0.85rem;">${formatRupiah(rp.total_harga)}</h6>
                                </div>
                            </div>`;
                        });
                    } else {
                        rsHtml = `<p class="text-muted small text-center my-4">Belum ada riwayat pesanan.</p>`;
                    }
                    if(document.getElementById('container-riwayat-singkat')) document.getElementById('container-riwayat-singkat').innerHTML = rsHtml;

                    // Voucher
                    let vHtml = '';
                    if (d.vouchers && d.vouchers.length > 0) {
                        d.vouchers.slice(0,2).forEach(v => {
                            let badge = v.status === 'Aktif' ? '<span class="badge bg-success rounded-pill px-2">Aktif</span>' : `<span class="badge bg-secondary rounded-pill px-2">${v.status}</span>`;
                            let isUsed = v.status !== 'Aktif';
                            vHtml += `
                            <div class="d-flex align-items-center p-3 mb-2 rounded-3 border ${isUsed ? 'bg-light text-muted' : 'bg-white shadow-sm'}" style="${isUsed ? 'opacity:0.7;' : 'border-color:#FCE4EC!important;'}">
                                <div class="bg-primary-custom text-white rounded-3 p-2 me-3 d-flex justify-content-center align-items-center">
                                    <i class="bi bi-ticket-perforated fs-4"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-1 ${isUsed ? 'text-muted' : 'text-dark'}">${v.nama_voucher}</h6>
                                    <p class="mb-0 small ${isUsed ? 'text-muted' : 'text-primary-custom fw-bold'}">${v.nominal}</p>
                                </div>
                                <div class="text-end">
                                    ${badge}
                                </div>
                            </div>`;
                        });
                    } else {
                        vHtml = `
                        <div class="text-center py-4">
                            <i class="bi bi-ticket-perforated text-muted fs-1 mb-2 d-block"></i>
                            <p class="text-muted small">Belum ada voucher tersedia.</p>
                        </div>`;
                    }
                    if(document.getElementById('container-voucher')) document.getElementById('container-voucher').innerHTML = vHtml;
                }
            })
            .finally(() => {
                checkAllLoaded();
            });
    }

    function fetchUlasanFavorit() {
        fetch(BASE_URL + 'profile/ulasan_favorit_ajax')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const d = data.data;

                    // Favorit
                    let fHtml = '';
                    if (d.favorit_terbaru && d.favorit_terbaru.length > 0) {
                        d.favorit_terbaru.forEach(f => {
                            fHtml += `
                            <div class="col-6">
                                <div class="fav-menu-card dashboard-card bg-white position-relative h-100 border border-light">
                                    <div class="fav-img-wrapper" style="height: 90px;">
                                        <img src="${BASE_URL}assets/images/${f.gambar || 'default.jpg'}" loading="lazy" class="w-100 h-100" style="object-fit: cover;" alt="${f.nama_produk}">
                                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-25 d-flex justify-content-center align-items-center fav-detail-btn" style="border-radius: 20px 20px 0 0;">
                                            <a href="${BASE_URL}home#menu" class="btn btn-sm btn-light rounded-pill px-3 fw-bold">Detail</a>
                                        </div>
                                    </div>
                                    <div class="p-2 text-center border-top">
                                        <h6 class="mb-0 fw-bold small text-truncate text-dark">${f.nama_produk}</h6>
                                        <small class="text-primary-custom fw-bold" style="font-size:0.75rem;">${formatRupiah(f.harga)}</small>
                                    </div>
                                </div>
                            </div>`;
                        });
                    } else {
                        fHtml = `
                        <div class="col-12 text-center py-4">
                            <i class="bi bi-heart text-muted fs-1 mb-2 d-block"></i>
                            <p class="text-muted small">Anda belum memiliki menu favorit.</p>
                        </div>`;
                    }
                    if(document.getElementById('container-favorit')) document.getElementById('container-favorit').innerHTML = fHtml;
                }
            })
            .finally(() => {
                checkAllLoaded();
            });
    }

    let loadedCount = 0;
    function checkAllLoaded() {
        loadedCount++;
        if (loadedCount >= 3) {
            const skel = document.getElementById('dashboard-skeleton');
            if (skel) skel.style.display = 'none';

            const visibleTabs = Array.from(document.querySelectorAll('.profile-tab')).filter(t => t.style.display === 'block');
            if (visibleTabs.length === 0) {
                const tabProfil = document.getElementById('tab-profil');
                if (tabProfil) tabProfil.style.display = 'block';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        fetchStats();
        fetchRiwayatSingkat();
        fetchUlasanFavorit();

        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get('tab');
        if (tab && ['pesanan', 'alamat', 'review', 'profil'].includes(tab)) {
            switchTab(tab);
        }
    });
</script>
                </div>

                <!-- Review Saya -->
                <div class="dashboard-card p-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div id="container-review"></div>
                </div>

                            <!-- Settings -->
                <div class="profile-card p-4 mb-4">
                    <div class="section-title mb-3">Keamanan & Pengaturan</div>
                    <div class="settings-row">
                        <div class="setting-item" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <div class="setting-icon"><i class="bi bi-lock"></i></div>
                            <span class="small fw-medium text-muted">Ubah Password</span>
                        </div>
                        <div class="setting-item">
                            <div class="setting-icon"><i class="bi bi-bell"></i></div>
                            <span class="small fw-medium text-muted">Notifikasi</span>
                        </div>
                        <div class="setting-item">
                            <div class="setting-icon"><i class="bi bi-credit-card"></i></div>
                            <span class="small fw-medium text-muted">Metode Bayar</span>
                        </div>
                    </div>
                </div>

            </div> <!-- End Dashboard Content -->

            <div id="tab-pesanan" class="profile-tab" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color:#4E342E;">📦 Pesanan Saya</h4>
                        <p class="text-muted small mb-0">Riwayat dan status seluruh pesanan Ayam Geprek Maseko Anda.</p>
                    </div>
                </div>
                
                <ul class="nav nav-pills mb-4 gap-2" id="pesanan-filters">
                    <li class="nav-item"><a class="nav-link rounded-pill px-3 active" href="#" onclick="fetchPesanan('Semua', this); return false;">Semua</a></li>
                    <li class="nav-item"><a class="nav-link rounded-pill px-3" href="#" onclick="fetchPesanan('Menunggu Pembayaran', this); return false;">Menunggu Bayar</a></li>
                    <li class="nav-item"><a class="nav-link rounded-pill px-3" href="#" onclick="fetchPesanan('Diproses', this); return false;">Diproses</a></li>
                    <li class="nav-item"><a class="nav-link rounded-pill px-3" href="#" onclick="fetchPesanan('Dikirim', this); return false;">Dikirim</a></li>
                    <li class="nav-item"><a class="nav-link rounded-pill px-3" href="#" onclick="fetchPesanan('Selesai', this); return false;">Selesai</a></li>
                    <li class="nav-item"><a class="nav-link rounded-pill px-3" href="#" onclick="fetchPesanan('Dibatalkan', this); return false;">Dibatalkan</a></li>
                </ul>
                <div id="container-pesanan-list"></div>
                <div class="text-center mt-3">
                    <button class="btn btn-outline-primary-custom rounded-pill px-4" id="btn-load-more-pesanan" style="display:none;" onclick="loadMorePesanan()">Muat Lebih Banyak</button>
                </div>
            </div>

            <!-- TAB ALAMAT -->
            <div id="tab-alamat" class="profile-tab" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color:#4E342E;">📍 Alamat Tersimpan</h4>
                        <p class="text-muted small mb-0">Kelola alamat pengiriman Anda untuk mempermudah proses pesanan.</p>
                    </div>
                    <button class="btn btn-primary-custom rounded-pill px-4 shadow-sm fw-medium" data-bs-toggle="modal" data-bs-target="#alamatModal">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Alamat Baru
                    </button>
                </div>
                <div id="container-alamat-list"></div>
            </div>

            <!-- TAB REVIEW -->
            <div id="tab-review" class="profile-tab" style="display: none;">
                <div class="mb-4">
                    <h4 class="fw-bold mb-1" style="color:#4E342E;">⭐ Review Saya</h4>
                    <p class="text-muted small mb-0">Daftar ulasan dan penilaian produk yang pernah Anda berikan.</p>
                </div>
                <div id="container-review-list"></div>
            </div>
            
        </div>
    </div>
</div>

<!-- Modal Alamat Tersimpan - Modern Redesign -->
<style>
/* === MODAL ALAMAT MODERN === */
#alamatModal .modal-content { border-radius: 24px !important; overflow: hidden; }
#alamatModal .modal-header { background: linear-gradient(135deg, #B76E79 0%, #D48C9A 100%); border: none; padding: 18px 24px; }
#alamatModal .modal-header .btn-close { filter: brightness(0) invert(1); opacity: 0.8; }
#alamatModal .modal-body { background: #F8F5F5; padding: 0; overflow-y: auto; max-height: 65vh; }
#alamatModal .modal-footer { background: #fff; border-top: 1px solid #F0E6E6; padding: 16px 24px; }

.alamat-step-bar { display: flex; align-items: center; justify-content: center; padding: 14px 24px 0; background: #fff; }
.step-item { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
.step-item:not(:last-child)::after { content: ''; position: absolute; top: 14px; left: 60%; width: 80%; height: 2px; background: #E8D5D7; z-index: 0; transition: background 0.4s; }
.step-item.active:not(:last-child)::after, .step-item.done:not(:last-child)::after { background: #B76E79; }
.step-circle { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.78rem; font-weight: 700; background: #E8D5D7; color: #B76E79; z-index: 1; position: relative; transition: all 0.3s; }
.step-item.active .step-circle { background: #B76E79; color: white; box-shadow: 0 0 0 4px rgba(183,110,121,0.2); }
.step-item.done .step-circle { background: #4CAF50; color: white; }
.step-label { font-size: 0.7rem; color: #999; margin-top: 4px; font-weight: 500; }
.step-item.active .step-label { color: #B76E79; font-weight: 700; }

.form-section-alamat { background: #fff; border-radius: 16px; padding: 20px; margin: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); border: 1px solid #F5E6E8; }
.form-section-alamat-title { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid #FCE4EC; }
.form-section-alamat-icon { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #FCE4EC, #F8BBD9); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.form-section-alamat-icon i { color: #B76E79; font-size: 1rem; }
.form-section-alamat-title h6 { margin: 0; font-weight: 700; color: #4E342E; font-size: 0.92rem; }
.form-section-alamat-title p { margin: 0; font-size: 0.75rem; color: #999; }

.label-selector-alamat { display: flex; gap: 8px; flex-wrap: wrap; }
.label-selector-alamat input[type="radio"] { display: none; }
.label-pill-alamat { display: flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 50px; border: 1.5px solid #E8D5D7; cursor: pointer; font-size: 0.82rem; font-weight: 600; color: #8D6E63; transition: all 0.2s ease; user-select: none; background: #fff; }
.label-pill-alamat:hover { border-color: #B76E79; color: #B76E79; background: #FFF5F6; }
input[type="radio"]:checked + .label-pill-alamat { background: linear-gradient(135deg, #B76E79, #D48C9A); color: white; border-color: #B76E79; box-shadow: 0 4px 12px rgba(183,110,121,0.35); }

.form-field-alamat { margin-bottom: 0; }
.form-field-alamat label { font-size: 0.77rem; font-weight: 600; color: #B76E79; margin-bottom: 5px; display: flex; align-items: center; gap: 5px; }
.form-field-alamat label .req { color: #ef5350; font-weight: 700; }
.form-field-alamat input, .form-field-alamat textarea { border: 1.5px solid #E8D5D7; border-radius: 10px; padding: 9px 13px; font-size: 0.87rem; color: #4E342E; background: #FAFAFA; width: 100%; transition: border 0.2s, box-shadow 0.2s; outline: none; }
.form-field-alamat input:focus, .form-field-alamat textarea:focus { border-color: #B76E79; box-shadow: 0 0 0 3px rgba(183,110,121,0.12); background: #fff; }
.form-field-alamat textarea { resize: none; }

.map-search-bar-alamat { display: flex; gap: 8px; margin-bottom: 10px; }
.map-search-bar-alamat input { flex: 1; border: 1.5px solid #E8D5D7; border-radius: 10px; padding: 9px 13px; font-size: 0.87rem; outline: none; background:#FAFAFA; transition: border 0.2s; color:#4E342E; }
.map-search-bar-alamat input:focus { border-color: #B76E79; box-shadow: 0 0 0 3px rgba(183,110,121,0.12); background:#fff; }
.map-search-bar-alamat button { background: linear-gradient(135deg, #B76E79, #D48C9A); border: none; color: white; border-radius: 10px; padding: 9px 16px; font-size: 0.83rem; font-weight: 600; cursor: pointer; white-space: nowrap; }
.map-search-bar-alamat button:hover { opacity: 0.88; }
#mapAlamat { height: 230px; border-radius: 12px; z-index: 1; border: 2px solid #F5E6E8; }
.map-tips-alamat { display: flex; align-items: flex-start; gap: 6px; margin-top: 8px; padding: 8px 10px; background: #FFF8E1; border-radius: 10px; }
.map-tips-alamat i { color: #F57F17; font-size: 0.78rem; flex-shrink: 0; margin-top: 2px; }
.map-tips-alamat span { font-size: 0.76rem; color: #795548; line-height: 1.5; }

.btn-my-location-alamat { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 10px; border: 1.5px solid #B76E79; color: #B76E79; background: white; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
.btn-my-location-alamat:hover { background: #B76E79; color: white; }

.method-toggle-alamat { display: flex; background: #F5E6E8; border-radius: 12px; padding: 4px; gap: 4px; margin-bottom: 14px; }
.method-toggle-alamat input { display: none; }
.method-toggle-alamat label { flex: 1; text-align: center; padding: 7px; border-radius: 9px; font-size: 0.82rem; font-weight: 600; color: #8D6E63; cursor: pointer; transition: all 0.25s; }
.method-toggle-alamat input:checked + label { background: white; color: #B76E79; box-shadow: 0 2px 8px rgba(183,110,121,0.15); }

.utama-toggle-alamat { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: linear-gradient(135deg, #FFF5F6 0%, #fff 100%); border-radius: 14px; border: 1.5px solid #F5E6E8; cursor: pointer; }
.utama-toggle-alamat .icon-wrap { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #FCE4EC, #F8BBD9); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.utama-toggle-alamat .icon-wrap i { color: #B76E79; }
.utama-toggle-alamat strong { font-size: 0.87rem; color: #4E342E; display: block; }
.utama-toggle-alamat small { font-size: 0.75rem; color: #999; }
.utama-switch { width: 2.8em !important; height: 1.4em !important; cursor: pointer; }
.utama-switch:checked { background-color: #B76E79 !important; border-color: #B76E79 !important; }
.utama-switch:focus { box-shadow: 0 0 0 3px rgba(183,110,121,0.2) !important; }

.btn-batal-alamat { background: #F5E6E8; color: #8D6E63; border: none; border-radius: 12px; padding: 10px 22px; font-weight: 600; font-size: 0.87rem; transition: all 0.2s; cursor: pointer; }
.btn-batal-alamat:hover { background: #F0D5D8; }
.btn-simpan-alamat { background: linear-gradient(135deg, #B76E79, #D48C9A); color: white; border: none; border-radius: 12px; padding: 10px 28px; font-weight: 700; font-size: 0.87rem; box-shadow: 0 4px 16px rgba(183,110,121,0.35); transition: all 0.2s; cursor: pointer; }
.btn-simpan-alamat:hover { opacity: 0.92; transform: translateY(-1px); }
</style>

<div class="modal fade" id="alamatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width:640px;">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header Gradient -->
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;background:rgba(255,255,255,0.2);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-geo-alt-fill text-white fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="alamatModalTitle">Tambah Alamat Baru</h5>
                        <small class="text-white opacity-75" id="alamatModalSubtitle">Lengkapi informasi pengiriman Anda</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Step Indicator -->
            <div class="alamat-step-bar">
                <div class="step-item active" id="step-ind-1">
                    <div class="step-circle"><i class="bi bi-person"></i></div>
                    <span class="step-label">Kontak</span>
                </div>
                <div class="step-item" id="step-ind-2">
                    <div class="step-circle"><i class="bi bi-pin-map"></i></div>
                    <span class="step-label">Lokasi</span>
                </div>
                <div class="step-item" id="step-ind-3">
                    <div class="step-circle"><i class="bi bi-check-lg"></i></div>
                    <span class="step-label">Selesai</span>
                </div>
            </div>

            <form id="formAlamat" onsubmit="submitAlamat(event)">
                <div class="modal-body">
                    <input type="hidden" name="id_alamat" id="id_alamat">
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">

                    <!-- SECTION 1: Kontak & Label -->
                    <div class="form-section-alamat">
                        <div class="form-section-alamat-title">
                            <div class="form-section-alamat-icon"><i class="bi bi-person-fill"></i></div>
                            <div>
                                <h6>Informasi Kontak</h6>
                                <p>Siapa yang akan menerima pesanan ini?</p>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-person"></i> Nama Penerima <span class="req">*</span></label>
                                    <input type="text" name="nama_penerima" id="nama_penerima" placeholder="Contoh: Budi Santoso">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-phone"></i> Nomor HP / WhatsApp <span class="req">*</span></label>
                                    <input type="tel" name="no_telp" id="no_telp" placeholder="08xx-xxxx-xxxx">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-tag"></i> Label Alamat <span class="req">*</span></label>
                                    <div class="label-selector-alamat" id="labelSelectorGroup">
                                        <input type="radio" name="label_alamat" id="lbl_rumah" value="Rumah" checked>
                                        <label class="label-pill-alamat" for="lbl_rumah"><i class="bi bi-house-fill"></i> Rumah</label>

                                        <input type="radio" name="label_alamat" id="lbl_kantor" value="Kantor">
                                        <label class="label-pill-alamat" for="lbl_kantor"><i class="bi bi-briefcase-fill"></i> Kantor</label>

                                        <input type="radio" name="label_alamat" id="lbl_kos" value="Kos">
                                        <label class="label-pill-alamat" for="lbl_kos"><i class="bi bi-building"></i> Kos</label>

                                        <input type="radio" name="label_alamat" id="lbl_lainnya" value="Lainnya">
                                        <label class="label-pill-alamat" for="lbl_lainnya"><i class="bi bi-geo-alt"></i> Lainnya</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: Lokasi & Peta -->
                    <div class="form-section-alamat">
                        <div class="form-section-alamat-title">
                            <div class="form-section-alamat-icon"><i class="bi bi-pin-map-fill"></i></div>
                            <div>
                                <h6>Lokasi Pengiriman</h6>
                                <p>Tandai titik lokasi di peta atau isi detail manual</p>
                            </div>
                        </div>

                        <!-- Method Toggle -->
                        <div class="method-toggle-alamat">
                            <input type="radio" name="metode_input" id="metode_map" value="map" autocomplete="off" checked onchange="toggleMetodeInput()">
                            <label for="metode_map"><i class="bi bi-map me-1"></i> Via Peta Interaktif</label>
                            <input type="radio" name="metode_input" id="metode_manual" value="manual" autocomplete="off" onchange="toggleMetodeInput()">
                            <label for="metode_manual"><i class="bi bi-pencil-square me-1"></i> Isi Manual</label>
                        </div>

                        <!-- Map -->
                        <div id="section_map">
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                <span class="small fw-semibold" style="color:#4E342E;"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Geser marker atau klik peta untuk menandai lokasi</span>
                                <button type="button" class="btn-my-location-alamat" onclick="getLocation()">
                                    <i class="bi bi-crosshair2"></i> Lokasi Saya
                                </button>
                            </div>
                            <div class="map-search-bar-alamat">
                                <input type="text" id="cari_alamat" placeholder="Ketik nama jalan, daerah, atau kota..." onkeydown="if(event.key==='Enter'){event.preventDefault();cariLokasi();}">
                                <button type="button" onclick="cariLokasi()"><i class="bi bi-search me-1"></i>Cari</button>
                            </div>
                            <div id="mapAlamat"></div>
                            <div class="map-tips-alamat">
                                <i class="bi bi-lightbulb-fill"></i>
                                <span>Ketik nama jalan atau area lalu klik <strong>Cari</strong>. Anda juga bisa menggeser marker merah atau klik langsung di peta untuk menentukan lokasi tepat pengiriman.</span>
                            </div>
                        </div>

                        <!-- Address Fields -->
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-map"></i> Provinsi <span class="req">*</span></label>
                                    <input type="text" name="provinsi" id="provinsi" placeholder="Contoh: Banten">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-buildings"></i> Kabupaten / Kota <span class="req">*</span></label>
                                    <input type="text" name="kota_kabupaten" id="kota_kabupaten" placeholder="Contoh: Kab. Tangerang">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-geo"></i> Kecamatan <span class="req">*</span></label>
                                    <input type="text" name="kecamatan" id="kecamatan" placeholder="Contoh: Cikupa">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-house"></i> Kelurahan <span class="req">*</span></label>
                                    <input type="text" name="kelurahan" id="kelurahan" placeholder="Contoh: Talaga">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-mailbox2"></i> Kode Pos <span class="req">*</span></label>
                                    <input type="text" name="kode_pos" id="kode_pos" placeholder="12345" maxlength="5">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-signpost-split"></i> Alamat Lengkap <span class="req">*</span></label>
                                    <textarea name="alamat_lengkap" id="alamat_lengkap" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, patokan mudah ditemukan..."></textarea>
                                    <small class="text-muted" style="font-size:0.74rem;margin-top:4px;display:block;"><i class="bi bi-stars me-1 text-warning"></i>Terisi otomatis dari peta. Anda dapat mengedit detailnya jika diperlukan.</small>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-field-alamat">
                                    <label><i class="bi bi-chat-right-text"></i> Catatan untuk Kurir <span class="text-muted fw-normal" style="font-size:0.72rem;">(Opsional)</span></label>
                                    <input type="text" name="catatan_kurir" id="catatan_kurir" placeholder="Contoh: Blok A No. 12, pagar besi hitam">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: Jadikan Utama -->
                    <div style="margin: 0 14px 14px;">
                        <label class="utama-toggle-alamat d-flex gap-3" for="is_utama">
                            <div class="icon-wrap"><i class="bi bi-star-fill"></i></div>
                            <div class="flex-grow-1">
                                <strong>Jadikan Alamat Utama</strong>
                                <small>Alamat ini otomatis dipilih saat checkout</small>
                            </div>
                            <input class="form-check-input utama-switch flex-shrink-0" type="checkbox" id="is_utama" name="is_utama" value="1">
                        </label>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success" style="font-size:0.88rem;"></i>
                        <small class="text-muted" style="font-size:0.76rem;">Data Anda aman & terlindungi</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn-batal-alamat" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-simpan-alamat" id="btnSimpanAlamat">
                            <i class="bi bi-check-circle me-1"></i>Simpan Alamat
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Insert Review -->
<div class="modal fade" id="addReviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-pastel-pink border-0">
                <h5 class="modal-title fw-bold text-dark">Beri Rating & Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <h6 class="fw-bold mb-3" id="addRevProductName">Nama Produk</h6>
                
                <div class="rating-stars mb-4 fs-1 text-muted" style="cursor: pointer;">
                    <i class="bi bi-star add-star-icon" data-rating="1"></i>
                    <i class="bi bi-star add-star-icon" data-rating="2"></i>
                    <i class="bi bi-star add-star-icon" data-rating="3"></i>
                    <i class="bi bi-star add-star-icon" data-rating="4"></i>
                    <i class="bi bi-star add-star-icon" data-rating="5"></i>
                </div>
                
                <form id="formAddReview">
                    <input type="hidden" id="add_rev_id_pesanan" name="id_pesanan">
                    <input type="hidden" id="add_rev_id_produk" name="id_produk">
                    <input type="hidden" id="add_rev_rating" name="rating" value="0">
                    
                    <div class="form-group text-start">
                        <textarea class="form-control rounded-3 bg-light border-0 p-3" id="add_rev_review" name="review" rows="4" placeholder="Tuliskan pengalaman Anda..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4 d-flex justify-content-between">
                <button type="button" class="btn btn-light rounded-pill px-4 text-dark" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-custom rounded-pill px-4" id="btnSubmitAddReview">Kirim Review</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Review -->
<div class="modal fade" id="editReviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-pastel-pink border-0">
                <h5 class="modal-title fw-bold text-dark">Edit Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <h6 class="fw-bold mb-3" id="editRevProductName">Nama Produk</h6>
                
                <div class="rating-stars mb-4 fs-1 text-muted" style="cursor: pointer;">
                    <i class="bi bi-star edit-star-icon" data-rating="1"></i>
                    <i class="bi bi-star edit-star-icon" data-rating="2"></i>
                    <i class="bi bi-star edit-star-icon" data-rating="3"></i>
                    <i class="bi bi-star edit-star-icon" data-rating="4"></i>
                    <i class="bi bi-star edit-star-icon" data-rating="5"></i>
                </div>
                
                <form id="formEditReview">
                    <input type="hidden" id="edit_rev_id" name="id">
                    <input type="hidden" id="edit_rev_rating" name="rating">
                    
                    <div class="form-group text-start">
                        <textarea class="form-control rounded-3 bg-light border-0 p-3" id="edit_rev_review" name="review" rows="4" placeholder="Tuliskan pengalaman Anda..." maxlength="300"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4 d-flex justify-content-between">
                <button type="button" class="btn btn-light rounded-pill px-4 text-dark" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-custom rounded-pill px-4" id="btnUpdateReview">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Profile -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content profile-card border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color:#B76E79;">Edit Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('profile/update'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3 text-center">
                        <img id="previewImage" src="<?= base_url('assets/images/'.(isset($customer->foto) && $customer->foto ? $customer->foto : 'default_user.png')); ?>" class="rounded-circle img-thumbnail mb-3" width="120" height="120" style="object-fit: cover;" alt="Preview">
                        <input type="file" name="foto" id="fotoInput" class="form-control" accept="image/*" onchange="previewFile()">
                        <small class="text-muted d-block mt-1">Format: JPG, PNG (Maks 2MB)</small>
                    </div>
                    <div class="mb-3">
                        <label class="fw-medium small text-muted mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control rounded-3" value="<?= $customer->nama; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-medium small text-muted mb-1">Nomor Telepon</label>
                        <input type="text" name="no_telp" class="form-control rounded-3" value="<?= $customer->no_telp; ?>" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function previewFile() {
    const preview = document.getElementById('previewImage');
    const file = document.getElementById('fotoInput').files[0];
    const reader = new FileReader();

    reader.addEventListener("load", function () {
        preview.src = reader.result;
    }, false);

    if (file) {
        reader.readAsDataURL(file);
    }
}

let currentEditRating = 0;
const editStars = document.querySelectorAll('.edit-star-icon');

editStars.forEach(star => {
    star.addEventListener('click', function() {
        currentEditRating = this.getAttribute('data-rating');
        document.getElementById('edit_rev_rating').value = currentEditRating;
        updateEditStars(currentEditRating);
        
        this.style.transform = 'scale(1.3)';
        setTimeout(() => { this.style.transform = 'scale(1)'; }, 200);
    });
    star.addEventListener('mouseover', function() {
        updateEditStars(this.getAttribute('data-rating'));
    });
    star.addEventListener('mouseout', function() {
        updateEditStars(currentEditRating);
    });
});

function updateEditStars(rating) {
    editStars.forEach(s => {
        let val = s.getAttribute('data-rating');
        if(val <= rating) {
            s.classList.remove('bi-star');
            s.classList.add('bi-star-fill', 'text-warning');
        } else {
            s.classList.remove('bi-star-fill', 'text-warning');
            s.classList.add('bi-star');
        }
    });
}

function editReview(id, productId, productName, rating, reviewText) {
    document.getElementById('editRevProductName').innerText = productName;
    document.getElementById('edit_rev_id').value = id;
    document.getElementById('edit_rev_rating').value = rating;
    document.getElementById('edit_rev_review').value = reviewText;
    currentEditRating = rating;
    updateEditStars(rating);
    
    var myModal = new bootstrap.Modal(document.getElementById('editReviewModal'));
    myModal.show();
}

let currentAddRating = 0;
const addStars = document.querySelectorAll('.add-star-icon');
addStars.forEach(star => {
    star.addEventListener('click', function() {
        currentAddRating = this.getAttribute('data-rating');
        document.getElementById('add_rev_rating').value = currentAddRating;
        updateAddStars(currentAddRating);
        this.style.transform = 'scale(1.3)';
        setTimeout(() => { this.style.transform = 'scale(1)'; }, 200);
    });
    star.addEventListener('mouseover', function() { updateAddStars(this.getAttribute('data-rating')); });
    star.addEventListener('mouseout', function() { updateAddStars(currentAddRating); });
});
function updateAddStars(rating) {
    addStars.forEach(s => {
        if(s.getAttribute('data-rating') <= rating) {
            s.classList.remove('bi-star');
            s.classList.add('bi-star-fill', 'text-warning');
        } else {
            s.classList.remove('bi-star-fill', 'text-warning');
            s.classList.add('bi-star');
        }
    });
}

const btnSubmitAdd = document.getElementById('btnSubmitAddReview');
if(btnSubmitAdd) {
    btnSubmitAdd.addEventListener('click', function() {
        let rating = document.getElementById('add_rev_rating').value;
        if(rating == 0) {
            Swal.fire({ icon: 'warning', title: 'Oops...', text: 'Silakan pilih bintang terlebih dahulu.' });
            return;
        }
        
        let formData = new FormData(document.getElementById('formAddReview'));
        fetch('<?= base_url('profile/insert_review_ajax'); ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(async r => {
            const text = await r.text();
            try { return JSON.parse(text); } catch(e) { throw new Error(text); }
        })
        .then(data => {
            if(data.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, confirmButtonColor: '#F48FB1', timer: 700}).then(() => {
                    bootstrap.Modal.getInstance(document.getElementById('addReviewModal')).hide();
                    fetchReview();
                });
            } else {
                if(data.redirect) window.location.href = data.redirect;
                else Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
            }
        })
        .catch(e => Swal.fire({ icon: 'error', title: 'Error', html: `<b>Gagal memproses data.</b><br><small>${e.message.substring(0, 100)}</small>` }));
    });
}

document.getElementById('btnUpdateReview').addEventListener('click', function() {
    let rating = document.getElementById('edit_rev_rating').value;
    if(rating == 0) {
        Swal.fire({ icon: 'warning', title: 'Oops...', text: 'Silakan pilih bintang.' });
        return;
    }
    
    let formData = new FormData(document.getElementById('formEditReview'));
    fetch('<?= base_url('profile/update_review_ajax'); ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(async r => {
        const text = await r.text();
        try { return JSON.parse(text); } catch(e) { throw new Error(text); }
    })
    .then(data => {
        if(data.status === 'success') {
            Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, confirmButtonColor: '#F48FB1', timer: 700}).then(() => {
                bootstrap.Modal.getInstance(document.getElementById('editReviewModal')).hide();
                fetchReview();
            });
        } else {
            if(data.redirect) window.location.href = data.redirect;
            else Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
        }
    })
    .catch(e => Swal.fire({ icon: 'error', title: 'Error', html: `<b>Gagal memproses data.</b><br><small>${e.message.substring(0, 100)}</small>` }));
});

function deleteReview(id) {
    Swal.fire({
        title: 'Hapus Review?',
        text: "Anda tidak dapat mengembalikan review ini!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#F48FB1',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            let formData = new FormData();
            formData.append('id', id);
            
            fetch('<?= base_url('profile/hapus_review_ajax'); ?>', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(async r => {
                const text = await r.text();
                try { return JSON.parse(text); } catch(e) { throw new Error(text); }
            })
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Terhapus!', text: data.message, confirmButtonColor: '#F48FB1', timer: 700}).then(() => {
                        fetchReview();
                    });
                } else {
                    if(data.redirect) window.location.href = data.redirect;
                    else Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
                }
            })
            .catch(e => Swal.fire({ icon: 'error', title: 'Error', html: `<b>Gagal memproses data.</b><br><small>${e.message.substring(0, 100)}</small>` }));
        }
    });
}
</script>
