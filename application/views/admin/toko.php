<div class="container-fluid py-4">
    
    <!-- Title & Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Informasi Alamat Toko</h3>
            <p class="text-muted small mb-0">Kelola alamat lokasi fisik toko yang digunakan sebagai titik awal (origin) untuk pengiriman & tracking pesanan.</p>
        </div>
        <a href="https://www.google.com/maps/search/?api=1&query=<?= $toko->latitude ?>,<?= $toko->longitude ?>" target="_blank" class="btn btn-outline-danger rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-map-fill me-2"></i>Lihat di Maps
        </a>
    </div>

    <!-- Alert Notifications -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Left Side: Information Card & Interactive Map -->
        <div class="col-lg-7">
            
            <!-- Information Details Card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-pastel-pink text-primary-custom rounded-circle p-3 me-3 fs-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                        📍
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($toko->nama_toko) ?></h4>
                        <span class="badge bg-success rounded-pill px-3 py-1 small"><i class="bi bi-check-circle me-1"></i> Lokasi Toko Aktif (Origin Tracking)</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold text-uppercase">Alamat Lengkap Toko</label>
                    <p class="fs-6 text-dark fw-medium mb-0" style="line-height: 1.6;">
                        <i class="bi bi-geo-alt-fill text-danger me-2 fs-5"></i>
                        <?= htmlspecialchars($toko->alamat_toko) ?>
                    </p>
                </div>

                <div class="row g-3 pt-3 border-top mt-2">
                    <div class="col-md-6">
                        <small class="text-muted d-block fw-bold text-uppercase" style="font-size:0.75rem;">Nomor Telepon Toko</small>
                        <span class="fw-bold text-dark"><i class="bi bi-telephone-fill text-primary me-2"></i><?= htmlspecialchars($toko->no_telp ?: '-') ?></span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block fw-bold text-uppercase" style="font-size:0.75rem;">Jam Operasional</small>
                        <span class="fw-bold text-dark"><i class="bi bi-clock-fill text-warning me-2"></i><?= htmlspecialchars($toko->jam_operasional ?: '08:00 - 22:00') ?></span>
                    </div>
                </div>
            </div>

            <!-- Leaflet Map Card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-pin-map-fill text-danger me-2"></i>Peta Lokasi Toko (OpenStreetMap / Leaflet)</h6>
                    <small class="text-muted">Koordinat: <?= $toko->latitude ?>, <?= $toko->longitude ?></small>
                </div>

                <!-- Leaflet CSS & Map Container -->
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                <div id="storeMap" style="height: 380px; width: 100%; border-radius: 16px;" class="border shadow-sm mb-3"></div>

                <div class="alert alert-light border rounded-3 p-3 small mb-0 d-flex align-items-center">
                    <i class="bi bi-info-circle-fill text-primary fs-5 me-3"></i>
                    <div>
                        <strong>Catatan Tracking:</strong> Alamat toko ini digunakan sebagai titik awal (origin) untuk semua rute pengiriman dan estimasi waktu sampai ke customer.
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Side: Edit Form Card -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-3 pb-2 border-bottom text-dark">
                    <i class="bi bi-pencil-square text-primary-custom me-2"></i>Edit Informasi Toko
                </h5>

                <form action="<?= base_url('admin/update_toko'); ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Nama Toko</label>
                        <input type="text" class="form-control rounded-3 shadow-none bg-light border-0" name="nama_toko" value="<?= htmlspecialchars($toko->nama_toko); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Alamat Lengkap Toko</label>
                        <textarea class="form-control rounded-3 shadow-none bg-light border-0" name="alamat_toko" rows="4" required><?= htmlspecialchars($toko->alamat_toko); ?></textarea>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-dark">Nomor Telepon</label>
                            <input type="text" class="form-control rounded-3 shadow-none bg-light border-0" name="no_telp" value="<?= htmlspecialchars($toko->no_telp); ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-dark">Jam Operasional</label>
                            <input type="text" class="form-control rounded-3 shadow-none bg-light border-0" name="jam_operasional" value="<?= htmlspecialchars($toko->jam_operasional); ?>">
                        </div>
                    </div>

                    <div class="mb-3 p-3 bg-light rounded-3 border">
                        <label class="form-label small fw-bold text-dark d-block mb-2">Koordinat Presisi Peta</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label extra-small text-muted mb-1">Latitude</label>
                                <input type="text" class="form-control form-control-sm rounded-2 font-monospace bg-white border" name="latitude" id="form_latitude" value="<?= htmlspecialchars($toko->latitude); ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label extra-small text-muted mb-1">Longitude</label>
                                <input type="text" class="form-control form-control-sm rounded-2 font-monospace bg-white border" name="longitude" id="form_longitude" value="<?= htmlspecialchars($toko->longitude); ?>" required>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-2" style="font-size:0.72rem;">*Klik atau geser marker pada peta di sebelah kiri untuk memperbarui koordinat secara otomatis.</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary-custom rounded-pill py-3 fw-bold shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan Alamat Toko
                        </button>
                        <a href="https://www.google.com/maps/search/?api=1&query=<?= $toko->latitude ?>,<?= $toko->longitude ?>" target="_blank" class="btn btn-outline-secondary rounded-pill py-2 fw-bold">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Google Maps
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lat = parseFloat("<?= $toko->latitude ?>") || -6.23429;
    const lng = parseFloat("<?= $toko->longitude ?>") || 106.52187;
    const namaToko = "<?= htmlspecialchars(addslashes($toko->nama_toko)) ?>";

    const map = L.map('storeMap').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const storeIcon = L.divIcon({
        html: '<div class="marker-icon" style="width: 40px; height: 40px; font-size: 1.8rem;">📍</div>',
        className: '',
        iconSize: [40, 40],
        iconAnchor: [20, 40]
    });

    const marker = L.marker([lat, lng], {
        icon: storeIcon,
        draggable: true,
        title: namaToko
    }).addTo(map);

    marker.bindPopup(`<b>📍 ${namaToko}</b><br><small><?= htmlspecialchars(addslashes($toko->alamat_toko)) ?></small>`).openPopup();

    map.on('click', function(e) {
        const newLat = e.latlng.lat.toFixed(6);
        const newLng = e.latlng.lng.toFixed(6);
        marker.setLatLng([newLat, newLng]);
        document.getElementById('form_latitude').value = newLat;
        document.getElementById('form_longitude').value = newLng;
    });

    marker.on('dragend', function(e) {
        const pos = marker.getLatLng();
        document.getElementById('form_latitude').value = pos.lat.toFixed(6);
        document.getElementById('form_longitude').value = pos.lng.toFixed(6);
    });
});
</script>
