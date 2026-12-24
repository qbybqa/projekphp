<?php
require 'auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tebel mahasiswa</title>
    <link rel="stylesheet" href="tabeladmin.css?v=4">
</head>
<body>
<div class = "kembali">
    <a href = "index_admin.php">
<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-square-fill" viewBox="0 0 16 16">
  <path d="M16 14a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2zm-4.5-6.5H5.707l2.147-2.146a.5.5 0 1 0-.708-.708l-3 3a.5.5 0 0 0 0 .708l3 3a.5.5 0 0 0 .708-.708L5.707 8.5H11.5a.5.5 0 0 0 0-1"/>
</svg>
</a>
</div>
<h3>BERKAS YANG DI AJUKAN</h3>

    <!-- tabelnya -->
<div class ="tabel">
    <table  table table-bordered>
  <thead>
    <tr>
      <th scope="col">NO</th>
      <th scope="col">no_bp</th>
      <th scope="col">nama</th>
      <th scope="col">jurusan</th>
      <th scope="col">prodi</th>
      <th scope="col">foto</th>
      <th scope="col">aksi</th>
      <th scope="col">file</th>
      <th>Aksi</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>

  </thead>
  <tbody>
    <?php
    require 'koneksi.php';
    $query = "SELECT * FROM mahasiswa";
    $result = mysqli_query($koneksi, $query);
    $no = 1;
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$no++."</td>";
        echo "<td>".$row['no_bp']."</td>";
        echo "<td>".$row['nama']."</td>";
        echo "<td>".$row['jurusan']."</td>";
        echo "<td>".$row['prodi']."</td>";
        echo "<td>".$row['foto']."</td>"; 
        echo "<td><a href='foto/" . rawurlencode($row['foto']) . "' target='_blank'>gambar</a></td>";
        echo "<td>".$row['file']."</td>";
        echo "<td><a href='uploads/" . rawurlencode($row['file']) . "' target='_blank'>Preview</a></td>";
        echo "<td>" .$row['status']. "</td>";
        echo    "<td class='aksi'>";
        echo        "<form action='verifikasi.php' method='get'>";
        echo        "<input type='hidden' name='id' value='" . (int)$row['id'] . "'>";
        echo        "<button type='submit' name='status' value='terverifikasi'>Verifikasi</button>";
        echo        "<button type='submit' name='status' value='ditolak'>Tolak</button>";
        echo        "</form>";
        echo    "<a href='hapus.php?id=" . (int)$row['id'] . "'>Hapus</a>";
        echo "</td>";
    }
    ?>
    
  </tbody>
</table>
</div>
    
</body>
</html>