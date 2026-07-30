<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tracking extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pesanan');
        $this->load->model('M_tracking');
    }

    public function index() {
        $data['title'] = 'Tracking Pesanan - Ayam Geprek Maseko';
        $id_customer = $this->session->userdata('id_customer');
        $data['pesanan'] = $this->M_pesanan->get_pesanan_by_customer($id_customer);
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/tracking', $data);
        $this->load->view('template/footer');
    }

    public function detail($id_pesanan) {
        $id_customer = $this->session->userdata('id_customer');
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);

        if (!$pesanan || $pesanan->id_customer != $id_customer) {
            $this->session->set_flashdata('error', 'Pesanan tidak ditemukan atau Anda tidak memiliki akses.');
            redirect('tracking');
            return;
        }

        $data['title'] = 'Detail Tracking - Ayam Geprek Maseko';
        $data['tracking'] = $this->M_tracking->get_tracking($id_pesanan);
        $data['pesanan'] = $pesanan;
        
        $this->load->config('ors');
        $data['shop_lat'] = $this->config->item('shop_lat');
        $data['shop_lng'] = $this->config->item('shop_lng');
        
        $data['detail_pesanan'] = $this->M_pesanan->get_detail_pesanan($id_pesanan);
        $this->load->model('M_review');
        $reviews = $this->M_review->get_reviews_by_customer($this->session->userdata('id_customer'));
        $reviewed_products = [];
        foreach($reviews as $r) {
            if ($r->order_id == $id_pesanan) {
                $reviewed_products[$r->product_id] = $r;
            }
        }
        $data['reviewed_products'] = $reviewed_products;
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/tracking_detail', $data);
        $this->load->view('template/footer');
    }

    public function check_notifications() {
        if (ob_get_length()) ob_clean();
        $this->output->set_content_type('application/json');

        if(!$this->session->userdata('customer_login')) {
            $this->output->set_output(json_encode([
                'status'   => 'error', 
                'message'  => 'Sesi Anda telah berakhir. Silakan login kembali.',
                'redirect' => base_url('login?session_expired=1')
            ], JSON_UNESCAPED_UNICODE));
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        
        // Update status pesanan terjadwal jika sudah memasuki jam operasional
        $this->M_pesanan->check_and_update_scheduled_orders();
        
        $unread = $this->M_tracking->get_unread_notifications($id_customer);
        
        if (!empty($unread)) {
            $ids = [];
            foreach ($unread as $u) {
                $ids[] = $u->id_tracking;
            }
            $this->M_tracking->mark_as_read($ids);

            $this->output->set_output(json_encode([
                'status'        => 'success', 
                'notifications' => $unread
            ], JSON_UNESCAPED_UNICODE));
        } else {
            $this->output->set_output(json_encode(['status' => 'empty'], JSON_UNESCAPED_UNICODE));
        }
    }

    public function get_status_json($id_pesanan) {
        if(!$this->session->userdata('customer_login')) {
            echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
            return;
        }
        
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);
        if (!$pesanan || $pesanan->id_customer != $this->session->userdata('id_customer')) {
            echo json_encode(['status' => 'error', 'message' => 'Not found or forbidden']);
            return;
        }

        // Return current status, ETA, and distance
        echo json_encode([
            'status' => 'success',
            'status_pesanan' => $pesanan->status_pesanan,
            'estimasi_waktu' => $pesanan->estimasi_waktu,
            'jarak' => $pesanan->jarak
        ]);
    }

    public function pesanan_sampai() {
        if(!$this->session->userdata('customer_login')) {
            echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
            return;
        }

        $id_pesanan = $this->input->post('id_pesanan');
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);

        if (!$pesanan || $pesanan->id_customer != $this->session->userdata('id_customer')) {
            echo json_encode(['status' => 'error', 'message' => 'Not found or forbidden']);
            return;
        }

        if ($pesanan->status_pesanan == 'Sedang Dikirim' || $pesanan->status_pesanan == 'Diproses' || $pesanan->status_pesanan == 'Sedang Disiapkan') {
            // Update pesanan status & status_pembayaran
            $this->db->where('id_pesanan', $id_pesanan);
            $this->db->update('pesanan', [
                'status_pesanan'    => 'Pesanan Selesai',
                'status_pembayaran' => 'Berhasil'
            ]);

            // Insert tracking history
            $this->M_tracking->insert_tracking([
                'id_pesanan' => $id_pesanan,
                'status' => 'Selesai',
                'is_read' => 0, // Admin/Customer notification
                'keterangan' => json_encode(['alasan' => 'Pesanan telah sampai di tujuan.'])
            ]);

            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid status']);
        }
    }
}
