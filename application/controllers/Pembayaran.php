<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pembayaran');
    }

    public function bayar($id_pesanan) {
        $data['title'] = 'Pembayaran - Ayam Geprek Maseko';
        $data['id_pesanan'] = $id_pesanan;
        
        $this->load->model('M_pesanan');
        $id_customer = $this->session->userdata('id_customer');
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);

        if (!$pesanan || $pesanan->id_customer != $id_customer) {
            $this->session->set_flashdata('error', 'Pesanan tidak ditemukan atau Anda tidak memiliki akses.');
            redirect('tracking');
            return;
        }

        $detail_pesanan = $this->M_pesanan->get_detail_pesanan($id_pesanan);

        // Initialize Midtrans
        $this->config->load('midtrans');
        \Midtrans\Config::$serverKey = $this->config->item('midtrans_server_key');
        \Midtrans\Config::$isProduction = $this->config->item('midtrans_is_production');
        \Midtrans\Config::$isSanitized = $this->config->item('midtrans_is_sanitized');
        \Midtrans\Config::$is3ds = $this->config->item('midtrans_is_3ds');

        // Populate items
        $item_details = [];
        foreach ($detail_pesanan as $detail) {
            $h_nasi = isset($detail->harga_jenis_nasi) ? (int)$detail->harga_jenis_nasi : 0;
            $h_bagian = isset($detail->harga_bagian_menu) ? (int)$detail->harga_bagian_menu : 0;
            $h_topping = isset($detail->harga_topping) ? (int)$detail->harga_topping : 0;
            $h_minuman = isset($detail->harga_tambahan_minuman) ? (int)$detail->harga_tambahan_minuman : 0;
            $harga_satuan = (int)$detail->harga_satuan + $h_nasi + $h_bagian + $h_topping + $h_minuman;
            $item_details[] = [
                'id' => $detail->id_produk,
                'price' => $harga_satuan,
                'quantity' => $detail->qty,
                'name' => $detail->nama_produk
            ];
        }

        // Add delivery fee if any (jarak can be used, for example flat rate or per km. If already in total, we can just add a single line or make sure total matches)
        // Wait, pesanan->total_harga is the total. Let's make sure the sum of items equals total_harga.
        // In Checkout, total is sum(harga_item * qty). Delivery fee seems not added to total_harga currently.
        // Let's just pass the total_harga directly to transaction_details.

        $transaction_details = [
            'order_id' => $id_pesanan,
            'gross_amount' => $pesanan->total_harga, 
        ];

        $customer_details = [
            'first_name' => $pesanan->nama,
            'email' => $pesanan->email,
            'phone' => $pesanan->no_telp,
        ];

        $transaction = [
            'transaction_details' => $transaction_details,
            'customer_details' => $customer_details,
            'item_details' => $item_details,
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($transaction);
            $data['snapToken'] = $snapToken;
            $data['clientKey'] = $this->config->item('midtrans_client_key');
        } catch (Exception $e) {
            $data['snapToken'] = '';
            $data['clientKey'] = '';
            $this->session->set_flashdata('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }

        $data['pesanan'] = $pesanan;
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/pembayaran', $data);
        $this->load->view('template/footer');
    }

    // This method handles the Midtrans webhook notification
    public function notification() {
        $this->config->load('midtrans');
        \Midtrans\Config::$serverKey = $this->config->item('midtrans_server_key');
        \Midtrans\Config::$isProduction = $this->config->item('midtrans_is_production');

        try {
            $notif = new \Midtrans\Notification();
        } catch (\Exception $e) {
            echo "Failed";
            return;
        }

        $transaction = $notif->transaction_status;
        $type = $notif->payment_type;
        $order_id = $notif->order_id;
        $fraud = $notif->fraud_status;

        $status = '';

        if ($transaction == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $status = 'Menunggu Verifikasi';
                } else {
                    $status = 'Diproses';
                }
            }
        } else if ($transaction == 'settlement') {
            $status = 'Diproses';
        } else if ($transaction == 'pending') {
            $status = 'Menunggu Pembayaran';
        } else if ($transaction == 'deny') {
            $status = 'Dibatalkan';
        } else if ($transaction == 'expire') {
            $status = 'Dibatalkan';
        } else if ($transaction == 'cancel') {
            $status = 'Dibatalkan';
        }

        if ($status != '') {
            $this->load->model('M_pesanan');
            $this->M_pesanan->update_status($order_id, $status);

            // Record into pembayaran table if successful
            if ($status == 'Diproses') {
                $data_pembayaran = [
                    'id_pesanan' => $order_id,
                    'jumlah_bayar' => $notif->gross_amount,
                    'tgl_bayar' => date('Y-m-d H:i:s'),
                    'bukti_transfer' => 'midtrans_' . $type,
                    'status_pembayaran' => 'Lunas'
                ];
                
                // check if already exists
                $existing = $this->M_pembayaran->get_pembayaran($order_id);
                if (!$existing) {
                    $this->M_pembayaran->insert_pembayaran($data_pembayaran);
                }
            }
        }

        echo "OK";
    }
}
