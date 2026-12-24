<?php
require 'koneksi.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = (int) $_POST['id'];
    $no_bp = $_POST['no_bp'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $prodi = $_POST['prodi'];

    if(!$id || !$no_bp == '' || $jurusan == '' $prodi == ''){
        exit('Data tidak valid atau belum lengkap.');
    }


    $sql = 'UPDATE mahasiswa
        SET no_bp = ?, nama = ?, jurusan = ?, prodi = ?, foto = ?, file = ?
        WHERE id = ?';


  $stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    exit('Gagal menyiapkan query: ' . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt,
    'isssssi',
    $no_bp,
    $nama,
    $jurusan,
    $prodi,
    $foto,
    $file,
    $id
);

if (!mysqli_stmt_execute($stmt)) {
    exit('Gagal memperbarui data: ' . mysqli_stmt_error($stmt));
}

header('Location: tabelmahasiswa.php');
exit;



}

?>
