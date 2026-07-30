<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan_Penjualan_<?= date('Y-m-d'); ?></title>
    <style>
        @page {
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333333;
            font-size: 11px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }
        /* Header styling */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border-bottom: 3px solid #F48FB1;
            padding-bottom: 10px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .brand-name {
            font-size: 22px;
            font-weight: bold;
            color: #D81B60;
            margin: 0 0 3px 0;
        }
        .store-info {
            font-size: 10px;
            color: #555555;
        }
        .report-title-box {
            text-align: right;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            color: #4E342E;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }
        .meta-info {
            font-size: 10px;
            color: #666666;
        }

        /* Ringkasan Cards */
        .summary-box {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px;
            margin-bottom: 15px;
        }
        .summary-card {
            background-color: #FCE4EC;
            border: 1px solid #F8BBD0;
            border-radius: 6px;
            padding: 8px 12px;
            text-align: center;
        }
        .summary-card-title {
            font-size: 9px;
            font-weight: bold;
            color: #C2185B;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .summary-card-value {
            font-size: 13px;
            font-weight: bold;
            color: #333333;
        }

        /* Transaction Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th {
            background-color: #F8BBD0;
            color: #880E4F;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            padding: 7px 6px;
            border: 1px solid #F48FB1;
            text-align: left;
        }
        .data-table td {
            padding: 6px 6px;
            border: 1px solid #E0E0E0;
            font-size: 10px;
        }
        .data-table tr:nth-child(even) {
            background-color: #FAFAFA;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        
        .badge-success { color: #2E7D32; font-weight: bold; }
        .badge-warning { color: #E65100; font-weight: bold; }
        .badge-danger  { color: #C62828; font-weight: bold; }

        /* Signature & Footer */
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .signature-box {
            text-align: right;
            font-size: 11px;
        }

        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width: 60%;">
                <div class="brand-name">🔥 Ayam Geprek Maseko</div>
                <div class="store-info">
                    <strong>Alamat:</strong> Jl. Raya Serang No.Km.18 No.02, Bojong, Kec. Cikupa, Tangerang, Banten 15710<br>
                    <strong>Jam Operasional:</strong> Senin – Minggu (09.00 – 21.00 WIB) | <strong>Email:</strong> admin@ayamgeprekmaseko.com
                </div>
            </td>
            <td class="report-title-box" style="width: 40%;">
                <div class="report-title">Laporan Penjualan</div>
                <div class="meta-info">
                    <strong>Periode:</strong> <?= date('d/m/Y', strtotime($start_date)); ?> s/d <?= date('d/m/Y', strtotime($end_date)); ?><br>
                    <strong>Tanggal Cetak:</strong> <?= $tgl_cetak; ?><br>
                    <strong>Dicetak Oleh:</strong> <?= htmlspecialchars($nama_admin); ?>
                </div>
            </td>
        </tr>
    </table>

    <!-- Ringkasan Stat Cards -->
    <table class="summary-box">
        <tr>
            <td class="summary-card" style="width: 16%;">
                <div class="summary-card-title">Total Pendapatan</div>
                <div class="summary-card-value">Rp <?= number_format($stats['total_pendapatan'], 0, ',', '.'); ?></div>
            </td>
            <td class="summary-card" style="width: 16%;">
                <div class="summary-card-title">Total Pesanan</div>
                <div class="summary-card-value"><?= number_format($stats['total_pesanan'], 0, ',', '.'); ?></div>
            </td>
            <td class="summary-card" style="width: 16%;">
                <div class="summary-card-title">Total Customer</div>
                <div class="summary-card-value"><?= number_format($stats['total_customer'], 0, ',', '.'); ?></div>
            </td>
            <td class="summary-card" style="width: 16%;">
                <div class="summary-card-title">Produk Terlaris</div>
                <div class="summary-card-value" style="font-size:11px;"><?= htmlspecialchars($stats['produk_terlaris_name']); ?></div>
            </td>
            <td class="summary-card" style="width: 16%;">
                <div class="summary-card-title">Pendapatan Catering</div>
                <div class="summary-card-value">Rp <?= number_format($stats['pendapatan_catering'], 0, ',', '.'); ?></div>
            </td>
            <td class="summary-card" style="width: 16%;">
                <div class="summary-card-title">Total Review</div>
                <div class="summary-card-value"><?= number_format($stats['total_review'], 0, ',', '.'); ?></div>
            </td>
        </tr>
    </table>

    <!-- Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 90px;">No Pesanan</th>
                <th style="width: 120px;">Customer</th>
                <th>Produk Kuliner</th>
                <th class="text-center" style="width: 40px;">Qty</th>
                <th class="text-end" style="width: 90px;">Total Pembayaran</th>
                <th style="width: 90px;">Metode</th>
                <th class="text-center" style="width: 90px;">Status</th>
                <th class="text-center" style="width: 100px;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($transactions)): $no=1; foreach($transactions as $t): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="fw-bold"><?= $t['no_pesanan']; ?></td>
                    <td><?= htmlspecialchars($t['nama_customer']); ?></td>
                    <td><?= htmlspecialchars($t['produk']); ?></td>
                    <td class="text-center"><?= $t['qty']; ?></td>
                    <td class="text-end fw-bold">Rp <?= number_format($t['total_harga'], 0, ',', '.'); ?></td>
                    <td><?= htmlspecialchars($t['metode_pembayaran']); ?></td>
                    <td class="text-center">
                        <?php if($t['status_pesanan'] == 'Selesai' || $t['status_pesanan'] == 'Pesanan Selesai'): ?>
                            <span class="badge-success">Selesai</span>
                        <?php elseif($t['status_pesanan'] == 'Dibatalkan'): ?>
                            <span class="badge-danger">Dibatalkan</span>
                        <?php else: ?>
                            <span class="badge-warning"><?= htmlspecialchars($t['status_pesanan']); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center"><?= date('d/m/Y H:i', strtotime($t['tgl_pesan'])); ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px;">Belum ada transaksi pada periode ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Footer Signature -->
    <table class="footer-table">
        <tr>
            <td style="width: 60%; vertical-align: top;">
                <div style="font-size: 10px; color: #666666;">
                    <strong>Catatan:</strong> Laporan ini dicetak secara otomatis dari sistem Ayam Geprek Maseko pada <?= $tgl_cetak; ?>.<br>
                    Pesanan dibatalkan tidak dihitung ke dalam total pendapatan bersih.
                </div>
            </td>
            <td class="signature-box" style="width: 40%;">
                Tangerang, <?= date('d M Y'); ?><br>
                <strong>Admin Ayam Geprek Maseko</strong><br><br><br><br>
                <u>( <?= htmlspecialchars($nama_admin); ?> )</u>
            </td>
        </tr>
    </table>

</body>
</html>
