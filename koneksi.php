<?php
$conn = mysqli_connect("localhost", "root", "", "db_auraquina");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
