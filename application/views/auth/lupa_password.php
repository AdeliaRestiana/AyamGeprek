<style>
    :root {
        --reset-primary: #F78FB3;
        --reset-secondary: #FDCEDF;
        --reset-bg: #FFF8FA;
        --reset-card: #FFFFFF;
        --reset-text: #4A4A4A;
        --reset-btn-hover: #F36FA3;
    }

    body {
        background-color: var(--reset-bg);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .reset-container {
        min-height: calc(100vh - 120px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
        animation: fadeIn 0.6s ease-out;
    }

    .reset-card-modern {
        background: var(--reset-card);
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(247, 143, 179, 0.15);
        padding: 2.5rem;
        width: 100%;
        max-width: 480px;
        animation: slideUp 0.6s ease-out;
        border: 1px solid rgba(247, 143, 179, 0.2);
    }

    .reset-header-icon {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, var(--reset-secondary), var(--reset-primary));
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin: 0 auto 1.25rem;
        box-shadow: 0 8px 20px rgba(247, 143, 179, 0.3);
    }

    .reset-card-title {
        color: var(--reset-text);
        font-weight: 700;
        font-size: 1.6rem;
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .reset-card-subtitle {
        color: #888;
        font-size: 0.9rem;
        margin-bottom: 1.75rem;
        text-align: center;
    }

    .form-floating > .form-control {
        border-radius: 12px;
        border: 1.5px solid #EAEAEA;
        padding-right: 45px;
    }

    .form-floating > .form-control:focus {
        border-color: var(--reset-primary);
        box-shadow: 0 0 0 0.25rem rgba(247, 143, 179, 0.25);
    }

    .password-toggle-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #888;
        z-index: 10;
        font-size: 1.2rem;
    }

    .btn-reset-modern {
        background: linear-gradient(135deg, var(--reset-primary) 0%, var(--reset-btn-hover) 100%);
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        padding: 0.85rem;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 6px 18px rgba(247, 143, 179, 0.35);
    }

    .btn-reset-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(247, 143, 179, 0.45);
        color: white;
    }
</style>

<div class="reset-container">
    <div class="reset-card-modern">
        <div class="reset-header-icon">
            <i class="bi bi-key-fill"></i>
        </div>
        <h2 class="reset-card-title">Buat Password Baru</h2>
        <p class="reset-card-subtitle">Masukkan email terdaftar Anda dan buat password baru untuk akun Ayam Geprek Maseko.</p>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 px-3 small mb-3">
                <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 px-3 small mb-3">
                <i class="bi bi-exclamation-triangle me-2"></i><?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form id="resetPasswordForm" action="<?= base_url('auth/proses_lupa_password'); ?>" method="post">
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="name@example.com" required>
                <label for="floatingEmail">📧 Email Akun</label>
            </div>

            <div class="form-floating mb-3 position-relative">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password Baru" required minlength="6">
                <label for="floatingPassword">🔒 Password Baru</label>
                <i class="bi bi-eye password-toggle-icon" id="togglePassword"></i>
            </div>

            <div class="form-floating mb-4 position-relative">
                <input type="password" name="konfirmasi_password" class="form-control" id="floatingConfirmPassword" placeholder="Konfirmasi Password Baru" required minlength="6">
                <label for="floatingConfirmPassword">🔒 Konfirmasi Password Baru</label>
                <i class="bi bi-eye password-toggle-icon" id="toggleConfirmPassword"></i>
            </div>

            <button type="submit" class="btn-reset-modern mb-3" id="submitBtn">
                <span id="btnText"><i class="bi bi-check2-circle me-1"></i> Simpan Password Baru</span>
                <span id="btnLoader" class="d-none">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    Memproses...
                </span>
            </button>

            <div class="text-center">
                <a href="<?= base_url('login'); ?>" class="text-muted text-decoration-none small">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Login
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Password Baru
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('floatingPassword');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        // Toggle Konfirmasi Password
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordInput = document.getElementById('floatingConfirmPassword');

        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        // Form Loader
        const form = document.getElementById('resetPasswordForm');
        form.addEventListener('submit', function(e) {
            if(form.checkValidity()) {
                document.getElementById('btnText').classList.add('d-none');
                document.getElementById('btnLoader').classList.remove('d-none');
            }
        });
    });
</script>
