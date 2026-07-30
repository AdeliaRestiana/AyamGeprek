<?php
$default_nama = !empty($alamat_utama) ? $alamat_utama->nama_penerima : $this->session->userdata('nama');
$default_telp = !empty($alamat_utama) ? $alamat_utama->no_telp : '';
$default_alamat = !empty($alamat_utama) ? ($alamat_utama->alamat_lengkap . (empty($alamat_utama->kelurahan) ? '' : ', Kel. '.$alamat_utama->kelurahan) . (empty($alamat_utama->kecamatan) ? '' : ', Kec. '.$alamat_utama->kecamatan) . (empty($alamat_utama->kota_kabupaten) ? '' : ', '.$alamat_utama->kota_kabupaten) . (empty($alamat_utama->provinsi) ? '' : ', '.$alamat_utama->provinsi) . (empty($alamat_utama->kode_pos) ? '' : ' '.$alamat_utama->kode_pos)) : '';
$default_lat = !empty($alamat_utama) && !empty($alamat_utama->latitude) ? $alamat_utama->latitude : '-6.23429';
$default_lng = !empty($alamat_utama) && !empty($alamat_utama->longitude) ? $alamat_utama->longitude : '106.52187';
?>

<div class="container py-5">
    <h3 class="text-primary-custom fw-bold mb-4">Checkout Pesanan</h3>
    <form action="<?= base_url('checkout/proses'); ?>" method="post">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-custom p-4 mb-4">
                    <h5 class="fw-bold border-bottom pb-2 mb-4">Data Pengiriman</h5>
                    
                    <?php if(!empty($alamat_list)): ?>
                    <!-- Dropdown Select Saved Address -->
                    <div class="mb-3 p-3 bg-light rounded-3 border">
                        <label class="form-label fw-bold text-dark mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Pilih Alamat Pengiriman Tersimpan</label>
                        <select class="form-select rounded-3 shadow-none border bg-white" id="select_saved_address">
                            <?php foreach($alamat_list as $a): 
                                $full_addr = $a->alamat_lengkap . ', Kel. ' . $a->kelurahan . ', Kec. ' . $a->kecamatan . ', ' . $a->kota_kabupaten . ', ' . $a->provinsi . ' ' . $a->kode_pos;
                                $selected = ($alamat_utama && $alamat_utama->id_alamat == $a->id_alamat) ? 'selected' : '';
                            ?>
                                <option value="<?= $a->id_alamat ?>" 
                                        data-nama="<?= htmlspecialchars($a->nama_penerima) ?>" 
                                        data-telp="<?= htmlspecialchars($a->no_telp) ?>" 
                                        data-alamat="<?= htmlspecialchars($full_addr) ?>" 
                                        data-lat="<?= $a->latitude ?: '-6.23429' ?>" 
                                        data-lng="<?= $a->longitude ?: '106.52187' ?>" 
                                        <?= $selected ?>>
                                    <?= $a->is_utama ? '⭐ [ALAMAT UTAMA] ' : '' ?><?= htmlspecialchars($a->nama_penerima) ?> — <?= htmlspecialchars($a->alamat_lengkap) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted d-block mt-1">Anda juga dapat mengelola alamat pada menu <a href="<?= base_url('profile?tab=alamat') ?>" class="text-primary-custom fw-bold" target="_blank">Profil Saya → Alamat Saya</a>.</small>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Penerima</label>
                        <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($default_nama); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nomor Telepon</label>
                        <input type="text" class="form-control" name="no_telp" value="<?= htmlspecialchars($default_telp); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Pilih Lokasi Pengiriman pada Peta</label>
                        <!-- Include Leaflet CSS -->
                        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
                        <div id="map" style="height: 300px; width: 100%; border-radius: 15px; border: 1px solid #ddd; z-index: 1;" class="mb-2"></div>
                        <small class="text-muted" id="map-status">Geser marker ke lokasi pengiriman Anda.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Alamat Lengkap Pengiriman</label>
                        <textarea class="form-control" name="alamat_pengiriman" id="alamat_pengiriman" rows="3" required placeholder="Alamat akan terisi otomatis setelah Anda memilih lokasi di peta..."><?= htmlspecialchars($default_alamat); ?></textarea>
                    </div>
                    
                    <!-- Hidden inputs for location tracking -->
                    <input type="hidden" name="latitude" id="latitude" value="<?= $default_lat; ?>" required>
                    <input type="hidden" name="longitude" id="longitude" value="<?= $default_lng; ?>" required>
                    <input type="hidden" name="jarak" id="jarak" required>
                    <input type="hidden" name="estimasi_waktu" id="estimasi_waktu" required>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Catatan Pesanan (Opsional)</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Contoh: Sambalnya dipisah ya.."></textarea>
                    </div>
                </div>

                <input type="hidden" name="metode_pembayaran" value="Midtrans">
            </div>
            
            <div class="col-md-4">
                <div class="card card-custom p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold border-bottom pb-2 mb-4">Ringkasan Pesanan</h5>
                    <?php $grand_total = 0; if(!empty($keranjang)): foreach($keranjang as $item): 
                        $h_nasi = (int)($item->harga_jenis_nasi ?? 0);
                        $h_bagian = (int)($item->harga_bagian_menu ?? 0);
                        $h_topping = (int)($item->harga_topping ?? 0);
                        $h_minuman = (int)($item->harga_tambahan_minuman ?? 0);
                        $harga_item = $item->harga + $h_nasi + $h_bagian + $h_topping + $h_minuman;
                        $subtotal = $harga_item * $item->qty;
                        $grand_total += $subtotal;
                    ?>
                    <div class="d-flex justify-content-between mb-3 small border-bottom pb-2">
                        <div>
                            <span class="fw-bold text-dark"><?= $item->qty; ?>x <?= $item->nama_produk; ?></span>
                            <small class="text-muted d-block" style="font-size:0.78rem;">Harga Dasar: Rp <?= number_format($item->harga, 0, ',', '.'); ?></small>
                            
                            <?php if($item->level_sambal !== null && $item->level_sambal !== ''): ?>
                                <?php if(is_numeric($item->level_sambal)): ?>
                                    <small class="text-danger d-block fw-semibold" style="font-size:0.78rem;"><i class="bi bi-fire me-1"></i>Level Sambal : Level <?= $item->level_sambal; ?></small>
                                <?php else: ?>
                                    <small class="text-danger d-block fw-semibold" style="font-size:0.78rem;"><i class="bi bi-fire me-1"></i>Kepedasan : <?= $item->level_sambal; ?></small>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if(!empty($item->jenis_nasi)): ?>
                                <small class="text-primary d-block fw-semibold" style="font-size:0.78rem;"><i class="bi bi-disc me-1"></i><?= $item->jenis_nasi; ?> : Rp <?= number_format($h_nasi, 0, ',', '.'); ?></small>
                            <?php endif; ?>
                            <?php if(!empty($item->bagian_menu)): ?>
                                <small class="text-dark d-block fw-semibold" style="font-size:0.78rem;"><i class="bi bi-pie-chart-fill text-warning me-1"></i><?= $item->bagian_menu; ?> : Rp <?= number_format($h_bagian, 0, ',', '.'); ?></small>
                            <?php endif; ?>
                            <?php if(!empty($item->jenis_minuman)): ?>
                                <small class="text-info d-block fw-semibold" style="font-size:0.78rem;"><i class="bi bi-snow me-1"></i>Suhu: <?= $item->jenis_minuman; ?></small>
                            <?php endif; ?>
                            <?php if(!empty($item->tingkat_gula)): ?>
                                <small class="text-warning d-block fw-semibold" style="font-size:0.78rem;"><i class="bi bi-droplet-fill me-1"></i>Gula: <?= $item->tingkat_gula; ?> <?= $h_minuman > 0 ? '(+Rp '.number_format($h_minuman, 0, ',', '.').')' : ''; ?></small>
                            <?php endif; ?>
                            <?php if($item->nama_topping): ?>
                                <small class="text-muted d-block fw-semibold" style="font-size:0.75rem;"><i class="bi bi-plus-circle me-1"></i>Topping: <?= $item->nama_topping; ?> : Rp <?= number_format($h_topping, 0, ',', '.'); ?></small>
                            <?php endif; ?>
                        </div>
                        <span class="fw-bold align-self-end">Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
                    </div>
                    <?php endforeach; endif; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">Rp <?= number_format($grand_total, 0, ',', '.'); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span class="fw-bold" id="text-ongkir">Hitung Jarak...</span>
                    </div>

                    <!-- Voucher UI -->
                    <div class="mb-3 mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold fs-6"><i class="bi bi-ticket-perforated text-warning"></i> Voucher</span>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="btnPilihVoucher" data-bs-toggle="modal" data-bs-target="#modalVoucher">Pilih Voucher</button>
                        </div>
                        <div id="voucher-applied" class="d-none alert alert-success py-2 px-3 mb-0 d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-check-circle-fill text-success me-1"></i>
                                <strong id="voucher-name-display" style="font-size: 0.85rem;"></strong>
                            </div>
                            <button type="button" class="btn-close btn-sm" id="btnRemoveVoucher"></button>
                        </div>
                        <input type="hidden" name="id_voucher" id="id_voucher">
                    </div>
                    <div class="d-flex justify-content-between mb-2 d-none" id="row-diskon">
                        <span class="text-danger fw-bold">Diskon Voucher</span>
                        <span class="fw-bold text-danger" id="text-diskon">- Rp 0</span>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total Bayar</span>
                        <span class="fw-bold fs-5 text-primary-custom" id="text-grand-total">Rp <?= number_format($grand_total, 0, ',', '.'); ?></span>
                        <input type="hidden" id="base_total" value="<?= $grand_total; ?>">
                        <input type="hidden" id="subtotal_items" value="<?= $grand_total; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 btn-lg shadow-sm" id="btnSubmitCheckout">Buat Pesanan</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal Voucher -->
