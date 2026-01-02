<?php
include '../../koneksi/config.php';

/* =========================
   AMBIL FILTER
========================= */
$judul = $_GET['judul'] ?? '';
$mk_id = $_GET['matakuliah'] ?? '';

$where = [];

/* filter judul */
if ($judul != '') {
    $judul = mysqli_real_escape_string($koneksi, $judul);
    $where[] = "t.judul LIKE '%$judul%'";
}

/* filter mata kuliah */
if ($mk_id != '') {
    $mk_id = intval($mk_id);
    $where[] = "t.matakuliah_id = $mk_id";
}

/* gabung WHERE */
$where_sql = '';
if (!empty($where)) {
    $where_sql = "WHERE " . implode(" AND ", $where);
}

/* =========================
   QUERY TUGAS
========================= */
$q = mysqli_query($koneksi, "
    SELECT 
        t.id,
        t.judul,
        t.deadline,
        mk.nama AS mata_kuliah
    FROM tugas t
    JOIN mata_kuliah mk ON t.matakuliah_id = mk.id
    $where_sql
    ORDER BY t.id DESC
");

/* =========================
   DATA MATA KULIAH (FILTER)
========================= */
$mk = mysqli_query($koneksi, "SELECT id, nama FROM mata_kuliah");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tugas</title>

    <!-- ✅ DARK THEME -->
    <link rel="stylesheet" href="../../asset/css/index_dosen.css">
</head>
<body>

<h2>📋 Daftar Tugas</h2>

<a href="tambah.php" class="btn-add">➕ Tambah Tugas</a>
<br><br>

<form method="GET" class="filter">
    <input
        type="text"
        name="judul"
        placeholder="Cari judul tugas..."
        value="<?= htmlspecialchars($judul) ?>"
    >

    <select name="matakuliah">
        <option value="">-- Semua Mata Kuliah --</option>
        <?php while ($m = mysqli_fetch_assoc($mk)) { ?>
            <option value="<?= $m['id'] ?>"
                <?= ($mk_id == $m['id']) ? 'selected' : '' ?>>
                <?= $m['nama'] ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">🔍 Filter</button>

    <?php if ($judul != '' || $mk_id != '') { ?>
        <a href="index.php" class="reset">❌ Reset</a>
    <?php } ?>
</form>

<table>
    <tr>
        <th>No</th>
        <th>Mata Kuliah</th>
        <th>Judul Tugas</th>
        <th>Deadline</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
if (mysqli_num_rows($q) == 0) {
?>
    <tr>
        <td colspan="5" class="empty">Tidak ada data</td>
    </tr>
<?php
} else {
    while ($t = mysqli_fetch_assoc($q)) {
?>
    <tr class="row-animate">
        <td><?= $no++ ?></td>
        <td><?= $t['mata_kuliah'] ?></td>
        <td><?= $t['judul'] ?></td>
        <td class="deadline"><?= $t['deadline'] ?></td>
        <td>
            <a href="hapus_tugas.php?id=<?= $t['id'] ?>"
               onclick="return confirm('Yakin hapus tugas ini?')"
               class="danger">🗑 Hapus</a>
            |
            <a href="detail_pengumpulan.php?tugas_id=<?= $t['id'] ?>"
               class="info">📂 Pengumpulan</a>
        </td>
    </tr>
<?php } } ?>
</table>

<!-- ✅ JS -->
<script src="../../asset/js/dosen_index.js"></script>
</body>
</html>
