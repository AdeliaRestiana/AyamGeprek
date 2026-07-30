<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pesanan');
    }

    public function index() {
        $data['title'] = 'Keranjang Belanja - Ayam Geprek Maseko';
        $id_customer = $this->session->userdata('id_customer');
        $data['keranjang'] = $this->M_pesanan->get_keranjang($id_customer);
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/keranjang', $data);
        $this->load->view('template/footer');
    }

    private function calculate_extra_nasi($jenis_nasi) {
        $jn = trim((string)$jenis_nasi);
        if ($jn === 'Nasi Uduk') return 3000;
        if ($jn === 'Nasi Daun Jeruk') return 5000;
        return 0;
    }

    private function calculate_extra_bagian($bagian_menu, $id_kategori = 1) {
        if (!$bagian_menu) return 0;
        $bg = trim((string)$bagian_menu);
        if ($id_kategori == 1) { // Ayam
            if ($bg === 'Paha Atas' || $bg === 'Dada') return 2000;
        } else if ($id_kategori == 2) { // Ikan
            if ($bg === 'Nila') return 3000;
            if ($bg === 'Mujair') return 4000;
        }
        return 0;
    }

    private function calculate_extra_minuman($tingkat_gula) {
        if (!$tingkat_gula) return 0;
        $tg = trim((string)$tingkat_gula);
        if (stripos($tg, 'Sweet') !== false || stripos($tg, '150%') !== false) {
            return 1000;
        }
        return 0;
    }

    public function add() {
        $id_produk = $this->input->post('id_produk');
        $this->load->model('M_produk');
        $produk = $this->M_produk->get_produk_by_id($id_produk);
        if (!$produk) {
            $produk = $this->db->get_where('produk', ['id_produk' => $id_produk])->row();
        }

        if (!$produk || (isset($produk->stok) && (int)$produk->stok <= 0) || (isset($produk->status_menu) && in_array(strtolower($produk->status_menu), ['kosong', 'habis']))) {
            $this->session->set_flashdata('error', 'Stok produk habis dan tidak dapat dipesan.');
            redirect($produk ? 'produk/detail/' . $id_produk : 'katalog');
            return;
        }

        $qty = (int)($this->input->post('qty') ?: 1);
        if ($qty > (int)$produk->stok) {
            $this->session->set_flashdata('error', 'Stok untuk produk ' . $produk->nama_produk . ' tidak mencukupi (Tersedia: ' . $produk->stok . ').');
            redirect('produk/detail/' . $id_produk);
            return;
        }

        $is_beverage = ($produk && ($produk->id_kategori == 4 || (isset($produk->nama_kategori) && stripos($produk->nama_kategori, 'minuman') !== false)));
        $is_snack = ($produk && ($produk->id_kategori == 5 || (isset($produk->nama_kategori) && stripos($produk->nama_kategori, 'snack') !== false)));

        if ($is_beverage) {
            $jenis_minuman = $this->input->post('jenis_minuman');
            $tingkat_gula = $this->input->post('tingkat_gula');

            if (empty($jenis_minuman)) {
                $this->session->set_flashdata('error', 'Silakan pilih jenis minuman (Ice atau Hot).');
                redirect('produk/detail/' . $id_produk);
                return;
            }
            if (empty($tingkat_gula)) {
                $this->session->set_flashdata('error', 'Silakan pilih tingkat kemanisan.');
                redirect('produk/detail/' . $id_produk);
                return;
            }

            $level_sambal = null;
            $jenis_nasi = null;
            $bagian_menu = null;
            $id_topping = null;
            $harga_jenis_nasi = 0;
            $harga_bagian_menu = 0;
            $harga_tambahan_minuman = $this->calculate_extra_minuman($tingkat_gula);
        } else if ($is_snack) {
            $level_sambal = $this->input->post('level_sambal');

            if (empty($level_sambal)) {
                $this->session->set_flashdata('error', 'Silakan pilih tingkat kepedasan.');
                redirect('produk/detail/' . $id_produk);
                return;
            }

            $jenis_nasi = null;
            $bagian_menu = null;
            $jenis_minuman = null;
            $tingkat_gula = null;
            $id_topping = null;
            $harga_jenis_nasi = 0;
            $harga_bagian_menu = 0;
            $harga_tambahan_minuman = 0;
        } else if ($produk && in_array($produk->id_kategori, [1, 2])) {
            $level_sambal = $this->input->post('level_sambal');
            $jenis_nasi = $this->input->post('jenis_nasi');
            $bagian_menu = $this->input->post('bagian_menu') ?: $this->input->post('bagian_ayam');
            $jenis_minuman = null;
            $tingkat_gula = null;
            $harga_tambahan_minuman = 0;

            $p_name = $produk->nama_produk;
            if (stripos($p_name, 'Nasi Daun Jeruk') !== false) {
                $jenis_nasi = 'Nasi Daun Jeruk';
            } else if (stripos($p_name, 'Nasi Uduk') !== false) {
                $jenis_nasi = 'Nasi Uduk';
            } else if (stripos($p_name, 'Mie') !== false) {
                $jenis_nasi = 'Mie Goreng';
            }

            if ($level_sambal === null || $level_sambal === '') {
                $this->session->set_flashdata('error', 'Silakan pilih level kepedasan terlebih dahulu.');
                redirect('produk/detail/' . $id_produk);
                return;
            }
            if (empty($jenis_nasi)) {
                $this->session->set_flashdata('error', 'Silakan pilih jenis nasi terlebih dahulu.');
                redirect('produk/detail/' . $id_produk);
                return;
            }
            if (empty($bagian_menu)) {
                $cat_label = ($produk->id_kategori == 1) ? 'ayam' : 'ikan';
                $this->session->set_flashdata('error', 'Silakan pilih bagian ' . $cat_label . ' terlebih dahulu.');
                redirect('produk/detail/' . $id_produk);
                return;
            }

            if (stripos($p_name, 'Nasi Daun Jeruk') !== false || stripos($p_name, 'Nasi Uduk') !== false || stripos($p_name, 'Mie') !== false) {
                $harga_jenis_nasi = 0;
            } else {
                $harga_jenis_nasi = $this->calculate_extra_nasi($jenis_nasi);
            }
            $harga_bagian_menu = $this->calculate_extra_bagian($bagian_menu, $produk ? $produk->id_kategori : 1);
        } else {
            $level_sambal = null;
            $jenis_nasi = null;
            $bagian_menu = null;
            $jenis_minuman = null;
            $tingkat_gula = null;
            $harga_jenis_nasi = 0;
            $harga_bagian_menu = 0;
            $harga_tambahan_minuman = 0;
        }

        $id_topping = ($is_beverage || $is_snack) ? NULL : ($this->input->post('id_topping') ?: NULL);
        $harga_topping = 0;
        if ($produk && isset($produk->topping) && in_array(strtolower($produk->topping), ['tidak', 'nonaktif', '0'])) {
            $id_topping = NULL;
        }
        if ($id_topping) {
            $t = $this->db->get_where('topping', ['id_topping' => $id_topping])->row();
            if ($t && (!isset($t->status) || strtolower($t->status) === 'aktif' || $t->status == '1')) {
                $harga_topping = (int)$t->harga_topping;
            } else {
                $id_topping = NULL;
                $harga_topping = 0;
            }
        }

        $harga_dasar = $produk ? (int)$produk->harga : 0;
        $subtotal_produk = ($harga_dasar + $harga_jenis_nasi + $harga_bagian_menu + $harga_topping + $harga_tambahan_minuman) * $qty;

        $data = array(
            'id_customer' => $this->session->userdata('id_customer'),
            'id_produk' => $id_produk,
            'qty' => $qty,
            'level_sambal' => $level_sambal,
            'jenis_nasi' => $jenis_nasi,
            'harga_jenis_nasi' => $harga_jenis_nasi,
            'bagian_menu' => $bagian_menu,
            'harga_bagian_menu' => $harga_bagian_menu,
            'jenis_minuman' => $jenis_minuman,
            'tingkat_gula' => $tingkat_gula,
            'harga_tambahan_minuman' => $harga_tambahan_minuman,
            'subtotal_produk' => $subtotal_produk,
            'id_topping' => $id_topping
        );
        $this->M_pesanan->add_keranjang($data);
        redirect('keranjang');
    }

    public function add_ajax() {
        if($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_produk = $this->input->post('id_produk');
        $this->load->model('M_produk');
        $produk = $this->M_produk->get_produk_by_id($id_produk);
        if (!$produk) {
            $produk = $this->db->get_where('produk', ['id_produk' => $id_produk])->row();
        }

        if (!$produk || (isset($produk->stok) && (int)$produk->stok <= 0) || (isset($produk->status_menu) && in_array(strtolower($produk->status_menu), ['kosong', 'habis']))) {
            echo json_encode(['status' => 'error', 'message' => 'Stok produk habis dan tidak dapat dipesan.']);
            return;
        }

        $qty = (int)($this->input->post('qty') ?: 1);
        if ($qty > (int)$produk->stok) {
            echo json_encode(['status' => 'error', 'message' => 'Stok untuk produk ' . $produk->nama_produk . ' tidak mencukupi (Tersedia: ' . $produk->stok . ').']);
            return;
        }

        $is_beverage = ($produk && ($produk->id_kategori == 4 || (isset($produk->nama_kategori) && stripos($produk->nama_kategori, 'minuman') !== false)));
        $is_snack = ($produk && ($produk->id_kategori == 5 || (isset($produk->nama_kategori) && stripos($produk->nama_kategori, 'snack') !== false)));

        if ($is_beverage) {
            $jenis_minuman = $this->input->post('jenis_minuman');
            $tingkat_gula = $this->input->post('tingkat_gula');

            if (empty($jenis_minuman)) {
                echo json_encode(['status' => 'error', 'message' => 'Silakan pilih jenis minuman (Ice atau Hot).']);
                return;
            }
            if (empty($tingkat_gula)) {
                echo json_encode(['status' => 'error', 'message' => 'Silakan pilih tingkat kemanisan.']);
                return;
            }

            $level_sambal = null;
            $jenis_nasi = null;
            $bagian_menu = null;
            $id_topping = null;
            $harga_jenis_nasi = 0;
            $harga_bagian_menu = 0;
            $harga_tambahan_minuman = $this->calculate_extra_minuman($tingkat_gula);
        } else if ($is_snack) {
            $level_sambal = $this->input->post('level_sambal');

            if (empty($level_sambal)) {
                echo json_encode(['status' => 'error', 'message' => 'Silakan pilih tingkat kepedasan.']);
                return;
            }

            $jenis_nasi = null;
            $bagian_menu = null;
            $jenis_minuman = null;
            $tingkat_gula = null;
            $id_topping = null;
            $harga_jenis_nasi = 0;
            $harga_bagian_menu = 0;
            $harga_tambahan_minuman = 0;
        } else if ($produk && in_array($produk->id_kategori, [1, 2])) {
            $level_sambal = $this->input->post('level_sambal');
            $jenis_nasi = $this->input->post('jenis_nasi');
            $bagian_menu = $this->input->post('bagian_menu') ?: $this->input->post('bagian_ayam');
            $jenis_minuman = null;
            $tingkat_gula = null;
            $harga_tambahan_minuman = 0;

            $p_name = $produk->nama_produk;
            if (stripos($p_name, 'Nasi Daun Jeruk') !== false) {
                $jenis_nasi = 'Nasi Daun Jeruk';
            } else if (stripos($p_name, 'Nasi Uduk') !== false) {
                $jenis_nasi = 'Nasi Uduk';
            } else if (stripos($p_name, 'Mie') !== false) {
                $jenis_nasi = 'Mie Goreng';
            }

            if ($level_sambal === null || $level_sambal === '') {
                echo json_encode(['status' => 'error', 'message' => 'Silakan pilih level kepedasan terlebih dahulu.']);
                return;
            }
            if (empty($jenis_nasi)) {
                echo json_encode(['status' => 'error', 'message' => 'Silakan pilih jenis nasi terlebih dahulu.']);
                return;
            }
            if (empty($bagian_menu)) {
                $cat_label = ($produk->id_kategori == 1) ? 'ayam' : 'ikan';
                echo json_encode(['status' => 'error', 'message' => 'Silakan pilih bagian ' . $cat_label . ' terlebih dahulu.']);
                return;
            }

            if (stripos($p_name, 'Nasi Daun Jeruk') !== false || stripos($p_name, 'Nasi Uduk') !== false || stripos($p_name, 'Mie') !== false) {
                $harga_jenis_nasi = 0;
            } else {
                $harga_jenis_nasi = $this->calculate_extra_nasi($jenis_nasi);
            }
            $harga_bagian_menu = $this->calculate_extra_bagian($bagian_menu, $produk ? $produk->id_kategori : 1);
        } else {
            $level_sambal = null;
            $jenis_nasi = null;
            $bagian_menu = null;
            $jenis_minuman = null;
            $tingkat_gula = null;
            $harga_jenis_nasi = 0;
            $harga_bagian_menu = 0;
            $harga_tambahan_minuman = 0;
        }

        $id_topping = ($is_beverage || $is_snack) ? NULL : ($this->input->post('id_topping') ?: NULL);
        $harga_topping = 0;
        if ($produk && isset($produk->topping) && in_array(strtolower($produk->topping), ['tidak', 'nonaktif', '0'])) {
            $id_topping = NULL;
        }
        if ($id_topping) {
            $t = $this->db->get_where('topping', ['id_topping' => $id_topping])->row();
            if ($t && (!isset($t->status) || strtolower($t->status) === 'aktif' || $t->status == '1')) {
                $harga_topping = (int)$t->harga_topping;
            } else {
                $id_topping = NULL;
                $harga_topping = 0;
            }
        }

        $qty = $this->input->post('qty') ? $this->input->post('qty') : 1;
        $harga_dasar = $produk ? (int)$produk->harga : 0;
        $subtotal_produk = ($harga_dasar + $harga_jenis_nasi + $harga_bagian_menu + $harga_topping + $harga_tambahan_minuman) * $qty;

        $data = array(
            'id_customer' => $this->session->userdata('id_customer'),
            'id_produk' => $id_produk,
            'qty' => $qty,
            'level_sambal' => $level_sambal,
            'jenis_nasi' => $jenis_nasi,
            'harga_jenis_nasi' => $harga_jenis_nasi,
            'bagian_menu' => $bagian_menu,
            'harga_bagian_menu' => $harga_bagian_menu,
            'jenis_minuman' => $jenis_minuman,
            'tingkat_gula' => $tingkat_gula,
            'harga_tambahan_minuman' => $harga_tambahan_minuman,
            'subtotal_produk' => $subtotal_produk,
            'id_topping' => $id_topping
        );
        
        $this->M_pesanan->add_keranjang($data);
        
        // Return total items in cart to update floating button
        $keranjang = $this->M_pesanan->get_keranjang($this->session->userdata('id_customer'));
        $total_items = 0;
        $total_harga = 0;
        foreach($keranjang as $item) {
            $total_items += $item->qty;
            $h_nasi = (int)($item->harga_jenis_nasi ?? 0);
            $h_bagian = (int)($item->harga_bagian_menu ?? 0);
            $h_minuman = (int)($item->harga_tambahan_minuman ?? 0);
            $topping_price = $item->harga_topping ? (int)$item->harga_topping : 0;
            $total_harga += ($item->harga + $h_nasi + $h_bagian + $h_minuman + $topping_price) * $item->qty;
        }

        echo json_encode([
            'status' => 'success', 
            'message' => 'Produk berhasil ditambahkan ke keranjang.',
            'total_items' => $total_items,
            'total_harga' => $total_harga
        ]);
    }

    public function get_cart_total() {
        if($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $selected_ids = $this->input->post('selected_ids');
        $id_customer = $this->session->userdata('id_customer');
        $keranjang = $this->M_pesanan->get_keranjang($id_customer);
        
        $total_items = 0;
        $total_harga = 0;
        
        if (!empty($selected_ids) && is_array($selected_ids)) {
            foreach($keranjang as $item) {
                if (in_array($item->id_keranjang, $selected_ids)) {
                    $total_items += $item->qty;
                    $h_nasi = (int)($item->harga_jenis_nasi ?? 0);
                    $h_bagian = (int)($item->harga_bagian_menu ?? 0);
                    $h_minuman = (int)($item->harga_tambahan_minuman ?? 0);
                    $topping_price = $item->harga_topping ? (int)$item->harga_topping : 0;
                    $total_harga += ($item->harga + $h_nasi + $h_bagian + $h_minuman + $topping_price) * $item->qty;
                }
            }
        }

        echo json_encode([
            'status' => 'success',
            'total_items' => $total_items,
            'total_harga' => $total_harga,
            'formatted_total' => number_format($total_harga, 0, ',', '.')
        ]);
    }

    public function delete_item() {
        if($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_keranjang = $this->input->post('id_keranjang');
        $id_customer = $this->session->userdata('id_customer');

        if ($this->M_pesanan->delete_keranjang($id_keranjang, $id_customer)) {
            echo json_encode(['status' => 'success', 'message' => 'Menu berhasil dihapus dari keranjang.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus menu.']);
        }
    }

    public function delete_selected() {
        if($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $ids = $this->input->post('ids'); // array of id_keranjang
        $id_customer = $this->session->userdata('id_customer');

        if (!empty($ids) && is_array($ids)) {
            if ($this->M_pesanan->delete_multiple_keranjang($ids, $id_customer)) {
                echo json_encode(['status' => 'success', 'message' => 'Menu yang dipilih berhasil dihapus.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus menu.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Tidak ada menu yang dipilih.']);
        }
    }

    public function update_qty() {
        if($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_keranjang = $this->input->post('id_keranjang');
        $qty = $this->input->post('qty');
        $id_customer = $this->session->userdata('id_customer');

        if ($qty > 0) {
            if ($this->M_pesanan->update_qty_keranjang($id_keranjang, $id_customer, $qty)) {
                echo json_encode(['status' => 'success', 'message' => 'Kuantitas berhasil diupdate.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate kuantitas.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Kuantitas tidak valid.']);
        }
    }



    public function process_checkout() {
        if($this->session->userdata('customer_login') !== true) {
            redirect('login');
            return;
        }

        $selected_ids = $this->input->post('selected_items');
        if (empty($selected_ids)) {
            $this->session->set_flashdata('error', 'Pilih minimal satu menu untuk checkout.');
            redirect('keranjang');
            return;
        }

        $this->session->set_userdata('selected_keranjang', $selected_ids);
        redirect('checkout');
    }
}
