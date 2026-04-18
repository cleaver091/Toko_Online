<?php
session_start();

// daftar menu
$menu = [
    "Kue Coklat" => 15000,
    "Kue Keju" => 18000,
    "Kue Strawberry" => 17000,
    "Kue Vanilla" => 14000,
    "Brownies" => 20000
];

// tambah item
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $total = $harga * $jumlah;

    $_SESSION['cart'][] = [
        "nama" => $nama,
        "harga" => $harga,
        "jumlah" => $jumlah,
        "total" => $total
    ];
}

// hapus item
if(isset($_GET['hapus'])){
    unset($_SESSION['cart'][$_GET['hapus']]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

// reset
if(isset($_POST['reset'])){
    session_destroy();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Toko Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card p-4 shadow">
        <h3 class="text-center">🧁 Toko Kue Serba Mahal</h3>

        <form method="POST">
            <label>Nama Kue</label>
            <select name="nama" class="form-control" onchange="setHarga(this)">
                <?php foreach($menu as $n => $h): ?>
                    <option value="<?= $n ?>" data-harga="<?= $h ?>">
                        <?= $n ?> - Rp<?= number_format($h,0,',','.') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Harga</label>
            <input type="number" name="harga" id="harga" class="form-control">

            <label>Jumlah</label>
            <input type="number" name="jumlah" value="1" class="form-control">

            <button name="tambah" class="btn btn-success mt-2">+ Tambah</button>
        </form>

        <table class="table mt-3">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>

            <?php 
            $grand = 0;
            if(!empty($_SESSION['cart'])):
                foreach($_SESSION['cart'] as $i => $item):
                    $grand += $item['total'];
            ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><?= $item['nama'] ?></td>
                <td>Rp<?= number_format($item['harga'],0,',','.') ?></td>
                <td><?= $item['jumlah'] ?></td>
                <td>Rp<?= number_format($item['total'],0,',','.') ?></td>
                <td>
                    <a href="?hapus=<?= $i ?>" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </table>

        <h5>Grand Total: Rp<?= number_format($grand,0,',','.') ?></h5>

        <form method="POST" action="struk.php" target="_blank">
            <input type="hidden" name="grand" value="<?= $grand ?>">

            <label>Nama Kasir</label>
            <input type="text" name="kasir" class="form-control" required>

            <label>Bayar</label>
            <input type="number" name="bayar" id="bayar" class="form-control" onkeyup="hitung()">

            <label>Kembalian</label>
            <input type="number" name="kembali" id="kembali" class="form-control" readonly>

            <button class="btn btn-primary mt-2">Cetak Struk</button>
            <button name="reset" class="btn btn-danger mt-2">Reset</button>
        </form>
    </div>
</div>

<script>
function setHarga(select){
    let harga = select.options[select.selectedIndex].dataset.harga;
    document.getElementById("harga").value = harga;
}

function hitung(){
    let bayar = document.getElementById("bayar").value;
    let total = <?= $grand ?>;
    document.getElementById("kembali").value = bayar - total;
}
</script>

</body>
</html>