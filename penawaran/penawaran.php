<?php
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $nomor_penawaran = mysqli_real_escape_string($conn, $_POST['nomor_penawaran']);
    $id_supplier     = mysqli_real_escape_string($conn, $_POST['id_supplier']);
    $tanggal         = mysqli_real_escape_string($conn, $_POST['tanggal']);
    
    // AMBIL DATA DARI INPUT HIDDEN (Agar terpisah dari keterangan)
    $telepon         = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email           = mysqli_real_escape_string($conn, $_POST['email']);
    $alamat          = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    $keterangan      = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $status_ppn      = isset($_POST['pakai_ppn_db']) ? 1 : 0;

    $cek = mysqli_query($conn, "SELECT nomor_penawaran FROM penawaran WHERE nomor_penawaran='$nomor_penawaran'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Nomor penawaran sudah digunakan!'); window.history.back();</script>";
        exit;
    }

    $insert_parent = mysqli_query($conn, "INSERT INTO penawaran (nomor_penawaran, id_supplier, tanggal, telepon, email, alamat, keterangan, status_ppn) 
                         VALUES ('$nomor_penawaran', '$id_supplier', '$tanggal', '$telepon', '$email', '$alamat', '$keterangan', '$status_ppn')");

    if ($insert_parent) {
        $id_penawaran = mysqli_insert_id($conn);
        $barang = $_POST['nama_barang'];
        $satuan = $_POST['satuan'];
        $qty    = $_POST['qty'];
        $harga  = $_POST['harga'];

        for ($i = 0; $i < count($barang); $i++) {
            $b = mysqli_real_escape_string($conn, $barang[$i]);
            $s = mysqli_real_escape_string($conn, $satuan[$i]);
            $q = mysqli_real_escape_string($conn, $qty[$i]);
            $h = mysqli_real_escape_string($conn, $harga[$i]);

            mysqli_query($conn, "INSERT INTO detail_penawaran (id_penawaran, nama_barang, satuan, qty, harga) 
                                 VALUES ('$id_penawaran', '$b', '$s', '$q', '$h')");
        }
        header("location:po.php");
        exit;
    }
}

$barang_options = "";
$q_barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");
while ($b = mysqli_fetch_array($q_barang)) {
    $barang_options .= "<option value='{$b['nama_barang']}' data-satuan='{$b['satuan']}'>{$b['nama_barang']}</option>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form PO - Perumdam Waemami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg,#0d6efd,#20c997); min-height:100vh; padding:30px; font-family: 'Segoe UI', sans-serif; }
        .card-box { max-width:1200px; margin:auto; background:white; border-radius:20px; padding:35px; box-shadow:0 10px 30px rgba(0,0,0,0.2); }
        .btn-simpan { background: linear-gradient(135deg,#0d6efd,#20c997); border:none; color:white; font-weight:bold; border-radius:12px; padding:12px; width:100%; transition: 0.3s; }
        .btn-simpan:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .form-control, .form-select { border-radius:10px; }
        .input-group-text { background:#0d6efd; color:white; border:none; border-radius: 10px 0 0 10px; }
        .label-info { font-size: 13px; color: #64748b; font-weight: 600; margin-bottom: 5px; display: block; }
        .display-data { background: #f8fafc; padding: 10px 15px; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 14px; min-height: 42px; display: flex; align-items: center; }
    </style>
</head>
<body>

<div class="card-box">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">PURCHASE ORDER (PO)</h2>
        <p class="text-muted">Perumdam Waemami Kabupaten Luwu Timur</p>
    </div>

    <form method="post" id="formPO">
        <input type="checkbox" name="pakai_ppn_db" id="pakai_ppn_db" style="display:none;" checked>
        
        <!-- INPUT HIDDEN UNTUK DATA SUPPLIER -->
        <input type="hidden" name="telepon" id="input_telepon">
        <input type="hidden" name="email" id="input_email">
        <input type="hidden" name="alamat" id="input_alamat">

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Nomor PO</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
                    <input type="text" name="nomor_penawaran" class="form-control" placeholder="PO-001" required>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Tanggal</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                    <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Pilih Supplier</label>
                <select name="id_supplier" id="supplier" class="form-select" onchange="ambilSupplier()" required>
                    <option value="">-- Pilih Supplier --</option>
                    <?php
                    $supplier = mysqli_query($conn, "SELECT * FROM supplier ORDER BY perusahaan ASC");
                    while ($s = mysqli_fetch_array($supplier)) {
                        echo "<option value='{$s['id_supplier']}'>{$s['perusahaan']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <!-- TAMPILAN DATA SUPPLIER (READ ONLY) -->
        <div class="row g-3 mt-1">
            <div class="col-md-4">
                <span class="label-info">Alamat Supplier</span>
                <div id="view_alamat" class="display-data">-</div>
            </div>
            <div class="col-md-4">
                <span class="label-info">Telepon</span>
                <div id="view_telepon" class="display-data">-</div>
            </div>
            <div class="col-md-4">
                <span class="label-info">Email</span>
                <div id="view_email" class="display-data">-</div>
            </div>
        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold"><i class="fa-solid fa-box-open me-2 text-primary"></i>Detail Barang</h5>
            <button type="button" class="btn btn-success btn-sm" onclick="tambahBaris()">
                <i class="fa-solid fa-plus me-1"></i> Tambah Item
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="tabelBarang">
                <thead class="table-primary text-center">
                    <tr>
                        <th>Nama Barang</th>
                        <th width="130">Satuan</th>
                        <th width="100">Qty</th>
                        <th width="180">Harga</th>
                        <th width="180">Subtotal</th>
                        <th width="50">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select name="nama_barang[]" class="form-select barang" onchange="ambilSatuan(this)" required>
                                <option value="">-- Pilih --</option>
                                <?= $barang_options; ?>
                            </select>
                        </td>
                        <td><input type="text" name="satuan[]" class="form-control satuan" readonly></td>
                        <td><input type="number" name="qty[]" class="form-control qty" oninput="hitungTotal()" required></td>
                        <td><input type="number" name="harga[]" class="form-control harga" oninput="hitungTotal()" required></td>
                        <td><input type="text" class="form-control subtotal text-end" readonly value="0"></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row mt-3">
            <div class="col-md-7">
                <label class="form-label fw-bold">Catatan / Keterangan PO</label>
                <textarea name="keterangan" class="form-control" rows="5" placeholder="Ketik catatan di sini (Data supplier sudah otomatis tersimpan)..."></textarea>
            </div>
            <div class="col-md-5">
                <div class="card p-3 bg-light border-0 shadow-sm">
                    <div class="mb-2 d-flex justify-content-between">
                        <label class="fw-bold text-muted">Subtotal</label>
                        <input type="text" id="total_sebelum_ppn" class="text-end border-0 bg-transparent fw-bold" readonly value="0">
                    </div>
                    
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="pakai_ppn" onchange="sinkronPpn()" checked>
                        <label class="form-check-label fw-bold" for="pakai_ppn">Gunakan PPN (11%)</label>
                    </div>

                    <div class="mb-3 d-flex justify-content-between text-primary">
                        <label class="fw-bold">Total Akhir</label>
                        <input type="text" id="grandtotal" class="text-end border-0 bg-transparent fw-bold h5 mb-0" readonly value="0">
                    </div>
                    
                    <!-- Hidden field for calculation -->
                    <input type="hidden" id="persen_ppn" value="11">
                    <input type="hidden" id="nilai_ppn" value="0">
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-6">
                <button type="submit" name="simpan" class="btn-simpan">
                    <i class="fa-solid fa-floppy-disk me-2"></i>SIMPAN ORDER
                </button>
            </div>
            <div class="col-6">
                <a href="po.php" class="btn btn-outline-danger w-100 fw-bold p-2" style="border-radius:12px;">BATAL</a>
            </div>
        </div>
    </form>
</div>

<script>
function sinkronPpn() {
    document.getElementById('pakai_ppn_db').checked = document.getElementById('pakai_ppn').checked;
    hitungTotal();
}

function ambilSupplier(){
    let id_supplier = document.getElementById('supplier').value;
    if(!id_supplier) {
        resetSupplier();
        return;
    }
    fetch("get_supplier.php?id_supplier=" + id_supplier)
    .then(res => res.json())
    .then(data => {
        // Simpan ke input HIDDEN (Untuk PHP)
        document.getElementById('input_alamat').value = data.alamat || '';
        document.getElementById('input_telepon').value = data.telepon || '';
        document.getElementById('input_email').value = data.email || '';

        // Tampilkan ke BOX VISUAL (Untuk User)
        document.getElementById('view_alamat').innerText = data.alamat || '-';
        document.getElementById('view_telepon').innerText = data.telepon || '-';
        document.getElementById('view_email').innerText = data.email || '-';
    });
}

function resetSupplier() {
    document.getElementById('input_alamat').value = '';
    document.getElementById('view_alamat').innerText = '-';
    // ... ulangi untuk telp dan email
}

function tambahBaris(){
    let tbody = document.querySelector("#tabelBarang tbody");
    let row = `<tr>
        <td>
            <select name="nama_barang[]" class="form-select barang" onchange="ambilSatuan(this)" required>
                <option value="">-- Pilih --</option>
                <?= $barang_options; ?>
            </select>
        </td>
        <td><input type="text" name="satuan[]" class="form-control satuan" readonly></td>
        <td><input type="number" name="qty[]" class="form-control qty" oninput="hitungTotal()" required></td>
        <td><input type="number" name="harga[]" class="form-control harga" oninput="hitungTotal()" required></td>
        <td><input type="text" class="form-control subtotal text-end" readonly value="0"></td>
        <td class="text-center">
            <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)"><i class="fa-solid fa-trash"></i></button>
        </td>
    </tr>`;
    tbody.insertAdjacentHTML('beforeend', row);
}

function hapusBaris(btn){
    if(document.querySelectorAll('#tabelBarang tbody tr').length > 1){
        btn.closest('tr').remove();
        hitungTotal();
    }
}

function hitungTotal(){
    let qtys = document.querySelectorAll('.qty');
    let hargas = document.querySelectorAll('.harga');
    let subtotals = document.querySelectorAll('.subtotal');
    let totalAll = 0;

    qtys.forEach((qtyEl, i) => {
        let q = parseFloat(qtyEl.value) || 0;
        let h = parseFloat(hargas[i].value) || 0;
        let sub = q * h;
        subtotals[i].value = sub.toLocaleString('id-ID');
        totalAll += sub;
    });

    let isPpnActive = document.getElementById('pakai_ppn').checked;
    let persenPpn = 11;
    let nilaiPpn = isPpnActive ? totalAll * (persenPpn / 100) : 0;
    let grandTotal = totalAll + nilaiPpn;

    document.getElementById('total_sebelum_ppn').value = "Rp " + totalAll.toLocaleString('id-ID');
    document.getElementById('grandtotal').value = "Rp " + grandTotal.toLocaleString('id-ID');
}

function ambilSatuan(select){
    let option = select.options[select.selectedIndex];
    select.closest('tr').querySelector('.satuan').value = option.getAttribute('data-satuan') || '';
}
</script>
</body>
</html>