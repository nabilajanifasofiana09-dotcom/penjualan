<?php
include '../koneksi.php';
session_start();

if (!isset($_GET['id'])) {
    echo "ID transaksi tidak ditemukan!";
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "
    SELECT p.*, u.user_nama, b.nama_barang, b.harga_jual
    FROM penjualan p
    JOIN user u ON p.user_id = u.user_id
    JOIN barang b ON p.id_barang = b.id_barang
    WHERE p.id_jual='$id'
");
$data = mysqli_fetch_assoc($query);
if (!$data) { echo "Transaksi tidak ditemukan!"; exit; }

$jumlah = $data['total_harga'] / $data['harga_jual'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $data['id_jual'] ?></title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <style>
        body { font-family:sans-serif; background:#fff0f6; color:#8b2f5f; }
        .invoice-box { max-width:800px; margin:auto; padding:30px; border:1px solid #f5c7d7; border-radius:15px; background:#fff0f7; }
        h2 { text-align:center; color:#c84b8c; margin-bottom:20px; }
        table { width:100%; border-collapse:collapse; margin-bottom:20px; }
        table th, table td { border:1px solid #f5c7d7; padding:10px; }
        table th { background:#ffcce6; color:#660033; }
        .print-btn { display:block; margin:auto; padding:10px 25px; background:#c84b8c; color:#fff; border:none; border-radius:20px; font-weight:bold; cursor:pointer; }
        .print-btn:hover { background:#a43a70; }
    </style>
</head>
<body>
<div class="invoice-box">
    <h2>Invoice Penjualan</h2>
    <p><b>No. Invoice:</b> <?= $data['id_jual'] ?></p>
    <p><b>Tanggal:</b> <?= $data['tgl_jual'] ?></p>
    <p><b>Kasir:</b> <?= $data['user_nama'] ?></p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Harga Satuan</th>
            <th>Jumlah</th>
            <th>Total</th>
        </tr>
        <tr>
            <td>1</td>
            <td><?= htmlspecialchars($data['nama_barang']) ?></td>
            <td>Rp <?= number_format($data['harga_jual'],0,",",".") ?></td>
            <td><?= $jumlah ?></td>
            <td>Rp <?= number_format($data['total_harga'],0,",",".") ?></td>
        </tr>
        <tr>
            <td colspan="4" style="text-align:right; font-weight:bold;">Grand Total</td>
            <td>Rp <?= number_format($data['total_harga'],0,",",".") ?></td>
        </tr>
    </table>

    <button class="print-btn" onclick="window.print()">Cetak Invoice</button>
</div>
</body>
</html>
