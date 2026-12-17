<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class MY_Controller extends CI_Controller {

    protected $user_id;
    protected $username;
    protected $role;
    protected $npk_log;

    public function __construct() {
        parent::__construct();
        $this->user_id = $this->session->userdata('id');
        $this->username = $this->session->userdata('username');
        $this->role = $this->session->userdata('role');
        $this->npk_log = $this->session->userdata('npk_log');
    }

    protected function require_login() {
        if (!$this->session->userdata('username')) {
            redirect('login');
            exit;
        }
    }

    protected function require_admin() {
        $this->require_login();
        if ($this->role !== 'Admin') {
            redirect('locker_pribadi');
            exit;
        }
    }

    protected function require_guest() {
        if ($this->session->userdata('username')) {
            if ($this->role === 'Admin') {
                redirect('dashboard');
            } else {
                redirect('locker_pribadi');
            }
            exit;
        }
    }
}
