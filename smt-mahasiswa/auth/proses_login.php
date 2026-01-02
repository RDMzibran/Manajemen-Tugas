<?php
session_start();
include '../koneksi/config.php';

$nim = $_POST['nim'];
$password = $_POST['password'];

$q = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$data = mysqli_fetch_assoc($q);

if ($data && password_verify($password, $data['password'])) {
    $_SESSION['nim']  = $data['nim'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = 'mahasiswa';

    header("Location: ../index_mahasiswa.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
