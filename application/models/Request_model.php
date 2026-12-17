<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Request_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_pending_requests() {
        $sql = "
            SELECT
                r.id,
                r.employees_id,
                r.locker_id,
                r.seksi,
                r.gender,
                r.status,
                r.tanggal_request,
                r.catatan,
                e.npk_emp,
                e.nama AS nama_karyawan,
                lr.foto AS report_foto
            FROM request_locker r
            LEFT JOIN employees e ON r.employees_id = e.id
            LEFT JOIN locker_report lr ON lr.request_id = r.id
            WHERE r.status = 'pending'
            ORDER BY r.tanggal_request DESC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_by_id($id) {
        return $this->db->where('id', $id)->get('request_locker')->row_array();
    }

    public function insert_request($data) {
        if ($this->db->insert('request_locker', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    public function approve_request($request_id, $locker_id) {
        // Cek request
        $this->db->where('id', $request_id);
        $this->db->where('status', 'pending');
        $request = $this->db->get('request_locker')->row_array();

        if (!$request) {
            return ['success' => false, 'message' => 'Request tidak ditemukan atau sudah diproses'];
        }

        $employees_id = $request['employees_id'];

        // Cek employee
        $employee = $this->db->where('id', $employees_id)->get('employees')->row_array();
        if (!$employee) {
            return ['success' => false, 'message' => 'Employee tidak ditemukan di database'];
        }

        // Cek locker
        $locker = $this->db->where('id', $locker_id)->get('locker')->row_array();
        if (!$locker) {
            return ['success' => false, 'message' => 'Locker tidak ditemukan di database'];
        }

        // Cek apakah locker sudah dipakai
        $sql_check_assign = "
            SELECT id FROM assignment 
            WHERE locker_id = ? 
            AND (selesai IS NULL OR CAST(selesai AS CHAR) LIKE '0000%' OR selesai >= NOW())
        ";
        $assign_check = $this->db->query($sql_check_assign, [$locker_id])->num_rows();
        if ($assign_check > 0) {
            return ['success' => false, 'message' => 'Locker sudah dipakai oleh orang lain'];
        }

        // Cek apakah request berasal dari laporan kerusakan locker
        $report = $this->db->where('request_id', $request_id)->get('locker_report')->row_array();

        // Cek apakah employee sudah punya locker aktif
        // (dilewati untuk laporan kerusakan — assignment lama ditutup di dalam transaksi)
        $sql_check_emp = "
            SELECT id FROM assignment
            WHERE employees_id = ?
            AND (selesai IS NULL OR CAST(selesai AS CHAR) LIKE '0000%' OR selesai >= NOW())
        ";
        $emp_assign_check = $this->db->query($sql_check_emp, [$employees_id])->num_rows();
        if (!$report && $emp_assign_check > 0) {
            return ['success' => false, 'message' => 'Employee sudah memiliki locker aktif'];
        }

        // Transaction
        $this->db->trans_start();

        if ($report) {
            // Tutup penempatan lama yang dilaporkan rusak agar tetap tercatat
            // sebagai riwayat pengguna sebelumnya pada locker tersebut
            $selesai_lama = !empty($report['tanggal_lapor']) ? $report['tanggal_lapor'] : date('Y-m-d H:i:s');
            $this->db->query("UPDATE assignment SET selesai = ? WHERE id = ?", [$selesai_lama, $report['assignment_id']]);

            // Kembalikan status locker lama ke Rusak jika masih berstatus terisi/kosong
            $this->db->query("
                UPDATE locker SET status = 'Rusak'
                WHERE id = ? AND status IN ('Terisi', 'Kosong')
            ", [$report['locker_id']]);

            // Pastikan employee tidak punya assignment aktif lain
            $emp_check_after = $this->db->query($sql_check_emp, [$employees_id])->num_rows();
            if ($emp_check_after > 0) {
                $this->db->trans_rollback();
                return ['success' => false, 'message' => 'Employee masih memiliki locker aktif lain'];
            }

            $this->db->where('id', $report['id'])->update('locker_report', ['status' => 'selesai']);
        }

        // Update request
        $this->db->query("
            UPDATE request_locker 
            SET status = 'approved', locker_id = ?, tanggal_approve = NOW() 
            WHERE id = ?
        ", [$locker_id, $request_id]);

        // Insert assignment 6 bulan
        $this->db->query("
            INSERT INTO assignment (employees_id, locker_id, mulai, selesai)
            VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 6 MONTH))
        ", [$employees_id, $locker_id]);

        // Update status locker menjadi Terisi jika sebelumnya Kosong
        $this->db->query("
            UPDATE locker SET status = 'Terisi'
            WHERE id = ? AND status = 'Kosong'
        ", [$locker_id]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return ['success' => false, 'message' => 'Gagal memproses penugasan loker'];
        }

        return [
            'success' => true,
            'message' => 'Locker berhasil ditugaskan',
            'employee_name' => $employee['nama'],
            'employee_npk' => $employee['npk_emp'],
            'locker_number' => $locker['nomor_locker']
        ];
    }

    public function reject_request($request_id) {
        $this->db->where('id', $request_id);
        $res = $this->db->update('request_locker', ['status' => 'rejected']);
        if ($res) {
            return ['success' => true, 'message' => 'Request berhasil ditolak'];
        } else {
            return ['success' => false, 'message' => 'Gagal menolak request'];
        }
    }
}
