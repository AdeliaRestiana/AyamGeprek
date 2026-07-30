<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller — Base controller untuk semua controller.
 */
class MY_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Otomatis cek dan update status pesanan terjadwal pada setiap request
        $this->load->model('M_pesanan');
        $this->M_pesanan->check_and_update_scheduled_orders();
    }
}

/**
 * Customer_Controller — Base controller/middleware terpusat untuk semua controller customer
 * yang membutuhkan autentikasi (Profile, Keranjang, Checkout, Favorit, Tracking, Pembayaran, Review, Bantuan).
 *
 * Fitur Keamanan & Performa:
 *   - Pengecekan session customer_login secara terpusat.
 *   - Menolak akses unauthenticated / session expired.
 *   - Deteksi AJAX request → return JSON error dengan status, message, dan redirect URL.
 *   - Menyimpan intended_url untuk redirect setelah login berhasil (redirect after login).
 *   - Set flashdata "Silakan login terlebih dahulu." untuk navigasi biasa.
 *   - Set anti-cache headers agar browser tidak menyimpan cache halaman terproteksi setelah logout.
 */
class Customer_Controller extends MY_Controller {

    public function __construct() {
        parent::__construct();

        // Redirect Admin yang mencoba membuka halaman terproteksi customer ke Dashboard Admin
        if ($this->session->userdata('role') === 'admin' && $this->session->userdata('status_login') === true) {
            redirect('admin');
            exit;
        }

        // Pengecekan session customer login secara terpusat
        if ($this->session->userdata('customer_login') !== true) {

            $uri = strtolower($_SERVER['REQUEST_URI'] ?? '');

            // Deteksi apakah request berasal dari AJAX atau endpoint API JSON
            if ($this->input->is_ajax_request() || 
                strpos($uri, 'check_notifications') !== false || 
                strpos($uri, 'get_status_json') !== false ||
                strpos($uri, 'pesanan_sampai') !== false ||
                strpos($uri, '_async') !== false ||
                strpos($uri, 'json') !== false) {
                
                header('Content-Type: application/json');
                echo json_encode([
                    'status'   => 'error',
                    'message'  => 'Sesi Anda telah berakhir. Silakan login kembali.',
                    'redirect' => base_url('login?session_expired=1')
                ]);
                exit;
            }

            // Simpan intended_url untuk redirect setelah login
            $intended_url = current_url();
            if (!empty($_SERVER['QUERY_STRING'])) {
                $intended_url .= '?' . $_SERVER['QUERY_STRING'];
            }

            // Pastikan intended_url bukan halaman login/logout/auth/endpoint JSON
            if (strpos($intended_url, 'login') === false && 
                strpos($intended_url, 'logout') === false && 
                strpos($intended_url, 'auth') === false &&
                strpos($intended_url, 'check_notifications') === false &&
                strpos($intended_url, 'get_status_json') === false &&
                strpos($intended_url, 'pesanan_sampai') === false &&
                strpos($intended_url, 'async') === false) {
                $this->session->set_userdata('intended_url', $intended_url);
            }

            // Set flashdata notifikasi untuk halaman biasa
            $this->session->set_flashdata('warning', 'Sesi Anda telah berakhir. Silakan login kembali.');
            $this->session->set_flashdata('error', 'Sesi Anda telah berakhir. Silakan login kembali.');

            redirect('login?session_expired=1');
            exit;
        }

        // Anti-cache headers — mencegah browser menampilkan halaman terproteksi dari cache
        // ketika tombol Back ditekan setelah logout
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');
    }
}
