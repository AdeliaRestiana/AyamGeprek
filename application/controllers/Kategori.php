<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_kategori');
        
        if($this->session->userdata('status_login') !== true) {
            redirect('admin/login');
        }
        
        // Prevent caching
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
        $this->output->set_header('Pragma: no-cache');
    }

    public function get_kategori($id) {
        $kategori = $this->M_kategori->get_kategori_by_id($id);
        if ($kategori) {
            echo json_encode(['status' => 'success', 'data' => $kategori]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Kategori tidak ditemukan.']);
        }
    }

    public function tambah() {
        $nama_kategori = trim($this->input->post('nama_kategori'));

        if (empty($nama_kategori)) {
            echo json_encode(['status' => 'error', 'message' => 'Nama kategori wajib diisi.']);
            return;
        }

        if ($this->M_kategori->check_duplicate($nama_kategori)) {
            echo json_encode(['status' => 'error', 'message' => 'Kategori dengan nama tersebut sudah ada.']);
            return;
        }

        $data = ['nama_kategori' => $nama_kategori];
        if ($this->M_kategori->insert_kategori($data)) {
            echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil ditambahkan.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan kategori ke database.']);
        }
    }

    public function edit($id) {
        $nama_kategori = trim($this->input->post('nama_kategori'));

        if (empty($nama_kategori)) {
            echo json_encode(['status' => 'error', 'message' => 'Nama kategori wajib diisi.']);
            return;
        }

        if ($this->M_kategori->check_duplicate($nama_kategori, $id)) {
            echo json_encode(['status' => 'error', 'message' => 'Kategori dengan nama tersebut sudah ada.']);
            return;
        }

        $data = ['nama_kategori' => $nama_kategori];
        if ($this->M_kategori->update_kategori($id, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil diperbarui.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui kategori.']);
        }
    }

    public function hapus($id) {
        if ($this->M_kategori->delete_kategori($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil dihapus.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus kategori.']);
        }
    }

    public function get_all_dropdown() {
        $kategori = $this->M_kategori->get_all_kategori();
        echo json_encode($kategori);
    }
}
