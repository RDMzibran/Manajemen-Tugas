<?php if (isset($_GET['msg'])) { ?>
<script>
    const msg = "<?= $_GET['msg'] ?>";
</script>
<?php } ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Dosen</title>

<link rel="stylesheet" href="../asset//css/login_dosen.css">
</head>

<body>

<div class="login-card">
    <h2>🔐 Login Dosen</h2>
    <p>Sistem Manajemen Tugas Mahasiswa</p>

    <form action="proses_login_dosen.php" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit">Masuk</button>
    </form>

    <div class="footer">
        © <?= date('Y') ?> BY • RINDAM
    </div>
</div>

<script src="../asset/js/login_dosen.js"></script>
</body>
</html>
