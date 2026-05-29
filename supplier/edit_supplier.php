<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM supplier WHERE id_supplier='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $perusahaan    = $_POST['perusahaan'];
    $nama_supplier = $_POST['nama_supplier'];
    $jenis_barang  = $_POST['jenis_barang'];
    $email         = $_POST['email'];
    $telepon       = $_POST['telepon'];
    $alamat        = $_POST['alamat'];

    mysqli_query($conn,"UPDATE supplier SET
        perusahaan='$perusahaan',
        nama_supplier='$nama_supplier',
        jenis_barang='$jenis_barang',
        email='$email',
        telepon='$telepon',
        alamat='$alamat'
        WHERE id_supplier='$id'
    ");

    header("location:supplier.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Supplier</title>

    <!-- Bootstrap -->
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
            max-width:600px;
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

        .btn-update{
            background:linear-gradient(135deg,#0d6efd,#20c997);
            border:none;
            color:white;
            font-weight:bold;
            border-radius:12px;
            padding:12px;
            width:100%;
            transition:0.3s;
        }

        .btn-update:hover{
            transform:scale(1.02);
            opacity:0.9;
        }

    </style>

</head>

<body>

<div class="card-box">

    <div class="title">
        <h2>
            <i class="fa-solid fa-pen-to-square"></i>
            Edit Supplier
        </h2>

        <p>Form edit data supplier perusahaan</p>
    </div>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Nama Perusahaan</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-building"></i>
                </span>

                <input type="text"
                       name="perusahaan"
                       class="form-control"
                       value="<?php echo $d['perusahaan']; ?>"
                       required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Direktur</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-user"></i>
                </span>

                <input type="text"
                       name="nama_supplier"
                       class="form-control"
                       value="<?php echo $d['nama_supplier']; ?>"
                       required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Barang</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-box"></i>
                </span>

                <input type="text"
                       name="jenis_barang"
                       class="form-control"
                       value="<?php echo $d['jenis_barang']; ?>"
                       required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-envelope"></i>
                </span>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="<?php echo $d['email']; ?>"
                       required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">No Telepon</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-phone"></i>
                </span>

                <input type="text"
                       name="telepon"
                       class="form-control"
                       value="<?php echo $d['telepon']; ?>"
                       required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Alamat</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-location-dot"></i>
                </span>

                <textarea name="alamat"
                          class="form-control"
                          required><?php echo $d['alamat']; ?></textarea>
            </div>
        </div>

        <div class="d-flex gap-2">

            <button type="submit" name="update" class="btn-update">
                <i class="fa-solid fa-floppy-disk"></i>
                Update Data
            </button>

            <a href="supplier.php"
               class="btn btn-danger w-100"
               style="border-radius:12px; padding:12px; font-weight:bold;">

                <i class="fa-solid fa-xmark"></i>
                Batal
            </a>

        </div>

    </form>

</div>

</body>
</html>