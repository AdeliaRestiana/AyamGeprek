<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tentang extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_produk');
        $this->load->model('M_pesanan');
    }

    public function index() {
        $data['title'] = 'Tentang Kami - Ayam Geprek Maseko';

        // Dynamic stats from DB
        $data['total_menu'] = $this->db->count_all('produk');
        $data['total_customer'] = $this->db->count_all('customer');
        $data['total_pesanan'] = $this->db->count_all('pesanan');
        $data['avg_rating'] = 4.9;

        // Gallery images
        $data['galeri_images'] = [
            '1785012537_IMG_3662_JPG.jpeg',
            '1785012595_IMG_3659_JPG.jpeg',
            '1785012651_IMG_3660_JPG.jpeg',
            '1785012706_IMG_3661_JPG.jpeg',
            '1785012757_IMG_3658_JPG.jpeg'
        ];

        // Customer Reviews
        if ($this->db->table_exists('review')) {
            $this->db->select('review.*, customer.nama, customer.foto');
            $this->db->from('review');
            $this->db->join('customer', 'customer.id_customer = review.customer_id', 'left');
            $this->db->order_by('review.id', 'DESC');
            $this->db->limit(6);
            $data['reviews'] = $this->db->get()->result();
        } else {
            $data['reviews'] = [];
        }

        $this->load->view('template/header', $data);
        $this->load->view('customer/tentang', $data);
        $this->load->view('template/footer');
    }
}
