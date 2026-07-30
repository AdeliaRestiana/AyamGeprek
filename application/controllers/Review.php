<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_review');
        $this->load->model('M_pesanan');
    }

    /**
     * Submit / Edit Review via AJAX
     */
    public function submit_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode([
                'status'  => 'error',
                'title'   => 'Login Diperlukan',
                'message' => 'Silakan login terlebih dahulu untuk memberikan review.'
            ]);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $id_pesanan  = (int)$this->input->post('id_pesanan');
        $id_produk   = (int)$this->input->post('id_produk');
        $rating_val  = $this->input->post('rating');
        $review_text = trim($this->input->post('review'));

        // 1. Check order status (Must be 'Selesai' or 'Pesanan Selesai')
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);
        if (!$pesanan) {
            echo json_encode(['status' => 'error', 'title' => 'Error', 'message' => 'Pesanan tidak ditemukan.']);
            return;
        }

        $status_pesanan = $pesanan->status_pesanan;
        if ($status_pesanan != 'Selesai' && $status_pesanan != 'Pesanan Selesai') {
            echo json_encode([
                'status'  => 'error',
                'title'   => 'Belum Bisa Di-review',
                'message' => 'Review dapat diberikan setelah pesanan selesai.'
            ]);
            return;
        }

        // 2. Validasi Rating Bintang (Wajib dipiih 1-5)
        if (empty($rating_val) || !is_numeric($rating_val) || (int)$rating_val < 1 || (int)$rating_val > 5) {
            echo json_encode([
                'status'  => 'error',
                'title'   => 'Rating Belum Dipilih',
                'message' => 'Silakan pilih jumlah bintang terlebih dahulu.'
            ]);
            return;
        }
        $rating = (int)$rating_val;

        // 3. Validasi Ulasan (Wajib diisi)
        if (empty($review_text)) {
            echo json_encode([
                'status'  => 'error',
                'title'   => 'Review Belum Diisi',
                'message' => 'Silakan tuliskan pengalaman Anda.'
            ]);
            return;
        }

        // Upload Foto (Opsional)
        $gambar = null;
        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path']   = './assets/images/reviews/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 5120; // 5MB
            $config['file_name']     = 'rev_' . time() . '_' . rand(100, 999);
            
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $up_data = $this->upload->data();
                $gambar = $up_data['file_name'];
            }
        }

        // Upload Video (Opsional, Max 30 Detik)
        $video = null;
        if (!empty($_FILES['video']['name'])) {
            $vconfig['upload_path']   = './assets/images/reviews/';
            $vconfig['allowed_types'] = 'mp4|webm|ogg';
            $vconfig['max_size']      = 15360; // 15MB
            $vconfig['file_name']     = 'vid_' . time() . '_' . rand(100, 999);
            $this->load->library('upload', $vconfig);

            if ($this->upload->do_upload('video')) {
                $vdata = $this->upload->data();
                $video = $vdata['file_name'];
            }
        }

        // Cek apakah review sudah ada
        $existing = $this->M_review->check_review_exists($id_pesanan, $id_produk, $id_customer);

        if ($existing) {
            // Edit Review Existing
            $update_data = [
                'rating'     => $rating,
                'review'     => $review_text,
                'status'     => 'tampil',
                'updated_at' => date('Y-m-d H:i:s')
            ];
            if ($gambar) $update_data['gambar'] = $gambar;
            if ($video)  $update_data['video']  = $video;

            $this->M_review->update_review($existing->id, $update_data);

            echo json_encode([
                'status'  => 'success',
                'title'   => 'Terima Kasih',
                'message' => 'Review berhasil diperbarui.'
            ]);
        } else {
            // Insert Review Baru
            $insert_data = [
                'order_id'    => $id_pesanan,
                'id_pesanan'  => $id_pesanan,
                'customer_id' => $id_customer,
                'id_customer' => $id_customer,
                'product_id'  => $id_produk,
                'id_produk'   => $id_produk,
                'rating'      => $rating,
                'review'      => $review_text,
                'gambar'      => $gambar,
                'video'       => $video,
                'status'      => 'tampil',
                'created_at'  => date('Y-m-d H:i:s')
            ];

            $this->M_review->insert_review($insert_data);

            echo json_encode([
                'status'  => 'success',
                'title'   => 'Terima Kasih',
                'message' => 'Review Anda berhasil dikirim.'
            ]);
        }
    }

    /**
     * Filter Review pada Halaman Detail Produk via AJAX
     */
    public function filter_ajax() {
        header('Content-Type: application/json');

        $product_id  = (int)$this->input->post('product_id');
        $rating_star = $this->input->post('rating_star');

        $reviews = $this->M_review->get_reviews_by_product($product_id, $rating_star);

        $formatted = [];
        foreach ($reviews as $r) {
            $formatted[] = [
                'id'            => $r->id,
                'nama_customer' => htmlspecialchars($r->nama_customer ?: 'Pelanggan Maseko'),
                'foto_customer' => $r->foto_customer ? base_url('assets/img/profil/' . $r->foto_customer) : 'https://ui-avatars.com/api/?name=' . urlencode($r->nama_customer ?: 'User'),
                'rating'        => (int)$r->rating,
                'tgl_review'    => date('d M Y', strtotime($r->created_at)),
                'review'        => htmlspecialchars($r->review),
                'gambar'        => $r->gambar ? base_url('assets/images/reviews/' . $r->gambar) : null,
                'video'         => $r->video ? base_url('assets/images/reviews/' . $r->video) : null,
                'balasan_admin' => htmlspecialchars($r->balasan_admin ?: ''),
                'tgl_balasan'   => $r->tgl_balasan ? date('d M Y', strtotime($r->tgl_balasan)) : null
            ];
        }

        $stats = $this->M_review->get_product_rating_stats($product_id);

        echo json_encode([
            'status'  => 'success',
            'reviews' => $formatted,
            'stats'   => $stats
        ]);
    }
}
