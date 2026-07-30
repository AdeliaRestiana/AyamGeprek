<div class="container-fluid p-4">

    <!-- Header Section -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-bar-graph-fill text-primary-custom me-2"></i>Laporan Penjualan & Performa Resto</h3>
            <p class="text-muted small mb-0">Pantau pergerakan transaksi, omset bersih, grafik statistik, dan ekspor laporan secara real-time.</p>
        </div>

        <!-- Action Buttons (Export PDF, Excel, Print) -->
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('admin/export_pdf_laporan?preset=' . $preset . '&start_date=' . $start_date . '&end_date=' . $end_date); ?>" id="btnExportPdf" class="btn btn-danger rounded-pill fw-bold px-3 shadow-sm" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
            <a href="<?= base_url('admin/export_excel_laporan?preset=' . $preset . '&start_date=' . $start_date . '&end_date=' . $end_date); ?>" id="btnExportExcel" class="btn btn-success rounded-pill fw-bold px-3 shadow-sm" target="_blank">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
            </a>
            <a href="<?= base_url('admin/print_laporan?preset=' . $preset . '&start_date=' . $start_date . '&end_date=' . $end_date); ?>" id="btnPrintLaporan" class="btn btn-secondary rounded-pill fw-bold px-3 shadow-sm" target="_blank">
                <i class="bi bi-printer-fill me-1"></i> Print
            </a>
        </div>
    </div>

    <!-- Filter Control Card -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
        <div class="row g-3 align-items-center">
            <div class="col-md-7">
                <label class="form-label fw-bold small text-muted mb-2">Filter Rentang Waktu</label>
                <div class="d-flex flex-wrap gap-2" id="filterPresets">
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-preset-btn <?= $preset == 'hari_ini' ? 'active btn-primary-custom text-white' : ''; ?>" data-preset="hari_ini">Hari Ini</button>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-preset-btn <?= $preset == 'kemarin' ? 'active btn-primary-custom text-white' : ''; ?>" data-preset="kemarin">Kemarin</button>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-preset-btn <?= $preset == 'minggu_ini' ? 'active btn-primary-custom text-white' : ''; ?>" data-preset="minggu_ini">Minggu Ini</button>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-preset-btn <?= $preset == 'bulan_ini' ? 'active btn-primary-custom text-white' : ''; ?>" data-preset="bulan_ini">Bulan Ini</button>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-preset-btn <?= $preset == 'tahun_ini' ? 'active btn-primary-custom text-white' : ''; ?>" data-preset="tahun_ini">Tahun Ini</button>
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-preset-btn <?= $preset == 'custom' ? 'active btn-dark text-white' : ''; ?>" data-preset="custom">Custom Tanggal</button>
                </div>
            </div>

            <div class="col-md-5" id="customDateContainer" style="<?= $preset == 'custom' ? '' : 'display:none;'; ?>">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label fw-bold small text-muted mb-1">Mulai Tanggal</label>
                        <input type="date" id="startDateInput" class="form-control form-control-sm rounded-3" value="<?= $start_date; ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small text-muted mb-1">Sampai Tanggal</label>
                        <input type="date" id="endDateInput" class="form-control form-control-sm rounded-3" value="<?= $end_date; ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Cards Section (11 Metrics) -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Pendapatan Selesai -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-success-subtle text-success-emphasis h-100">
                <small class="fw-bold d-block mb-1"><i class="bi bi-wallet2 me-1"></i>Total Pendapatan Selesai</small>
                <h3 class="fw-extrabold mb-0" id="statTotalPendapatan">Rp <?= number_format($stats['total_pendapatan'], 0, ',', '.'); ?></h3>
                <small class="text-muted" style="font-size:0.75rem;">Omset bersih pesanan selesai</small>
            </div>
        </div>

        <!-- 2. Total Penjualan -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-primary-subtle text-primary-emphasis h-100">
                <small class="fw-bold d-block mb-1"><i class="bi bi-cart-check-fill me-1"></i>Total Penjualan</small>
                <h3 class="fw-extrabold mb-0" id="statTotalPenjualan">Rp <?= number_format($stats['total_penjualan'], 0, ',', '.'); ?></h3>
                <small class="text-muted" style="font-size:0.75rem;">Omset kotor pesanan aktif</small>
            </div>
        </div>

        <!-- 3. Total Pesanan -->
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-dark h-100">
                <small class="text-muted fw-bold d-block mb-1">Total Pesanan</small>
                <h3 class="fw-extrabold text-dark mb-0" id="statTotalPesanan"><?= number_format($stats['total_pesanan'], 0, ',', '.'); ?></h3>
            </div>
        </div>

        <!-- 4. Total Customer -->
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-dark h-100">
                <small class="text-muted fw-bold d-block mb-1">Total Customer</small>
                <h3 class="fw-extrabold text-dark mb-0" id="statTotalCustomer"><?= number_format($stats['total_customer'], 0, ',', '.'); ?></h3>
            </div>
        </div>

        <!-- 5. Produk Terlaris -->
        <div class="col-md-2 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-warning-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1">🔥 Produk Terlaris</small>
                <strong class="text-dark d-block small text-truncate" id="statProdukTerlarisName" title="<?= htmlspecialchars($stats['produk_terlaris_name']); ?>"><?= htmlspecialchars($stats['produk_terlaris_name']); ?></strong>
                <small class="fw-bold text-muted" id="statProdukTerlarisQty"><?= $stats['produk_terlaris_qty']; ?> Porsi Terjual</small>
            </div>
        </div>
    </div>

    <!-- Sub Stats Cards Row -->
    <div class="row g-3 mb-4">
        <!-- 6. Catering Info -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-info-subtle text-dark h-100">
                <small class="fw-bold d-block mb-1"><i class="bi bi-box-seam-fill me-1"></i>Pendapatan Catering</small>
                <h4 class="fw-bold text-info-emphasis mb-0" id="statPendapatanCatering">Rp <?= number_format($stats['pendapatan_catering'], 0, ',', '.'); ?></h4>
                <small class="text-muted" id="statTotalCatering"><?= $stats['total_catering']; ?> Acara Catering</small>
            </div>
        </div>

        <!-- 7. Total Review -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-dark h-100">
                <small class="text-muted fw-bold d-block mb-1"><i class="bi bi-star-fill text-warning me-1"></i>Total Review</small>
                <h4 class="fw-bold text-dark mb-0" id="statTotalReview"><?= number_format($stats['total_review'], 0, ',', '.'); ?></h4>
                <small class="text-muted">Ulasan Masuk</small>
            </div>
        </div>

        <!-- 8. Transaksi Berhasil -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-success bg-opacity-10 text-success h-100">
                <small class="fw-bold d-block mb-1"><i class="bi bi-check-circle-fill me-1"></i>Transaksi Berhasil</small>
                <h4 class="fw-bold text-success mb-0" id="statTransaksiBerhasil"><?= number_format($stats['transaksi_berhasil'], 0, ',', '.'); ?></h4>
                <small class="text-muted">Selesai</small>
            </div>
        </div>

        <!-- 9. Transaksi Dibatalkan -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-danger bg-opacity-10 text-danger h-100">
                <small class="fw-bold d-block mb-1"><i class="bi bi-x-circle-fill me-1"></i>Transaksi Dibatalkan</small>
                <h4 class="fw-bold text-danger mb-0" id="statTransaksiDibatalkan"><?= number_format($stats['transaksi_dibatalkan'], 0, ',', '.'); ?></h4>
                <small class="text-muted">Dibatalkan</small>
            </div>
        </div>
    </div>

    <!-- Charts Section (Chart.js) -->
    <div class="row g-4 mb-4">
        <!-- Sales & Revenue Trend Chart -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-graph-up-arrow me-2 text-primary-custom"></i>Grafik Tren Penjualan & Pendapatan</h5>
                <div style="position: relative; height: 320px;">
                    <canvas id="chartSalesTrend"></canvas>
                </div>
            </div>
        </div>

        <!-- Categories Distribution Pie Chart -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-pie-chart-fill me-2 text-warning"></i>Kategori Terlaris</h5>
                <div style="position: relative; height: 320px;" class="d-flex justify-content-center align-items-center">
                    <canvas id="chartCategories"></canvas>
                </div>
            </div>
        </div>

        <!-- Top 5 Products Bar Chart -->
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-bar-chart-line-fill me-2 text-success"></i>5 Produk Paling Laris</h5>
                <div style="position: relative; height: 260px;">
                    <canvas id="chartTopProducts"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- DataTables Transactions Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
        <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Rincian Transaksi Penjualan</h5>
            <small class="text-muted" id="tableDateSubtitle">Periode: <?= date('d/m/Y', strtotime($start_date)); ?> - <?= date('d/m/Y', strtotime($end_date)); ?></small>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle w-100" id="tableLaporanPenjualan">
                    <thead class="bg-light">
                        <tr>
                            <th>No Pesanan</th>
                            <th>Customer</th>
                            <th>Produk Kuliner</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Total Harga</th>
                            <th>Metode Bayar</th>
                            <th class="text-center">Status Pembayaran</th>
                            <th class="text-center">Status Pesanan</th>
                            <th class="text-center">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody id="tableLaporanTbody">
                        <?php if(!empty($transactions)): foreach($transactions as $t): ?>
                            <tr>
                                <td><strong class="text-dark"><?= $t['no_pesanan']; ?></strong></td>
                                <td>
                                    <strong class="text-dark small d-block"><?= htmlspecialchars($t['nama_customer']); ?></strong>
                                    <small class="text-muted"><?= htmlspecialchars($t['no_telp']); ?></small>
                                </td>
                                <td><span class="small text-dark"><?= htmlspecialchars($t['produk']); ?></span></td>
                                <td class="text-center fw-bold"><?= $t['qty']; ?></td>
                                <td class="text-end fw-bold text-primary-custom"><?= $t['total_harga_fmt']; ?></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($t['metode_pembayaran']); ?></span></td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1"><?= htmlspecialchars($t['status_pembayaran']); ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if($t['status_pesanan'] == 'Selesai' || $t['status_pesanan'] == 'Pesanan Selesai'): ?>
                                        <span class="badge bg-success rounded-pill px-3 py-1">Selesai</span>
                                    <?php elseif($t['status_pesanan'] == 'Dibatalkan'): ?>
                                        <span class="badge bg-danger rounded-pill px-3 py-1">Dibatalkan</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1"><?= htmlspecialchars($t['status_pesanan']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><small class="text-muted"><?= $t['tgl_pesan_fmt']; ?></small></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">Belum ada transaksi pada rentang waktu ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Initial Data Injection
