<!DOCTYPE html>
<html>
<head>
    <title>Invoice Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">

    <style>
        body {
            background: #ffe6f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #a02f5f;
        }
        .container {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .panel {
            background: #fff0f6;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid #f5c0d8;
            box-shadow: 0 10px 25px rgba(240,128,177,0.1);
        }
        h2 {
            color: #d63384;
            font-weight: 700;
        }
        table {
            width: 100%;
            margin-bottom: 20px;
        }
        table th {
            width: 200px;
            padding: 10px;
            background: #d63384;
            color: white;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #f5c0d8;
        }
        .btn-primary {
            background: #d63384;
            border: none;
            border-radius: 12px;
            padding: 8px 20px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #a02f5f;
        }
    </style>
</head>
<body>

<?php
session_start();
include '../koneksi.php';

if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

if (!isset($_GET['id'])) {
    echo "<div class='container'><div class='alert alert-danger'>ID tidak ditemukan!</div></div>";
    exit;
}

$id = intval($_GET['id']);

$jual = mysqli_query($koneksi, "
    SELECT penjualan.*, user.user_nama, barang.nama_barang
    FROM penjualan
    INNER JOIN user ON penjualan.user_id = user.user_id
    LEFT JOIN barang ON penjualan.id_barang = barang.id_barang
    WHERE penjualan.id_jual='$id'
");

if (mysqli_num_rows($jual) == 0) {
    echo "<div class='container'><div class='alert alert-danger'>Data tidak ditemukan!</div></div>";
    exit;
}

$j = mysqli_fetch_assoc($jual);
?>

<div class="container">
    <div class="panel">

        <center><h2>INVOICE PENJUALAN</h2></center>

        <a href="penjualan_invoice_cetak.php?id=<?= $id; ?>" 
           target="_blank" 
           class="btn btn-primary pull-right">Cetak</a>

        <br><br>

        <table>
            <tr>
                <th>No. Invoice</th>
                <td>INV-<?= str_pad($j['id_jual'],4,"0",STR_PAD_LEFT); ?></td>
            </tr>
            <tr>
                <th>Tanggal Jual</th>
                <td><?= date('d-m-Y', strtotime($j['tgl_jual'])); ?></td>
            </tr>
            <tr>
                <th>Kasir</th>
                <td><?= htmlspecialchars($j['user_nama']); ?></td>
            </tr>
            <tr>
                <th>Barang</th>
                <td><?= htmlspecialchars($j['nama_barang']); ?></td>
            </tr>
            <tr>
                <th>Total Harga</th>
                <td><strong>Rp <?= number_format($j['total_harga'],0,",","."); ?></strong></td>
            </tr>
        </table>

        <br>
        <center><i>"Terima Kasih Atas Kepercayaan Anda"</i></center>

    </div>
</div>

</body>
</html>
