<?php
include '../../koneksi/config.php';

$query = "
    SELECT t.*, m.nama AS nama_mk
    FROM tugas t
    JOIN mata_kuliah m ON t.matakuliah_id = m.id
    ORDER BY t.deadline ASC
";
$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Daftar Tugas</title>
    <link rel="stylesheet" href="../../asset/css/list_tugas.css">
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="page-title">
        <h1>📚 Daftar Tugas</h1>
    </div>
    <p class="page-subtitle">
        Semua tugas aktif, kerjain sebelum deadline 😤
    </p>

    <!-- TABLE -->
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Mata Kuliah</th>
                    <th>Deadline</th>
                    <th>Soal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                while($row = mysqli_fetch_assoc($data)) { 
                    $urgent = strtotime($row['deadline']) <= strtotime('+2 days');
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= htmlspecialchars($row['nama_mk']) ?></td>
                    <td class="deadline <?= $urgent ? 'urgent' : 'safe' ?>">
                        <?= $row['deadline'] ?>
                    </td>
                    <td>
                        <?php if (!empty($row['file_tugas'])) { ?>
                            <a 
                                href="../../tugas/file_soal/<?= $row['file_tugas'] ?>" 
                                target="_blank"
                                class="download"
                            >
                                ⬇ Download
                            </a>
                        <?php } else { ?>
                            <span class="empty">Tidak ada file</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