let curPreset    = '<?= $preset; ?>';
let curStartDate = '<?= $start_date; ?>';
let curEndDate   = '<?= $end_date; ?>';

let salesTrendChartInstance = null;
let categoriesChartInstance = null;
let topProductsChartInstance = null;
let dataTableInstance        = null;

document.addEventListener('DOMContentLoaded', function() {
    // Init DataTables
    if (typeof $.fn.DataTable !== 'undefined') {
        dataTableInstance = $('#tableLaporanPenjualan').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json' },
            order: [[8, 'desc']]
        });
    }

    // Init Charts
    initCharts(
        <?= json_encode($sales_chart); ?>,
        <?= json_encode($top_prod); ?>,
        <?= json_encode($top_cat); ?>
    );

    // Event Handlers for Filter Presets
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

    // Custom Date Change Listeners
    document.getElementById('startDateInput').addEventListener('change', function() {
        if (curPreset === 'custom') triggerFilterAjax();
    });
    document.getElementById('endDateInput').addEventListener('change', function() {
        if (curPreset === 'custom') triggerFilterAjax();
    });
});

function updateExportUrls() {
    const basePdf   = '<?= base_url("admin/export_pdf_laporan"); ?>';
    const baseExcel = '<?= base_url("admin/export_excel_laporan"); ?>';
    const basePrint = '<?= base_url("admin/print_laporan"); ?>';

    const params = `?preset=${curPreset}&start_date=${curStartDate}&end_date=${curEndDate}`;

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

    fetch('<?= base_url("admin/laporan_filter_ajax"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (res.status === 'success') {
            const stats = res.stats;
            curStartDate = res.range.start_date;
            curEndDate   = res.range.end_date;

            // 1. Update Stat Cards
            document.getElementById('statTotalPendapatan').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(stats.total_pendapatan);
            document.getElementById('statTotalPenjualan').textContent  = 'Rp ' + new Intl.NumberFormat('id-ID').format(stats.total_penjualan);
            document.getElementById('statTotalPesanan').textContent   = new Intl.NumberFormat('id-ID').format(stats.total_pesanan);
            document.getElementById('statTotalCustomer').textContent  = new Intl.NumberFormat('id-ID').format(stats.total_customer);
            document.getElementById('statProdukTerlarisName').textContent = stats.produk_terlaris_name;
            document.getElementById('statProdukTerlarisQty').textContent  = stats.produk_terlaris_qty + ' Porsi Terjual';
            document.getElementById('statPendapatanCatering').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(stats.pendapatan_catering);
            document.getElementById('statTotalCatering').textContent   = stats.total_catering + ' Acara Catering';
            document.getElementById('statTotalReview').textContent     = new Intl.NumberFormat('id-ID').format(stats.total_review);
            document.getElementById('statTransaksiBerhasil').textContent   = new Intl.NumberFormat('id-ID').format(stats.transaksi_berhasil);
            document.getElementById('statTransaksiDibatalkan').textContent = new Intl.NumberFormat('id-ID').format(stats.transaksi_dibatalkan);

            // 2. Update Charts
            initCharts(res.sales_chart, res.top_prod, res.top_cat);

            // 3. Update DataTables Table
            if (dataTableInstance) {
                dataTableInstance.clear();
                if (res.transactions.length > 0) {
                    res.transactions.forEach(t => {
                        let stBadge = '';
                        if (t.status_pesanan === 'Selesai' || t.status_pesanan === 'Pesanan Selesai') {
                            stBadge = '<span class="badge bg-success rounded-pill px-3 py-1">Selesai</span>';
                        } else if (t.status_pesanan === 'Dibatalkan') {
                            stBadge = '<span class="badge bg-danger rounded-pill px-3 py-1">Dibatalkan</span>';
                        } else {
                            stBadge = `<span class="badge bg-warning text-dark rounded-pill px-3 py-1">${t.status_pesanan}</span>`;
                        }

                        dataTableInstance.row.add([
                            `<strong class="text-dark">${t.no_pesanan}</strong>`,
                            `<strong class="text-dark small d-block">${t.nama_customer}</strong><small class="text-muted">${t.no_telp}</small>`,
                            `<span class="small text-dark">${t.produk}</span>`,
                            `<div class="text-center fw-bold">${t.qty}</div>`,
                            `<div class="text-end fw-bold text-primary-custom">${t.total_harga_fmt}</div>`,
                            `<span class="badge bg-light text-dark border">${t.metode_pembayaran}</span>`,
                            `<div class="text-center"><span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">${t.status_pembayaran}</span></div>`,
                            `<div class="text-center">${stBadge}</div>`,
                            `<div class="text-center"><small class="text-muted">${t.tgl_pesan_fmt}</small></div>`
                        ]);
                    });
                }
                dataTableInstance.draw();
            }

            document.getElementById('tableDateSubtitle').textContent = `Periode: ${curStartDate} - ${curEndDate}`;
            updateExportUrls();
        }
    })
    .catch(err => {
        console.error('Filter AJAX Error:', err);
    });
}

