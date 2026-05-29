<?php
include "../config/koneksi.php";

// Menghapus output buffer agar tidak ada teks sampah (seperti komentar HTML tadi)
if (ob_get_length()) ob_clean();

header('Content-Type: application/json');

$id_supplier = $_GET['id_supplier'] ?? '';

if($id_supplier == ''){
    echo json_encode([
        "telepon" => "",
        "email" => "",
        "alamat" => ""
    ]);
    exit;
}

$id_supplier = mysqli_real_escape_string($conn, $id_supplier);

$query = mysqli_query($conn, "SELECT telepon, email, alamat FROM supplier WHERE id_supplier='$id_supplier'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    echo json_encode($data);
} else {
    echo json_encode(["telepon" => "", "email" => "", "alamat" => ""]);
}
exit;