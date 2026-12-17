<?php
include("config.php");

header('Content-Type: application/json');

$gender = $_GET['gender'] ?? '';

if (!in_array($gender, ['Laki-laki', 'Perempuan'])) {
    echo json_encode([]);
    exit;
}

// Query locker yang kosong sesuai gender
$sql = "
    SELECT l.id, l.nomor_locker
    FROM locker l
    WHERE l.gender = '$gender'
    AND l.id NOT IN (
        SELECT locker_id FROM assignment
        WHERE selesai IS NULL OR CAST(selesai AS CHAR) LIKE '0000%' OR selesai >= NOW()
    )
    ORDER BY l.nomor_locker ASC
";

$result = mysqli_query($db, $sql);
$lockers = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $lockers[] = $row;
    }
}

echo json_encode($lockers);
