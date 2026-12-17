<?php
include("config.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'] ?? '';
    $locker_id = $_POST['locker_id'] ?? '';

    // Sanitize
    $request_id = mysqli_real_escape_string($db, $request_id);
    $locker_id = mysqli_real_escape_string($db, $locker_id);

    // Get request details
    $sql_request = "SELECT * FROM request_locker WHERE id = '$request_id' AND status = 'pending'";
    $result_request = mysqli_query($db, $sql_request);

    if (mysqli_num_rows($result_request) === 0) {
        echo json_encode(['success' => false, 'message' => 'Request tidak ditemukan atau sudah diproses']);
        exit;
    }

    $request = mysqli_fetch_assoc($result_request);
    $employees_id = $request['employees_id'];

    // Cek apakah employees ada
    $sql_check_employee = "SELECT id, nama, npk_emp FROM employees WHERE id = '$employees_id'";
    $result_employee = mysqli_query($db, $sql_check_employee);

    if (mysqli_num_rows($result_employee) === 0) {
        echo json_encode(['success' => false, 'message' => 'Employee tidak ditemukan di database']);
        exit;
    }

    $employee = mysqli_fetch_assoc($result_employee);

    // Cek apakah locker ada
    $sql_check_locker = "SELECT id, nomor_locker FROM locker WHERE id = '$locker_id'";
    $result_locker = mysqli_query($db, $sql_check_locker);

    if (mysqli_num_rows($result_locker) === 0) {
        echo json_encode(['success' => false, 'message' => 'Locker tidak ditemukan di database']);
        exit;
    }

    $locker = mysqli_fetch_assoc($result_locker);

    // Cek apakah locker sudah dipakai
    $sql_check_assignment = "SELECT id FROM assignment WHERE locker_id = '$locker_id' AND (selesai IS NULL OR CAST(selesai AS CHAR) LIKE '0000%' OR selesai >= NOW())";
    $result_check_assignment = mysqli_query($db, $sql_check_assignment);

    if (mysqli_num_rows($result_check_assignment) > 0) {
        echo json_encode(['success' => false, 'message' => 'Locker sudah dipakai oleh orang lain']);
        exit;
    }

    // Cek apakah employee sudah punya locker aktif
    $sql_check_employee_assignment = "SELECT id FROM assignment WHERE employees_id = '$employees_id' AND (selesai IS NULL OR CAST(selesai AS CHAR) LIKE '0000%' OR selesai >= NOW())";
    $result_check_employee_assignment = mysqli_query($db, $sql_check_employee_assignment);

    if (mysqli_num_rows($result_check_employee_assignment) > 0) {
        echo json_encode(['success' => false, 'message' => 'Employee sudah memiliki locker aktif']);
        exit;
    }

    // Mulai transaction
    mysqli_begin_transaction($db);

    try {
        // Update request status
        $sql_update_request = "UPDATE request_locker SET status = 'approved', locker_id = '$locker_id', tanggal_approve = NOW() WHERE id = '$request_id'";
        $update_request = mysqli_query($db, $sql_update_request);

        if (!$update_request) {
            throw new Exception('Gagal update request: ' . mysqli_error($db));
        }

        // Create assignment dengan masa peminjaman 6 bulan
        $sql_assignment = "INSERT INTO assignment (employees_id, locker_id, mulai, selesai) VALUES ('$employees_id', '$locker_id', NOW(), DATE_ADD(NOW(), INTERVAL 6 MONTH))";
        $insert_assignment = mysqli_query($db, $sql_assignment);

        if (!$insert_assignment) {
            throw new Exception('Gagal membuat assignment: ' . mysqli_error($db));
        }

        // Commit transaction
        mysqli_commit($db);

        echo json_encode([
            'success' => true,
            'message' => 'Locker berhasil ditugaskan',
            'employee_name' => $employee['nama'],
            'employee_npk' => $employee['npk_emp'],
            'locker_number' => $locker['nomor_locker']
        ]);
    } catch (Exception $e) {
        // Rollback transaction
        mysqli_rollback($db);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
