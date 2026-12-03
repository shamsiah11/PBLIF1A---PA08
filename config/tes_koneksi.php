<?php
include 'koneksi.php';
echo "Koneksi berhasil ke database: " . $database . "<br>";
$r = mysqli_query($conn, "SHOW TABLES");
while ($row = mysqli_fetch_row($r)) echo $row[0] . "<br>";