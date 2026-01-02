<?php
session_start();
date_default_timezone_set('Asia/Jayapura');
include 'koneksi/config.php';

if (!isset($_SESSION['nim'])) {
    header("Location: auth/login.php");
    exit;
}

$nim = $_SESSION['nim'];
$status = $_GET['status'] ?? 'all';

if ($status == 'done') {

    // TUGAS SUDAH DIKERJAKAN & MASIH AKTIF
    $query = "
        SELECT DISTINCT 
            t.id,
            mk.nama AS matakuliah,
            t.judul,
            t.deadline
        FROM pengumpulan p
        JOIN tugas t ON p.tugas_id = t.id
        JOIN mata_kuliah mk ON t.matakuliah_id = mk.id
        WHERE p.nim = '$nim'
          AND t.deadline >= NOW()
    ";

} elseif ($status == 'undone') {

    // TUGAS BELUM DIKERJAKAN & MASIH AKTIF
    $query = "
        SELECT 
            t.id,
            mk.nama AS matakuliah,
            t.judul,
            t.deadline
        FROM tugas t
        JOIN mata_kuliah mk ON t.matakuliah_id = mk.id
        WHERE t.deadline >= NOW()
          AND t.id NOT IN (
              SELECT tugas_id 
              FROM pengumpulan 
              WHERE nim = '$nim'
          )
    ";

} else {

    // SEMUA TUGAS AKTIF
    $query = "
        SELECT 
            t.id,
            mk.nama AS matakuliah,
            t.judul,
            t.deadline
        FROM tugas t
        JOIN mata_kuliah mk ON t.matakuliah_id = mk.id
        WHERE t.deadline >= NOW()
    ";
}

$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tugas</title>
    <link rel="stylesheet" href="asset/css/daftar_tugas.css">
</head>
<body>

<div class="container">

<header class="page-header">
    <h1></h1>
</header>

<table>
<thead>
<tr>
    <th>Mata Kuliah</th>
    <th>Judul</th>
    <th>Deadline</th>
</tr>
</thead>
<tbody>

<?php if (mysqli_num_rows($result) == 0): ?>
<tr>
    <td colspan="3" style="text-align:center;color:#6b7280">
        🎉 Tidak ada tugas aktif
    </td>
</tr>
<?php else: ?>
<?php while ($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= htmlspecialchars($row['matakuliah']) ?></td>
    <td><?= htmlspecialchars($row['judul']) ?></td>
    <td><?= date('d M Y H:i', strtotime($row['deadline'])) ?></td>
</tr>
<?php endwhile; ?>
<?php endif; ?>

</tbody>
</table>

</div>

</body>
</html>
