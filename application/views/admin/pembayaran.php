<div class="container-fluid p-4">

    <!-- Header Section -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-credit-card-2-front-fill text-primary-custom me-2"></i>Kelola & Verifikasi Pembayaran Customer</h3>
            <p class="text-muted small mb-0">Pantau transaksi pembayaran, sinkronisasi otomatis Midtrans, verifikasi bukti transfer, dan ekspor laporan.</p>
        </div>

        <!-- Action Buttons (Export PDF, Excel, Print) -->
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('admin/export_pdf_pembayaran?preset=' . $preset . '&start_date=' . $start_date . '&end_date=' . $end_date . '&status=' . $status_filter); ?>" id="btnExportPdf" class="btn btn-danger rounded-pill fw-bold px-3 shadow-sm" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
            <a href="<?= base_url('admin/export_excel_pembayaran?preset=' . $preset . '&start_date=' . $start_date . '&end_date=' . $end_date . '&status=' . $status_filter); ?>" id="btnExportExcel" class="btn btn-success rounded-pill fw-bold px-3 shadow-sm" target="_blank">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
            </a>
            <a href="<?= base_url('admin/print_pembayaran?preset=' . $preset . '&start_date=' . $start_date . '&end_date=' . $end_date . '&status=' . $status_filter); ?>" id="btnPrintLaporan" class="btn btn-secondary rounded-pill fw-bold px-3 shadow-sm" target="_blank">
                <i class="bi bi-printer-fill me-1"></i> Print
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Filter Control Card -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
        <div class="row g-3 align-items-center">
            <div class="col-md-7">
                <label class="form-label fw-bold small text-muted mb-2">Filter Rentang Waktu & Status</label>
                <div class="d-flex flex-wrap gap-2" id="filterPresets">
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-preset-btn <?= $preset == 'hari_ini' ? 'active btn-primary-custom text-white' : ''; ?>" data-preset="hari_ini">Hari Ini</button>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-preset-btn <?= $preset == 'minggu_ini' ? 'active btn-primary-custom text-white' : ''; ?>" data-preset="minggu_ini">Minggu Ini</button>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-preset-btn <?= $preset == 'bulan_ini' ? 'active btn-primary-custom text-white' : ''; ?>" data-preset="bulan_ini">Bulan Ini</button>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-preset-btn <?= $preset == 'tahun_ini' ? 'active btn-primary-custom text-white' : ''; ?>" data-preset="tahun_ini">Tahun Ini</button>
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-preset-btn <?= $preset == 'custom' ? 'active btn-dark text-white' : ''; ?>" data-preset="custom">Custom Tanggal</button>
                </div>
            </div>

            <div class="col-md-5">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label fw-bold small text-muted mb-1">Status Pembayaran</label>
                        <select id="filterStatus" class="form-select form-select-sm rounded-3">
                            <option value="Semua" <?= $status_filter == 'Semua' ? 'selected' : ''; ?>>Semua Status</option>
                            <option value="Berhasil" <?= $status_filter == 'Berhasil' ? 'selected' : ''; ?>>🟢 Berhasil / Selesai</option>
                            <option value="Menunggu" <?= $status_filter == 'Menunggu' ? 'selected' : ''; ?>>🟡 Menunggu Pembayaran</option>
                            <option value="Pembayaran Gagal" <?= $status_filter == 'Pembayaran Gagal' ? 'selected' : ''; ?>>🔴 Pembayaran Gagal</option>
                            <option value="Kadaluarsa" <?= $status_filter == 'Kadaluarsa' ? 'selected' : ''; ?>>⚫ Kadaluarsa / Expired</option>
                            <option value="Dibatalkan" <?= $status_filter == 'Dibatalkan' ? 'selected' : ''; ?>>🟠 Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-6" id="customDateContainer" style="<?= $preset == 'custom' ? '' : 'display:none;'; ?>">
                        <label class="form-label fw-bold small text-muted mb-1">Rentang Tanggal</label>
                        <div class="input-group input-group-sm">
                            <input type="date" id="startDateInput" class="form-control" value="<?= $start_date; ?>">
                            <input type="date" id="endDateInput" class="form-control" value="<?= $end_date; ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 8 Dashboard Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Pendapatan Selesai -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-success-subtle text-success-emphasis h-100">
                <small class="fw-bold d-block mb-1"><i class="bi bi-wallet2 me-1"></i>Total Pendapatan (Berhasil)</small>
                <h3 class="fw-extrabold mb-0" id="statTotalPendapatan">Rp <?= number_format($stats['total_pendapatan'], 0, ',', '.'); ?></h3>
                <small class="text-muted" style="font-size:0.75rem;">Pendapatan sah dari pembayaran berhasil</small>
            </div>
        </div>

        <!-- 2. Pembayaran Berhasil -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-primary-subtle text-primary-emphasis h-100">
                <small class="fw-bold d-block mb-1">🟢 Pembayaran Berhasil</small>
                <h3 class="fw-extrabold mb-0" id="statPembayaranBerhasil"><?= number_format($stats['pembayaran_berhasil'], 0, ',', '.'); ?></h3>
                <small class="text-muted" style="font-size:0.75rem;">Settlement / Transfer Lunas</small>
            </div>
        </div>

        <!-- 3. Menunggu Pembayaran -->
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-warning-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">🟡 Menunggu</small>
                <h3 class="fw-extrabold text-warning-emphasis mb-0" id="statMenungguPembayaran"><?= number_format($stats['menunggu_pembayaran'], 0, ',', '.'); ?></h3>
            </div>
        </div>

        <!-- 4. Total Transaksi Pembayaran -->
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-dark h-100">
                <small class="text-muted fw-bold d-block mb-1">Total Pembayaran</small>
                <h3 class="fw-extrabold text-dark mb-0" id="statTotalPembayaran"><?= number_format($stats['total_pembayaran'], 0, ',', '.'); ?></h3>
            </div>
        </div>

        <!-- 5. Dibatalkan / Expired -->
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-danger bg-opacity-10 text-danger h-100">
                <small class="fw-bold d-block mb-1">⚫ Expired / Dibatalkan</small>
                <h3 class="fw-extrabold mb-0" id="statPembayaranExpired"><?= number_format($stats['pembayaran_expired'] + $stats['pembayaran_dibatalkan'], 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>

    <!-- Main Data Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Daftar Transaksi Pembayaran Customer</h5>
            <small class="text-muted" id="tableDateSubtitle">Periode: <?= date('d/m/Y', strtotime($start_date)); ?> - <?= date('d/m/Y', strtotime($end_date)); ?></small>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle w-100" id="tablePembayaran">
                    <thead class="bg-light">
                        <tr>
                            <th>No Pesanan</th>
                            <th>Customer</th>
                            <th>Metode Pembayaran</th>
                            <th class="text-end">Total Pembayaran</th>
                            <th class="text-center">Status Pembayaran</th>
                            <th class="text-center">Status Pesanan</th>
                            <th class="text-center">Tanggal & Waktu</th>
                            <th class="text-end" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tablePembayaranTbody">
                        <?php if(!empty($payments)): foreach($payments as $p): ?>
                            <tr>
                                <td><strong class="text-dark"><?= $p['no_pesanan']; ?></strong></td>
                                <td>
                                    <strong class="text-dark small d-block"><?= htmlspecialchars($p['nama_customer']); ?></strong>
                                    <small class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i><?= htmlspecialchars($p['no_telp']); ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($p['metode_pembayaran']); ?></span></td>
                                <td class="text-end fw-bold text-primary-custom"><?= $p['total_harga_fmt']; ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $p['status_class']; ?> rounded-pill px-3 py-1"><?= $p['status_pembayaran']; ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary-subtle text-dark rounded-pill px-3 py-1"><?= htmlspecialchars($p['status_pesanan']); ?></span>
                                </td>
                                <td class="text-center"><small class="text-muted"><?= $p['tgl_bayar_fmt']; ?></small></td>
                                <td class="text-end">
                                    <div class="btn-group gap-1">
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="openModalDetailPembayaran(<?= $p['id_pesanan']; ?>)">
                                            <i class="bi bi-eye-fill me-1"></i> Detail
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">Belum ada transaksi pembayaran pada rentang waktu ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Modal Detail Pembayaran Lengkap -->
<div class="modal fade" id="modalDetailPembayaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-pastel-pink border-0 py-3">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-receipt-cutoff me-2"></i>Rincian Detail Pembayaran Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="modalDetailPembayaranBody">
                <div class="text-center py-5">
                    <span class="spinner-border text-primary-custom"></span>
                    <p class="text-muted small mt-2">Memuat rincian pembayaran...</p>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
let curPreset    = '<?= $preset; ?>';
let curStartDate = '<?= $start_date; ?>';
let curEndDate   = '<?= $end_date; ?>';
let curStatus    = '<?= $status_filter; ?>';
let dataTableInstance = null;

document.addEventListener('DOMContentLoaded', function() {
    if (typeof $.fn.DataTable !== 'undefined') {
        dataTableInstance = $('#tablePembayaran').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json' },
            order: [[6, 'desc']]
        });
    }

    document.querySelectorAll('.filter-preset-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const preset = this.getAttribute('data-preset');
            curPreset = preset;

            document.querySelectorAll('.filter-preset-btn').forEach(b => {
                b.classList.remove('active', 'btn-primary-custom', 'btn-dark', 'text-white');
                b.classList.add('btn-outline-primary');
            });

            if (preset === 'custom') {
                this.classList.add('active', 'btn-dark', 'text-white');
                document.getElementById('customDateContainer').style.display = 'block';
            } else {
                this.classList.add('active', 'btn-primary-custom', 'text-white');
                document.getElementById('customDateContainer').style.display = 'none';
                triggerFilterAjax();
            }
        });
    });

    document.getElementById('filterStatus').addEventListener('change', function() {
        curStatus = this.value;
        triggerFilterAjax();
    });
    document.getElementById('startDateInput').addEventListener('change', function() {
        if (curPreset === 'custom') triggerFilterAjax();
    });
    document.getElementById('endDateInput').addEventListener('change', function() {
        if (curPreset === 'custom') triggerFilterAjax();
    });
});

