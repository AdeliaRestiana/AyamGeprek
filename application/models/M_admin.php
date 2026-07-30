<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_admin extends CI_Model {

    public function check_default_admin() {
        $default_email = 'adminmaseko@gmail.com';
        $default_password = 'Admin1234';

        // Check if admin with adminmaseko@gmail.com exists
        $admin = $this->db->get_where('admin', ['email' => $default_email])->row();

        if (!$admin) {
            // Check if there is an existing admin account in the DB
            $old_admin = $this->db->get('admin')->row();
            if ($old_admin) {
                // Update existing admin account to adminmaseko@gmail.com / Admin1234
                $this->db->where('id_admin', $old_admin->id_admin)->update('admin', [
                    'username'     => 'adminmaseko',
                    'email'        => $default_email,
                    'password'     => password_hash($default_password, PASSWORD_DEFAULT),
                    'nama_lengkap' => 'Admin Maseko',
                    'role'         => 'admin'
                ]);
            } else {
                // Create new default admin account
                $data = [
                    'username'     => 'adminmaseko',
                    'email'        => $default_email,
                    'password'     => password_hash($default_password, PASSWORD_DEFAULT),
                    'nama_lengkap' => 'Admin Maseko',
                    'role'         => 'admin'
                ];
                $this->db->insert('admin', $data);
            }
        } else {
            // Ensure password matches Admin1234
            if (!password_verify($default_password, $admin->password)) {
                $this->db->where('id_admin', $admin->id_admin)->update('admin', [
                    'password' => password_hash($default_password, PASSWORD_DEFAULT)
                ]);
            }
        }
    }

    /**
     * Login admin — tidak memanggil check_default_admin() lagi di sini
     * karena sudah dipanggil oleh controller sebelum memanggil method ini.
     * Select kolom spesifik untuk menghindari SELECT *.
     */
    public function login($email, $password) {
        $this->db->select('id_admin, username, email, nama_lengkap, role, password');
        $this->db->group_start();
        $this->db->where('email', $email);
        $this->db->or_where('username', $email);
        $this->db->group_end();

        $admin = $this->db->get('admin')->row();

        if ($admin) {
            if (password_verify($password, $admin->password)) {
                return $admin;
            } else {
                return 'WRONG_PASSWORD';
            }
        }
        return 'NOT_FOUND';
    }

    public function get_admin($id) {
        $this->db->where('id_admin', $id);
        return $this->db->get('admin')->row();
    }

    public function update_admin($id, $data) {
        $this->db->where('id_admin', $id);
        return $this->db->update('admin', $data);
    }
}
