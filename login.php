<?php
session_start();
require 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password =$_POST['password'];

    if($username == '' || $password == ''){
        echo '<script>alert("Username dan password wajib diisi");</script>';
    
    }else {
       $stmt = mysqli_prepare($koneksi, "SELECT * FROM akun WHERE username = ?");
       mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        if($user && $password === $user['password']){
            session_regenerate_id(true);
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];  

            
            if($user['role'] == 'mahasiswa'){
                header("location: index_mahsiswa.php");
                exit;
            } elseif($user['role'] == 'admin'){
                header("location: index_admin.php");
                exit;
            }else {
                echo"role tidak ditemukan";
            }
        }else{
       echo '<script>alert("username dan password salah");</script>';    
        }
        

            
        }
    }


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>login</title>
</head>
<body>
    <div class="login">
        <h1>Login</h1>
        <form action="" method="post">
            <input type="text" name="username" placeholder="Username">
            <br> <br>
            <input type="password" name="password" placeholder="Password">
            <br><br>
            <button type ="submit" name = "login" >login</button>
            <br><br>
            <a href ="register.php">Buat akun</a>
        </form>
    </div>
</body>
</html>