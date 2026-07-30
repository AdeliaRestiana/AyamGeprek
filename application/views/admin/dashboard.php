<h3 class="fw-bold mb-4">Dashboard</h3>

<!-- Row 1: Main Stats -->
<div class="row mb-4">
    <!-- Total Produk -->
    <div class="col-md-3 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-primary shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Produk</p>
                    <h3 class="fw-bold mb-0" id="dash_total_produk"><?= $total_produk; ?></h3>
                </div>
                <div class="fs-1 text-primary opacity-50"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>
    <!-- Total Customer -->
    <div class="col-md-3 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-info shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Customer</p>
                    <h3 class="fw-bold mb-0" id="dash_total_customer"><?= $total_customer; ?></h3>
                </div>
                <div class="fs-1 text-info opacity-50"><i class="bi bi-people"></i></div>
            </div>
        </div>
    </div>
    <!-- Total Pesanan -->
    <div class="col-md-3 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-secondary shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Pesanan</p>
                    <h3 class="fw-bold mb-0" id="dash_total_pesanan"><?= isset($total_pesanan) ? $total_pesanan : 0; ?></h3>
                </div>
                <div class="fs-1 text-secondary opacity-50"><i class="bi bi-receipt"></i></div>
            </div>
        </div>
    </div>
    <!-- Pendapatan Hari Ini -->
    <div class="col-md-3 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-success shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Pendapatan Hari Ini</p>
                    <h3 class="fw-bold mb-0" id="dash_pendapatan_hari_ini">Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.'); ?></h3>
                </div>
                <div class="fs-1 text-success opacity-50"><i class="bi bi-wallet2"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Secondary Stats -->
<div class="row mb-4">
    <!-- Pendapatan Bulanan -->
    <div class="col-md-3 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-success shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Pendapatan Bulanan</p>
                    <h4 class="fw-bold mb-0" id="dash_pendapatan_bulanan">Rp <?= number_format(isset($pendapatan_bulanan) ? $pendapatan_bulanan : 0, 0, ',', '.'); ?></h4>
                </div>
                <div class="fs-2 text-success opacity-50"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
    <!-- Pesanan Diproses -->
    <div class="col-md-3 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-warning shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Pesanan Diproses</p>
                    <h4 class="fw-bold mb-0" id="dash_pesanan_diproses"><?= $pesanan_diproses; ?> Pesanan</h4>
                </div>
                <div class="fs-2 text-warning opacity-50"><i class="bi bi-arrow-repeat"></i></div>
            </div>
        </div>
    </div>
    <!-- Pesanan Terjadwal -->
    <div class="col-md-3 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-info shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Pesanan Terjadwal</p>
                    <h4 class="fw-bold mb-0" id="dash_pesanan_terjadwal"><?= isset($pesanan_terjadwal) ? $pesanan_terjadwal : 0; ?> Pesanan</h4>
                </div>
                <div class="fs-2 text-info opacity-50"><i class="bi bi-clock-history"></i></div>
            </div>
        </div>
    </div>
    <!-- Pesanan Selesai -->
    <div class="col-md-3 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-primary shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Pesanan Selesai</p>
                    <h4 class="fw-bold mb-0" id="dash_pesanan_selesai"><?= $pesanan_selesai; ?> Pesanan</h4>
                </div>
                <div class="fs-2 text-primary opacity-50"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Inventory Realtime Stats -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-primary shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Inventori</p>
                    <h4 class="fw-bold mb-0" id="dash_total_inventori"><?= isset($total_inventori) ? $total_inventori : 0; ?> Item</h4>
                </div>
                <div class="fs-2 text-primary opacity-50"><i class="bi bi-boxes"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-success shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Nilai Inventori</p>
                    <h4 class="fw-bold mb-0 text-success" id="dash_total_nilai_inventori"><?= isset($total_nilai_inventori_formatted) ? $total_nilai_inventori_formatted : 'Rp 0'; ?></h4>
                </div>
                <div class="fs-2 text-success opacity-50"><i class="bi bi-currency-dollar"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-info shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Stok Barang</p>
                    <h4 class="fw-bold mb-0" id="dash_total_barang"><?= isset($total_barang) ? number_format($total_barang) : 0; ?> Pcs</h4>
                </div>
                <div class="fs-2 text-info opacity-50"><i class="bi bi-archive"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-warning shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Barang Hampir Habis</p>
                    <h4 class="fw-bold mb-0 text-warning" id="dash_barang_hampir_habis"><?= isset($barang_hampir_habis) ? $barang_hampir_habis : 0; ?> Item</h4>
                </div>
                <div class="fs-2 text-warning opacity-50"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-danger shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Barang Habis</p>
                    <h4 class="fw-bold mb-0 text-danger" id="dash_barang_habis"><?= isset($barang_habis) ? $barang_habis : 0; ?> Item</h4>
                </div>
                <div class="fs-2 text-danger opacity-50"><i class="bi bi-x-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Row 4: Product & Category Rankings -->
