<?php
session_start();
require_once("config.php");
$npk_log = $_POST['npk_log'];
$pass = $_POST['pass'];
$sql = "SELECT * FROM users WHERE npk_log = '$npk_log' and pass = '$pass' ";
$query = $db->query($sql);
$hasil = $query->fetch_assoc();
if ($query->num_rows == 0) {
    echo "<div align='center'> Username Belum Terdaftar! <a href= 'login.php'>Back</a></div>";
} else {
    if ($pass <> $hasil['pass']) {
        echo "<div align='center'> Password Salah! <a href= 'login.php'>Back</a></div>";
    } else {
        $_SESSION['id'] = $hasil['id'];
        $_SESSION['npk_log'] = $hasil['npk_log'];
        $_SESSION['username'] = $hasil['username'];
        $_SESSION['role'] = $hasil['role'];

        if ($hasil['role'] === 'Admin') {
            header('location:dashboard.php');
        } else {
            header('location:locker_pribadi.php');
        }
    }
}
