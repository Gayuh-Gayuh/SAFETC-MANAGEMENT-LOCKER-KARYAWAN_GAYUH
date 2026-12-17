<?php
require_once("config.php");
$npk_log = $_POST['npk_log'];
$username = $_POST['username'];
$pass = $_POST['pass'];
$role = $_POST['role'];
$sql = "SELECT * FROM users WHERE username = '$username' ";
$query = $db->query($sql);
if ($query->num_rows != 0) {
    echo "<div align='center'> Username Sudah Terdaftar! <a href= 'daftar.php'>Back</a></div>";
} else {
    if (!$username || !$pass) {
        echo "<div align='center'> Masih ada Data yang Kosong <a href= 'daftar.php'>Back</a></div>";
    } else {
        $data = "INSERT INTO `users` (`npk_log`, `username`, `pass`, `role`) VALUES ('$npk_log', '$username', '$pass', '$role')";
        $simpan = $db->query($data);
        if ($simpan) {
            echo "<div align='center'> Pendaftaran Berhasil, kembali ke <a href= 'dashboard.php'>Dashboard</a></div>";
        } else {
            echo "<div align='center'> Proses Gagal: " . $db->error . "</div>";
        }
    }
}
