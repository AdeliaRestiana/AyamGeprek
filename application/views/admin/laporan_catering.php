<div class="container-fluid p-4">

    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-bar-graph text-danger me-2"></i>Laporan Pemesanan Catering</h3>
            <p class="text-muted small mb-0">Filter laporan harian, bulanan, atau tahunan dan export laporan catering.</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print();" class="btn btn-outline-secondary rounded-pill px-3 fw-bold">
                <i class="bi bi-printer me-1"></i> Cetak / PDF
            </button>
            <button onclick="exportToExcel();" class="btn btn-success rounded-pill px-3 fw-bold">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </button>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
        <form action="<?= base_url('admin/laporan_catering'); ?>" method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold small">Tipe Periode Laporan</label>
                <select name="tipe" id="selectTipeLaporan" class="form-select rounded-3">
                    <option value="harian" <?= $tipe == 'harian' ? 'selected' : ''; ?>>Laporan Harian</option>
                    <option value="bulanan" <?= $tipe == 'bulanan' ? 'selected' : ''; ?>>Laporan Bulanan</option>
                    <option value="tahunan" <?= $tipe == 'tahunan' ? 'selected' : ''; ?>>Laporan Tahunan</option>
                    <option value="semua" <?= $tipe == 'semua' ? 'selected' : ''; ?>>Semua Periode</option>
                </select>
            </div>

            <div class="col-md-3" id="groupTgl" style="<?= $tipe != 'harian' ? 'display:none;' : ''; ?>">
                <label class="form-label fw-bold small">Pilih Tanggal</label>
                <input type="date" name="tgl" class="form-control rounded-3" value="<?= $tgl; ?>">
            </div>

            <div class="col-md-3" id="groupBulan" style="<?= ($tipe != 'bulanan' && $tipe != 'harian') ? 'display:none;' : ''; ?>">
                <label class="form-label fw-bold small">Pilih Bulan</label>
                <select name="bulan" class="form-select rounded-3">
                    <?php 
                        $months = [
                            '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
                            '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
                            '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
                        ];
                        foreach($months as $k => $v):
                    ?>
                        <option value="<?= $k; ?>" <?= $bulan == $k ? 'selected' : ''; ?>><?= $v; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3" id="groupTahun" style="<?= $tipe == 'semua' ? 'display:none;' : ''; ?>">
                <label class="form-label fw-bold small">Pilih Tahun</label>
                <select name="tahun" class="form-select rounded-3">
                    <?php for($y=date('Y'); $y>=2023; $y--): ?>
                        <option value="<?= $y; ?>" <?= $tahun == $y ? 'selected' : ''; ?>><?= $y; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary-custom rounded-pill w-100 fw-bold">
                    <i class="bi bi-filter me-1"></i> Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- Table Laporan Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tableLaporanCatering">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">No. Catering</th>
                            <th class="py-3">Customer</th>
                            <th class="py-3">Paket</th>
                            <th class="py-3 text-center">Porsi</th>
                            <th class="py-3">Total Harga</th>
                            <th class="py-3">Tanggal Acara</th>
                            <th class="py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $grand_total = 0;
                            $total_porsi = 0;
                            if(!empty($laporan)): 
                                foreach($laporan as $row): 
                                    if ($row->status == 'Selesai') {
                                        $grand_total += (int)$row->total_harga;
                                    }
                                    $total_porsi += (int)$row->jumlah_porsi;
                        ?>
                            <tr>
                                <td class="px-4 fw-bold text-dark"><?= htmlspecialchars($row->no_catering ?: ('CAT-' . $row->id_catering)); ?></td>
                                <td>
                                    <strong class="text-dark d-block"><?= htmlspecialchars($row->nama_pemesan); ?></strong>
                                    <small class="text-muted"><?= htmlspecialchars($row->no_telp); ?></small>
                                </td>
                                <td><?= htmlspecialchars($row->nama_paket); ?></td>
                                <td class="text-center fw-bold"><?= (int)$row->jumlah_porsi; ?></td>
                                <td class="fw-bold text-primary-custom">Rp <?= number_format($row->total_harga, 0, ',', '.'); ?></td>
                                <td><?= date('d/m/Y', strtotime($row->tgl_acara)); ?></td>
                                <td class="text-center">
                                    <span class="badge bg-secondary rounded-pill px-3 py-1"><?= $row->status; ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                            <tr class="table-light fw-bold">
                                <td colspan="3" class="px-4 text-end fs-6">TOTAL RANGKUMAN (Selesai):</td>
                                <td class="text-center text-dark fs-6"><?= $total_porsi; ?> Porsi</td>
                                <td colspan="3" class="text-primary-custom fs-5">Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    Tidak ada data laporan catering untuk periode ini.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectTipe = document.getElementById('selectTipeLaporan');
    const groupTgl   = document.getElementById('groupTgl');
    const groupBulan = document.getElementById('groupBulan');
    const groupTahun = document.getElementById('groupTahun');

    selectTipe.addEventListener('change', function() {
        const val = this.value;
        groupTgl.style.display   = (val === 'harian') ? 'block' : 'none';
        groupBulan.style.display = (val === 'bulanan' || val === 'harian') ? 'block' : 'none';
        groupTahun.style.display = (val !== 'semua') ? 'block' : 'none';
    });
});

function exportToExcel() {
    const table = document.getElementById("tableLaporanCatering");
    let html = table.outerHTML;
    let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
    let link = document.createElement("a");
    link.download = "Laporan_Catering_Maseko.xls";
    link.href = url;
    link.click();
}
</script>
