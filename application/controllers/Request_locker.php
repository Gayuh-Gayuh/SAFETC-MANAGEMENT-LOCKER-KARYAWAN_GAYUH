<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Request_locker extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Request_model');
        $this->load->model('Employee_model');
        $this->load->model('Locker_model');
    }

    public function index() {
        $this->require_admin();
        $requests = $this->Request_model->get_pending_requests();

        $data = [
            'username'     => $this->username,
            'role'         => $this->role,
            'requests'     => $requests,
            'current_page' => 'request_locker'
        ];

        $this->load->view('request_locker/index', $data);
    }

    public function tambah() {
        $this->require_login();
        $this->load->model('User_model');

        $user = $this->User_model->get_by_npk($this->npk_log);

        $data = [
            'username'     => $this->username,
            'role'         => $this->role,
            'npk_log'      => $this->npk_log,
            'id'           => $this->user_id,
            'user_seksi'   => $user['seksi'] ?? '',
            'user_gender'  => $user['gender'] ?? '',
            'current_page' => 'tambah_locker'
        ];

        $this->load->view('request_locker/tambah', $data);
    }

    public function proses_tambah() {
        $this->require_login();

        if ($this->input->method() !== 'post') {
            show_error('Akses dilarang', 403);
            return;
        }

        $npk_log  = $this->input->post('npk_emp', TRUE);
        $username = $this->input->post('nama', TRUE);
        $seksi    = $this->input->post('seksi', TRUE);
        $gender   = $this->input->post('gender', TRUE);

        // Cek apakah employee sudah ada
        $employee = $this->Employee_model->get_by_npk($npk_log);

        if ($employee) {
            $employee_id = $employee['id'];
        } else {
            $emp_data = [
                'npk_emp' => $npk_log,
                'nama'    => $username,
                'seksi'   => $seksi,
                'gender'  => $gender
            ];
            $employee_id = $this->Employee_model->insert($emp_data);
        }

        if ($employee_id) {
            $request_data = [
                'employees_id'    => $employee_id,
                'seksi'           => $seksi,
                'gender'          => $gender,
                'status'          => 'pending',
                'tanggal_request' => date('Y-m-d H:i:s')
            ];
            $saved = $this->Request_model->insert_request($request_data);

            if ($saved) {
                $this->session->set_flashdata('status', 'request_terkirim');
                if ($this->role === 'Admin') {
                    redirect('dashboard?status=request_terkirim');
                } else {
                    redirect('locker_pribadi?status=request_terkirim');
                }
                return;
            }
        }

        $this->session->set_flashdata('status', 'gagal');
        if ($this->role === 'Admin') {
            redirect('dashboard?status=gagal');
        } else {
            redirect('locker_pribadi?status=gagal');
        }
    }

    public function get_available_lockers() {
        header('Content-Type: application/json');
        $gender = $this->input->get('gender', TRUE) ?? '';

        if (!in_array($gender, ['Laki-laki', 'Perempuan'])) {
            echo json_encode([]);
            return;
        }

        $lockers = $this->Locker_model->get_available_lockers_by_gender($gender);
        echo json_encode($lockers);
    }

    public function assign() {
        header('Content-Type: application/json');

        if ($this->input->method() !== 'post') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            return;
        }

        $this->require_admin();

        $request_id = $this->input->post('request_id', TRUE);
        $locker_id  = $this->input->post('locker_id', TRUE);

        $result = $this->Request_model->approve_request($request_id, $locker_id);
        echo json_encode($result);
    }

    public function reject() {
        header('Content-Type: application/json');

        if ($this->input->method() !== 'post') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            return;
        }

        $this->require_admin();

        $request_id = $this->input->post('request_id', TRUE);
        $result = $this->Request_model->reject_request($request_id);
        echo json_encode($result);
    }
}
