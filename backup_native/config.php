<?php

$server = "localhost";
$user = "root";
$password = "";
$nama_database = "locker-taci";

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("koneksi database gagal: " . mysqli_connect_error());
}
