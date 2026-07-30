<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bantuan extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_bantuan');
    }

    public function index() {
        $data['title'] = 'Pusat Bantuan - Ayam Geprek Maseko';
        $customer_id = $this->session->userdata('id_customer');
        $data['tickets'] = $this->M_bantuan->get_tickets($customer_id);
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/bantuan', $data);
        $this->load->view('template/footer');
    }

    public function get_chat() {
        $ticket_id = $this->input->post('ticket_id');
        $customer_id = $this->session->userdata('id_customer');
        
        $ticket = $this->M_bantuan->get_ticket_by_id($ticket_id);
        if(!$ticket || $ticket->customer_id != $customer_id) {
            echo json_encode(['status' => 'error', 'message' => 'Tiket tidak ditemukan atau akses ditolak.']);
            return;
        }

        // Mark as read when opening chat
        $this->M_bantuan->mark_as_read($ticket_id, 'customer');

        $messages = $this->M_bantuan->get_messages($ticket_id);
        
        echo json_encode(['status' => 'success', 'ticket' => $ticket, 'messages' => $messages]);
    }

    public function send() {
        $ticket_id = $this->input->post('ticket_id');
        $message = $this->input->post('message');
        $customer_id = $this->session->userdata('id_customer');

        $ticket = $this->M_bantuan->get_ticket_by_id($ticket_id);
        if(!$ticket || $ticket->customer_id != $customer_id) {
            echo json_encode(['status' => 'error', 'message' => 'Tiket tidak ditemukan.']);
            return;
        }

        if(trim($message) == '') {
            echo json_encode(['status' => 'error', 'message' => 'Pesan tidak boleh kosong.']);
            return;
        }

        $data = [
            'ticket_id' => $ticket_id,
            'sender_type' => 'customer',
            'sender_id' => $customer_id,
            'message' => $message,
            'is_read' => 0
        ];

        $this->M_bantuan->send_message($data);
        echo json_encode(['status' => 'success', 'message' => 'Pesan terkirim.']);
    }

    public function create() {
        $judul = $this->input->post('judul');
        $kategori = $this->input->post('kategori');
        $pesan = $this->input->post('pesan');
        $customer_id = $this->session->userdata('id_customer');

        if(empty($judul) || empty($kategori) || empty($pesan)) {
            echo json_encode(['status' => 'error', 'message' => 'Semua field harus diisi.']);
            return;
        }

        $ticket_data = [
            'customer_id' => $customer_id,
            'kategori' => $kategori,
            'judul' => $judul,
            'status' => 'Menunggu Balasan'
        ];

        $ticket_id = $this->M_bantuan->create_ticket($ticket_data);

        if($ticket_id) {
            $msg_data = [
                'ticket_id' => $ticket_id,
                'sender_type' => 'customer',
                'sender_id' => $customer_id,
                'message' => $pesan,
                'is_read' => 0
            ];
            $this->M_bantuan->send_message($msg_data);
            echo json_encode(['status' => 'success', 'message' => 'Percakapan berhasil dibuat.', 'ticket_id' => $ticket_id]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal membuat percakapan.']);
        }
    }

    public function stats() {
        $customer_id = $this->session->userdata('id_customer');
        $stats = $this->M_bantuan->get_notification_stats($customer_id);
        echo json_encode(['status' => 'success', 'data' => $stats]);
    }

    public function get_ai_history() {
        $customer_id = $this->session->userdata('id_customer');
        $history = $this->M_bantuan->get_ai_chat_history($customer_id);
        echo json_encode(['status' => 'success', 'history' => $history]);
    }

    public function ask_bot() {
        $customer_id = $this->session->userdata('id_customer');
        $user_message = trim($this->input->post('message'));
        $category = trim($this->input->post('category'));

        if (empty($user_message)) {
            echo json_encode(['status' => 'error', 'message' => 'Pesan tidak boleh kosong.']);
            return;
        }

        // Save customer message to DB
        $this->M_bantuan->save_ai_chat_message($customer_id, 'customer', $user_message);

        // Call Gemini API
        $api_res = $this->call_gemini_api($user_message, $category);
        
        if ($api_res['success'] && !empty($api_res['text'])) {
            $bot_reply = $api_res['text'];
        } else {
            // Smart Fallback if API key rate limited or error occurs
            $bot_reply = $this->get_smart_fallback($user_message, $category);
        }

        // Save Bot response to DB
        $this->M_bantuan->save_ai_chat_message($customer_id, 'bot', $bot_reply);

        echo json_encode([
            'status' => 'success',
            'bot_message' => $bot_reply
        ]);
    }

    private function get_gemini_api_key() {
        // 1. Try getenv
        $key = getenv('GEMINI_API_KEY');
        if (!empty($key)) return $key;

        // 2. Parse .env file
        $env_file = FCPATH . '.env';
        if (file_exists($env_file)) {
            $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if (strpos($line, '#') === 0) continue;
                if (strpos($line, '=') !== false) {
                    list($k, $v) = explode('=', $line, 2);
                    if (trim($k) === 'GEMINI_API_KEY') {
                        return trim($v, " \t\n\r\0\x0B\"'");
                    }
                }
            }
        }
        return '';
    }

    private function call_gemini_api($user_message, $category = '') {
        $api_key = $this->get_gemini_api_key();
        
        if (empty($api_key)) {
            return ['success' => false, 'error' => 'API Key tidak ditemukan.'];
        }

        $system_instruction = "Kamu adalah MasekoBot, Customer Service AI resmi Ayam Geprek Maseko yang ramah, cepat, dan sopan dalam Bahasa Indonesia.
Tugasmu adalah membantu pelanggan Ayam Geprek Maseko mengenai menu makanan (🍗 Ayam, 🐟 Ikan, 🥤 Minuman, 🍟 Snack, 🍚 Nasi), level sambal (Level 0 - 5), paket catering, promo, voucher, dan cara pemesanan.
ATURAN PENTING:
1. Selalu gunakan Bahasa Indonesia yang ramah, sopan, dan hangat dengan nada khas Maseko.
2. Jika pertanyaan memerlukan pengecekan data spesifik (seperti status pesanan detail, masalah saldo/refund, perbaikan akun, atau konfirmasi pembayaran yang butuh verifikasi data pribadi), sarankan pelanggan dengan ramah untuk menekan tombol '💬 Chat dengan Admin'.
3. Jangan memberikan informasi palsu atau mengarang data. Tetap fokus pada seputar layanan Ayam Geprek Maseko.";

        $models = ['gemini-2.0-flash', 'gemini-1.5-flash', 'gemini-2.5-flash-lite'];
        
        foreach ($models as $model) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($api_key);
            
            $payload = [
                "systemInstruction" => [
                    "parts" => [
                        ["text" => $system_instruction]
                    ]
                ],
                "contents" => [
                    [
                        "role" => "user",
                        "parts" => [
                            ["text" => "Kategori: " . ($category ?: "Umum") . "\nPertanyaan Pelanggan: " . $user_message]
                        ]
                    ]
                ]
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_TIMEOUT, 8);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if ($http_code == 200) {
                $json = json_decode($response, true);
                if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
                    return [
                        'success' => true,
                        'text' => trim($json['candidates'][0]['content']['parts'][0]['text'])
                    ];
                }
            }
        }

        return ['success' => false, 'error' => 'Gagal menghubungi Gemini API.'];
    }

    private function get_smart_fallback($user_message, $category = '') {
        $msg_lower = strtolower($user_message);
        
        if (strpos($msg_lower, 'menu') !== false || strpos($msg_lower, 'makanan') !== false || $category == 'Menu & Catering') {
            return "Halo kak! 🍗 Kami menyediakan menu lezat seperti Ayam Geprek, Ikan, Minuman, Snack, dan Nasi. Kamu juga bisa memilih Level Sambal (Level 0 - 5) dan Tambahan Topping sesuai selera! Silakan cek halaman Katalog untuk melihat daftar menu selengkapnya.";
        } else if (strpos($msg_lower, 'promo') !== false || strpos($msg_lower, 'voucher') !== false || $category == 'Promo & Voucher') {
            return "Halo kak! 🎁 Promo & Voucher menarik bisa kamu klaim di halaman Promo. Pastikan membaca syarat & ketentuan promo agar voucher dapat digunakan saat checkout!";
        } else if (strpos($msg_lower, 'pesanan') !== false || strpos($msg_lower, 'kirim') !== false || $category == 'Pesanan & Pengiriman') {
            return "Halo kak! 🛵 Untuk mengecek status pesanan atau kendala pengiriman secara akurat, silakan buka menu 'Pesanan Saya' di Profil Anda. Jika ada kendala khusus, tekan tombol '💬 Chat dengan Admin' di bawah ya!";
        } else if (strpos($msg_lower, 'bayar') !== false || strpos($msg_lower, 'pembayaran') !== false || $category == 'Pembayaran') {
            return "Halo kak! 💳 Kami mendukung pembayaran COD dan Transfer/Midtrans. Jika terjadi masalah pembayaran gagal atau refund, silakan tekan tombol '💬 Chat dengan Admin' untuk pengecekan data transaksi Anda.";
        } else if (strpos($msg_lower, 'akun') !== false || strpos($msg_lower, 'password') !== false || $category == 'Akun Saya') {
            return "Halo kak! 👤 Kamu bisa memperbarui data diri, foto profil, dan kata sandi di halaman Profil Saya. Jika mengalami kendala akun atau lupa password, kamu bisa menghubungi Admin kami melalui tombol di bawah.";
        } else {
            return "Halo kak! 👋 Selamat datang di Layanan Pelanggan Ayam Geprek Maseko. Untuk bantuan lebih lanjut mengenai pesanan, pembayaran, atau pertanyaan spesifik Anda, silakan tekan tombol '💬 Chat dengan Admin' di bawah ini ya!";
        }
    }
}
