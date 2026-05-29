<?php
include "../config/koneksi.php";

$id = $_GET['id'] ?? '';

if($id == ''){
    die("ID kosong");
}

$id = mysqli_real_escape_string($conn, $id);

// HEADER - Pastikan status_ppn ikut terambil
$q = mysqli_query($conn,"
    SELECT p.*, s.perusahaan
    FROM penawaran p
    LEFT JOIN supplier s ON p.id_supplier = s.id_supplier
    WHERE p.id_penawaran='$id'
");

$data = mysqli_fetch_array($q);

if(!$data){
    die("Data tidak ditemukan");
}

// DETAIL
$detail = mysqli_query($conn,"
    SELECT * FROM detail_penawaran
    WHERE id_penawaran='$id'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Purchase Order - <?php echo $data['nomor_penawaran']; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 100%;
            margin: auto;
        }

        /* Kop Surat Styling */
        .kop-surat {
            display: table;
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-logo {
            display: table-cell;
            vertical-align: middle;
            width: 100px;
        }

        .kop-text {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }

        .kop-text h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .kop-text h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .kop-text p { margin: 2px 0; font-size: 11px; }

        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0;
            text-decoration: underline;
            letter-spacing: 1px;
        }

        .info-section {
            width: 100%;
            margin-bottom: 20px;
        }

        .table-info {
            width: 100%;
            border-collapse: collapse;
        }

        .table-info td {
            padding: 3px 0;
            vertical-align: top;
        }

        /* Table Barang */
        .table-barang {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table-barang th {
            background-color: #28a745 !important; 
            color: #fff !important;
            -webkit-print-color-adjust: exact;
            padding: 10px;
            border: 1px solid #000;
            text-transform: uppercase;
            font-size: 11px;
        }

        .table-barang td {
            padding: 8px;
            border: 1px solid #000;
        }

        .footer-table td {
            padding: 5px 8px;
            border: 1px solid #000;
        }

        .grand-total-row {
            font-size: 13px;
            font-weight: bold;
            background: #eee !important;
            -webkit-print-color-adjust: exact;
            text-align: left;
        }

        .keterangan {
            margin-top: 30px;
            clear: both;
            border: 1px dashed #ccc;
            padding: 10px;
            font-size: 11px;
            width: 60%;
        }

        /* Tanda Tangan */
        .ttd-container {
            margin-top: 50px;
            width: 100%;
            display: table;
        }

        .ttd-box {
            display: table-cell;
            width: 50%;
            text-align: center;
        }

        .signature-space {
            height: 80px;
        }

        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>

<body onload="window.print()">

<div class="container">
    <!-- KOP SURAT -->
    <div class="kop-surat">
        <div class="kop-logo">
            <img src="logo2.png" width="90">
        </div>
        <div class="kop-text">
            <h2>Badan Usaha Milik Daerah</h2>
            <h1>Perumda Air Minum Waemami</h1>
            <p>Jl. Pattimura Desa Puncak Indah Kecamatan Malili, Kabupaten Luwu Timur</p>
            <p>Email: pdamlutim@yahoo.co.id | Telp: 0811 4065 771</p>
        </div>
        <div class="kop-logo" style="text-align: right;">
            <img src="logo.png" width="80">
        </div>
    </div>

    <div class="title">PURCHASE ORDER</div>

    <!-- INFO PO & SUPPLIER -->
    <div class="info-section">
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;">
                    <table class="table-info">
                        <tr><td width="80"><b>No. PO</b></td><td width="10">:</td><td><?php echo $data['nomor_penawaran']; ?></td></tr>
                        <tr><td><b>Tanggal</b></td><td>:</td><td><?php echo date('d/m/Y', strtotime($data['tanggal'])); ?></td></tr>
                    </table>
                </td>
                <td style="width: 50%;">
                    <table class="table-info">
                        <tr><td width="80"><b>Supplier</b></td><td width="10">:</td><td><b><?php echo $data['perusahaan']; ?></b></td></tr>
                        <tr><td><b>Alamat</b></td><td>:</td><td><?php echo $data['alamat']; ?></td></tr>
                        <tr><td><b>Email</b></td><td>:</td><td><?php echo $data['email']; ?></td></tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- TABLE BARANG -->
    <table class="table-barang">
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Deskripsi Barang</th>
                <th width="80">Satuan</th>
                <th width="60">Qty</th>
                <th width="120">Harga Satuan</th>
                <th width="120">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_sebelum_ppn = 0;
            while($d = mysqli_fetch_array($detail)){
                $subtotal_item = $d['qty'] * $d['harga'];
                $total_sebelum_ppn += $subtotal_item;
            ?>
            <tr>
                <td align="center"><?php echo $no++; ?></td>
                <td><?php echo $d['nama_barang']; ?></td>
                <td align="center"><?php echo $d['satuan']; ?></td>
                <td align="center"><?php echo $d['qty']; ?></td>
                <td align="left">Rp <?php echo number_format($d['harga'], 0, ',', '.'); ?></td>
                <td align="left">Rp <?php echo number_format($subtotal_item, 0, ',', '.'); ?></td>
            </tr>
            <?php } ?>
        </tbody>
        
        <!-- FOOTER TABLE UNTUK TOTAL & PPN -->
        <tbody class="footer-table">
            <?php 
            $nilai_ppn = 0;
            $grand_total = $total_sebelum_ppn;

            // Jika status_ppn aktif (1)
            if($data['status_ppn'] == 1){
                $nilai_ppn = $total_sebelum_ppn * 0.11; // 11%
                $grand_total = $total_sebelum_ppn + $nilai_ppn;
            ?>
                <tr>
                    <td colspan="5" align="right"><b>TOTAL (Sebelum PPN)</b></td>
                    <td align="left">Rp <?php echo number_format($total_sebelum_ppn, 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <td colspan="5" align="right"><b>PPN (11%)</b></td>
                    <td align="left">Rp <?php echo number_format($nilai_ppn, 0, ',', '.'); ?></td>
                </tr>
            <?php } ?>
            
            <tr class="grand-total-row">
                <td colspan="5" align="right">TOTAL AKHIR</td>
                <td align="left">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>

    <!-- KETERANGAN -->
    <div class="keterangan">
        <b>Keterangan/Catatan:</b><br>
        <?php echo nl2br($data['keterangan'] ?: '-'); ?>
    </div>

    <!-- TANDA TANGAN -->
    <div class="ttd-container">
        <div class="ttd-box">
            Disetujui Oleh,<br>
            Senior Manager Umum dan Keuangan
            <div class="signature-space"></div>
            <b>( TAMSIR TAKDIR.,S.Kom  )</b>
        </div>

        <div class="ttd-box">
            Dibuat Oleh,<br>
             Asisten Manager Pengadaan dan Aset
            <div class="signature-space"></div>
            <b>( ASWAR ARIEF )</b>
        </div>
    </div>

</div>

</body>
</html>