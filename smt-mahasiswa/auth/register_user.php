<form action="proses_register.php" method="POST">

  <label>Role</label>
  <select name="role" required>
    <option value="mahasiswa">Mahasiswa</option>
    <option value="dosen">Dosen</option>
  </select>

  <label>NIM / NIDN</label>
  <input type="text" name="id_user" required>

  <label>Nama</label>
  <input type="text" name="nama" required>

  <label>Username</label>
  <input type="text" name="username" required>

  <label>Password</label>
  <input type="password" name="password" required>

  <button type="submit">Simpan</button>
</form>
