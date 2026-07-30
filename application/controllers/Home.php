<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        // Auto import database jika tabel produk belum ada
        if (!$this->db->table_exists('produk')) {
            $sql = file_get_contents(FCPATH . 'database.sql');
            $sqls = explode(';', $sql);
            foreach ($sqls as $statement) {
                $statement = trim($statement);
                if (!empty($statement)) {
                    $this->db->query($statement);
                }
            }
        }
        $this->load->model('M_produk');
        $this->load->model('M_promo');
        $this->load->model('M_kategori');
        $this->load->model('M_banner');
    }

    public function index() {
        $data['title'] = 'Home - Ayam Geprek Maseko';
        
        // Ambil data Banners untuk Hero Slider
        $data['banners'] = $this->M_banner->get_active_banners();
        
        // Ambil data untuk Landing Page
        $data['promo'] = $this->M_promo->get_active_promo();
        $data['kategori'] = $this->M_kategori->get_kategori_with_count();
        
        // Menu Terfavorit (Limit 8)
        $this->db->limit(8);
        $data['produk'] = $this->M_produk->get_all_produk();
        
        $id_customer = $this->session->userdata('id_customer');
        $data['favorit_ids'] = [];
        if ($id_customer) {
            $this->load->model('M_favorit');
            $favorits = $this->M_favorit->get_favorit_customer($id_customer);
            foreach($favorits as $f) {
                $data['favorit_ids'][] = $f->id_produk;
            }
        }
        
        $this->load->model('M_review');
        $data['avg_ratings'] = $this->M_review->get_all_product_avg_ratings();
        $data['recent_reviews'] = $this->M_review->get_recent_reviews(5);
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/home', $data);
        $this->load->view('template/footer');
    }

    public function get_produk_by_kategori() {
        $kategori = $this->input->post('kategori');
        
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori');
        
        if (!empty($kategori) && $kategori !== 'Semua') {
            $this->db->where('kategori.nama_kategori', $kategori);
        }
        
        $this->db->order_by('produk.id_produk', 'DESC');
        $produk = $this->db->get()->result();
        
        echo json_encode($produk);
    }

    public function get_search_produk() {
        $q = $this->input->post('q');
        
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori');
        
        if (!empty($q)) {
            $this->db->group_start();
            $this->db->like('produk.nama_produk', $q);
            $this->db->or_like('kategori.nama_kategori', $q);
            $this->db->or_like('produk.harga', $q);
            $this->db->group_end();
        }
        
        $this->db->limit(10);
        $produk = $this->db->get('produk')->result();
        
        echo json_encode($produk);
    }

    public function tentang() {
        redirect('tentang');
    }
}
