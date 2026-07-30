<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Ayam Geprek Maseko'; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand text-primary-custom fw-bold d-flex align-items-center gap-2" href="<?= base_url(); ?>">
                <i class="bi bi-shop fs-3"></i> 
                <span>Ayam Geprek Maseko</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-1 text-primary-custom"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= ($this->uri->segment(1) == '' || $this->uri->segment(1) == 'home') ? 'active' : ''; ?>" href="<?= base_url('home'); ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= ($this->uri->segment(1) == 'katalog') ? 'active' : ''; ?>" href="<?= base_url('katalog'); ?>">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= ($this->uri->segment(1) == 'catering') ? 'active' : ''; ?>" href="<?= base_url('catering'); ?>">Katering</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= ($this->uri->segment(1) == 'promo') ? 'active' : ''; ?>" href="<?= base_url('promo'); ?>">Promo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= ($this->uri->segment(1) == 'tentang') ? 'active' : ''; ?>" href="<?= base_url('tentang'); ?>">Tentang Kami</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    <!-- Search Icon -->
                    <a href="#" class="text-dark hover-primary fs-5" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="bi bi-search"></i>
                    </a>
                    
                    <?php if($this->session->userdata('id_customer')): ?>
                        <!-- Cart Icon -->
                        <a href="<?= base_url('keranjang'); ?>" class="text-dark hover-primary fs-5 position-relative">
                            <i class="bi bi-cart3"></i>
                        </a>
                        
                        <!-- Profile Dropdown -->
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php 
                                    $sess_foto = $this->session->userdata('foto');
                                    $header_foto = ($sess_foto && file_exists('./assets/images/'.$sess_foto)) 
                                        ? base_url('assets/images/'.$sess_foto) 
                                        : base_url('assets/images/default.jpg');
                                ?>
                                <img src="<?= $header_foto; ?>" alt="Profile" class="rounded-circle me-2 navbar-user-img" width="35" height="35" style="object-fit: cover;">
                                <span class="text-dark fw-medium d-none d-lg-inline navbar-user-name"><?= $this->session->userdata('nama'); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius: 15px;">
                                <li><a class="dropdown-item py-2" href="<?= base_url('profile'); ?>"><i class="bi bi-person me-2"></i> Profil</a></li>
                                <li><a class="dropdown-item py-2" href="<?= base_url('favorit'); ?>"><i class="bi bi-heart me-2"></i> Favorit Saya</a></li>
                                <li><a class="dropdown-item py-2" href="<?= base_url('tracking'); ?>"><i class="bi bi-bag-check me-2"></i> Pesanan Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModalCustomer"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-primary-custom px-4 rounded-pill" href="<?= base_url('login'); ?>">Masuk</a>
                            <a class="btn btn-primary-custom px-4 rounded-pill shadow-sm" href="<?= base_url('auth/register'); ?>">Daftar</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <div class="main-content min-vh-100">

    <!-- Search Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 20px;">
                <div class="modal-body p-4">
                    <form action="<?= base_url('katalog'); ?>" method="get">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 15px 0 0 15px;">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="q" class="form-control border-start-0 shadow-none py-3" placeholder="Cari nama produk, kategori..." style="border-radius: 0 15px 15px 0;">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Modal Customer -->
    <div class="modal fade" id="logoutModalCustomer" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; background: #fff;">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <span style="font-size: 3rem;">🚪</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Konfirmasi Logout</h5>
                    <p class="text-muted small mb-4">Apakah Anda yakin ingin keluar dari akun ini?</p>
                    
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light text-secondary px-3 py-2 rounded-pill fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary-custom px-4 py-2 rounded-pill shadow-sm fw-medium" id="btnConfirmLogoutCustomer">
                            <span id="txtLogoutCustomer">Ya, Logout</span>
                            <span id="loaderLogoutCustomer" class="d-none">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Sedang keluar...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnLogout = document.getElementById('btnConfirmLogoutCustomer');
            if(btnLogout) {
                btnLogout.addEventListener('click', function() {
                    document.getElementById('txtLogoutCustomer').classList.add('d-none');
                    document.getElementById('loaderLogoutCustomer').classList.remove('d-none');
                    this.disabled = true;
                    setTimeout(() => {
                        window.location.href = '<?= base_url('auth/logout') ?>';
                    }, 1000);
                });
            }
        });
    </script>
