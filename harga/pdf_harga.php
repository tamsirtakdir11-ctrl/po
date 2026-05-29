<?php
include "../config/koneksi.php";

require '../dompdf/autoload.inc.php';

use Dompdf\Dompdf;

/*
|--------------------------------------------------------------------------
| AMBIL KODE HARGA
|--------------------------------------------------------------------------
*/
$kode_harga = $_GET['kode_harga'] ?? '';

if($kode_harga == ''){
    die("Kode harga kosong");
}

$kode_harga = mysqli_real_escape_string(
    $conn,
    $kode_harga
);

/*
|--------------------------------------------------------------------------
| AMBIL DATA HARGA
|--------------------------------------------------------------------------
*/
$query = mysqli_query($conn, "
    SELECT *
    FROM harga_barang
    WHERE kode_harga='$kode_harga'
    ORDER BY id_harga ASC
");

if(mysqli_num_rows($query) == 0){
    die("Data tidak ditemukan");
}

/*
|--------------------------------------------------------------------------
| LOGO
|--------------------------------------------------------------------------
*/
$path = 'logo.png';

$type = pathinfo($path, PATHINFO_EXTENSION);

$data_logo = file_get_contents($path);

$base64 = 'data:image/' . $type . ';base64,' . base64_encode($data_logo);

/*
|--------------------------------------------------------------------------
| HTML PDF
|--------------------------------------------------------------------------
*/
$html = '

<style>

body{
    font-family:Arial;
    font-size:12px;
    margin-top:-20px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th{
    background:#2563eb;
    color:white;
    padding:8px;
    border:1px solid #ccc;
}

td{
    padding:8px;
    border:1px solid #ccc;
}

.title{
    text-align:center;
    margin-bottom:15px;
}

</style>

<!-- HEADER -->
<table style="border:none; margin-bottom:10px;">

<tr>

<td style="width:90px; border:none;">
    <img src="'.$base64.'" width="80">
</td>

<td style="border:none; text-align:center;">

    <div style="font-size:18px; font-weight:bold;">
        UPDATE HARGA BARANG
    </div>

    <div style="font-size:14px;">
        PERUSAHAAN UMUM DAERAH AIR MINUM WAEMAMI
    </div>

    <div style="font-size:12px;">
        Kabupaten Luwu Timur
    </div>

</td>

</tr>

</table>

<hr>

<div style="margin-top:20px;">

<table style="border:none; width:50%;">

<tr>
    <td style="border:none; width:120px;">
        <b>Kode Harga</b>
    </td>

    <td style="border:none; width:10px;">
        :
    </td>

    <td style="border:none;">
        '.$kode_harga.'
    </td>
</tr>

<tr>
    <td style="border:none;">
        <b>Tanggal Cetak</b>
    </td>

    <td style="border:none;">
        :
    </td>

    <td style="border:none;">
        '.date('d-m-Y').'
    </td>
</tr>

</table>

</div>

<table>

<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Satuan</th>
    <th>Harga Barang</th>
    <th>Tanggal</th>
</tr>

';

$no = 1;

while($d = mysqli_fetch_array($query)){

$html .= '

<tr>

    <td style="text-align:center;">
        '.$no++.'
    </td>

    <td>
        '.$d['nama_barang'].'
    </td>

    <td style="text-align:center;">
        '.$d['satuan'].'
    </td>

    <td>
        Rp '.number_format($d['total_harga'],0,',','.').'
    </td>

    <td>
        '.$d['tanggal'].'
    </td>

</tr>

';

}

$html .= '

</table>

<div style="
    margin-top:60px;
    width:100%;
">

    <div style="
        width:40%;
        float:right;
        text-align:center;
    ">

        Malili, '.date('d-m-Y').'<br><br>
        Dibuat oleh,<br>Asisten Manager Pengadaan Barang dan Aset<br><br><br><br><br><br>

        <b>
            ( Aswar Arief )
        </b>

    </div>

</div>

';

/*
|--------------------------------------------------------------------------
| DOMPDF
|--------------------------------------------------------------------------
*/
$dompdf = new Dompdf();

$options = $dompdf->getOptions();

$options->set('isRemoteEnabled', true);

$dompdf->setOptions($options);

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

$dompdf->stream(
    "harga_barang.pdf",
    array("Attachment" => 0)
);
?>