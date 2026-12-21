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
    
    $nama_foto = basename($_FILES['foto']['name']);
    $dir = "foto/";
    $target_foto = $dir .$nama_foto;
  
    
    $upload_foto = move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        $target_foto
    );

    $upload_file = move_uploaded_file(
        $_FILES['file']['tmp_name'],
        $target_file
    );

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
            window.location.href = tabelmahasiswa.php;
            </script>";
        }else {
            echo 'data tidak tersimpan';
        }
    } else {
        echo 'maaf ,terjadi kesalahn saat upload';
    }
 
}

?>