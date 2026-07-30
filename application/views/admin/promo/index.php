<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4">Kelola Promo</h3>
            
            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title">Total Promo</h6>
                            <h3 class="mb-0"><?= isset($total_promo) ? $total_promo : 0; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title">Promo Aktif</h6>
                            <h3 class="mb-0"><?= isset($promo_aktif) ? $promo_aktif : 0; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title">Promo Berakhir</h6>
                            <h3 class="mb-0"><?= isset($promo_berakhir) ? $promo_berakhir : 0; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title">Promo Nonaktif</h6>
                            <h3 class="mb-0"><?= isset($promo_nonaktif) ? $promo_nonaktif : 0; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Promo</h5>
                    <a href="<?= base_url('admin/promo/tambah'); ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Tambah Promo</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Judul</th>
                                    <th>Jenis</th>
                                    <th>Diskon</th>
                                    <th>Periode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach($promo as $p): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <img src="<?= base_url('assets/images/promo/'.$p->gambar); ?>" width="80" alt="Promo">
                                    </td>
                                    <td><?= $p->judul_promo; ?></td>
                                    <td><?= $p->jenis_promo; ?></td>
                                    <td><?= $p->diskon; ?>%</td>
                                    <td><?= date('d M Y', strtotime($p->tanggal_mulai)); ?> - <?= date('d M Y', strtotime($p->tanggal_selesai)); ?></td>
                                    <td>
                                        <?php if($p->status == 'Aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/promo/edit/'.$p->id_promo); ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-danger btn-sm btn-delete-promo" data-url="<?= base_url('admin/promo/hapus/'.$p->id_promo); ?>"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($promo)): ?>
                                <tr>
                                    <td colspan="8" class="text-center">Belum ada promo.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete-promo');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const deleteUrl = this.getAttribute('data-url');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Apakah Anda yakin ingin menghapus promo ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    });
});
</script>
