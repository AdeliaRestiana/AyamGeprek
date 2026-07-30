        <!-- Sidebar -->
        <div class="sidebar p-3" style="width: 250px;">
            <div class="text-center mb-4 mt-2">
                <h4 class="text-primary-custom fw-bold"><i class="bi bi-shop"></i> Admin Panel</h4>
                <?php 
                    $admin_foto = $this->session->userdata('foto');
                    $admin_nama = $this->session->userdata('nama_lengkap') ?: 'Admin Maseko';
                ?>
                <div class="mt-3">
                    <img src="<?= !empty($admin_foto) ? base_url('assets/img/profil/' . $admin_foto) : 'https://ui-avatars.com/api/?name=' . urlencode($admin_nama) . '&background=B76E79&color=fff'; ?>" 
                         class="rounded-circle shadow-sm border border-2 border-primary-custom mb-1" 
                         style="width: 55px; height: 55px; object-fit: cover;">
                    <div class="fw-semibold text-dark small text-truncate px-2"><?= htmlspecialchars($admin_nama); ?></div>
                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 small" style="font-size:0.65rem;">Administrator</span>
                </div>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == '') ? 'active' : ''; ?>" href="<?= base_url('admin'); ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'produk') ? 'active' : ''; ?>" href="<?= base_url('admin/produk'); ?>">
                        <i class="bi bi-box-seam"></i> Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'kategori') ? 'active' : ''; ?>" href="<?= base_url('admin/kategori'); ?>">
                        <i class="bi bi-tags"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'inventori') ? 'active' : ''; ?>" href="<?= base_url('admin/inventori'); ?>">
                        <i class="bi bi-boxes"></i> Inventori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(1) == 'promo' || $this->uri->segment(2) == 'promo') ? 'active' : ''; ?>" href="<?= base_url('admin/promo'); ?>">
                        <i class="bi bi-tags"></i> Promo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'pesanan') ? 'active' : ''; ?>" href="<?= base_url('admin/pesanan'); ?>">
                        <i class="bi bi-cart-check"></i> Pesanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'pesanan_terjadwal') ? 'active' : ''; ?>" href="<?= base_url('admin/pesanan_terjadwal'); ?>">
                        <i class="bi bi-clock-history text-info"></i> Pesanan Terjadwal
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'pembayaran') ? 'active' : ''; ?>" href="<?= base_url('admin/pembayaran'); ?>">
                        <i class="bi bi-credit-card"></i> Pembayaran
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'catering') ? 'active' : ''; ?>" href="<?= base_url('admin/catering'); ?>">
                        <i class="bi bi-calendar-event"></i> Catering
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'laporan') ? 'active' : ''; ?>" href="<?= base_url('admin/laporan'); ?>">
                        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'statistik_favorit') ? 'active' : ''; ?>" href="<?= base_url('admin/statistik_favorit'); ?>">
                        <i class="bi bi-heart-fill"></i> Statistik Favorit
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'review') ? 'active' : ''; ?>" href="<?= base_url('admin/review'); ?>">
                        <i class="bi bi-star-fill text-warning"></i> Review Customer
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'bantuan') ? 'active' : ''; ?>" href="<?= base_url('admin/bantuan'); ?>">
                        <i class="bi bi-headset text-primary-custom"></i> Customer Support
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'toko') ? 'active' : ''; ?>" href="<?= base_url('admin/toko'); ?>">
                        <i class="bi bi-geo-alt-fill text-danger"></i> Informasi Toko
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'hero_banner') ? 'active' : ''; ?>" href="<?= base_url('admin/hero_banner'); ?>">
                        <i class="bi bi-images text-danger"></i> Hero Banner Slider
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link <?= ($this->uri->segment(2) == 'profil') ? 'active' : ''; ?>" href="<?= base_url('admin/profil'); ?>">
                        <i class="bi bi-person-circle text-primary-custom"></i> Profil Admin
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModalAdmin">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
        <!-- Main Content Area -->
        <div class="flex-grow-1 p-4" style="height: 100vh; overflow-y: auto;">
