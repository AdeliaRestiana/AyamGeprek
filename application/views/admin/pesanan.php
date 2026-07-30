<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><?= (isset($filter_type) && $filter_type == 'terjadwal') ? 'Pesanan Terjadwal (Luar Jam Operasional)' : 'Manajemen Pesanan'; ?></h3>
    <?php if(isset($filter_type) && $filter_type == 'terjadwal'): ?>
        <a href="<?= base_url('admin/pesanan'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left me-1"></i> Lihat Semua Pesanan</a>
    <?php endif; ?>
</div>

<!-- Include Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

<div class="card card-custom p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="pesananTable" style="width: 100%;">
            <thead class="table-light">
                <tr>
                    <th>ID Pesanan</th>
                    <th>Waktu Pesan</th>
                    <th>Jadwal Pemrosesan</th>
                    <th>Customer</th>
                    <th>Total Belanja</th>
                    <th>Status Pesanan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($pesanan)): ?>
                    <?php foreach($pesanan as $p): ?>
                    <tr id="pesanan-row-<?= $p->id_pesanan; ?>">
                        <td class="fw-bold text-dark">#ORD-<?= str_pad($p->id_pesanan, 4, '0', STR_PAD_LEFT); ?></td>
                        <td><?= date('d M Y H:i', strtotime($p->tgl_pesan)); ?> WIB</td>
                        <td>
                            <?php if(!empty($p->scheduled_date)): ?>
                                <small class="fw-semibold text-primary-custom d-block"><i class="bi bi-calendar-event me-1"></i><?= date('d M Y', strtotime($p->scheduled_date)); ?></small>
                                <small class="text-muted"><i class="bi bi-clock me-1 text-warning"></i><?= date('H.i', strtotime($p->scheduled_time ?: '09:00:00')); ?> WIB</small>
                            <?php else: ?>
                                <small class="text-muted">Langsung Diproses</small>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold text-muted"><?= $p->nama; ?></td>
                        <td class="fw-semibold">Rp <?= number_format($p->total_harga, 0, ',', '.'); ?></td>
                        <td>
                            <?php 
                                $badge = 'bg-secondary';
                                $st = $p->status_pesanan;
                                if($st == 'Menunggu Pembayaran') $badge = 'bg-warning text-dark';
                                elseif($st == 'Diproses' || $st == 'Sedang Diproses' || $st == 'Pesanan Diproses') $badge = 'bg-warning text-dark';
                                elseif(in_array($st, ['Dijadwalkan Hari Ini', 'Dijadwalkan Besok', 'Pesanan Dijadwalkan'])) $badge = 'bg-info text-dark';
                                elseif($st == 'Sedang Disiapkan') $badge = 'bg-info text-dark';
                                elseif($st == 'Sedang Dikirim' || $st == 'Sedang Diantar') $badge = 'bg-primary text-white';
                                elseif($st == 'Selesai' || $st == 'Pesanan Selesai') $badge = 'bg-success text-white';
                                elseif($st == 'Dibatalkan') $badge = 'bg-danger text-white';
                                
                                $is_late = false;
                                if (!in_array($p->status_pesanan, ['Selesai', 'Pesanan Selesai', 'Dibatalkan', 'Dijadwalkan Hari Ini', 'Dijadwalkan Besok', 'Pesanan Dijadwalkan']) && $p->estimasi_waktu) {
                                    $order_time = strtotime($p->tgl_pesan);
                                    $eta = $p->estimasi_waktu * 60;
                                    if (time() > ($order_time + $eta)) {
                                        $is_late = true;
                                    }
                                }
                            ?>
                            <span class="badge px-3 py-2 rounded-pill <?= $badge; ?>">
                                <?php if(in_array($st, ['Dijadwalkan Hari Ini', 'Dijadwalkan Besok', 'Pesanan Dijadwalkan'])): ?>
                                    <i class="bi bi-clock-history me-1"></i>
                                <?php endif; ?>
                                <?= $st; ?>
                            </span>
                            <?php if($is_late): ?>
                                <span class="badge bg-danger rounded-pill mt-1 d-block pulse-late"><i class="bi bi-exclamation-triangle-fill"></i> Terlambat</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1 flex-wrap" style="max-width: 150px;">
                                <button class="btn btn-sm btn-info text-white btn-detail-pesanan" data-id="<?= $p->id_pesanan; ?>" title="Lihat Detail">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                                <button class="btn btn-sm btn-success btn-update-status" data-id="<?= $p->id_pesanan; ?>" data-status="<?= $p->status_pesanan; ?>" title="Update Status">
                                    <i class="bi bi-check2-circle"></i> Status
                                </button>
                                <?php if($is_late): ?>
                                <button class="btn btn-sm btn-danger btn-late-action w-100 mt-1" data-id="<?= $p->id_pesanan; ?>" title="Kelola Keterlambatan">
                                    <i class="bi bi-exclamation-triangle"></i> Kelola Telat
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ==================== MODAL DETAIL PESANAN ==================== -->
<div class="modal fade" id="detailPesananModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-pastel-pink p-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-receipt me-2 text-primary-custom"></i> Rincian Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6 border-end">
                        <h6 class="fw-bold border-bottom pb-2 text-primary-custom"><i class="bi bi-person me-2"></i> Informasi Pelanggan</h6>
                        <table class="table table-borderless table-sm small">
                            <tr>
                                <td class="text-muted" style="width: 120px;">Nomor Pesanan</td>
                                <td class="fw-bold" id="detail_no_pesanan"></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nama Customer</td>
                                <td class="fw-semibold text-dark" id="detail_nama_customer"></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nomor HP</td>
                                <td id="detail_no_hp"></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Alamat Kirim</td>
                                <td id="detail_alamat" style="white-space: pre-line;"></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal Pesan</td>
                                <td id="detail_tanggal"></td>
                            </tr>
                        </table>
                        
                        <div class="mt-3">
                            <h6 class="fw-bold text-primary-custom small"><i class="bi bi-geo-alt"></i> Lokasi Pengiriman</h6>
                            <div id="admin_map" style="height: 250px; width: 100%; border-radius: 10px; border: 1px solid #ddd; z-index: 1;"></div>
                            <div class="d-flex justify-content-between small mt-1">
                                <span class="text-muted">Jarak: <strong id="detail_jarak" class="text-dark"></strong></span>
                                <span class="text-muted">Estimasi: <strong id="detail_estimasi" class="text-dark"></strong></span>
                            </div>
                            <small class="text-muted d-block mt-1 font-monospace" style="font-size:0.75rem;"><i class="bi bi-geo me-1"></i>Koordinat: <span id="detail_koordinat" class="fw-bold text-dark">-</span></small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold border-bottom pb-2 text-primary-custom"><i class="bi bi-credit-card me-2"></i> Status & Pembayaran</h6>
                        <table class="table table-borderless table-sm small mb-3">
                            <tr>
                                <td class="text-muted" style="width: 130px;">Status Pembayaran</td>
                                <td class="fw-bold" id="detail_status_bayar"></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status Pesanan</td>
                                <td class="fw-bold" id="detail_status_pesanan"></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Metode Bayar</td>
                                <td id="detail_metode_bayar" class="fw-semibold text-dark"></td>
                            </tr>
                        </table>
                        <div class="p-2 border rounded-3 text-center bg-light">
                            <span class="text-muted small d-block mb-1">Bukti Transfer</span>
                            <div id="bukti_transfer_container">
                                <!-- Bukti transfer di-load di sini -->
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h6 class="fw-bold border-bottom pb-2 text-primary-custom"><i class="bi bi-cart me-2"></i> Daftar Menu</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle small text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>Menu</th>
                                    <th>Porsi/Qty</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="detail_items_table">
                                <!-- Items dynamic -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-7">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <span class="fw-bold d-block mb-1 small"><i class="bi bi-chat-left-text me-1"></i> Catatan Customer:</span>
                            <p class="text-muted mb-0 small" id="detail_catatan"></p>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <table class="table table-borderless table-sm small mb-0">
                            <tr>
                                <td class="text-muted">Subtotal Belanja</td>
                                <td class="text-end fw-semibold" id="detail_subtotal"></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Ongkir (Tetap)</td>
                                <td class="text-end fw-semibold">Rp 15.000</td>
                            </tr>
                            <tr class="border-top">
                                <td class="fw-bold text-dark">Total Bayar</td>
                                <td class="text-end fw-bold text-primary-custom fs-6" id="detail_total"></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3">
                <button type="button" class="btn btn-primary-custom w-100 rounded-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL UPDATE STATUS PESANAN ==================== -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-pastel-pink p-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-check-circle-fill me-2 text-primary-custom"></i> Update Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formUpdateStatus">
                <input type="hidden" name="id_pesanan" id="update_id_pesanan">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pesanan</label>
                        <select class="form-select border-2" name="status_pesanan" id="update_status_pesanan_select" required>
                            <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                            <option value="Pesanan Diterima">Pesanan Diterima</option>
                            <option value="Sedang Diproses">Sedang Diproses</option>
                            <option value="Sedang Disiapkan">Sedang Disiapkan</option>
                            <option value="Sedang Diantar">Sedang Diantar</option>
                            <option value="Pesanan Selesai">Pesanan Selesai</option>
                            <option value="Dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light w-100 mb-2" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom w-100">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== MODAL KELOLA KETERLAMBATAN ==================== -->
