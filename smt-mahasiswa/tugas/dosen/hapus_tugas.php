<?php
include '../../koneksi/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID tugas tidak ditemukan.");
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

/* hapus pengumpulan dulu (biar FK aman) */
$query1 = mysqli_query($koneksi, "DELETE FROM pengumpulan WHERE tugas_id='$id'");
if (!$query1) {
    die("Error menghapus pengumpulan: " . mysqli_error($koneksi));
}

/* hapus tugas */
$query2 = mysqli_query($koneksi, "DELETE FROM tugas WHERE id='$id'");
if (!$query2) {
    die("Error menghapus tugas: " . mysqli_error($koneksi));
}

header("Location: index.php");
exit();
