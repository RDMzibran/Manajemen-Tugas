<?php
require_once __DIR__ . '/../../koneksi/config.php';

$nidn     = $_POST['nidn'];
$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($koneksi, "
    INSERT INTO dosen (nidn, nama, username, password)
    VALUES ('$nidn', '$nama', '$username', '$password')
");

header("Location:dosen_index.php");
exit;
