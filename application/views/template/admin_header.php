<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Admin - Ayam Geprek Maseko'; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body class="bg-light">
    <!-- Logout Modal Admin -->
    <div class="modal fade" id="logoutModalAdmin" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; background: #fff;">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <span style="font-size: 3rem;">🚪</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Keluar dari Dashboard Admin</h5>
                    <p class="text-muted small mb-4">Apakah Anda yakin ingin keluar dari Dashboard Admin?</p>
                    
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light text-secondary px-3 py-2 rounded-pill fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary-custom px-4 py-2 rounded-pill shadow-sm fw-medium" id="btnConfirmLogoutAdmin">
                            <span id="txtLogoutAdmin">Logout</span>
                            <span id="loaderLogoutAdmin" class="d-none">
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
            const btnLogoutAdmin = document.getElementById('btnConfirmLogoutAdmin');
            if(btnLogoutAdmin) {
                btnLogoutAdmin.addEventListener('click', function() {
                    document.getElementById('txtLogoutAdmin').classList.add('d-none');
                    document.getElementById('loaderLogoutAdmin').classList.remove('d-none');
                    this.disabled = true;
                    setTimeout(() => {
                        window.location.href = '<?= base_url('auth/admin_logout') ?>';
                    }, 1000);
                });
            }
        });
    </script>
    <div class="d-flex">
