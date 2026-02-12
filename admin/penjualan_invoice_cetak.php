<?php
include '../koneksi.php';
session_start();

if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID Penjualan tidak ditemukan!";
    exit;
}

$id_jual = intval($_GET['id']);

$query = mysqli_query($koneksi, "
    SELECT p.*, b.nama_barang, b.harga_jual, u.user_nama
    FROM penjualan p
    JOIN barang b ON p.id_barang = b.id_barang
    JOIN user u ON p.user_id = u.user_id
    WHERE p.id_jual = '$id_jual'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data penjualan tidak ditemukan!";
    exit;
}

// Hitung jumlah (dibulatkan)
$jumlah = ($data['harga_jual'] > 0) 
          ? round($data['total_harga'] / $data['harga_jual']) 
          : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice Penjualan #<?= str_pad($data['id_jual'],4,"0",STR_PAD_LEFT); ?></title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            color: #8b2f5f;
            background: #fff0f6;
        }
        .invoice-box {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            border: 1px solid #f5c7d7;
            border-radius: 20px;
            background: #fff0f7;
            box-shadow: 0 10px 25px rgba(203,75,140,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #c84b8c;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table th, table td {
            border: 1px solid #f5c7d7;
            padding: 10px;
            text-align: center;
        }
        table th {
            background: #ffcce6;
            color: #660033;
        }
        .total-row {
            font-weight: bold;
            background: #ffe6f3;
        }
        .print-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 25px;
            background: #c84b8c;
            color: #fff;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }
        .print-btn:hover {
            background: #a43a70;
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <h2>INVOICE PENJUALAN</h2>

    <p><b>No. Invoice:</b> INV-<?= str_pad($data['id_jual'],4,"0",STR_PAD_LEFT); ?></p>
    <p><b>Tanggal:</b> <?= date('d-m-Y', strtotime($data['tgl_jual'])); ?></p>
    <p><b>Kasir:</b> <?= htmlspecialchars($data['user_nama']); ?></p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total</th>
        </tr>
        <tr>
            <td>1</td>
            <td><?= htmlspecialchars($data['nama_barang']); ?></td>
            <td>Rp <?= number_format($data['harga_jual'],0,",","."); ?></td>
            <td><?= $jumlah; ?></td>
            <td>Rp <?= number_format($data['total_harga'],0,",","."); ?></td>
        </tr>
        <tr class="total-row">
            <td colspan="4">Grand Total</td>
            <td>Rp <?= number_format($data['total_harga'],0,",","."); ?></td>
        </tr>
    </table>

    <button class="print-btn" onclick="window.print()">Cetak Invoice</button>
</div>

</body>
</html>
