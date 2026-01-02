<?php
include '../koneksi/config.php';

$matkul_id = $_GET['matkul_id'] ?? '';

if($matkul_id == ''){
    echo '<option value="">-- Pilih Tugas --</option>';
    exit;
}

$q = mysqli_query($koneksi,"
    SELECT id, judul, deadline,
    CASE WHEN deadline < NOW() THEN 1 ELSE 0 END AS terkunci
    FROM tugas
    WHERE matakuliah_id='$matkul_id'
");

echo '<option value="">-- Pilih Tugas --</option>';

while($t = mysqli_fetch_assoc($q)) {
    if ($t['terkunci']) {
        echo '<option disabled>🔒 '.$t['judul'].' (Deadline lewat)</option>';
    } else {
        echo '<option value="'.$t['id'].'">'.$t['judul'].' (s/d '.$t['deadline'].')</option>';
    }
}
