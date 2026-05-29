<?php
include "../config/koneksi.php";

/* 
|--------------------------------------------------------------------------
| 1. AMBIL & VALIDASI ID
|--------------------------------------------------------------------------
*/
$id = $_GET['id'] ?? '';
if($id == ''){
    die("ID tidak ditemukan.");
}
$id = mysqli_real_escape_string($conn, $id);

/* 
|--------------------------------------------------------------------------
| 2. QUERY DATA HEADER (Penawaran & Supplier)
|--------------------------------------------------------------------------
*/
$q = mysqli_query($conn, "
    SELECT p.*, s.perusahaan, s.alamat, s.email 
    FROM penawaran p
    LEFT JOIN supplier s ON p.id_supplier = s.id_supplier
    WHERE p.id_penawaran = '$id'
");
$data = mysqli_fetch_array($q);

if(!$data){
    die("Data Purchase Order tidak ditemukan.");
}

/* 
|--------------------------------------------------------------------------
| 3. LOGIKA PERHITUNGAN OTOMATIS
|--------------------------------------------------------------------------
*/
// Hitung Subtotal dari tabel detail
$query_total = mysqli_query($conn, "SELECT SUM(qty * harga) as total_bersih FROM detail_penawaran WHERE id_penawaran = '$id'");
$result_total = mysqli_fetch_assoc($query_total);
$subtotal = $result_total['total_bersih'] ?? 0;

// AMBIL STATUS PPN DARI DATABASE
$status_ppn = $data['status_ppn']; // Isinya 'Ya' atau 'Tidak'

if ($status_ppn == 'Ya') {
    $ppn = $subtotal * 0.11; // Hitung 11%
} else {
    $ppn = 0; // Tidak ada pajak
}

$grand_total = $subtotal + $ppn;

// Ambil data detail barang untuk tabel
$detail_query = mysqli_query($conn, "SELECT * FROM detail_penawaran WHERE id_penawaran = '$id'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PO - <?= $data['nomor_penawaran']; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { background:#eef2f7; padding:30px; color: #334155; }
        .container { max-width:1100px; margin:auto; }
        .card { background:white; border-radius:24px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.05); }

        /* Top Header */
        .top-header { background: linear-gradient(135deg,#2563eb,#1d4ed8); color:white; padding:40px; display:flex; justify-content:space-between; align-items:center; }
        .title h1 { font-size:28px; letter-spacing: -1px; }
        .status-badge { background:rgba(255,255,255,0.2); padding:8px 15px; border-radius:10px; font-size:13px; border: 1px solid rgba(255,255,255,0.3); }

        /* Info Section */
        .info-wrapper { padding:30px; display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:25px; }
        .info-card { background:#f8fafc; border-radius:20px; padding:25px; border:1px solid #e2e8f0; }
        .info-card h3 { font-size:14px; text-transform: uppercase; color:#64748b; margin-bottom:15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; }
        .info-item { margin-bottom:12px; }
        .info-item span { display:block; font-size:12px; color:#94a3b8; }
        .info-item strong { font-size:14px; color:#0f172a; }

        /* Table */
        .table-box { padding: 0 30px 30px; }
        .table-responsive { border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; }
        table { width:100%; border-collapse:collapse; }
        table th { background:#f8fafc; color:#64748b; padding:15px; text-align:left; font-size:13px; }
        table td { padding:15px; border-top:1px solid #e2e8f0; font-size:14px; }

        /* Summary Perhitungan */
        .summary-wrapper { display: flex; justify-content: flex-end; padding: 25px 0; }
        .summary-box { width: 350px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 16px; padding: 20px; }
        .summary-line { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .summary-total { margin-top: 10px; padding-top: 10px; border-top: 1px dashed #bbf7d0; font-weight: 700; color: #166534; font-size: 18px; }

        /* Footer */
        .note-box { margin:0 30px 30px; padding:20px; background:#f8fafc; border-radius:16px; border-left: 4px solid #2563eb; }
        .btn-group { padding:0 30px 40px; display:flex; gap:15px; }
        .btn { text-decoration:none; padding:12px 25px; border-radius:12px; color:white; font-size:14px; font-weight:500; display:flex; align-items:center; gap:8px; transition: 0.2s; }
        .btn-print { background: #10b981; }
        .btn-back { background: #64748b; }
        
        @media print {
            .btn-group, .btn-back { display: none; }
            body { padding: 0; background: white; }
            .card { box-shadow: none; border: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        
        <!-- HEADER -->
        <div class="top-header">
            <div class="title">
                <h1><i class="fa-solid fa-file-invoice"></i> Purchase Order</h1>
                <p>Nomor: <?= $data['nomor_penawaran']; ?></p>
            </div>
            <div class="status-badge">
                Status Pajak: <strong><?= ($status_ppn == 'Ya') ? 'PPN 11%' : 'Tanpa PPN'; ?></strong>
            </div>
        </div>

        <!-- INFO -->
        <div class="info-wrapper">
            <div class="info-card">
                <h3><i class="fa-solid fa-truck-field"></i> Informasi Supplier</h3>
                <div class="info-item"><span>Nama Perusahaan</span><strong><?= $data['perusahaan']; ?></strong></div>
                <div class="info-item"><span>Alamat</span><strong><?= $data['alamat'] ?? '-'; ?></strong></div>
                <div class="info-item"><span>Email</span><strong><?= $data['email'] ?? '-'; ?></strong></div>
            </div>
            
            <div class="info-card">
                <h3><i class="fa-solid fa-calendar-check"></i> Detail Dokumen</h3>
                <div class="info-item"><span>Tanggal PO</span><strong><?= date('d F Y', strtotime($data['tanggal'])); ?></strong></div>
                <div class="info-item"><span>ID Transaksi</span><strong>#PO-<?= $id; ?></strong></div>
                <div class="info-item"><span>Mata Uang</span><strong>IDR (Rupiah)</strong></div>
            </div>
        </div>

        <!-- TABEL BARANG -->
        <div class="table-box">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA BARANG</th>
                            <th>SATUAN</th>
                            <th style="text-align:center;">QTY</th>
                            <th>HARGA</th>
                            <th style="text-align:right;">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_array($detail_query)): 
                            $line_total = $row['qty'] * $row['harga'];
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><strong><?= $row['nama_barang']; ?></strong></td>
                            <td><?= $row['satuan']; ?></td>
                            <td style="text-align:center;"><?= $row['qty']; ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td style="text-align:right; font-weight:600;">Rp <?= number_format($line_total, 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- RINGKASAN PEMBAYARAN -->
            <div class="summary-wrapper">
                <div class="summary-box">
                    <div class="summary-line">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
                    </div>

                    <!-- LOGIKA PHP: TAMPILKAN PPN HANYA JIKA STATUSNYA 'YA' -->
                    <?php if ($status_ppn == 'Ya'): ?>
                    <div class="summary-line">
                        <span>PPN (11%)</span>
                        <span>Rp <?= number_format($ppn, 0, ',', '.'); ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="summary-line summary-total">
                        <span>Total Akhir</span>
                        <span>Rp <?= number_format($grand_total, 0, ',', '.'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CATATAN -->
        <div class="note-box">
            <h3 style="font-size: 13px; margin-bottom: 5px;">Keterangan:</h3>
            <p style="font-size: 13px; color: #64748b;"><?= nl2br(htmlspecialchars($data['keterangan'] ?? '-')); ?></p>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="btn-group">
            <a href="cetak_po.php?id=<?= $id; ?>" target="_blank" class="btn btn-print">
                <i class="fa-solid fa-print"></i> Cetak PO
            </a>
            <a href="po.php" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

    </div>
</div>

</body>
</html>