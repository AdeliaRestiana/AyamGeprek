<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_produk');
    }

    public function index() {
        $data['title'] = 'Katalog Menu - Ayam Geprek Maseko';
        
        $kategori_id = $this->input->get('kat') ? $this->input->get('kat') : $this->input->get('kategori');
        $search = $this->input->get('search');
        
        $this->load->model('M_kategori');
        $data['produk'] = $this->M_produk->get_filtered_produk($kategori_id, $search);
        $data['kategori'] = $this->M_kategori->get_kategori_with_count();
        $data['selected_kategori'] = $kategori_id;
        $data['search_query'] = $search;
        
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
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/katalog', $data);
        $this->load->view('template/footer');
    }

    public function detail($id) {
        $data['produk'] = $this->M_produk->get_produk_by_id($id);
        $data['title'] = $data['produk'] ? $data['produk']->nama_produk . ' - Ayam Geprek Maseko' : 'Detail Produk';
        $data['topping'] = $this->M_produk->get_all_topping(true);
        
        $this->load->model('M_review');
        $data['reviews'] = $this->M_review->get_reviews_by_product($id);
        $data['rating_stats'] = $this->M_review->get_product_rating_stats($id);
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/detail_produk', $data);
        $this->load->view('template/footer');
    }
    public function fetch_produk() {
        if(!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $kategori_id = $this->input->post('kategori');
        $search = $this->input->post('search');

        $data['produk'] = $this->M_produk->get_filtered_produk($kategori_id, $search);
        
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
        $data['rating_counts'] = [];
        // Optional: Count reviews per product for modern UI
        // We will just use avg_ratings array for now, or mock review count in view.

        $html = $this->load->view('customer/partials/_katalog_cards', $data, TRUE);
        
        echo json_encode([
            'status' => 'success',
            'html' => $html,
            'count' => count($data['produk'])
        ]);
    }
}
