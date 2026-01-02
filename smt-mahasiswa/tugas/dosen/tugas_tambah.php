<?php
require_once __DIR__ . '/../../koneksi/config.php';
$mk = mysqli_query($koneksi, "SELECT id, kode, nama FROM mata_kuliah");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Tugas</title>
    <link rel="stylesheet" href="../../asset/css/tugas_tambah.css">
</head>
<body>

<div class="container">

    <h2>➕ Tambah Tugas</h2>

    <form class="form-card" action="tugas_simpan.php" method="post" enctype="multipart/form-data">

        <div class="form-group">
            <label>Judul Tugas</label>
            <input type="text" name="judul" required>
        </div>

        <div class="form-group">
            <label>Mata Kuliah</label>
            <select name="matakuliah_id" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                <?php while ($row = mysqli_fetch_assoc($mk)) { ?>
                    <option value="<?= $row['id'] ?>">
                        <?= $row['kode'] ?> - <?= $row['nama'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Deadline</label>
            <input type="datetime-local" name="deadline" required>
        </div>

        <div class="form-group">
            <label>File Soal</label>
            <input type="file" name="file_tugas">
        </div>

        <button type="submit">💾 Simpan Tugas</button>

    </form>

</div>

<script src="../../asset/js/tugas_tambah.js"></script>
</body>
</html>
