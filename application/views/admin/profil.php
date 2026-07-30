<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Profil Admin</h3>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-custom p-4 shadow-sm">
            <h5 class="fw-bold text-primary-custom mb-4"><i class="bi bi-person-circle"></i> Edit Profil Admin</h5>
            
            <form action="<?= base_url('admin/proses_profil'); ?>" method="post" enctype="multipart/form-data">
                <div class="text-center mb-4">
                    <img src="<?= !empty($admin->foto) ? base_url('assets/img/profil/' . $admin->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($admin->nama_lengkap) . '&background=B76E79&color=fff'; ?>" 
                         class="rounded-circle shadow-sm border border-3 border-primary-custom mb-2" 
                         style="width: 100px; height: 100px; object-fit: cover;" id="avatarPreview">
                    <div class="mt-2">
                        <label class="btn btn-sm btn-outline-primary-custom rounded-pill px-3">
                            <i class="bi bi-camera me-1"></i> Pilih Foto Profil
                            <input type="file" name="foto" class="d-none" accept="image/*" onchange="previewImage(this)">
                        </label>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($admin->nama_lengkap); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($admin->username); ?>" readonly>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($admin->email); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon</label>
                        <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars(isset($admin->no_telp) ? $admin->no_telp : ''); ?>" placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap..."><?= htmlspecialchars(isset($admin->alamat) ? $admin->alamat : ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Role</label>
                    <input type="text" name="role" class="form-control" value="<?= ucfirst($admin->role); ?>" readonly>
                </div>
                
                <hr class="my-4">
                <h5 class="fw-bold text-primary-custom mb-3"><i class="bi bi-shield-lock"></i> Konfirmasi Keamanan</h5>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Lama <span class="text-danger">*</span></label>
                    <input type="password" name="password_lama" class="form-control" placeholder="Wajib diisi untuk menyimpan perubahan" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password Baru (Opsional)</label>
                    <input type="password" name="password_baru" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>
                
                <button type="submit" class="btn btn-primary-custom w-100 fw-bold py-2"><i class="bi bi-check-circle me-1"></i> Simpan Perubahan Profil</button>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    <?php if($this->session->flashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '<?= $this->session->flashdata('error'); ?>',
            confirmButtonColor: '#d33'
        });
    <?php endif; ?>
    
    <?php if($this->session->flashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= $this->session->flashdata('success'); ?>',
            confirmButtonColor: '#B76E79'
        });
    <?php endif; ?>
});
</script>
