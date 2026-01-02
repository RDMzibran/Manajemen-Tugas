<?php
include '../koneksi/config.php';

$nim       = $_POST['nim'];
$nama      = $_POST['nama'];
$prodi     = $_POST['prodi'];
$semester  = $_POST['semester'];
$fakultas  = $_POST['fakultas'];
$angkatan  = $_POST['angkatan'];
$password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

// cek NIM
$cek = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
if (mysqli_num_rows($cek) > 0) {
    echo "NIM sudah terdaftar!";
    exit;
}

// simpan
$query = "INSERT INTO mahasiswa 
(nim, nama, prodi, semester, fakultas, angkatan, password)
VALUES 
('$nim', '$nama', '$prodi', '$semester', '$fakultas', '$angkatan', '$password')";

mysqli_query($koneksi, $query);

header("Location: login.php");
exit;
