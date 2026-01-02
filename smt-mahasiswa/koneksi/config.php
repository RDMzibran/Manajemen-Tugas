<?php
$koneksi = mysqli_connect("localhost", "root", "", "pbo");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
