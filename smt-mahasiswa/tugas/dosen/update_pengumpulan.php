<?php
include '../../koneksi/config.php';

$id = $_POST['id'];
$catatan = $_POST['catatan'];

mysqli_query($koneksi, "
    UPDATE pengumpulan 
    SET catatan = '$catatan'
    WHERE id = '$id'
");

header("Location: index_pengumpulan.php");
