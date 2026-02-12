<?php
include '../koneksi.php';
session_start();

$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

$where = "";
if ($tgl_awal && $tgl_akhir) {
    $where = "WHERE p.tgl_jual BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$query = mysqli_query($koneksi, "
    SELECT p.*, b.nama_barang, u.user_nama
    FROM penjualan p
    LEFT JOIN barang b ON p.id_barang = b.id_barang
    LEFT JOIN user u ON p.user_id = u.user_id
    $where
    ORDER BY p.id_jual DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; color:#8b2f5f; }
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        table th, table td { border:1px solid #f5c7d7; padding:8px; text-align:center; }
        table th { background:#c84b8c; color:white; }
        table tr:nth-child(even) td { background:#ffe6f3; }
        table tr:hover td { background:#ffd6eb; }
        h2 { text-align:center; color:#c84b8c; }
    </style>
</head>
<body onload="window.print()">

<h2>Laporan Penjualan</h2>
<p><b>Periode:</b> <?= $tgl_awal ?> s/d <?= $tgl_akhir ?></p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Invoice</th>
            <th>Tanggal Jual</th>
            <th>Kasir</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no=1;
        $grand_total = 0;
        while($row = mysqli_fetch_assoc($query)) {
            $grand_total += $row['total_harga'];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>INV-<?= $row['id_jual'] ?></td>
                <td><?= $row['tgl_jual'] ?></td>
                <td><?= $row['user_nama'] ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td>Rp <?= number_format($row['total_harga'],0,",",".") ?></td>
            </tr>
        <?php } ?>
        <tr>
            <td colspan="6" style="text-align:right;font-weight:bold;">Grand Total</td>
            <td style="font-weight:bold;">Rp <?= number_format($grand_total,0,",",".") ?></td>
        </tr>
    </tbody>
</table>

</body>
</html>
