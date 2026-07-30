<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_laporan extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pesanan');
    }

    /**
     * Presets tanggal: hari_ini, kemarin, minggu_ini, bulan_ini, tahun_ini, custom
     */
    public function resolve_date_range($filter_preset = 'bulan_ini', $start_date = null, $end_date = null) {
        $today = date('Y-m-d');

        switch ($filter_preset) {
            case 'hari_ini':
                $start = $today;
                $end   = $today;
                break;
            case 'kemarin':
                $start = date('Y-m-d', strtotime('-1 day'));
                $end   = $start;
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
     * Ambil Statistik Ringkasan Real-Time
     */
    public function get_summary_stats($start_date, $end_date) {
        // 1. Total Penjualan (Omset Kotor semua pesanan aktif)
        $this->db->select_sum('total_harga');
        $this->db->where('DATE(tgl_pesan) >=', $start_date);
        $this->db->where('DATE(tgl_pesan) <=', $end_date);
        $this->db->where('status_pesanan !=', 'Dibatalkan');
        $row1 = $this->db->get('pesanan')->row();
        $total_penjualan = (int)($row1->total_harga ?: 0);

        // 2. Total Pendapatan Selesai (Omset Bersih pesanan Selesai)
        $this->db->select_sum('total_harga');
        $this->db->where('DATE(tgl_pesan) >=', $start_date);
        $this->db->where('DATE(tgl_pesan) <=', $end_date);
        $this->db->group_start();
        $this->db->where('status_pesanan', 'Selesai');
        $this->db->or_where('status_pesanan', 'Pesanan Selesai');
        $this->db->group_end();
        $row2 = $this->db->get('pesanan')->row();
        $total_pendapatan = (int)($row2->total_harga ?: 0);

        // 3. Total Pesanan
        $this->db->where('DATE(tgl_pesan) >=', $start_date);
        $this->db->where('DATE(tgl_pesan) <=', $end_date);
        $total_pesanan = (int)$this->db->count_all_results('pesanan');

        // 4. Total Customer Unik
        $this->db->select('COUNT(DISTINCT id_customer) as total_cust');
        $this->db->where('DATE(tgl_pesan) >=', $start_date);
        $this->db->where('DATE(tgl_pesan) <=', $end_date);
        $row4 = $this->db->get('pesanan')->row();
        $total_customer = (int)($row4->total_cust ?: 0);

        // 5. Produk Terlaris
        $this->db->select('produk.nama_produk, SUM(detail_pesanan.qty) as total_qty');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk', 'left');
        $this->db->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan', 'left');
        $this->db->where('DATE(pesanan.tgl_pesan) >=', $start_date);
        $this->db->where('DATE(pesanan.tgl_pesan) <=', $end_date);
        $this->db->where('pesanan.status_pesanan !=', 'Dibatalkan');
        $this->db->group_by('detail_pesanan.id_produk');
        $this->db->order_by('total_qty', 'DESC');
        $this->db->limit(1);
        $row5 = $this->db->get()->row();
        $produk_terlaris_name = $row5 ? $row5->nama_produk : 'Belum Ada Data';
        $produk_terlaris_qty  = $row5 ? (int)$row5->total_qty : 0;

        // 6. Produk Favorit
        $this->db->select('produk.nama_produk, COUNT(favorites.id) as fav_cnt');
        $this->db->from('favorites');
        $this->db->join('produk', 'produk.id_produk = favorites.product_id', 'left');
        $this->db->group_by('favorites.product_id');
        $this->db->order_by('fav_cnt', 'DESC');
        $this->db->limit(1);
        $row6 = $this->db->get()->row();
        $produk_favorit_name  = $row6 ? $row6->nama_produk : 'Belum Ada Data';
        $produk_favorit_count = $row6 ? (int)$row6->fav_cnt : 0;

        // 7. Total Review
        $this->db->where('DATE(created_at) >=', $start_date);
        $this->db->where('DATE(created_at) <=', $end_date);
        $total_review = (int)$this->db->count_all_results('reviews');

        // 8. Total Catering & Pendapatan Catering
        $this->db->where('DATE(tgl_acara) >=', $start_date);
        $this->db->where('DATE(tgl_acara) <=', $end_date);
        $total_catering = (int)$this->db->count_all_results('catering');

        $this->db->select_sum('total_harga');
        $this->db->where('DATE(tgl_acara) >=', $start_date);
        $this->db->where('DATE(tgl_acara) <=', $end_date);
        $this->db->where('status', 'Selesai');
        $row8 = $this->db->get('catering')->row();
        $pendapatan_catering = (int)($row8->total_harga ?: 0);

        // 9. Transaksi Berhasil vs Dibatalkan
        $this->db->where('DATE(tgl_pesan) >=', $start_date);
        $this->db->where('DATE(tgl_pesan) <=', $end_date);
        $this->db->group_start();
        $this->db->where('status_pesanan', 'Selesai');
        $this->db->or_where('status_pesanan', 'Pesanan Selesai');
        $this->db->group_end();
        $transaksi_berhasil = (int)$this->db->count_all_results('pesanan');

        $this->db->where('DATE(tgl_pesan) >=', $start_date);
        $this->db->where('DATE(tgl_pesan) <=', $end_date);
        $this->db->where('status_pesanan', 'Dibatalkan');
        $transaksi_dibatalkan = (int)$this->db->count_all_results('pesanan');

        return [
            'total_penjualan'      => $total_penjualan,
            'total_pendapatan'     => $total_pendapatan,
            'total_pesanan'        => $total_pesanan,
            'total_customer'       => $total_customer,
            'produk_terlaris_name' => $produk_terlaris_name,
            'produk_terlaris_qty'  => $produk_terlaris_qty,
            'produk_favorit_name'  => $produk_favorit_name,
            'produk_favorit_count' => $produk_favorit_count,
            'total_review'         => $total_review,
            'total_catering'       => $total_catering,
            'pendapatan_catering'  => $pendapatan_catering,
            'transaksi_berhasil'   => $transaksi_berhasil,
            'transaksi_dibatalkan' => $transaksi_dibatalkan,
        ];
    }

    /**
     * Ambil Data Grafik Penjualan & Pendapatan Tren Harian
     */
    public function get_sales_trend_chart($start_date, $end_date) {
        $this->db->select('DATE(tgl_pesan) as tanggal, COUNT(id_pesanan) as total_pesanan, SUM(total_harga) as total_omset');
        $this->db->from('pesanan');
        $this->db->where('DATE(tgl_pesan) >=', $start_date);
        $this->db->where('DATE(tgl_pesan) <=', $end_date);
        $this->db->where('status_pesanan !=', 'Dibatalkan');
        $this->db->group_by('DATE(tgl_pesan)');
        $this->db->order_by('DATE(tgl_pesan)', 'ASC');
        $res = $this->db->get()->result();

        $labels = [];
        $pesanan_data = [];
        $omset_data   = [];

        foreach ($res as $r) {
            $labels[]       = date('d M', strtotime($r->tanggal));
            $pesanan_data[] = (int)$r->total_pesanan;
            $omset_data[]   = (int)$r->total_omset;
        }

        return [
            'labels'       => $labels,
            'pesanan_data' => $pesanan_data,
            'omset_data'   => $omset_data
        ];
    }

    /**
     * Ambil Data Grafik Top 5 Produk Terlaris
     */
    public function get_top_products_chart($start_date, $end_date) {
        $this->db->select('produk.nama_produk, SUM(detail_pesanan.qty) as total_qty');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk', 'left');
        $this->db->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan', 'left');
        $this->db->where('DATE(pesanan.tgl_pesan) >=', $start_date);
        $this->db->where('DATE(pesanan.tgl_pesan) <=', $end_date);
        $this->db->where('pesanan.status_pesanan !=', 'Dibatalkan');
        $this->db->group_by('detail_pesanan.id_produk');
        $this->db->order_by('total_qty', 'DESC');
        $this->db->limit(5);
        $res = $this->db->get()->result();

        $labels = [];
        $data   = [];

        foreach ($res as $r) {
            $labels[] = $r->nama_produk ?: 'Produk';
            $data[]   = (int)$r->total_qty;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Ambil Data Grafik Distribusi Kategori
     */
    public function get_top_categories_chart($start_date, $end_date) {
        $this->db->select('kategori.nama_kategori, SUM(detail_pesanan.qty) as total_qty');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk', 'left');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan', 'left');
        $this->db->where('DATE(pesanan.tgl_pesan) >=', $start_date);
        $this->db->where('DATE(pesanan.tgl_pesan) <=', $end_date);
        $this->db->where('pesanan.status_pesanan !=', 'Dibatalkan');
        $this->db->group_by('kategori.id_kategori');
        $this->db->order_by('total_qty', 'DESC');
        $res = $this->db->get()->result();

        $labels = [];
        $data   = [];

        foreach ($res as $r) {
            $labels[] = $r->nama_kategori ?: 'Lainnya';
            $data[]   = (int)$r->total_qty;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Ambil Daftar Transaksi Lengkap
     */
    public function get_transactions_list($start_date, $end_date) {
        $this->db->select('pesanan.*, customer.nama as nama_customer, customer.no_telp');
        $this->db->from('pesanan');
        $this->db->join('customer', 'customer.id_customer = pesanan.id_customer', 'left');
        $this->db->where('DATE(pesanan.tgl_pesan) >=', $start_date);
        $this->db->where('DATE(pesanan.tgl_pesan) <=', $end_date);
        $this->db->order_by('pesanan.tgl_pesan', 'DESC');
        $pesanan = $this->db->get()->result();

        $list = [];
        foreach ($pesanan as $p) {
            // Retrieve item names & quantities
            $details = $this->M_pesanan->get_detail_pesanan($p->id_pesanan);
            $items = [];
            $total_qty_items = 0;
            foreach ($details as $d) {
                $items[] = $d->nama_produk . ' (' . $d->qty . 'x)';
                $total_qty_items += (int)$d->qty;
            }
            $produk_str = !empty($items) ? implode(', ', $items) : 'Menu Kuliner';

            // Determine status_pembayaran
            $st_pembayaran = 'Belum Dibayar';
            if ($p->status_pesanan == 'Selesai' || $p->status_pesanan == 'Pesanan Selesai' || $p->status_pesanan == 'Sedang Dikirim' || $p->status_pesanan == 'Pesanan Diproses') {
                $st_pembayaran = 'Lunas / Berhasil';
            } elseif ($p->status_pesanan == 'Dibatalkan') {
                $st_pembayaran = 'Dibatalkan';
            }

            $list[] = [
                'id_pesanan'        => $p->id_pesanan,
                'no_pesanan'        => '#ORD-' . str_pad($p->id_pesanan, 4, '0', STR_PAD_LEFT),
                'nama_customer'     => $p->nama_customer ?: 'Pelanggan Maseko',
                'no_telp'           => $p->no_telp ?: '-',
                'produk'            => $produk_str,
                'qty'               => $total_qty_items,
                'total_harga'       => (int)$p->total_harga,
                'total_harga_fmt'   => 'Rp ' . number_format($p->total_harga, 0, ',', '.'),
                'metode_pembayaran' => $p->metode_pembayaran ?: 'Cash On Delivery',
                'status_pembayaran' => $st_pembayaran,
                'status_pesanan'    => $p->status_pesanan,
                'tgl_pesan'         => $p->tgl_pesan,
                'tgl_pesan_fmt'     => date('d/m/Y H:i', strtotime($p->tgl_pesan))
            ];
        }

        return $list;
    }
}
