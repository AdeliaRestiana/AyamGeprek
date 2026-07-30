<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_produk extends CI_Model {

    public function get_all_produk() {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->order_by('produk.id_produk', 'DESC');
        return $this->db->get()->result();
    }

    public function get_produk_by_id($id) {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->where('produk.id_produk', $id);
        return $this->db->get()->row();
    }

    public function get_all_kategori() {
        $this->db->order_by('id_kategori', 'ASC');
        return $this->db->get('kategori')->result();
    }

    public function get_all_topping($only_active = false) {
        if ($only_active) {
            $this->db->group_start();
            $this->db->where('status', 'Aktif');
            $this->db->or_where('status IS NULL', NULL, FALSE);
            $this->db->or_where("status = ''", NULL, FALSE);
            $this->db->group_end();
        }
        return $this->db->get('topping')->result();
    }

    public function insert_produk($data) {
        return $this->db->insert('produk', $data);
    }

    public function update_produk($id, $data) {
        $this->db->where('id_produk', $id);
        return $this->db->update('produk', $data);
    }

    public function delete_produk($id) {
        $this->db->where('id_produk', $id);
        return $this->db->delete('produk');
    }

    public function get_filtered_produk($kategori_id = null, $search = null) {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        if (!empty($kategori_id) && $kategori_id !== 'Semua') {
            if (is_numeric($kategori_id)) {
                $this->db->where('produk.id_kategori', $kategori_id);
            } else {
                $this->db->where('kategori.nama_kategori', $kategori_id);
            }
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('produk.nama_produk', $search);
            $this->db->or_like('kategori.nama_kategori', $search);
            $this->db->or_like('produk.harga', $search);
            $this->db->group_end();
        }
        $this->db->order_by('produk.id_produk', 'DESC');
        return $this->db->get()->result();
    }

    public function get_random_produk($limit = 4) {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->order_by('produk.id_produk', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
}
