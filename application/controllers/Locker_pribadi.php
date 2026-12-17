<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Locker_pribadi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_login();
        $this->load->model('Locker_model');
        $this->load->model('Request_model');
    }

    public function index() {
        $personal_lockers = $this->Locker_model->get_personal_lockers($this->npk_log);
        $stats_data = $this->Locker_model->get_stats_for_pdf();
        $seksi_data = $this->Locker_model->get_seksi_stats_for_pdf();
        $damage_reports = $this->Locker_model->get_reports_by_npk($this->npk_log);

        $data = [
            'username'         => $this->username,
            'role'             => $this->role,
            'npk_log'          => $this->npk_log,
            'id'               => $this->user_id,
            'personal_lockers' => $personal_lockers,
            'stats_data'       => $stats_data,
            'seksi_data'       => $seksi_data,
            'damage_reports'   => $damage_reports,
            'current_page'     => 'locker_pribadi'
        ];

        $this->load->view('locker_pribadi/index', $data);
    }

    public function lapor() {
        if ($this->input->method() !== 'post') {
            redirect('locker_pribadi');
            return;
        }

        $assignment_id = (int)$this->input->post('assignment_id', TRUE);
        $alasan = trim((string)$this->input->post('alasan', TRUE));
        $keterangan = trim((string)$this->input->post('keterangan', TRUE));

        $allowed_alasan = ['Kunci Rusak', 'Kunci Hilang', 'Locker Jebol', 'Pintu Rusak', 'Body Penyok', 'Lainnya'];
        if (!in_array($alasan, $allowed_alasan, true)) {
            $this->session->set_flashdata('status', 'laporan_gagal');
            redirect('locker_pribadi');
            return;
        }

        // Ambil assignment dan pastikan milik user yang sedang login & masih aktif
        $assignment = $this->Locker_model->get_assignment_by_id($assignment_id);
        $selesai = $assignment['selesai'] ?? null;
        $masih_aktif = $assignment
            && $assignment['npk_emp'] === $this->npk_log
            && !empty($assignment['locker_id'])
            && ($selesai === null || $selesai === ''
                || substr((string)$selesai, 0, 4) === '0000'
                || strtotime((string)$selesai) >= time());

        if (!$masih_aktif) {
            $this->session->set_flashdata('status', 'laporan_gagal');
            redirect('locker_pribadi');
            return;
        }

        if ($this->Locker_model->has_pending_report($assignment_id)) {
            $this->session->set_flashdata('status', 'laporan_gagal');
            redirect('locker_pribadi');
            return;
        }

        // Upload foto kerusakan (opsional, maks 2MB, jpg/png)
        $foto_name = null;
        if (!empty($_FILES['foto']['name'])) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png'];
            if (in_array($ext, $allowed_ext, true)
                && $_FILES['foto']['size'] > 0
                && $_FILES['foto']['size'] <= 2 * 1024 * 1024
                && is_uploaded_file($_FILES['foto']['tmp_name'])) {
                $foto_name = 'report_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $upload_path = FCPATH . 'assets/uploads/' . $foto_name;
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                    $foto_name = null;
                }
            }
        }

        // Simpan laporan kerusakan
        $report_id = $this->Locker_model->create_damage_report([
            'assignment_id' => $assignment['id'],
            'employees_id'  => $assignment['employees_id'],
            'locker_id'     => $assignment['locker_id'],
            'alasan'        => $alasan,
            'keterangan'    => $keterangan !== '' ? $keterangan : null,
            'foto'          => $foto_name
        ]);

        if (!$report_id) {
            $this->session->set_flashdata('status', 'laporan_gagal');
            redirect('locker_pribadi');
            return;
        }

        // Tandai locker lama sebagai rusak
        $this->Locker_model->update_locker_status($assignment['locker_id'], 'Rusak');

        // Buat request pengganti ke antrian admin (gender mengikuti locker lama)
        $catatan = 'Laporan kerusakan locker ' . ($assignment['nomor_locker'] ?? '-')
            . ' [' . $alasan . ']'
            . ($keterangan !== '' ? ' — ' . $keterangan : '');

        $request_id = $this->Request_model->insert_request([
            'employees_id'    => $assignment['employees_id'],
            'seksi'           => $assignment['seksi'],
            'gender'          => $assignment['gender'],
            'status'          => 'pending',
            'tanggal_request' => date('Y-m-d H:i:s'),
            'catatan'         => $catatan
        ]);

        if ($request_id) {
            $this->Locker_model->set_report_request($report_id, $request_id);
        }

        $this->session->set_flashdata('status', 'laporan_terkirim');
        redirect('locker_pribadi');
    }
}
