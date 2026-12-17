<?php
include("config.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'] ?? '';

    // Sanitize
    $request_id = mysqli_real_escape_string($db, $request_id);

    // Update request status
    $sql = "UPDATE request_locker SET status = 'rejected' WHERE id = '$request_id'";
    $result = mysqli_query($db, $sql);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Request berhasil ditolak']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menolak request']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
