<?php
session_start();

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<style>
body{
    font-family:Arial;
    background:#f1f5f9;
    padding:40px;
}

.card{
    background:white;
    padding:30px;
    border-radius:15px;
    max-width:500px;
    margin:auto;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    text-align:center;
}

h2{
    color:#2563eb;
}

.badge{
    padding:6px 12px;
    background:#e0f2fe;
    color:#0369a1;
    border-radius:20px;
    display:inline-block;
    margin-top:10px;
}
</style>

</head>
<body>

<div class="card">

    <h2>Selamat Datang, <?= $nama; ?></h2>

    <p>Anda login sebagai:</p>

    <div class="badge">
        <?= strtoupper($role); ?>
    </div>

    <br><br>

    <p>
        Anda tidak memiliki akses untuk approval user.
    </p>

    <a href="logout.php">Logout</a>

</div>

</body>
</html>