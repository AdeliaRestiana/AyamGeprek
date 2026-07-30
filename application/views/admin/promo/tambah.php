<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3 class="mb-4">Tambah Promo</h3>
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="<?= base_url('admin/promo/proses_tambah'); ?>" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label>Judul Promo</label>
                            <input type="text" name="judul_promo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Jenis Promo</label>
                                <select name="jenis_promo" class="form-control" required>
                                    <option value="Promo Harian">Promo Harian</option>
                                    <option value="Promo Mingguan">Promo Mingguan</option>
                                    <option value="Promo Bulanan">Promo Bulanan</option>
                                    <option value="Promo Hari Besar">Promo Hari Besar</option>
                                    <option value="Promo Menu Baru">Promo Menu Baru</option>
                                    <option value="Flash Sale">Flash Sale</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Diskon (%)</label>
                                <input type="number" name="diskon" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Warna Banner (Hex)</label>
                                <input type="color" name="warna_banner" class="form-control form-control-color w-100" value="#f8bbd0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label>Gambar Banner</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/promo'); ?>" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Promo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
