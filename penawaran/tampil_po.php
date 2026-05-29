<?php
include "../config/koneksi.php";

/* 
|--------------------------------------------------------------------------
| 1. VALIDASI & AMBIL DATA ID
|--------------------------------------------------------------------------
*/
$id = $_GET['id'] ?? '';

if($id == ''){
    die("ID tidak ditemukan. Silakan kembali ke halaman sebelumnya.");
}

$id = mysqli_real_escape_string($conn, $id);

/* 
|--------------------------------------------------------------------------
| 2. QUERY DATA HEADER (Termasuk status_ppn)
|--------------------------------------------------------------------------
*/
$q = mysqli_query($conn, "
    SELECT p.*, s.perusahaan, s.alamat, s.email, s.telepon
    FROM penawaran p
    LEFT JOIN supplier s ON p.id_supplier = s.id_supplier
    WHERE p.id_penawaran = '$id'
");

$data = mysqli_fetch_array($q);

if(!$data){
    die("Data Purchase Order tidak ditemukan di database.");
}

/* 
|--------------------------------------------------------------------------
| 3. QUERY DETAIL BARANG & HITUNG TOTAL DINAMIS
|--------------------------------------------------------------------------
*/
$detail_query = mysqli_query($conn, "SELECT * FROM detail_penawaran WHERE id_penawaran = '$id'");

// Hitung Subtotal
$query_total = mysqli_query($conn, "SELECT SUM(qty * harga) as total_bersih FROM detail_penawaran WHERE id_penawaran = '$id'");
$result_total = mysqli_fetch_assoc($query_total);

$subtotal = $result_total['total_bersih'] ?? 0;

// LOGIKA PPN DINAMIS
// Jika status_ppn di database bernilai 1, maka hitung 11%, jika 0 maka 0.
$is_ppn  = ($data['status_ppn'] == 1);
$ppn     = $is_ppn ? ($subtotal * 0.11) : 0; 
$grand_total = $subtotal + $ppn;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PO - <?= $data['nomor_penawaran']; ?></title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { background:#eef2f7; padding:30px; color: #334155; }
        .container { max-width:1100px; margin:auto; }
        .card { background:white; border-radius:24px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.05); }

        /* Header */
        .top-header { background: linear-gradient(135deg,#2563eb,#1d4ed8); color:white; padding:40px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:20px; }
        .title h1 { font-size:30px; letter-spacing: -1px; }
        .po-badge { background:rgba(255,255,255,0.2); padding:10px 20px; border-radius:12px; font-weight:600; border: 1px solid rgba(255,255,255,0.3); }

        /* Info Cards */
        .info-wrapper { padding:30px; display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:25px; }
        .info-card { background:#f8fafc; border-radius:20px; padding:25px; border:1px solid #e2e8f0; }
        .info-card h3 { font-size:14px; text-transform: uppercase; color:#64748b; margin-bottom:15px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; display: flex; align-items: center; gap: 8px; }
        .info-item { margin-bottom:12px; }
        .info-item span { display:block; font-size:12px; color:#94a3b8; }
        .info-item strong { font-size:14px; color:#0f172a; }

        /* Table Section */
        .table-box { padding: 0 30px 30px; }
        .table-responsive { border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; }
        table { width:100%; border-collapse:collapse; }
        table th { background:#f8fafc; color:#64748b; padding:16px; text-align:left; font-size:13px; font-weight: 600; }
        table td { padding:16px; border-top:1px solid #e2e8f0; font-size:14px; }
        .qty-tag { background:#dbeafe; color:#1d4ed8; padding:4px 10px; border-radius:8px; font-weight:600; font-size:12px; }
        
        /* Summary Box */
        .summary-wrapper { display: flex; justify-content: flex-end; padding: 20px 0; }
        .summary-box { width: 350px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 16px; padding: 20px; }
        .summary-line { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .summary-total { margin-top: 10px; padding-top: 10px; border-top: 1px dashed #bbf7d0; font-weight: 700; color: #166534; font-size: 18px; }

        /* Footer & Buttons */
        .note-box { margin:0 30px 30px; padding:20px; background:#f8fafc; border-radius:16px; border-left: 4px solid #2563eb; }
        .btn-group { padding:0 30px 40px; display:flex; gap:15px; }
        .btn { text-decoration:none; padding:12px 24px; border-radius:12px; color:white; font-size:14px; font-weight:500; display:flex; align-items:center; gap:8px; transition: 0.2s; }
        .btn:hover { transform: translateY(-2px); opacity: 0.9; }
        .btn-print { background: #10b981; }
        .btn-pdf { background: #ef4444; }
        .btn-back { background: #64748b; }

        @media (max-width: 600px) {
            .btn-group { flex-direction: column; }
            .summary-box { width: 100%; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        
        <!-- HEADER -->
        <div class="top-header">
            <div class="title">
                <h1><i class="fa-solid fa-file-contract"></i> Purchase Order</h1>
                <p>Status: <span style="color: #4ade80;">Terverifikasi</span></p>
            </div>
            <div class="po-badge">
                NO: <?= $data['nomor_penawaran'] ?? '-'; ?>
            </div>
        </div>

        <!-- INFO SECTION -->
        <div class="info-wrapper">
            <div class="info-card">
                <h3><i class="fa-solid fa-building"></i> Dari Supplier</h3>
                <div class="info-item"><span>Nama Perusahaan</span><strong><?= $data['perusahaan'] ?? '-'; ?></strong></div>
                <div class="info-item"><span>Alamat</span><strong><?= $data['alamat'] ?? '-'; ?></strong></div>
                <div class="info-item"><span>Email</span><strong><?= $data['email'] ?? '-'; ?></strong></div>
            </div>
            
            <div class="info-card">
                <h3><i class="fa-solid fa-calendar-day"></i> Detail Pengiriman</h3>
                <div class="info-item"><span>Tanggal Transaksi</span><strong><?= date('d F Y', strtotime($data['tanggal'])); ?></strong></div>
                <div class="info-item"><span>ID Penawaran</span><strong>#<?= $id; ?></strong></div>
                <div class="info-item"><span>Metode</span><strong>Standar Pengadaan</strong></div>
            </div>
        </div>

        <!-- TABLE SECTION -->
        <div class="table-box">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA BARANG</th>
                            <th style="text-align: center;">QTY</th>
                            <th>HARGA SATUAN</th>
                            <th style="text-align: right;">TOTAL</th>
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
                            <td><strong><?= $row['nama_barang']; ?></strong><br><small style="color:#94a3b8;"><?= $row['satuan']; ?></small></td>
                            <td style="text-align: center;"><span class="qty-tag"><?= $row['qty']; ?></span></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td style="text-align: right; font-weight:600;">Rp <?= number_format($line_total, 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- PERHITUNGAN OTOMATIS -->
        <!-- PERHITUNGAN DINAMIS -->
<div class="summary-wrapper">
    <div class="summary-box">
        <div class="summary-line">
            <span>Subtotal Barang</span>
            <span>Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
        </div>
        
        <div class="summary-line" style="<?= !$is_ppn ? 'color: #94a3b8; text-decoration: line-through;' : ''; ?>">
            <span>PPN (11%)</span>
            <span><?= $is_ppn ? 'Rp ' . number_format($ppn, 0, ',', '.') : 'Tanpa PPN'; ?></span>
        </div>

        <div class="summary-line summary-total">
            <span>Grand Total</span>
            <span>Rp <?= number_format($grand_total, 0, ',', '.'); ?></span>
        </div>
        
        <?php if($is_ppn): ?>
            <small style="color: #166534; font-size: 11px; display: block; text-align: right;">* Harga sudah termasuk pajak</small>
        <?php endif; ?>
    </div>
</div>

        <!-- KETERANGAN -->
        <div class="note-box">
            <h3 style="font-size: 14px; margin-bottom: 5px;"><i class="fa-solid fa-circle-info"></i> Catatan/Keterangan:</h3>
            <p style="font-size: 13px; color: #64748b;"><?= nl2br(htmlspecialchars($data['keterangan'] ?? '-')); ?></p>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="btn-group">
            <a href="cetak_po.php?id=<?= $id; ?>" target="_blank" class="btn btn-print">
                <i class="fa-solid fa-print"></i> Cetak Dokumen
            </a>
            <a href="pdf_po.php?id=<?= $id; ?>" target="_blank" class="btn btn-pdf">
                <i class="fa-solid fa-file-pdf"></i> Ekspor ke PDF
            </a>
            <a href="po.php" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

</body>
</html>