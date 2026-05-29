<?php
include "../config/koneksi.php";

// Pagination & Search
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// Logika Pencarian
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$where_clause = "";

if ($keyword != '') {
    // Mencari berdasarkan nomor PO atau nama perusahaan supplier
    $where_clause = "WHERE p.nomor_penawaran LIKE '%$keyword%' OR s.perusahaan LIKE '%$keyword%'";
}

// Total data (Disesuaikan dengan pencarian)
$query_total = mysqli_query($conn, "
    SELECT COUNT(*) as total 
    FROM penawaran p
    LEFT JOIN supplier s ON p.id_supplier = s.id_supplier
    $where_clause
");
$total = mysqli_fetch_assoc($query_total)['total'];
$total_pages = ceil($total / $limit);

// Data PO (Menambahkan status_ppn ke dalam SELECT)
$data = mysqli_query($conn, "
    SELECT 
        p.id_penawaran,
        p.nomor_penawaran,
        p.status_ppn,
        s.perusahaan
    FROM penawaran p
    LEFT JOIN supplier s ON p.id_supplier = s.id_supplier
    $where_clause
    GROUP BY p.id_penawaran
    ORDER BY p.id_penawaran DESC
    LIMIT $start, $limit
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <style>
        *{ margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body{ background:#eef2f7; }
        .container{ display:flex; min-height:100vh; }
        .sidebar{ width:270px; background:linear-gradient(180deg,#0f172a,#1e293b); color:white; padding:25px 20px; position:fixed; height:100%; overflow:auto; }
        .logo{ text-align:center; margin-bottom:40px; }
        .logo img{ width:80px; margin-bottom:10px; }
        .logo h2{ font-size:20px; line-height:30px; }
        .menu{ list-style:none; }
        .menu li{ margin-bottom:12px; }
        .menu li a{ text-decoration:none; color:white; display:flex; align-items:center; gap:15px; padding:14px 18px; border-radius:14px; transition:0.3s; }
        .menu li a:hover, .menu li a.active{ background:rgba(255,255,255,0.12); transform:translateX(5px); }
        .main{ margin-left:270px; flex:1; padding:30px; }
        .header{ background:white; border-radius:24px; padding:28px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:20px; margin-bottom:25px; box-shadow:0 10px 25px rgba(0,0,0,0.05); }
        .header h1{ font-size:30px; color:#0f172a; margin-bottom:5px; }
        .header p{ color:#64748b; font-size:14px; }
        .btn-tambah{ text-decoration:none; background:linear-gradient(135deg,#2563eb,#3b82f6); color:white; padding:14px 22px; border-radius:16px; display:flex; align-items:center; gap:10px; font-weight:500; transition:0.3s; box-shadow:0 10px 20px rgba(37,99,235,0.2); }
        .btn-tambah:hover{ transform:translateY(-3px); }
        .card{ background:white; border-radius:24px; padding:25px; box-shadow:0 10px 25px rgba(0,0,0,0.05); }
        .table-responsive{ overflow-x:auto; }
        table{ width:100%; border-collapse:collapse; }
        table th{ background:#f8fafc; padding:18px; text-align:left; color:#0f172a; font-size:14px; border-bottom:1px solid #e2e8f0; }
        table td{ padding:18px; border-bottom:1px solid #f1f5f9; color:#334155; font-size:14px; }
        table tr:hover{ background:#f8fafc; }
        .badge{ padding:8px 14px; border-radius:30px; font-size:11px; font-weight:600; text-transform: uppercase; }
        .badge-ppn { background:#dcfce7; color:#15803d; } /* Hijau untuk PPN */
        .badge-no-ppn { background:#f1f5f9; color:#475569; } /* Abu-abu untuk Tanpa PPN */
        .po-number{ font-weight:600; color:#2563eb; font-size:15px; }
        .aksi{ display:flex; gap:10px; }
        .btn{ padding:10px 14px; border-radius:12px; text-decoration:none; color:white; font-size:13px; font-weight:500; display:flex; align-items:center; gap:8px; transition:0.3s; }
        .btn:hover{ transform:translateY(-2px); }
        .lihat{ background:linear-gradient(135deg,#10b981,#059669); }
        .hapus{ background:linear-gradient(135deg,#ef4444,#dc2626); }
        .pagination{ margin-top:25px; display:flex; gap:10px; flex-wrap:wrap; }
        .pagination a{ text-decoration:none; padding:10px 16px; background:white; border-radius:12px; color:#0f172a; box-shadow:0 5px 15px rgba(0,0,0,0.05); transition:0.3s; }
        .pagination a:hover, .pagination a.active{ background:#2563eb; color:white; }
        .search-wrapper { background: white; padding: 15px 25px; border-radius: 20px; margin-bottom: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 15px; }
        .search-input-group { position: relative; flex: 1; }
        .search-input-group input { width: 100%; padding: 12px 15px 12px 45px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; transition: 0.3s; }
        .search-input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .btn-cari { background: #0f172a; color: white; border: none; padding: 12px 25px; border-radius: 12px; cursor: pointer; font-weight: 500; }
        .btn-reset { background: #f1f5f9; color: #64748b; text-decoration: none; padding: 12px 20px; border-radius: 12px; font-size: 14px; }
        @media(max-width:900px){ .sidebar{ width:100%; position:relative; height:auto; } .main{ margin-left:0; } .container{ flex-direction:column; } }
    </style>
</head>
<body>

<div class="container">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">
            <img src="../img/logo.png">
            <h2>PENGADAAN<br>BARANG & ASET</h2>
        </div>
        <ul class="menu">
            <li><a href="../index.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
            <li><a href="../supplier/supplier.php"><i class="fa-solid fa-users"></i> Data Supplier</a></li>
            <li><a href="../barang/barang.php"><i class="fa-solid fa-box"></i> Data Barang</a></li>
            <li><a href="#" class="active"><i class="fa-solid fa-file-invoice"></i> Buat PO</a></li>
            <li><a href="../harga/harga.php"><i class="fa-solid fa-tags"></i> Update Harga</a></li>
            <li><a href="../admin/pending_user.php"><i class="fa-solid fa-user-check"></i> Approval User</a></li>
            <li><a href="../login.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="main">
        <!-- HEADER -->
        <div class="header">
            <div>
                <h1><i class="fa-solid fa-file-invoice"></i> Purchase Order</h1>
                <p>Kelola seluruh data Purchase Order perusahaan</p>
            </div>
            <a href="penawaran.php" class="btn-tambah">
                <i class="fa-solid fa-plus"></i> Tambah PO
            </a>
        </div>

        <!-- SEARCH FORM -->
        <form action="" method="GET">
            <div class="search-wrapper">
                <div class="search-input-group">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="cari" placeholder="Cari nomor PO atau nama supplier..." value="<?= htmlspecialchars($keyword); ?>">
                </div>
                <button type="submit" class="btn-cari">Cari</button>
                <?php if($keyword != ''): ?>
                    <a href="po.php" class="btn-reset">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- TABLE -->
        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor PO</th>
                            <th>Supplier</th>
                            <th>Pajak (PPN)</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = $start + 1;
                        while($d = mysqli_fetch_array($data)){
                            // Logika Warna Badge PPN
                            $is_ppn = ($d['status_ppn'] == 1);
                            $ppn_label = $is_ppn ? "PPN 11%" : "Non PPN";
                            $ppn_class = $is_ppn ? "badge-ppn" : "badge-no-ppn";
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <div class="po-number"><?= $d['nomor_penawaran']; ?></div>
                            </td>
                            <td><?= $d['perusahaan'] ?? '-'; ?></td>
                            <td>
                                <span class="badge <?= $ppn_class; ?>">
                                    <?= $ppn_label; ?>
                                </span>
                            </td>
                            <td>
                                <div class="aksi">
                                    <a href="tampil_po.php?id=<?= $d['id_penawaran']; ?>" class="btn lihat">
                                        <i class="fa-solid fa-eye"></i> Lihat
                                    </a>
                                    <a href="hapus_penawaran.php?id=<?= $d['id_penawaran']; ?>" 
                                       onclick="return confirm('Yakin ingin menghapus data ini?')" 
                                       class="btn hapus">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="pagination">
                <?php 
                $cari_param = ($keyword != '') ? "&cari=$keyword" : "";
                if($page > 1){ ?>
                    <a href="?page=<?= $page-1 . $cari_param; ?>"><i class="fa-solid fa-angle-left"></i></a>
                <?php } ?>

                <?php for($i=1; $i<=$total_pages; $i++){ ?>
                    <a href="?page=<?= $i . $cari_param; ?>" class="<?= ($i == $page) ? 'active' : ''; ?>"><?= $i; ?></a>
                <?php } ?>

                <?php if($page < $total_pages){ ?>
                    <a href="?page=<?= $page+1 . $cari_param; ?>"><i class="fa-solid fa-angle-right"></i></a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>