<div class="row mb-4">
    <!-- Menu Terlaris -->
    <div class="col-md-6 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-danger shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Produk Terlaris</p>
                    <h4 class="fw-bold mb-0" id="dash_menu_terlaris" style="font-size: 1.1rem;"><?= $menu_terlaris; ?></h4>
                </div>
                <div class="fs-2 text-danger opacity-50"><i class="bi bi-fire"></i></div>
            </div>
        </div>
    </div>
    <!-- Kategori Terlaris -->
    <div class="col-md-6 mb-3">
        <div class="card card-custom p-3 border-start border-4 border-warning shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: 0.8rem;">Kategori Terlaris</p>
                    <h4 class="fw-bold mb-0" id="dash_kategori_terlaris" style="font-size: 1.1rem;"><?= isset($kategori_terlaris) ? $kategori_terlaris : 'Belum ada data'; ?></h4>
                </div>
                <div class="fs-2 text-warning opacity-50"><i class="bi bi-tags-fill"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Row 5: Charts -->
<div class="row">
    <!-- Grafik Penjualan 7 Hari -->
    <div class="col-md-8 mb-4">
        <div class="card card-custom p-4">
            <h5 class="fw-bold mb-4">Grafik Penjualan 7 Hari Terakhir</h5>
            <div style="height: 300px; position: relative;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
    <!-- Grafik Kategori Terlaris -->
    <div class="col-md-4 mb-4">
        <div class="card card-custom p-4">
            <h5 class="fw-bold mb-4">Kategori Terlaris</h5>
            <div style="height: 300px; position: relative;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let salesChartInstance = null;
    let categoryChartInstance = null;

    // 1. Initial Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesData = <?= json_encode($revenue_chart); ?>;
    
    salesChartInstance = new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: salesData.map(item => item.tanggal),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: salesData.map(item => item.total),
                borderColor: '#F8B6C8',
                backgroundColor: 'rgba(248, 182, 200, 0.2)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // 2. Initial Category Chart
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    const catData = <?= json_encode($category_chart); ?>;
    
    categoryChartInstance = new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: catData.length > 0 ? catData.map(item => item.nama_kategori) : ['Belum ada data'],
            datasets: [{
                data: catData.length > 0 ? catData.map(item => item.total_qty) : [0],
                backgroundColor: [
                    '#F8B6C8', '#B6E3F8', '#F8E9B6', '#B6F8CF', '#E1B6F8', '#F8C8B6', '#D1F8B6'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12 }
                }
            }
        }
    });

    // 3. Real-time Refresh Function
    function refreshDashboardData() {
        $.ajax({
            url: "<?= base_url('admin/dashboard_realtime_ajax'); ?>",
            type: "GET",
            dataType: "JSON",
            success: function(res) {
                if (res.status === 'success') {
                    const data = res.data;
                    $('#dash_total_produk').text(data.total_produk);
                    $('#dash_total_customer').text(data.total_customer);
                    if (data.total_pesanan !== undefined) $('#dash_total_pesanan').text(data.total_pesanan);
                    $('#dash_pesanan_hari_ini').text(data.pesanan_hari_ini);
                    $('#dash_pendapatan_hari_ini').text(data.pendapatan_hari_ini_formatted);
                    if (data.pendapatan_bulanan_formatted !== undefined) $('#dash_pendapatan_bulanan').text(data.pendapatan_bulanan_formatted);
                    $('#dash_pesanan_diproses').text(data.pesanan_diproses + ' Pesanan');
                    if (data.pesanan_terjadwal !== undefined) $('#dash_pesanan_terjadwal').text(data.pesanan_terjadwal + ' Pesanan');
                    $('#dash_pesanan_selesai').text(data.pesanan_selesai + ' Pesanan');
                    $('#dash_menu_terlaris').text(data.menu_terlaris);
                    if (data.kategori_terlaris !== undefined) $('#dash_kategori_terlaris').text(data.kategori_terlaris);

                    // Inventory Stats Updates
                    if (data.total_inventori !== undefined) $('#dash_total_inventori').text(data.total_inventori + ' Item');
                    if (data.total_nilai_inventori_formatted !== undefined) $('#dash_total_nilai_inventori').text(data.total_nilai_inventori_formatted);
                    if (data.total_barang !== undefined) $('#dash_total_barang').text(data.total_barang.toLocaleString('id-ID') + ' Pcs');
                    if (data.barang_hampir_habis !== undefined) $('#dash_barang_hampir_habis').text(data.barang_hampir_habis + ' Item');
                    if (data.barang_habis !== undefined) $('#dash_barang_habis').text(data.barang_habis + ' Item');

                    // Update Sales Chart
                    if (salesChartInstance && data.revenue_chart) {
                        salesChartInstance.data.labels = data.revenue_chart.map(item => item.tanggal);
                        salesChartInstance.data.datasets[0].data = data.revenue_chart.map(item => item.total);
                        salesChartInstance.update('none');
                    }

                    // Update Category Chart
                    if (categoryChartInstance && data.category_chart) {
                        if (data.category_chart.length > 0) {
                            categoryChartInstance.data.labels = data.category_chart.map(item => item.nama_kategori);
                            categoryChartInstance.data.datasets[0].data = data.category_chart.map(item => item.total_qty);
                        } else {
                            categoryChartInstance.data.labels = ['Belum ada data'];
                            categoryChartInstance.data.datasets[0].data = [0];
                        }
                        categoryChartInstance.update('none');
                    }
                }
            }
        });
    }

    // Auto-refresh every 5 seconds
    setInterval(refreshDashboardData, 5000);
});
</script>
