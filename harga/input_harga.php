<?php
include "../config/koneksi.php";

/*
|--------------------------------------------------------------------------
| SIMPAN BANYAK DATA
|--------------------------------------------------------------------------
*/
if(isset($_POST['simpan'])){

    $kode_harga   = $_POST['kode_harga'];
    $nama_barang  = $_POST['nama_barang'];
    $satuan       = $_POST['satuan'];
    $harga        = $_POST['harga'];
    $ppn          = $_POST['ppn'];
    $ongkos_kirim = $_POST['ongkos_kirim'];

    $jumlah = count($nama_barang);

    for($i=0; $i<$jumlah; $i++){

        $nilai_ppn   = ($harga[$i] * $ppn[$i]) / 100;
        $total_harga = $harga[$i] + $nilai_ppn + $ongkos_kirim[$i];

        mysqli_query($conn,"
            INSERT INTO harga_barang
            (
                kode_harga,
                nama_barang,
                satuan,
                harga,
                ppn,
                ongkos_kirim,
                total_harga
            )
            VALUES
            (
                '".$kode_harga."',
                '".$nama_barang[$i]."',
                '".$satuan[$i]."',
                '".$harga[$i]."',
                '".$ppn[$i]."',
                '".$ongkos_kirim[$i]."',
                '".$total_harga."'
            )
        ");
    }

    echo "
    <script>
        alert('Semua data berhasil disimpan');
        window.location='harga.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Multi Input Harga Barang</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:#eef2f7;
}

.container{
    width:100%;
    padding:30px;
}

.card{
    max-width:1200px;
    margin:auto;
    background:white;
    border-radius:18px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.title{
    text-align:center;
    margin-bottom:30px;
}

.title h1{
    color:#1e293b;
    margin-bottom:10px;
}

.input-group{
    margin-bottom:25px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#334155;
}

.input-group input{
    width:100%;
    height:50px;
    border:1px solid #dbe2ea;
    border-radius:12px;
    padding:12px;
    background:#f8fafc;
    font-size:15px;
}

.table{
    width:100%;
    border-collapse:collapse;
}

.table th{
    background:#2563eb;
    color:white;
    padding:12px;
    font-size:14px;
}

.table td{
    padding:10px;
    border-bottom:1px solid #ddd;
}

.table input,
.table select{
    width:100%;
    height:45px;
    border:1px solid #dbe2ea;
    border-radius:10px;
    padding:10px;
    background:#f8fafc;
}

.table input:focus,
.table select:focus,
.input-group input:focus{
    outline:none;
    border-color:#2563eb;
}

.btn-area{
    margin-top:25px;
    display:flex;
    gap:15px;
}

.btn{
    flex:1;
    height:55px;
    border:none;
    border-radius:12px;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

.btn-save{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

.btn-add{
    background:linear-gradient(135deg,#16a34a,#15803d);
}

.btn-cancel{
    background:#e2e8f0;
    color:#334155;
    text-decoration:none;
    display:flex;
    justify-content:center;
    align-items:center;
}

.btn-delete{
    background:#dc2626;
    border:none;
    color:white;
    width:40px;
    height:40px;
    border-radius:10px;
    cursor:pointer;
}

.total-box{
    margin-top:25px;
    background:#eff6ff;
    padding:20px;
    border-radius:12px;
    text-align:right;
}

.total-box h2{
    color:#2563eb;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="title">
    <h1>
        <i class="fa fa-tags"></i>
        Multi Input Harga Barang
    </h1>
</div>

<form method="POST">

<div class="input-group">

    <label>Kode Harga</label>

    <input type="text"
           name="kode_harga"
           placeholder="Contoh : HRG-001"
           required>

</div>

<table class="table" id="tableBarang">

<thead>
<tr>
    <th>Nama Barang</th>
    <th>Satuan</th>
    <th>Harga</th>
    <th>PPN %</th>
    <th>Ongkos</th>
    <th>Total</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<tr>

<td>

<select name="nama_barang[]"
        class="barang"
        onchange="ambilSatuan(this)"
        required>

    <option value="">
        -- Pilih Barang --
    </option>

    <?php
    $barang = mysqli_query($conn,"
    SELECT * FROM barang
    ORDER BY nama_barang ASC
    ");

    while($b=mysqli_fetch_array($barang)){
    ?>

    <option
        value="<?php echo $b['nama_barang']; ?>"
        data-satuan="<?php echo $b['satuan']; ?>">

        <?php echo $b['nama_barang']; ?>

    </option>

    <?php } ?>

</select>

</td>

<td>

<input type="text"
       name="satuan[]"
       class="satuan"
       readonly>

</td>

<td>
<input type="number"
       name="harga[]"
       class="harga"
       onkeyup="hitungSemua()"
       required>
</td>

<td>
<input type="number"
       name="ppn[]"
       class="ppn"
       value="11"
       onkeyup="hitungSemua()"
       required>
</td>

<td>
<input type="number"
       name="ongkos_kirim[]"
       class="ongkos"
       onkeyup="hitungSemua()"
       required>
</td>

<td>
<input type="text"
       class="total"
       readonly>
</td>

<td style="text-align:center;">
<button type="button"
        class="btn-delete"
        onclick="hapusBaris(this)">
<i class="fa fa-trash"></i>
</button>
</td>

</tr>

</tbody>

</table>

<div class="total-box">
    <p>Grand Total</p>
    <h2 id="grandTotal">Rp 0</h2>
</div>

<div class="btn-area">

<button type="button"
        class="btn btn-add"
        onclick="tambahBaris()">

<i class="fa fa-plus"></i>
Tambah Baris

</button>

<button type="submit"
        name="simpan"
        class="btn btn-save">

<i class="fa fa-save"></i>
Simpan Data

</button>

<a href="harga.php"
   class="btn btn-cancel">

<i class="fa fa-times"></i>
&nbsp; Batal

</a>

</div>

</form>

</div>

</div>

<script>

function ambilSatuan(select){

    let satuan =
        select.options[select.selectedIndex]
        .getAttribute('data-satuan');

    let row = select.closest('tr');

    row.querySelector('.satuan').value = satuan;
}

function tambahBaris(){

    let table = document.querySelector("#tableBarang tbody");

    let row = `
    <tr>

    <td>

    <select name="nama_barang[]"
            class="barang"
            onchange="ambilSatuan(this)"
            required>

        <option value="">
            -- Pilih Barang --
        </option>

        <?php
        $barang2 = mysqli_query($conn,"
        SELECT * FROM barang
        ORDER BY nama_barang ASC
        ");

        while($b2=mysqli_fetch_array($barang2)){
        ?>

        <option
            value="<?php echo $b2['nama_barang']; ?>"
            data-satuan="<?php echo $b2['satuan']; ?>">

            <?php echo $b2['nama_barang']; ?>

        </option>

        <?php } ?>

    </select>

    </td>

    <td>

    <input type="text"
           name="satuan[]"
           class="satuan"
           readonly>

    </td>

    <td>
    <input type="number"
           name="harga[]"
           class="harga"
           onkeyup="hitungSemua()"
           required>
    </td>

    <td>
    <input type="number"
           name="ppn[]"
           class="ppn"
           value="11"
           onkeyup="hitungSemua()"
           required>
    </td>

    <td>
    <input type="number"
           name="ongkos_kirim[]"
           class="ongkos"
           onkeyup="hitungSemua()"
           required>
    </td>

    <td>
    <input type="text"
           class="total"
           readonly>
    </td>

    <td style="text-align:center;">
    <button type="button"
            class="btn-delete"
            onclick="hapusBaris(this)">
    <i class="fa fa-trash"></i>
    </button>
    </td>

    </tr>
    `;

    table.insertAdjacentHTML('beforeend', row);

}

function hapusBaris(button){

    let row = button.closest('tr');
    row.remove();

    hitungSemua();
}

function hitungSemua(){

    let rows = document.querySelectorAll("#tableBarang tbody tr");

    let grand = 0;

    rows.forEach(function(row){

        let harga  = parseFloat(row.querySelector('.harga').value) || 0;
        let ppn    = parseFloat(row.querySelector('.ppn').value) || 0;
        let ongkos = parseFloat(row.querySelector('.ongkos').value) || 0;

        let nilai_ppn = (harga * ppn) / 100;

        let total = harga + nilai_ppn + ongkos;

        row.querySelector('.total').value =
            "Rp " + total.toLocaleString('id-ID');

        grand += total;
    });

    document.getElementById('grandTotal').innerHTML =
        "Rp " + grand.toLocaleString('id-ID');
}

</script>

</body>
</html>