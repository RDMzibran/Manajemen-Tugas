<?php
session_start();
require_once __DIR__ . '/koneksi/config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dosen') {
    die("Akses ditolak 🚫");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Dosen — SMT</title>

<link rel="stylesheet" href="/smt-mahasiswa/asset/css/style.css">
</head>

<body>
<header class="topbar">
    <h1>Sistem Manajemen Tugas — Dashboard Dosen</h1>

    <div class="actions">
        <button id="toggleTheme">🌙</button>
        <span>👨‍🏫 Selamat datang, Dosen</span>
    </div>
</header>

<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-head">
            <h3>Navigasi</h3>
            <button id="toggleSidebar">☰</button>
        </div>

        <a class="nav-link" href="./matakuliah/tambah.php">Mata Kuliah</a>
        <a class="nav-link" href="./tugas/dosen/tugas_tambah.php">Upload Tugas</a>
        <a class="nav-link" href="./tugas/dosen/index.php">Daftar Tugas</a>
        <a class="nav-link" href="./tugas/dosen/detail_pengumpulan.php">Pengumpulan</a>
        <a class="nav-link" href="./auth/logout_dosen.php">Keluar</a>
    </aside>

    <main>
        <h2>Ringkasan</h2>

        <div class="cards">
            <div class="card">
                <h4>Tambahkan Mata Kuliah</h4>
                <p>Kelola daftar mata kuliah yang Anda ajar.</p>
                <a href="./matakuliah/index.php">Buka</a>
            </div>

            <div class="card">
                <h4>Upload Soal Tugas</h4>
                <p>Buat tugas baru dan atur deadline.</p>
                <a href="./tugas/dosen/tugas_tambah.php">Upload</a>
            </div>

            <div class="card">
                <h4>Daftar Tugas</h4>
                <p>Lihat semua tugas yang sudah dibuat.</p>
                <a href="./tugas/dosen/index.php">Lihat</a>
            </div>

            <div class="card">
                <h4>Pengumpulan</h4>
                <p>Cek hasil pengumpulan mahasiswa.</p>
                <a href="./tugas/dosen/detail_pengumpulan.php">Cek</a>
            </div>
        </div>
    </main>
</div>

<footer>© Sistem Manajemen Tugas — Productivity mode ON 🚀</footer>

<script src="/smt-mahasiswa/asset/js/app.js"></script>
</body>
</html>