<div class="modal fade" id="modalVoucher" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0" style="background-color: #FCE4EC;">
                <h5 class="fw-bold text-dark"><i class="bi bi-ticket-perforated text-primary-custom me-2"></i>Pilih Voucher Penghematan</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="voucherListContainer">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary-custom" role="status"></div>
                    <p class="text-muted small mt-2">Memuat voucher Anda...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Store Location (Ayam Geprek Maseko - Cikupa Tangerang)
    const shopLat = -6.23429;
    const shopLng = 106.52187;
    
    // Initial Customer Location
    let initialLat = parseFloat("<?= $default_lat ?>") || shopLat;
    let initialLng = parseFloat("<?= $default_lng ?>") || shopLng;

    let map = L.map('map').setView([initialLat, initialLng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Store Marker (📍 Ayam Geprek Maseko)
    const shopIcon = L.divIcon({ html: '<div class="marker-icon" style="width: 35px; height: 35px; font-size:1.5rem;">📍</div>', className: '', iconSize: [35, 35], iconAnchor: [17, 35] });
    L.marker([shopLat, shopLng], {icon: shopIcon}).addTo(map).bindPopup('<b>📍 Ayam Geprek Maseko</b><br>Jl. Raya Serang No.Km.18 No.02, Bojong, Cikupa');

    let customerMarker = null;
    let routeLayer = null;
    const mapStatus = document.getElementById('map-status');
    const submitBtn = document.getElementById('btnSubmitCheckout');

    // Function to calculate route & distance
    function updateCustomerLocation(lat, lng, fetchAddress = false) {
        if (customerMarker) {
            map.removeLayer(customerMarker);
        }

        const custIcon = L.divIcon({ html: '<div class="marker-icon marker-home" style="width: 35px; height: 35px; font-size:1.5rem;">🏠</div>', className: '', iconSize: [35, 35], iconAnchor: [17, 35] });
        customerMarker = L.marker([lat, lng], {icon: custIcon, draggable: true}).addTo(map);
        
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
        
        mapStatus.innerHTML = '<span class="text-info"><i class="bi bi-hourglass-split"></i> Menghitung rute pengiriman dan ongkos kirim...</span>';
        submitBtn.disabled = true;

        if (fetchAddress) {
            fetch(`<?= base_url('ors_proxy/reverse_geocode') ?>?lat=${lat}&lon=${lng}`)
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success' && data.address) {
                        document.getElementById('alamat_pengiriman').value = data.address;
                    }
                });
        }

        customerMarker.on('dragend', function(e) {
            const pos = customerMarker.getLatLng();
            updateCustomerLocation(pos.lat, pos.lng, true);
        });

        // Calculate Route using ORS Proxy
        fetch(`<?= base_url('ors_proxy/directions') ?>?dest_lat=${lat}&dest_lon=${lng}`)
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    let baseDuration = Math.ceil(data.duration_min);
                    let finalDuration = baseDuration + 15; 
                    let distanceKm = parseFloat(data.distance_km);
                    
                    document.getElementById('jarak').value = distanceKm;
                    document.getElementById('estimasi_waktu').value = finalDuration;

                    // Hitung Ongkir
                    let ongkir = 0;
                    if (distanceKm <= 1.0) {
                        ongkir = 0;
                    } else {
                        ongkir = Math.ceil(distanceKm - 1.0) * 2000;
                    }

                    let subtotalItems = parseFloat(document.getElementById('subtotal_items').value) || 0;
                    let grandTotal = subtotalItems + ongkir;

                    document.getElementById('text-ongkir').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(ongkir);
                    document.getElementById('base_total').value = grandTotal;
                    document.getElementById('text-grand-total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);

                    // Draw Polyline Route
                    if (routeLayer) map.removeLayer(routeLayer);
                    const coordinates = data.geometry.coordinates.map(coord => [coord[1], coord[0]]);
                    routeLayer = L.polyline(coordinates, {color: '#F48FB1', weight: 5}).addTo(map);
                    map.fitBounds(routeLayer.getBounds(), {padding: [30, 30]});

                    mapStatus.innerHTML = `<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Jarak: ${distanceKm} KM | Estimasi Waktu: ${finalDuration} Menit (Ongkir: Rp ${new Intl.NumberFormat('id-ID').format(ongkir)})</span>`;
                    submitBtn.disabled = false;
                } else {
                    mapStatus.innerHTML = '<span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle"></i> Lokasi terlalu jauh atau rute tidak ditemukan.</span>';
                    submitBtn.disabled = true;
                }
            })
            .catch(err => {
                console.error(err);
                mapStatus.innerHTML = '<span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle"></i> Gagal menghitung rute.</span>';
                submitBtn.disabled = false;
            });
    }

    map.on('click', function(e) {
        updateCustomerLocation(e.latlng.lat, e.latlng.lng, true);
    });

    // Handle Saved Address Dropdown Select
    const selectSaved = document.getElementById('select_saved_address');
    if (selectSaved) {
        selectSaved.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (opt) {
                const nama = opt.getAttribute('data-nama');
                const telp = opt.getAttribute('data-telp');
                const alamat = opt.getAttribute('data-alamat');
                const lat = parseFloat(opt.getAttribute('data-lat'));
                const lng = parseFloat(opt.getAttribute('data-lng'));

                if (nama) document.querySelector('input[name="nama"]').value = nama;
                if (telp) document.querySelector('input[name="no_telp"]').value = telp;
                if (alamat) document.getElementById('alamat_pengiriman').value = alamat;

                updateCustomerLocation(lat, lng, false);
            }
        });
    }

    // Auto-calculate initial location on load
    updateCustomerLocation(initialLat, initialLng, false);

    // ================= VOUCHER HANDLING =================
    const modalVoucher = document.getElementById('modalVoucher');
    modalVoucher.addEventListener('show.bs.modal', function() {
        const container = document.getElementById('voucherListContainer');
        container.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary-custom"></div></div>';

        fetch('<?= base_url('checkout/get_vouchers') ?>')
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success' && data.data.length > 0) {
                let html = '<div class="d-flex flex-column gap-2">';
                data.data.forEach(v => {
                    html += `
                    <div class="card border border-pink p-3 rounded-3 shadow-sm d-flex flex-row justify-content-between align-items-center">
                        <div>
                            <strong class="text-dark d-block">${v.nama_voucher}</strong>
                            <small class="text-muted">Berlaku s/d ${v.berlaku_sampai}</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary-custom rounded-pill px-3 apply-voucher-btn" 
                                data-id="${v.id_voucher}" data-name="${v.nama_voucher}" data-nominal="${v.nominal}" data-tipe="${v.tipe_diskon}">
                            Gunakan
                        </button>
                    </div>`;
                });
                html += '</div>';
                container.innerHTML = html;

                document.querySelectorAll('.apply-voucher-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        const name = this.getAttribute('data-name');
                        const nominal = parseFloat(this.getAttribute('data-nominal'));
                        const tipe = this.getAttribute('data-tipe');

                        let baseTotal = parseFloat(document.getElementById('base_total').value) || 0;
                        let discount = 0;
                        if (tipe === 'persen') {
                            discount = (nominal / 100) * baseTotal;
                        } else {
                            discount = nominal;
                        }

                        let finalTotal = Math.max(0, baseTotal - discount);

                        document.getElementById('id_voucher').value = id;
                        document.getElementById('voucher-name-display').textContent = name;
                        document.getElementById('voucher-applied').classList.remove('d-none');
                        document.getElementById('row-diskon').classList.remove('d-none');
                        document.getElementById('text-diskon').textContent = '- Rp ' + new Intl.NumberFormat('id-ID').format(discount);
                        document.getElementById('text-grand-total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(finalTotal);

                        bootstrap.Modal.getInstance(modalVoucher).hide();
                    });
                });
            } else {
                container.innerHTML = '<div class="text-center text-muted py-4"><i class="bi bi-ticket-perforated fs-1 d-block mb-2"></i>Tidak ada voucher tersedia.</div>';
            }
        });
    });

    document.getElementById('btnRemoveVoucher').addEventListener('click', function() {
        document.getElementById('id_voucher').value = '';
        document.getElementById('voucher-applied').classList.add('d-none');
        document.getElementById('row-diskon').classList.add('d-none');
        
        let baseTotal = parseFloat(document.getElementById('base_total').value) || 0;
        document.getElementById('text-grand-total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(baseTotal);
    });
});
</script>
