<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_favorit extends CI_Model {

    public function toggle_favorit($customer_id, $product_id) {
        $this->db->where('customer_id', $customer_id);
        $this->db->where('product_id', $product_id);
        $query = $this->db->get('favorites');

        if ($query->num_rows() > 0) {
            $this->db->where('customer_id', $customer_id);
            $this->db->where('product_id', $product_id);
            $this->db->delete('favorites');
            return 'removed';
        } else {
            $data = [
                'customer_id' => $customer_id,
                'product_id'  => $product_id
            ];
            $this->db->insert('favorites', $data);
            return 'added';
        }
    }

    public function get_favorit_customer($customer_id, $limit = null) {
        $this->db->select('produk.*, kategori.nama_kategori, favorites.created_at as favorit_date');
        $this->db->from('favorites');
        $this->db->join('produk', 'produk.id_produk = favorites.product_id');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->where('favorites.customer_id', $customer_id);
        $this->db->order_by('favorites.created_at', 'DESC');
        if ($limit !== null) {
            $this->db->limit($limit);
        }
        return $this->db->get()->result();
    }

    /**
     * Hitung jumlah favorit customer menggunakan COUNT(*) di DB
     * tanpa mengambil seluruh data produk.
     */
    public function count_favorit_customer($customer_id) {
        $this->db->where('customer_id', $customer_id);
        return (int) $this->db->count_all_results('favorites');
    }

    public function get_favorit_stats() {
        $this->db->select('produk.nama_produk, COUNT(favorites.id) as total_favorit');
        $this->db->from('favorites');
        $this->db->join('produk', 'produk.id_produk = favorites.product_id');
        $this->db->group_by('favorites.product_id');
        $this->db->order_by('total_favorit', 'DESC');
        $this->db->limit(10);
        return $this->db->get()->result();
    }
    
    public function count_total_favorit() {
        return $this->db->count_all('favorites');
    }
}
