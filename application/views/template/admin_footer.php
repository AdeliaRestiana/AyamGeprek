        </div> <!-- End Main Content Area -->
    </div> <!-- End d-flex -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom JS -->
    <script src="<?= base_url('assets/js/script.js'); ?>"></script>
    <script>
        <?php if($this->session->flashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= $this->session->flashdata('success'); ?>',
            confirmButtonColor: '#B76E79'
        });
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '<?= $this->session->flashdata('error'); ?>',
            confirmButtonColor: '#dc3545'
        });
        <?php endif; ?>

        <?php if(isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Logout Berhasil',
            text: 'Anda telah berhasil keluar dari Dashboard Admin.',
            confirmButtonColor: '#B76E79',
            timer: 3000,
            timerProgressBar: true
        }).then(() => {
            window.history.replaceState({}, document.title, window.location.pathname);
        });
        <?php endif; ?>
    </script>
</body>
</html>
