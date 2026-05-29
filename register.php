<?php
include "config/koneksi.php";

$pesan = "";
$status = "";

if(isset($_POST['daftar'])){

    $nama     = mysqli_real_escape_string($conn,$_POST['nama']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = md5($_POST['password']);

    // cek username di users
    $cek1 = mysqli_query($conn,"
        SELECT * FROM users
        WHERE username='$username'
    ");

    // cek username di pending
    $cek2 = mysqli_query($conn,"
        SELECT * FROM pending_users
        WHERE username='$username'
    ");

    if(mysqli_num_rows($cek1) > 0 || mysqli_num_rows($cek2) > 0){

        $pesan  = "Username sudah digunakan!";
        $status = "error";

    }else{

        $simpan = mysqli_query($conn,"
            INSERT INTO pending_users
            (nama,username,password)
            VALUES
            ('$nama','$username','$password')
        ");

        if($simpan){

            $pesan  = "Pendaftaran berhasil, tunggu persetujuan admin.";
            $status = "success";

        }else{

            $pesan  = "Pendaftaran gagal!";
            $status = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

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
    url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=2070&auto=format&fit=crop');
    background-size:cover;
    background-position:center;
}

.register-box{
    width:420px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    border-radius:25px;
    padding:40px;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
    color:white;
}

.logo{
    text-align:center;
    margin-bottom:25px;
}

.logo i{
    font-size:55px;
    margin-bottom:10px;
    color:white;
}

.logo h2{
    font-size:30px;
    font-weight:600;
}

.logo p{
    color:#ddd;
    font-size:14px;
}

.alert{
    padding:12px;
    border-radius:12px;
    margin-bottom:20px;
    font-size:14px;
    text-align:center;
}

.alert.success{
    background:rgba(0,255,120,0.15);
    border:1px solid rgba(0,255,120,0.3);
    color:#fff;
}

.alert.error{
    background:rgba(255,0,0,0.15);
    border:1px solid rgba(255,0,0,0.3);
    color:#fff;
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
    font-size:18px;
    color:white;
}

.btn-register{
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

.btn-register:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(0,114,255,0.4);
}

.footer{
    margin-top:20px;
    text-align:center;
    color:#eee;
    font-size:14px;
}

.footer a{
    color:white;
    text-decoration:none;
    font-weight:600;
}

.footer a:hover{
    text-decoration:underline;
}

@media(max-width:450px){

    .register-box{
        width:90%;
        padding:30px;
    }

}

</style>

</head>
<body>

<div class="register-box">

    <div class="logo">
        <i class="fa-solid fa-user-plus"></i>
        <h2>Create Account</h2>
        <p>Silahkan daftar untuk membuat akun</p>
    </div>

    <?php if($pesan != ""){ ?>

        <div class="alert <?= $status; ?>">
            <?= $pesan; ?>
        </div>

    <?php } ?>

    <form method="POST">

        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text"
            name="nama"
            placeholder="Masukkan Nama Lengkap"
            required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-at"></i>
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
        name="daftar"
        class="btn-register">

            <i class="fa-solid fa-user-check"></i>
            Daftar Sekarang

        </button>

    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="login.php">Login Disini</a>
    </div>

</div>

</body>
</html>