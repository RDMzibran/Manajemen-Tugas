<?php
require_once __DIR__ . '/../../koneksi/config.php';

$nidn = $_GET['nidn'];

mysqli_query($koneksi, "DELETE FROM dosen WHERE nidn='$nidn'");

header("Location: dosen_index.php");
exit;
