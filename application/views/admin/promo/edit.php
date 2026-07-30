<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3 class="mb-4">Edit Promo</h3>
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="<?= base_url('admin/promo/proses_edit'); ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id_promo" value="<?= $promo->id_promo; ?>">
                        <div class="mb-3">
                            <label>Judul Promo</label>
                            <input type="text" name="judul_promo" class="form-control" value="<?= $promo->judul_promo; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required><?= $promo->deskripsi; ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Jenis Promo</label>
                                <select name="jenis_promo" class="form-control" required>
                                    <option value="Promo Harian" <?= $promo->jenis_promo == 'Promo Harian' ? 'selected' : ''; ?>>Promo Harian</option>
                                    <option value="Promo Mingguan" <?= $promo->jenis_promo == 'Promo Mingguan' ? 'selected' : ''; ?>>Promo Mingguan</option>
                                    <option value="Promo Bulanan" <?= $promo->jenis_promo == 'Promo Bulanan' ? 'selected' : ''; ?>>Promo Bulanan</option>
                                    <option value="Promo Hari Besar" <?= $promo->jenis_promo == 'Promo Hari Besar' ? 'selected' : ''; ?>>Promo Hari Besar</option>
                                    <option value="Promo Menu Baru" <?= $promo->jenis_promo == 'Promo Menu Baru' ? 'selected' : ''; ?>>Promo Menu Baru</option>
                                    <option value="Flash Sale" <?= $promo->jenis_promo == 'Flash Sale' ? 'selected' : ''; ?>>Flash Sale</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Diskon (%)</label>
                                <input type="number" name="diskon" class="form-control" value="<?= $promo->diskon; ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="<?= $promo->tanggal_mulai; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="<?= $promo->tanggal_selesai; ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Warna Banner (Hex)</label>
                                <input type="color" name="warna_banner" class="form-control form-control-color w-100" value="<?= $promo->warna_banner; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Aktif" <?= $promo->status == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                    <option value="Nonaktif" <?= $promo->status == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label>Gambar Banner (Biarkan kosong jika tidak diubah)</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                            <div class="mt-2">
                                <img src="<?= base_url('assets/images/promo/'.$promo->gambar); ?>" width="100" alt="Current Image">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/promo'); ?>" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Update Promo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
