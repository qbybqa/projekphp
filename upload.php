<?php
require 'koneksi.php';

if(isset($_POST['submit'])) {
    $no_bp = $_POST['no_bp'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $prodi = $_POST['prodi'];

    
    
    // Upload file
    $nama_file = $nama_file = basename($_FILES['file']['name']);
    $target_dir = "uploads/";
    $target_file = $target_dir . $nama_file;
    $tipe_file = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $size_file = $_FILES['file']['size'];

    $nama_foto = basename($_FILES['foto']['name']);
    $dir = "foto/";
    $target_foto = $dir .$nama_foto;
    $tipe_foto = strtolower(pathinfo($nama_foto, PATHINFO_EXTENSION));
     $size_foto = $_FILES['foto']['size'];
  
    if($tipe_foto == 'jpg' && $size_foto <= 5242880
    || $tipe_foto == 'png' && $size_foto <= 5242880
    || $tipe_foto == 'jpeg' && $size_foto <= 5242880){
    $upload_foto = move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        $target_foto
    );
    }else {
       $upload_foto = false;
    }


    if($tipe_file == 'pdf' && $size_file <= 5242880){
    $upload_file = move_uploaded_file(
        $_FILES['file']['tmp_name'],
        $target_file
    );
    }else {
        $upload_file = false ;
    }

    if($upload_file && $upload_foto){
        $sql = "INSERT INTO mahasiswa
        (no_bp,nama,jurusan,prodi,foto,file)
        VALUES  (
                    '$no_bp',
                    '$nama',
                    '$jurusan',
                    '$prodi',
                    '$nama_foto',
                    '$nama_file'
                )";

        if(mysqli_query($koneksi , $sql)){
            echo "<script>
            alert('data berhasil di upload');
            window.location.href = 'tabelmahasiswa.php';
            </script>";
        }else {
            echo 'data tidak tersimpan';
        }
    } else {
        echo 'maaf ,terjadi kesalahn saat upload';
    }
 
}

?>