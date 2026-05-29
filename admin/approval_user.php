<?php
session_start();

if(!isset($_SESSION['id_user'])){
    header("Location: ../login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| HANYA ADMIN BOLEH AKSES
|--------------------------------------------------------------------------
*/
if($_SESSION['role'] != 'admin'){
    echo "<script>
        alert('Akses ditolak! Halaman khusus admin.');
        window.location='../index.php';
    </script>";
    exit;
}
?>