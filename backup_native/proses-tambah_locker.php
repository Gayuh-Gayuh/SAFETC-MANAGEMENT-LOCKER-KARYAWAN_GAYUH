<?php include("config.php");

if (isset($_POST['daftar'])) {
    $id = $_POST['id'];
    $npk_log = $_POST['npk_emp'];
    $username = $_POST['nama'];
    $seksi = $_POST['seksi'];
    $gender = $_POST['gender'];

    // Sanitize input
    $npk_log = mysqli_real_escape_string($db, $npk_log);
    $username = mysqli_real_escape_string($db, $username);
    $seksi = mysqli_real_escape_string($db, $seksi);
    $gender = mysqli_real_escape_string($db, $gender);

    // Cek apakah employee sudah ada
    $check_employee = "SELECT id FROM employees WHERE npk_emp = '$npk_log'";
    $result_check = mysqli_query($db, $check_employee);

    if (mysqli_num_rows($result_check) > 0) {
        // Employee sudah ada, buat request baru
        $employee_id = mysqli_fetch_assoc($result_check)['id'];

        // Insert ke tabel request_locker
        $sql_request = "INSERT INTO request_locker (employees_id, seksi, gender, status, tanggal_request)
                        VALUES ('$employee_id', '$seksi', '$gender', 'pending', NOW())";
        $query_request = mysqli_query($db, $sql_request);

        if ($query_request) {
            header('Location: dashboard.php?status=request_terkirim');
        } else {
            header('Location: dashboard.php?status=gagal');
        }
    } else {
        // Employee belum ada, insert ke employees dulu
        $sql_employee = "INSERT INTO employees (id, npk_emp, nama, seksi, gender) VALUE (null, '$npk_log', '$username', '$seksi', '$gender')";
        $query_employee = mysqli_query($db, $sql_employee);

        if ($query_employee) {
            $employee_id = mysqli_insert_id($db);

            // Insert ke tabel request_locker
            $sql_request = "INSERT INTO request_locker (employees_id, seksi, gender, status, tanggal_request)
                            VALUES ('$employee_id', '$seksi', '$gender', 'pending', NOW())";
            $query_request = mysqli_query($db, $sql_request);

            if ($query_request) {
                header('Location: dashboard.php?status=request_terkirim');
            } else {
                header('Location: dashboard.php?status=gagal');
            }
        } else {
            header('Location: dashboard.php?status=gagal');
        }
    }
} else {
    die("akses dilarang...");
}
