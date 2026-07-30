<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_customer');
        $this->load->model('M_admin');
    }

    public function login() {
        if ($this->session->userdata('status_login') === true || $this->session->userdata('role') === 'admin') {
            redirect('admin');
            return;
        }
        if ($this->session->userdata('customer_login') === true || $this->session->userdata('role') === 'customer') {
            redirect('home');
            return;
        }

        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');

        $this->load->view('template/header', ['title' => 'Masuk ke Akun']);
        $this->load->view('auth/login');
        $this->load->view('template/footer');
    }

    public function proses_login() {
        $email    = trim($this->input->post('email'));
        $password = $this->input->post('password');

        if (empty($email) || empty($password)) {
            $this->session->set_flashdata('error', 'Email atau password yang Anda masukkan tidak sesuai.');
            redirect('login');
            return;
        }

        $this->load->model('M_admin');
        $this->M_admin->check_default_admin();

        // 1. Cek Autentikasi Admin terlebih dahulu
        $admin = $this->M_admin->login($email, $password);
        if ($admin && is_object($admin) && $admin !== 'NOT_FOUND' && $admin !== 'WRONG_PASSWORD') {
            // Hancurkan & unset sisa session lama
            $this->session->unset_userdata([
                'id_customer', 'nama', 'foto', 'role', 'customer_login', 'selected_keranjang', 'intended_url', 'info_jam_operasional', 'voucher_session', 'id_admin', 'nama_lengkap', 'email', 'username', 'status_login'
            ]);
            if (isset($_SESSION)) {
                $_SESSION = array();
            }
            $this->session->sess_regenerate(TRUE);

            $this->session->set_userdata([
                'id_admin'     => $admin->id_admin,
                'nama_lengkap' => $admin->nama_lengkap,
                'email'        => $admin->email,
                'username'     => $admin->username,
                'role'         => 'admin',
                'status_login' => true
            ]);

            redirect('admin');
            return;
        }

        // 2. Cek Autentikasi Customer
        $customer = $this->M_customer->login($email, $password);
        if ($customer && is_object($customer) && $customer !== 'NOT_FOUND' && $customer !== 'WRONG_PASSWORD') {
            // Cek keaktifan akun (jika ada atribut status)
            if (isset($customer->status) && in_array(strtolower($customer->status), ['nonaktif', '0', 'inactive', 'disabled'])) {
                $this->session->set_flashdata('error', 'Akun belum aktif. Silakan hubungi administrator.');
                redirect('login');
                return;
            }

            // Hancurkan & unset sisa session lama
            $this->session->unset_userdata([
                'id_customer', 'nama', 'foto', 'role', 'customer_login', 'selected_keranjang', 'intended_url', 'info_jam_operasional', 'voucher_session', 'id_admin', 'nama_lengkap', 'email', 'username', 'status_login'
            ]);
            if (isset($_SESSION)) {
                $_SESSION = array();
            }
            $this->session->sess_regenerate(TRUE);

            $this->session->set_userdata([
                'id_customer'    => $customer->id_customer,
                'nama'           => $customer->nama,
                'email'          => $customer->email,
                'foto'           => $customer->foto,
                'role'           => 'customer',
                'customer_login' => true
            ]);

            $intended_url = $this->session->userdata('intended_url');
            if ($intended_url) {
                $this->session->unset_userdata('intended_url');
                redirect($intended_url);
            } else {
                redirect('home');
            }
            return;
        }

        // 3. Jika email / password salah atau akun tidak ditemukan
        $this->session->set_flashdata('error', 'Email atau password yang Anda masukkan tidak sesuai.');
        redirect('login');
    }

    public function register() {
        if ($this->session->userdata('customer_login') === true || $this->session->userdata('role') === 'customer') {
            redirect('home');
        }
        $this->load->view('template/header', ['title' => 'Register Customer']);
        $this->load->view('auth/register');
        $this->load->view('template/footer');
    }

    public function proses_register() {
        $password            = $this->input->post('password');
        $konfirmasi_password = $this->input->post('konfirmasi_password');

        if ($password !== $konfirmasi_password) {
            $this->session->set_flashdata('error', 'Password dan Konfirmasi Password tidak cocok.');
            redirect('auth/register');
            return;
        }

        $data = [
            'nama'    => $this->input->post('nama'),
            'email'   => $this->input->post('email'),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'no_telp' => $this->input->post('no_telp')
        ];
        $this->M_customer->register($data);
        
        // Auto login
        $customer = $this->M_customer->login($this->input->post('email'), $password);
        if ($customer && is_object($customer)) {
            // Regenerate session ID
            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata([
                'id_customer'    => $customer->id_customer,
                'nama'           => $customer->nama,
                'email'          => $customer->email,
                'role'           => 'customer',
                'customer_login' => true
            ]);
            redirect('home');
        } else {
            $this->session->set_flashdata('success', 'Registrasi berhasil, silakan login.');
            redirect('login');
        }
    }

    public function lupa_password() {
        if ($this->session->userdata('customer_login') === true || $this->session->userdata('role') === 'customer') {
            redirect('home');
        }
        $this->load->view('template/header', ['title' => 'Reset Password - Ayam Geprek Maseko']);
        $this->load->view('auth/lupa_password');
        $this->load->view('template/footer');
    }

    public function proses_lupa_password() {
        $email               = trim($this->input->post('email'));
        $password            = $this->input->post('password');
        $konfirmasi_password = $this->input->post('konfirmasi_password');

        if (empty($email) || empty($password) || empty($konfirmasi_password)) {
            $this->session->set_flashdata('error', 'Semua kolom wajib diisi.');
            redirect('auth/lupa_password');
            return;
        }

        $customer = $this->M_customer->get_by_email($email);
        if (!$customer) {
            $this->session->set_flashdata('error', 'Email tidak terdaftar dalam sistem.');
            redirect('auth/lupa_password');
            return;
        }

        if ($password !== $konfirmasi_password) {
            $this->session->set_flashdata('error', 'Password baru dan Konfirmasi Password tidak cocok.');
            redirect('auth/lupa_password');
            return;
        }

        if (strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Password minimal 6 karakter.');
            redirect('auth/lupa_password');
            return;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $this->M_customer->reset_password($email, $hashed_password);

        $this->session->set_flashdata('success', 'Password berhasil diperbarui! Silakan login dengan password baru Anda.');
        redirect('login');
    }

    public function admin() {
        redirect('login');
    }

    public function proses_admin() {
        return $this->proses_login();
    }

    public function logout() {
        $this->session->unset_userdata([
            'id_customer', 'nama', 'foto', 'role', 'customer_login', 'selected_keranjang', 'intended_url', 'info_jam_operasional', 'voucher_session', 'id_admin', 'nama_lengkap', 'email', 'username', 'status_login'
        ]);
        if (isset($_SESSION)) {
            $_SESSION = array();
        }
        $this->session->sess_destroy();

        if (isset($_COOKIE['ci_session'])) {
            setcookie('ci_session', '', time() - 3600, '/');
            unset($_COOKIE['ci_session']);
        }
        if (isset($_COOKIE['remember_me'])) {
            setcookie('remember_me', '', time() - 3600, '/');
            unset($_COOKIE['remember_me']);
        }

        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');

        if (session_status() === PHP_SESSION_ACTIVE) {
            @session_regenerate_id(TRUE);
        }

        redirect('login');
    }

    public function admin_logout() {
        return $this->logout();
    }
}
