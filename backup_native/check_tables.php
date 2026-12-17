<?php
include("config.php");

// Cek struktur tabel locker
echo "<h3>Struktur Tabel Locker:</h3>";
$result = mysqli_query($db, "DESCRIBE locker");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " - " . $row['Type'] . "<br>";
}

echo "<br><h3>Struktur Tabel Request Locker:</h3>";
$result2 = mysqli_query($db, "DESCRIBE request_locker");
while ($row = mysqli_fetch_assoc($result2)) {
    echo $row['Field'] . " - " . $row['Type'] . "<br>";
}
?>
