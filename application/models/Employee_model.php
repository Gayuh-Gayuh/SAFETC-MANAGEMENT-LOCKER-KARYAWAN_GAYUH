<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Employee_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('employees')->row_array();
    }

    public function get_by_npk($npk_emp) {
        $this->db->where('npk_emp', $npk_emp);
        return $this->db->get('employees')->row_array();
    }

    public function insert($data) {
        $this->db->insert('employees', $data);
        return $this->db->insert_id();
    }

    public function get_all() {
        return $this->db->get('employees')->result_array();
    }
}
