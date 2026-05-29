<?php
include "../config/koneksi.php";

/*
|----------------------------------------------------------
| AMBIL KODE HARGA
|----------------------------------------------------------
*/
if(!isset($_GET['kode_harga'])){
    die("Kode harga tidak ditemukan");
}

$kode_harga = mysqli_real_escape_string(
    $conn,
    $_GET['kode_harga']
);

/*
|----------------------------------------------------------
| AMBIL SEMUA BARANG DENGAN KODE YANG SAMA
|----------------------------------------------------------
*/
$query = mysqli_query($conn, "
    SELECT *
    FROM harga_barang
    WHERE kode_harga='$kode_harga'
    ORDER BY id_harga ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Detail Harga Barang</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.container{
    margin-top:40px;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.header-box{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
    margin-bottom:20px;
}

.btn-custom{
    border:none;
    border-radius:8px;
    padding:10px 18px;
    color:white;
    text-decoration:none;
    font-size:14px;
    font-weight:bold;
}

.btn-back{
    background:#2563eb;
}

.btn-print{
    background:#16a34a;
}

.btn-pdf{
    background:#dc2626;
}

@media print{

    .no-print{
        display:none;
    }

    body{
        background:white;
    }

    .card{
        box-shadow:none;
        border:none;
    }

}

</style>

</head>
<body>

<div class="container">

<div class="card">

<div class="card-body">

<div class="header-box no-print">

    <div>

        <a href="harga.php"
           class="btn-custom btn-back">

            <i class="fa fa-arrow-left"></i>
            Kembali

        </a>

        <button onclick="window.print()"
                class="btn-custom btn-print">

            <i class="fa fa-print"></i>
            Print

        </button>

        <a href="pdf_harga.php?kode_harga=<?php echo $kode_harga; ?>"
           target="_blank"
           class="btn-custom btn-pdf">

            <i class="fa fa-file-pdf"></i>
            PDF

        </a>

    </div>

</div>

<h3>
Detail Harga Barang
</h3>

<p>
Kode Harga :
<strong><?php echo $kode_harga; ?></strong>
</p>

<div class="table-responsive">

<table class="table table-bordered">

<tr class="table-primary">
    <th>No</th>
    <th>Nama Barang</th>
    <th>Satuan</th>
    <th>Harga Satuan</th>
    <th>Tanggal</th>
</tr>

<?php
$no = 1;
//$grand_total = 0;

while($d=mysqli_fetch_array($query)){

//$grand_total += $d['total_harga'];
?>

<tr>

    <td>
        <?php echo $no++; ?>
    </td>

    <td>
        <?php echo $d['nama_barang']; ?>
    </td>

    <td>
        <?php echo $d['satuan']; ?>
    </td>

    <td>
        Rp <?php echo number_format($d['total_harga'],0,',','.'); ?>
    </td>

    <td>
        <?php echo $d['tanggal']; ?>
    </td>

</tr>

<?php } ?>
<!--
<tr style="font-weight:bold;background:#f8fafc;">

    <td colspan="3" style="text-align:right;">
        GRAND TOTAL
    </td>

    <td colspan="2">
        Rp <?php echo number_format($grand_total,0,',','.'); ?>
    </td>

</tr>
--->
</table>

</div>

</div>

</div>

</div>

</body>
</html>