<?php
include '../koneksi/config.php';

$data = mysqli_query($koneksi, "
    SELECT 
        mk.id,
        mk.kode,
        mk.nama,
        mk.sks,
        d.nama AS nama_dosen
    FROM mata_kuliah mk
    LEFT JOIN dosen d ON mk.nidn = d.nidn
");

if (!$data) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>
    <link rel="stylesheet" href="/smt-mahasiswa/asset/css/index_mata_kuliah.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Data Mata Kuliah 📚</h2>
        <a class="btn" href="tambah.php">+ Tambah Mata Kuliah</a>
    </div>

    <div class="card">

        <div class="search">
            <input id="filter" placeholder="Cari kode / nama / dosen…">
        </div>

        <div class="table-wrap">
            <table id="mkTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Dosen</th>
                        <th>SKS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['kode']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td>
                            <?php if ($row['nama_dosen']) { ?>
                                <?= htmlspecialchars($row['nama_dosen']) ?>
                            <?php } else { ?>
                                <span class="badge">Belum ditentukan</span>
                            <?php } ?>
                        </td>
                        <td><?= $row['sks'] ?></td>
                        <td>
                            <a
                                href="hapus.php?id=<?= $row['id'] ?>"
                                class="btn-delete"
                                onclick="return confirm('Yakin hapus mata kuliah ini?')"
                            >
                                🗑 Hapus
                            </a>
                        </td>
                    </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($data) == 0) { ?>
                    <tr>
                        <td colspan="6" style="text-align:center;color:#9ca3af;">
                            Tidak ada data mata kuliah
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </div>

    </div>

</div>

<script src="/smt-mahasiswa/asset/js/index_mata_kuliah.js"></script>
</body>
</html>
