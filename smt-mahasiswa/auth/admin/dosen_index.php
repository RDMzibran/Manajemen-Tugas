<?php
require_once __DIR__ . '/../../koneksi/config.php';
$q = mysqli_query($koneksi, "SELECT * FROM dosen ORDER BY nama");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dosen</title>

    <!-- CSS ADMIN -->
    <link rel="stylesheet" href="../../asset/css/admin_dosen.css">
</head>
<body>

<div class="page-wrapper">

    <header class="page-header">
        <h1>👨‍🏫 Data Dosen</h1>
        <a href="register_dosen.php" class="btn-primary">+ Tambah Dosen</a>
    </header>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIDN</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no=1; while ($d = mysqli_fetch_assoc($q)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nidn'] ?></td>
                    <td><?= $d['nama'] ?></td>
                    <td><?= $d['username'] ?></td>
                    <td>
                        <a class="btn-danger"
                           href="dosen_hapus.php?nidn=<?= $d['nidn'] ?>"
                           onclick="return confirm('Yakin hapus dosen ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<!-- JS ADMIN -->
<script src="../../asset/js/admin_dosen.js"></script>
</body>
</html>
