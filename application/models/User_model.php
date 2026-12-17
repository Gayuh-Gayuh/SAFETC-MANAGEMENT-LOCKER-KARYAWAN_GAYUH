<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_user($npk_log, $pass) {
        $this->db->where('npk_log', $npk_log);
        $this->db->where('pass', $pass);
        return $this->db->get('users')->row_array();
    }

    public function get_by_npk($npk_log) {
        $this->db->where('npk_log', $npk_log);
        return $this->db->get('users')->row_array();
    }

    public function get_by_username($username) {
        $this->db->where('username', $username);
        return $this->db->get('users')->row_array();
    }

    public function insert_user($data) {
        return $this->db->insert('users', $data);
    }
}
