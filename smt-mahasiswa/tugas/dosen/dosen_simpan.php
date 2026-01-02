<?php
include '../config/koneksi.php';

$nidn = $_POST['nidn'];
$nama = $_POST['nama'];

$query = "INSERT INTO dosen (nidn, nama) VALUES ('$nidn', '$nama')";
mysqli_query($conn, $query);

header("Location: dosen_index.php");
