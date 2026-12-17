<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Dashboard extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_admin();
        $this->load->model('Locker_model');
    }

    public function index() {
        $occupancy = $this->Locker_model->get_gender_occupancy();
        $attention_count = $this->Locker_model->get_attention_count();
        $status_stats = $this->Locker_model->get_status_stats();
        $top_seksi = $this->Locker_model->get_top_seksi(10);
        $recent_assignments = $this->Locker_model->get_recent_assignments(6);

        $seksi_labels = [];
        $seksi_data = [];
        foreach ($top_seksi as $row) {
            $seksi_labels[] = $row['seksi'];
            $seksi_data[] = (int)$row['total'];
        }

        $data = [
            'username'           => $this->username,
            'role'               => $this->role,
            'id'                 => $this->user_id,
            'gender_stats'       => $occupancy['stats'],
            'total_locker'       => $occupancy['total_locker'],
            'total_terisi'       => $occupancy['total_terisi'],
            'total_kosong'       => $occupancy['total_kosong'],
            'total_pct'          => $occupancy['total_pct'],
            'perhatian_count'    => $attention_count,
            'status_stats'       => $status_stats,
            'seksi_labels'       => $seksi_labels,
            'seksi_data'         => $seksi_data,
            'recent_assignments' => $recent_assignments,
            'current_page'       => 'dashboard'
        ];

        $this->load->view('dashboard/index', $data);
    }
}