function updateExportUrls() {
    const basePdf   = '<?= base_url("admin/export_pdf_pembayaran"); ?>';
    const baseExcel = '<?= base_url("admin/export_excel_pembayaran"); ?>';
    const basePrint = '<?= base_url("admin/print_pembayaran"); ?>';

    const params = `?preset=${curPreset}&start_date=${curStartDate}&end_date=${curEndDate}&status=${curStatus}`;

    document.getElementById('btnExportPdf').setAttribute('href', basePdf + params);
    document.getElementById('btnExportExcel').setAttribute('href', baseExcel + params);
    document.getElementById('btnPrintLaporan').setAttribute('href', basePrint + params);
}

function triggerFilterAjax() {
    curStartDate = document.getElementById('startDateInput').value;
    curEndDate   = document.getElementById('endDateInput').value;
    updateExportUrls();

    let formData = new FormData();
    formData.append('preset', curPreset);
    formData.append('start_date', curStartDate);
    formData.append('end_date', curEndDate);
    formData.append('status', curStatus);

    fetch('<?= base_url("admin/pembayaran_filter_ajax"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (res.status === 'success') {
            const stats = res.stats;
            curStartDate = res.range.start_date;
            curEndDate   = res.range.end_date;

            document.getElementById('statTotalPendapatan').textContent     = 'Rp ' + new Intl.NumberFormat('id-ID').format(stats.total_pendapatan);
            document.getElementById('statPembayaranBerhasil').textContent  = new Intl.NumberFormat('id-ID').format(stats.pembayaran_berhasil);
            document.getElementById('statMenungguPembayaran').textContent = new Intl.NumberFormat('id-ID').format(stats.menunggu_pembayaran);
            document.getElementById('statTotalPembayaran').textContent     = new Intl.NumberFormat('id-ID').format(stats.total_pembayaran);
            document.getElementById('statPembayaranExpired').textContent   = new Intl.NumberFormat('id-ID').format(stats.pembayaran_expired + stats.pembayaran_dibatalkan);

            if (dataTableInstance) {
                dataTableInstance.clear();
                if (res.payments.length > 0) {
                    res.payments.forEach(p => {
                        dataTableInstance.row.add([
                            `<strong class="text-dark">${p.no_pesanan}</strong>`,
                            `<strong class="text-dark small d-block">${p.nama_customer}</strong><small class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i>${p.no_telp}</small>`,
                            `<span class="badge bg-light text-dark border">${p.metode_pembayaran}</span>`,
                            `<div class="text-end fw-bold text-primary-custom">${p.total_harga_fmt}</div>`,
                            `<div class="text-center"><span class="badge ${p.status_class} rounded-pill px-3 py-1">${p.status_pembayaran}</span></div>`,
                            `<div class="text-center"><span class="badge bg-secondary-subtle text-dark rounded-pill px-3 py-1">${p.status_pesanan}</span></div>`,
                            `<div class="text-center"><small class="text-muted">${p.tgl_bayar_fmt}</small></div>`,
                            `<div class="text-end"><button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="openModalDetailPembayaran(${p.id_pesanan})"><i class="bi bi-eye-fill me-1"></i> Detail</button></div>`
                        ]);
                    });
                }
                dataTableInstance.draw();
            }

            document.getElementById('tableDateSubtitle').textContent = `Periode: ${curStartDate} - ${curEndDate}`;
            updateExportUrls();
        }
    })
    .catch(err => { console.error('Filter AJAX Error:', err); });
}

