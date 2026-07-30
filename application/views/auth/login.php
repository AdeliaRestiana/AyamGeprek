<style>
    /* Variables specific to login */
    :root {
        --login-primary: #F78FB3;
        --login-secondary: #FDCEDF;
        --login-bg: #FFF8FA;
        --login-card: #FFFFFF;
        --login-text: #4A4A4A;
        --login-btn-hover: #F36FA3;
    }

    body {
        background-color: var(--login-bg);
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(5deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }
    @keyframes floatReverse {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(15px) rotate(-5deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }
    @keyframes blobAnim {
        0% { transform: scale(1) translate(0, 0); }
        33% { transform: scale(1.1) translate(30px, -50px); }
        66% { transform: scale(0.9) translate(-20px, 20px); }
        100% { transform: scale(1) translate(0, 0); }
    }

    /* Layout */
    .login-wrapper {
        display: flex;
        min-height: calc(100vh - 80px); /* Adjusting for navbar if any */
        flex-wrap: wrap;
        margin: -24px; /* Counteract container padding from header if necessary, though login may not be in container */
    }

    /* Hero Section (Left) */
    .hero-section {
        flex: 1.2;
        min-width: 300px;
        background: linear-gradient(135deg, #FFF8FA 0%, #FDCEDF 50%, #F78FB3 100%);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 3rem;
        animation: fadeIn 1s ease-out;
        border-radius: 0 30px 30px 0;
        box-shadow: 5px 0 20px rgba(0,0,0,0.05);
    }

    /* Decor Elements */
    .blob {
        position: absolute;
        background: linear-gradient(180deg, rgba(255,255,255,0.4) 0%, rgba(253,206,223,0.4) 100%);
        filter: blur(40px);
        border-radius: 50%;
        animation: blobAnim 15s infinite alternate ease-in-out;
        z-index: 0;
    }
    .blob-1 { width: 400px; height: 400px; top: -100px; left: -100px; }
    .blob-2 { width: 300px; height: 300px; bottom: -50px; right: -50px; background: rgba(255,255,255,0.3); }

    .glass-circle {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        z-index: 1;
    }
    .circle-1 { width: 100px; height: 100px; top: 20%; left: 10%; animation: float 6s infinite ease-in-out; }
    .circle-2 { width: 150px; height: 150px; bottom: 15%; right: 10%; animation: floatReverse 8s infinite ease-in-out; }

    .floating-icon {
        position: absolute;
        font-size: 2.5rem;
        z-index: 2;
        opacity: 0.8;
    }
    .icon-1 { top: 15%; right: 20%; animation: float 5s infinite; }
    .icon-2 { bottom: 25%; left: 15%; animation: floatReverse 7s infinite; font-size: 3rem; }
    .icon-3 { top: 40%; left: 8%; animation: float 6s infinite; }
    .icon-4 { bottom: 10%; right: 25%; animation: floatReverse 5.5s infinite; }
    .icon-5 { top: 70%; right: 10%; animation: float 6.5s infinite; }

    /* Hero Content */
    .hero-content {
        z-index: 3;
        text-align: center;
        max-width: 500px;
    }
    .hero-logo {
        font-size: 4rem;
        color: #fff;
        text-shadow: 0 4px 15px rgba(247, 143, 179, 0.4);
        margin-bottom: 1rem;
    }
    .hero-title {
        color: #fff;
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 1rem;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        line-height: 1.2;
    }
    .hero-subtitle {
        color: rgba(255,255,255,0.95);
        font-size: 1.1rem;
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    /* Stats Cards */
    .stats-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-top: 2rem;
    }
    .stat-card-custom {
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-radius: 15px;
        padding: 1rem;
        display: flex;
        align-items: center;
        text-align: left;
        transition: transform 0.3s;
        box-shadow: 0 4px 10px rgba(0,0,0,0.02);
    }
    .stat-card-custom:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.85);
    }
    .stat-card-custom span.icon {
        font-size: 1.5rem;
        margin-right: 12px;
    }
    .stat-card-custom span.text {
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--login-text);
        line-height: 1.2;
    }

    /* Right Side (Form) */
    .form-section {
        flex: 1;
        min-width: 300px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 3rem;
        position: relative;
    }

    /* Login Card */
    .login-card-modern {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        border-radius: 25px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.06);
        padding: 3rem;
        width: 100%;
        max-width: 450px;
        animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        position: relative;
        z-index: 10;
    }

    .login-card-title {
        font-weight: 800;
        font-size: 2rem;
        color: var(--login-primary);
        margin-bottom: 0.5rem;
    }
    .login-card-subtitle {
        color: #888;
        margin-bottom: 2rem;
        font-size: 0.95rem;
    }

    /* Input Fields */
    .form-floating > .form-control {
        border-radius: 12px;
        border: 2px solid #eaeaea;
        background: #fbfbfb;
        color: var(--login-text);
        transition: all 0.3s ease;
    }
    .form-floating > .form-control:focus {
        border-color: var(--login-primary);
        box-shadow: 0 0 15px rgba(247, 143, 179, 0.2);
        background: #fff;
    }
    .form-floating > label {
        color: #aaa;
        font-weight: 500;
    }
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label {
        color: var(--login-primary);
        transform: scale(0.85) translateY(-0.75rem) translateX(0.15rem);
    }
    
    .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #aaa;
        z-index: 10;
        padding: 5px;
        transition: 0.2s;
    }
    .password-toggle:hover {
        color: var(--login-primary);
    }

    .forgot-link {
        color: var(--login-text);
        font-size: 0.85rem;
        text-decoration: none;
        transition: 0.3s;
        cursor: pointer;
        font-weight: 500;
    }
    .forgot-link:hover {
        color: var(--login-primary);
        text-decoration: underline;
    }

    /* Button */
    .btn-login-modern {
        background: linear-gradient(45deg, var(--login-primary), var(--login-btn-hover));
        border: none;
        border-radius: 15px;
        color: #fff;
        font-weight: 700;
        padding: 1rem;
        width: 100%;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 6px 15px rgba(247, 143, 179, 0.3);
        position: relative;
        overflow: hidden;
    }
    .btn-login-modern:hover {
        transform: scale(1.03);
        box-shadow: 0 10px 25px rgba(247, 143, 179, 0.5);
        background: linear-gradient(45deg, var(--login-btn-hover), #F78FB3);
        color: #fff;
    }
    .btn-login-modern:active {
        transform: scale(0.98);
    }

    /* Ripple Effect */
    .ripple {
        position: absolute;
        border-radius: 50%;
        transform: scale(0);
        animation: ripple-anim 0.6s linear;
        background-color: rgba(255, 255, 255, 0.5);
    }
    @keyframes ripple-anim {
        to { transform: scale(4); opacity: 0; }
    }

    .register-text {
        text-align: center;
        margin-top: 1.8rem;
        font-size: 0.95rem;
        color: #888;
    }
    .register-text a {
        color: var(--login-primary);
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
    }
    .register-text a:hover {
        color: var(--login-btn-hover);
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .hero-section {
            border-radius: 0 0 30px 30px;
            padding: 2rem;
            min-height: 400px;
        }
        .form-section {
            padding: 2rem;
        }
        .login-wrapper {
            flex-direction: column;
        }
        .hero-title { font-size: 2rem; }
    }
</style>

<div class="login-wrapper">
    <!-- Hero Section -->
    <div class="hero-section">
        <!-- Decor -->
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        
        <div class="glass-circle circle-1"></div>
        <div class="glass-circle circle-2"></div>
        
        <div class="floating-icon icon-1">🍗</div>
        <div class="floating-icon icon-2">🌶️</div>
        <div class="floating-icon icon-3">🍟</div>
        <div class="floating-icon icon-4">🥤</div>
        <div class="floating-icon icon-5">🥟</div>

        <!-- Content -->
        <div class="hero-content">
            <div class="hero-logo">
                <i class="bi bi-shop"></i>
            </div>
            <h1 class="hero-title">Selamat Datang di<br>Ayam Geprek Maseko</h1>
            <p class="hero-subtitle">Nikmati berbagai pilihan menu favorit dengan proses pemesanan yang lebih cepat, mudah, dan modern.</p>
            
            <div class="stats-container">
                <div class="stat-card-custom">
                    <span class="icon">⭐</span>
                    <span class="text">1000+ Pelanggan</span>
                </div>
                <div class="stat-card-custom">
                    <span class="icon">🍽️</span>
                    <span class="text">5000+ Pesanan Berhasil</span>
                </div>
                <div class="stat-card-custom">
                    <span class="icon">🚚</span>
                    <span class="text">Pengiriman Maks 7 KM</span>
                </div>
                <div class="stat-card-custom">
                    <span class="icon">⏰</span>
                    <span class="text">Buka Setiap Hari</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="form-section">
        <div class="login-card-modern">
            <h2 class="login-card-title">Masuk ke Akun</h2>
            <p class="login-card-subtitle">Masukkan email dan kata sandi untuk melanjutkan.</p>

            <?php
            // Notifikasi logout berhasil (via query string karena session sudah di-destroy)
            if ($this->input->get('logout') === 'success'): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 px-3 small"><i class="bi bi-check-circle me-2"></i>Anda telah berhasil logout.</div>
            <?php endif; ?>

            <?php
            // Notifikasi session expired (via query string)
            if ($this->input->get('session_expired') === '1'): ?>
                <div class="alert alert-warning border-0 shadow-sm rounded-3 py-2 px-3 small"><i class="bi bi-clock me-2"></i>Sesi Anda telah berakhir. Silakan login kembali.</div>
            <?php endif; ?>

            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 px-3 small"><i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success'); ?></div>
            <?php endif; ?>
            <?php if($this->session->flashdata('warning')): ?>
                <div class="alert alert-warning border-0 shadow-sm rounded-3 py-2 px-3 small"><i class="bi bi-exclamation-circle me-2"></i><?= $this->session->flashdata('warning'); ?></div>
            <?php endif; ?>
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 px-3 small"><i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error'); ?></div>
            <?php endif; ?>

            <form id="loginForm" action="<?= base_url('auth/proses_login'); ?>" method="post">
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="name@example.com" required>
                    <label for="floatingEmail">📧 Email</label>
                </div>
                
                <div class="form-floating mb-3 position-relative">
                    <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                    <label for="floatingPassword">🔒 Password</label>
                    <i class="bi bi-eye password-toggle" id="togglePassword"></i>
                </div>
                
                <div class="mb-4 text-end">
                    <a href="<?= base_url('lupa_password'); ?>" class="forgot-link">Lupa Password?</a>
                </div>

                <button type="submit" class="btn-login-modern" id="submitBtn">
                    <span id="btnText">Masuk</span>
                    <span id="btnLoader" class="d-none">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Sedang masuk...
                    </span>
                </button>
                
                <div class="register-text">
                    Belum memiliki akun? <br>
                    <a href="<?= base_url('auth/register'); ?>">Daftar Sekarang</a>
                </div>
                <div class="text-center mt-4">
                    <a href="<?= base_url(); ?>" class="text-muted text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SweetAlert2 for Popup -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if($this->session->flashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '<?= addslashes($this->session->flashdata('error')); ?>',
                confirmButtonColor: '#F78FB3'
            });
        <?php endif; ?>

        <?php if($this->session->flashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= addslashes($this->session->flashdata('success')); ?>',
                confirmButtonColor: '#F78FB3'
            });
        <?php endif; ?>

        // Password Toggle
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('floatingPassword');

        if(togglePassword && password) {
            togglePassword.addEventListener('click', function (e) {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('bi-eye');
                this.classList.toggle('bi-eye-slash');
            });
        }

        // Ripple Effect on Button
        const btn = document.querySelector('.btn-login-modern');
        if(btn) {
            btn.addEventListener('click', function(e) {
                let rect = e.target.getBoundingClientRect();
                let x = e.clientX - rect.left;
                let y = e.clientY - rect.top;
                let ripples = document.createElement('span');
                ripples.style.left = x + 'px';
                ripples.style.top = y + 'px';
                ripples.classList.add('ripple');
                this.appendChild(ripples);
                setTimeout(() => {
                    ripples.remove();
                }, 600);
            });
        }

        // Form Submission Loader
        const form = document.getElementById('loginForm');
        if(form) {
            form.addEventListener('submit', function(e) {
                if(form.checkValidity()) {
                    document.getElementById('btnText').classList.add('d-none');
                    document.getElementById('btnLoader').classList.remove('d-none');
                    if(btn) btn.style.pointerEvents = 'none';
                }
            });
        }
    });
</script>
