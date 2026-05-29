<?php
session_start();
include "config/koneksi.php";

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = md5($_POST['password']);

    $cek = mysqli_query($conn,"
        SELECT * FROM users
        WHERE username='$username'
        AND password='$password'
    ");

    if(mysqli_num_rows($cek) > 0){

        $d = mysqli_fetch_assoc($cek);

        $_SESSION['id_user'] = $d['id_user'];
        $_SESSION['nama']    = $d['nama'];

        header("Location: index.php");
        exit;

    }else{

        $error = "Akun belum disetujui atau login salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(rgba(0,0,0,0.4),
    rgba(0,0,0,0.4)),
    url('https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?q=80&w=1974&auto=format&fit=crop');
    background-size:cover;
    background-position:center;
}

.login-box{
    width:400px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    padding:40px;
    border-radius:25px;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
    color:white;
}

.logo{
    text-align:center;
    margin-bottom:25px;
}

.logo i{
    font-size:55px;
    color:#fff;
    margin-bottom:10px;
}

.logo h2{
    font-size:30px;
    font-weight:600;
}

.logo p{
    font-size:14px;
    color:#ddd;
}

.error{
    background:rgba(255,0,0,0.2);
    border:1px solid rgba(255,0,0,0.3);
    color:#fff;
    padding:12px;
    border-radius:12px;
    margin-bottom:20px;
    text-align:center;
    font-size:14px;
}

.input-group{
    position:relative;
    margin-bottom:20px;
}

.input-group input{
    width:100%;
    padding:15px 15px 15px 50px;
    border:none;
    outline:none;
    border-radius:14px;
    background:rgba(255,255,255,0.15);
    color:white;
    font-size:15px;
}

.input-group input::placeholder{
    color:#ddd;
}

.input-group i{
    position:absolute;
    left:18px;
    top:16px;
    color:#fff;
    font-size:18px;
}

.btn-login{
    width:100%;
    padding:14px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#00c6ff,#0072ff);
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(0,114,255,0.4);
}

.footer{
    margin-top:20px;
    text-align:center;
    font-size:14px;
    color:#eee;
}

.footer a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
}

.footer a:hover{
    text-decoration:underline;
}

@media(max-width:450px){

    .login-box{
        width:90%;
        padding:30px;
    }

}
.logo-icon{
    width:80px;
    height:80px;
    margin:0 auto;
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:50%;
    background:#fff;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.logo-icon img{
    width:55px;
    height:55px;
    object-fit:contain;
}

</style>

</head>
<body>

<div class="login-box">

    <div class="logo">
        
        <img src="img/logo.png" alt="Logo" style="width:120px; height:auto;">
        <h2>PAM-WM</h2>
        <p>Silahkan login untuk melanjutkan</p>
    </div>

    <?php if($error != ""){ ?>
        <div class="error">
            <?= $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text"
            name="username"
            placeholder="Masukkan Username"
            required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password"
            name="password"
            placeholder="Masukkan Password"
            required>
        </div>

        <button type="submit"
        name="login"
        class="btn-login">
            <i class="fa-solid fa-right-to-bracket"></i>
            Login
        </button>

    </form>

    <div class="footer">
        Belum punya akun?
        <a href="register.php">Daftar Sekarang</a>
    </div>

</div>

</body>
</html>