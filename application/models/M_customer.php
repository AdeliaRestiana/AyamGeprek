<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_customer extends CI_Model {

    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            return 'NOT_FOUND';
        }
        $this->db->where('email', $email);
        $customer = $this->db->get('customer')->row();

        if (!$customer) {
            return 'NOT_FOUND';
        }

        if (password_verify($password, $customer->password)) {
            return $customer;
        } else if ($customer->password === md5($password)) {
            return $customer;
        }
        
        return 'WRONG_PASSWORD';
    }

    public function register($data) {
        return $this->db->insert('customer', $data);
    }

    public function get_customer($id) {
        $this->db->where('id_customer', $id);
        return $this->db->get('customer')->row();
    }

    public function get_by_email($email) {
        $this->db->where('email', $email);
        return $this->db->get('customer')->row();
    }

    public function reset_password($email, $password) {
        $this->db->where('email', $email);
        return $this->db->update('customer', ['password' => $password]);
    }

    public function get_alamat_customer($id_customer) {
        $this->db->where('id_customer', $id_customer);
        $this->db->order_by('is_utama', 'DESC');
        $this->db->order_by('id_alamat', 'DESC');
        return $this->db->get('alamat_customer')->result();
    }

    public function get_alamat_utama($id_customer) {
        $this->db->where('id_customer', $id_customer);
        $this->db->where('is_utama', 1);
        $res = $this->db->get('alamat_customer')->row();

        if (!$res) {
            $this->db->where('id_customer', $id_customer);
            $this->db->order_by('id_alamat', 'ASC');
            $res = $this->db->get('alamat_customer')->row();
        }
        return $res;
    }

    public function get_alamat_by_id($id_alamat, $id_customer) {
        $this->db->where('id_alamat', $id_alamat);
        $this->db->where('id_customer', $id_customer);
        return $this->db->get('alamat_customer')->row();
    }

    public function simpan_alamat($data, $id_alamat = null) {
        if ($data['is_utama'] == 1) {
            $this->db->where('id_customer', $data['id_customer']);
            $this->db->update('alamat_customer', ['is_utama' => 0]);

            $full = $data['alamat_lengkap'] . ', ' . $data['kelurahan'] . ', ' . $data['kecamatan'] . ', ' . $data['kota_kabupaten'] . ', ' . $data['provinsi'] . ' ' . $data['kode_pos'];
            $this->db->where('id_customer', $data['id_customer']);
            $this->db->update('customer', ['alamat' => $full]);
        }

        if ($id_alamat) {
            $this->db->where('id_alamat', $id_alamat);
            $this->db->where('id_customer', $data['id_customer']);
            $this->db->update('alamat_customer', $data);
            return $id_alamat;
        } else {
            $this->db->insert('alamat_customer', $data);
            return $this->db->insert_id();
        }
    }

    public function set_alamat_utama($id_alamat, $id_customer) {
        $this->db->where('id_customer', $id_customer);
        $this->db->update('alamat_customer', ['is_utama' => 0]);

        $this->db->where('id_alamat', $id_alamat);
        $this->db->where('id_customer', $id_customer);
        $res = $this->db->update('alamat_customer', ['is_utama' => 1]);

        $row = $this->get_alamat_by_id($id_alamat, $id_customer);
        if ($row) {
            $full = $row->alamat_lengkap . ', ' . $row->kelurahan . ', ' . $row->kecamatan . ', ' . $row->kota_kabupaten . ', ' . $row->provinsi . ' ' . $row->kode_pos;
            $this->db->where('id_customer', $id_customer);
            $this->db->update('customer', ['alamat' => $full]);
        }
        return $res;
    }

    public function hapus_alamat($id_alamat, $id_customer) {
        $row = $this->get_alamat_by_id($id_alamat, $id_customer);
        if (!$row) return false;

        $is_utama = $row->is_utama;

        $this->db->where('id_alamat', $id_alamat);
        $this->db->where('id_customer', $id_customer);
        $this->db->delete('alamat_customer');

        if ($is_utama) {
            $next = $this->db->where('id_customer', $id_customer)->order_by('id_alamat', 'DESC')->get('alamat_customer')->row();
            if ($next) {
                $this->set_alamat_utama($next->id_alamat, $id_customer);
            }
        }
        return true;
    }
}
