<?php
include("config.php");

echo "<h3>Struktur Tabel Assignment:</h3>";
$result = mysqli_query($db, "DESCRIBE assignment");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " - " . $row['Type'] . " - " . $row['Null'] . " - " . $row['Key'] . "<br>";
}

echo "<br><h3>Data Sample dari Assignment:</h3>";
$result2 = mysqli_query($db, "SELECT * FROM assignment LIMIT 5");
if (mysqli_num_rows($result2) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Employees ID</th><th>Locker ID</th><th>Mulai</th><th>Selesai</th></tr>";
    while ($row = mysqli_fetch_assoc($result2)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['employees_id'] . "</td>";
        echo "<td>" . $row['locker_id'] . "</td>";
        echo "<td>" . $row['mulai'] . "</td>";
        echo "<td>" . $row['selesai'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Belum ada data assignment";
}

echo "<br><h3>Test Koneksi Assignment dengan Employees:</h3>";
$sql_test = "
    SELECT a.id, a.employees_id, a.locker_id, e.nama, e.npk_emp, l.nomor_locker
    FROM assignment a
    LEFT JOIN employees e ON a.employees_id = e.id
    LEFT JOIN locker l ON a.locker_id = l.id
    LIMIT 5
";
$result3 = mysqli_query($db, $sql_test);
if (mysqli_num_rows($result3) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Nama Karyawan</th><th>NPK</th><th>No Locker</th></tr>";
    while ($row = mysqli_fetch_assoc($result3)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . ($row['nama'] ?? '-') . "</td>";
        echo "<td>" . ($row['npk_emp'] ?? '-') . "</td>";
        echo "<td>" . ($row['nomor_locker'] ?? '-') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Belum ada data untuk ditampilkan";
}
?>
