<?php
require 'koneksi.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    exit('ID mahasiswa tidak valid.');
}

$stmt = mysqli_prepare($koneksi, 'SELECT id, no_bp, nama, jurusan, prodi,foto,  file 
FROM mahasiswa WHERE id = ?');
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

<form method="post" action="perbarui.php" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= e($data['id']) ?>">

  <div class="mb-3">
    <label for="no_bp" class="form-label">No. BP</label>
    <input type="number" class="form-control" id="no_bp" name="no_bp"
           value="<?= e($data['no_bp']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" class="form-control" id="nama" name="nama"
           value="<?= e($data['nama']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="jurusan" class="form-label">Jurusan</label>
    <input type="text" class="form-control" id="jurusan" name="jurusan"
           value="<?= e($data['jurusan']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="prodi" class="form-label">Prodi</label>
    <input type="text" class="form-control" id="prodi" name="prodi"
           value="<?= e($data['prodi']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Foto saat ini</label><br>
    <a href="foto/<?= rawurlencode($data['foto']) ?>" target="_blank">Lihat foto</a>
  </div>

  <div class="mb-3">
    <label for="foto" class="form-label">Ganti foto (opsional)</label>
    <input type="file" class="form-control" id="foto" name="foto"
           accept=".jpg,.jpeg,.png">
  </div>

  <div class="mb-3">
    <label class="form-label">Berkas saat ini</label><br>
    <a href="uploads/<?= rawurlencode($data['file']) ?>" target="_blank">Lihat PDF</a>
  </div>

  <div class="mb-3">
    <label for="file" class="form-label">Ganti berkas PDF (opsional)</label>
    <input type="file" class="form-control" id="file" name="file"
           accept=".pdf">
  </div>

  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="tabelmahasiswa.php" class="btn btn-secondary">Batal</a>
</form>
    
</body>
</html>