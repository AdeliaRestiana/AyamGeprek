<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_tracking extends CI_Model {
    public function get_tracking($id_pesanan) {
        $this->db->where('id_pesanan', $id_pesanan);
        $this->db->order_by('tgl_update', 'ASC');
        return $this->db->get('tracking_pesanan')->result();
    }

    public function insert_tracking($data) {
        return $this->db->insert('tracking_pesanan', $data);
    }

    public function get_unread_notifications($id_customer) {
        // Gabungkan pesanan dan tracking_pesanan
        $this->db->select('t.*, p.status_pesanan, p.id_pesanan');
        $this->db->from('tracking_pesanan t');
        $this->db->join('pesanan p', 'p.id_pesanan = t.id_pesanan');
        $this->db->where('p.id_customer', $id_customer);
        $this->db->where('t.is_read', 0);
        $this->db->order_by('t.tgl_update', 'ASC');
        return $this->db->get()->result();
    }
    
    public function mark_as_read($ids) {
        $this->db->where_in('id_tracking', $ids);
        return $this->db->update('tracking_pesanan', ['is_read' => 1]);
    }
}
