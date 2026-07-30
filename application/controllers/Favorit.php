<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Favorit extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_favorit');
    }

    public function index() {
        $data['title'] = 'Favorit Saya - Ayam Geprek Maseko';
        $id_customer = $this->session->userdata('id_customer');
        $data['favorit'] = $this->M_favorit->get_favorit_customer($id_customer);
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/favorit', $data);
        $this->load->view('template/footer');
    }

    public function toggle() {
        header('Content-Type: application/json');
        $product_id = $this->input->post('product_id');
        $id_customer = $this->session->userdata('id_customer');

        if ($id_customer && $product_id) {
            $result = $this->M_favorit->toggle_favorit($id_customer, $product_id);
            $total_favorit = $this->M_favorit->count_favorit_customer($id_customer);
            echo json_encode([
                'status'        => 'success', 
                'action'        => $result,
                'total_favorit' => $total_favorit
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu atau pilih produk yang valid.']);
        }
    }
}
