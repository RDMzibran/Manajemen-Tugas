<?php
session_start();
include '../koneksi/config.php';

$nim = $_SESSION['nim'];

$qMhs = mysqli_query($koneksi,"
    SELECT nama, semester, angkatan 
    FROM mahasiswa 
    WHERE nim='$nim'
");
$mhs = mysqli_fetch_assoc($qMhs);

$qMk = mysqli_query($koneksi,"
    SELECT id, nama FROM mata_kuliah
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pengumpulan Tugas</title>
    <link rel="stylesheet" href="../asset/css/pengumpulan.css">
</head>
<body>

<div class="container">

    <h1>📤 Pengumpulan Tugas</h1>

    <div class="profile-card">
        <div><b>Nama</b><span><?= $mhs['nama']; ?></span></div>
        <div><b>NIM</b><span><?= $nim; ?></span></div>
        <div><b>Semester</b><span><?= $mhs['semester']; ?></span></div>
        <div><b>Angkatan</b><span><?= $mhs['angkatan']; ?></span></div>
    </div>

    <form class="form-card" action="simpan.php" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Mata Kuliah</label>
            <select id="matkul" name="matakuliah_id" required>

                <option value="">-- Pilih Mata Kuliah --</option>
                <?php while($mk = mysqli_fetch_assoc($qMk)) { ?>
                    <option value="<?= $mk['id']; ?>">
                        <?= $mk['nama']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Tugas</label>
            <select name="tugas_id" id="tugas" required>
                <option value="">-- Pilih Tugas --</option>
            </select>
        </div>

        <div class="form-group">
            <label>Upload Jawaban</label>
            <input type="file" name="file_jawaban" required>
        </div>

        <button type="submit">🚀 Kirim Tugas</button>

    </form>

</div>

<script src="../asset/js/pengumpulan.js"></script>
</body>
</html>
