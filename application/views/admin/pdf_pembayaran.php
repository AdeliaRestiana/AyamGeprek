<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan_Pembayaran_<?= date('Y-m-d'); ?></title>
    <style>
        @page { margin: 15mm 15mm 15mm 15mm; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333333; font-size: 11px; line-height: 1.4; margin: 0; padding: 0; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; border-bottom: 3px solid #F48FB1; padding-bottom: 10px; }
        .brand-name { font-size: 22px; font-weight: bold; color: #D81B60; margin: 0 0 3px 0; }
        .store-info { font-size: 10px; color: #555555; }
        .report-title-box { text-align: right; }
        .report-title { font-size: 16px; font-weight: bold; color: #4E342E; margin: 0 0 5px 0; text-transform: uppercase; }
        .meta-info { font-size: 10px; color: #666666; }

        .summary-box { width: 100%; border-collapse: separate; border-spacing: 8px; margin-bottom: 15px; }
        .summary-card { background-color: #FCE4EC; border: 1px solid #F8BBD0; border-radius: 6px; padding: 8px 12px; text-align: center; }
        .summary-card-title { font-size: 9px; font-weight: bold; color: #C2185B; text-transform: uppercase; margin-bottom: 3px; }
        .summary-card-value { font-size: 13px; font-weight: bold; color: #333333; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th { background-color: #F8BBD0; color: #880E4F; font-weight: bold; font-size: 10px; text-transform: uppercase; padding: 7px 6px; border: 1px solid #F48FB1; text-align: left; }
        .data-table td { padding: 6px 6px; border: 1px solid #E0E0E0; font-size: 10px; }
        .data-table tr:nth-child(even) { background-color: #FAFAFA; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }

        .footer-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .signature-box { text-align: right; font-size: 11px; }

        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body onload="window.print()">

    <table class="header-table">
        <tr>
            <td style="width: 60%;">
                <div class="brand-name">🔥 Ayam Geprek Maseko</div>
                <div class="store-info">
                    <strong>Alamat:</strong> Jl. Raya Serang No.Km.18 No.02, Bojong, Cikupa, Tangerang, Banten 15710<br>
                    <strong>Jam Operasional:</strong> 09.00 – 21.00 WIB | <strong>Email:</strong> admin@ayamgeprekmaseko.com
                </div>
            </td>
            <td class="report-title-box" style="width: 40%;">
                <div class="report-title">Laporan Pembayaran</div>
                <div class="meta-info">
                    <strong>Periode:</strong> <?= date('d/m/Y', strtotime($start_date)); ?> s/d <?= date('d/m/Y', strtotime($end_date)); ?><br>
                    <strong>Tanggal Cetak:</strong> <?= $tgl_cetak; ?><br>
                    <strong>Dicetak Oleh:</strong> <?= htmlspecialchars($nama_admin); ?>
                </div>
            </td>
        </tr>
    </table>

    <table class="summary-box">
        <tr>
            <td class="summary-card" style="width: 25%;">
                <div class="summary-card-title">Total Pendapatan Selesai</div>
                <div class="summary-card-value">Rp <?= number_format($stats['total_pendapatan'], 0, ',', '.'); ?></div>
            </td>
            <td class="summary-card" style="width: 25%;">
                <div class="summary-card-title">Pembayaran Berhasil</div>
                <div class="summary-card-value"><?= number_format($stats['pembayaran_berhasil'], 0, ',', '.'); ?></div>
            </td>
            <td class="summary-card" style="width: 25%;">
                <div class="summary-card-title">Menunggu Pembayaran</div>
                <div class="summary-card-value"><?= number_format($stats['menunggu_pembayaran'], 0, ',', '.'); ?></div>
            </td>
            <td class="summary-card" style="width: 25%;">
                <div class="summary-card-title">Dibatalkan / Expired</div>
                <div class="summary-card-value"><?= number_format($stats['pembayaran_dibatalkan'] + $stats['pembayaran_expired'], 0, ',', '.'); ?></div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 90px;">No Pesanan</th>
                <th style="width: 120px;">Customer</th>
                <th style="width: 100px;">No WhatsApp</th>
                <th style="width: 110px;">Metode Pembayaran</th>
                <th class="text-end" style="width: 90px;">Total Pembayaran</th>
                <th class="text-center" style="width: 110px;">Status Pembayaran</th>
                <th class="text-center" style="width: 90px;">Status Pesanan</th>
                <th class="text-center" style="width: 100px;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($payments)): $no=1; foreach($payments as $p): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="fw-bold"><?= $p['no_pesanan']; ?></td>
                    <td><?= htmlspecialchars($p['nama_customer']); ?></td>
                    <td><?= htmlspecialchars($p['no_telp']); ?></td>
                    <td><?= htmlspecialchars($p['metode_pembayaran']); ?></td>
                    <td class="text-end fw-bold"><?= $p['total_harga_fmt']; ?></td>
                    <td class="text-center"><?= $p['status_pembayaran']; ?></td>
                    <td class="text-center"><?= htmlspecialchars($p['status_pesanan']); ?></td>
                    <td class="text-center"><?= $p['tgl_bayar_fmt']; ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="9" class="text-center" style="padding: 20px;">Belum ada data pembayaran pada periode ini.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="footer-table">
        <tr>
            <td style="width: 60%; vertical-align: top;">
                <div style="font-size: 10px; color: #666666;">
                    <strong>Catatan:</strong> Pendapatan hanya dihitung dari transaksi berstatus <strong>Pembayaran Berhasil / Selesai</strong>.<br>
                    Transaksi kadaluarsa, dibatalkan, atau gagal otomatis dikeluarkan dari omset bersih.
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
