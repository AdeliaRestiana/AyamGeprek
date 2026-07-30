<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_inventori extends CI_Model {

    public function sync_inventori_with_produk() {
        $produk_list = $this->db->get('produk')->result();
        foreach ($produk_list as $p) {
            $check = $this->db->get_where('inventori', ['id_produk' => $p->id_produk])->row();
            if (!$check) {
                $stk = isset($p->stok) ? (int)$p->stok : 0;
                $min = isset($p->min_stok) ? (int)$p->min_stok : 10;
                $status = ($stk <= 0) ? 'Habis' : (($stk <= $min) ? 'Hampir Habis' : 'Tersedia');

                $this->db->insert('inventori', [
                    'id_produk'    => $p->id_produk,
                    'nama_bahan'   => $p->nama_produk,
                    'stok_tersedia'=> $stk,
                    'stok'         => $stk,
                    'min_stok'     => $min,
                    'status_stok'  => $status,
                    'tgl_update'   => date('Y-m-d H:i:s')
                ]);
            }
        }
    }

    public function get_all_inventori() {
        $this->sync_inventori_with_produk();

        $this->db->select('inventori.*, produk.nama_produk, produk.harga, kategori.nama_kategori');
        $this->db->from('inventori');
        $this->db->join('produk', 'produk.id_produk = inventori.id_produk', 'left');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->order_by('inventori.id_inventori', 'DESC');
        $items = $this->db->get()->result();

        // Update status_stok dinamis
        foreach ($items as $item) {
            $stk = (int) $item->stok;
            $min = (int) $item->min_stok;
            if ($stk <= 0) {
                $status = 'Habis';
            } else if ($stk <= $min) {
                $status = 'Hampir Habis';
            } else {
                $status = 'Tersedia';
            }
            if ($item->status_stok !== $status) {
                $this->db->where('id_inventori', $item->id_inventori);
                $this->db->update('inventori', ['status_stok' => $status]);
                $item->status_stok = $status;
            }
        }
        return $items;
    }

    public function get_inventori_by_id($id_inventori) {
        $this->db->select('inventori.*, produk.nama_produk, kategori.nama_kategori');
        $this->db->from('inventori');
        $this->db->join('produk', 'produk.id_produk = inventori.id_produk', 'left');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->where('inventori.id_inventori', $id_inventori);
        return $this->db->get()->row();
    }

    public function get_inventori_by_produk($id_produk) {
        $this->db->where('id_produk', $id_produk);
        return $this->db->get('inventori')->row();
    }

    public function tambah_stok($id_inventori, $jumlah) {
        $inv = $this->get_inventori_by_id($id_inventori);
        if (!$inv) return false;

        $stok_baru = (int)$inv->stok + (int)$jumlah;
        $min = (int)$inv->min_stok;

        $status = 'Tersedia';
        if ($stok_baru <= 0) $status = 'Habis';
        else if ($stok_baru <= $min) $status = 'Hampir Habis';

        $now = date('Y-m-d H:i:s');
        $this->db->where('id_inventori', $id_inventori);
        $this->db->update('inventori', [
            'stok'        => $stok_baru,
            'status_stok' => $status,
            'tgl_update'  => $now
        ]);

        // Sync ke tabel produk
        if ($inv->id_produk) {
            $this->db->where('id_produk', $inv->id_produk);
            $this->db->update('produk', [
                'stok'        => $stok_baru,
                'status_menu' => ($stok_baru <= 0 ? 'kosong' : 'tersedia')
            ]);
        }

        return true;
    }

    public function kurang_stok($id_inventori, $jumlah) {
        $inv = $this->get_inventori_by_id($id_inventori);
        if (!$inv) return false;

        $stok_baru = (int)$inv->stok - (int)$jumlah;
        if ($stok_baru < 0) $stok_baru = 0;
        $min = (int)$inv->min_stok;

        $status = 'Tersedia';
        if ($stok_baru <= 0) $status = 'Habis';
        else if ($stok_baru <= $min) $status = 'Hampir Habis';

        $now = date('Y-m-d H:i:s');
        $this->db->where('id_inventori', $id_inventori);
        $this->db->update('inventori', [
            'stok'        => $stok_baru,
            'status_stok' => $status,
            'tgl_update'  => $now
        ]);

        // Sync ke tabel produk
        if ($inv->id_produk) {
            $this->db->where('id_produk', $inv->id_produk);
            $this->db->update('produk', [
                'stok'        => $stok_baru,
                'status_menu' => ($stok_baru <= 0 ? 'kosong' : 'tersedia')
            ]);
        }

        return true;
    }

    public function edit_stok($id_inventori, $stok_baru, $min_stok = null) {
        $inv = $this->get_inventori_by_id($id_inventori);
        if (!$inv) return false;

        $stok_baru = (int)$stok_baru;
        if ($stok_baru < 0) $stok_baru = 0;

        $min = ($min_stok !== null) ? (int)$min_stok : (int)$inv->min_stok;

        $status = 'Tersedia';
        if ($stok_baru <= 0) $status = 'Habis';
        else if ($stok_baru <= $min) $status = 'Hampir Habis';

        $now = date('Y-m-d H:i:s');
        $this->db->where('id_inventori', $id_inventori);
        $this->db->update('inventori', [
            'stok'        => $stok_baru,
            'min_stok'    => $min,
            'status_stok' => $status,
            'tgl_update'  => $now
        ]);

        // Sync ke tabel produk
        if ($inv->id_produk) {
            $this->db->where('id_produk', $inv->id_produk);
            $this->db->update('produk', [
                'stok'        => $stok_baru,
                'min_stok'    => $min,
                'status_menu' => ($stok_baru <= 0 ? 'kosong' : 'tersedia')
            ]);
        }

        return true;
    }

    public function get_inventory_stats() {
        $items = $this->db->get('inventori')->result();
        
        $total_inventori = count($items);
        $total_nilai = 0;
        $total_barang = 0;
        $hampir_habis = 0;
        $habis = 0;

        foreach ($items as $i) {
            $stk = (int)$i->stok;
            $min = (int)($i->min_stok ?? 10);
            $hrg = (int)($i->harga_satuan ?? 0);

            $total_barang += $stk;
            $total_nilai += ($stk * $hrg);

            if ($stk <= 0) {
                $habis++;
            } else if ($stk <= $min) {
                $hampir_habis++;
            }
        }

        return [
            'total_inventori' => $total_inventori,
            'total_nilai_inventori' => $total_nilai,
            'total_nilai_inventori_formatted' => 'Rp ' . number_format($total_nilai, 0, ',', '.'),
            'total_barang' => $total_barang,
            'hampir_habis' => $hampir_habis,
            'barang_hampir_habis' => $hampir_habis,
            'habis' => $habis,
            'barang_habis' => $habis
        ];
    }

    public function insert_inventori($data) {
        $stok = (int)$data['stok'];
        $min = isset($data['min_stok']) ? (int)$data['min_stok'] : 10;

        $status = 'Tersedia';
        if ($stok <= 0) $status = 'Habis';
        else if ($stok <= $min) $status = 'Hampir Habis';

        $insert_data = [
            'nama_bahan'   => trim($data['nama_bahan']),
            'kategori'     => !empty($data['kategori']) ? trim($data['kategori']) : 'Bahan Baku',
            'stok'         => $stok,
            'stok_tersedia'=> $stok,
            'min_stok'     => $min,
            'satuan'       => !empty($data['satuan']) ? trim($data['satuan']) : 'pcs',
            'harga_satuan' => (int)$data['harga_satuan'],
            'supplier'     => !empty($data['supplier']) ? trim($data['supplier']) : '-',
            'tgl_masuk'    => !empty($data['tgl_masuk']) ? $data['tgl_masuk'] : date('Y-m-d'),
            'keterangan'   => !empty($data['keterangan']) ? trim($data['keterangan']) : '',
            'status_stok'  => $status,
            'id_produk'    => !empty($data['id_produk']) ? (int)$data['id_produk'] : NULL,
            'tgl_update'   => date('Y-m-d H:i:s')
        ];

        $this->db->insert('inventori', $insert_data);
        return $this->db->insert_id();
    }

    public function update_inventori($id_inventori, $data) {
        $inv = $this->get_inventori_by_id($id_inventori);
        if (!$inv) return false;

        $stok = (int)$data['stok'];
        $min = isset($data['min_stok']) ? (int)$data['min_stok'] : (int)$inv->min_stok;

        $status = 'Tersedia';
        if ($stok <= 0) $status = 'Habis';
        else if ($stok <= $min) $status = 'Hampir Habis';

        $update_data = [
            'nama_bahan'   => trim($data['nama_bahan']),
            'kategori'     => !empty($data['kategori']) ? trim($data['kategori']) : $inv->kategori,
            'stok'         => $stok,
            'stok_tersedia'=> $stok,
            'min_stok'     => $min,
            'satuan'       => !empty($data['satuan']) ? trim($data['satuan']) : $inv->satuan,
            'harga_satuan' => (int)$data['harga_satuan'],
            'supplier'     => !empty($data['supplier']) ? trim($data['supplier']) : $inv->supplier,
            'tgl_masuk'    => !empty($data['tgl_masuk']) ? $data['tgl_masuk'] : $inv->tgl_masuk,
            'keterangan'   => isset($data['keterangan']) ? trim($data['keterangan']) : $inv->keterangan,
            'status_stok'  => $status,
            'tgl_update'   => date('Y-m-d H:i:s')
        ];

        $this->db->where('id_inventori', $id_inventori);
        $this->db->update('inventori', $update_data);

        // Sync ke tabel produk jika terhubung
        if ($inv->id_produk) {
            $this->db->where('id_produk', $inv->id_produk);
            $this->db->update('produk', [
                'stok'        => $stok,
                'min_stok'    => $min,
                'status_menu' => ($stok <= 0 ? 'kosong' : 'tersedia')
            ]);
        }

        return true;
    }

    public function delete_inventori($id_inventori) {
        $inv = $this->get_inventori_by_id($id_inventori);
        if (!$inv) return false;

        $this->db->where('id_inventori', $id_inventori);
        return $this->db->delete('inventori');
    }

    public function kurangi_stok_pembelian($id_produk, $qty) {
        $qty = (int) $qty;
        if ($qty <= 0) return;

        $inv = $this->get_inventori_by_produk($id_produk);
        if ($inv) {
            $stok_baru = (int)$inv->stok - $qty;
            if ($stok_baru < 0) $stok_baru = 0;
            $min = (int)$inv->min_stok;

            $status = 'Tersedia';
            if ($stok_baru <= 0) $status = 'Habis';
            else if ($stok_baru <= $min) $status = 'Hampir Habis';

            $now = date('Y-m-d H:i:s');
            $this->db->where('id_inventori', $inv->id_inventori);
            $this->db->update('inventori', [
                'stok'        => $stok_baru,
                'status_stok' => $status,
                'tgl_update'  => $now
            ]);
        }

        // Update di tabel produk juga (FIX: use update instead of get)
        $this->db->where('id_produk', $id_produk);
        $this->db->set('stok', 'GREATEST(0, stok - ' . $qty . ')', FALSE);
        $this->db->update('produk');

        // Check if stok <= 0 and set status_menu = 'kosong'
        $prod = $this->db->where('id_produk', $id_produk)->get('produk')->row();
        if ($prod && (int)$prod->stok <= 0) {
            $this->db->where('id_produk', $id_produk);
            $this->db->update('produk', ['status_menu' => 'kosong']);
        }
    }
}
