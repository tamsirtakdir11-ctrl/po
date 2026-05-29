<?php
include "../config/koneksi.php";

if(isset($_GET['id'])){

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM supplier WHERE id_supplier='$id'");

header("location: ../supplier/supplier.php");

}
?>