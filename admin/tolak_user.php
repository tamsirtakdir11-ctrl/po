<?php
include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"
    UPDATE pending_users
    SET status='ditolak'
    WHERE id_pending='$id'
");

header("Location: pending_user.php");