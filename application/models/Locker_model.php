<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Locker_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_gender_occupancy() {
        $sql = "
            SELECT 
                l.gender,
                COUNT(DISTINCT l.id) AS total_loker,
                COUNT(DISTINCT CASE WHEN a.id IS NOT NULL AND (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW()) THEN l.id END) AS terisi
            FROM locker l
            LEFT JOIN assignment a ON l.id = a.locker_id AND (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW())
            GROUP BY l.gender
        ";
        $query = $this->db->query($sql);
        $gender_stats = [
            'Laki-laki' => ['total' => 0, 'terisi' => 0, 'kosong' => 0, 'pct' => 0],
            'Perempuan' => ['total' => 0, 'terisi' => 0, 'kosong' => 0, 'pct' => 0]
        ];
        $total_locker = 0;
        $total_terisi = 0;

        if ($query) {
            foreach ($query->result_array() as $row) {
                $g = $row['gender'] ?? 'Laki-laki';
                $tot = (int)$row['total_loker'];
                $isi = (int)$row['terisi'];
                $ksg = max(0, $tot - $isi);
                $pct = $tot > 0 ? round(($isi / $tot) * 100, 1) : 0;

                $gender_stats[$g] = [
                    'total'  => $tot,
                    'terisi' => $isi,
                    'kosong' => $ksg,
                    'pct'    => $pct
                ];

                $total_locker += $tot;
                $total_terisi += $isi;
            }
        }

        $total_kosong = max(0, $total_locker - $total_terisi);
        $total_pct = $total_locker > 0 ? round(($total_terisi / $total_locker) * 100, 1) : 0;

        return [
            'stats' => $gender_stats,
            'total_locker' => $total_locker,
            'total_terisi' => $total_terisi,
            'total_kosong' => $total_kosong,
            'total_pct'    => $total_pct
        ];
    }

    public function get_attention_count() {
        $sql = "SELECT COUNT(*) AS jml FROM locker WHERE status IN ('Rusak', 'Diperbaiki')";
        $res = $this->db->query($sql)->row_array();
        return (int)($res['jml'] ?? 0);
    }

    public function get_status_stats() {
        $sql = "SELECT status, COUNT(*) AS total FROM locker GROUP BY status";
        $query = $this->db->query($sql);
        $status_stats = [
            'Tersedia' => 0,
            'Terisi' => 0,
            'Rusak' => 0,
            'Diperbaiki' => 0
        ];
        if ($query) {
            foreach ($query->result_array() as $row) {
                $st = $row['status'] ?? '';
                if (isset($status_stats[$st])) {
                    $status_stats[$st] = (int)$row['total'];
                } else {
                    $status_stats[$st] = (int)$row['total'];
                }
            }
        }
        return $status_stats;
    }

    public function get_top_seksi($limit = 10) {
        $limit = (int)$limit;
        $sql = "
            SELECT e.seksi, COUNT(a.id) AS total
            FROM assignment a
            JOIN employees e ON a.employees_id = e.id
            WHERE (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW())
              AND e.seksi IS NOT NULL AND TRIM(e.seksi) != ''
            GROUP BY e.seksi
            ORDER BY total DESC
            LIMIT $limit
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_recent_assignments($limit = 6) {
        $limit = (int)$limit;
        $sql = "
            SELECT 
                a.id,
                e.npk_emp,
                e.nama,
                e.seksi,
                l.nomor_locker,
                l.gender,
                a.mulai,
                a.selesai
            FROM assignment a
            JOIN employees e ON a.employees_id = e.id
            JOIN locker l ON a.locker_id = l.id
            ORDER BY a.id DESC
            LIMIT $limit
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_kpi_counts($gender = null) {
        $where = "";
        if ($gender && in_array($gender, ['Laki-laki', 'Perempuan'])) {
            $escaped_gender = $this->db->escape($gender);
            $where = "WHERE l.gender = $escaped_gender";
        }

        $sql_kpi = "
            SELECT
                COUNT(a.id) AS total_assignments,
                COUNT(CASE WHEN (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW()) THEN 1 END) AS total_aktif,
                COUNT(CASE WHEN (a.selesai IS NOT NULL AND CAST(a.selesai AS CHAR) NOT LIKE '0000%' AND a.selesai < NOW()) THEN 1 END) AS total_berakhir
            FROM assignment a
            LEFT JOIN locker l ON a.locker_id = l.id
            $where
        ";
        $kpi = $this->db->query($sql_kpi)->row_array();
        if (!$kpi) {
            $kpi = ['total_assignments' => 0, 'total_aktif' => 0, 'total_berakhir' => 0];
        }

        $sql_cap = "SELECT COUNT(*) AS total_cap FROM locker l $where";
        $res_cap = $this->db->query($sql_cap)->row_array();
        $total_cap = (int)($res_cap['total_cap'] ?? 0);
        $total_kosong = max(0, $total_cap - (int)$kpi['total_aktif']);

        return [
            'total_assignments' => (int)$kpi['total_assignments'],
            'total_aktif'       => (int)$kpi['total_aktif'],
            'total_berakhir'    => (int)$kpi['total_berakhir'],
            'total_cap'         => $total_cap,
            'total_kosong'      => $total_kosong
        ];
    }

    public function count_assignments($gender = null, $search = '') {
        $where_clauses = [];
        if ($gender && in_array($gender, ['Laki-laki', 'Perempuan'])) {
            $where_clauses[] = "l.gender = " . $this->db->escape($gender);
        }
        if (!empty($search)) {
            $s = $this->db->escape_like_str($search);
            $where_clauses[] = "(e.nama LIKE '%$s%' OR e.npk_emp LIKE '%$s%' OR e.seksi LIKE '%$s%' OR l.nomor_locker LIKE '%$s%')";
        }

        $where = !empty($where_clauses) ? "WHERE " . implode(" AND ", $where_clauses) : "";

        $sql = "
            SELECT COUNT(*) AS total
            FROM assignment a
            LEFT JOIN employees e ON a.employees_id = e.id
            LEFT JOIN locker l ON a.locker_id = l.id
            $where
        ";
        $row = $this->db->query($sql)->row_array();
        return (int)($row['total'] ?? 0);
    }

    public function get_assignments($gender = null, $search = '', $limit = 10, $offset = 0) {
        $where_clauses = [];
        if ($gender && in_array($gender, ['Laki-laki', 'Perempuan'])) {
            $where_clauses[] = "l.gender = " . $this->db->escape($gender);
        }
        if (!empty($search)) {
            $s = $this->db->escape_like_str($search);
            $where_clauses[] = "(e.nama LIKE '%$s%' OR e.npk_emp LIKE '%$s%' OR e.seksi LIKE '%$s%' OR l.nomor_locker LIKE '%$s%')";
        }

        $where = !empty($where_clauses) ? "WHERE " . implode(" AND ", $where_clauses) : "";
        $limit = (int)$limit;
        $offset = (int)$offset;

        $sql = "
            SELECT
                a.id,
                a.employees_id,
                a.locker_id,
                a.mulai,
                a.selesai,
                e.npk_emp,
                e.nama AS nama_karyawan,
                e.seksi,
                l.nomor_locker,
                l.gender AS locker_gender,
                l.status AS locker_status
            FROM assignment a
            LEFT JOIN employees e ON a.employees_id = e.id
            LEFT JOIN locker l ON a.locker_id = l.id
            $where
            ORDER BY l.nomor_locker ASC
            LIMIT $limit OFFSET $offset
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_stats_for_pdf() {
        $sql = "
            SELECT
                l.gender,
                COUNT(DISTINCT l.id) AS total_loker,
                COUNT(DISTINCT CASE WHEN a.id IS NOT NULL AND (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW()) THEN l.id END) AS terisi,
                COUNT(DISTINCT CASE WHEN l.status = 'Rusak' OR l.status = 'Diperbaiki' THEN l.id END) AS perlu_perhatian
            FROM locker l
            LEFT JOIN assignment a ON l.id = a.locker_id AND (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW())
            GROUP BY l.gender
        ";
        $query = $this->db->query($sql);
        $stats_data = [];
        if ($query) {
            foreach ($query->result_array() as $row) {
                $g = $row['gender'] ?? 'Laki-laki';
                $stats_data[$g] = [
                    'total' => (int)$row['total_loker'],
                    'terisi' => (int)$row['terisi'],
                    'kosong' => max(0, (int)$row['total_loker'] - (int)$row['terisi']),
                    'perlu_perhatian' => (int)$row['perlu_perhatian']
                ];
            }
        }
        return $stats_data;
    }

    public function get_seksi_stats_for_pdf() {
        $sql = "
            SELECT
                e.seksi,
                COUNT(a.id) AS total
            FROM assignment a
            JOIN employees e ON a.employees_id = e.id
            WHERE (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW())
            GROUP BY e.seksi
            ORDER BY total DESC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_personal_lockers($npk_log) {
        $escaped_npk = $this->db->escape($npk_log);
        $sql = "
            SELECT
                a.id,
                a.employees_id,
                a.locker_id,
                a.mulai,
                a.selesai,
                e.npk_emp,
                e.nama AS nama_karyawan,
                e.seksi,
                l.nomor_locker,
                l.no_pin,
                l.gender AS locker_gender,
                l.status AS locker_status
            FROM assignment a
            LEFT JOIN employees e ON a.employees_id = e.id
            LEFT JOIN locker l ON a.locker_id = l.id
            WHERE e.npk_emp = $escaped_npk
            ORDER BY a.mulai DESC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_available_lockers_by_gender($gender) {
        if (!in_array($gender, ['Laki-laki', 'Perempuan'])) {
            return [];
        }
        $escaped_gender = $this->db->escape($gender);
        $sql = "
            SELECT l.id, l.nomor_locker
            FROM locker l
            WHERE l.gender = $escaped_gender
            AND l.status NOT IN ('Rusak', 'Diperbaiki')
            AND l.id NOT IN (
                SELECT locker_id FROM assignment
                WHERE selesai IS NULL OR CAST(selesai AS CHAR) LIKE '0000%' OR selesai >= NOW()
            )
            ORDER BY l.nomor_locker ASC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_locker_by_id($id) {
        return $this->db->where('id', $id)->get('locker')->row_array();
    }

    public function get_assignment_by_id($id) {
        $sql = "
            SELECT a.*, e.nama, e.npk_emp, e.seksi, l.nomor_locker, l.gender, l.status AS locker_status
            FROM assignment a
            LEFT JOIN employees e ON a.employees_id = e.id
            LEFT JOIN locker l ON a.locker_id = l.id
            WHERE a.id = ?
        ";
        return $this->db->query($sql, [$id])->row_array();
    }

    public function delete_assignment($id) {
        return $this->db->where('id', $id)->delete('assignment');
    }

    public function update_assignment($id, $data) {
        return $this->db->where('id', $id)->update('assignment', $data);
    }

    public function update_locker_status($locker_id, $status) {
        $allowed = ['Terisi', 'Kosong', 'Rusak', 'Diperbaiki'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        return $this->db->where('id', $locker_id)->update('locker', ['status' => $status]);
    }

    public function create_damage_report($data) {
        $data['tanggal_lapor'] = date('Y-m-d H:i:s');
        if ($this->db->insert('locker_report', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    public function has_pending_report($assignment_id) {
        return $this->db->where('assignment_id', $assignment_id)
                        ->where('status', 'pending')
                        ->count_all_results('locker_report') > 0;
    }

    public function set_report_request($report_id, $request_id) {
        return $this->db->where('id', $report_id)->update('locker_report', ['request_id' => $request_id]);
    }

    public function get_lockers_filtered($filter = 'unused') {
        $q = $this->db;
        if ($filter === 'Semua') {
            // tanpa filter status
        } elseif (in_array($filter, ['Kosong', 'Rusak', 'Diperbaiki', 'Terisi'], true)) {
            $q->where('status', $filter);
        } else {
            $q->where_in('status', ['Kosong', 'Rusak', 'Diperbaiki']);
        }
        return $q->order_by('nomor_locker', 'ASC')
                 ->get('locker')
                 ->result_array();
    }

    public function get_locker_status_counts() {
        $rows = $this->db->select('status, COUNT(*) AS total')
                         ->group_by('status')
                         ->get('locker')
                         ->result_array();
        $counts = ['Kosong' => 0, 'Rusak' => 0, 'Diperbaiki' => 0, 'Terisi' => 0];
        foreach ($rows as $r) {
            if (isset($counts[$r['status']])) {
                $counts[$r['status']] = (int)$r['total'];
            }
        }
        return $counts;
    }

    public function release_locker_status($locker_id) {
        return $this->db->where('id', $locker_id)
                        ->where('status', 'Terisi')
                        ->update('locker', ['status' => 'Kosong']);
    }

    public function get_locker_history($locker_id) {
        $sql = "
            SELECT a.mulai, a.selesai, e.nama, e.npk_emp, e.seksi
            FROM assignment a
            JOIN employees e ON a.employees_id = e.id
            WHERE a.locker_id = ?
            ORDER BY a.mulai DESC
        ";
        return $this->db->query($sql, [$locker_id])->result_array();
    }

    public function get_reports_by_npk($npk) {
        $npk = $this->db->escape($npk);
        $sql = "
            SELECT r.id, r.assignment_id, r.locker_id, r.alasan, r.keterangan, r.foto, r.status, r.tanggal_lapor
            FROM locker_report r
            JOIN assignment a ON r.assignment_id = a.id
            JOIN employees e ON r.employees_id = e.id
            WHERE e.npk_emp = $npk
            ORDER BY r.tanggal_lapor DESC
        ";
        return $this->db->query($sql)->result_array();
    }
}
