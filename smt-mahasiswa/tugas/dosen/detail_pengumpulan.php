<?php
include '../../koneksi/config.php';

$judul = $_GET['judul'] ?? '';
$nim   = $_GET['nim'] ?? '';
$nama  = $_GET['nama'] ?? '';

$query = "
    SELECT 
        p.id,
        t.judul,
        p.nim,
        p.nama_mahasiswa,
        p.tanggal_submit,
        p.file_path
    FROM pengumpulan p
    JOIN tugas t ON p.tugas_id = t.id
    WHERE 1=1
";

if ($judul != '') {
    $query .= " AND t.judul LIKE '%$judul%'";
}
if ($nim != '') {
    $query .= " AND p.nim LIKE '%$nim%'";
}
if ($nama != '') {
    $query .= " AND p.nama_mahasiswa LIKE '%$nama%'";
}

$query .= " ORDER BY p.tanggal_submit DESC";
$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengumpulan</title>
    <link rel="stylesheet" href="/smt-mahasiswa/asset/css/detail_pengumpulan.css">
</head>
<body>

<div class="container">

<h2>📄 Pengumpulan Tugas Mahasiswa</h2>

<form class="filter-card" method="GET">
    <input type="text" name="judul" placeholder="Judul Tugas" value="<?= htmlspecialchars($judul) ?>">
    <input type="text" name="nim" placeholder="NIM" value="<?= htmlspecialchars($nim) ?>">
    <input type="text" name="nama" placeholder="Nama Mahasiswa" value="<?= htmlspecialchars($nama) ?>">
    <button type="submit">🔍 Cari</button>
    <a class="reset" href="detail_pengumpulan.php">Reset</a>
</form>

<div class="table-wrap">
<table>
    <tr>
        <th>No</th>
        <th>Judul Tugas</th>
        <th>NIM</th>
        <th>Nama Mahasiswa</th>
        <th>Tanggal Submit</th>
        <th>File</th>
        <th>Aksi</th>
    </tr>

<?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['judul'] ?></td>
        <td><?= $row['nim'] ?></td>
        <td><?= $row['nama_mahasiswa'] ?></td>
        <td><?= $row['tanggal_submit'] ?></td>
        <td>
            <a class="download" href="/smt-mahasiswa/pengumpulan/<?= $row['file_path'] ?>" target="_blank">
                Download
            </a>
        </td>
        <td>
            <a class="hapus" href="hapus_pengumpulan.php?id=<?= $row['id'] ?>"
               onclick="return confirm('Yakin hapus pengumpulan ini?')">
               🗑️
            </a>
        </td>
    </tr>
<?php } ?>
</table>
</div>

</div>

<script src="../../asset/js/detail_pengumpulan.js"></script>
</body>
</html>
