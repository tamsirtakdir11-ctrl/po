<?php
include "../config/koneksi.php";
require '../dompdf/autoload.inc.php'; 

use Dompdf\Dompdf;
use Dompdf\Options;

$id = $_GET['id'] ?? '';
if($id == ''){ die("ID kosong"); }

$id = mysqli_real_escape_string($conn, $id);

// DATA HEADER (Ambil status_ppn juga)
$q = mysqli_query($conn, "
    SELECT p.*, s.perusahaan
    FROM penawaran p
    LEFT JOIN supplier s ON p.id_supplier = s.id_supplier
    WHERE p.id_penawaran='$id'
");
$data = mysqli_fetch_array($q);
if(!$data){ die("Data tidak ditemukan"); }

// DETAIL
$detail = mysqli_query($conn, "SELECT * FROM detail_penawaran WHERE id_penawaran='$id'");

// PROSES LOGO
function getBase64Image($path) {
    if (file_exists($path)) {
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
    return '';
}

$logo_kiri = getBase64Image('logo.png');
$logo_kanan = getBase64Image('logo2.png');

$html = '
<!DOCTYPE html>
<html>
<head>
<style>
    @page { margin: 20px 30px; }
    body { font-family: "Helvetica", "Arial", sans-serif; font-size: 11px; color: #333; line-height: 1.4; }
    
    .header-table { width: 100%; border-bottom: 2px solid #28a745; margin-bottom: 20px; }
    .header-text { text-align: center; }
    .header-text h1 { font-size: 16px; margin: 0; color: #1a1a1a; text-transform: uppercase; }
    .header-text p { font-size: 10px; margin: 2px 0; color: #555; }
    
    .document-title { text-align: center; margin: 15px 0; }
    .document-title h2 { font-size: 18px; font-weight: bold; margin: 0; color: #28a745; letter-spacing: 2px; }
    
    .info-container { width: 100%; margin-bottom: 20px; }
    .info-table { width: 48%; float: left; }
    .info-table td { border: none; padding: 2px 0; vertical-align: top; }
    .label { font-weight: bold; width: 80px; color: #666; }
    
    .main-table { width: 100%; border-collapse: collapse; margin-top: 10px; border: 1px solid #eee; }
    .main-table th { background-color: #28a745; color: #ffffff; padding: 10px; font-size: 10px; text-transform: uppercase; }
    .main-table td { padding: 8px 10px; border-bottom: 1px solid #eee; }
    
    .summary-box { float: right; width: 280px; margin-top: 15px; }
    .summary-table { width: 100%; border-collapse: collapse; }
    .summary-table td { padding: 5px 10px; font-size: 11px; }
    .text-right { text-align: right; }
    .grand-total-row { background: #28a745; color: white; font-weight: bold; }
    
    .note-box { margin-top: 30px; padding: 10px; background: #f4f7f4; border-left: 4px solid #28a745; clear: both; }
    .note-title { font-weight: bold; color: #28a745; margin-bottom: 5px; text-transform: uppercase; font-size: 10px; }

    .signature-container { margin-top: 50px; width: 100%; }
    .signature-box { width: 45%; float: left; text-align: center; }
    .signature-space { height: 60px; }
    .signature-name { font-weight: bold; text-decoration: underline; text-transform: uppercase; }
</style>
</head>
<body>

<table class="header-table">
    <tr>
        <td width="15%"><img src="'.$logo_kiri.'" width="80"></td>
        <td class="header-text">
            <h1>Badan Usaha Milik Daerah</h1>
            <h1>Perumda Air Minum Waemami</h1>
            <p>Jl. Pattimura Desa Puncak Indah Kecamatan Malili, Kabupaten Luwu Timur</p>
            <p>Email: pdamlutim@yahoo.co.id | Telp: 0811 4065 771</p>
        </td>
        <td width="15%" style="text-align: right;"><img src="'.$logo_kanan.'" width="70"></td>
    </tr>
</table>

<div class="document-title">
    <h2>PURCHASE ORDER</h2>
</div>

<div class="info-container">
    <table class="info-table">
        <tr><td class="label">No. PO</td><td>: '.$data['nomor_penawaran'].'</td></tr>
        <tr><td class="label">Tanggal</td><td>: '.date("d/m/Y", strtotime($data['tanggal'])).'</td></tr>
    </table>
    <table class="info-table" style="float: right;">
        <tr><td class="label">Supplier</td><td>: <b>'.$data['perusahaan'].'</b></td></tr>
        <tr><td class="label">Alamat</td><td>: '.$data['alamat'].'</td></tr>
        <tr><td class="label">Telepon</td><td>: '.$data['telepon'].'</td></tr>
    </table>
    <div style="clear: both;"></div>
</div>

<table class="main-table">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="40%">Deskripsi Barang</th>
            <th width="10%">Satuan</th>
            <th width="10%">Qty</th>
            <th width="15%">Harga</th>
            <th width="20%">Subtotal</th>
        </tr>
    </thead>
    <tbody>';

$no = 1;
$subtotal_barang = 0;
while($d = mysqli_fetch_array($detail)){
    $total_item = $d['qty'] * $d['harga'];
    $subtotal_barang += $total_item;
    $html .= '
        <tr>
            <td align="center">'.$no++.'</td>
            <td>'.$d['nama_barang'].'</td>
            <td align="center">'.$d['satuan'].'</td>
            <td align="center">'.$d['qty'].'</td>
            <td align="right">'.number_format($d['harga'], 0, ',', '.').'</td>
            <td align="right">'.number_format($total_item, 0, ',', '.').'</td>
        </tr>';
}

// LOGIKA HITUNG PPN
$nilai_ppn = 0;
if($data['status_ppn'] == 1) {
    $nilai_ppn = $subtotal_barang * 0.11; // 11% PPN
}
$grand_total = $subtotal_barang + $nilai_ppn;

$html .= '
    </tbody>
</table>

<div class="summary-box">
    <table class="summary-table">
        <tr>
            <td>Total Sebelum PPN</td>
            <td class="text-right">'.number_format($subtotal_barang, 0, ',', '.').'</td>
        </tr>';

if($data['status_ppn'] == 1) {
    $html .= '
        <tr>
            <td>PPN (11%)</td>
            <td class="text-right">'.number_format($nilai_ppn, 0, ',', '.').'</td>
        </tr>';
}

$html .= '
        <tr class="grand-total-row">
            <td style="padding: 8px;">TOTAL AKHIR</td>
            <td class="text-right" style="padding: 8px;">Rp '.number_format($grand_total, 0, ',', '.').'</td>
        </tr>
    </table>
</div>

<div class="note-box">
    <div class="note-title">Keterangan / Alamat Pengiriman:</div>
    <div style="font-size: 10px; line-height: 1.6;">'.nl2br($data['keterangan'] ?: '-').'</div>
</div>

<div class="signature-container">
    <div class="signature-box">
        <p>Dibuat Oleh,</p>
        <p style="font-size: 9px; color: #666; margin-bottom: 0;">Asisten Manager Pengadaan & Aset</p>
        <div class="signature-space"></div>
        <p class="signature-name">ASWAR ARIEF</p>
    </div>
    
    <div class="signature-box" style="float: right;">
        <p>Disetujui Oleh,</p>
        <p style="font-size: 9px; color: #666; margin-bottom: 0;">Senior Manager Umum & Keuangan</p>
        <div class="signature-space"></div>
        <p class="signature-name">TAMSIR TAKDIR</p>
    </div>
    <div style="clear: both;"></div>
</div>

</body>
</html>';

$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Helvetica');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("PO_".$data['nomor_penawaran'].".pdf", array("Attachment" => 0));