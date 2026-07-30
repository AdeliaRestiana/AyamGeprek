<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
</head>
<body>
    <h2>AYAM GEPREK MASEKO - LAPORAN PENJUALAN & TRANSAKSI</h2>
    <p>
        <strong>Periode:</strong> <?= date('d/m/Y', strtotime($start_date)); ?> s/d <?= date('d/m/Y', strtotime($end_date)); ?><br>
        <strong>Alamat Resto:</strong> Jl. Raya Serang No.Km.18 No.02, Bojong, Cikupa, Tangerang, Banten 15710<br>
        <strong>Tanggal Cetak:</strong> <?= $tgl_cetak; ?><br>
        <strong>Admin:</strong> <?= htmlspecialchars($nama_admin); ?>
    </p>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr style="background-color: #F8BBD0; font-weight: bold;">
            <th colspan="2">RINGKASAN STATISTIK LAPORAN</th>
        </tr>
        <tr>
            <td>Total Penjualan (Omset Kotor)</td>
            <td>Rp <?= number_format($stats['total_penjualan'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>Total Pendapatan Selesai (Omset Bersih)</td>
            <td>Rp <?= number_format($stats['total_pendapatan'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>Total Pesanan</td>
            <td><?= $stats['total_pesanan']; ?> Pesanan</td>
        </tr>
        <tr>
            <td>Total Customer</td>
            <td><?= $stats['total_customer']; ?> Customer</td>
        </tr>
        <tr>
            <td>Produk Terlaris</td>
            <td><?= htmlspecialchars($stats['produk_terlaris_name']); ?> (<?= $stats['produk_terlaris_qty']; ?> Porsi)</td>
        </tr>
        <tr>
            <td>Pendapatan Catering</td>
            <td>Rp <?= number_format($stats['pendapatan_catering'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>Total Review Customer</td>
            <td><?= $stats['total_review']; ?> Review</td>
        </tr>
    </table>

    <br><br>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr style="background-color: #F8BBD0; font-weight: bold;">
                <th>No</th>
                <th>Nomor Pesanan</th>
                <th>Customer</th>
                <th>No Telepon</th>
                <th>Produk Kuliner</th>
                <th>Qty</th>
                <th>Total Harga (Rp)</th>
                <th>Metode Pembayaran</th>
                <th>Status Pembayaran</th>
                <th>Status Pesanan</th>
                <th>Tanggal Pesan</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($transactions)): $no=1; foreach($transactions as $t): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $t['no_pesanan']; ?></td>
                    <td><?= htmlspecialchars($t['nama_customer']); ?></td>
                    <td>'<?= htmlspecialchars($t['no_telp']); ?></td>
                    <td><?= htmlspecialchars($t['produk']); ?></td>
                    <td><?= $t['qty']; ?></td>
                    <td><?= $t['total_harga']; ?></td>
                    <td><?= htmlspecialchars($t['metode_pembayaran']); ?></td>
                    <td><?= htmlspecialchars($t['status_pembayaran']); ?></td>
                    <td><?= htmlspecialchars($t['status_pesanan']); ?></td>
                    <td><?= date('Y-m-d H:i:s', strtotime($t['tgl_pesan'])); ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr>
                    <td colspan="11">Tidak ada data transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
