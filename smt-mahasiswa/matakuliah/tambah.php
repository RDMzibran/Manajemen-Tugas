<?php
session_start();
include '../koneksi/config.php';

$dosen = mysqli_query($koneksi, "SELECT nidn, nama FROM dosen");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Mata Kuliah</title>

<link rel="stylesheet" href="../asset/css/tambah_matakuliah.css">
</head>
<body>

<div class="form-card">
    <h2>📘 Tambah Mata Kuliah</h2>
    <p>Isi data mata kuliah dengan benar</p>

    <form action="simpan.php" method="POST">

        <div class="form-group">
            <label>Kode Mata Kuliah</label>
            <input type="text" name="kode" placeholder="Contoh: PBO3" required>
        </div>

        <div class="form-group">
            <label>Nama Mata Kuliah</label>
            <input type="text" name="nama" placeholder="Pemrograman Berorientasi Objek" required>
        </div>

        <div class="form-group">
            <label>Dosen Pengampu</label>
            <select name="nidn" required>
                <option value="">-- Pilih Dosen --</option>
                <?php while ($d = mysqli_fetch_assoc($dosen)) { ?>
                    <option value="<?= $d['nidn'] ?>">
                        <?= $d['nama'] ?> (<?= $d['nidn'] ?>)
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>SKS</label>
            <input type="number" name="sks" value="3" min="1" max="6" required>
        </div>

        <div class="actions">
            <button type="submit">💾 Simpan</button>
            <a href="index.php" class="back">⬅ Kembali</a>
        </div>

    </form>
</div>

<script src="../asset/js/tambah_matakuliah.js"></script>
</body>
</html>
