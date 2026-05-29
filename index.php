


<?php
session_start();
include 'config/koneksi.php';

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];

$total_po = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) as jml FROM po")
)['jml'];

$pending = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as jml 
FROM po 
WHERE status='pending'
")
)['jml'];

$total_supplier = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as jml 
FROM supplier
")
)['jml'];

$total_barang = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as jml 
FROM barang
")
)['jml'];

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f7fb;
}

/* ======================
SIDEBAR
====================== */

.container{
    display:flex;
    min-height:100vh;
}

.sidebar{
    width:270px;
    background:linear-gradient(180deg,#0f172a,#1e293b);
    color:white;
    padding:25px 20px;
    position:fixed;
    height:100%;
    overflow:auto;
}

.logo{
    text-align:center;
    margin-bottom:40px;
}

.logo img{
    width:80px;
    margin-bottom:10px;
}

.logo h2{
    font-size:20px;
    line-height:30px;
}

.menu{
    list-style:none;
}

.menu li{
    margin-bottom:12px;
}

.menu li a{
    text-decoration:none;
    color:white;
    display:flex;
    align-items:center;
    gap:15px;
    padding:14px 18px;
    border-radius:14px;
    transition:0.3s;
    font-size:15px;
}

.menu li a:hover,
.menu li a.active{
    background:rgba(255,255,255,0.12);
    transform:translateX(5px);
}

.menu li a i{
    width:20px;
    text-align:center;
}

/* ======================
MAIN
====================== */

.main{
    margin-left:270px;
    flex:1;
    padding:30px;
}

/* HEADER */

.header{
    background:white;
    padding:25px;
    border-radius:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
    margin-bottom:30px;
    flex-wrap:wrap;
    gap:20px;
}

.header h1{
    font-size:28px;
    color:#0f172a;
}

.header p{
    color:#64748b;
    margin-top:5px;
}

.profile{
    display:flex;
    align-items:center;
    gap:15px;
}

.avatar{
    width:50px;
    height:50px;
    background:linear-gradient(135deg,#3b82f6,#06b6d4);
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    font-size:20px;
}

/* ======================
CARDS
====================== */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    margin-bottom:30px;
}

.card{
    padding:25px;
    border-radius:22px;
    color:white;
    position:relative;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card i{
    font-size:45px;
    opacity:0.2;
    position:absolute;
    right:20px;
    bottom:20px;
}

.card h3{
    font-size:17px;
    margin-bottom:10px;
}

.card h1{
    font-size:38px;
}

.card p{
    margin-top:10px;
    font-size:14px;
}

.blue{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.green{
    background:linear-gradient(135deg,#10b981,#059669);
}

.orange{
    background:linear-gradient(135deg,#f59e0b,#d97706);
}

.red{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

/* ======================
MENU CEPAT
====================== */

.section-title{
    margin-bottom:20px;
    color:#0f172a;
}

.quick-menu{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.quick-card{
    background:white;
    padding:25px;
    border-radius:20px;
    text-decoration:none;
    color:#0f172a;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
    transition:0.3s;
}

.quick-card:hover{
    transform:translateY(-5px);
}

.quick-card i{
    font-size:35px;
    margin-bottom:15px;
    color:#2563eb;
}

.quick-card h4{
    margin-bottom:10px;
}

.quick-card p{
    color:#64748b;
    font-size:14px;
}

/* ======================
RESPONSIVE
====================== */

@media(max-width:900px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .main{
        margin-left:0;
    }

    .container{
        flex-direction:column;
    }

}

</style>

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">

            <img src="img/logo.png">

            <h2>
                PENGADAAN<br>
                BARANG & ASET
            </h2>

        </div>

        <ul class="menu">

            <li>
                <a href="index.php" class="active">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="supplier/supplier.php">
                    <i class="fa-solid fa-users"></i>
                    Data Supplier
                </a>
            </li>

            <li>
                <a href="barang/barang.php">
                    <i class="fa-solid fa-box"></i>
                    Data Barang
                </a>
            </li>

            <li>
                <a href="penawaran/po.php">
                    <i class="fa-solid fa-file-circle-plus"></i>
                    Buat PO
                </a>
            </li>

            <li>
                <a href="harga/harga.php">
                    <i class="fa-solid fa-tags"></i>
                    Update Harga
                </a>
            </li>

            <li>
                <a href="admin/pending_user.php">
                    <i class="fa-solid fa-user-check"></i>
                    Approval User
                </a>
            </li>

            <li>
                <a href="login.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- HEADER -->
        <div class="header">

            <div>
                <h1>Dashboard</h1>
                <p>
                    Selamat datang kembali,
                    <strong><?= $nama; ?></strong>
                </p>
            </div>

            <div class="profile">

                <div class="avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

            </div>

        </div>

        <!-- CARDS -->
        <div class="cards">

            <div class="card blue">

                <h3>Total PO</h3>

                <h1><?= $total_po; ?></h1>

                <p>Total seluruh Purchase Order</p>

                <i class="fa-solid fa-file-invoice"></i>

            </div>

            <div class="card orange">

                <h3>PO Pending</h3>

                <h1><?= $pending; ?></h1>

                <p>PO yang belum diproses</p>

                <i class="fa-solid fa-clock"></i>

            </div>

            <div class="card green">

                <h3>Total Supplier</h3>

                <h1><?= $total_supplier; ?></h1>

                <p>Supplier yang terdaftar</p>

                <i class="fa-solid fa-users"></i>

            </div>

            <div class="card red">

                <h3>Total Barang</h3>

                <h1><?= $total_barang; ?></h1>

                <p>Data barang tersedia</p>

                <i class="fa-solid fa-boxes-stacked"></i>

            </div>

        </div>

        <!-- MENU CEPAT -->
        <h2 class="section-title">
            Menu Cepat
        </h2>

        <div class="quick-menu">

            <a href="supplier/supplier.php" class="quick-card">

                <i class="fa-solid fa-users"></i>

                <h4>Supplier</h4>

                <p>Kelola data supplier perusahaan</p>

            </a>

            <a href="barang/barang.php" class="quick-card">

                <i class="fa-solid fa-box"></i>

                <h4>Barang</h4>

                <p>Kelola data barang dan stok</p>

            </a>

            <a href="penawaran/po.php" class="quick-card">

                <i class="fa-solid fa-cart-shopping"></i>

                <h4>Purchase Order</h4>

                <p>Buat dan kelola data PO</p>

            </a>

            <a href="harga/harga.php" class="quick-card">

                <i class="fa-solid fa-tags"></i>

                <h4>Harga Barang</h4>

                <p>Update harga barang terbaru</p>

            </a>

        </div>

    </div>

</div>

</body>
</html>