<?php
session_start();

$kasir = $_POST['kasir'];
$grand = $_POST['grand'];
$bayar = $_POST['bayar'];
$kembali = $_POST['kembali'];
$tanggal = date("d/m/Y H:i:s");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk</title>
    <style>
        body { font-family: monospace; }
        .struk {
            width: 300px;
            margin: auto;
        }
        hr { border: 1px dashed black; }
    </style>
</head>
<body onload="window.print()">

<div class="struk">
    <center>
        <h3>🧁 Toko Kue Serba Mahal</h3>
        <p>================================</p>
    </center>

    <p>Tanggal : <?= $tanggal ?></p>
    <p>Kasir   : <?= $kasir ?></p>

    <hr>

    <?php foreach($_SESSION['cart'] as $item): ?>
        <p><?= $item['nama'] ?></p>
        <p><?= $item['jumlah'] ?> x Rp<?= number_format($item['harga'],0,',','.') ?>
        = Rp<?= number_format($item['total'],0,',','.') ?></p>
    <?php endforeach; ?>

    <hr>

    <p>Total      : Rp<?= number_format($grand,0,',','.') ?></p>
    <p>Bayar      : Rp<?= number_format($bayar,0,',','.') ?></p>
    <p>Kembalian  : Rp<?= number_format($kembali,0,',','.') ?></p>

    <hr>

    <center>Terima Kasih datang kembali</center>
</div>

</body>
</html>