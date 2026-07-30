<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-primary-custom fw-bold mb-0">Statistik Menu Favorit</h3>
    </div>

    <div class="row">
        <!-- Total Favorit Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow-sm h-100 py-2 border-0" style="border-radius: 15px; border-left: 5px solid #F48FB1 !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #F48FB1;">Total Favorit Tersimpan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_favorit; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-heart-fill fa-2x text-gray-300" style="font-size: 2rem; color: #F48FB1;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Bar Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 15px;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white border-bottom-0" style="border-radius: 15px 15px 0 0;">
                    <h6 class="m-0 font-weight-bold" style="color: #F48FB1;">Top 10 Menu Paling Difavoritkan</h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar" style="height: 350px;">
                        <canvas id="favoritBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- List Data -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 15px;">
                <div class="card-header py-3 bg-white border-bottom-0" style="border-radius: 15px 15px 0 0;">
                    <h6 class="m-0 font-weight-bold" style="color: #F48FB1;">Detail Data Favorit</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush" style="border-radius: 0 0 15px 15px;">
                        <?php if(empty($favorit_stats)): ?>
                            <li class="list-group-item text-center text-muted">Belum ada data favorit.</li>
                        <?php else: ?>
                            <?php foreach($favorit_stats as $fs): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= $fs->nama_produk; ?>
                                    <span class="badge rounded-pill" style="background-color: #F48FB1;"><?= $fs->total_favorit; ?> <i class="bi bi-heart-fill small"></i></span>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var ctx = document.getElementById("favoritBarChart");
    if(ctx) {
        var chartData = {
            labels: [
                <?php foreach($favorit_stats as $fs) { echo "'" . addslashes($fs->nama_produk) . "', "; } ?>
            ],
            datasets: [{
                label: "Jumlah Favorit",
                backgroundColor: "#F48FB1",
                hoverBackgroundColor: "#e07799",
                borderColor: "#F48FB1",
                data: [
                    <?php foreach($favorit_stats as $fs) { echo $fs->total_favorit . ", "; } ?>
                ],
            }]
        };

        new Chart(ctx, {
            type: 'bar',
            data: chartData,
            options: {
                maintainAspectRatio: false,
                layout: {
                    padding: { left: 10, right: 25, top: 25, bottom: 0 }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
});
</script>
