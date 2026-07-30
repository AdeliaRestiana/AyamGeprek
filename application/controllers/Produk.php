<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_produk');
        
        $method = $this->router->fetch_method();
        if ($method !== 'detail') {
            if($this->session->userdata('status_login') !== true) {
                echo json_encode(['status' => 'error', 'message' => 'Anda harus login admin terlebih dahulu.']);
                exit;
            }
        }
        
        // Prevent caching
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
        $this->output->set_header('Pragma: no-cache');
    }

    public function detail($id = null) {
        if (!$id) {
            redirect('katalog');
            return;
        }
        $data['produk'] = $this->M_produk->get_produk_by_id($id);
        $data['title'] = $data['produk'] ? $data['produk']->nama_produk . ' - Ayam Geprek Maseko' : 'Detail Produk';
        $data['topping'] = $this->M_produk->get_all_topping();
        
        $this->load->model('M_review');
        $data['reviews'] = $this->M_review->get_reviews_by_product($id);
        $data['rating_stats'] = $this->M_review->get_product_rating_stats($id);
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/detail_produk', $data);
        $this->load->view('template/footer');
    }

    public function get_produk($id) {
        $produk = $this->M_produk->get_produk_by_id($id);
        if ($produk) {
            echo json_encode(['status' => 'success', 'data' => $produk]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan.']);
        }
    }

    public function tambah() {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Hanya admin yang boleh menambah produk.']);
            return;
        }

        $nama_produk = trim((string)$this->input->post('nama_produk'));
        $id_kategori = $this->input->post('id_kategori');
        $harga_raw = trim((string)$this->input->post('harga'));
        $deskripsi = trim((string)$this->input->post('deskripsi'));
        $status_menu = $this->input->post('status_menu');

        // 1. Validasi Nama Produk
        if (empty($nama_produk) || strlen($nama_produk) < 3) {
            echo json_encode(['status' => 'error', 'message' => 'Nama produk tidak valid.', 'field' => 'nama_produk']);
            return;
        }

        // 2. Validasi Field Wajib
        if (empty($id_kategori) || empty($deskripsi) || empty($status_menu)) {
            echo json_encode(['status' => 'error', 'message' => 'Mohon lengkapi semua data yang wajib diisi.']);
            return;
        }

        // 3. Validasi Harga (Angka saja & > 0)
        if (!preg_match('/^[0-9]+$/', $harga_raw) || (int)$harga_raw <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Harga hanya boleh diisi dengan angka.', 'field' => 'harga']);
            return;
        }
        $harga = (int)$harga_raw;

        // 4. Opsi per kategori
        if (in_array($id_kategori, ['4', '5'])) {
            $level_sambal = 'Tidak';
            $topping = 'Tidak';
        } else {
            $level_sambal = $this->input->post('level_sambal') ?: 'Ya';
            $topping = $this->input->post('topping') ?: 'Ya';
        }

        // 5. Validasi Gambar Wajib
        $gambar = 'default.jpg';
        if (empty($_FILES['gambar']['name'])) {
            echo json_encode(['status' => 'error', 'message' => 'Mohon lengkapi semua data yang wajib diisi.', 'field' => 'gambar']);
            return;
        }

        $allowed_exts = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $file_size = $_FILES['gambar']['size'];

        if (!in_array($ext, $allowed_exts) || $file_size > 2097152) {
            echo json_encode(['status' => 'error', 'message' => 'Format gambar harus JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB.', 'field' => 'gambar']);
            return;
        }

        $config['upload_path'] = './assets/images/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 2048; // 2MB
        $config['file_name'] = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', $_FILES['gambar']['name']);

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('gambar')) {
            echo json_encode(['status' => 'error', 'message' => 'Format gambar harus JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB.', 'field' => 'gambar']);
            return;
        } else {
            $upload_data = $this->upload->data();
            $gambar = $upload_data['file_name'];
        }

        $data = [
            'nama_produk' => $nama_produk,
            'id_kategori' => $id_kategori,
            'harga' => $harga,
            'deskripsi' => $deskripsi,
            'status_menu' => $status_menu,
            'level_sambal' => $level_sambal,
            'topping' => $topping,
            'stok' => $this->input->post('stok') !== '' ? $this->input->post('stok') : null,
            'gambar' => $gambar
        ];

        if ($this->M_produk->insert_produk($data)) {
            echo json_encode(['status' => 'success', 'message' => 'Produk berhasil ditambahkan.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan produk ke database.']);
        }
    }

    public function edit($id) {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Hanya admin yang boleh mengedit produk.']);
            return;
        }

        $produk = $this->M_produk->get_produk_by_id($id);
        if (!$produk) {
            echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan.']);
            return;
        }

        $nama_produk = trim((string)$this->input->post('nama_produk'));
        $id_kategori = $this->input->post('id_kategori');
        $harga_raw = trim((string)$this->input->post('harga'));
        $deskripsi = trim((string)$this->input->post('deskripsi'));
        $status_menu = $this->input->post('status_menu');

        // 1. Validasi Nama Produk
        if (empty($nama_produk) || strlen($nama_produk) < 3) {
            echo json_encode(['status' => 'error', 'message' => 'Nama produk tidak valid.', 'field' => 'nama_produk']);
            return;
        }

        // 2. Validasi Field Wajib
        if (empty($id_kategori) || empty($deskripsi) || empty($status_menu)) {
            echo json_encode(['status' => 'error', 'message' => 'Mohon lengkapi semua data yang wajib diisi.']);
            return;
        }

        // 3. Validasi Harga (Angka saja & > 0)
        if (!preg_match('/^[0-9]+$/', $harga_raw) || (int)$harga_raw <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Harga hanya boleh diisi dengan angka.', 'field' => 'harga']);
            return;
        }
        $harga = (int)$harga_raw;

        // 4. Opsi per kategori
        if (in_array($id_kategori, ['4', '5'])) {
            $level_sambal = 'Tidak';
            $topping = 'Tidak';
        } else {
            $level_sambal = $this->input->post('level_sambal') ?: 'Ya';
            $topping = $this->input->post('topping') ?: 'Ya';
        }

        // 5. Validasi Gambar (jika diupload)
        $gambar = $produk->gambar;
        if (!empty($_FILES['gambar']['name'])) {
            $allowed_exts = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $file_size = $_FILES['gambar']['size'];

            if (!in_array($ext, $allowed_exts) || $file_size > 2097152) {
                echo json_encode(['status' => 'error', 'message' => 'Format gambar harus JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB.', 'field' => 'gambar']);
                return;
            }

            $config['upload_path'] = './assets/images/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', $_FILES['gambar']['name']);

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('gambar')) {
                echo json_encode(['status' => 'error', 'message' => 'Format gambar harus JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB.', 'field' => 'gambar']);
                return;
            } else {
                if ($gambar && $gambar != 'default.jpg' && file_exists('./assets/images/' . $gambar)) {
                    @unlink('./assets/images/' . $gambar);
                }
                $upload_data = $this->upload->data();
                $gambar = $upload_data['file_name'];
            }
        }

        $data = [
            'nama_produk' => $nama_produk,
            'id_kategori' => $id_kategori,
            'harga' => $harga,
            'deskripsi' => $deskripsi,
            'status_menu' => $status_menu,
            'level_sambal' => $level_sambal,
            'topping' => $topping,
            'stok' => $this->input->post('stok') !== '' ? $this->input->post('stok') : null,
            'gambar' => $gambar
        ];

        if ($this->M_produk->update_produk($id, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Produk berhasil diperbarui.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui produk.']);
        }
    }

    public function hapus($id) {
        if ($this->session->userdata('role') != 'admin') {
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak. Hanya admin yang boleh menghapus produk.']);
            return;
        }

        $produk = $this->M_produk->get_produk_by_id($id);
        if (!$produk) {
            echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan.']);
            return;
        }

        if ($produk->gambar && $produk->gambar != 'default.jpg' && file_exists('./assets/images/' . $produk->gambar)) {
            @unlink('./assets/images/' . $produk->gambar);
        }

        if ($this->M_produk->delete_produk($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Produk berhasil dihapus.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus produk.']);
        }
    }

    public function update_status() {
        // Baik admin maupun admin diijinkan mengubah status menu
        $id_produk = $this->input->post('id_produk');
        $status_menu = $this->input->post('status_menu');

        if (empty($id_produk) || empty($status_menu)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
            return;
        }

        $data = ['status_menu' => $status_menu];
        if ($this->M_produk->update_produk($id_produk, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Status menu berhasil diperbarui.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui status menu.']);
        }
    }
}
