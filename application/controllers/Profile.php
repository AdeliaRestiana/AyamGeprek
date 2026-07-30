<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_customer');
        $this->load->model('M_pesanan');
    }

    /**
     * Halaman utama profil.
     *
     * OPTIMASI: Hanya muat data ringan yang langsung ditampilkan server-side.
     * Data berat (stats, riwayat pesanan, favorit) dimuat via AJAX terpisah
     * setelah halaman terbuka — sehingga Time To First Byte (TTFB) jauh lebih cepat.
     */
    public function index() {
        $data['title']    = 'Profil Saya - Ayam Geprek Maseko';
        $id_customer      = $this->session->userdata('id_customer');

        // Query 1: Data profil customer (kolom dasar saja)
        $data['customer'] = $this->M_customer->get_customer($id_customer);

        // Query 2: Promo aktif (ringan, untuk banner — ambil maks 5)
        $this->load->model('M_promo');
        $data['promos'] = $this->M_promo->get_active_promo();

        // Data statistik awal — diisi dengan nilai placeholder 0/default.
        $data['member']             = $this->calculate_member_level(0);
        $data['total_voucher_aktif'] = 0;
        $data['total_pesanan']       = 0;
        $data['total_favorit']       = 0;
        $data['total_pengeluaran']   = 0;

        // Rekomendasi produk random (ringan)
        $this->load->model('M_produk');
        $data['rekomendasi'] = $this->M_produk->get_random_produk(4);

        $this->load->view('template/header', $data);
        $this->load->view('customer/profile', $data);
        $this->load->view('template/footer');
    }

    private function calculate_member_level($total_orders) {
        if ($total_orders < 5) {
            $level     = 'New Member';
            $target    = 5;
            $next      = 'Silver Member';
            $remaining = 5 - $total_orders;
            $progress  = round(($total_orders / 5) * 100);
            $text      = $remaining . ' pesanan lagi menuju Silver';
        } else if ($total_orders < 15) {
            $level     = 'Silver Member';
            $target    = 15;
            $next      = 'Gold Member';
            $remaining = 15 - $total_orders;
            $progress  = round(($total_orders / 15) * 100);
            $text      = $remaining . ' pesanan lagi menuju Gold';
        } else if ($total_orders < 30) {
            $level     = 'Gold Member';
            $target    = 30;
            $next      = 'Platinum Member';
            $remaining = 30 - $total_orders;
            $progress  = round(($total_orders / 30) * 100);
            $text      = $remaining . ' pesanan lagi menuju Platinum';
        } else {
            $level     = 'Platinum Member';
            $target    = $total_orders;
            $next      = 'MAX';
            $remaining = 0;
            $progress  = 100;
            $text      = 'Level Tertinggi Dicapai';
        }

        return [
            'level'            => $level,
            'completed'        => $total_orders,
            'target'           => $target,
            'next'             => $next,
            'remaining'        => $remaining,
            'progress_percent' => min(100, $progress),
            'text'             => $text
        ];
    }

    private function get_customer_vouchers_data($id_customer) {
        $today = date('Y-m-d');

        $this->load->model('M_promo');
        $claimed_records  = $this->M_promo->get_claimed_promos_by_customer($id_customer);
        $claimed_vouchers = [];
        $used_voucher_ids = [];

        foreach ($claimed_records as $cr) {
            $ket = json_decode($cr->keterangan);
            if ($ket && isset($ket->id_voucher)) {
                $v_id     = $ket->id_voucher;
                $v_status = isset($ket->status) ? $ket->status : 'Aktif';
                
                if ($cr->status == 'Voucher Used' || $v_status == 'Sudah Digunakan') {
                    $v_status                  = 'Sudah Digunakan';
                    $used_voucher_ids[$v_id]   = true;
                } else if ($today > $ket->berlaku_sampai) {
                    $v_status = 'Kedaluwarsa';
                }

                $claimed_vouchers[] = (object)[
                    'id_voucher'    => $v_id,
                    'nama_voucher'  => isset($ket->nama_voucher) ? $ket->nama_voucher : 'Voucher Promo',
                    'nominal'       => isset($ket->diskon) ? (($ket->diskon <= 100) ? $ket->diskon . '%' : 'Rp ' . number_format($ket->diskon, 0, ',', '.')) : 'Diskon',
                    'min_belanja'   => 0,
                    'status'        => $v_status,
                    'berlaku_sampai' => isset($ket->berlaku_sampai) ? $ket->berlaku_sampai : $today
                ];
            }
        }

        $real_vouchers = [];
        $this->db->select('tracking_pesanan.id_tracking, tracking_pesanan.keterangan');
        $this->db->from('tracking_pesanan');
        $this->db->join('pesanan', 'pesanan.id_pesanan = tracking_pesanan.id_pesanan');
        $this->db->where('pesanan.id_customer', $id_customer);
        $this->db->where('tracking_pesanan.status', 'Kompensasi');
        $kompensasi_query = $this->db->get()->result();
        
        foreach ($kompensasi_query as $kq) {
            $ket = json_decode($kq->keterangan);
            if ($ket && isset($ket->tipe) && $ket->tipe == 'voucher') {
                $v_status = isset($ket->status) ? $ket->status : 'Aktif';
                if ($v_status != 'Sudah Digunakan' && isset($ket->berlaku_sampai) && $today > $ket->berlaku_sampai) {
                    $v_status = 'Kedaluwarsa';
                }
                $real_vouchers[] = (object)[
                    'id_voucher'    => $kq->id_tracking,
                    'nama_voucher'  => $ket->nama_voucher,
                    'nominal'       => isset($ket->diskon_persen) ? $ket->diskon_persen . '%' : 'Rp 10.000',
                    'min_belanja'   => 0,
                    'status'        => $v_status,
                    'berlaku_sampai' => isset($ket->berlaku_sampai) ? $ket->berlaku_sampai : date('Y-m-d', strtotime('+30 days'))
                ];
            }
        }

        $ongkir_used   = isset($used_voucher_ids['default_ongkir']);
        $default_ongkir = (object)[
            'id_voucher'    => 'default_ongkir',
            'nama_voucher'  => 'Diskon Ongkir',
            'nominal'       => 'Rp 15.000',
            'min_belanja'   => 50000,
            'status'        => $ongkir_used ? 'Sudah Digunakan' : 'Aktif',
            'berlaku_sampai' => date('Y-m-d', strtotime('+30 days'))
        ];

        $all = array_merge([$default_ongkir], $claimed_vouchers, $real_vouchers);
        
        $active_count = 0;
        foreach ($all as $v) {
            if ($v->status == 'Aktif' && $today <= $v->berlaku_sampai) {
                $active_count++;
            }
        }

        return ['vouchers' => $all, 'active_count' => $active_count];
    }

    /**
     * AJAX: Statistik dashboard customer.
     *
     * OPTIMASI:
     * - Gunakan count_pesanan_by_customer() (COUNT saja, tidak SELECT *)
     * - Gunakan count_favorit_customer() (COUNT saja, tidak JOIN produk)
     * - Voucher tetap dihitung ulang (source of truth)
     */
    public function stats_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');

        // COUNT & SUM real-time
        $total_pesanan     = $this->M_pesanan->count_pesanan_by_customer($id_customer);
        $total_pengeluaran = $this->M_pesanan->get_total_pengeluaran_by_customer($id_customer);

        $this->load->model('M_favorit');
        $total_favorit     = $this->M_favorit->count_favorit_customer($id_customer);

        $this->load->model('M_review');
        $my_reviews        = $this->M_review->get_reviews_by_customer($id_customer);
        $total_review      = count($my_reviews);

        // Voucher aktif
        $v_info            = $this->get_customer_vouchers_data($id_customer);
        $total_voucher     = $v_info['active_count'];

        // Member level
        $member            = $this->calculate_member_level($total_pesanan);

        $poin = ($total_pesanan * 150) + floor($total_pengeluaran / 10000);

        echo json_encode([
            'status' => 'success',
            'data'   => [
                'total_pesanan'               => $total_pesanan,
                'total_favorit'               => $total_favorit,
                'total_voucher'               => $total_voucher,
                'total_review'                => $total_review,
                'total_pengeluaran'           => $total_pengeluaran,
                'total_pengeluaran_formatted' => 'Rp ' . number_format($total_pengeluaran, 0, ',', '.'),
                'member'                      => $member,
                'poin'                        => number_format($poin, 0, ',', '.')
            ]
        ]);
    }

    public function riwayat_ajax() {
        header('Content-Type: application/json');
        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $this->load->model('M_pesanan');
        
        $recent_pesanan = $this->M_pesanan->get_pesanan_by_customer($id_customer, 5);
        $pesanan_aktif = null;
        foreach ($recent_pesanan as $rp) {
            if ($rp->status_pesanan != 'Selesai' && $rp->status_pesanan != 'Pesanan Selesai' && $rp->status_pesanan != 'Dibatalkan') {
                $pesanan_aktif = $rp;
                break;
            }
        }

        $v_info = $this->get_customer_vouchers_data($id_customer);

        echo json_encode([
            'status' => 'success',
            'data' => [
                'riwayat_pesanan' => $recent_pesanan,
                'pesanan_aktif' => $pesanan_aktif,
                'vouchers' => $v_info['vouchers']
            ]
        ]);
    }

    public function ulasan_favorit_ajax() {
        header('Content-Type: application/json');
        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $this->load->model('M_favorit');
        $this->load->model('M_review');

        $favorit_terbaru = $this->M_favorit->get_favorit_customer($id_customer, 4);
        $my_reviews = $this->M_review->get_reviews_by_customer($id_customer);

        echo json_encode([
            'status' => 'success',
            'data' => [
                'favorit_terbaru' => $favorit_terbaru,
                'my_reviews' => empty($my_reviews) ? [] : [$my_reviews[0]] // Hanya butuh 1 untuk widget
            ]
        ]);
    }

    public function update_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id     = $this->session->userdata('id_customer');
        $nama   = trim($this->input->post('nama'));
        $no_telp = trim($this->input->post('no_telp'));
        
        $data = [
            'nama'    => $nama,
            'no_telp' => $no_telp
        ];

        $this->session->set_userdata('nama', $nama);

        // Konfigurasi Upload
        $config['upload_path']   = './assets/images/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048;
        $config['file_name']     = 'profil_' . $id . '_' . time();

        $this->load->library('upload', $config);
        $foto_url = null;

        if (!empty($_FILES['foto']['name'])) {
            if ($this->upload->do_upload('foto')) {
                // Hapus foto lama jika bukan default
                $old_data = $this->M_customer->get_customer($id);
                if ($old_data && $old_data->foto && $old_data->foto != 'default_user.png' && $old_data->foto != 'default.jpg' && file_exists('./assets/images/' . $old_data->foto)) {
                    @unlink('./assets/images/' . $old_data->foto);
                }
                
                $upload_data    = $this->upload->data();
                $data['foto']   = $upload_data['file_name'];
                $this->session->set_userdata('foto', $data['foto']);
                $foto_url       = base_url('assets/images/' . $data['foto']);
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors('', '')]);
                return;
            }
        } else {
            $customer = $this->M_customer->get_customer($id);
            if ($customer && $customer->foto && file_exists('./assets/images/' . $customer->foto)) {
                $foto_url = base_url('assets/images/' . $customer->foto);
            } else {
                $foto_url = base_url('assets/images/default.jpg');
            }
        }

        if ($this->db->where('id_customer', $id)->update('customer', $data)) {
            echo json_encode([
                'status'     => 'success', 
                'message'    => 'Profil berhasil diupdate.',
                'new_nama'   => $nama,
                'new_no_telp' => $no_telp,
                'new_foto'   => $foto_url
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate profil.']);
        }
    }

    /**
     * AJAX: Daftar pesanan customer.
     *
     * OPTIMASI: Gunakan get_pesanan_with_details_batch() untuk eliminasi N+1 query.
     * Sebelumnya: 1 query pesanan + (N query detail + N query voucher) = 1 + 2N query.
     * Sesudah: 3 query total (pesanan + detail batch + voucher batch).
     */
    public function pesanan_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $status      = $this->input->get('status') ?: 'Semua';
        $limit       = (int)$this->input->get('limit') ?: 10;
        $offset      = (int)$this->input->get('offset') ?: 0;

        // Count total for pagination
        $total_data = $this->M_pesanan->count_pesanan_by_customer_filter($id_customer, $status);

        // Fetch data
        $pesanan = $this->M_pesanan->get_pesanan_with_details_batch($id_customer, $status, $limit, $offset);

        $result = [];
        foreach ($pesanan as $p) {
            $result[] = [
                'id_pesanan'        => $p->id_pesanan,
                'no_pesanan'        => '#ORD-' . str_pad($p->id_pesanan, 4, '0', STR_PAD_LEFT),
                'tgl_pesan'         => date('d M Y H:i', strtotime($p->tgl_pesan)),
                'total_harga'       => (int) $p->total_harga,
                'status_pesanan'    => $p->status_pesanan,
                'status_pembayaran' => $p->status_pembayaran ?: 'Lunas', // Assume Lunas if empty for COD
                'metode_pembayaran' => $p->metode_pembayaran ?: 'Cash On Delivery',
                'catatan'           => $p->catatan,
                'alamat_pengiriman' => $p->alamat_pengiriman,
                'jarak'             => $p->jarak,
                'estimasi_waktu'    => $p->estimasi_waktu,
                'voucher_info'      => $p->voucher_info,
                'detail'            => $p->detail
            ];
        }

        echo json_encode([
            'status' => 'success', 
            'data' => $result,
            'total' => $total_data,
            'limit' => $limit,
            'offset' => $offset
        ]);
    }

    public function detail_pesanan_ajax($id_pesanan) {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $pesanan     = $this->M_pesanan->get_pesanan_by_id($id_pesanan);

        if (!$pesanan || $pesanan->id_customer != $id_customer) {
            echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak ditemukan.']);
            return;
        }

        $detail = $this->M_pesanan->get_detail_pesanan($id_pesanan);

        $subtotal = 0;
        foreach ($detail as $d) {
            $h_nasi    = isset($d->harga_jenis_nasi) ? (int) $d->harga_jenis_nasi : 0;
            $h_bagian  = isset($d->harga_bagian_menu) ? (int) $d->harga_bagian_menu : 0;
            $h_topping = isset($d->harga_topping) ? (int) $d->harga_topping : 0;
            $h_minuman = isset($d->harga_tambahan_minuman) ? (int) $d->harga_tambahan_minuman : 0;
            $harga_item = (int) $d->harga_satuan + $h_nasi + $h_bagian + $h_topping + $h_minuman;
            $subtotal  += ($harga_item * $d->qty);
        }

        $jarak  = (float) $pesanan->jarak;
        $ongkir = ($jarak <= 1.0) ? 0 : ceil($jarak - 1.0) * 2000;

        // Query voucher untuk detail modal (1 query kecil)
        $this->db->where('id_pesanan', $id_pesanan);
        $this->db->where('status', 'Voucher Used');
        $v_row       = $this->db->get('tracking_pesanan')->row();
        $voucher_name = null;
        if ($v_row) {
            $ket = json_decode($v_row->keterangan);
            if ($ket && isset($ket->nama_voucher)) {
                $voucher_name = $ket->nama_voucher;
            }
        }

        echo json_encode([
            'status'  => 'success',
            'pesanan' => [
                'id_pesanan'        => $pesanan->id_pesanan,
                'no_pesanan'        => '#ORD-' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT),
                'tgl_pesan'         => date('d M Y H:i', strtotime($pesanan->tgl_pesan)),
                'status_pesanan'    => $pesanan->status_pesanan,
                'metode_pembayaran' => $pesanan->metode_pembayaran ?: 'Cash On Delivery',
                'alamat_pengiriman' => $pesanan->alamat_pengiriman,
                'catatan'           => $pesanan->catatan,
                'estimasi_waktu'    => $pesanan->estimasi_waktu,
                'total_harga'       => (int) $pesanan->total_harga
            ],
            'detail'       => $detail,
            'subtotal'     => $subtotal,
            'ongkir'       => $ongkir,
            'voucher_name' => $voucher_name
        ]);
    }

    public function pesan_lagi_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_pesanan  = $this->input->post('id_pesanan');
        $id_customer = $this->session->userdata('id_customer');

        $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);
        if (!$pesanan || $pesanan->id_customer != $id_customer) {
            echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak ditemukan.']);
            return;
        }

        $detail = $this->M_pesanan->get_detail_pesanan($id_pesanan);
        if (empty($detail)) {
            echo json_encode(['status' => 'error', 'message' => 'Detail pesanan kosong.']);
            return;
        }

        $added_count = 0;
        foreach ($detail as $d) {
            $cart_data = [
                'id_customer' => $id_customer,
                'id_produk'   => $d->id_produk,
                'qty'         => $d->qty,
                'level_sambal' => $d->level_sambal ?: 'Tidak',
                'id_topping'  => $d->id_topping
            ];
            $this->M_pesanan->add_keranjang($cart_data);
            $added_count++;
        }

        echo json_encode([
            'status'  => 'success',
            'message' => $added_count . ' menu dari pesanan #' . str_pad($id_pesanan, 4, '0', STR_PAD_LEFT) . ' berhasil ditambahkan ke keranjang.'
        ]);
    }

    public function get_alamat_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }
        $id_customer = $this->session->userdata('id_customer');
        $alamat      = $this->M_customer->get_alamat_customer($id_customer);
        echo json_encode(['status' => 'success', 'data' => $alamat]);
    }

    public function get_alamat_by_id_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $id_alamat   = $this->input->post('id_alamat');

        if (empty($id_alamat)) {
            echo json_encode(['status' => 'error', 'message' => 'ID Alamat tidak valid.']);
            return;
        }

        $alamat = $this->M_customer->get_alamat_by_id($id_alamat, $id_customer);
        if ($alamat) {
            echo json_encode(['status' => 'success', 'data' => $alamat]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Alamat tidak ditemukan.']);
        }
    }

    public function simpan_alamat_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }
        $id_customer     = $this->session->userdata('id_customer');
        $id_alamat       = $this->input->post('id_alamat');

        $nama_penerima   = trim((string)$this->input->post('nama_penerima'));
        $no_telp         = trim((string)$this->input->post('no_telp'));
        $alamat_lengkap  = trim((string)$this->input->post('alamat_lengkap'));
        $kelurahan       = trim((string)$this->input->post('kelurahan'));
        $kecamatan       = trim((string)$this->input->post('kecamatan'));
        $kota_kabupaten  = trim((string)$this->input->post('kota_kabupaten'));
        $provinsi        = trim((string)$this->input->post('provinsi'));
        $kode_pos        = trim((string)$this->input->post('kode_pos'));
        $catatan_kurir   = trim((string)$this->input->post('catatan_kurir'));
        $latitude        = trim((string)$this->input->post('latitude'));
        $longitude       = trim((string)$this->input->post('longitude'));
        $is_utama        = $this->input->post('is_utama') ? 1 : 0;

        if (empty($nama_penerima) || empty($no_telp) || empty($alamat_lengkap)) {
            echo json_encode(['status' => 'error', 'message' => 'Nama penerima, nomor telepon, dan alamat lengkap wajib diisi.']);
            return;
        }

        // If customer has no other addresses, make this main address
        $existing = $this->M_customer->get_alamat_customer($id_customer);
        if (empty($existing)) {
            $is_utama = 1;
        }

        $label_alamat = trim((string)$this->input->post('label_alamat')) ?: 'Rumah';

        $data = [
            'id_customer'    => $id_customer,
            'label_alamat'   => $label_alamat,
            'nama_penerima'  => $nama_penerima,
            'no_telp'        => $no_telp,
            'alamat_lengkap' => $alamat_lengkap,
            'kelurahan'      => $kelurahan,
            'kecamatan'      => $kecamatan,
            'kota_kabupaten' => $kota_kabupaten,
            'provinsi'       => $provinsi,
            'kode_pos'       => $kode_pos,
            'catatan_kurir'  => $catatan_kurir,
            'latitude'       => $latitude !== '' ? $latitude : '0',
            'longitude'      => $longitude !== '' ? $longitude : '0',
            'is_utama'       => $is_utama
        ];

        $result_id = $this->M_customer->simpan_alamat($data, $id_alamat);
        if ($result_id) {
            echo json_encode([
                'status'    => 'success',
                'message'   => $id_alamat ? 'Alamat berhasil diperbarui.' : 'Alamat berhasil disimpan.',
                'id_alamat' => $result_id
            ]);
        } else {
            $db_error = $this->db->error();
            $err_msg  = !empty($db_error['message']) ? $db_error['message'] : 'Gagal menyimpan ke database.';
            echo json_encode(['status' => 'error', 'message' => $err_msg]);
        }
    }

    public function set_utama_alamat_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }
        $id_customer = $this->session->userdata('id_customer');
        $id_alamat   = $this->input->post('id_alamat');

        if ($this->M_customer->set_alamat_utama($id_alamat, $id_customer)) {
            echo json_encode(['status' => 'success', 'message' => 'Alamat utama berhasil diperbarui.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengubah alamat utama.']);
        }
    }

    public function hapus_alamat_ajax() {
        header('Content-Type: application/json');

        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }
        $id_customer = $this->session->userdata('id_customer');
        $id_alamat   = $this->input->post('id_alamat');

        // Check if this is the main address before deleting
        $alamat = $this->M_customer->get_alamat_by_id($id_alamat, $id_customer);
        $was_utama = ($alamat && $alamat->is_utama == 1);

        if ($this->M_customer->hapus_alamat($id_alamat, $id_customer)) {
            // If deleted address was main, promote the next oldest address
            if ($was_utama) {
                $remaining = $this->M_customer->get_alamat_customer($id_customer);
                if (!empty($remaining)) {
                    $this->M_customer->set_alamat_utama($remaining[0]->id_alamat, $id_customer);
                }
            }
            echo json_encode(['status' => 'success', 'message' => 'Alamat berhasil dihapus.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus alamat.']);
        }
    }

    public function review_ajax() {
        header('Content-Type: application/json');
        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $this->load->model('M_review');

        $reviews = $this->M_review->get_reviews_by_customer($id_customer);
        echo json_encode(['status' => 'success', 'data' => $reviews]);
    }

    public function insert_review_ajax() {
        header('Content-Type: application/json');
        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $id_pesanan  = $this->input->post('id_pesanan');
        $id_produk   = $this->input->post('id_produk');
        $rating      = (int)$this->input->post('rating');
        $review_text = $this->input->post('review');

        if (!$id_pesanan || !$id_produk || !$rating) {
            echo json_encode(['status' => 'error', 'message' => 'Data review tidak lengkap.']);
            return;
        }

        // Validate if order belongs to customer and is completed
        $this->load->model('M_pesanan');
        $pesanan = $this->M_pesanan->get_pesanan_by_id($id_pesanan);
        if (!$pesanan || $pesanan->id_customer != $id_customer) {
            echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak ditemukan.']);
            return;
        }
        
        if ($pesanan->status_pesanan != 'Selesai' && $pesanan->status_pesanan != 'Pesanan Selesai') {
            echo json_encode(['status' => 'error', 'message' => 'Pesanan belum selesai.']);
            return;
        }

        $this->load->model('M_review');
        
        // Check if already reviewed
        $existing = $this->M_review->check_review_exists($id_pesanan, $id_produk, $id_customer);
        if ($existing) {
            echo json_encode(['status' => 'error', 'message' => 'Anda sudah mereview produk ini untuk pesanan ini.']);
            return;
        }

        $data = [
            'order_id'    => $id_pesanan,
            'id_pesanan'  => $id_pesanan,
            'product_id'  => $id_produk,
            'id_produk'   => $id_produk,
            'customer_id' => $id_customer,
            'id_customer' => $id_customer,
            'rating'      => $rating,
            'review'      => $review_text,
            'status'      => 'tampil'
        ];

        if ($this->M_review->insert_review($data)) {
            log_message('error', 'insert_review_ajax success for user ' . $id_customer);
            echo json_encode(['status' => 'success', 'message' => 'Review berhasil dikirim.']);
        } else {
            $err = $this->db->error();
            log_message('error', 'insert_review_ajax FAILED! DB Error: ' . json_encode($err) . ' Data: ' . json_encode($data));
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengirim review. DB: ' . $err['message']]);
        }
    }

    public function update_review_ajax() {
        header('Content-Type: application/json');
        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $id_review   = $this->input->post('id');
        $rating      = (int)$this->input->post('rating');
        $review_text = $this->input->post('review');

        if (!$id_review || !$rating) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
            return;
        }

        $this->load->model('M_review');
        $data = [
            'rating' => $rating,
            'review' => $review_text
        ];

        if ($this->M_review->update_review($id_review, $id_customer, $data)) {
            echo json_encode(['status' => 'success', 'message' => 'Review berhasil diperbarui.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui review.']);
        }
    }

    public function hapus_review_ajax() {
        header('Content-Type: application/json');
        if ($this->session->userdata('customer_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            return;
        }

        $id_customer = $this->session->userdata('id_customer');
        $id_review   = $this->input->post('id');

        if (!$id_review) {
            echo json_encode(['status' => 'error', 'message' => 'ID Review tidak valid.']);
            return;
        }

        $this->load->model('M_review');
        if ($this->M_review->delete_review($id_review)) {
            echo json_encode(['status' => 'success', 'message' => 'Review berhasil dihapus.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus review.']);
        }
    }
}