function openModalDetailPembayaran(id_pesanan) {
    const modalBody = document.getElementById('modalDetailPembayaranBody');
    modalBody.innerHTML = '<div class="text-center py-5"><span class="spinner-border text-primary-custom"></span><p class="text-muted small mt-2">Memuat rincian pembayaran...</p></div>';

    const myModal = new bootstrap.Modal(document.getElementById('modalDetailPembayaran'));
    myModal.show();

    fetch('<?= base_url("admin/detail_pembayaran_json/"); ?>' + id_pesanan)
    .then(res => res.json())
    .then(res => {
        if (res.status === 'success') {
            const d = res.data;
            const m = d.midtrans;

            let itemsHtml = '';
            d.items.forEach(i => {
                let vars = i.variasi.length > 0 ? `<br><small class="text-muted">${i.variasi.join(', ')}</small>` : '';
                itemsHtml += `
                <tr>
                    <td><strong class="text-dark">${i.nama_produk}</strong>${vars}</td>
                    <td class="text-center">${i.qty}</td>
                    <td class="text-end">Rp ${new Intl.NumberFormat('id-ID').format(i.harga)}</td>
                    <td class="text-end fw-bold">Rp ${new Intl.NumberFormat('id-ID').format(i.subtotal)}</td>
                </tr>`;
            });

            modalBody.innerHTML = `
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-4 h-100">
                        <strong class="text-dark d-block mb-2"><i class="bi bi-person-fill text-primary-custom me-1"></i> Informasi Customer & Pengiriman</strong>
                        <table class="table table-borderless table-sm small mb-0">
                            <tr><td class="text-muted" style="width:120px;">Customer:</td><td><strong class="text-dark">${d.nama_customer}</strong></td></tr>
                            <tr><td class="text-muted">No WhatsApp:</td><td><a href="https://wa.me/${d.no_telp}" target="_blank" class="text-success text-decoration-none fw-bold"><i class="bi bi-whatsapp me-1"></i>${d.no_telp}</a></td></tr>
                            <tr><td class="text-muted">Email:</td><td>${d.email}</td></tr>
                            <tr><td class="text-muted">Alamat Kirim:</td><td>${d.alamat_pengiriman}</td></tr>
                        </table>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-light p-3 rounded-4 h-100">
                        <strong class="text-dark d-block mb-2"><i class="bi bi-credit-card-fill text-success me-1"></i> Status & Referensi Pembayaran</strong>
                        <table class="table table-borderless table-sm small mb-0">
                            <tr><td class="text-muted" style="width:130px;">Metode:</td><td><strong class="text-dark">${d.metode_pembayaran}</strong></td></tr>
                            <tr><td class="text-muted">Status Bayar:</td><td><span class="badge bg-success-subtle text-success fw-bold px-2 py-1">${d.status_pembayaran}</span></td></tr>
                            <tr><td class="text-muted">Status Pesanan:</td><td><span class="badge bg-secondary-subtle text-dark px-2 py-1">${d.status_pesanan}</span></td></tr>
                            <tr><td class="text-muted">Tgl Checkout:</td><td>${d.tgl_checkout}</td></tr>
                            <tr><td class="text-muted">Tgl Pembayaran:</td><td>${d.tgl_bayar}</td></tr>
                        </table>
                    </div>
                </div>

                <!-- Midtrans Technical Info Box -->
                <div class="col-12">
                    <div class="border border-info border-opacity-25 bg-info-subtle p-3 rounded-4">
                        <strong class="text-info-emphasis d-block mb-2"><i class="bi bi-shield-check me-1"></i> InformasI Sinkronisasi Midtrans API</strong>
                        <div class="row g-2 small text-dark">
                            <div class="col-md-4"><strong>Transaction ID:</strong> <span class="d-block text-muted">${m.transaction_id}</span></div>
                            <div class="col-md-4"><strong>Payment Type:</strong> <span class="d-block text-muted">${m.payment_type}</span></div>
                            <div class="col-md-4"><strong>Bank / VA:</strong> <span class="d-block text-muted">${m.bank} (${m.va_number})</span></div>
                            <div class="col-md-6 mt-2"><strong>Settlement Time:</strong> <span class="d-block text-muted">${m.settlement_time}</span></div>
                            <div class="col-md-6 mt-2"><strong>Gross Amount:</strong> <span class="d-block fw-bold text-success">Rp ${new Intl.NumberFormat('id-ID').format(m.gross_amount)}</span></div>
                        </div>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="col-12">
                    <strong class="text-dark d-block mb-2">Item Produk Kuliner</strong>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle small mb-0">
                            <thead class="bg-light">
                                <tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr>
                            </thead>
                            <tbody>${itemsHtml}</tbody>
                        </table>
                    </div>
                </div>

                <!-- Price Breakdown -->
                <div class="col-12">
                    <div class="bg-light p-3 rounded-4 small">
                        <div class="d-flex justify-content-between mb-1"><span class="text-muted">Subtotal Menu</span><strong>Rp ${new Intl.NumberFormat('id-ID').format(d.subtotal)}</strong></div>
                        <div class="d-flex justify-content-between mb-1"><span class="text-muted">Ongkos Kirim</span><strong>Rp ${new Intl.NumberFormat('id-ID').format(d.ongkir)}</strong></div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fs-6"><strong class="text-dark">Total Pembayaran</strong><strong class="text-primary-custom">Rp ${new Intl.NumberFormat('id-ID').format(d.total_pembayaran)}</strong></div>
                    </div>
                </div>
            </div>`;
        } else {
            modalBody.innerHTML = `<div class="alert alert-danger">${res.message}</div>`;
        }
    })
    .catch(err => {
        console.error(err);
        modalBody.innerHTML = `<div class="alert alert-danger">Gagal memuat detail pembayaran.</div>`;
    });
}
</script>
