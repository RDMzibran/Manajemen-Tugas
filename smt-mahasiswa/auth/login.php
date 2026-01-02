<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Mahasiswa</title>
    <link rel="stylesheet" href="../asset/css/login.css">
</head>
<body>

<div class="login-box">

    <h1>LOGIN</h1>
    <span class="tagline">Masuk dulu, tugas nunggu</span>

    <?php if (isset($_GET['error'])) { ?>
        <div class="error">NIM atau password salah</div>
    <?php } ?>

    <form action="proses_login.php" method="POST">
        <input type="text" name="nim" placeholder="NIM" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <a href="register.php" class="link">Register</a>

    <div class="card-footer">
        © <?= date('Y') ?> BY • RINDAM
    </div>

</div>




<script src="../asset/js/login.js"></script>
</body>
</html>
