<?php
include "../config/koneksi.php";

if(isset($_GET['id'])){

    $id = mysqli_real_escape_string(
        $conn,
        $_GET['id']
    );

    /*
    |--------------------------------------------------------------------------
    | CEK USER
    |--------------------------------------------------------------------------
    */
    $cek = mysqli_query($conn, "
        SELECT *
        FROM users
        WHERE id_user='$id'
    ");

    if(mysqli_num_rows($cek) > 0){

        /*
        |--------------------------------------------------------------------------
        | HAPUS USER
        |--------------------------------------------------------------------------
        */
        $hapus = mysqli_query($conn, "
            DELETE FROM users
            WHERE id_user='$id'
        ");

        if($hapus){

            echo "
            <script>
                alert('User berhasil dihapus');
                window.location='pending_user.php';
            </script>
            ";

        }else{

            echo "
            <script>
                alert('User gagal dihapus');
                window.location='pending_user.php';
            </script>
            ";

        }

    }else{

        echo "
        <script>
            alert('User tidak ditemukan');
            window.location='pending_user.php';
        </script>
        ";

    }

}else{

    echo "
    <script>
        alert('ID user tidak ditemukan');
        window.location='pending_user.php';
    </script>
    ";

}
?>