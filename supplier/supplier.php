<?php
include "../config/koneksi.php";

// Pagination
$limit = 10;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

// Total data
$total_data = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total 
FROM supplier
")
)['total'];

$total_pages = ceil($total_data / $limit);

// Data supplier
$data = mysqli_query($conn,"
SELECT * FROM supplier
ORDER BY id_supplier DESC
LIMIT $start, $limit
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Supplier</title>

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
    background:#f1f5f9;
}

/* ======================
LAYOUT
====================== */

.container{
    display:flex;
    min-height:100vh;
}

/* ======================
SIDEBAR
====================== */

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
    width:75px;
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
}

.menu li a:hover,
.menu li a.active{
    background:rgba(255,255,255,0.12);
    transform:translateX(5px);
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
    margin-bottom:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
    flex-wrap:wrap;
    gap:15px;
}

.header h1{
    color:#0f172a;
    font-size:28px;
}

.header p{
    color:#64748b;
    margin-top:5px;
}

.btn-tambah{
    text-decoration:none;
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    padding:13px 20px;
    border-radius:14px;
    font-weight:500;
    transition:0.3s;
    display:inline-flex;
    align-items:center;
    gap:10px;
}

.btn-tambah:hover{
    transform:translateY(-3px);
}

/* ======================
TABLE CARD
====================== */

.card{
    background:white;
    border-radius:22px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.table-responsive{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#f8fafc;
    color:#0f172a;
    padding:16px;
    text-align:left;
    font-size:14px;
    border-bottom:1px solid #e2e8f0;
}

table td{
    padding:16px;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
    color:#334155;
}

table tr:hover{
    background:#f8fafc;
}

/* ======================
BUTTON
====================== */

.aksi{
    display:flex;
    gap:10px;
}

.btn{
    width:38px;
    height:38px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    color:white;
    text-decoration:none;
    transition:0.3s;
}

.btn:hover{
    transform:scale(1.1);
}

.edit{
    background:linear-gradient(135deg,#10b981,#059669);
}

.hapus{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

/* ======================
PAGINATION
====================== */

.pagination{
    margin-top:25px;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.pagination a{
    text-decoration:none;
    padding:10px 16px;
    background:white;
    color:#0f172a;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
    transition:0.3s;
}

.pagination a:hover,
.pagination a.active{
    background:#2563eb;
    color:white;
}

/* ======================
BADGE
====================== */

.badge{
    background:#dbeafe;
    color:#1d4ed8;
    padding:6px 12px;
    border-radius:30px;
    font-size:12px;
    font-weight:500;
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

            <img src="../img/logo.png">

            <h2>
                PENGADAAN<br>
                BARANG & ASET
            </h2>

        </div>

        <ul class="menu">

            <li>
                <a href="../index.php">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="#" class="active">
                    <i class="fa-solid fa-users"></i>
                    Data Supplier
                </a>
            </li>

            <li>
                <a href="../barang/barang.php">
                    <i class="fa-solid fa-box"></i>
                    Data Barang
                </a>
            </li>

            <li>
                <a href="../penawaran/po.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    Buat PO
                </a>
            </li>

            <li>
                <a href="../harga/harga.php">
                    <i class="fa-solid fa-tags"></i>
                    Update Harga
                </a>
            </li>

            <li>
                <a href="../admin/pending_user.php">
                    <i class="fa-solid fa-user-check"></i>
                    Approval User
                </a>
            </li>



            <li>
                <a href="../login.php">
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

                <h1>
                    <i class="fa-solid fa-users"></i>
                    Data Supplier
                </h1>

                <p>
                    Kelola seluruh data supplier perusahaan
                </p>

            </div>

            <a href="tambah_supplier.php" class="btn-tambah">

                <i class="fa-solid fa-plus"></i>
                Tambah Supplier

            </a>

        </div>

        <!-- TABLE -->
        <div class="card">

            <div class="table-responsive">

                <table>

                    <tr>
                        <th>No</th>
                        <th>Perusahaan</th>
                        <th>Direktur</th>
                        <th>Jenis Barang</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>

                    <?php
                    $no = $start + 1;

                    while($d = mysqli_fetch_array($data)){
                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>
                            <strong>
                                <?= $d['perusahaan']; ?>
                            </strong>
                        </td>

                        <td>
                            <?= $d['nama_supplier']; ?>
                        </td>

                        <td>
                            <span class="badge">
                                <?= $d['jenis_barang']; ?>
                            </span>
                        </td>

                        <td>
                            <?= $d['email']; ?>
                        </td>

                        <td>
                            <?= $d['telepon']; ?>
                        </td>

                        <td>
                            <?= $d['alamat']; ?>
                        </td>

                        <td>

                            <div class="aksi">

                                <a href="edit_supplier.php?id=<?= $d['id_supplier']; ?>"
                                class="btn edit">

                                    <i class="fa-solid fa-pen"></i>

                                </a>

                                <a href="hapus_supplier.php?id=<?= $d['id_supplier']; ?>"
                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                class="btn hapus">

                                    <i class="fa-solid fa-trash"></i>

                                </a>

                            </div>

                        </td>

                    </tr>

                    <?php } ?>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="pagination">

                <?php if($page > 1){ ?>

                    <a href="?page=<?= $page-1; ?>">
                        <i class="fa-solid fa-angle-left"></i>
                    </a>

                <?php } ?>

                <?php for($i=1; $i<=$total_pages; $i++){ ?>

                    <a href="?page=<?= $i; ?>"
                    class="<?= ($i == $page) ? 'active' : ''; ?>">

                        <?= $i; ?>

                    </a>

                <?php } ?>

                <?php if($page < $total_pages){ ?>

                    <a href="?page=<?= $page+1; ?>">
                        <i class="fa-solid fa-angle-right"></i>
                    </a>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

</body>
</html>