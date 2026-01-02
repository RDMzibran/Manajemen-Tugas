<?php
include '../../koneksi/config.php';

$id = $_GET['id'];

$q = mysqli_query($koneksi, "SELECT * FROM tugas WHERE id='$id'");
$t = mysqli_fetch_assoc($q);

if (!$t) {
    echo "Tugas tidak ditemukan";
    exit;
}
?>

<h2>Edit Tugas</h2>

<form method="POST">
    <label>Judul</label><br>
    <input type="text" name="judul" value="<?= $t['judul'] ?>" required><br><br>

    <label>Deadline</label><br>
    <input type="datetime-local" name="deadline"
           value="<?= date('Y-m-d\TH:i', strtotime($t['deadline'])) ?>"
           required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $deadline = $_POST['deadline'];

    mysqli_query($koneksi, "
        UPDATE tugas 
        SET judul='$judul', deadline='$deadline'
        WHERE id='$id'
    ");

    header("Location: index.php");
}
?>
    