function initCharts(salesData, topProdData, topCatData) {
    // 1. Sales Trend Chart
    const ctxTrend = document.getElementById('chartSalesTrend').getContext('2d');
    if (salesTrendChartInstance) salesTrendChartInstance.destroy();

    salesTrendChartInstance = new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: salesData.labels.length ? salesData.labels : ['Belum Ada Data'],
            datasets: [
                {
                    label: 'Pendapatan (Rp)',
                    data: salesData.omset_data.length ? salesData.omset_data : [0],
                    borderColor: '#F48FB1',
                    backgroundColor: 'rgba(244, 143, 177, 0.15)',
                    fill: true,
                    tension: 0.3,
                    yAxisID: 'y'
                },
                {
                    label: 'Jumlah Pesanan',
                    data: salesData.pesanan_data.length ? salesData.pesanan_data : [0],
                    borderColor: '#4E342E',
                    backgroundColor: '#4E342E',
                    type: 'bar',
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            scales: {
                y: { type: 'linear', display: true, position: 'left', title: { display: true, text: 'Pendapatan (Rp)' } },
                y1: { type: 'linear', display: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Jumlah Pesanan' } }
            }
        }
    });

    // 2. Categories Pie Chart
    const ctxCat = document.getElementById('chartCategories').getContext('2d');
    if (categoriesChartInstance) categoriesChartInstance.destroy();

    categoriesChartInstance = new Chart(ctxCat, {
        type: 'doughnut',
        data: {
            labels: topCatData.labels.length ? topCatData.labels : ['Belum Ada Data'],
            datasets: [{
                data: topCatData.data.length ? topCatData.data : [1],
                backgroundColor: ['#F48FB1', '#FFB74D', '#81C784', '#64B5F6', '#BA68C8', '#E0E0E0']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // 3. Top Products Bar Chart
    const ctxProd = document.getElementById('chartTopProducts').getContext('2d');
    if (topProductsChartInstance) topProductsChartInstance.destroy();

    topProductsChartInstance = new Chart(ctxProd, {
        type: 'bar',
        data: {
            labels: topProdData.labels.length ? topProdData.labels : ['Belum Ada Data'],
            datasets: [{
                label: 'Jumlah Porsi Terjual',
                data: topProdData.data.length ? topProdData.data : [0],
                backgroundColor: '#F48FB1',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
}
</script>
