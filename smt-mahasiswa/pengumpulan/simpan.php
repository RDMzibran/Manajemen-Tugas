<?php
session_start();
include '../koneksi/config.php';

if (!isset($_SESSION['nim'])) {
    header("Location: ../auth/login.php");
    exit;
}

$nim      = $_SESSION['nim'];
$nama     = $_SESSION['nama'];
$tugas_id = $_POST['tugas_id'];

/* =============================
   1. CEK DEADLINE TUGAS
   ============================= */
$qTugas = mysqli_query($koneksi, "
    SELECT deadline 
    FROM tugas 
    WHERE id='$tugas_id'
");
$tugas = mysqli_fetch_assoc($qTugas);

$sekarang = date('Y-m-d H:i:s');

if ($sekarang > $tugas['deadline']) {
    echo "<script>
        alert('❌ Deadline tugas sudah lewat!');
        window.history.back();
    </script>";
    exit;
}

/* =============================
   2. UPLOAD FILE
   ============================= */
$folder = "file_jawaban/";
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$file_name = time().'_'.$_FILES['file_jawaban']['name'];
$file_tmp  = $_FILES['file_jawaban']['tmp_name'];
$file_path = $folder.$file_name;

move_uploaded_file($file_tmp, $file_path);

/* =============================
   3. SIMPAN KE DATABASE
   ============================= */
mysqli_query($koneksi, "
    INSERT INTO pengumpulan 
    (tugas_id, nim, nama_mahasiswa, file_path)
    VALUES
    ('$tugas_id', '$nim', '$nama', '$file_path')
");

echo "<script>
    alert('✅ Tugas berhasil dikumpulkan');
    window.location='index.php';
</script>";
