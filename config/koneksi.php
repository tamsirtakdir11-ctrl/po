<?php
$host = "sql111.infinityfree.com";
$user = "if0_42032240";
$pass = "7ZTAGAJKE4x3n1";
$db   = "if0_42032240_db_po";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>