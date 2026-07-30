<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_pesanan');
    }

    public function index() {
        $data['title'] = 'Checkout - Ayam Geprek Maseko';
        $id_customer = $this->session->userdata('id_customer');
        $all_keranjang = $this->M_pesanan->get_keranjang($id_customer);
        $selected_ids = $this->session->userdata('selected_keranjang');
        
        if (empty($selected_ids)) {
            $this->session->set_flashdata('error', 'Pilih minimal satu menu untuk checkout.');
            redirect('keranjang');
            return;
        }

        $data['keranjang'] = array_filter($all_keranjang, function($item) use ($selected_ids) {
            return in_array($item->id_keranjang, $selected_ids);
        });
        
        if (empty($data['keranjang'])) {
            $this->session->set_flashdata('error', 'Menu yang dipilih tidak ditemukan dalam keranjang.');
            redirect('keranjang');
            return;
        }
        
        $this->load->model('M_customer');
        $data['alamat_list'] = $this->M_customer->get_alamat_customer($id_customer);
        $data['alamat_utama'] = $this->M_customer->get_alamat_utama($id_customer);
        
        $this->load->view('template/header', $data);
        $this->load->view('customer/checkout', $data);
        $this->load->view('template/footer');
    }

    public function get_vouchers() {
        $id_customer = $this->session->userdata('id_customer');
        $vouchers = [];
        $today = date('Y-m-d');
        
        // 1. Claimed Promo Vouchers for this customer
        $this->load->model('M_promo');
        $claimed_records = $this->M_promo->get_claimed_promos_by_customer($id_customer);

        foreach($claimed_records as $cr) {
            if ($cr->status == 'Voucher Used') continue;

            $ket = json_decode($cr->keterangan);
            if ($ket && isset($ket->id_voucher)) {
                $v_status = isset($ket->status) ? $ket->status : 'Aktif';
                $berlaku = isset($ket->berlaku_sampai) ? $ket->berlaku_sampai : $today;

                if ($v_status == 'Aktif' && $today <= $berlaku) {
                    $diskon_val = isset($ket->diskon) ? (int)$ket->diskon : 0;
                    $vouchers[] = [
                        'id_voucher' => $ket->id_voucher,
                        'nama_voucher' => isset($ket->nama_voucher) ? $ket->nama_voucher : 'Voucher Promo',
                        'nominal' => $diskon_val,
                        'tipe_diskon' => ($diskon_val <= 100) ? 'persen' : 'nominal',
                        'berlaku_sampai' => $berlaku
                    ];
                }
            }
        }

        // 2. Compensation Vouchers
        $this->db->select('tracking_pesanan.*');
        $this->db->from('tracking_pesanan');
        $this->db->join('pesanan', 'pesanan.id_pesanan = tracking_pesanan.id_pesanan');
        $this->db->where('pesanan.id_customer', $id_customer);
        $this->db->where('tracking_pesanan.status', 'Kompensasi');
        $kompensasi_query = $this->db->get()->result();
        
        foreach($kompensasi_query as $kq) {
            $ket = json_decode($kq->keterangan);
            if($ket && isset($ket->tipe) && $ket->tipe == 'voucher' && (!isset($ket->status) || $ket->status != 'Sudah Digunakan')) {
                $berlaku = isset($ket->berlaku_sampai) ? $ket->berlaku_sampai : date('Y-m-d', strtotime('+30 days'));
                if ($today <= $berlaku) {
                    $vouchers[] = [
                        'id_voucher' => $kq->id_tracking,
                        'nama_voucher' => $ket->nama_voucher,
                        'nominal' => isset($ket->diskon_persen) ? (int)$ket->diskon_persen : 10000,
                        'tipe_diskon' => isset($ket->diskon_persen) ? 'persen' : 'nominal',
                        'berlaku_sampai' => $berlaku
                    ];
                }
            }
        }

        // 3. Default Ongkir Voucher (if not used yet)
        $this->db->select('tracking_pesanan.*');
        $this->db->from('tracking_pesanan');
        $this->db->join('pesanan', 'pesanan.id_pesanan = tracking_pesanan.id_pesanan');
        $this->db->where('pesanan.id_customer', $id_customer);
        $this->db->where('tracking_pesanan.status', 'Voucher Used');
        $this->db->like('tracking_pesanan.keterangan', '"id_voucher":"default_ongkir"');
        $ongkir_used = $this->db->count_all_results() > 0;

        if (!$ongkir_used) {
            $vouchers[] = [
                'id_voucher' => 'default_ongkir',
                'nama_voucher' => 'Diskon Ongkir',
                'nominal' => 15000,
                'tipe_diskon' => 'nominal',
                'berlaku_sampai' => date('Y-m-d', strtotime('+30 days'))
            ];
        }

        echo json_encode(['status' => 'success', 'data' => $vouchers]);
    }

    public function proses() {
        if ($this->session->userdata('customer_login') !== true) {
            redirect('login');
        }

        $id_customer = $this->session->userdata('id_customer');
        $selected_ids = $this->session->userdata('selected_keranjang');
        
        if (empty($selected_ids)) {
            $this->session->set_flashdata('error', 'Pilih minimal satu produk untuk di-checkout.');
            redirect('keranjang');
        }

        // Ambil item keranjang yang dicentang saja
        $this->db->select('keranjang.*, produk.nama_produk, produk.harga, produk.gambar, produk.stok');
        $this->db->from('keranjang');
        $this->db->join('produk', 'produk.id_produk = keranjang.id_produk');
        $this->db->where('keranjang.id_customer', $id_customer);
        $this->db->where_in('keranjang.id_keranjang', $selected_ids);
        $cart_items = $this->db->get()->result();

        if (empty($cart_items)) {
            $this->session->set_flashdata('error', 'Produk yang dipilih tidak ditemukan di keranjang.');
            redirect('keranjang');
        }

        // Hitung Subtotal & Validasi Stok
        $subtotal = 0;
        $detail = [];
        foreach ($cart_items as $item) {
            if ($item->qty > $item->stok) {
                $this->session->set_flashdata('error', 'Stok untuk produk ' . $item->nama_produk . ' tidak mencukupi (Tersedia: ' . $item->stok . ').');
                redirect('keranjang');
            }
            $h_nasi = (int)($item->harga_jenis_nasi ?? 0);
            $h_bagian = (int)($item->harga_bagian_menu ?? 0);
            $h_topping = isset($item->harga_topping) ? (int)$item->harga_topping : 0;
            $h_minuman = (int)($item->harga_tambahan_minuman ?? 0);
            $unit_price = (int)$item->harga + $h_nasi + $h_bagian + $h_topping + $h_minuman;
            $subtotal_item = $unit_price * $item->qty;
            $subtotal += $subtotal_item;

            $detail[] = [
                'id_produk' => $item->id_produk,
                'qty' => $item->qty,
                'harga_satuan' => $item->harga,
                'level_sambal' => $item->level_sambal,
                'jenis_nasi' => $item->jenis_nasi,
                'harga_jenis_nasi' => $h_nasi,
                'bagian_menu' => $item->bagian_menu,
                'harga_bagian_menu' => $h_bagian,
                'jenis_minuman' => $item->jenis_minuman,
                'tingkat_gula' => $item->tingkat_gula,
                'harga_tambahan_minuman' => $h_minuman,
                'id_topping' => $item->id_topping,
                'subtotal_produk' => $subtotal_item
            ];
        }

        // Hitung Ongkir berdasarkan jarak lokasi
        $jarak = (float)$this->input->post('jarak');
        if ($jarak <= 0) {
            $jarak = 1.0; 
        }
        
        // Tariff: Gratis ongkir untuk 1km pertama, Rp 2.000 / km berikutnya
        if ($jarak <= 1.0) {
            $ongkir = 0;
        } else {
            $ongkir = ceil($jarak - 1.0) * 2000;
        }

        $total = $subtotal + $ongkir;

        // Terapkan Voucher Diskon jika ada
        $id_voucher = $this->input->post('id_voucher');
        $applied_voucher_info = null;

        if (!empty($id_voucher)) {
            if (is_numeric($id_voucher)) {
                // Compensation voucher tracking ID
                $kq = $this->db->get_where('tracking_pesanan', ['id_tracking' => $id_voucher])->row();
                if ($kq) {
                    $ket = json_decode($kq->keterangan);
                    if ($ket && isset($ket->tipe) && $ket->tipe == 'voucher') {
                        if (isset($ket->diskon_persen)) {
                            $potongan = ($ket->diskon_persen / 100) * $total;
                            $total = max(0, $total - $potongan);
                        } else {
                            $total = max(0, $total - 10000);
                        }
                        
                        $ket->status = 'Sudah Digunakan';
                        $this->db->where('id_tracking', $id_voucher)->update('tracking_pesanan', [
                            'keterangan' => json_encode($ket)
                        ]);
                        $applied_voucher_info = [
                            'id_voucher' => $id_voucher,
                            'nama_voucher' => $ket->nama_voucher,
                            'status' => 'Sudah Digunakan'
                        ];
                    }
                }
            } else if (strpos($id_voucher, 'promo_') === 0) {
                $id_promo = str_replace('promo_', '', $id_voucher);
                $this->load->model('M_promo');
                $pr = $this->M_promo->get_promo_by_id($id_promo);
                if ($pr) {
                    if ($pr->diskon <= 100) {
                        $potongan = ($pr->diskon / 100) * $total;
                    } else {
                        $potongan = $pr->diskon;
                    }
                    $total = max(0, $total - $potongan);
                    $applied_voucher_info = [
                        'id_voucher' => $id_voucher,
                        'id_promo' => $id_promo,
                        'nama_voucher' => $pr->judul_promo,
                        'status' => 'Sudah Digunakan'
                    ];

                    // Update claimed voucher tracking record if exists
                    $this->db->group_start();
                    $this->db->like('keterangan', '"id_customer":' . $id_customer);
                    $this->db->or_like('keterangan', '"id_customer":"' . $id_customer . '"');
                    $this->db->group_end();
                    $this->db->group_start();
                    $this->db->like('keterangan', '"id_promo":' . $id_promo);
                    $this->db->or_like('keterangan', '"id_promo":"' . $id_promo . '"');
                    $this->db->group_end();
                    $claimed_row = $this->db->get('tracking_pesanan')->row();

                    if ($claimed_row) {
                        $ket = json_decode($claimed_row->keterangan);
                        if ($ket) {
                            $ket->status = 'Sudah Digunakan';
                        }
                        $this->db->where('id_tracking', $claimed_row->id_tracking)->update('tracking_pesanan', [
                            'status' => 'Voucher Used',
                            'keterangan' => json_encode($ket),
                            'tgl_update' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            } else if ($id_voucher == 'default_ongkir') {
                $total = max(0, $total - 15000);
                $applied_voucher_info = [
                    'id_voucher' => 'default_ongkir',
                    'nama_voucher' => 'Diskon Ongkir',
                    'status' => 'Sudah Digunakan'
                ];
            }
        }

        // Cek Jam Operasional (Asia/Jakarta: Buka 09.00 WIB, Tutup 21.00 WIB)
        date_default_timezone_set('Asia/Jakarta');
        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        $now_time = date('H:i:s');
        $current_hour = (int)date('H');

        $info_operasional = null;

        if ($current_hour >= 21) {
            // Checkout pukul 21.00 WIB atau setelahnya
            $status_pesanan_awal = 'Pesanan Dijadwalkan';
            $scheduled_date = date('Y-m-d', strtotime('+1 day'));
            $scheduled_time = '09:00:00';
            $processing_date = $scheduled_date . ' 09:00:00';
            $info_operasional = 'Jam operasional telah berakhir. Pesanan Anda akan diproses besok mulai pukul 09.00 WIB.';
        } else if ($current_hour < 9) {
            // Checkout sebelum pukul 09.00 WIB
            $status_pesanan_awal = 'Pesanan Dijadwalkan';
            $scheduled_date = $today;
            $scheduled_time = '09:00:00';
            $processing_date = $today . ' 09:00:00';
            $info_operasional = 'Ayam Geprek Maseko belum buka. Pesanan Anda akan diproses hari ini mulai pukul 09.00 WIB.';
        } else {
            // Checkout pukul 09.00 – 20.59 WIB
            $status_pesanan_awal = 'Pesanan Diproses';
            $scheduled_date = $today;
            $scheduled_time = $now_time;
            $processing_date = $now;
        }

        if ($info_operasional) {
            $this->session->set_flashdata('info_jam_operasional', $info_operasional);
        }

        $pesanan = [
            'id_customer'       => $id_customer,
            'tgl_pesan'         => $now,
            'total_harga'       => $total,
            'status_pesanan'    => $status_pesanan_awal,
            'status_pembayaran' => 'Belum Bayar',
            'scheduled_date'    => $scheduled_date,
            'scheduled_time'    => $scheduled_time,
            'processing_date'   => $processing_date,
            'metode_pembayaran' => $this->input->post('metode_pembayaran'),
            'catatan'           => $this->input->post('catatan'),
            'alamat_pengiriman' => $this->input->post('alamat_pengiriman'),
            'latitude'          => $this->input->post('latitude'),
            'longitude'         => $this->input->post('longitude'),
            'jarak'             => $jarak,
            'estimasi_waktu'    => $this->input->post('estimasi_waktu')
        ];

        $id_pesanan = $this->M_pesanan->create_pesanan($pesanan, $detail, $selected_ids);
        
        // Log status awal pesanan ke tracking_pesanan
        $this->db->insert('tracking_pesanan', [
            'id_pesanan' => $id_pesanan,
            'status'     => $status_pesanan_awal,
            'tgl_update' => date('Y-m-d H:i:s'),
            'keterangan' => $info_operasional ?: 'Pesanan berhasil dibuat dan siap diproses.',
            'is_read'    => 0
        ]);

        if ($applied_voucher_info) {
            $this->db->insert('tracking_pesanan', [
                'id_pesanan' => $id_pesanan,
                'status'     => 'Voucher Used',
                'keterangan' => json_encode($applied_voucher_info),
                'tgl_update' => date('Y-m-d H:i:s'),
                'is_read'    => 1
            ]);
        }

        // Hapus session selected_keranjang setelah pesanan dibuat
        $this->session->unset_userdata('selected_keranjang');
        
        redirect('pembayaran/bayar/'.$id_pesanan);
    }
}

