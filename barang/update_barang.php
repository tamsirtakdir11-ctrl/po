<?php
include "../config/koneksi.php";

$id = $_POST['id'];
$code_barang = $_POST['code_barang'];
$nama_barang = $_POST['nama_barang'];
$kategori = $_POST['kategori'];
$satuan_kemasan = $_POST['satuan_kemasan'];


mysqli_query($conn,"UPDATE barang SET code_barang='$code_barang', nama_barang='$nama_barang', kategori='$kategori', satuan_kemasan='$satuan_kemasan'
WHERE id='$id'");

header("location: ../barang/barang.php");
?>