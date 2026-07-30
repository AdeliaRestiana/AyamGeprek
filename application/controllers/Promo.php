<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Promo extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // Prevent caching
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
        $this->output->set_header('Pragma: no-cache');
        $this->load->model('M_promo');
        $this->load->library('upload');
        
        // Auto update status promo berdasarkan tanggal
        $this->M_promo->auto_update_status();
    }

    public function index() {
        if ($this->uri->segment(1) == 'admin' || ($this->session->userdata('status_login') === true && $this->input->get('admin') == 1)) {
            $this->admin_index();
            return;
        }

        $data['title'] = 'Promo & Voucher - Ayam Geprek Maseko';
        $data['promos'] = $this->M_promo->get_active_promo();
        
        $id_customer = $this->session->userdata('id_customer');
        $data['claimed_ids'] = [];
        if ($id_customer) {
            $claimed = $this->M_promo->get_claimed_promos_by_customer($id_customer);
            foreach($claimed as $c) {
                $ket = json_decode($c->keterangan);
                if($ket && isset($ket->id_promo)) {
                    $data['claimed_ids'][] = (int)$ket->id_promo;
                }
            }
        }
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/promo', $data);
        $this->load->view('template/footer');
    }

    public function klaim_voucher() {
        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu untuk mengklaim voucher.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $id_promo = (int)$this->input->post('id_promo');
        $promo = $this->M_promo->get_promo_by_id($id_promo);

        if (!$promo) {
            echo json_encode(['status' => 'error', 'message' => 'Promo tidak ditemukan.']);
            return;
        }

        $today = date('Y-m-d');
        if ($today < $promo->tanggal_mulai) {
            echo json_encode(['status' => 'error', 'message' => 'Promo ini belum dimulai.']);
            return;
        }

        if ($today > $promo->tanggal_selesai) {
            echo json_encode(['status' => 'error', 'message' => 'Masa berlaku promo ini telah berakhir.']);
            return;
        }

        if ($this->M_promo->is_voucher_claimed($id_customer, $id_promo)) {
            echo json_encode(['status' => 'error', 'message' => 'Voucher ini sudah Anda klaim sebelumnya.']);
            return;
        }

        $claim_data = [
            'id_pesanan' => 0,
            'status' => 'Voucher Claimed',
            'tgl_update' => date('Y-m-d H:i:s'),
            'keterangan' => json_encode([
                'id_customer' => $id_customer,
                'id_voucher' => 'promo_' . $id_promo,
                'id_promo' => $id_promo,
                'nama_voucher' => $promo->judul_promo,
                'diskon' => $promo->diskon,
                'berlaku_sampai' => $promo->tanggal_selesai,
                'status' => 'Aktif',
                'claimed_at' => date('Y-m-d H:i:s')
            ]),
            'is_read' => 1
        ];

        $this->db->insert('tracking_pesanan', $claim_data);

        echo json_encode([
            'status' => 'success',
            'message' => 'Voucher "' . $promo->judul_promo . '" berhasil diklaim! Gunakan saat checkout.'
        ]);
    }

    public function admin_index() {
        if($this->session->userdata('status_login') !== true || $this->session->userdata('role') !== 'admin') {
            redirect('admin/login');
        }

        $data['title'] = 'Kelola Promo';
        $data['promo'] = $this->M_promo->get_all_promo();
        $data['total_promo'] = $this->M_promo->get_total_promo();
        $data['promo_aktif'] = $this->M_promo->get_active_promo_count();
        $data['promo_berakhir'] = $this->M_promo->get_expired_promo_count();
        $data['promo_nonaktif'] = $this->M_promo->get_inactive_promo_count();
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/promo/index', $data);
        $this->load->view('template/admin_footer');
    }

    public function tambah() {
        if($this->session->userdata('status_login') !== true || $this->session->userdata('role') !== 'admin') {
            redirect('admin/login');
        }

        $data['title'] = 'Tambah Promo';
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/promo/tambah', $data);
        $this->load->view('template/admin_footer');
    }

    public function proses_tambah() {
        if($this->session->userdata('status_login') !== true || $this->session->userdata('role') !== 'admin') {
            redirect('admin/login');
        }

        $gambar = 'default.jpg';
        
        if(!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = './assets/images/promo/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['file_name'] = time() . '_' . $_FILES['gambar']['name'];
            
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }

            $this->upload->initialize($config);
            if($this->upload->do_upload('gambar')) {
                $gambar = $this->upload->data('file_name');
            }
        }

        $data = [
            'judul_promo' => $this->input->post('judul_promo'),
            'deskripsi' => $this->input->post('deskripsi'),
            'jenis_promo' => $this->input->post('jenis_promo'),
            'diskon' => $this->input->post('diskon'),
            'warna_banner' => $this->input->post('warna_banner'),
            'tanggal_mulai' => $this->input->post('tanggal_mulai'),
            'tanggal_selesai' => $this->input->post('tanggal_selesai'),
            'status' => $this->input->post('status'),
            'gambar' => $gambar
        ];

        $this->M_promo->insert_promo($data);
        $this->session->set_flashdata('success', 'Promo berhasil ditambahkan.');
        redirect('admin/promo');
    }

    public function edit($id) {
        if($this->session->userdata('status_login') !== true || $this->session->userdata('role') !== 'admin') {
            redirect('admin/login');
        }

        $data['title'] = 'Edit Promo';
        $data['promo'] = $this->M_promo->get_promo_by_id($id);
        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar');
        $this->load->view('admin/promo/edit', $data);
        $this->load->view('template/admin_footer');
    }

    public function proses_edit() {
        if($this->session->userdata('status_login') !== true || $this->session->userdata('role') !== 'admin') {
            redirect('admin/login');
        }

        $id = $this->input->post('id_promo');
        
        $data = [
            'judul_promo' => $this->input->post('judul_promo'),
            'deskripsi' => $this->input->post('deskripsi'),
            'jenis_promo' => $this->input->post('jenis_promo'),
            'diskon' => $this->input->post('diskon'),
            'warna_banner' => $this->input->post('warna_banner'),
            'tanggal_mulai' => $this->input->post('tanggal_mulai'),
            'tanggal_selesai' => $this->input->post('tanggal_selesai'),
            'status' => $this->input->post('status')
        ];

        if(!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = './assets/images/promo/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['file_name'] = time() . '_' . $_FILES['gambar']['name'];
            
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }

            $this->upload->initialize($config);
            if($this->upload->do_upload('gambar')) {
                $old_data = $this->M_promo->get_promo_by_id($id);
                if($old_data && $old_data->gambar && $old_data->gambar != 'default.jpg' && file_exists('./assets/images/promo/'.$old_data->gambar)) {
                    @unlink('./assets/images/promo/'.$old_data->gambar);
                }
                $data['gambar'] = $this->upload->data('file_name');
            }
        }

        $this->M_promo->update_promo($id, $data);
        $this->session->set_flashdata('success', 'Promo berhasil diupdate.');
        redirect('admin/promo');
    }

    public function hapus($id) {
        if($this->session->userdata('status_login') !== true || $this->session->userdata('role') !== 'admin') {
            redirect('admin/login');
        }

        $old_data = $this->M_promo->get_promo_by_id($id);
        if($old_data && $old_data->gambar && $old_data->gambar != 'default.jpg' && file_exists('./assets/images/promo/'.$old_data->gambar)) {
            @unlink('./assets/images/promo/'.$old_data->gambar);
        }
        $this->M_promo->delete_promo($id);
        $this->session->set_flashdata('success', 'Promo berhasil dihapus.');
        redirect('admin/promo');
    }
}
