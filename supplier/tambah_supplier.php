<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $perusahaan    = $_POST['perusahaan'];
    $nama_supplier = $_POST['nama_supplier'];
    $jenis_barang  = $_POST['jenis_barang'];
    $email         = $_POST['email'];
    $telepon       = $_POST['telepon'];
    $alamat        = $_POST['alamat'];

    mysqli_query($conn,"INSERT INTO supplier(
        perusahaan,
        nama_supplier,
        jenis_barang,
        email,
        telepon,
        alamat
    ) VALUES (
        '$perusahaan',
        '$nama_supplier',
        '$jenis_barang',
        '$email',
        '$telepon',
        '$alamat'
    )");

    header("location:../supplier/supplier.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Supplier</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background: linear-gradient(135deg,#0d6efd,#20c997);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial;
        }

        .card-box{
            width:100%;
            max-width:550px;
            background:white;
            border-radius:20px;
            padding:35px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .title{
            text-align:center;
            margin-bottom:30px;
        }

        .title h2{
            font-weight:bold;
            color:#0d6efd;
        }

        .title p{
            color:#777;
            margin-top:5px;
        }

        .form-control{
            border-radius:12px;
            height:48px;
        }

        textarea.form-control{
            height:100px;
        }

        .input-group-text{
            border-radius:12px 0 0 12px;
            background:#0d6efd;
            color:white;
            border:none;
        }

        .btn-simpan{
            background:linear-gradient(135deg,#0d6efd,#20c997);
            border:none;
            color:white;
            font-weight:bold;
            border-radius:12px;
            padding:12px;
            width:100%;
            transition:0.3s;
        }

        .btn-simpan:hover{
            transform:scale(1.02);
            opacity:0.9;
        }

    </style>
</head>

<body>

<div class="card-box">

    <div class="title">
        <h2></i> Input Supplier</h2>
        


        <p>Form tambah data supplier perusahaan</p>
    </div>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Nama Perusahaan</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-user"></i>
                </span>
                <input type="text" name="perusahaan" class="form-control" placeholder="Masukkan nama Perusahaan" required>
            </div>
        </div>

            <div class="mb-3">
            <label class="form-label">Direktur</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-user"></i>
                </span>
                <input type="text" name="nama_supplier" class="form-control" placeholder="Masukkan nama Direktur" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Barang</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-user"></i>
                </span>
                <input type="text" name="jenis_barang" class="form-control" placeholder="Masukkan Jenis Barang" required>
            </div>
        </div>

  
         <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-user"></i>
                </span>
                <input type="text" name="email" class="form-control" placeholder="Masukkan Email" required>
            </div>
        </div>

    

    
        <div class="mb-4">
            <label class="form-label">No Telepon</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-phone"></i>
                </span>
                <input type="text" name="telepon" class="form-control" placeholder="08xxxxxxxxxx" required>
            </div>
        </div>

         <div class="mb-3">
            <label class="form-label">Alamat</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-location-dot"></i>
                </span>
                <textarea name="alamat" class="form-control" placeholder="Masukkan alamat supplier" required></textarea>
            </div>
        </div>

        





        <div class="d-flex gap-2">

    <button type="submit" name="simpan" class="btn-simpan">
        <i class="fa-solid fa-save"></i> Simpan Data
    </button>

    <a href="supplier.php" class="btn btn-danger w-100"
       style="border-radius:12px; padding:12px; font-weight:bold;">
        <i class="fa-solid fa-xmark"></i> Batal
    </a>

</div>

       

    </form>

</div>

</body>
</html>