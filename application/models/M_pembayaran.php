<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_pembayaran extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pesanan');
    }

    /**
     * Resolusi rentang tanggal filter: hari_ini, minggu_ini, bulan_ini, tahun_ini, custom
     */
    public function resolve_date_range($filter_preset = 'bulan_ini', $start_date = null, $end_date = null) {
        $today = date('Y-m-d');

        switch ($filter_preset) {
            case 'hari_ini':
                $start = $today;
                $end   = $today;
                break;
            case 'minggu_ini':
                $start = date('Y-m-d', strtotime('monday this week'));
                $end   = date('Y-m-d', strtotime('sunday this week'));
                break;
            case 'bulan_ini':
                $start = date('Y-m-01');
                $end   = date('Y-m-t');
                break;
            case 'tahun_ini':
                $start = date('Y-01-01');
                $end   = date('Y-12-31');
                break;
            case 'custom':
                $start = !empty($start_date) ? $start_date : date('Y-m-01');
                $end   = !empty($end_date) ? $end_date : date('Y-m-d');
                break;
            default:
                $start = date('Y-m-01');
                $end   = date('Y-m-d');
                break;
        }

        return ['start_date' => $start, 'end_date' => $end, 'preset' => $filter_preset];
    }

    /**
     * Ambil detail pembayaran berdasarkan ID Pesanan
     */
    public function get_pembayaran($id_pesanan) {
        $this->db->where('id_pesanan', $id_pesanan);
        return $this->db->get('pembayaran')->row();
    }

    /**
     * Insert pembayaran baru
     */
    public function insert_pembayaran($data) {
        return $this->db->insert('pembayaran', $data);
    }

    /**
     * Update data pembayaran
     */
    public function update_pembayaran($id_pembayaran, $data) {
        $this->db->where('id_pembayaran', $id_pembayaran);
        return $this->db->update('pembayaran', $data);
    }

    /**
     * Ringkasan Statistik Pembayaran (8 Cards)
     */
    public function get_summary_stats($start_date, $end_date) {
        // Build base condition for date range (support both tgl_bayar & tgl_pesan)
        $date_where = "DATE(COALESCE(pembayaran.tgl_bayar, pesanan.tgl_pesan)) >= '$start_date' AND DATE(COALESCE(pembayaran.tgl_bayar, pesanan.tgl_pesan)) <= '$end_date'";

        // 1. Total Pembayaran (Count)
        $q1 = $this->db->query("SELECT COUNT(pesanan.id_pesanan) as total_cnt FROM pesanan LEFT JOIN pembayaran ON pembayaran.id_pesanan = pesanan.id_pesanan WHERE $date_where");
        $total_pembayaran = (int)($q1->row()->total_cnt ?: 0);

        // 2. Total Pendapatan Selesai / Berhasil
        $q2 = $this->db->query("SELECT SUM(pesanan.total_harga) as total_inc FROM pesanan LEFT JOIN pembayaran ON pembayaran.id_pesanan = pesanan.id_pesanan WHERE $date_where AND (pesanan.status_pesanan IN ('Selesai', 'Pesanan Selesai') OR pembayaran.status_pembayaran IN ('Pembayaran Berhasil', 'Lunas', 'Berhasil', 'settlement'))");
        $total_pendapatan = (int)($q2->row()->total_inc ?: 0);

        // 3. Pembayaran Berhasil
        $q3 = $this->db->query("SELECT COUNT(pesanan.id_pesanan) as cnt FROM pesanan LEFT JOIN pembayaran ON pembayaran.id_pesanan = pesanan.id_pesanan WHERE $date_where AND (pembayaran.status_pembayaran IN ('Pembayaran Berhasil', 'Lunas', 'Berhasil', 'settlement') OR pesanan.status_pesanan IN ('Selesai', 'Pesanan Selesai'))");
        $pembayaran_berhasil = (int)($q3->row()->cnt ?: 0);

        // 4. Menunggu Pembayaran
        $q4 = $this->db->query("SELECT COUNT(pesanan.id_pesanan) as cnt FROM pesanan LEFT JOIN pembayaran ON pembayaran.id_pesanan = pesanan.id_pesanan WHERE $date_where AND (pembayaran.status_pembayaran IN ('Menunggu Pembayaran', 'Menunggu Verifikasi', 'pending') OR (pembayaran.status_pembayaran IS NULL AND pesanan.status_pesanan NOT IN ('Selesai', 'Pesanan Selesai', 'Dibatalkan')))");
        $menunggu_pembayaran = (int)($q4->row()->cnt ?: 0);

        // 5. Pembayaran Gagal
        $q5 = $this->db->query("SELECT COUNT(pesanan.id_pesanan) as cnt FROM pesanan LEFT JOIN pembayaran ON pembayaran.id_pesanan = pesanan.id_pesanan WHERE $date_where AND pembayaran.status_pembayaran IN ('Pembayaran Gagal', 'Gagal', 'failure')");
        $pembayaran_gagal = (int)($q5->row()->cnt ?: 0);

        // 6. Pembayaran Kadaluarsa (Expired)
        $q6 = $this->db->query("SELECT COUNT(pesanan.id_pesanan) as cnt FROM pesanan LEFT JOIN pembayaran ON pembayaran.id_pesanan = pesanan.id_pesanan WHERE $date_where AND pembayaran.status_pembayaran IN ('Kadaluarsa', 'Expired', 'expire')");
        $pembayaran_expired = (int)($q6->row()->cnt ?: 0);

        // 7. Pembayaran Dibatalkan
        $q7 = $this->db->query("SELECT COUNT(pesanan.id_pesanan) as cnt FROM pesanan LEFT JOIN pembayaran ON pembayaran.id_pesanan = pesanan.id_pesanan WHERE $date_where AND (pembayaran.status_pembayaran IN ('Dibatalkan', 'cancel') OR pesanan.status_pesanan = 'Dibatalkan')");
        $pembayaran_dibatalkan = (int)($q7->row()->cnt ?: 0);

        // 8. Refund / Ditolak
        $q8 = $this->db->query("SELECT COUNT(pesanan.id_pesanan) as cnt FROM pesanan LEFT JOIN pembayaran ON pembayaran.id_pesanan = pesanan.id_pesanan WHERE $date_where AND pembayaran.status_pembayaran IN ('Pembayaran Ditolak', 'Ditolak', 'deny', 'refund')");
        $refund_ditolak = (int)($q8->row()->cnt ?: 0);

        return [
            'total_pembayaran'     => $total_pembayaran,
            'total_pendapatan'    => $total_pendapatan,
            'pembayaran_berhasil'  => $pembayaran_berhasil,
            'menunggu_pembayaran' => $menunggu_pembayaran,
            'pembayaran_gagal'     => $pembayaran_gagal,
            'pembayaran_expired'   => $pembayaran_expired,
            'pembayaran_dibatalkan'=> $pembayaran_dibatalkan,
            'refund_ditolak'       => $refund_ditolak,
        ];
    }

    /**
     * Ambil Seluruh Daftar Pembayaran untuk Tabel Admin
     */
    public function get_all_payments($start_date, $end_date, $status_filter = null) {
        $this->db->select('pesanan.id_pesanan, pesanan.tgl_pesan, pesanan.total_harga, pesanan.metode_pembayaran as metode_pesanan, pesanan.status_pesanan, customer.nama as nama_customer, customer.no_telp, customer.email, pembayaran.id_pembayaran, pembayaran.metode_pembayaran as metode_bayar, pembayaran.jumlah_bayar, pembayaran.tgl_bayar, pembayaran.bukti_transfer, pembayaran.status_pembayaran, pembayaran.transaction_id, pembayaran.payment_type, pembayaran.bank, pembayaran.va_number, pembayaran.gross_amount, pembayaran.settlement_time');
        $this->db->from('pesanan');
        $this->db->join('customer', 'customer.id_customer = pesanan.id_customer', 'left');
        $this->db->join('pembayaran', 'pembayaran.id_pesanan = pesanan.id_pesanan', 'left');
        
        $this->db->where('DATE(COALESCE(pembayaran.tgl_bayar, pesanan.tgl_pesan)) >=', $start_date);
        $this->db->where('DATE(COALESCE(pembayaran.tgl_bayar, pesanan.tgl_pesan)) <=', $end_date);

        if (!empty($status_filter) && $status_filter !== 'Semua') {
            if ($status_filter == 'Berhasil') {
                $this->db->group_start();
                $this->db->where_in('pembayaran.status_pembayaran', ['Pembayaran Berhasil', 'Lunas', 'Berhasil', 'settlement']);
                $this->db->or_where_in('pesanan.status_pesanan', ['Selesai', 'Pesanan Selesai']);
                $this->db->group_end();
            } elseif ($status_filter == 'Menunggu') {
                $this->db->group_start();
                $this->db->where_in('pembayaran.status_pembayaran', ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'pending']);
                $this->db->or_where('pembayaran.status_pembayaran IS NULL');
                $this->db->group_end();
            } elseif ($status_filter == 'Dibatalkan') {
                $this->db->group_start();
                $this->db->where_in('pembayaran.status_pembayaran', ['Dibatalkan', 'cancel']);
                $this->db->or_where('pesanan.status_pesanan', 'Dibatalkan');
                $this->db->group_end();
            } else {
                $this->db->where('pembayaran.status_pembayaran', $status_filter);
            }
        }

        $this->db->order_by('COALESCE(pembayaran.tgl_bayar, pesanan.tgl_pesan) DESC', '', FALSE);
        $res = $this->db->get()->result();

        $list = [];
        foreach ($res as $r) {
            // Standardize Status Pembayaran text & badge
            $st_raw = $r->status_pembayaran;
            $st_label = '🟡 Menunggu Pembayaran';
            $st_class = 'bg-warning text-dark';

            if (in_array($st_raw, ['Pembayaran Berhasil', 'Lunas', 'Berhasil', 'settlement']) || in_array($r->status_pesanan, ['Selesai', 'Pesanan Selesai'])) {
                $st_label = '🟢 Pembayaran Berhasil';
                $st_class = 'bg-success text-white';
            } elseif (in_array($st_raw, ['Pembayaran Gagal', 'Gagal', 'failure'])) {
                $st_label = '🔴 Pembayaran Gagal';
                $st_class = 'bg-danger text-white';
            } elseif (in_array($st_raw, ['Kadaluarsa', 'Expired', 'expire'])) {
                $st_label = '⚫ Kadaluarsa';
                $st_class = 'bg-dark text-white';
            } elseif (in_array($st_raw, ['Dibatalkan', 'cancel']) || $r->status_pesanan == 'Dibatalkan') {
                $st_label = '🟠 Dibatalkan';
                $st_class = 'bg-secondary text-white';
            } elseif (in_array($st_raw, ['Pembayaran Ditolak', 'Ditolak', 'deny', 'refund'])) {
                $st_label = '🔵 Ditolak';
                $st_class = 'bg-info text-dark';
            }

            $total_bayar = $r->gross_amount ?: ($r->jumlah_bayar ?: $r->total_harga);
            $tgl_bayar_str = $r->tgl_bayar ? date('d/m/Y H:i', strtotime($r->tgl_bayar)) : date('d/m/Y H:i', strtotime($r->tgl_pesan));

            $list[] = [
                'id_pembayaran'     => $r->id_pembayaran ?: '-',
                'id_pesanan'        => $r->id_pesanan,
                'no_pesanan'        => '#ORD-' . str_pad($r->id_pesanan, 4, '0', STR_PAD_LEFT),
                'nama_customer'     => $r->nama_customer ?: 'Customer Maseko',
                'no_telp'           => $r->no_telp ?: '-',
                'email'             => $r->email ?: '-',
                'metode_pembayaran' => $r->metode_bayar ?: ($r->metode_pesanan ?: 'Midtrans / Transfer Bank'),
                'total_harga'       => (int)$total_bayar,
                'total_harga_fmt'   => 'Rp ' . number_format($total_bayar, 0, ',', '.'),
                'status_pembayaran' => $st_label,
                'status_class'      => $st_class,
                'status_pesanan'    => $r->status_pesanan,
                'tgl_bayar_fmt'     => $tgl_bayar_str,
                'bukti_transfer'    => $r->bukti_transfer,
                'transaction_id'    => $r->transaction_id ?: '-',
                'payment_type'      => $r->payment_type ?: '-',
                'bank'              => $r->bank ?: '-',
                'va_number'         => $r->va_number ?: '-',
                'settlement_time'   => $r->settlement_time ? date('d/m/Y H:i', strtotime($r->settlement_time)) : '-'
            ];
        }

        return $list;
    }

    /**
     * Detail Modal Pembayaran Lengkap
     */
    public function get_detail_pembayaran_full($id_pesanan) {
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);
        if (!$pesanan) return null;

        $pembayaran = $this->get_pembayaran($id_pesanan);
        $customer   = $this->db->get_where('customer', ['id_customer' => $pesanan->id_customer])->row();
        $detail     = $this->M_pesanan->get_detail_pesanan($id_pesanan);

        $items = [];
        $subtotal = 0;
        foreach ($detail as $d) {
            $h_nasi    = (int)($d->harga_jenis_nasi ?? 0);
            $h_bagian  = (int)($d->harga_bagian_menu ?? 0);
            $h_topping = (int)($d->harga_topping ?? 0);
            $h_minuman = (int)($d->harga_tambahan_minuman ?? 0);
            $item_price = (int)$d->harga_satuan + $h_nasi + $h_bagian + $h_topping + $h_minuman;
            $sub        = $item_price * (int)$d->qty;
            $subtotal  += $sub;

            $items[] = [
                'nama_produk' => $d->nama_produk,
                'qty'         => (int)$d->qty,
                'harga'       => $item_price,
                'subtotal'    => $sub,
                'variasi'     => array_filter([$d->jenis_nasi, $d->bagian_menu, $d->nama_topping])
            ];
        }

        $jarak  = (float)$pesanan->jarak;
        $ongkir = ($jarak <= 1.0) ? 0 : ceil($jarak - 1.0) * 2000;

        return [
            'id_pesanan'        => $pesanan->id_pesanan,
            'no_pesanan'        => '#ORD-' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT),
            'nama_customer'     => $customer->nama ?? 'Customer',
            'email'             => $customer->email ?? '-',
            'no_telp'           => $customer->no_telp ?? '-',
            'alamat_pengiriman' => $pesanan->alamat_pengiriman,
            'items'             => $items,
            'subtotal'          => $subtotal,
            'ongkir'            => $ongkir,
            'total_pembayaran'  => (int)$pesanan->total_harga,
            'metode_pembayaran' => $pembayaran->metode_pembayaran ?? ($pesanan->metode_pembayaran ?? 'Transfer Bank / Midtrans'),
            'status_pembayaran' => $pembayaran->status_pembayaran ?? 'Menunggu Pembayaran',
            'status_pesanan'    => $pesanan->status_pesanan,
            'tgl_checkout'      => date('d/m/Y H:i', strtotime($pesanan->tgl_pesan)),
            'tgl_bayar'         => isset($pembayaran->tgl_bayar) ? date('d/m/Y H:i', strtotime($pembayaran->tgl_bayar)) : '-',
            'bukti_transfer'    => $pembayaran->bukti_transfer ?? null,
            'midtrans' => [
                'transaction_id'  => $pembayaran->transaction_id ?? '-',
                'midtrans_order_id' => $pembayaran->midtrans_order_id ?? '-',
                'payment_type'    => $pembayaran->payment_type ?? '-',
                'bank'            => $pembayaran->bank ?? '-',
                'va_number'       => $pembayaran->va_number ?? '-',
                'gross_amount'    => isset($pembayaran->gross_amount) ? (int)$pembayaran->gross_amount : (int)$pesanan->total_harga,
                'settlement_time' => isset($pembayaran->settlement_time) ? date('d/m/Y H:i', strtotime($pembayaran->settlement_time)) : '-'
            ]
        ];
    }

    /**
     * Callback Handler untuk Midtrans / IPN Webhook
     */
    public function sync_midtrans_status($id_pesanan, $transaction_status, $midtrans_data = []) {
        $pembayaran = $this->get_pembayaran($id_pesanan);

        $st_pembayaran = 'Menunggu Pembayaran';
        $st_pesanan    = 'Menunggu Konfirmasi';

        if (in_array($transaction_status, ['settlement', 'capture'])) {
            $st_pembayaran = 'Pembayaran Berhasil';
            $st_pesanan    = 'Pesanan Diproses';
        } elseif ($transaction_status == 'expire') {
            $st_pembayaran = 'Kadaluarsa';
            $st_pesanan    = 'Dibatalkan';
        } elseif ($transaction_status == 'cancel') {
            $st_pembayaran = 'Dibatalkan';
            $st_pesanan    = 'Dibatalkan';
        } elseif (in_array($transaction_status, ['deny', 'failure'])) {
            $st_pembayaran = 'Pembayaran Ditolak';
            $st_pesanan    = 'Dibatalkan';
        }

        $data_pay = [
            'status_pembayaran' => $st_pembayaran,
            'transaction_id'    => $midtrans_data['transaction_id'] ?? null,
            'midtrans_order_id' => $midtrans_data['order_id'] ?? null,
            'payment_type'      => $midtrans_data['payment_type'] ?? null,
            'bank'              => $midtrans_data['bank'] ?? null,
            'va_number'         => $midtrans_data['va_number'] ?? null,
            'gross_amount'      => $midtrans_data['gross_amount'] ?? null,
            'settlement_time'   => isset($midtrans_data['settlement_time']) ? $midtrans_data['settlement_time'] : date('Y-m-d H:i:s')
        ];

        if ($pembayaran) {
            $this->update_pembayaran($pembayaran->id_pembayaran, array_filter($data_pay));
        } else {
            $data_pay['id_pesanan']   = $id_pesanan;
            $data_pay['jumlah_bayar'] = $midtrans_data['gross_amount'] ?? 0;
            $data_pay['tgl_bayar']    = date('Y-m-d H:i:s');
            $this->insert_pembayaran($data_pay);
        }

        // Sync ke tabel pesanan
        $this->db->where('id_pesanan', $id_pesanan);
        $this->db->update('pesanan', ['status_pesanan' => $st_pesanan]);

        return true;
    }
}
