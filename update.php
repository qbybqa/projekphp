<?php
require 'koneksi.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    exit('ID mahasiswa tidak valid.');
}

$stmt = mysqli_prepare($koneksi, 'SELECT id, no_bp, nama, jurusan, prodi FROM mahasiswa WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    exit('Data mahasiswa tidak ditemukan.');
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="post" action="perbarui.php">
    <input type="hidden" name="id" value="<?= e($data['id']) ?>">

    <label>No. BP</label>
    <input name="no_bp" value="<?= e($data['no_bp']) ?>">

    <label>Nama</label>
    <input name="nama" value="<?= e($data['nama']) ?>">

    <label>Jurusan</label>
    <input name="jurusan" value="<?= e($data['jurusan']) ?>">

    <label>Prodi</label>
    <input name="prodi" value="<?= e($data['prodi']) ?>">

    <button type="submit">Simpan</button>
</form>
    
</body>
</html>