<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_promo extends CI_Model {

    public function auto_update_status() {
        $today = date('Y-m-d');
        
        // Promo yang masa berlakunya sudah habis -> Berakhir
        $this->db->where('tanggal_selesai <', $today);
        $this->db->where('status !=', 'Berakhir');
        $this->db->update('promo', ['status' => 'Berakhir']);

        // Promo yang masa berlakunya sedang berlangsung dan belum expired, 
        // pastikan statusnya Aktif (kecuali jika diset Nonaktif secara manual, namun demi kemudahan sinkronisasi kita jalankan sesuai rentang tanggal)
        $this->db->where('tanggal_mulai <=', $today);
        $this->db->where('tanggal_selesai >=', $today);
        $this->db->where('status !=', 'Aktif');
        $this->db->where('status !=', 'Nonaktif');
        $this->db->update('promo', ['status' => 'Aktif']);
    }

    public function get_all_promo() {
        $this->db->order_by('id_promo', 'DESC');
        return $this->db->get('promo')->result();
    }

    public function get_active_promo() {
        $today = date('Y-m-d');
        $this->db->where('status', 'Aktif');
        $this->db->where('tanggal_mulai <=', $today);
        $this->db->where('tanggal_selesai >=', $today);
        $this->db->order_by('id_promo', 'DESC');
        return $this->db->get('promo')->result();
    }

    // --- DASHBOARD STATS ---
    public function get_total_promo() {
        return $this->db->count_all('promo');
    }

    public function get_active_promo_count() {
        $this->db->where('status', 'Aktif');
        return $this->db->count_all_results('promo');
    }

    public function get_expired_promo_count() {
        $this->db->where('status', 'Berakhir');
        return $this->db->count_all_results('promo');
    }

    public function get_inactive_promo_count() {
        $this->db->where('status', 'Nonaktif');
        return $this->db->count_all_results('promo');
    }
    // -----------------------

    public function insert_promo($data) {
        return $this->db->insert('promo', $data);
    }

    public function get_promo_by_id($id) {
        return $this->db->get_where('promo', ['id_promo' => $id])->row();
    }

    public function update_promo($id, $data) {
        $this->db->where('id_promo', $id);
        return $this->db->update('promo', $data);
    }

    public function delete_promo($id) {
        $this->db->where('id_promo', $id);
        return $this->db->delete('promo');
    }

    public function is_voucher_claimed($id_customer, $id_promo) {
        $this->db->where('status', 'Voucher Claimed');
        $this->db->group_start();
        $this->db->like('keterangan', '"id_customer":' . $id_customer);
        $this->db->or_like('keterangan', '"id_customer":"' . $id_customer . '"');
        $this->db->group_end();
        $this->db->group_start();
        $this->db->like('keterangan', '"id_promo":' . $id_promo);
        $this->db->or_like('keterangan', '"id_promo":"' . $id_promo . '"');
        $this->db->group_end();
        return $this->db->count_all_results('tracking_pesanan') > 0;
    }

    public function get_claimed_promos_by_customer($id_customer) {
        $this->db->select('*');
        $this->db->from('tracking_pesanan');
        $this->db->group_start();
        $this->db->where('status', 'Voucher Claimed');
        $this->db->or_where('status', 'Voucher Used');
        $this->db->group_end();
        $this->db->group_start();
        $this->db->like('keterangan', '"id_customer":' . $id_customer);
        $this->db->or_like('keterangan', '"id_customer":"' . $id_customer . '"');
        $this->db->group_end();
        return $this->db->get()->result();
    }
}
