<?php
session_start();
require_once '../koneksi/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak 🚫");
}

$role     = $_POST['role'];
$id_user  = $_POST['id_user'];   // NIM / NIDN
$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

if ($role === 'mahasiswa') {
    mysqli_query($koneksi, "
        INSERT INTO mahasiswa (nim, nama, username, password)
        VALUES ('$id_user', '$nama', '$username', '$password')
    ");
} else {
    mysqli_query($koneksi, "
        INSERT INTO dosen (nidn, nama, username, password)
        VALUES ('$id_user', '$nama', '$username', '$password')
    ");
}

header("Location: register_user.php?success=1");
exit;
