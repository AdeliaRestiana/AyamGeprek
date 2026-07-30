<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catering extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_catering');
    }

    public function index() {
        $data['title'] = 'Pesan Catering - Ayam Geprek Maseko';
        $data['paket_list'] = $this->M_catering->get_paket_list();

        $id_customer = $this->session->userdata('id_customer');
        if ($id_customer) {
            $this->load->model('M_customer');
            $data['customer'] = $this->M_customer->get_customer($id_customer);
        } else {
            $data['customer'] = null;
        }

        $this->load->view('template/header', $data);
        $this->load->view('customer/catering', $data);
        $this->load->view('template/footer');
    }

    /**
     * Hitung Estimasi Harga Real-time via AJAX
     */
    public function hitung_harga_ajax() {
        header('Content-Type: application/json');

        $nama_paket   = trim($this->input->post('nama_paket'));
        $jumlah_porsi = (int)$this->input->post('jumlah_porsi');

        if (empty($nama_paket) || $jumlah_porsi <= 0) {
            echo json_encode([
                'status'        => 'error',
                'harga_satuan'  => 0,
                'total_harga'   => 0,
                'formatted'     => 'Rp 0'
            ]);
            return;
        }

        // Tentukan harga per porsi berdasarkan paket
        $harga_satuan = 25000;
        $min_porsi = 20;

        $paket_obj = $this->M_catering->get_paket_by_name($nama_paket);
        if ($paket_obj) {
            $harga_satuan = (int)$paket_obj->harga;
            $min_porsi    = (int)$paket_obj->min_porsi;
        } else {
            if ($nama_paket == 'Paket Silver') { $harga_satuan = 25000; $min_porsi = 30; }
            else if ($nama_paket == 'Paket Gold') { $harga_satuan = 35000; $min_porsi = 30; }
            else if ($nama_paket == 'Paket Platinum') { $harga_satuan = 45000; $min_porsi = 50; }
            else if ($nama_paket == 'Custom Paket') { $harga_satuan = 30000; $min_porsi = 20; }
        }

        $total_harga = $harga_satuan * $jumlah_porsi;

        echo json_encode([
            'status'        => 'success',
            'nama_paket'    => $nama_paket,
            'harga_satuan'  => $harga_satuan,
            'jumlah_porsi'  => $jumlah_porsi,
            'min_porsi'     => $min_porsi,
            'total_harga'   => $total_harga,
            'formatted_harga_satuan' => 'Rp ' . number_format($harga_satuan, 0, ',', '.'),
            'formatted_total_harga'  => 'Rp ' . number_format($total_harga, 0, ',', '.')
        ]);
    }

    /**
     * Checkout / Proses Pemesanan Catering via AJAX
     */
    public function proses_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode([
                'status'   => 'error',
                'title'    => 'Login Diperlukan',
                'message'  => 'Silakan login terlebih dahulu untuk melakukan pemesanan catering.',
                'redirect' => base_url('login')
            ]);
            return;
        }

        $id_customer      = $this->session->userdata('id_customer');
        $nama_pemesan     = trim($this->input->post('nama_pemesan'));
        $no_telp          = trim($this->input->post('no_telp'));
        $email            = trim($this->input->post('email'));
        $tgl_acara        = trim($this->input->post('tgl_acara'));
        $jam_acara        = trim($this->input->post('jam_acara'));
        $alamat_lengkap   = trim($this->input->post('alamat_lengkap'));
        $lokasi_maps      = trim($this->input->post('lokasi_maps'));
        $jenis_acara      = trim($this->input->post('jenis_acara'));
        $nama_paket       = trim($this->input->post('nama_paket'));
        $jumlah_porsi_raw = $this->input->post('jumlah_porsi');
        $catatan_tambahan = trim($this->input->post('catatan_tambahan'));

        // 1. Validasi Kelengkapan Field
        if (empty($nama_pemesan) || empty($no_telp) || empty($email) || empty($tgl_acara) || 
            empty($jam_acara) || empty($alamat_lengkap) || empty($jenis_acara) || 
            empty($nama_paket) || $jumlah_porsi_raw === '' || $jumlah_porsi_raw === null) {
            echo json_encode([
                'status'  => 'error',
                'title'   => 'Data Belum Lengkap',
                'message' => 'Silakan lengkapi seluruh data pemesanan catering.'
            ]);
            return;
        }

        // 2. Validasi Jumlah Porsi (Harus Angka Valid)
        if (!is_numeric($jumlah_porsi_raw) || (int)$jumlah_porsi_raw <= 0) {
            echo json_encode([
                'status'  => 'error',
                'title'   => 'Jumlah Tidak Valid',
                'message' => 'Jumlah porsi hanya boleh berupa angka.'
            ]);
            return;
        }
        $jumlah_porsi = (int)$jumlah_porsi_raw;

        // 3. Validasi Tanggal Acara (Tidak Boleh Kurang dari Hari Ini)
        $today = date('Y-m-d');
        if ($tgl_acara < $today) {
            echo json_encode([
                'status'  => 'error',
                'title'   => 'Tanggal Tidak Valid',
                'message' => 'Tanggal acara tidak boleh kurang dari tanggal hari ini.'
            ]);
            return;
        }

        // Hitung harga per porsi
        $harga_satuan = 25000;
        $paket_obj = $this->M_catering->get_paket_by_name($nama_paket);
        if ($paket_obj) {
            $harga_satuan = (int)$paket_obj->harga;
        } else {
            if ($nama_paket == 'Paket Silver') { $harga_satuan = 25000; }
            else if ($nama_paket == 'Paket Gold') { $harga_satuan = 35000; }
            else if ($nama_paket == 'Paket Platinum') { $harga_satuan = 45000; }
            else if ($nama_paket == 'Custom Paket') { $harga_satuan = 30000; }
        }

        $total_harga = $harga_satuan * $jumlah_porsi;
        $no_catering = $this->M_catering->generate_no_catering();

        $data = [
            'id_customer'      => $id_customer,
            'no_catering'      => $no_catering,
            'nama_pemesan'     => $nama_pemesan,
            'no_telp'          => $no_telp,
            'email'            => $email,
            'tgl_acara'        => $tgl_acara,
            'jam_acara'        => $jam_acara,
            'alamat_lengkap'   => $alamat_lengkap,
            'lokasi_maps'      => $lokasi_maps,
            'jenis_acara'      => $jenis_acara,
            'nama_paket'       => $nama_paket,
            'harga_satuan'     => $harga_satuan,
            'jumlah_porsi'     => $jumlah_porsi,
            'total_harga'      => $total_harga,
            'catatan_tambahan' => $catatan_tambahan,
            'status'           => 'Menunggu Konfirmasi',
            'created_at'       => date('Y-m-d H:i:s')
        ];

        $insert_id = $this->M_catering->insert_catering($data);

        if ($insert_id) {
            echo json_encode([
                'status'      => 'success',
                'title'       => 'Berhasil',
                'message'     => 'Permintaan catering berhasil dikirim.',
                'no_catering' => $no_catering,
                'redirect'    => base_url('profile?tab=catering')
            ]);
        } else {
            echo json_encode([
                'status'  => 'error',
                'title'   => 'Gagal',
                'message' => 'Terjadi kesalahan sistem saat menyimpan data catering.'
            ]);
        }
    }

    /**
     * Ambil riwayat catering customer untuk Profile via AJAX
     */
    public function riwayat_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $riwayat     = $this->M_catering->get_catering_by_customer($id_customer);

        $formatted = [];
        foreach ($riwayat as $r) {
            $formatted[] = [
                'id_catering'      => $r->id_catering,
                'no_catering'      => $r->no_catering ?: ('CAT-' . $r->id_catering),
                'tgl_pesan'        => date('d M Y H:i', strtotime($r->created_at ?: date('Y-m-d H:i:s'))),
                'tgl_acara'        => date('d M Y', strtotime($r->tgl_acara)) . ' ' . $r->jam_acara,
                'jenis_acara'      => $r->jenis_acara,
                'nama_paket'       => $r->nama_paket ?: 'Paket Catering',
                'jumlah_porsi'     => (int)$r->jumlah_porsi,
                'harga_satuan'     => 'Rp ' . number_format($r->harga_satuan, 0, ',', '.'),
                'total_harga'      => (int)$r->total_harga,
                'total_harga_formatted' => 'Rp ' . number_format($r->total_harga, 0, ',', '.'),
                'status'           => $r->status ?: 'Menunggu Konfirmasi',
                'alamat_lengkap'   => $r->alamat_lengkap,
                'lokasi_maps'      => $r->lokasi_maps,
                'catatan_tambahan' => $r->catatan_tambahan
            ];
        }

        echo json_encode([
            'status' => 'success',
            'data'   => $formatted
        ]);
    }

    /**
     * Detail Catering untuk Modal Customer
     */
    public function detail_ajax($id_catering) {
        header('Content-Type: application/json');
        $id_customer = $this->session->userdata('id_customer');
        $c = $this->M_catering->get_catering_by_id($id_catering);

        if (!$c || ($c->id_customer != $id_customer && $this->session->userdata('role') !== 'admin')) {
            echo json_encode(['status' => 'error', 'message' => 'Data catering tidak ditemukan.']);
            return;
        }

        echo json_encode([
            'status' => 'success',
            'data'   => [
                'id_catering'      => $c->id_catering,
                'no_catering'      => $c->no_catering ?: ('CAT-' . $c->id_catering),
                'nama_pemesan'     => $c->nama_pemesan,
                'no_telp'          => $c->no_telp,
                'email'            => $c->email,
                'tgl_acara'        => date('d M Y', strtotime($c->tgl_acara)),
                'jam_acara'        => $c->jam_acara,
                'jenis_acara'      => $c->jenis_acara,
                'nama_paket'       => $c->nama_paket,
                'jumlah_porsi'     => (int)$c->jumlah_porsi,
                'harga_satuan'     => 'Rp ' . number_format($c->harga_satuan, 0, ',', '.'),
                'total_harga'      => 'Rp ' . number_format($c->total_harga, 0, ',', '.'),
                'alamat_lengkap'   => $c->alamat_lengkap,
                'lokasi_maps'      => $c->lokasi_maps,
                'catatan_tambahan' => $c->catatan_tambahan,
                'status'           => $c->status,
                'created_at'       => date('d M Y H:i', strtotime($c->created_at))
            ]
        ]);
    }
}
