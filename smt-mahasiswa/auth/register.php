<!DOCTYPE html>
<html lang="id">
<head>
    <title>Registrasi Mahasiswa</title>
    <link rel="stylesheet" href="../asset/css/register.css">
</head>
<body>

<div class="register-container">

    <h2>Registrasi Mahasiswa</h2>
    <p class="subtitle">Daftar dulu, tugas nunggu</p>

    <?php if (isset($_GET['error'])) { ?>
        <div class="error">Registrasi gagal, coba lagi</div>
    <?php } ?>

    <form action="proses_register.php" method="POST">
        <label>NIM</label>
        <input type="text" name="nim" placeholder="NIM" required>

        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Nama Lengkap" required>

        <label>Prodi</label>
        <input type="text" name="prodi" placeholder="Prodi" required>

        <label>Semester</label>
        <input type="number" name="semester" placeholder="Semester" required>

        <label>Fakultas</label>
        <input type="text" name="fakultas" placeholder="Fakultas" required>

        <label>Angkatan (opsional)</label>
        <input type="number" name="angkatan" placeholder="Angkatan">

        <label>Password</label>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>
    </form>

    <div class="divider">atau</div>

    <a href="login.php" class="register-btn">Login</a>

</div>

<script src="../asset/js/register.js"></script>
</body>
</html>
