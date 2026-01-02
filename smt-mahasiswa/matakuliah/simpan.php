<?php
session_start();
include '../koneksi/config.php';

$kode = $_POST['kode'];
$nama = $_POST['nama'];
$nidn = $_POST['nidn'];
$sks  = $_POST['sks'];

$query = "INSERT INTO mata_kuliah (kode, nama, nidn, sks)
          VALUES ('$kode', '$nama', '$nidn', '$sks')";

if (!mysqli_query($koneksi, $query)) {
    die("Gagal simpan: " . mysqli_error($koneksi));
}

header("Location: index.php");
exit;
