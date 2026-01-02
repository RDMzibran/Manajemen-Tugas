<?php
session_start();
require_once 'koneksi/config.php';

if (empty($_SESSION['role']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: auth/login.php");
    exit;
}

$nim  = mysqli_real_escape_string($koneksi, $_SESSION['nim']);
$nama = $_SESSION['nama'];

/* TOTAL TUGAS AKTIF */
$qTotal = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total
    FROM tugas
    WHERE deadline >= NOW()
");
$total = ($qTotal && $row = mysqli_fetch_assoc($qTotal)) ? (int)$row['total'] : 0;

/* TUGAS SELESAI */
$qDone = mysqli_query($koneksi, "
    SELECT COUNT(DISTINCT p.tugas_id) AS done
    FROM pengumpulan p
    INNER JOIN tugas t ON p.tugas_id = t.id
    WHERE p.nim = '$nim'
      AND t.deadline >= NOW()
");
$done = ($qDone && $row = mysqli_fetch_assoc($qDone)) ? (int)$row['done'] : 0;

/* TUGAS BELUM DIKERJAKAN */
$qUndone = mysqli_query($koneksi, "
    SELECT COUNT(*) AS undone
    FROM tugas t
    WHERE t.deadline >= NOW()
      AND NOT EXISTS (
          SELECT 1 FROM pengumpulan p
          WHERE p.tugas_id = t.id
          AND p.nim = '$nim'
      )
");
$undone = ($qUndone && $row = mysqli_fetch_assoc($qUndone)) ? (int)$row['undone'] : 0;


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa</title>
    <link rel="stylesheet" href="/smt-mahasiswa/asset/css/dashboard_mahasiswa.css?v=<?= time() ?>">
</head>
<body>

<div class="app">

<header class="topbar">
    <div>
        <h1>Dashboard</h1>
        <span>Mahasiswa Panel</span>
    </div>
    <div class="user">
        <span><?= htmlspecialchars($nama) ?></span>
        <a href="auth/logout.php" class="logout">Logout</a>
    </div>
</header>

<main>

<div class="dashboard">

    <a href="daftar_tugas.php?status=all">
        <div class="card">
            <h2 class="counter" data-value="<?= $total ?>">0</h2>
            <p>Total Tugas Aktif</p>
        </div>
    </a>

    <a href="daftar_tugas.php?status=done">
        <div class="card done">
            <h2 class="counter" data-value="<?= $done ?>">0</h2>
            <p>Tugas Selesai</p>
        </div>
    </a>

    <a href="daftar_tugas.php?status=undone">
        <div class="card undone">
            <h2 class="counter" data-value="<?= $undone ?>">0</h2>
            <p>Belum Dikerjakan</p>
        </div>
    </a>

</div>

<div class="quick-links">
    <a href="pengumpulan/index.php">📤 Pengumpulan</a>
    <a href="tugas/mahasiswa/index.php">📚 Daftar Tugas</a>
</div>

</main>
</div>

<script src="asset/js/dashboard_mahasiswa.js"></script>
</body>
</html>
