<?php
require 'koneksi.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = (int) $_POST['id'];
    $no_bp = $_POST['no_bp'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $prodi = $_POST['prodi'];

    $sql = "UPDATE mahasiswa
            SET no_bp = '$no_bp',
                nama = '$nama',
                jurusan = '$jurusan',
                prodi = '$prodi'
            WHERE id = $id";

    mysql_query($koneksi,$sql);
    header('location :tabelmahasiswa.php')
}

?>
