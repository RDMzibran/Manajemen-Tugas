<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Dosen</title>
    <link rel="stylesheet" href="../../asset/css/register_admin.css">
</head>
<body>

<div class="auth-wrapper">

    <div class="auth-card">
        <h2>👨‍🏫 Register Dosen</h2>
        <p class="subtitle">Admin Panel · Tambah akun dosen</p>

        <form action="proses_register_dosen.php" method="POST">

            <div class="form-group">
                <label>NIDN</label>
                <input type="text" name="nidn" required>
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit">🚀 Register</button>

        </form>
    </div>

</div>
        <script>src="../../asset/js/register_admin.js"/script>
</body>
</html>
