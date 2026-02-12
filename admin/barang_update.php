<?php
include '../koneksi.php';

if (!isset($_POST['update'])) {
    header("Location: barang.php");
    exit;
}

$id_barang   = (int) $_POST['id_barang'];
$nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
$harga_beli  = (int) $_POST['harga_beli'];
$harga_jual  = (int) $_POST['harga_jual'];
$stok        = (int) $_POST['stok'];

$sql = "UPDATE barang SET 
            nama_barang = '$nama_barang',
            harga_beli  = $harga_beli,
            harga_jual  = $harga_jual,
            stok        = $stok
        WHERE id_barang = $id_barang";

if (mysqli_query($koneksi, $sql)) {
    header("Location: barang.php?msg=updated");
    exit;
} else {
    echo "Error saat update: " . mysqli_error($koneksi);
}
?>
