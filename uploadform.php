<?php
require 'auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="upload.css?v=3">
    <title>halaman upload filet</title>
</head>
<body>
  <div class="container1">
    <a href="index_mahsiswa.php" aria-label="Kembali ke halaman mahasiswa">
   <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-square-fill" viewBox="0 0 16 16">
  <path d="M16 14a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2zm-4.5-6.5H5.707l2.147-2.146a.5.5 0 1 0-.708-.708l-3 3a.5.5 0 0 0 0 .708l3 3a.5.5 0 0 0 .708-.708L5.707 8.5H11.5a.5.5 0 0 0 0-1"/>
</svg>
</a>
</div>
 <h3>HALAMAN UPLOAD BERKAS</h3>

<form method="post" action="upload.php" enctype="multipart/form-data">
  <div class="mb-3 mt-3">
    <label for="exampleInputEmail1" class="form-label">NO bp</label>
    <input type="text" class="form-control" id="nobp" name = "no_bp">
    <div class="form-text"></div>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Nama</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name = "nama">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">jurusan</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name = "jurusan">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">prodi</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name = "prodi">
  </div>
<div class="mb-3">
        <label for="formFile" class="form-label">upload Foto</label>
        <input class="form-control" type="file" id="foto" name = "foto">
</div>
    <div class="mb-3">
        <label for="formFile" class="form-label">upload berkas</label>
        <input class="form-control" type="file" id="formFile" name = "file">
    </div>
    <button type="submit" name="submit" class="btn btn-primary w-100">
        Submit
    </button>
</form>

    
</body>
</html>