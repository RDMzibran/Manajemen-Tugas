<?php
require_once __DIR__ . '/../../koneksi/config.php';

$judul = $_POST['judul'];
$matakuliah_id = $_POST['matakuliah_id'];
$deadline = $_POST['deadline'];

$file_tugas = null;

/* CEK ADA FILE ATAU TIDAK */
if (isset($_FILES['file_tugas']) && $_FILES['file_tugas']['error'] === 0) {

    $folder = __DIR__ . '/../file_soal/';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $nama_asli = $_FILES['file_tugas']['name'];
    $ext = pathinfo($nama_asli, PATHINFO_EXTENSION);
    $file_tugas = time() . '_' . uniqid() . '.' . $ext;

    move_uploaded_file(
        $_FILES['file_tugas']['tmp_name'],
        $folder . $file_tugas
    );
}

/* SIMPAN KE DATABASE */
$query = "
INSERT INTO tugas (judul, matakuliah_id, deadline, file_tugas)
VALUES ('$judul', '$matakuliah_id', '$deadline', " .
($file_tugas ? "'$file_tugas'" : "NULL") .
")
";

mysqli_query($koneksi, $query);

header("Location: index.php");
