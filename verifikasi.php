<?php
require 'auth.php';
require 'koneksi.php';



$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$status = $_GET['status'] ?? '';

if(!$id || $status == ''){
    exit('ada yang salah');
}

$sql = 'UPDATE mahasiswa set 
        status = ? 
        where id = ?';

$stmt = mysqli_prepare($koneksi,$sql);
mysqli_stmt_bind_param($stmt , 'si', $status,$id);

if(!mysqli_stmt_execute($stmt)){
    exit('gagal');
}
header('Location: tabeladmin.php');

?>