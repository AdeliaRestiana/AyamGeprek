<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pembayaran</title>
</head>
<body>
    <h2>AYAM GEPREK MASEKO - LAPORAN PEMBAYARAN CUSTOMER</h2>
    <p>
        <strong>Periode:</strong> <?= date('d/m/Y', strtotime($start_date)); ?> s/d <?= date('d/m/Y', strtotime($end_date)); ?><br>
        <strong>Tanggal Cetak:</strong> <?= $tgl_cetak; ?><br>
        <strong>Admin:</strong> <?= htmlspecialchars($nama_admin); ?>
    </p>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr style="background-color: #F8BBD0; font-weight: bold;">
            <th colspan="2">RINGKASAN PEMBAYARAN</th>
        </tr>
        <tr>
            <td>Total Pendapatan (Pembayaran Berhasil)</td>
            <td>Rp <?= number_format($stats['total_pendapatan'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>Pembayaran Berhasil</td>
            <td><?= $stats['pembayaran_berhasil']; ?> Transaksi</td>
        </tr>
        <tr>
            <td>Menunggu Pembayaran</td>
            <td><?= $stats['menunggu_pembayaran']; ?> Transaksi</td>
        </tr>
        <tr>
            <td>Pembayaran Gagal</td>
            <td><?= $stats['pembayaran_gagal']; ?> Transaksi</td>
        </tr>
        <tr>
            <td>Pembayaran Kadaluarsa</td>
            <td><?= $stats['pembayaran_expired']; ?> Transaksi</td>
        </tr>
        <tr>
            <td>Pembayaran Dibatalkan</td>
            <td><?= $stats['pembayaran_dibatalkan']; ?> Transaksi</td>
        </tr>
    </table>

    <br><br>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr style="background-color: #F8BBD0; font-weight: bold;">
                <th>No</th>
                <th>ID Pembayaran</th>
                <th>Nomor Pesanan</th>
                <th>Nama Customer</th>
                <th>Nomor WhatsApp</th>
                <th>Metode Pembayaran</th>
                <th>Total Pembayaran (Rp)</th>
                <th>Status Pembayaran</th>
                <th>Status Pesanan</th>
                <th>Tanggal & Waktu</th>
                <th>Transaction ID (Midtrans)</th>
                <th>Payment Type</th>
                <th>Bank / VA Number</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($payments)): $no=1; foreach($payments as $p): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $p['id_pembayaran']; ?></td>
                    <td><?= $p['no_pesanan']; ?></td>
                    <td><?= htmlspecialchars($p['nama_customer']); ?></td>
                    <td>'<?= htmlspecialchars($p['no_telp']); ?></td>
                    <td><?= htmlspecialchars($p['metode_pembayaran']); ?></td>
                    <td><?= $p['total_harga']; ?></td>
                    <td><?= strip_tags($p['status_pembayaran']); ?></td>
                    <td><?= htmlspecialchars($p['status_pesanan']); ?></td>
                    <td><?= $p['tgl_bayar_fmt']; ?></td>
                    <td><?= htmlspecialchars($p['transaction_id']); ?></td>
                    <td><?= htmlspecialchars($p['payment_type']); ?></td>
                    <td><?= htmlspecialchars($p['bank'] . ' ' . $p['va_number']); ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="13">Tidak ada data pembayaran.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
