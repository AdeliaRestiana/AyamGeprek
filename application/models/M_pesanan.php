<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_pesanan extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function check_and_update_scheduled_orders() {
        if (!$this->db->field_exists('is_scheduled', 'pesanan')) {
            return;
        }
        $now = date('Y-m-d H:i:s');
        $this->db->where('is_scheduled', 1);
        $this->db->where('scheduled_at <=', $now);
        $this->db->where_in('status_pesanan', ['Pesanan Dijadwalkan', 'Dijadwalkan Hari Ini', 'Dijadwalkan Besok']);
        $this->db->update('pesanan', ['status_pesanan' => 'Menunggu Konfirmasi']);
    }

    public function get_pesanan_customer($id_customer, $limit = null) {
        $this->check_and_update_scheduled_orders();

        $this->db->where('id_customer', $id_customer);
        $this->db->order_by('tgl_pesan', 'DESC');
        if ($limit !== null) {
            $this->db->limit($limit);
        }
        return $this->db->get('pesanan')->result();
    }

    public function get_pesanan_by_customer($id_customer, $limit = null) {
        return $this->get_pesanan_customer($id_customer, $limit);
    }

    public function count_pesanan_by_customer($id_customer) {
        $this->db->where('id_customer', $id_customer);
        return (int)$this->db->count_all_results('pesanan');
    }

    public function count_pesanan_by_customer_filter($id_customer, $status = 'Semua') {
        $this->db->where('id_customer', $id_customer);
        if ($status && $status != 'Semua') {
            if ($status == 'Selesai') {
                $this->db->group_start();
                $this->db->where('status_pesanan', 'Selesai');
                $this->db->or_where('status_pesanan', 'Pesanan Selesai');
                $this->db->group_end();
            } else if ($status == 'Diproses') {
                $this->db->group_start();
                $this->db->like('status_pesanan', 'Diproses');
                $this->db->or_where('status_pesanan', 'Sedang Disiapkan');
                $this->db->or_where('status_pesanan', 'Pesanan Diterima');
                $this->db->group_end();
            } else if ($status == 'Dikirim') {
                $this->db->group_start();
                $this->db->like('status_pesanan', 'Diantar');
                $this->db->or_like('status_pesanan', 'Dikirim');
                $this->db->group_end();
            } else {
                $this->db->where('status_pesanan', $status);
            }
        }
        return (int)$this->db->count_all_results('pesanan');
    }

    public function get_pesanan_with_details_batch($id_customer, $status = 'Semua', $limit = null, $offset = 0) {
        $this->check_and_update_scheduled_orders();

        $this->db->where('id_customer', $id_customer);
        if ($status && $status != 'Semua') {
            if ($status == 'Selesai') {
                $this->db->group_start();
                $this->db->where('status_pesanan', 'Selesai');
                $this->db->or_where('status_pesanan', 'Pesanan Selesai');
                $this->db->group_end();
            } else if ($status == 'Diproses') {
                $this->db->group_start();
                $this->db->like('status_pesanan', 'Diproses');
                $this->db->or_where('status_pesanan', 'Sedang Disiapkan');
                $this->db->or_where('status_pesanan', 'Pesanan Diterima');
                $this->db->group_end();
            } else if ($status == 'Dikirim') {
                $this->db->group_start();
                $this->db->like('status_pesanan', 'Diantar');
                $this->db->or_like('status_pesanan', 'Dikirim');
                $this->db->group_end();
            } else {
                $this->db->where('status_pesanan', $status);
            }
        }
        $this->db->order_by('tgl_pesan', 'DESC');
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        $pesanan_list = $this->db->get('pesanan')->result();

        if (empty($pesanan_list)) {
            return [];
        }

        $pesanan_ids = array_map(function($p) { return $p->id_pesanan; }, $pesanan_list);

        $this->db->select('detail_pesanan.id_pesanan, detail_pesanan.id_produk, detail_pesanan.qty, detail_pesanan.harga_satuan,
                           detail_pesanan.level_sambal, detail_pesanan.jenis_nasi, detail_pesanan.harga_jenis_nasi,
                           detail_pesanan.bagian_menu, detail_pesanan.harga_bagian_menu, detail_pesanan.id_topping,
                           detail_pesanan.harga_tambahan_minuman,
                           produk.nama_produk, topping.nama_topping, topping.harga_topping');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk', 'left');
        $this->db->join('topping', 'topping.id_topping = detail_pesanan.id_topping', 'left');
        $this->db->where_in('detail_pesanan.id_pesanan', $pesanan_ids);
        $all_details = $this->db->get()->result();

        $this->db->select('tracking_pesanan.id_pesanan, tracking_pesanan.keterangan');
        $this->db->from('tracking_pesanan');
        $this->db->where('status', 'Voucher Used');
        $this->db->where_in('id_pesanan', $pesanan_ids);
        $all_vouchers = $this->db->get()->result();

        $details_map = [];
        foreach ($all_details as $d) {
            $details_map[$d->id_pesanan][] = $d;
        }

        $voucher_map = [];
        foreach ($all_vouchers as $v) {
            $ket = json_decode($v->keterangan);
            if ($ket && isset($ket->nama_voucher)) {
                $voucher_map[$v->id_pesanan] = $ket->nama_voucher;
            }
        }

        // Ambil semua review milik customer ini untuk batch pesanan ini
        $this->db->where('customer_id', $id_customer);
        $this->db->where_in('order_id', $pesanan_ids);
        $all_reviews = $this->db->get('reviews')->result();

        $reviews_map = [];
        foreach ($all_reviews as $r) {
            $key = $r->order_id . '_' . $r->product_id;
            $reviews_map[$key] = $r;
        }

        $result = [];
        foreach ($pesanan_list as $p) {
            $raw_details = isset($details_map[$p->id_pesanan]) ? $details_map[$p->id_pesanan] : [];
            $enhanced_details = [];
            foreach ($raw_details as $d) {
                $key = $p->id_pesanan . '_' . $d->id_produk;
                $has_rev = isset($reviews_map[$key]);
                $rev_obj = $has_rev ? $reviews_map[$key] : null;

                $d->is_reviewed   = $has_rev;
                $d->review_id     = $has_rev ? $rev_obj->id : null;
                $d->review_rating = $has_rev ? (int)$rev_obj->rating : 0;
                $d->review_text   = $has_rev ? $rev_obj->review : '';
                $d->review_gambar = $has_rev ? $rev_obj->gambar : null;

                $enhanced_details[] = $d;
            }

            $p->detail       = $enhanced_details;
            $p->voucher_info = isset($voucher_map[$p->id_pesanan]) ? $voucher_map[$p->id_pesanan] : null;
            $result[] = $p;
        }

        return $result;
    }

    public function get_all_pesanan() {
        $this->check_and_update_scheduled_orders();

        $this->db->select('pesanan.*, customer.nama');
        $this->db->from('pesanan');
        $this->db->join('customer', 'customer.id_customer = pesanan.id_customer', 'left');
        $this->db->order_by('pesanan.tgl_pesan', 'DESC');
        return $this->db->get()->result();
    }

    public function get_pesanan_terjadwal() {
        $this->check_and_update_scheduled_orders();

        $this->db->select('pesanan.*, customer.nama');
        $this->db->from('pesanan');
        $this->db->join('customer', 'customer.id_customer = pesanan.id_customer', 'left');
        $this->db->where_in('pesanan.status_pesanan', ['Pesanan Dijadwalkan', 'Dijadwalkan Hari Ini', 'Dijadwalkan Besok']);
        $this->db->order_by('pesanan.tgl_pesan', 'DESC');
        return $this->db->get()->result();
    }

    public function get_pesanan_by_id($id_pesanan) {
        $this->check_and_update_scheduled_orders();

        $this->db->select('pesanan.*, customer.nama, customer.no_telp, customer.email');
        $this->db->from('pesanan');
        $this->db->join('customer', 'customer.id_customer = pesanan.id_customer', 'left');
        $this->db->where('pesanan.id_pesanan', $id_pesanan);
        return $this->db->get()->row();
    }

    public function get_detail_pesanan($id_pesanan) {
        $this->db->select('detail_pesanan.*, produk.nama_produk, topping.nama_topping, topping.harga_topping');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk', 'left');
        $this->db->join('topping', 'topping.id_topping = detail_pesanan.id_topping', 'left');
        $this->db->where('detail_pesanan.id_pesanan', $id_pesanan);
        return $this->db->get()->result();
    }

    public function _filter_completed_income() {
        $this->db->group_start();
        $this->db->where('status_pesanan', 'Selesai');
        $this->db->or_where('status_pesanan', 'Pesanan Selesai');
        $this->db->group_end();
    }

    public function update_status_pesanan($id_pesanan, $status) {
        $this->db->where('id_pesanan', $id_pesanan);
        return $this->db->update('pesanan', ['status_pesanan' => $status]);
    }

    public function delete_keranjang($id_keranjang, $id_customer) {
        $this->db->where('id_keranjang', $id_keranjang);
        $this->db->where('id_customer', $id_customer);
        return $this->db->delete('keranjang');
    }

    public function delete_multiple_keranjang($ids_keranjang, $id_customer) {
        if (empty($ids_keranjang)) return false;
        $this->db->where_in('id_keranjang', $ids_keranjang);
        $this->db->where('id_customer', $id_customer);
        return $this->db->delete('keranjang');
    }

    public function get_keranjang($id_customer) {
        $this->db->select('keranjang.*, produk.nama_produk, produk.gambar, produk.harga, produk.stok, kategori.nama_kategori, topping.nama_topping, topping.harga_topping');
        $this->db->from('keranjang');
        $this->db->join('produk', 'produk.id_produk = keranjang.id_produk', 'left');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->join('topping', 'topping.id_topping = keranjang.id_topping', 'left');
        $this->db->where('keranjang.id_customer', $id_customer);
        $this->db->order_by('keranjang.id_keranjang', 'DESC');
        return $this->db->get()->result();
    }

    public function add_keranjang($data) {
        $this->db->where('id_customer', $data['id_customer']);
        $this->db->where('id_produk', $data['id_produk']);

        if (isset($data['level_sambal'])) {
            $this->db->where('level_sambal', $data['level_sambal']);
        }
        if (isset($data['jenis_nasi'])) {
            $this->db->where('jenis_nasi', $data['jenis_nasi']);
        }
        if (isset($data['bagian_menu'])) {
            $this->db->where('bagian_menu', $data['bagian_menu']);
        }
        if (isset($data['id_topping'])) {
            $this->db->where('id_topping', $data['id_topping']);
        }

        $existing = $this->db->get('keranjang')->row();

        if ($existing) {
            $new_qty = (int)$existing->qty + (int)$data['qty'];
            $unit_subtotal = (int)$data['qty'] > 0 ? (int)$data['subtotal_produk'] / (int)$data['qty'] : 0;
            $new_subtotal  = $unit_subtotal * $new_qty;

            $this->db->where('id_keranjang', $existing->id_keranjang);
            return $this->db->update('keranjang', [
                'qty' => $new_qty,
                'subtotal_produk' => $new_subtotal
            ]);
        } else {
            return $this->db->insert('keranjang', $data);
        }
    }

    public function update_qty_keranjang($id_keranjang, $id_customer, $qty) {
        $this->db->where('id_keranjang', $id_keranjang);
        $this->db->where('id_customer', $id_customer);
        return $this->db->update('keranjang', ['qty' => $qty]);
    }

    // =========================================================================
    // Dashboard Stats (Admin)
    // =========================================================================

    public function get_dashboard_stats() {
        $today = date('Y-m-d');
        $first_of_month = date('Y-m-01');

        // Total produk
        $total_produk = (int)$this->db->count_all('produk');

        // Total customer
        $total_customer = (int)$this->db->count_all('customer');

        // Total pesanan
        $total_pesanan = (int)$this->db->count_all('pesanan');

        // Pesanan hari ini
        $this->db->where('DATE(tgl_pesan)', $today);
        $pesanan_hari_ini = (int)$this->db->count_all_results('pesanan');

        // Pendapatan hari ini (hanya pesanan selesai)
        $this->db->select_sum('total_harga');
        $this->db->where('DATE(tgl_pesan)', $today);
        $this->db->where_in('status_pesanan', ['Selesai', 'Pesanan Selesai']);
        $row = $this->db->get('pesanan')->row();
        $pendapatan_hari_ini = $row ? (int)$row->total_harga : 0;

        // Pendapatan bulanan (hanya pesanan selesai)
        $this->db->select_sum('total_harga');
        $this->db->where('tgl_pesan >=', $first_of_month);
        $this->db->where_in('status_pesanan', ['Selesai', 'Pesanan Selesai']);
        $row2 = $this->db->get('pesanan')->row();
        $pendapatan_bulanan = $row2 ? (int)$row2->total_harga : 0;

        // Total pendapatan keseluruhan (hanya pesanan selesai)
        $this->db->select_sum('total_harga');
        $this->db->where_in('status_pesanan', ['Selesai', 'Pesanan Selesai']);
        $row_total = $this->db->get('pesanan')->row();
        $total_pendapatan = $row_total ? (int)$row_total->total_harga : 0;

        // Pesanan diproses
        $this->db->where_in('status_pesanan', ['Pesanan Diproses', 'Diproses', 'Menunggu Konfirmasi', 'Menunggu Pembayaran']);
        $pesanan_diproses = (int)$this->db->count_all_results('pesanan');

        // Pesanan terjadwal
        $this->db->where_in('status_pesanan', ['Pesanan Dijadwalkan', 'Dijadwalkan Hari Ini', 'Dijadwalkan Besok']);
        $pesanan_terjadwal = (int)$this->db->count_all_results('pesanan');

        // Pesanan selesai
        $this->db->where_in('status_pesanan', ['Selesai', 'Pesanan Selesai']);
        $pesanan_selesai = (int)$this->db->count_all_results('pesanan');

        // Menu terlaris
        $this->db->select('produk.nama_produk, SUM(detail_pesanan.qty) as total_qty');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk', 'left');
        $this->db->group_by('detail_pesanan.id_produk');
        $this->db->order_by('total_qty', 'DESC');
        $this->db->limit(1);
        $top = $this->db->get()->row();
        $menu_terlaris = $top ? $top->nama_produk : 'Belum ada data';

        // Kategori terlaris
        $this->db->select('kategori.nama_kategori, SUM(detail_pesanan.qty) as total_qty');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk', 'left');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->group_by('produk.id_kategori');
        $this->db->order_by('total_qty', 'DESC');
        $this->db->limit(1);
        $top_cat = $this->db->get()->row();
        $kategori_terlaris = $top_cat ? $top_cat->nama_kategori : 'Belum ada data';

        return [
            'total_produk'        => $total_produk,
            'total_customer'      => $total_customer,
            'total_pesanan'       => $total_pesanan,
            'pesanan_hari_ini'    => $pesanan_hari_ini,
            'pendapatan_hari_ini' => $pendapatan_hari_ini,
            'pendapatan_bulanan'  => $pendapatan_bulanan,
            'total_pendapatan'    => $total_pendapatan,
            'pesanan_diproses'    => $pesanan_diproses,
            'pesanan_terjadwal'   => $pesanan_terjadwal,
            'pesanan_selesai'     => $pesanan_selesai,
            'menu_terlaris'       => $menu_terlaris,
            'kategori_terlaris'   => $kategori_terlaris,
        ];
    }

    public function get_revenue_chart_data() {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $this->db->select_sum('total_harga');
            $this->db->where('DATE(tgl_pesan)', $date);
            $this->db->where_in('status_pesanan', ['Selesai', 'Pesanan Selesai']);
            $row = $this->db->get('pesanan')->row();
            $data[] = [
                'tanggal' => date('d M', strtotime($date)),
                'pendapatan' => $row ? (int)$row->total_harga : 0
            ];
        }
        return $data;
    }

    public function get_category_chart_data() {
        $this->db->select('kategori.nama_kategori, SUM(detail_pesanan.qty) as total_qty');
        $this->db->from('detail_pesanan');
        $this->db->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan', 'left');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk', 'left');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->where_in('pesanan.status_pesanan', ['Selesai', 'Pesanan Selesai']);
        $this->db->group_by('produk.id_kategori');
        $this->db->order_by('total_qty', 'DESC');
        return $this->db->get()->result();
    }

    // =========================================================================
    // Create Pesanan (Checkout)
    // =========================================================================

    public function create_pesanan($pesanan_data, $detail_items, $selected_keranjang_ids = []) {
        $this->db->trans_start();

        // Insert pesanan
        $this->db->insert('pesanan', $pesanan_data);
        $id_pesanan = $this->db->insert_id();

        // Insert detail pesanan
        foreach ($detail_items as $item) {
            $item['id_pesanan'] = $id_pesanan;
            $this->db->insert('detail_pesanan', $item);
        }

        // Kurangi stok produk
        foreach ($detail_items as $item) {
            $this->db->set('stok', 'stok - ' . (int)$item['qty'], FALSE);
            $this->db->where('id_produk', $item['id_produk']);
            $this->db->update('produk');
        }

        // Hapus keranjang yang sudah di-checkout
        if (!empty($selected_keranjang_ids)) {
            $this->db->where_in('id_keranjang', $selected_keranjang_ids);
            $this->db->where('id_customer', $pesanan_data['id_customer']);
            $this->db->delete('keranjang');
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;
        }

        return $id_pesanan;
    }

    // =========================================================================
    // Update Status (Pembayaran Callback / Admin)
    // =========================================================================

    public function update_status($id_pesanan, $status) {
        $this->db->where('id_pesanan', $id_pesanan);
        return $this->db->update('pesanan', ['status_pesanan' => $status]);
    }

    // =========================================================================
    // Total Pengeluaran Customer (Profile)
    // =========================================================================

    public function get_total_pengeluaran_by_customer($id_customer) {
        $this->db->select_sum('total_harga');
        $this->db->where('id_customer', $id_customer);
        $this->db->where_in('status_pesanan', ['Selesai', 'Pesanan Selesai']);
        $row = $this->db->get('pesanan')->row();
        return $row ? (int)$row->total_harga : 0;
    }
}