<style>
    /* Styling Dasar */
    .tracking-page {
        background-color: #FAF5F5;
        min-height: 100vh;
        padding-bottom: 50px;
    }
    
    /* Top Card */
    .top-status-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #FCE4EC;
    }
    
    /* Map Wrapper */
    .map-wrapper {
        position: relative;
        height: 60vh;
        width: 100%;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        background: #eee;
    }
    
    #tracking_map {
        height: 100%;
        width: 100%;
    }
    
    /* Bottom Sheet */
    .bottom-sheet {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        background: #fff;
        z-index: 1000;
        border-radius: 25px 25px 0 0;
        box-shadow: 0 -5px 20px rgba(0,0,0,0.15);
        display: flex;
        flex-direction: column;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        /* 3 positions logic: handled via JS transform Y */
        height: 85%; /* Max height of sheet relative to map wrapper */
        transform: translateY(70%); /* Initial Mini state */
    }
    .bottom-sheet.dragging {
        transition: none; /* Disable transition during drag */
    }
    
    .sheet-handle-area {
        padding: 10px 0;
        cursor: grab;
        text-align: center;
        background: transparent;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }
    .sheet-handle-area:active { cursor: grabbing; }
    
    .sheet-handle {
        width: 45px;
        height: 6px;
        background: #ddd;
        border-radius: 3px;
        margin-bottom: 10px;
    }
    
    .sheet-content {
        padding: 0 20px 20px 20px;
        overflow-y: auto;
        flex-grow: 1;
    }
    .sheet-content::-webkit-scrollbar { width: 5px; }
    .sheet-content::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
    
    /* Marker Icons */
    .marker-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        font-size: 1.5rem;
    }
    .marker-motor { border: 2px solid #0d6efd; animation: bounce 1s infinite alternate; }
    .marker-home { border: 2px solid #F48FB1; }
    
    @keyframes bounce { 0% { transform: translateY(0); } 100% { transform: translateY(-8px); } }
    
    /* Timeline */
    .timeline-container { position: relative; padding-left: 20px; margin-top: 15px; margin-bottom: 20px; }
    .timeline-container::before { content: ''; position: absolute; left: 7px; top: 10px; bottom: 10px; width: 2px; background: #e9ecef; }
    .timeline-item { position: relative; z-index: 1; margin-bottom: 15px; display: flex; align-items: center; }
    .timeline-dot {
        width: 16px; height: 16px; border-radius: 50%; background: #e9ecef;
        position: absolute; left: -20px; border: 3px solid #fff; box-shadow: 0 0 0 1px #dee2e6;
    }
    .timeline-item.active .timeline-dot { background: #F48FB1; border-color: #FCE4EC; box-shadow: 0 0 0 2px #F48FB1; }
    .timeline-item.done .timeline-dot { background: #198754; border-color: #d1e7dd; box-shadow: 0 0 0 1px #198754; }
    .timeline-text { font-size: 0.9rem; color: #6c757d; margin-left: 10px; }
    .timeline-item.active .timeline-text { color: #333; font-weight: bold; }
    .timeline-item.done .timeline-text { color: #333; }
    
    /* Near Alert */
    .near-alert {
        display: none;
        background: #FCE4EC;
        color: #B76E79;
        padding: 10px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 15px;
        animation: pulse-pink 1.5s infinite;
    }
    @keyframes pulse-pink { 0% { box-shadow: 0 0 0 0 rgba(244, 143, 177, 0.4); } 70% { box-shadow: 0 0 0 10px rgba(244, 143, 177, 0); } 100% { box-shadow: 0 0 0 0 rgba(244, 143, 177, 0); } }
    
    .rating-btn-container { display: none; }
</style>

<div class="tracking-page pt-4">
    <div class="container">
        
        <?php if ($this->session->flashdata('info_jam_operasional')): ?>
            <div class="alert alert-info alert-dismissible fade show shadow-sm rounded-4 mb-4" role="alert">
                <i class="bi bi-clock-history me-2 fs-5 align-middle text-primary-custom"></i>
                <span><?= htmlspecialchars($this->session->flashdata('info_jam_operasional')); ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php 
            $bulanIndo = [
                1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            $tglPesan = strtotime($pesanan->tgl_pesan);

            if (!empty($pesanan->scheduled_date)) {
                $p_ts = strtotime($pesanan->scheduled_date . ' ' . ($pesanan->scheduled_time ?: '09:00:00'));
            } else if (!empty($pesanan->processing_date)) {
                $p_ts = strtotime($pesanan->processing_date);
            } else {
                $p_ts = $tglPesan;
            }

            $tglPemrosesan = date('d', $p_ts) . ' ' . $bulanIndo[(int)date('m', $p_ts)] . ' ' . date('Y', $p_ts);
            $jamPemrosesan = date('H.i', $p_ts) . ' WIB';

            $is_scheduled = in_array($pesanan->status_pesanan, ['Pesanan Dijadwalkan', 'Dijadwalkan Hari Ini', 'Dijadwalkan Besok']);

            if ($is_scheduled) {
                $estimasiText = 'Akan diproses: ' . $tglPemrosesan . ' pukul ' . $jamPemrosesan;
            } else {
                $estimasiText = 'Diproses: ' . $tglPemrosesan . ' pukul ' . $jamPemrosesan;
            }
        ?>

        <h4 class="fw-bold mb-3" style="color: #4E342E;">Lacak Pesanan #ORD-<?= str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT); ?></h4>
        
        <!-- Top Card -->
        <div class="top-status-card d-flex align-items-center justify-content-between flex-wrap gap-3" data-aos="fade-down">
            <div class="d-flex align-items-center">
                <div class="bg-primary-custom text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 50px; height: 50px;">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
                <div>
                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.7rem; letter-spacing:1px;">Status</small>
                    <h6 class="mb-0 fw-bold text-dark" id="top-status"><?= $pesanan->status_pesanan; ?></h6>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="border-start ps-3">
                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.7rem; letter-spacing:1px;">Jadwal Pemrosesan</small>
                    <strong class="text-dark fs-6"><i class="bi bi-calendar-event me-1 text-primary-custom"></i><?= $tglPemrosesan; ?> (<?= $jamPemrosesan; ?>)</strong>
                    <small class="d-block text-muted" style="font-size:0.75rem;"><i class="bi bi-hourglass-split me-1 text-warning"></i><?= $estimasiText; ?></small>
                </div>
                <div class="text-end border-start ps-3">
                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size:0.7rem; letter-spacing:1px;">Estimasi Tiba</small>
                    <strong class="text-primary-custom fs-5" id="top-eta"><?= $pesanan->estimasi_waktu ?: '-'; ?> Menit</strong>
                    <small class="d-block text-muted" id="top-dist" style="font-size:0.75rem;"><?= $pesanan->jarak ?: '-'; ?> km</small>
                </div>
            </div>
        </div>

        <!-- Map & Bottom Sheet Wrapper -->
        <div class="map-wrapper" data-aos="zoom-in" data-aos-delay="100">
            <div id="tracking_map"></div>
            
            <div class="bottom-sheet" id="bottomSheet">
                <div class="sheet-handle-area" id="sheetHandle">
                    <div class="sheet-handle"></div>
                    <!-- Quick Info for Mini State -->
                    <div class="d-flex w-100 px-4 justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Status Pengiriman</h6>
                        <span class="badge bg-primary-custom rounded-pill" id="sheet-status-badge"><?= $pesanan->status_pesanan; ?></span>
                    </div>
                </div>
                
                <div class="sheet-content">
                    <div class="near-alert" id="nearAlert">
                        <i class="bi bi-geo-alt-fill me-1"></i> Kurir hampir sampai! Siap-siap ya.
                    </div>
                    
                    <div class="rating-btn-container text-center mb-4 mt-2" id="ratingContainer">
                        <p class="text-success fw-bold mb-2"><i class="bi bi-check-circle-fill"></i> Pesanan Selesai</p>
                        <button class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm" onclick="showRatingModal()">
                            <i class="bi bi-star-fill"></i> Beri Rating
                        </button>
                    </div>

                    <!-- Timeline -->
                    <div class="timeline-container" id="timeline-box">
                        <!-- Rendered via JS -->
                    </div>
                    
                    <!-- Admin Contact -->
                    <div class="d-flex align-items-center bg-light border rounded-4 p-3 mb-3 shadow-sm">
                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-3 border" style="width: 50px; height: 50px;">
                            <i class="bi bi-person-fill fs-3 text-muted"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">Admin Ayam Geprek Maseko</h6>
                            <small class="text-muted">Siap membantu Anda</small>
                        </div>
                        <a href="<?= base_url('bantuan'); ?>" class="btn btn-primary-custom rounded-circle shadow-sm" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-chat-dots-fill"></i>
                        </a>
                    </div>
                    
                    <!-- Order Detail -->
                    <h6 class="fw-bold mb-3 mt-4">Rincian Pesanan</h6>
                    <div class="bg-light rounded-4 p-3 mb-3 border">
                        <div class="mb-2">
                            <small class="text-muted d-block">Alamat Pengiriman</small>
                            <span class="fw-medium text-dark" style="font-size:0.85rem;"><?= $pesanan->alamat_pengiriman; ?></span>
                        </div>
                        <hr style="border-color:#ddd;">
                        <?php foreach($detail_pesanan as $dp): ?>
                        <div class="d-flex justify-content-between mb-2" style="font-size:0.85rem;">
                            <div>
                                <span class="fw-bold"><?= $dp->qty; ?>x</span> <?= $dp->nama_produk; ?>
                                <?php if($dp->level_sambal !== null && $dp->level_sambal !== ''): ?>
                                    <?php if(is_numeric($dp->level_sambal)): ?>
                                        <br><small class="text-danger ms-3"><i class="bi bi-fire"></i> Level <?= $dp->level_sambal; ?></small>
                                    <?php else: ?>
                                        <br><small class="text-danger ms-3"><i class="bi bi-fire"></i> Kepedasan: <?= $dp->level_sambal; ?></small>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if(!empty($dp->jenis_nasi)): ?>
                                    <br><small class="text-primary ms-3"><i class="bi bi-disc"></i> <?= $dp->jenis_nasi; ?></small>
                                <?php endif; ?>
                                <?php if(!empty($dp->bagian_menu)): ?>
                                    <br><small class="text-dark ms-3"><i class="bi bi-pie-chart-fill text-warning"></i> <?= $dp->bagian_menu; ?></small>
                                <?php endif; ?>
                                <?php if(!empty($dp->jenis_minuman)): ?>
                                    <br><small class="text-info ms-3"><i class="bi bi-snow"></i> <?= $dp->jenis_minuman; ?></small>
                                <?php endif; ?>
                                <?php if(!empty($dp->tingkat_gula)): ?>
                                    <br><small class="text-warning ms-3"><i class="bi bi-droplet-fill"></i> <?= $dp->tingkat_gula; ?></small>
                                <?php endif; ?>
                                <?php if($dp->id_topping): ?>
                                    <br><small class="text-muted ms-3"><i class="bi bi-plus-circle"></i> <?= $dp->nama_topping; ?></small>
                                <?php endif; ?>
                            </div>
                            <div class="text-end fw-medium">
                                <?php 
                                    $h_nasi = isset($dp->harga_jenis_nasi) ? (int)$dp->harga_jenis_nasi : 0;
                                    $h_bagian = isset($dp->harga_bagian_menu) ? (int)$dp->harga_bagian_menu : 0;
                                    $h_topping = isset($dp->harga_topping) ? (int)$dp->harga_topping : 0;
                                    $h_minuman = isset($dp->harga_tambahan_minuman) ? (int)$dp->harga_tambahan_minuman : 0;
                                    $harga = (int)$dp->harga_satuan + $h_nasi + $h_bagian + $h_topping + $h_minuman;
                                    echo 'Rp ' . number_format($harga * $dp->qty, 0, ',', '.');
                                ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <hr style="border-color:#ddd;">
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total Harga</span>
                            <span class="text-primary-custom">Rp <?= number_format($pesanan->total_harga, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= base_url('tracking'); ?>" class="btn btn-outline-secondary rounded-pill px-4"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        
    </div>
</div>

<!-- Modal Rating (Placeholder for triggering actual rating if integrated) -->
<div class="modal fade" id="ratingTrackingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-pastel-pink border-0">
                <h5 class="fw-bold mb-0">Beri Rating Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="text-muted mb-3">Bagaimana pengalaman pesanan Anda kali ini?</p>
                <div class="fs-1 text-warning mb-3">
                    <i class="bi bi-star"></i> <i class="bi bi-star"></i> <i class="bi bi-star"></i> <i class="bi bi-star"></i> <i class="bi bi-star"></i>
                </div>
                <p class="small text-muted">Silakan kunjungi halaman Riwayat Pesanan untuk memberikan review detail pada setiap menu.</p>
                <a href="<?= base_url('tracking'); ?>" class="btn btn-primary-custom rounded-pill w-100 fw-bold">Ke Riwayat Pesanan</a>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Canvas Confetti -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ---- Bottom Sheet Drag Logic ----
    const sheet = document.getElementById('bottomSheet');
    const handle = document.getElementById('sheetHandle');
    let startY = 0;
    let currentY = 0;
    let isDragging = false;
    
    // States in percentage of wrapper height
    const STATE_MINI = 75; // Shows ~25%
    const STATE_HALF = 45; // Shows ~55%
    const STATE_FULL = 5;  // Shows ~95%
    let currentState = STATE_HALF; // Start at half
    
    sheet.style.transform = `translateY(${currentState}%)`;

    function onDragStart(e) {
        isDragging = true;
        startY = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;
        sheet.classList.add('dragging');
        
        // Get current transform value
        const style = window.getComputedStyle(sheet);
        const matrix = new DOMMatrixReadOnly(style.transform);
        currentY = matrix.m42;
    }

    function onDragMove(e) {
        if (!isDragging) return;
        const y = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;
        const deltaY = y - startY;
        const wrapperHeight = sheet.parentElement.clientHeight;
        
        let newTransformY = currentY + deltaY;
        // Prevent dragging too high or too low
        const minPixel = wrapperHeight * (STATE_FULL / 100);
        const maxPixel = wrapperHeight * (STATE_MINI / 100);
        
        if(newTransformY < minPixel) newTransformY = minPixel;
        if(newTransformY > maxPixel) newTransformY = maxPixel;
        
        sheet.style.transform = `translateY(${newTransformY}px)`;
    }

    function onDragEnd(e) {
        if (!isDragging) return;
        isDragging = false;
        sheet.classList.remove('dragging');
        
        const style = window.getComputedStyle(sheet);
        const matrix = new DOMMatrixReadOnly(style.transform);
        const finalYPixel = matrix.m42;
        const wrapperHeight = sheet.parentElement.clientHeight;
        const finalPercent = (finalYPixel / wrapperHeight) * 100;
        
        // Snap logic
        if (finalPercent > (STATE_HALF + STATE_MINI) / 2) {
            currentState = STATE_MINI;
        } else if (finalPercent < (STATE_FULL + STATE_HALF) / 2) {
            currentState = STATE_FULL;
        } else {
            currentState = STATE_HALF;
        }
        
        sheet.style.transform = `translateY(${currentState}%)`;
    }

    handle.addEventListener('mousedown', onDragStart);
    handle.addEventListener('touchstart', onDragStart, {passive: true});
    window.addEventListener('mousemove', onDragMove);
    window.addEventListener('touchmove', onDragMove, {passive: true});
    window.addEventListener('mouseup', onDragEnd);
    window.addEventListener('touchend', onDragEnd);


    // ---- Map & Tracking Logic ----
    const shopLat = <?= isset($shop_lat) ? $shop_lat : '-6.23429' ?>;
    const shopLng = <?= isset($shop_lng) ? $shop_lng : '106.52187' ?>;
    const custLat = <?= $pesanan->latitude ?: '-6.23429' ?>;
    const custLng = <?= $pesanan->longitude ?: '106.52187' ?>;
    const idPesanan = <?= $pesanan->id_pesanan ?>;
    let currentStatus = "<?= $pesanan->status_pesanan ?>";
    
    let map = L.map('tracking_map', { zoomControl: false }).setView([shopLat, shopLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    const shopIcon = L.divIcon({ html: '<div class="marker-icon" style="width: 35px; height: 35px;">📍</div>', className: '', iconSize: [35, 35], iconAnchor: [17, 35] });
    const custIcon = L.divIcon({ html: '<div class="marker-icon marker-home" style="width: 35px; height: 35px;">🏠</div>', className: '', iconSize: [35, 35], iconAnchor: [17, 35] });
    const motorIcon = L.divIcon({ html: '<div class="marker-icon marker-motor" style="width: 40px; height: 40px;">🛵</div>', className: '', iconSize: [40, 40], iconAnchor: [20, 20] });

    L.marker([shopLat, shopLng], {icon: shopIcon}).addTo(map).bindPopup('<b>📍 Ayam Geprek Maseko</b><br>Jl. Raya Serang No.Km.18 No.02, Bojong, Cikupa');
    const destMarker = L.marker([custLat, custLng], {icon: custIcon}).addTo(map).bindPopup('<b>🏠 Tujuan Pengiriman</b><br><?= htmlspecialchars(addslashes($pesanan->alamat_pengiriman)) ?>');
    let motorMarker = L.marker([shopLat, shopLng], {icon: motorIcon, zIndexOffset: 1000}).addTo(map);
    
    let routeCoords = [];
    let animationFrameId = null;
    let hasShownNearAlert = false;

    // Timeline Update
    function renderTimeline(status) {
        const steps = ['Pesanan Diterima', 'Diproses', 'Sedang Disiapkan', 'Sedang Dikirim', 'Selesai'];
        const labels = {
            'Pesanan Diterima': 'Pesanan Diterima', 'Diproses': 'Sedang Diproses',
            'Sedang Disiapkan': 'Sedang Dimasak', 'Sedang Dikirim': 'Sedang Diantar', 'Selesai': 'Pesanan Sampai'
        };
        
        let currIdx = steps.indexOf(status);
        if(status == 'Sedang Diantar') currIdx = steps.indexOf('Sedang Dikirim');
        if(status == 'Pesanan Selesai') currIdx = steps.indexOf('Selesai');
        
        let html = '';
        steps.forEach((s, idx) => {
            let stateClass = '';
            if (idx < currIdx) stateClass = 'done';
            else if (idx === currIdx) stateClass = 'active';
            
            html += `<div class="timeline-item ${stateClass}"><div class="timeline-dot"></div><div class="timeline-text">${labels[s]}</div></div>`;
        });
        document.getElementById('timeline-box').innerHTML = html;
        document.getElementById('top-status').innerText = (status == 'Sedang Dikirim' ? 'Sedang Diantar' : status);
        document.getElementById('sheet-status-badge').innerText = (status == 'Sedang Dikirim' ? 'Sedang Diantar' : status);
    }
    
    renderTimeline(currentStatus);

    if(custLat && custLng) {
        fetch(`<?= base_url('ors_proxy/directions') ?>?dest_lat=${custLat}&dest_lon=${custLng}`)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                routeCoords = data.geometry.coordinates.map(c => [c[1], c[0]]);
                let routeLayer = L.polyline(routeCoords, {color: '#F48FB1', weight: 5, opacity: 0.9, lineJoin: 'round'}).addTo(map);
                map.fitBounds(routeLayer.getBounds(), {padding: [40, 40]});
                
                if (currentStatus === 'Sedang Dikirim' || currentStatus === 'Sedang Diantar') {
                    startMotorAnimation();
                } else if (currentStatus === 'Selesai' || currentStatus === 'Pesanan Selesai') {
                    motorMarker.setLatLng(routeCoords[routeCoords.length - 1]);
                    triggerFinishedUI();
                }
            }
        });
    }

    // Polling
    setInterval(() => {
        if(currentStatus === 'Selesai' || currentStatus === 'Pesanan Selesai') return;
        fetch(`<?= base_url('tracking/get_status_json/') ?>${idPesanan}`).then(res => res.json()).then(data => {
            if(data.status === 'success' && data.status_pesanan !== currentStatus) {
                currentStatus = data.status_pesanan;
                renderTimeline(currentStatus);
                if (currentStatus === 'Sedang Dikirim' || currentStatus === 'Sedang Diantar') startMotorAnimation();
                else if (currentStatus === 'Selesai' || currentStatus === 'Pesanan Selesai') {
                    stopMotorAnimation();
                    motorMarker.setLatLng(routeCoords[routeCoords.length - 1]);
                    triggerFinishedUI();
                }
            }
        });
    }, 10000);

    // Animation & Distance
    let animProgress = 0, animDuration = 60000, animStart = null;
    function startMotorAnimation() {
        if(routeCoords.length === 0 || animationFrameId) return;
        let eta = parseInt(document.getElementById('top-eta').innerText) || 10;
        animDuration = Math.min(eta * 60000, 120000); // UI demo speed
        animStart = performance.now();
        requestAnimationFrame(animateMotor);
    }
    function stopMotorAnimation() { if(animationFrameId) cancelAnimationFrame(animationFrameId); }
    
    function animateMotor(timestamp) {
        if (!animStart) animStart = timestamp;
        animProgress = Math.min((timestamp - animStart) / animDuration, 1);
        let point = getPointAtLength(animProgress);
        motorMarker.setLatLng(point);
        
        // Calculate remaining distance in meters
        let dist = map.distance(point, [custLat, custLng]);
        if (dist < 300 && !hasShownNearAlert) {
            hasShownNearAlert = true;
            document.getElementById('nearAlert').style.display = 'block';
            // Pop bottom sheet to half to show alert
            currentState = STATE_HALF;
            sheet.style.transform = `translateY(${currentState}%)`;
            
            Swal.fire({
                title: 'Kurir Dekat!',
                text: 'Kurir berada kurang dari 300 meter. Siap-siap menerima pesanan!',
                icon: 'info', toast: true, position: 'top', timer: 4000, showConfirmButton: false
            });
        }
        
        if (animProgress < 1) animationFrameId = requestAnimationFrame(animateMotor);
        else onArrived();
    }
    
    function getPointAtLength(p) {
        if(p >= 1) return routeCoords[routeCoords.length - 1];
        let ex = p * (routeCoords.length - 1);
        let idx = Math.floor(ex);
        let r = ex - idx;
        let p1 = routeCoords[idx], p2 = routeCoords[idx + 1];
        return [p1[0] + (p2[0]-p1[0])*r, p1[1] + (p2[1]-p1[1])*r];
    }
    
    function onArrived() {
        let fd = new FormData(); fd.append('id_pesanan', idPesanan);
        fetch('<?= base_url('tracking/pesanan_sampai') ?>', {method: 'POST', body: fd})
        .then(r => r.json()).then(() => {
            currentStatus = 'Selesai';
            renderTimeline(currentStatus);
            triggerFinishedUI();
            
            Swal.fire({
                title: 'Pesanan Sampai!',
                text: 'Pesanan Anda telah sampai. Selamat menikmati 😊',
                icon: 'success', confirmButtonColor: '#F48FB1'
            });
        });
    }
    
    function triggerFinishedUI() {
        document.getElementById('nearAlert').style.display = 'none';
        document.getElementById('ratingContainer').style.display = 'block';
        currentState = STATE_HALF;
        sheet.style.transform = `translateY(${currentState}%)`;
        confetti({ particleCount: 100, spread: 70, origin: { y: 0.6 }, colors: ['#F48FB1', '#FCE4EC', '#ffffff'] });
    }
});

function showRatingModal() {
    new bootstrap.Modal(document.getElementById('ratingTrackingModal')).show();
}
</script>
