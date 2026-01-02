<?php
include '../../koneksi/config.php';

$id = $_GET['id'] ?? '';

if ($id == '') {
    die('ID tidak ditemukan');
}

/* ambil file */
$q = mysqli_query($koneksi, "SELECT file_path FROM pengumpulan WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

/* hapus file fisik */
if ($data && file_exists("../../pengumpulan/" . $data['file_path'])) {
    unlink("../../pengumpulan/" . $data['file_path']);
}

/* hapus data */
mysqli_query($koneksi, "DELETE FROM pengumpulan WHERE id='$id'");

header("Location: detail_pengumpulan.php");
exit;
