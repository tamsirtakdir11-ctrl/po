<?php
include "../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| DATA PENDING
|--------------------------------------------------------------------------
*/
$data = mysqli_query($conn,"
    SELECT * FROM pending_users
    WHERE status='pending'
    ORDER BY id_pending DESC
");

/*
|--------------------------------------------------------------------------
| DATA USER DITERIMA
|--------------------------------------------------------------------------
*/
$approved = mysqli_query($conn,"
    SELECT * FROM users
    ORDER BY id_user DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Approval User</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    min-height:100vh;
    background:
    linear-gradient(rgba(0,0,0,0.5),
    rgba(0,0,0,0.5)),
    url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=2070&auto=format&fit=crop');
    background-size:cover;
    background-position:center;
    padding:30px;
}

.container{
    max-width:1300px;
    margin:auto;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    flex-wrap:wrap;
    gap:15px;
}

.title{
    color:white;
}

.title h2{
    font-size:32px;
    font-weight:600;
}

.title p{
    color:#ddd;
    font-size:14px;
}

.btn-kembali{
    padding:12px 20px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,0.2);
    color:white;
    text-decoration:none;
    border-radius:12px;
    transition:0.3s;
    font-weight:500;
}

.btn-kembali:hover{
    background:#ffffff;
    color:#333;
}

.card{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
    margin-bottom:35px;
}

.card-header{
    padding:20px 25px;
    color:white;
    font-size:20px;
    font-weight:600;
    border-bottom:1px solid rgba(255,255,255,0.1);
    background:rgba(255,255,255,0.08);
}

.table-responsive{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    color:white;
}

table th{
    background:rgba(255,255,255,0.15);
    padding:18px;
    text-align:left;
    font-size:15px;
    font-weight:600;
}

table td{
    padding:16px 18px;
    border-top:1px solid rgba(255,255,255,0.1);
    font-size:14px;
}

table tr:hover{
    background:rgba(255,255,255,0.05);
}

.no-data{
    text-align:center;
    padding:40px;
    color:#ddd;
}

.action{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.btn{
    padding:10px 15px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    font-size:14px;
    font-weight:500;
    transition:0.3s;
    display:inline-flex;
    align-items:center;
    gap:8px;
}

.btn:hover{
    transform:translateY(-2px);
}

.terima{
    background:linear-gradient(135deg,#00b09b,#96c93d);
}

.tolak{
    background:linear-gradient(135deg,#ff416c,#ff4b2b);
}

.hapus{
    background:linear-gradient(135deg,#434343,#000000);
}

.badge{
    padding:7px 12px;
    border-radius:30px;
    font-size:12px;
    font-weight:500;
}

.badge-pending{
    background:#facc15;
    color:#222;
}

.badge-approved{
    background:#22c55e;
    color:white;
}

@media(max-width:768px){

    .header{
        flex-direction:column;
        align-items:flex-start;
    }

    table th,
    table td{
        padding:12px;
        font-size:13px;
    }

    .title h2{
        font-size:25px;
    }

}

</style>

</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <div class="title">
            <h2>
                <i class="fa-solid fa-user-check"></i>
                Approval Register User
            </h2>

            <p>
                Kelola persetujuan akun pengguna baru
            </p>
        </div>

        <a href="../index.php" class="btn-kembali">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

    </div>

    <!-- USER PENDING -->
    <div class="card">

        <div class="card-header">
            <i class="fa-solid fa-clock"></i>
            User Menunggu Approval
        </div>

        <div class="table-responsive">

            <table>

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;

                if(mysqli_num_rows($data) > 0){

                    while($d = mysqli_fetch_assoc($data)){
                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td>
                        <strong><?= $d['nama']; ?></strong>
                    </td>

                    <td><?= $d['username']; ?></td>

                    <td>
                        <?= date('d M Y H:i', strtotime($d['tanggal'])); ?>
                    </td>

                    <td>
                        <span class="badge badge-pending">
                            Pending
                        </span>
                    </td>

                    <td>

                        <div class="action">

                            <a class="btn terima"
                            href="terima_user.php?id=<?= $d['id_pending']; ?>">

                                <i class="fa-solid fa-check"></i>
                                Terima

                            </a>

                            <a class="btn tolak"
                            href="tolak_user.php?id=<?= $d['id_pending']; ?>">

                                <i class="fa-solid fa-xmark"></i>
                                Tolak

                            </a>

                        </div>

                    </td>

                </tr>

                <?php
                    }
                }else{
                ?>

                <tr>
                    <td colspan="6" class="no-data">

                        <i class="fa-solid fa-circle-check"
                        style="font-size:50px;margin-bottom:15px;"></i>

                        <br><br>

                        Tidak ada user yang menunggu approval.

                    </td>
                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

    <!-- USER DITERIMA -->
    <div class="card">

        <div class="card-header">
            <i class="fa-solid fa-users"></i>
            Daftar Akun Diterima
        </div>

        <div class="table-responsive">

            <table>

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no2 = 1;

                if(mysqli_num_rows($approved) > 0){

                    while($u = mysqli_fetch_assoc($approved)){
                ?>

                <tr>

                    <td><?= $no2++; ?></td>

                    <td>
                        <strong><?= $u['nama']; ?></strong>
                    </td>

                    <td><?= $u['username']; ?></td>

                    <td>
                        <span class="badge badge-approved">
                            Aktif
                        </span>
                    </td>

                    <td>

                        <a class="btn hapus"
                        href="hapus_user.php?id=<?= $u['id_user']; ?>"
                        onclick="return confirm('Yakin ingin menghapus user ini?')">

                            <i class="fa-solid fa-trash"></i>
                            Hapus

                        </a>

                    </td>

                </tr>

                <?php
                    }
                }else{
                ?>

                <tr>
                    <td colspan="5" class="no-data">

                        Belum ada akun yang diterima.

                    </td>
                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>