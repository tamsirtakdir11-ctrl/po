<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $merk        = $_POST['merk'];
    $satuan      = $_POST['satuan'];
    $keterangan  = $_POST['keterangan'];

    mysqli_query($conn,"INSERT INTO barang(
        kode_barang,
        nama_barang,
        kategori,
        merk,
        satuan,
        keterangan
    ) VALUES (
        '$kode_barang',
        '$nama_barang',
        '$kategori',
        '$merk',
        '$satuan',
        '$keterangan'
    )");

    header("location:barang.php");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Input Data Barang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background:linear-gradient(135deg,#0d6efd,#20c997);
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
            color:#0d6efd;
            font-weight:bold;
        }

        .title p{
            color:#777;
        }

        .form-control{
            border-radius:12px;
            height:48px;
        }

        .input-group-text{
            background:#0d6efd;
            color:white;
            border:none;
            border-radius:12px 0 0 12px;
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

        <h2>
            <i class="fa-solid fa-box-open"></i>
            Input Data Barang
        </h2>

        <p>Form tambah data barang perusahaan</p>

    </div>

    <form method="post">

        <div class="mb-3">

            <label class="form-label">Kode Barang</label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="fa-solid fa-barcode"></i>
                </span>

                <input type="text"
                       name="kode_barang"
                       class="form-control"
                       placeholder="Masukkan kode barang"
                       required>

            </div>

        </div>

        <div class="mb-3">

            <label class="form-label">Nama Barang</label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="fa-solid fa-box"></i>
                </span>

                <input type="text"
                       name="nama_barang"
                       class="form-control"
                       placeholder="Masukkan nama barang"
                       required>

            </div>

        </div>

        <div class="mb-3">

            <label class="form-label">Kategori</label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="fa-solid fa-layer-group"></i>
                </span>

                <input type="text"
                       name="kategori"
                       class="form-control"
                       placeholder="Masukkan kategori barang"
                       required>

            </div>

<div class="mb-3">

    <label class="form-label">Merk</label>

    <div class="input-group">

        <span class="input-group-text">
            <i class="fa-solid fa-tags"></i>
        </span>

        <input type="text"
               name="merk"
               class="form-control"
               placeholder="Masukkan merk barang"
               required>

    </div>

</div>

<div class="mb-3">

    <label class="form-label">Satuan</label>

    <div class="input-group">

        <span class="input-group-text">
            <i class="fa-solid fa-scale-balanced"></i>
        </span>

        <input type="text"
               name="satuan"
               class="form-control"
               placeholder="Contoh: Pcs, Drum, Karung"
               required>

    </div>

</div>

<div class="mb-4">

    <label class="form-label">Keterangan</label>

    <div class="input-group">

        <span class="input-group-text">
            <i class="fa-solid fa-note-sticky"></i>
        </span>

        <textarea name="keterangan"
                  class="form-control"
                  placeholder="Masukkan keterangan barang"></textarea>

    </div>

</div>

        <div class="d-flex gap-2">

            <button type="submit"
                    name="simpan"
                    class="btn-simpan">

                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Data
            </button>

            <a href="barang.php"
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