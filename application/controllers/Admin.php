<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_produk');
        $this->load->model('M_pesanan');
        $this->load->model('M_pembayaran');
        $this->load->model('M_inventori');
        $this->load->model('M_catering');
        
        if ($this->session->userdata('status_login') !== true || $this->session->userdata('role') !== 'admin') {
            if ($this->session->userdata('customer_login') === true) {
                $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses ke halaman admin.');
            }
            redirect('login');
            return;
        }
        
        // Prevent caching
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function index() {
        $data['title'] = 'Dashboard Admin';
        $stats = $this->M_pesanan->get_dashboard_stats();
        $inv_stats = $this->M_inventori->get_inventory_stats();
        
        $data['total_produk']        = $stats['total_produk'];
        $data['total_customer']      = $stats['total_customer'];
        $data['total_pesanan']       = isset($stats['total_pesanan']) ? $stats['total_pesanan'] : 0;
        $data['pesanan_hari_ini']    = $stats['pesanan_hari_ini'];
        $data['pendapatan_hari_ini']  = $stats['pendapatan_hari_ini'];
        $data['pendapatan_bulanan']   = isset($stats['pendapatan_bulanan']) ? $stats['pendapatan_bulanan'] : 0;
        $data['pesanan_diproses']    = $stats['pesanan_diproses'];
        $data['pesanan_terjadwal']   = isset($stats['pesanan_terjadwal']) ? $stats['pesanan_terjadwal'] : 0;
        $data['pesanan_selesai']     = $stats['pesanan_selesai'];
        $data['menu_terlaris']       = $stats['menu_terlaris'];
        $data['kategori_terlaris']   = isset($stats['kategori_terlaris']) ? $stats['kategori_terlaris'] : 'Belum ada data';
        
        $data['total_inventori']               = $inv_stats['total_inventori'];
        $data['total_nilai_inventori']         = $inv_stats['total_nilai_inventori'];
        $data['total_nilai_inventori_formatted'] = $inv_stats['total_nilai_inventori_formatted'];
        $data['total_barang']                  = $inv_stats['total_barang'];
        $data['barang_hampir_habis']           = $inv_stats['barang_hampir_habis'];
        $data['barang_habis']                  = $inv_stats['barang_habis'];

        $data['revenue_chart'] = $this->M_pesanan->get_revenue_chart_data();
        $data['category_chart'] = $this->M_pesanan->get_category_chart_data();
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('template/admin_footer');
    }

    public function dashboard_realtime_ajax() {
        header('Content-Type: application/json');

        $this->load->model('M_promo');
        $this->M_promo->auto_update_expired_promos();

        $stats          = $this->M_pesanan->get_dashboard_stats();
        $inv_stats      = $this->M_inventori->get_inventory_stats();
        $revenue_chart  = $this->M_pesanan->get_revenue_chart_data();
        $category_chart = $this->M_pesanan->get_category_chart_data();

        $stats['pendapatan_hari_ini_formatted'] = 'Rp ' . number_format($stats['pendapatan_hari_ini'], 0, ',', '.');
        $stats['pendapatan_bulanan_formatted']  = 'Rp ' . number_format($stats['pendapatan_bulanan'], 0, ',', '.');
        $stats['total_pendapatan_formatted']    = 'Rp ' . number_format(isset($stats['total_pendapatan']) ? $stats['total_pendapatan'] : 0, 0, ',', '.');

        $stats['total_inventori']               = $inv_stats['total_inventori'];
        $stats['total_nilai_inventori']         = $inv_stats['total_nilai_inventori'];
        $stats['total_nilai_inventori_formatted'] = $inv_stats['total_nilai_inventori_formatted'];
        $stats['total_barang']                  = $inv_stats['total_barang'];
        $stats['barang_hampir_habis']           = $inv_stats['barang_hampir_habis'];
        $stats['barang_habis']                  = $inv_stats['barang_habis'];

        $stats['revenue_chart']  = $revenue_chart;
        $stats['category_chart'] = $category_chart;

        echo json_encode([
            'status' => 'success',
            'data'   => $stats
        ]);
    }

    public function produk() {
        $data['title'] = 'Manajemen Produk';
        $data['produk'] = $this->M_produk->get_all_produk();
        $data['kategori'] = $this->M_produk->get_all_kategori();
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/produk', $data);
        $this->load->view('template/admin_footer');
    }

    public function kategori() {
        $data['title'] = 'Manajemen Kategori';
        $data['kategori'] = $this->M_produk->get_all_kategori();
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/kategori', $data);
        $this->load->view('template/admin_footer');
    }

    public function inventori() {
        $data['title'] = 'Inventori Bahan';
        $data['inventori'] = $this->M_inventori->get_all_inventori();
        $data['inventory_stats'] = $this->M_inventori->get_inventory_stats();
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/inventori', $data);
        $this->load->view('template/admin_footer');
    }

    public function ajax_tambah_inventori() {
        header('Content-Type: application/json');

        $nama_bahan   = trim($this->input->post('nama_bahan') ?: $this->input->post('nama_inventori'));
        $kategori     = trim($this->input->post('kategori'));
        $stok_raw     = $this->input->post('stok') !== null ? $this->input->post('stok') : $this->input->post('jumlah');
        $satuan       = trim($this->input->post('satuan'));
        $harga_raw    = $this->input->post('harga_satuan');
        $supplier     = trim($this->input->post('supplier'));
        $tgl_masuk    = trim($this->input->post('tgl_masuk'));
        $keterangan   = trim($this->input->post('keterangan'));
        $min_stok_raw = $this->input->post('min_stok');

        // 1. Check for empty required fields
        if ($nama_bahan === '' || $kategori === '' || $stok_raw === null || $stok_raw === '' || $satuan === '' || $harga_raw === null || $harga_raw === '' || $supplier === '' || $tgl_masuk === '') {
            echo json_encode([
                'status'  => 'error',
                'type'    => 'incomplete',
                'title'   => 'Data Belum Lengkap',
                'message' => 'Silakan lengkapi seluruh data inventori.'
            ]);
            return;
        }

        // 2. Validate jumlah/stok
        if (!is_numeric($stok_raw) || (float)$stok_raw < 0 || (int)$stok_raw != (float)$stok_raw) {
            echo json_encode([
                'status'  => 'error',
                'type'    => 'invalid_jumlah',
                'title'   => 'Jumlah Tidak Valid',
                'message' => 'Jumlah inventori hanya boleh berupa angka.'
            ]);
            return;
        }

        // 3. Validate harga_satuan
        if (!is_numeric($harga_raw) || (float)$harga_raw < 0) {
            echo json_encode([
                'status'  => 'error',
                'type'    => 'invalid_harga',
                'title'   => 'Format Harga Tidak Valid',
                'message' => 'Harga hanya boleh berupa angka.'
            ]);
            return;
        }

        $min_stok = ($min_stok_raw !== null && $min_stok_raw !== '' && is_numeric($min_stok_raw)) ? (int)$min_stok_raw : 10;

        $data = [
            'nama_bahan'   => $nama_bahan,
            'kategori'     => $kategori,
            'stok'         => (int)$stok_raw,
            'min_stok'     => $min_stok,
            'satuan'       => $satuan,
            'harga_satuan' => (int)$harga_raw,
            'supplier'     => $supplier,
            'tgl_masuk'    => $tgl_masuk,
            'keterangan'   => $keterangan
        ];

        $id_new = $this->M_inventori->insert_inventori($data);
        if ($id_new) {
            $stats = $this->M_inventori->get_inventory_stats();
            $item  = $this->M_inventori->get_inventori_by_id($id_new);
            echo json_encode([
                'status'  => 'success',
                'title'   => 'Berhasil',
                'message' => 'Data inventori berhasil ditambahkan.',
                'data'    => $item,
                'stats'   => $stats
            ]);
        } else {
            echo json_encode([
                'status'  => 'error',
                'title'   => 'Gagal',
                'message' => 'Gagal menyimpan data inventori ke database.'
            ]);
        }
    }

    public function ajax_edit_inventori() {
        header('Content-Type: application/json');

        $id_inventori = $this->input->post('id_inventori');
        $nama_bahan   = trim($this->input->post('nama_bahan') ?: $this->input->post('nama_inventori'));
        $kategori     = trim($this->input->post('kategori'));
        $stok_raw     = $this->input->post('stok') !== null ? $this->input->post('stok') : $this->input->post('jumlah');
        $satuan       = trim($this->input->post('satuan'));
        $harga_raw    = $this->input->post('harga_satuan');
        $supplier     = trim($this->input->post('supplier'));
        $tgl_masuk    = trim($this->input->post('tgl_masuk'));
        $keterangan   = trim($this->input->post('keterangan'));
        $min_stok_raw = $this->input->post('min_stok');

        if (empty($id_inventori)) {
            echo json_encode(['status' => 'error', 'title' => 'Gagal', 'message' => 'ID Inventori tidak ditemukan.']);
            return;
        }

        // 1. Check for empty required fields
        if ($nama_bahan === '' || $kategori === '' || $stok_raw === null || $stok_raw === '' || $satuan === '' || $harga_raw === null || $harga_raw === '' || $supplier === '' || $tgl_masuk === '') {
            echo json_encode([
                'status'  => 'error',
                'type'    => 'incomplete',
                'title'   => 'Data Belum Lengkap',
                'message' => 'Silakan lengkapi seluruh data inventori.'
            ]);
            return;
        }

        // 2. Validate jumlah/stok
        if (!is_numeric($stok_raw) || (float)$stok_raw < 0 || (int)$stok_raw != (float)$stok_raw) {
            echo json_encode([
                'status'  => 'error',
                'type'    => 'invalid_jumlah',
                'title'   => 'Jumlah Tidak Valid',
                'message' => 'Jumlah inventori hanya boleh berupa angka.'
            ]);
            return;
        }

        // 3. Validate harga_satuan
        if (!is_numeric($harga_raw) || (float)$harga_raw < 0) {
            echo json_encode([
                'status'  => 'error',
                'type'    => 'invalid_harga',
                'title'   => 'Format Harga Tidak Valid',
                'message' => 'Harga hanya boleh berupa angka.'
            ]);
            return;
        }

        $min_stok = ($min_stok_raw !== null && $min_stok_raw !== '' && is_numeric($min_stok_raw)) ? (int)$min_stok_raw : 10;

        $data = [
            'nama_bahan'   => $nama_bahan,
            'kategori'     => $kategori,
            'stok'         => (int)$stok_raw,
            'min_stok'     => $min_stok,
            'satuan'       => $satuan,
            'harga_satuan' => (int)$harga_raw,
            'supplier'     => $supplier,
            'tgl_masuk'    => $tgl_masuk,
            'keterangan'   => $keterangan
        ];

        if ($this->M_inventori->update_inventori($id_inventori, $data)) {
            $stats = $this->M_inventori->get_inventory_stats();
            $item  = $this->M_inventori->get_inventori_by_id($id_inventori);
            echo json_encode([
                'status'  => 'success',
                'title'   => 'Berhasil',
                'message' => 'Data inventori berhasil diperbarui.',
                'data'    => $item,
                'stats'   => $stats
            ]);
        } else {
            echo json_encode(['status' => 'error', 'title' => 'Gagal', 'message' => 'Gagal memperbarui data inventori.']);
        }
    }

    public function edit_inventori() {
        return $this->ajax_edit_inventori();
    }

    public function ajax_get_inventori_by_id($id = null) {
        header('Content-Type: application/json');
        if (!$id) {
            $id = $this->input->get('id') ?: $this->input->post('id_inventori');
        }
        $item = $this->M_inventori->get_inventori_by_id($id);
        if ($item) {
            echo json_encode(['status' => 'success', 'data' => $item]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Data inventori tidak ditemukan.']);
        }
    }

    public function ajax_hapus_inventori($id_inventori = null) {
        header('Content-Type: application/json');

        if (!$id_inventori) {
            $id_inventori = $this->input->post('id_inventori');
        }

        if (empty($id_inventori)) {
            echo json_encode(['status' => 'error', 'title' => 'Gagal', 'message' => 'ID Inventori tidak valid.']);
            return;
        }

        if ($this->M_inventori->delete_inventori($id_inventori)) {
            $stats = $this->M_inventori->get_inventory_stats();
            echo json_encode([
                'status'  => 'success',
                'title'   => 'Berhasil',
                'message' => 'Data inventori berhasil dihapus.',
                'stats'   => $stats
            ]);
        } else {
            echo json_encode(['status' => 'error', 'title' => 'Gagal', 'message' => 'Gagal menghapus data inventori.']);
        }
    }

    public function ajax_get_inventori_list() {
        header('Content-Type: application/json');
        $inventori = $this->M_inventori->get_all_inventori();
        $stats     = $this->M_inventori->get_inventory_stats();
        echo json_encode([
            'status'    => 'success',
            'inventori' => $inventori,
            'stats'     => $stats
        ]);
    }

    public function tambah_stok() {
        $id_inventori = $this->input->post('id_inventori');
        $jumlah       = $this->input->post('jumlah');

        if (empty($id_inventori) || $jumlah === null || $jumlah === '' || !is_numeric($jumlah) || (float)$jumlah < 0 || (int)$jumlah != (float)$jumlah) {
            $this->session->set_flashdata('error', 'Jumlah stok harus berupa angka.');
            redirect('admin/inventori');
            return;
        }

        if ($this->M_inventori->tambah_stok($id_inventori, (int)$jumlah)) {
            $this->session->set_flashdata('success', 'Stok inventori berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui stok inventori.');
        }
        redirect('admin/inventori');
    }

    public function kurang_stok() {
        $id_inventori = $this->input->post('id_inventori');
        $jumlah       = $this->input->post('jumlah');

        if (empty($id_inventori) || $jumlah === null || $jumlah === '' || !is_numeric($jumlah) || (float)$jumlah < 0 || (int)$jumlah != (float)$jumlah) {
            $this->session->set_flashdata('error', 'Jumlah stok harus berupa angka.');
            redirect('admin/inventori');
            return;
        }

        if ($this->M_inventori->kurang_stok($id_inventori, (int)$jumlah)) {
            $this->session->set_flashdata('success', 'Stok inventori berhasil dikurangi.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menguraikan stok inventori.');
        }
        redirect('admin/inventori');
    }

    public function edit_stok() {
        $id_inventori = $this->input->post('id_inventori');
        $stok         = $this->input->post('stok');
        $min_stok     = $this->input->post('min_stok');

        if (empty($id_inventori) || $stok === null || $stok === '' || !is_numeric($stok) || (float)$stok < 0 || (int)$stok != (float)$stok || ($min_stok !== null && $min_stok !== '' && (!is_numeric($min_stok) || (float)$min_stok < 0))) {
            $this->session->set_flashdata('error', 'Jumlah stok harus berupa angka.');
            redirect('admin/inventori');
            return;
        }

        if ($this->M_inventori->edit_stok($id_inventori, (int)$stok, (int)$min_stok)) {
            $this->session->set_flashdata('success', 'Stok inventori berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengedit stok inventori.');
        }
        redirect('admin/inventori');
    }

    public function hapus_inventori($id_inventori = null) {
        if (empty($id_inventori)) {
            redirect('admin/inventori');
            return;
        }

        if ($this->M_inventori->delete_inventori($id_inventori)) {
            $this->session->set_flashdata('success', 'Data inventori berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data inventori.');
        }
        redirect('admin/inventori');
    }

    public function pesanan() {
        $data['title'] = 'Manajemen Pesanan';
        $data['filter_type'] = 'semua';
        $data['pesanan'] = $this->M_pesanan->get_all_pesanan();
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/pesanan', $data);
        $this->load->view('template/admin_footer');
    }

    public function pesanan_terjadwal() {
        $data['title'] = 'Pesanan Terjadwal';
        $data['filter_type'] = 'terjadwal';
        $data['pesanan'] = $this->M_pesanan->get_pesanan_terjadwal();
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/pesanan', $data);
        $this->load->view('template/admin_footer');
    }

    public function statistik_favorit() {
        $data['title'] = 'Statistik Menu Favorit';
        $this->load->model('M_favorit');
        
        $data['favorit_stats'] = $this->M_favorit->get_favorit_stats();
        $data['total_favorit'] = $this->M_favorit->count_total_favorit();
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/statistik_favorit', $data);
        $this->load->view('template/admin_footer');
    }

    public function get_detail_pesanan_json($id) {
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id);
        if ($pesanan) {
            $pembayaran = $this->M_pembayaran->get_pembayaran($id);
            $items = $this->M_pesanan->get_detail_pesanan($id);
            
            $this->load->config('ors');
            $shop_lat = $this->config->item('shop_lat');
            $shop_lng = $this->config->item('shop_lng');
            
            echo json_encode([
                'status' => 'success',
                'pesanan' => $pesanan,
                'pembayaran' => $pembayaran,
                'items' => $items,
                'shop_lat' => $shop_lat,
                'shop_lng' => $shop_lng
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak ditemukan.']);
        }
    }

    public function update_status_pesanan() {
        $id_pesanan = $this->input->post('id_pesanan');
        $status_baru = $this->input->post('status_pesanan');
        
        if (empty($id_pesanan) || empty($status_baru)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
            return;
        }

        $this->load->model('M_pesanan');
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);
        if(!$pesanan) {
            echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak ditemukan.']);
            return;
        }

        $urutan = [
            'Menunggu Pembayaran' => 0,
            'Pesanan Diterima' => 1,
            'Sedang Diproses' => 2,
            'Sedang Disiapkan' => 3,
            'Sedang Diantar' => 4,
            'Pesanan Selesai' => 5,
            'Dibatalkan' => -1
        ];

        $status_lama = $pesanan->status_pesanan;
        
        // Pemetaan untuk data lama yang tidak match
        if($status_lama == 'Diproses') $status_lama = 'Sedang Diproses';
        if($status_lama == 'Sedang Dikirim') $status_lama = 'Sedang Diantar';
        if($status_lama == 'Selesai') $status_lama = 'Pesanan Selesai';

        $idx_lama = isset($urutan[$status_lama]) ? $urutan[$status_lama] : 0;
        $idx_baru = isset($urutan[$status_baru]) ? $urutan[$status_baru] : -1;

        if ($idx_baru !== -1 && $idx_baru <= $idx_lama) {
            echo json_encode(['status' => 'error', 'message' => 'Tidak dapat melompati mundur tahapan.']);
            return;
        }

        if ($idx_baru !== -1 && $idx_baru > $idx_lama + 1) {
            echo json_encode(['status' => 'error', 'message' => 'Status harus berurutan, tidak bisa melompat.']);
            return;
        }
        
        $this->db->where('id_pesanan', $id_pesanan);
        $update_payload = ['status_pesanan' => $status_baru];
        if (in_array($status_baru, ['Selesai', 'Pesanan Selesai'])) {
            $update_payload['status_pembayaran'] = 'Berhasil';
        } else if ($status_baru == 'Dibatalkan') {
            $update_payload['status_pembayaran'] = 'Dibatalkan';
        }

        if ($this->db->update('pesanan', $update_payload)) {
            
            // Generate keterangan
            $keterangan = "";
            switch($status_baru) {
                case 'Pesanan Diterima': $keterangan = "Pesanan telah berhasil dibuat dan diterima."; break;
                case 'Sedang Diproses': $keterangan = "Admin sedang memproses pesanan."; break;
                case 'Sedang Disiapkan': $keterangan = "Menu sedang dimasak dan disiapkan."; break;
                case 'Sedang Diantar': $keterangan = "Kurir sedang menuju lokasi Anda."; break;
                case 'Pesanan Selesai': $keterangan = "Pesanan telah selesai dan diterima customer."; break;
                case 'Dibatalkan': $keterangan = "Pesanan telah dibatalkan."; break;
            }

            $this->load->model('M_tracking');
            $this->M_tracking->insert_tracking([
                'id_pesanan' => $id_pesanan,
                'status' => $status_baru,
                'tgl_update' => date('Y-m-d H:i:s'),
                'keterangan' => $keterangan,
                'is_read' => 0
            ]);

            echo json_encode(['status' => 'success', 'message' => 'Status pesanan berhasil diperbarui.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui status.']);
        }
    }

    public function kelola_keterlambatan() {
        $id_pesanan = $this->input->post('id_pesanan');
        $alasan = $this->input->post('alasan');
        $kompensasi = $this->input->post('kompensasi');
        
        if (empty($id_pesanan) || empty($alasan)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
            return;
        }

        $this->load->model('M_tracking');
        
        $keterangan_late = json_encode(['alasan' => $alasan]);
        $this->M_tracking->insert_tracking([
            'id_pesanan' => $id_pesanan,
            'status' => 'Mengalami Keterlambatan',
            'tgl_update' => date('Y-m-d H:i:s'),
            'keterangan' => $keterangan_late,
            'is_read' => 0
        ]);

        if ($kompensasi == 1) {
            $keterangan_voucher = json_encode([
                'tipe' => 'voucher',
                'nama_voucher' => 'Kompensasi Keterlambatan 10%',
                'diskon_persen' => 10,
                'berlaku_sampai' => date('Y-m-d', strtotime('+7 days'))
            ]);
            $this->M_tracking->insert_tracking([
                'id_pesanan' => $id_pesanan,
                'status' => 'Kompensasi',
                'tgl_update' => date('Y-m-d H:i:s'),
                'keterangan' => $keterangan_voucher,
                'is_read' => 0
            ]);
        }

        echo json_encode(['status' => 'success', 'message' => 'Informasi keterlambatan berhasil dikirim ke customer.']);
    }

    public function pembayaran() {
        $data['title'] = 'Kelola & Verifikasi Pembayaran';
        $this->load->model('M_pembayaran');

        $preset     = $this->input->get('preset') ?: 'bulan_ini';
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');
        $status     = $this->input->get('status') ?: 'Semua';

        $range = $this->M_pembayaran->resolve_date_range($preset, $start_date, $end_date);
        $data['start_date']    = $range['start_date'];
        $data['end_date']      = $range['end_date'];
        $data['preset']        = $range['preset'];
        $data['status_filter'] = $status;

        $data['stats']    = $this->M_pembayaran->get_summary_stats($range['start_date'], $range['end_date']);
        $data['payments'] = $this->M_pembayaran->get_all_payments($range['start_date'], $range['end_date'], $status);

        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/pembayaran', $data);
        $this->load->view('template/admin_footer');
    }

    public function pembayaran_filter_ajax() {
        header('Content-Type: application/json');
        $this->load->model('M_pembayaran');

        $preset     = $this->input->post('preset') ?: 'bulan_ini';
        $start_date = $this->input->post('start_date');
        $end_date   = $this->input->post('end_date');
        $status     = $this->input->post('status') ?: 'Semua';

        $range    = $this->M_pembayaran->resolve_date_range($preset, $start_date, $end_date);
        $stats    = $this->M_pembayaran->get_summary_stats($range['start_date'], $range['end_date']);
        $payments = $this->M_pembayaran->get_all_payments($range['start_date'], $range['end_date'], $status);

        echo json_encode([
            'status'   => 'success',
            'range'    => $range,
            'stats'    => $stats,
            'payments' => $payments
        ]);
    }

    public function detail_pembayaran_json($id_pesanan) {
        header('Content-Type: application/json');
        $this->load->model('M_pembayaran');
        $detail = $this->M_pembayaran->get_detail_pembayaran_full($id_pesanan);

        if ($detail) {
            echo json_encode(['status' => 'success', 'data' => $detail]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Detail pembayaran tidak ditemukan.']);
        }
    }

    public function verifikasi_pembayaran_manual($id_pesanan) {
        $this->load->model('M_pembayaran');
        $pembayaran = $this->M_pembayaran->get_pembayaran($id_pesanan);

        if ($pembayaran) {
            $this->M_pembayaran->update_pembayaran($pembayaran->id_pembayaran, [
                'status_pembayaran' => 'Pembayaran Berhasil',
                'settlement_time'   => date('Y-m-d H:i:s')
            ]);
        } else {
            $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);
            $this->M_pembayaran->insert_pembayaran([
                'id_pesanan'        => $id_pesanan,
                'metode_pembayaran' => $pesanan->metode_pembayaran ?: 'Transfer Bank',
                'jumlah_bayar'      => $pesanan->total_harga,
                'gross_amount'      => $pesanan->total_harga,
                'tgl_bayar'         => date('Y-m-d H:i:s'),
                'status_pembayaran' => 'Pembayaran Berhasil'
            ]);
        }

        $this->db->where('id_pesanan', $id_pesanan);
        $this->db->update('pesanan', ['status_pesanan' => 'Pesanan Diproses']);

        $this->session->set_flashdata('success', 'Pembayaran berhasil diverifikasi.');
        redirect('admin/pembayaran');
    }

    public function export_pdf_pembayaran() {
        $this->load->model('M_pembayaran');
        $preset     = $this->input->get('preset') ?: 'bulan_ini';
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');
        $status     = $this->input->get('status') ?: 'Semua';

        $range = $this->M_pembayaran->resolve_date_range($preset, $start_date, $end_date);
        $data['start_date'] = $range['start_date'];
        $data['end_date']   = $range['end_date'];
        $data['stats']      = $this->M_pembayaran->get_summary_stats($range['start_date'], $range['end_date']);
        $data['payments']   = $this->M_pembayaran->get_all_payments($range['start_date'], $range['end_date'], $status);
        $data['tgl_cetak']  = date('d M Y H:i');
        $data['nama_admin'] = $this->session->userdata('nama') ?: 'Admin Ayam Geprek Maseko';

        $html = $this->load->view('admin/pdf_pembayaran', $data, true);

        if (class_exists('\Dompdf\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $file_name = 'Laporan_Pembayaran_' . date('Y-m-d') . '.pdf';
            $dompdf->stream($file_name, ['Attachment' => true]);
        } else {
            echo $html;
        }
    }

    public function export_excel_pembayaran() {
        $this->load->model('M_pembayaran');
        $preset     = $this->input->get('preset') ?: 'bulan_ini';
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');
        $status     = $this->input->get('status') ?: 'Semua';

        $range = $this->M_pembayaran->resolve_date_range($preset, $start_date, $end_date);
        $data['start_date'] = $range['start_date'];
        $data['end_date']   = $range['end_date'];
        $data['stats']      = $this->M_pembayaran->get_summary_stats($range['start_date'], $range['end_date']);
        $data['payments']   = $this->M_pembayaran->get_all_payments($range['start_date'], $range['end_date'], $status);
        $data['tgl_cetak']  = date('d M Y H:i');
        $data['nama_admin'] = $this->session->userdata('nama') ?: 'Admin Ayam Geprek Maseko';

        $filename = 'Laporan_Pembayaran_' . date('Y-m-d') . '.xls';
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Cache-Control: max-age=0");

        $this->load->view('admin/excel_pembayaran', $data);
    }

    public function print_pembayaran() {
        $this->load->model('M_pembayaran');
        $preset     = $this->input->get('preset') ?: 'bulan_ini';
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');
        $status     = $this->input->get('status') ?: 'Semua';

        $range = $this->M_pembayaran->resolve_date_range($preset, $start_date, $end_date);
        $data['start_date'] = $range['start_date'];
        $data['end_date']   = $range['end_date'];
        $data['stats']      = $this->M_pembayaran->get_summary_stats($range['start_date'], $range['end_date']);
        $data['payments']   = $this->M_pembayaran->get_all_payments($range['start_date'], $range['end_date'], $status);
        $data['tgl_cetak']  = date('d M Y H:i');
        $data['nama_admin'] = $this->session->userdata('nama') ?: 'Admin Ayam Geprek Maseko';

        $this->load->view('admin/pdf_pembayaran', $data);
    }

    public function laporan() {
        $data['title'] = 'Laporan Penjualan & Performa Resto';
        $this->load->model('M_laporan');

        $preset     = $this->input->get('preset') ?: 'bulan_ini';
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $range = $this->M_laporan->resolve_date_range($preset, $start_date, $end_date);
        $data['start_date'] = $range['start_date'];
        $data['end_date']   = $range['end_date'];
        $data['preset']     = $range['preset'];

        $data['stats']        = $this->M_laporan->get_summary_stats($range['start_date'], $range['end_date']);
        $data['sales_chart']  = $this->M_laporan->get_sales_trend_chart($range['start_date'], $range['end_date']);
        $data['top_prod']     = $this->M_laporan->get_top_products_chart($range['start_date'], $range['end_date']);
        $data['top_cat']      = $this->M_laporan->get_top_categories_chart($range['start_date'], $range['end_date']);
        $data['transactions'] = $this->M_laporan->get_transactions_list($range['start_date'], $range['end_date']);

        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/laporan', $data);
        $this->load->view('template/admin_footer');
    }

    public function laporan_filter_ajax() {
        header('Content-Type: application/json');
        $this->load->model('M_laporan');

        $preset     = $this->input->post('preset') ?: 'bulan_ini';
        $start_date = $this->input->post('start_date');
        $end_date   = $this->input->post('end_date');

        $range = $this->M_laporan->resolve_date_range($preset, $start_date, $end_date);

        $stats        = $this->M_laporan->get_summary_stats($range['start_date'], $range['end_date']);
        $sales_chart  = $this->M_laporan->get_sales_trend_chart($range['start_date'], $range['end_date']);
        $top_prod     = $this->M_laporan->get_top_products_chart($range['start_date'], $range['end_date']);
        $top_cat      = $this->M_laporan->get_top_categories_chart($range['start_date'], $range['end_date']);
        $transactions = $this->M_laporan->get_transactions_list($range['start_date'], $range['end_date']);

        echo json_encode([
            'status'       => 'success',
            'range'        => $range,
            'stats'        => $stats,
            'sales_chart'  => $sales_chart,
            'top_prod'     => $top_prod,
            'top_cat'      => $top_cat,
            'transactions' => $transactions
        ]);
    }

    public function export_pdf_laporan() {
        $this->load->model('M_laporan');
        $preset     = $this->input->get('preset') ?: 'bulan_ini';
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $range = $this->M_laporan->resolve_date_range($preset, $start_date, $end_date);
        $data['start_date']   = $range['start_date'];
        $data['end_date']     = $range['end_date'];
        $data['stats']        = $this->M_laporan->get_summary_stats($range['start_date'], $range['end_date']);
        $data['transactions'] = $this->M_laporan->get_transactions_list($range['start_date'], $range['end_date']);
        $data['tgl_cetak']    = date('d M Y H:i');
        $data['nama_admin']   = $this->session->userdata('nama') ?: 'Admin Ayam Geprek Maseko';

        $html = $this->load->view('admin/pdf_laporan', $data, true);

        if (class_exists('\Dompdf\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $file_name = 'Laporan_Penjualan_' . date('Y-m-d') . '.pdf';
            $dompdf->stream($file_name, ['Attachment' => true]);
        } else {
            echo $html;
        }
    }

    public function export_excel_laporan() {
        $this->load->model('M_laporan');
        $preset     = $this->input->get('preset') ?: 'bulan_ini';
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $range = $this->M_laporan->resolve_date_range($preset, $start_date, $end_date);
        $data['start_date']   = $range['start_date'];
        $data['end_date']     = $range['end_date'];
        $data['stats']        = $this->M_laporan->get_summary_stats($range['start_date'], $range['end_date']);
        $data['transactions'] = $this->M_laporan->get_transactions_list($range['start_date'], $range['end_date']);
        $data['tgl_cetak']    = date('d M Y H:i');
        $data['nama_admin']   = $this->session->userdata('nama') ?: 'Admin Ayam Geprek Maseko';

        $filename = 'Laporan_Penjualan_' . date('Y-m-d') . '.xls';
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Cache-Control: max-age=0");

        $this->load->view('admin/excel_laporan', $data);
    }

    public function print_laporan() {
        $this->load->model('M_laporan');
        $preset     = $this->input->get('preset') ?: 'bulan_ini';
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $range = $this->M_laporan->resolve_date_range($preset, $start_date, $end_date);
        $data['start_date']   = $range['start_date'];
        $data['end_date']     = $range['end_date'];
        $data['stats']        = $this->M_laporan->get_summary_stats($range['start_date'], $range['end_date']);
        $data['transactions'] = $this->M_laporan->get_transactions_list($range['start_date'], $range['end_date']);
        $data['tgl_cetak']    = date('d M Y H:i');
        $data['nama_admin']   = $this->session->userdata('nama') ?: 'Admin Ayam Geprek Maseko';

        $this->load->view('admin/pdf_laporan', $data);
    }

    public function bantuan() {
        if($this->session->userdata('status_login') !== true) {
            redirect('auth');
        }
        $data['title'] = 'Customer Support - Admin Ayam Geprek Maseko';
        $this->load->model('M_bantuan');
        $data['tickets'] = $this->M_bantuan->get_tickets();
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/bantuan', $data);
        $this->load->view('template/admin_footer');
    }

    public function profil() {
        $data['title'] = 'Profil Admin';
        $this->load->model('M_admin');
        $data['admin'] = $this->M_admin->get_admin($this->session->userdata('id_admin'));
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/profil', $data);
        $this->load->view('template/admin_footer');
    }

    public function proses_profil() {
        $this->load->model('M_admin');
        $id_admin = $this->session->userdata('id_admin');
        $admin = $this->M_admin->get_admin($id_admin);

        $nama_lengkap  = $this->input->post('nama_lengkap');
        $email         = $this->input->post('email');
        $no_telp       = $this->input->post('no_telp');
        $alamat        = $this->input->post('alamat');
        $password_lama = $this->input->post('password_lama');
        $password_baru = $this->input->post('password_baru');

        if (!password_verify($password_lama, $admin->password)) {
            $this->session->set_flashdata('error', 'Password lama salah.');
            redirect('admin/profil');
            return;
        }

        $data_update = [
            'nama_lengkap' => $nama_lengkap,
            'email'        => $email,
            'no_telp'      => $no_telp,
            'alamat'       => $alamat
        ];

        if (!empty($password_baru)) {
            $data_update['password'] = password_hash($password_baru, PASSWORD_DEFAULT);
        }

        // Upload Foto Profil jika ada file baru
        if (!empty($_FILES['foto']['name'])) {
            $upload_path = './assets/img/profil/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 2048; // 2MB
            $config['file_name']     = 'admin_' . $id_admin . '_' . time();

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $data_update['foto'] = $upload_data['file_name'];
            }
        }

        if ($this->M_admin->update_admin($id_admin, $data_update)) {
            $this->session->set_flashdata('success', 'Profil admin berhasil diperbarui.');
            $this->session->set_userdata('email', $email);
            $this->session->set_userdata('nama_lengkap', $nama_lengkap);
            if (isset($data_update['foto'])) {
                $this->session->set_userdata('foto', $data_update['foto']);
            }
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil.');
        }

        redirect('admin/profil');
    }

    public function toko() {
        $data['title'] = 'Informasi Alamat Toko';
        $toko = $this->db->get_where('pengaturan_toko', ['id' => 1])->row();
        if (!$toko) {
            $toko = (object) [
                'nama_toko' => 'Ayam Geprek Maseko',
                'alamat_toko' => 'Jl. Raya Serang No.Km.18 No.02, Bojong, Kec. Cikupa, Kabupaten Tangerang, Banten 15710',
                'no_telp' => '081234567890',
                'jam_operasional' => '08:00 - 22:00',
                'latitude' => '-6.23429',
                'longitude' => '106.52187'
            ];
        }
        $data['toko'] = $toko;

        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/toko', $data);
        $this->load->view('template/admin_footer');
    }

    public function update_toko() {
        $data = [
            'nama_toko' => trim($this->input->post('nama_toko')),
            'alamat_toko' => trim($this->input->post('alamat_toko')),
            'no_telp' => trim($this->input->post('no_telp')),
            'jam_operasional' => trim($this->input->post('jam_operasional')),
            'latitude' => trim($this->input->post('latitude')),
            'longitude' => trim($this->input->post('longitude'))
        ];

        $existing = $this->db->get_where('pengaturan_toko', ['id' => 1])->row();
        if ($existing) {
            $this->db->where('id', 1)->update('pengaturan_toko', $data);
        } else {
            $data['id'] = 1;
            $this->db->insert('pengaturan_toko', $data);
        }

        $this->session->set_flashdata('success', 'Informasi Alamat Toko berhasil diperbarui.');
        redirect('admin/toko');
    }

    // ==================== HERO BANNER SLIDER MANAGEMENT ====================
    public function hero_banner() {
        $data['title'] = 'Kelola Hero Banner Slider';
        $this->load->model('M_banner');
        $data['banners'] = $this->M_banner->get_all_banners();

        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/hero_banner', $data);
        $this->load->view('template/admin_footer');
    }

    public function tambah_hero_banner() {
        $this->load->model('M_banner');

        $gambar = 'hero-ayam.png';
        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path']   = './assets/images/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 5120; // 5MB
            $config['file_name']     = 'hero_' . time();
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $gambar = $upload_data['file_name'];
            }
        }

        $data = [
            'badge'         => trim($this->input->post('badge')),
            'judul'         => trim($this->input->post('judul')),
            'subjudul'      => trim($this->input->post('subjudul')),
            'deskripsi'     => trim($this->input->post('deskripsi')),
            'nama_tombol'   => trim($this->input->post('nama_tombol')) ?: 'Pesan Sekarang',
            'link_tombol'   => trim($this->input->post('link_tombol')) ?: 'katalog',
            'gambar'        => $gambar,
            'warna_bg'      => trim($this->input->post('warna_bg')) ?: '#FFF0F5',
            'status'        => $this->input->post('status') ?: 'aktif',
            'urutan'        => (int)$this->input->post('urutan') ?: 1
        ];

        $this->M_banner->insert_banner($data);
        $this->session->set_flashdata('success', 'Hero Banner berhasil ditambahkan.');
        redirect('admin/hero_banner');
    }

    public function edit_hero_banner($id) {
        $this->load->model('M_banner');
        $banner = $this->M_banner->get_banner_by_id($id);
        if (!$banner) {
            $this->session->set_flashdata('error', 'Data banner tidak ditemukan.');
            redirect('admin/hero_banner');
            return;
        }

        $gambar = $banner->gambar;
        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path']   = './assets/images/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 5120;
            $config['file_name']     = 'hero_' . time();
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $gambar = $upload_data['file_name'];
            }
        }

        $data = [
            'badge'         => trim($this->input->post('badge')),
            'judul'         => trim($this->input->post('judul')),
            'subjudul'      => trim($this->input->post('subjudul')),
            'deskripsi'     => trim($this->input->post('deskripsi')),
            'nama_tombol'   => trim($this->input->post('nama_tombol')) ?: 'Pesan Sekarang',
            'link_tombol'   => trim($this->input->post('link_tombol')) ?: 'katalog',
            'gambar'        => $gambar,
            'warna_bg'      => trim($this->input->post('warna_bg')) ?: '#FFF0F5',
            'status'        => $this->input->post('status') ?: 'aktif',
            'urutan'        => (int)$this->input->post('urutan') ?: 1
        ];

        $this->M_banner->update_banner($id, $data);
        $this->session->set_flashdata('success', 'Hero Banner berhasil diperbarui.');
        redirect('admin/hero_banner');
    }

    public function hapus_hero_banner($id) {
        $this->load->model('M_banner');
        $this->M_banner->delete_banner($id);
        $this->session->set_flashdata('success', 'Hero Banner berhasil dihapus.');
        redirect('admin/hero_banner');
    }

    public function toggle_hero_banner($id) {
        $this->load->model('M_banner');
        $this->M_banner->toggle_status($id);
        $this->session->set_flashdata('success', 'Status Hero Banner berhasil diubah.');
        redirect('admin/hero_banner');
    }

    // ==================== CATERING MANAGEMENT ADMIN ====================
    public function catering() {
        $data['title'] = 'Manajemen Pemesanan Catering';
        $this->load->model('M_catering');
        
        $status_filter = $this->input->get('status');
        $data['catering_list'] = $this->M_catering->get_all_catering($status_filter);
        $data['stats']         = $this->M_catering->get_dashboard_stats();
        $data['paket_list']    = $this->M_catering->get_paket_list();

        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/catering', $data);
        $this->load->view('template/admin_footer');
    }

    public function catering_stats_ajax() {
        header('Content-Type: application/json');
        $this->load->model('M_catering');
        $stats = $this->M_catering->get_dashboard_stats();
        echo json_encode(['status' => 'success', 'data' => $stats]);
    }

    public function update_status_catering() {
        header('Content-Type: application/json');
        $id_catering = (int)$this->input->post('id_catering');
        $status      = trim($this->input->post('status'));

        if (!$id_catering || empty($status)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
            return;
        }

        $this->load->model('M_catering');
        $updated = $this->M_catering->update_catering($id_catering, ['status' => $status]);

        if ($updated) {
            $stats = $this->M_catering->get_dashboard_stats();
            echo json_encode([
                'status'  => 'success',
                'message' => 'Status catering berhasil diperbarui menjadi ' . $status . '.',
                'stats'   => $stats
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui status catering.']);
        }
    }

    public function edit_catering($id_catering) {
        $this->load->model('M_catering');
        $c = $this->M_catering->get_catering_by_id($id_catering);

        if (!$c) {
            $this->session->set_flashdata('error', 'Data catering tidak ditemukan.');
            redirect('admin/catering');
            return;
        }

        $nama_paket    = trim($this->input->post('nama_paket'));
        $jumlah_porsi  = (int)$this->input->post('jumlah_porsi');
        $harga_satuan  = (int)$this->input->post('harga_satuan');
        $tgl_acara     = trim($this->input->post('tgl_acara'));
        $jam_acara     = trim($this->input->post('jam_acara'));
        $catatan       = trim($this->input->post('catatan_tambahan'));
        $status        = trim($this->input->post('status'));

        $total_harga = $harga_satuan * $jumlah_porsi;

        $data = [
            'nama_paket'       => $nama_paket,
            'jumlah_porsi'     => $jumlah_porsi,
            'harga_satuan'     => $harga_satuan,
            'total_harga'      => $total_harga,
            'tgl_acara'        => $tgl_acara,
            'jam_acara'        => $jam_acara,
            'catatan_tambahan' => $catatan,
            'status'           => $status
        ];

        $this->M_catering->update_catering($id_catering, $data);
        $this->session->set_flashdata('success', 'Data catering berhasil diperbarui.');
        redirect('admin/catering');
    }

    public function hapus_catering($id_catering) {
        $this->load->model('M_catering');
        $this->M_catering->delete_catering($id_catering);
        $this->session->set_flashdata('success', 'Data catering berhasil dihapus.');
        redirect('admin/catering');
    }

    public function laporan_catering() {
        $data['title'] = 'Laporan Pemesanan Catering';
        $this->load->model('M_catering');

        $tipe  = $this->input->get('tipe') ?: 'bulanan';
        $tgl   = $this->input->get('tgl') ?: date('Y-m-d');
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');

        $data['tipe']    = $tipe;
        $data['tgl']     = $tgl;
        $data['bulan']   = $bulan;
        $data['tahun']   = $tahun;
        $data['laporan'] = $this->M_catering->get_catering_report($tipe, $tgl, $bulan, $tahun);

        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/laporan_catering', $data);
        $this->load->view('template/admin_footer');
    }

    // ==================== REVIEW CUSTOMER MANAGEMENT ADMIN ====================
    public function review() {
        $data['title'] = 'Kelola Review Customer';
        $this->load->model('M_review');

        $status_filter = $this->input->get('status');
        $data['reviews'] = $this->M_review->get_all_reviews($status_filter);
        $data['stats']   = $this->M_review->get_admin_dashboard_stats();

        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/review', $data);
        $this->load->view('template/admin_footer');
    }

    public function balas_review($id) {
        $balasan = trim($this->input->post('balasan_admin'));
        if (empty($balasan)) {
            $this->session->set_flashdata('error', 'Isi balasan tidak boleh kosong.');
            redirect('admin/review');
            return;
        }

        $this->load->model('M_review');
        $this->M_review->update_review($id, [
            'balasan_admin' => $balasan,
            'tgl_balasan'   => date('Y-m-d H:i:s')
        ]);

        $this->session->set_flashdata('success', 'Balasan review berhasil dikirim.');
        redirect('admin/review');
    }

    public function toggle_status_review($id) {
        $this->load->model('M_review');
        $rev = $this->M_review->get_review_by_id($id);
        if ($rev) {
            $new_status = ($rev->status == 'tampil') ? 'sembunyi' : 'tampil';
            $this->M_review->update_review($id, ['status' => $new_status]);
            $this->session->set_flashdata('success', 'Status moderasi review berhasil diubah.');
        }
        redirect('admin/review');
    }

    public function hapus_review_admin($id) {
        $this->load->model('M_review');
        $this->M_review->delete_review($id);
        $this->session->set_flashdata('success', 'Review berhasil dihapus.');
        redirect('admin/review');
    }
}
