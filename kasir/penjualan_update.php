<?php
include '../koneksi.php';
session_start();

// Cek login
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

// Cek data POST
if (!isset($_POST['id_jual'], $_POST['tgl_jual'], $_POST['barang_id'], $_POST['jumlah'])) {
    echo "Data tidak lengkap!";
    exit;
}

$id_jual = $_POST['id_jual'];
$tgl_jual = $_POST['tgl_jual'];
$barang_id = $_POST['barang_id'];
$jumlah = $_POST['jumlah'];

// Ambil harga jual barang dari database
$barang = mysqli_query($koneksi, "SELECT harga_jual FROM barang WHERE id_barang='$barang_id'");
if(mysqli_num_rows($barang) == 0){
    echo "Barang tidak ditemukan!";
    exit;
}
$b = mysqli_fetch_assoc($barang);
$total_harga = $b['harga_jual'] * $jumlah;

// Update data penjualan
$update = mysqli_query($koneksi, "
    UPDATE penjualan SET 
    tgl_jual='$tgl_jual',
    id_barang='$barang_id',
    jumlah='$jumlah',
    total_harga='$total_harga'
    WHERE id_jual='$id_jual'
");

if($update){
    header("location:penjualan.php?pesan=update_success");
    exit;
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
?>
