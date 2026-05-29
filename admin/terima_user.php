<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$q = mysqli_query($conn,"
    SELECT * FROM pending_users
    WHERE id_pending='$id'
");

$d = mysqli_fetch_assoc($q);

if($d){

    mysqli_query($conn,"
        INSERT INTO users
        (nama,username,password)
        VALUES
        (
            '".$d['nama']."',
            '".$d['username']."',
            '".$d['password']."'
        )
    ");

    mysqli_query($conn,"
        UPDATE pending_users
        SET status='diterima'
        WHERE id_pending='$id'
    ");
}

header("Location: pending_user.php");