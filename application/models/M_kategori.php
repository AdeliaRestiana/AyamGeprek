<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kategori extends CI_Model {

    public function get_all_kategori() {
        $this->db->order_by('id_kategori', 'ASC');
        $result = $this->db->get('kategori')->result();

        $icons = [
            'Ayam' => '🍗',
            'Ikan' => '🐟',

            'Minuman' => '🥤',
            'Snack' => '🍟',
            'Nasi' => '🍚'
        ];

        foreach ($result as &$row) {
            $row->icon = isset($icons[$row->nama_kategori]) ? $icons[$row->nama_kategori] : '🍽️';
        }

        return $result;
    }

    public function get_kategori_with_count() {
        $this->db->select('kategori.*, COUNT(produk.id_produk) as total_produk');
        $this->db->from('kategori');
        $this->db->join('produk', 'produk.id_kategori = kategori.id_kategori', 'left');
        $this->db->group_by('kategori.id_kategori');
        $this->db->order_by('kategori.id_kategori', 'ASC');
        $result = $this->db->get()->result();

        $icons = [
            'Ayam' => '🍗',
            'Ikan' => '🐟',

            'Minuman' => '🥤',
            'Snack' => '🍟',
            'Nasi' => '🍚'
        ];

        foreach ($result as &$row) {
            $row->icon = isset($icons[$row->nama_kategori]) ? $icons[$row->nama_kategori] : '🍽️';
        }

        return $result;
    }

    public function get_kategori_by_id($id) {
        $this->db->where('id_kategori', $id);
        return $this->db->get('kategori')->row();
    }

    public function check_duplicate($nama_kategori, $id_kategori = null) {
        $this->db->where('nama_kategori', $nama_kategori);
        if ($id_kategori !== null) {
            $this->db->where('id_kategori !=', $id_kategori);
        }
        return $this->db->get('kategori')->num_rows() > 0;
    }

    public function insert_kategori($data) {
        return $this->db->insert('kategori', $data);
    }

    public function update_kategori($id, $data) {
        $this->db->where('id_kategori', $id);
        return $this->db->update('kategori', $data);
    }

    public function delete_kategori($id) {
        // Hapus produk yang terikat ke kategori ini atau set kategori id ke yang lain
        // Dalam kasus ini, kita hapus kategori
        $this->db->where('id_kategori', $id);
        return $this->db->delete('kategori');
    }
}
