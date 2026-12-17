<?php
$db = mysqli_connect('localhost', 'root', '', 'locker-taci');
if (!$db) {
    die('koneksi database gagal: ' . mysqli_connect_error());
}

$sql = "
CREATE TABLE IF NOT EXISTS locker_report (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    employees_id INT NOT NULL,
    locker_id INT NOT NULL,
    alasan VARCHAR(100) NOT NULL,
    keterangan TEXT NULL,
    foto VARCHAR(255) NULL,
    status ENUM('pending','diproses','selesai') NOT NULL DEFAULT 'pending',
    request_id INT NULL,
    tanggal_lapor DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employees_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (locker_id) REFERENCES locker(id) ON DELETE CASCADE,
    FOREIGN KEY (request_id) REFERENCES request_locker(id) ON DELETE SET NULL
)
";

if (mysqli_query($db, $sql)) {
    echo "Tabel locker_report berhasil dibuat<br>";
} else {
    echo "Gagal membuat tabel: " . mysqli_error($db) . "<br>";
}
?>
