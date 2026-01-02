<?php
session_start();
include '../koneksi/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dosen') {
    die("Akses ditolak");
}

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = intval($_GET['id']);

// CEK APAKAH DIPAKAI DI TABEL LAIN
$cek = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total 
    FROM tugas 
    WHERE matakuliah_id = $id
");

$pakai = mysqli_fetch_assoc($cek)['total'];

if ($pakai > 0) {
    echo "
    <script>
        alert('Mata kuliah tidak bisa dihapus karena masih digunakan di tabel tugas!');
        window.location='index.php';
    </script>";
    exit;
}

// HAPUS
$hapus = mysqli_query($koneksi, "
    DELETE FROM mata_kuliah WHERE id = $id
");

if ($hapus) {
    header("Location: index.php?msg=deleted");
} else {
    die("Gagal hapus: " . mysqli_error($koneksi));
}
