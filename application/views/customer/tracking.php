<div class="container py-5">
    <h3 class="text-primary-custom fw-bold mb-4">Pesanan Saya & Tracking</h3>

    <?php if ($this->session->flashdata('info_jam_operasional')): ?>
        <div class="alert alert-info alert-dismissible fade show shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-clock-history me-2 fs-5 align-middle text-primary-custom"></i>
            <span><?= htmlspecialchars($this->session->flashdata('info_jam_operasional')); ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card card-custom p-4">
        <?php if(!empty($pesanan)): ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal Pesan</th>
                            <th>Tanggal Pemrosesan</th>
                            <th>Jam Pemrosesan</th>
                            <th>Estimasi Diproses</th>
                            <th>Total Belanja</th>
                            <th>Status Pesanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pesanan as $p): ?>
                        <?php 
                            $bulanIndo = [
                                1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                            ];

                            $tglPesan = strtotime($p->tgl_pesan);

                            if (!empty($p->scheduled_date)) {
                                $p_ts = strtotime($p->scheduled_date . ' ' . ($p->scheduled_time ?: '09:00:00'));
                            } else if (!empty($p->processing_date)) {
                                $p_ts = strtotime($p->processing_date);
                            } else {
                                $p_ts = $tglPesan;
                            }

                            $tglPemrosesan = date('d', $p_ts) . ' ' . $bulanIndo[(int)date('m', $p_ts)] . ' ' . date('Y', $p_ts);
                            $jamPemrosesan = date('H.i', $p_ts) . ' WIB';

                            $is_scheduled = in_array($p->status_pesanan, ['Pesanan Dijadwalkan', 'Dijadwalkan Hari Ini', 'Dijadwalkan Besok']);

                            if ($is_scheduled) {
                                $estimasiText = 'Akan diproses: ' . $tglPemrosesan . ' pukul ' . $jamPemrosesan;
                            } else {
                                $estimasiText = 'Diproses: ' . $tglPemrosesan . ' pukul ' . $jamPemrosesan;
                            }

                            $badge = 'bg-secondary';
                            $statusDisplay = $p->status_pesanan;
                            if($statusDisplay == 'Menunggu Pembayaran') $badge = 'bg-light text-dark border';
                            elseif($statusDisplay == 'Pesanan Diterima') $badge = 'bg-secondary text-white';
                            elseif($statusDisplay == 'Diproses' || $statusDisplay == 'Sedang Diproses' || $statusDisplay == 'Pesanan Diproses') { $badge = 'bg-warning text-dark'; $statusDisplay = 'Pesanan Diproses'; }
                            elseif($is_scheduled) { $badge = 'bg-info text-dark'; $statusDisplay = 'Pesanan Dijadwalkan'; }
                            elseif($statusDisplay == 'Sedang Disiapkan') $badge = 'bg-info text-dark';
                            elseif($statusDisplay == 'Sedang Dikirim' || $statusDisplay == 'Sedang Diantar') { $badge = 'bg-primary'; $statusDisplay = 'Sedang Diantar'; }
                            elseif($statusDisplay == 'Selesai' || $statusDisplay == 'Pesanan Selesai') { $badge = 'bg-success'; $statusDisplay = 'Pesanan Selesai'; }
                            elseif($statusDisplay == 'Dibatalkan') $badge = 'bg-danger';
                        ?>
                        <tr>
                            <td class="fw-bold">#ORD-<?= str_pad($p->id_pesanan, 4, '0', STR_PAD_LEFT); ?></td>
                            <td><?= date('d M Y H:i', $tglPesan); ?> WIB</td>
                            <td class="fw-semibold text-dark"><i class="bi bi-calendar-event me-1 text-primary-custom"></i><?= $tglPemrosesan; ?></td>
                            <td class="fw-semibold text-dark"><i class="bi bi-clock me-1 text-warning"></i><?= $jamPemrosesan; ?></td>
                            <td class="text-muted small"><span class="badge bg-light text-dark border"><i class="bi bi-hourglass-split me-1"></i><?= $estimasiText; ?></span></td>
                            <td class="fw-bold text-primary-custom">Rp <?= number_format($p->total_harga, 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge <?= $badge; ?> px-3 py-2 rounded-pill">
                                    <?php if($is_scheduled): ?><i class="bi bi-clock-history me-1"></i><?php endif; ?>
                                    <?= $statusDisplay; ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('tracking/detail/'.$p->id_pesanan); ?>" class="btn btn-sm btn-outline-primary-custom rounded-pill fw-semibold">Lihat Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center text-muted mb-0">Belum ada riwayat pesanan</p>
        <?php endif; ?>
    </div>
</div>
