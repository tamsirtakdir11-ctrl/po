<?php
include "../config/koneksi.php";

$id = $_POST['id'];
$nama_supplier = $_POST['nama_supplier'];
$perusahaan = $_POST['perusahaan'];
$alamat = $_POST['alamat'];
$telp = $_POST['telp'];

mysqli_query($conn,"UPDATE supplier SET nama_supplier='$nama_supplier', perusahaan='$perusahaan', alamat='$alamat', telp='$telp'
WHERE id_supplier='$id'");

header("location: ../supplier/supplier.php");
?>