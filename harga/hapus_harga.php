<?php
include "../config/koneksi.php";

if(isset($_GET['kode_harga'])){

    $kode_harga = mysqli_real_escape_string(
        $conn,
        $_GET['kode_harga']
    );

    // cek data
    $cek = mysqli_query($conn, "
        SELECT *
        FROM harga_barang
        WHERE kode_harga='$kode_harga'
    ");

    if(mysqli_num_rows($cek) > 0){

        // hapus semua data dengan kode yang sama
        $hapus = mysqli_query($conn, "
            DELETE FROM harga_barang
            WHERE kode_harga='$kode_harga'
        ");

        if($hapus){

            echo "
            <script>
                alert('Data harga berhasil dihapus');
                window.location='harga.php';
            </script>
            ";

        }else{

            echo "
            <script>
                alert('Data gagal dihapus');
                window.location='harga.php';
            </script>
            ";

        }

    }else{

        echo "
        <script>
            alert('Data tidak ditemukan');
            window.location='harga.php';
        </script>
        ";

    }

}else{

    echo "
    <script>
        alert('Kode harga tidak ditemukan');
        window.location='harga.php';
    </script>
    ";

}
?>