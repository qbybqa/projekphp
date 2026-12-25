        <?php
        require 'koneksi.php';


        // 1. Ambil & validasi input
        $id      = (int) ($_POST['id'] ?? 0);
        $no_bp   = trim($_POST['no_bp'] ?? '');
        $nama    = trim($_POST['nama'] ?? '');
        $jurusan = trim($_POST['jurusan'] ?? '');
        $prodi   = trim($_POST['prodi'] ?? '');

        if (!$id || $no_bp === '' || $nama === '' || $jurusan === '' || $prodi === '') {
            exit('Data belum lengkap.');
        }

        // 2. Cek data lama
        $cek = mysqli_prepare($koneksi, 'SELECT foto, file FROM mahasiswa WHERE id = ?');
        mysqli_stmt_bind_param($cek, 'i', $id);
        mysqli_stmt_execute($cek);
        $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));

        if (!$lama) {
            exit('Data mahasiswa tidak ditemukan.');
        }

        $foto = $lama['foto'];
        $file = $lama['file'];
        


        // 3. Proses upload (jika kosong, otomatis pakai nama file lama)
        if(!empty($_FILES['foto']['name'])){
            $nama_foto = basename($_FILES['foto']['name']);
            $tipe_foto = strtolower(pathinfo($nama_foto, PATHINFO_EXTENSION));
            $size_foto   = $_FILES['foto']['size'];
            $dir = "foto/";
            $target_foto = $dir . $nama_foto;

            if($tipe_foto == 'jpg' && $size_foto <= 5242880
            || $tipe_foto == 'png' && $size_foto <= 5242880
            || $tipe_foto == 'jpeg' && $size_foto <= 5242880){
            $upload_foto = move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                $target_foto
            );
            if($upload_foto){
                $foto = $nama_foto;
            }
            }else {
            $upload_foto = false;
            }
        }

            if(!empty($_FILES['file']['name'])){
                $nama_file = basename($_FILES['file']['name']);
                $tipe_file = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
                $size_file   = $_FILES['file']['size'];
                $target_dir = "uploads/";
                $target_file = $target_dir . $nama_file;

                if($tipe_file == 'pdf' && $size_file <= 5242880){
                $upload_file = move_uploaded_file(
                    $_FILES['file']['tmp_name'] ,
                    $target_file
                );
                if($upload_file){
                    $file  = $nama_file;
                }
                }else {
                    $upload_file = false ;
            }
        }

        

        // 4. Update ke database
        $sql = 'UPDATE mahasiswa SET no_bp = ?, nama = ?, jurusan = ?, prodi = ?, foto = ?, file = ? WHERE id = ?';
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, 'isssssi', $no_bp, $nama, $jurusan, $prodi, $foto, $file, $id);

        if (!mysqli_stmt_execute($stmt)) {
            exit('Gagal memperbarui data: ' . mysqli_stmt_error($stmt));
        }

        header('Location: tabelmahasiswa.php');
        exit;
        ?>