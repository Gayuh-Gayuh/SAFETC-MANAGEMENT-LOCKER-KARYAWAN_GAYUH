<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Locker extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_admin();
        $this->load->model('Locker_model');
    }

    public function pria() {
        $filter_gender = $this->input->get('gender', TRUE) ?? 'Laki-laki';
        if (!in_array($filter_gender, ['Laki-laki', 'Semua'])) {
            $filter_gender = 'Laki-laki';
        }

        $search = $this->input->get('search', TRUE) ?? '';
        $per_page = (int)($this->input->get('per_page', TRUE) ?? 10);
        if (!in_array($per_page, [5, 10, 25, 50, 100])) {
            $per_page = 10;
        }

        $page = max(1, (int)($this->input->get('page', TRUE) ?? 1));
        $offset = ($page - 1) * $per_page;

        $gender_param = ($filter_gender === 'Semua') ? null : 'Laki-laki';
        $page_title_suffix = ($filter_gender === 'Semua') ? 'Semua Karyawan' : 'Karyawan Pria';

        $kpi_data = $this->Locker_model->get_kpi_counts($gender_param);
        $total_records = $this->Locker_model->count_assignments($gender_param, $search);
        $total_pages = ceil($total_records / $per_page);
        $assignments = $this->Locker_model->get_assignments($gender_param, $search, $per_page, $offset);
        $stats_data = $this->Locker_model->get_stats_for_pdf();
        $seksi_data = $this->Locker_model->get_seksi_stats_for_pdf();

        $data = [
            'username'          => $this->username,
            'role'              => $this->role,
            'filter_gender'     => $filter_gender,
            'gender_type'       => 'pria',
            'page_title_suffix' => $page_title_suffix,
            'search'            => $search,
            'items_per_page'    => $per_page,
            'page'              => $page,
            'offset'            => $offset,
            'total_records'     => $total_records,
            'total_pages'       => $total_pages,
            'kpi_data'          => $kpi_data,
            'total_cap'         => $kpi_data['total_cap'],
            'total_kosong'      => $kpi_data['total_kosong'],
            'assignments'       => $assignments,
            'stats_data'        => $stats_data,
            'seksi_data'        => $seksi_data,
            'current_page'      => 'locker_pria'
        ];

        $this->load->view('locker/index', $data);
    }

    public function wanita() {
        $filter_gender = $this->input->get('gender', TRUE) ?? 'Perempuan';
        if (!in_array($filter_gender, ['Perempuan', 'Laki-laki', 'Semua'])) {
            $filter_gender = 'Perempuan';
        }

        $search = $this->input->get('search', TRUE) ?? '';
        $per_page = (int)($this->input->get('per_page', TRUE) ?? 10);
        if (!in_array($per_page, [5, 10, 25, 50, 100])) {
            $per_page = 10;
        }

        $page = max(1, (int)($this->input->get('page', TRUE) ?? 1));
        $offset = ($page - 1) * $per_page;

        $gender_param = ($filter_gender === 'Semua') ? null : $filter_gender;
        if ($filter_gender === 'Laki-laki') {
            $page_title_suffix = 'Karyawan Pria';
        } elseif ($filter_gender === 'Perempuan') {
            $page_title_suffix = 'Karyawan Wanita';
        } else {
            $page_title_suffix = 'Semua Karyawan';
        }

        $kpi_data = $this->Locker_model->get_kpi_counts($gender_param);
        $total_records = $this->Locker_model->count_assignments($gender_param, $search);
        $total_pages = ceil($total_records / $per_page);
        $assignments = $this->Locker_model->get_assignments($gender_param, $search, $per_page, $offset);
        $stats_data = $this->Locker_model->get_stats_for_pdf();
        $seksi_data = $this->Locker_model->get_seksi_stats_for_pdf();

        $data = [
            'username'          => $this->username,
            'role'              => $this->role,
            'filter_gender'     => $filter_gender,
            'gender_type'       => 'wanita',
            'page_title_suffix' => $page_title_suffix,
            'search'            => $search,
            'items_per_page'    => $per_page,
            'page'              => $page,
            'offset'            => $offset,
            'total_records'     => $total_records,
            'total_pages'       => $total_pages,
            'kpi_data'          => $kpi_data,
            'total_cap'         => $kpi_data['total_cap'],
            'total_kosong'      => $kpi_data['total_kosong'],
            'assignments'       => $assignments,
            'stats_data'        => $stats_data,
            'seksi_data'        => $seksi_data,
            'current_page'      => 'locker_wanita'
        ];

        $this->load->view('locker/index', $data);
    }

    public function tidak_terpakai() {
        $filter = $this->input->get('status', TRUE) ?? 'Semua';
        $allowed_filters = ['unused', 'Semua', 'Kosong', 'Rusak', 'Diperbaiki', 'Terisi'];
        if (!in_array($filter, $allowed_filters, true)) {
            $filter = 'Semua';
        }

        $lockers = $this->Locker_model->get_lockers_filtered($filter);
        $status_counts = $this->Locker_model->get_locker_status_counts();

        $data = [
            'username'       => $this->username,
            'role'           => $this->role,
            'lockers'        => $lockers,
            'filter'         => $filter,
            'status_counts'  => $status_counts,
            'current_page'   => 'locker_tidak_terpakai'
        ];

        $this->load->view('locker/rekap', $data);
    }

    public function update_status() {
        if ($this->input->method() !== 'post') {
            redirect('locker_tidak_terpakai');
            return;
        }

        $locker_id = (int)$this->input->post('locker_id', TRUE);
        $status    = $this->input->post('status', TRUE);

        if ($locker_id && $this->Locker_model->update_locker_status($locker_id, $status)) {
            $this->session->set_flashdata('success', 'Status locker berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui status locker.');
        }

        redirect('locker_tidak_terpakai');
    }

    public function riwayat($locker_id = null) {
        $this->require_admin();
        header('Content-Type: application/json');

        $locker_id = (int)$locker_id;
        if ($locker_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID locker tidak valid']);
            return;
        }

        $locker = $this->db->where('id', $locker_id)->get('locker')->row_array();
        if (!$locker) {
            echo json_encode(['success' => false, 'message' => 'Locker tidak ditemukan']);
            return;
        }

        $history = $this->Locker_model->get_locker_history($locker_id);

        $current  = null;
        $previous = [];
        foreach ($history as $h) {
            $selesai = $h['selesai'] ?? null;
            $aktif = $selesai === null || $selesai === ''
                || substr((string)$selesai, 0, 4) === '0000'
                || strtotime((string)$selesai) >= time();
            if ($aktif && $current === null) {
                $current = $h;
            } else {
                $previous[] = $h;
            }
        }

        echo json_encode([
            'success'  => true,
            'locker'   => [
                'id'          => (int)$locker['id'],
                'nomor_locker'=> $locker['nomor_locker'],
                'gender'      => $locker['gender'] ?? '-',
                'status'      => $locker['status'] ?? '-'
            ],
            'current'  => $current,
            'previous' => $previous
        ]);
    }

    public function hapus_penempatan($id = null) {
        if (!$id) {
            $id = $this->input->get('id', TRUE);
        }
        if ($id) {
            $assignment = $this->Locker_model->get_assignment_by_id($id);
            $this->Locker_model->delete_assignment($id);
            if ($assignment && !empty($assignment['locker_id'])) {
                $this->Locker_model->release_locker_status($assignment['locker_id']);
            }
            $this->session->set_flashdata('success', 'Data penempatan berhasil dihapus.');
        }
        
        $referer = $this->input->server('HTTP_REFERER');
        if ($referer) {
            redirect($referer);
        } else {
            redirect('locker_pria');
        }
    }

    public function edit_penempatan($id = null) {
        if (!$id) {
            $id = $this->input->get('id', TRUE);
        }
        if (!$id) {
            redirect('locker_pria');
            return;
        }

        $assignment = $this->Locker_model->get_assignment_by_id($id);
        if (!$assignment) {
            $this->session->set_flashdata('error', 'Data penempatan tidak ditemukan.');
            redirect('locker_pria');
            return;
        }

        if ($this->input->method() === 'post') {
            $mulai = $this->input->post('mulai', TRUE);
            $selesai = $this->input->post('selesai', TRUE);
            if (empty($selesai)) {
                $selesai = NULL;
            }

            $update_data = [
                'mulai' => $mulai,
                'selesai' => $selesai
            ];
            $this->Locker_model->update_assignment($id, $update_data);

            $locker_status = $this->input->post('locker_status', TRUE);
            if ($locker_status && !empty($assignment['locker_id'])) {
                $this->Locker_model->update_locker_status($assignment['locker_id'], $locker_status);
            }

            $this->session->set_flashdata('success', 'Data penempatan berhasil diperbarui.');
            
            if ($assignment['gender'] === 'Perempuan') {
                redirect('locker_wanita');
            } else {
                redirect('locker_pria');
            }
            return;
        }

        $data = [
            'username'     => $this->username,
            'role'         => $this->role,
            'assignment'   => $assignment,
            'current_page' => ($assignment['gender'] === 'Perempuan') ? 'locker_wanita' : 'locker_pria'
        ];
        $this->load->view('locker/edit', $data);
    }
}
