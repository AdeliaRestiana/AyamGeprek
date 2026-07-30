<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_catering extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil daftar paket catering aktif.
     */
    public function get_paket_list() {
        if ($this->db->table_exists('paket_catering')) {
            $this->db->where('status', 'aktif');
            return $this->db->get('paket_catering')->result();
        }
        return [];
    }

    public function get_paket_by_name($nama_paket) {
        if ($this->db->table_exists('paket_catering')) {
            return $this->db->get_where('paket_catering', ['nama_paket' => $nama_paket])->row();
        }
        return null;
    }

    /**
     * Generate Nomor Catering Unik (e.g. CAT-20260727-001)
     */
    public function generate_no_catering() {
        $date_code = date('Ymd');
        $prefix = 'CAT-' . $date_code . '-';
        $this->db->like('no_catering', $prefix, 'after');
        $count = $this->db->count_all_results('catering') + 1;
        return $prefix . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Insert pesanan catering baru
     */
    public function insert_catering($data) {
        if (empty($data['no_catering'])) {
            $data['no_catering'] = $this->generate_no_catering();
        }
        $this->db->insert('catering', $data);
        return $this->db->insert_id();
    }

    /**
     * Ambil daftar catering milik customer login
     */
    public function get_catering_by_customer($id_customer, $limit = null) {
        if (empty($id_customer)) return [];
        $this->db->where('id_customer', $id_customer);
        $this->db->order_by('id_catering', 'DESC');
        if ($limit !== null) {
            $this->db->limit($limit);
        }
        return $this->db->get('catering')->result();
    }

    /**
     * Hitung total catering milik customer
     */
    public function count_catering_by_customer($id_customer) {
        if (empty($id_customer)) return 0;
        $this->db->where('id_customer', $id_customer);
        return (int)$this->db->count_all_results('catering');
    }

    /**
     * Ambil detail 1 catering berdasarkan id_catering
     */
    public function get_catering_by_id($id_catering) {
        $this->db->select('catering.*, customer.nama as nama_customer, customer.email as email_customer, customer.foto as foto_customer');
        $this->db->from('catering');
        $this->db->join('customer', 'customer.id_customer = catering.id_customer', 'left');
        $this->db->where('catering.id_catering', $id_catering);
        return $this->db->get()->row();
    }

    /**
     * Ambil seluruh pesanan catering untuk Admin
     */
    public function get_all_catering($status = null) {
        $this->db->select('catering.*, customer.nama as nama_customer, customer.foto as foto_customer');
        $this->db->from('catering');
        $this->db->join('customer', 'customer.id_customer = catering.id_customer', 'left');
        if (!empty($status) && $status !== 'Semua') {
            if ($status === 'Menunggu Konfirmasi') {
                $this->db->group_start();
                $this->db->where('catering.status', 'Menunggu Konfirmasi');
                $this->db->or_where('catering.status', 'Menunggu Konfirmasi Admin');
                $this->db->group_end();
            } else {
                $this->db->where('catering.status', $status);
            }
        }
        $this->db->order_by('catering.id_catering', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Update data / status catering
     */
    public function update_catering($id_catering, $data) {
        $this->db->where('id_catering', $id_catering);
        return $this->db->update('catering', $data);
    }

    /**
     * Hapus pesanan catering
     */
    public function delete_catering($id_catering) {
        $this->db->where('id_catering', $id_catering);
        return $this->db->delete('catering');
    }

    /**
     * Hitung statistik catering untuk Admin Dashboard
     */
    public function get_dashboard_stats() {
        $total = $this->db->count_all('catering');

        // Menunggu Konfirmasi
        $this->db->group_start();
        $this->db->where('status', 'Menunggu Konfirmasi');
        $this->db->or_where('status', 'Menunggu Konfirmasi Admin');
        $this->db->group_end();
        $menunggu = $this->db->count_all_results('catering');

        // Diproses
        $this->db->where('status', 'Diproses');
        $diproses = $this->db->count_all_results('catering');

        // Disetujui
        $this->db->where('status', 'Disetujui');
        $disetujui = $this->db->count_all_results('catering');

        // Siap Dikirim
        $this->db->where('status', 'Siap Dikirim');
        $siap_dikirim = $this->db->count_all_results('catering');

        // Selesai
        $this->db->where('status', 'Selesai');
        $selesai = $this->db->count_all_results('catering');

        // Ditolak
        $this->db->where('status', 'Ditolak');
        $ditolak = $this->db->count_all_results('catering');

        // Total Pendapatan Catering — HANYA JIKA STATUS = 'Selesai'
        $this->db->select_sum('total_harga');
        $this->db->where('status', 'Selesai');
        $res_sum = $this->db->get('catering')->row();
        $total_pendapatan = (int)($res_sum->total_harga ?? 0);

        return [
            'total_permintaan'           => $total,
            'menunggu_konfirmasi'        => $menunggu,
            'disetujui'                  => $disetujui,
            'diproses'                   => $diproses,
            'siap_dikirim'               => $siap_dikirim,
            'selesai'                    => $selesai,
            'ditolak'                    => $ditolak,
            'total_pendapatan'           => $total_pendapatan,
            'total_pendapatan_formatted' => 'Rp ' . number_format($total_pendapatan, 0, ',', '.')
        ];
    }

    /**
     * Laporan Catering dengan Filter Periode
     */
    public function get_catering_report($tipe = 'semua', $tgl = null, $bulan = null, $tahun = null) {
        $this->db->select('catering.*, customer.nama as nama_customer');
        $this->db->from('catering');
        $this->db->join('customer', 'customer.id_customer = catering.id_customer', 'left');

        if ($tipe === 'harian' && !empty($tgl)) {
            $this->db->where('DATE(catering.tgl_acara)', $tgl);
        } elseif ($tipe === 'bulanan' && !empty($bulan) && !empty($tahun)) {
            $this->db->where('MONTH(catering.tgl_acara)', $bulan);
            $this->db->where('YEAR(catering.tgl_acara)', $tahun);
        } elseif ($tipe === 'tahunan' && !empty($tahun)) {
            $this->db->where('YEAR(catering.tgl_acara)', $tahun);
        }

        $this->db->order_by('catering.tgl_acara', 'DESC');
        return $this->db->get()->result();
    }
}
