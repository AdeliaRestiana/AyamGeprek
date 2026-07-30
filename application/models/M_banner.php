<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_banner extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil seluruh banner aktif untuk customer, diurutkan berdasarkan kolom urutan.
     */
    public function get_active_banners() {
        if (!$this->db->table_exists('hero_banner')) {
            return [];
        }
        $this->db->where('status', 'aktif');
        $this->db->order_by('urutan', 'ASC');
        $this->db->order_by('id', 'ASC');
        return $this->db->get('hero_banner')->result();
    }

    /**
     * Ambil seluruh banner untuk Admin panel.
     */
    public function get_all_banners() {
        if (!$this->db->table_exists('hero_banner')) {
            return [];
        }
        $this->db->order_by('urutan', 'ASC');
        $this->db->order_by('id', 'ASC');
        return $this->db->get('hero_banner')->result();
    }

    /**
     * Ambil 1 banner berdasarkan ID.
     */
    public function get_banner_by_id($id) {
        return $this->db->get_where('hero_banner', ['id' => $id])->row();
    }

    /**
     * Tambah banner baru.
     */
    public function insert_banner($data) {
        return $this->db->insert('hero_banner', $data);
    }

    /**
     * Update data banner.
     */
    public function update_banner($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('hero_banner', $data);
    }

    /**
     * Hapus banner.
     */
    public function delete_banner($id) {
        $this->db->where('id', $id);
        return $this->db->delete('hero_banner');
    }

    /**
     * Toggle status aktif/nonaktif.
     */
    public function toggle_status($id) {
        $banner = $this->get_banner_by_id($id);
        if ($banner) {
            $new_status = ($banner->status == 'aktif') ? 'nonaktif' : 'aktif';
            $this->db->where('id', $id);
            return $this->db->update('hero_banner', ['status' => $new_status]);
        }
        return false;
    }
}