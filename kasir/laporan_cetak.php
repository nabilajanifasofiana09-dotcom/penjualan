<?php
include '../koneksi.php';

if(!isset($_GET['tgl1'], $_GET['tgl2'])){
    echo "Tanggal tidak lengkap!";
    exit;
}

$tgl1 = $_GET['tgl1'];
$tgl2 = $_GET['tgl2'];
$query = mysqli_query($koneksi,"
    SELECT p.*, u.user_nama, b.nama_barang
    FROM penjualan p
    JOIN user u ON p.user_id = u.user_id
    JOIN barang b ON p.id_barang = b.id_barang
    WHERE p.tgl_jual BETWEEN '$tgl1' AND '$tgl2'
    ORDER BY p.id_jual DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Penjualan</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <style>
        body { font-family:sans-serif; background:#fff0f6; color:#8b2f5f; }
        h2 { text-align:center; color:#c84b8c; margin-bottom:20px; }
        table { width:100%; border-collapse:collapse; }
        table th, table td { border:1px solid #f5c7d7; padding:10px; }
        table th { background:#ffcce6; color:#660033; }
    </style>
</head>
<body>
    <h2>Laporan Penjualan Kasir</h2>
    <p><b>Periode:</b> <?= $tgl1 ?> s/d <?= $tgl2 ?></p>
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Barang</th>
            <th>Total Harga</th>
        </tr>
        <?php
        $no=1;
        $grand_total=0;
        while($d=mysqli_fetch_assoc($query)){
            $grand_total += $d['total_harga'];
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['tgl_jual'] ?></td>
            <td><?= $d['user_nama'] ?></td>
            <td><?= $d['nama_barang'] ?></td>
            <td>Rp <?= number_format($d['total_harga'],0,",",".") ?></td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="4" style="text-align:right; font-weight:bold;">Total Pendapatan</td>
            <td>Rp <?= number_format($grand_total,0,",",".") ?></td>
        </tr>
    </table>
    <script>
        window.print();
    </script>
</body>
</html>
