<?php
session_start();
require_once __DIR__ . '/../koneksi/config.php';

$username = $_POST['username'];
$password = $_POST['password'];

$q = mysqli_query($koneksi, "SELECT * FROM dosen WHERE username='$username'");
$data = mysqli_fetch_assoc($q);

/* USERNAME TIDAK ADA */
if (!$data) {
    header("Location: login_dosen.php?msg=not_registered");
    exit;
}

/* PASSWORD SALAH */
if (!password_verify($password, $data['password'])) {
    header("Location: login_dosen.php?msg=wrong_password");
    exit;
}

/* LOGIN SUKSES */
$_SESSION['role']     = 'dosen';
$_SESSION['dosen_id'] = $data['nidn'];
$_SESSION['nama']     = $data['nama'];

header("Location: ../index_dosen.php");
exit;
