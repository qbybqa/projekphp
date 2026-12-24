<?php
require 'koneksi.php';
require 'auth.php';

   
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if(!$id){
        exit('id tidak ditemukan');
    }

    $sql = "DELETE FROM mahasiswa where id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param($stmt,'i',$id);

    if(!mysqli_stmt_execute($stmt)){
        exit('gagal menghapus data' . mysqli_stmt_error($stmt));

    }   
header('location: tabelmahasiswa.php');



?>