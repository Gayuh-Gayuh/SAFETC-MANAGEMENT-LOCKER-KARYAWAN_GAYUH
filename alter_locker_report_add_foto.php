<?php
$db = mysqli_connect('localhost', 'root', '', 'locker-taci');
if (!$db) {
    die('koneksi database gagal: ' . mysqli_connect_error());
}

// Cek apakah kolom foto sudah ada
$check = mysqli_query($db, "SHOW COLUMNS FROM locker_report LIKE 'foto'");
if (mysqli_num_rows($check) > 0) {
    echo "Kolom 'foto' sudah ada, tidak perlu diubah<br>";
} else {
    $sql = "ALTER TABLE locker_report ADD COLUMN foto VARCHAR(255) NULL AFTER keterangan";
    if (mysqli_query($db, $sql)) {
        echo "Kolom 'foto' berhasil ditambahkan ke tabel locker_report<br>";
    } else {
        echo "Gagal menambah kolom: " . mysqli_error($db) . "<br>";
    }
}
?>