<div class="modal fade" id="lateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-danger text-white p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Kelola Keterlambatan Pesanan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formLateAction">
                <input type="hidden" name="id_pesanan" id="late_id_pesanan">
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">Pilih alasan keterlambatan untuk diinformasikan ke customer. Anda juga bisa memberikan voucher kompensasi.</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alasan Keterlambatan</label>
                        <select class="form-select border-2" name="alasan" id="late_alasan" required>
                            <option value="">-- Pilih Alasan --</option>
                            <option value="Lalu lintas padat">Lalu lintas padat</option>
                            <option value="Cuaca buruk">Cuaca buruk</option>
                            <option value="Pesanan masih dipersiapkan">Pesanan masih dipersiapkan</option>
                            <option value="Kurir sedang mengantar pesanan lain">Kurir sedang mengantar pesanan lain</option>
                            <option value="Kendala operasional lainnya">Kendala operasional lainnya</option>
                        </select>
                    </div>
                    
                    <div class="form-check form-switch mt-4 bg-light p-3 rounded-3">
                        <input class="form-check-input ms-0 me-2" type="checkbox" id="late_kompensasi" name="kompensasi" value="1">
                        <label class="form-check-label fw-semibold text-danger" for="late_kompensasi">Beri Kompensasi Voucher 10%</label>
                        <small class="d-block text-muted ms-4">Voucher akan dikirim otomatis ke menu 'Voucher Saya' milik customer.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 d-flex justify-content-between">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Simpan & Kirim Info</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let adminMap = null;
    let adminRouteLayer = null;
    let shopMarker = null;
    let custMarker = null;
    var table = $('#pesananTable').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.5/i18n/id.json'
        },
        order: [[0, 'desc']]
    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    // Dynamic endpoint base on segment
    const segment = "<?= $this->uri->segment(1); ?>"; // 'admin' or 'admin'

    // 1. AJAX DETAIL PESANAN
    $(document).on('click', '.btn-detail-pesanan', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "<?= base_url(); ?>" + segment + "/get_detail_pesanan_json/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    var p = response.pesanan;
                    var bayar = response.pembayaran;
                    var items = response.items;

                    $('#detail_no_pesanan').text('#ORD-' + String(p.id_pesanan).padStart(4, '0'));
                    $('#detail_nama_customer').text(p.nama);
                    $('#detail_no_hp').text(p.no_telp ? p.no_telp : '-');
                    $('#detail_alamat').text(p.alamat_pengiriman);
                    $('#detail_tanggal').text(p.tgl_pesan);
                    $('#detail_metode_bayar').text(p.metode_pembayaran);
                    $('#detail_catatan').text(p.catatan ? p.catatan : 'Tidak ada catatan.');
                    
                    // Status Badge
                    var statusPesananBadge = '';
                    if (p.status_pesanan === 'Menunggu Pembayaran') statusPesananBadge = '<span class="badge bg-warning text-dark">Menunggu Pembayaran</span>';
                    else if (p.status_pesanan === 'Diproses') statusPesananBadge = '<span class="badge bg-info text-dark">Diproses</span>';
                    else if (p.status_pesanan === 'Sedang Dikirim') statusPesananBadge = '<span class="badge bg-primary">Sedang Dikirim</span>';
                    else if (p.status_pesanan === 'Selesai') statusPesananBadge = '<span class="badge bg-success">Selesai</span>';
                    else statusPesananBadge = '<span class="badge bg-secondary">' + p.status_pesanan + '</span>';
                    
                    $('#detail_status_pesanan').html(statusPesananBadge);

                    // Pembayaran Status
                    if (bayar) {
                        var payBadge = bayar.status_pembayaran === 'Menunggu Verifikasi' 
                            ? '<span class="badge bg-warning text-dark">Menunggu Verifikasi</span>' 
                            : '<span class="badge bg-success">Terverifikasi</span>';
                        $('#detail_status_bayar').html(payBadge);
                        
                        // Bukti transfer image
                        if (bayar.bukti_transfer) {
                            $('#bukti_transfer_container').html('<a href="<?= base_url('uploads/bukti/'); ?>' + bayar.bukti_transfer + '" target="_blank"><img src="<?= base_url('uploads/bukti/'); ?>' + bayar.bukti_transfer + '" class="img-fluid rounded border mt-1" style="max-height: 120px; object-fit: contain;"></a>');
                        } else {
                            $('#bukti_transfer_container').html('<span class="text-danger small">Bukti transfer belum diupload</span>');
                        }
                    } else {
                        $('#detail_status_bayar').html('<span class="badge bg-danger">Belum Bayar</span>');
                        $('#bukti_transfer_container').html('<span class="text-muted small">Belum ada bukti pembayaran</span>');
                    }

                    // Items table
                    var itemsHtml = '';
                    var subtotal = 0;
                    items.forEach(function(item) {
                        var levelName = (item.level_sambal !== null && item.level_sambal !== '' && item.level_sambal !== 'Tidak') 
                            ? '<br><span class="badge bg-danger text-white mt-1 me-1"><i class="bi bi-fire"></i> Level Sambal : Level ' + item.level_sambal + '</span>' 
                            : '';
                        var nasiName = item.jenis_nasi 
                            ? '<br><span class="badge bg-primary text-white mt-1 me-1"><i class="bi bi-disc"></i> ' + item.jenis_nasi + ' (+Rp ' + parseInt(item.harga_jenis_nasi || 0).toLocaleString('id-ID') + ')</span>' 
                            : '';
                        var bagianName = item.bagian_menu 
                            ? '<br><span class="badge bg-warning text-dark mt-1 me-1"><i class="bi bi-pie-chart-fill"></i> ' + item.bagian_menu + ' (+Rp ' + parseInt(item.harga_bagian_menu || 0).toLocaleString('id-ID') + ')</span>' 
                            : '';
                        var minumanName = item.jenis_minuman 
                            ? '<br><span class="badge bg-info text-dark mt-1 me-1"><i class="bi bi-snow"></i> Suhu : ' + item.jenis_minuman + '</span>' 
                            : '';
                        var gulaName = item.tingkat_gula 
                            ? '<br><span class="badge bg-warning text-dark mt-1 me-1"><i class="bi bi-droplet-fill"></i> Gula : ' + item.tingkat_gula + ' (+Rp ' + parseInt(item.harga_tambahan_minuman || 0).toLocaleString('id-ID') + ')</span>' 
                            : '';
                        var toppingName = item.nama_topping ? '<br><small class="text-muted"><i class="bi bi-plus-circle me-1"></i>Topping: ' + item.nama_topping + ' (+Rp ' + parseInt(item.harga_topping || 0).toLocaleString('id-ID') + ')</small>' : '';
                        
                        var itemPrice = parseInt(item.harga_satuan) + parseInt(item.harga_jenis_nasi || 0) + parseInt(item.harga_bagian_menu || 0) + parseInt(item.harga_topping || 0) + parseInt(item.harga_tambahan_minuman || 0);
                        var itemSub = itemPrice * parseInt(item.qty);
                        subtotal += itemSub;

                        itemsHtml += '<tr>' +
                            '<td class="text-start fw-bold text-dark">' + item.nama_produk + '<br><small class="text-muted">Harga Dasar: Rp ' + parseInt(item.harga_satuan).toLocaleString('id-ID') + '</small>' + levelName + nasiName + bagianName + minumanName + gulaName + toppingName + '</td>' +
                            '<td class="fw-bold fs-6 text-center">' + item.qty + '</td>' +
                            '<td>Rp ' + itemPrice.toLocaleString('id-ID') + '</td>' +
                            '<td class="fw-bold">Rp ' + itemSub.toLocaleString('id-ID') + '</td>' +
                            '</tr>';
                    });
                    $('#detail_items_table').html(itemsHtml);
                    $('#detail_subtotal').text('Rp ' + subtotal.toLocaleString('id-ID'));
                    $('#detail_total').text('Rp ' + (subtotal + 15000).toLocaleString('id-ID'));

                    $('#detailPesananModal').modal('show');
                    
                    // Initialize Map after Modal is shown
                    setTimeout(() => {
                        if (!adminMap) {
                            adminMap = L.map('admin_map').setView([response.shop_lat, response.shop_lng], 13);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; OpenStreetMap contributors'
                            }).addTo(adminMap);
                        } else {
                            adminMap.invalidateSize();
                        }

                        if (shopMarker) adminMap.removeLayer(shopMarker);
                        if (custMarker) adminMap.removeLayer(custMarker);
                        if (adminRouteLayer) adminMap.removeLayer(adminRouteLayer);

                        $('#detail_jarak').text(p.jarak ? p.jarak + ' KM' : '-');
                        $('#detail_estimasi').text(p.estimasi_waktu ? p.estimasi_waktu + ' Menit' : '-');
                        $('#detail_koordinat').text(p.latitude && p.longitude ? (p.latitude + ', ' + p.longitude) : '-');

                        if (p.latitude && p.longitude) {
                            var shopIcon = L.icon({
                                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                                iconSize: [25, 41],
                                iconAnchor: [12, 41],
                                popupAnchor: [1, -34],
                                shadowSize: [41, 41]
                            });
                            
                            shopMarker = L.marker([response.shop_lat, response.shop_lng], {title: "Ayam Geprek Maseko", icon: shopIcon}).addTo(adminMap).bindPopup('<b>📍 Ayam Geprek Maseko</b><br>Jl. Raya Serang No.Km.18 No.02, Bojong, Cikupa');
                            custMarker = L.marker([p.latitude, p.longitude], {title: "Customer"}).addTo(adminMap).bindPopup('<b>🏠 Customer: ' + (p.nama_customer || '') + '</b><br>' + (p.alamat_pengiriman || ''));

                            fetch(`<?= base_url('ors_proxy/directions') ?>?dest_lat=${p.latitude}&dest_lon=${p.longitude}`)
                            .then(res => res.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    const coords = data.geometry.coordinates.map(c => [c[1], c[0]]);
                                    adminRouteLayer = L.polyline(coords, {color: '#e75480', weight: 4}).addTo(adminMap);
                                    adminMap.fitBounds(adminRouteLayer.getBounds(), {padding: [20,20]});
                                }
                            });
                        }
                    }, 300); // Small delay to wait for modal transition
                    
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message
                    });
                }
            }
        });
    });

    // 2. OPEN UPDATE STATUS MODAL
    $(document).on('click', '.btn-update-status', function() {
        var id = $(this).data('id');
        var status = $(this).data('status');
        
        // Pemetaan jika status lama
        if(status === 'Diproses') status = 'Sedang Diproses';
        if(status === 'Sedang Dikirim') status = 'Sedang Diantar';
        if(status === 'Selesai') status = 'Pesanan Selesai';

        $('#update_id_pesanan').val(id);
        
        const urutan = {
            'Menunggu Pembayaran': 0,
            'Pesanan Diterima': 1,
            'Sedang Diproses': 2,
            'Sedang Disiapkan': 3,
            'Sedang Diantar': 4,
            'Pesanan Selesai': 5
        };
        
        let curIdx = urutan[status] !== undefined ? urutan[status] : 0;
        
        $('#update_status_pesanan_select option').each(function() {
            let optVal = $(this).val();
            if (optVal === 'Dibatalkan') {
                $(this).prop('disabled', false);
                return;
            }
            let optIdx = urutan[optVal];
            if (optIdx !== undefined) {
                // Disable jika melompat maju atau mundur (hanya izinkan current atau current + 1)
                if (optIdx < curIdx || optIdx > curIdx + 1) {
                    $(this).prop('disabled', true);
                } else {
                    $(this).prop('disabled', false);
                }
            }
        });
        
        if (curIdx < 5) {
            let nextVal = Object.keys(urutan).find(key => urutan[key] === curIdx + 1);
            if(nextVal) {
                $('#update_status_pesanan_select').val(nextVal);
            }
        } else {
            $('#update_status_pesanan_select').val(status);
        }

        $('#updateStatusModal').modal('show');
    });

    // 3. SUBMIT UPDATE STATUS
    $('#formUpdateStatus').on('submit', function(e) {
        e.preventDefault();
        var id = $('#update_id_pesanan').val();
        var status = $('#update_status_pesanan_select').val();

        $.ajax({
            url: "<?= base_url(); ?>" + segment + "/update_status_pesanan",
            type: "POST",
            data: { id_pesanan: id, status_pesanan: status },
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    $('#updateStatusModal').modal('hide');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message
                    });
                }
            }
        });
    });

    // 4. LATE MODAL HANDLING
    $(document).on('click', '.btn-late-action', function() {
        var id = $(this).data('id');
        $('#late_id_pesanan').val(id);
        $('#lateModal').modal('show');
    });

    $('#formLateAction').on('submit', function(e) {
        e.preventDefault();
        var id = $('#late_id_pesanan').val();
        var alasan = $('#late_alasan').val();
        var isKompensasi = $('#late_kompensasi').is(':checked') ? 1 : 0;

        $.ajax({
            url: "<?= base_url(); ?>" + segment + "/kelola_keterlambatan",
            type: "POST",
            data: { id_pesanan: id, alasan: alasan, kompensasi: isKompensasi },
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('#lateModal').modal('hide');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message
                    });
                }
            }
        });
    });
});
</script>
