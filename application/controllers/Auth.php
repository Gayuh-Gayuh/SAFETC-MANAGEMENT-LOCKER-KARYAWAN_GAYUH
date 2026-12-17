<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Auth extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        $this->require_guest();
        $this->load->view('auth/login');
    }

    public function login() {
        $this->index();
    }

    public function proses_login() {
        $npk_log = $this->input->post('npk_log', TRUE);
        $pass = $this->input->post('pass', TRUE);

        $user_by_npk = $this->User_model->get_by_npk($npk_log);

        if (!$user_by_npk) {
            $data['error'] = 'Username Belum Terdaftar!';
            $this->load->view('auth/login_result', $data);
            return;
        }

        if ($pass !== $user_by_npk['pass']) {
            $data['error'] = 'Password Salah!';
            $this->load->view('auth/login_result', $data);
            return;
        }

        $session_data = [
            'id'       => $user_by_npk['id'],
            'npk_log'  => $user_by_npk['npk_log'],
            'username' => $user_by_npk['username'],
            'role'     => $user_by_npk['role']
        ];
        $this->session->set_userdata($session_data);

        if ($user_by_npk['role'] === 'Admin') {
            redirect('dashboard');
        } else {
            redirect('locker_pribadi');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        $this->load->view('auth/logout');
    }

    public function daftar() {
        $this->load->view('auth/daftar');
    }

    public function proses_daftar() {
        $npk_log  = $this->input->post('npk_log', TRUE);
        $username = $this->input->post('username', TRUE);
        $seksi    = trim((string)$this->input->post('seksi', TRUE));
        $gender   = $this->input->post('gender', TRUE);
        $pass     = $this->input->post('pass', TRUE);
        $role     = $this->input->post('role', TRUE);

        $allowed_gender = ['Laki-laki', 'Perempuan'];
        if (!in_array($gender, $allowed_gender, true)) {
            $gender = 'Laki-laki';
        }

        if (empty($username) || empty($pass) || empty($seksi)) {
            $data['error'] = 'Masih ada Data yang Kosong';
            $data['back_url'] = site_url('daftar');
            $this->load->view('auth/daftar_result', $data);
            return;
        }

        $existing = $this->User_model->get_by_username($username);
        if ($existing) {
            $data['error'] = 'Username Sudah Terdaftar!';
            $data['back_url'] = site_url('daftar');
            $this->load->view('auth/daftar_result', $data);
            return;
        }

        $insert_data = [
            'npk_log'  => $npk_log,
            'username' => $username,
            'seksi'    => $seksi,
            'gender'   => $gender,
            'pass'     => $pass,
            'role'     => $role
        ];

        $simpan = $this->User_model->insert_user($insert_data);
        if ($simpan) {
            $data['success'] = 'Pendaftaran Berhasil, kembali ke';
            $data['target_url'] = site_url('dashboard');
            $data['target_label'] = 'Dashboard';
            $this->load->view('auth/daftar_result', $data);
        } else {
            $data['error'] = 'Proses Gagal menyimpan user';
            $data['back_url'] = site_url('daftar');
            $this->load->view('auth/daftar_result', $data);
        }
    }
}
