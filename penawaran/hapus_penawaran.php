<?php
include "../config/koneksi.php";

if(isset($_GET['id'])){

    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // hapus detail dulu (WAJIB)
    mysqli_query($conn, "
        DELETE FROM detail_penawaran 
        WHERE id_penawaran='$id'
    ");

    // hapus penawaran utama
    mysqli_query($conn, "
        DELETE FROM penawaran 
        WHERE id_penawaran='$id'
    ");

    header("location:../penawaran/po.php");
    exit;

}else{
    die("ID tidak ditemukan");
}
?>