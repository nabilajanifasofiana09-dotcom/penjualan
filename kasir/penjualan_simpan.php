<?php
include '../koneksi.php';
session_start();

// Cek login
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

// Validasi POST
if(!isset($_POST['tgl_jual'], $_POST['barang_id'], $_POST['jumlah'])){
    echo "Data tidak lengkap!";
    exit;
}

$tgl_jual = $_POST['tgl_jual'];
$barang_id = $_POST['barang_id'];
$jumlah = $_POST['jumlah'];
$user_id = $_SESSION['user_id']; // ambil dari session kasir

// Ambil harga jual barang
$barang = mysqli_query($koneksi,"SELECT harga_jual FROM barang WHERE id_barang='$barang_id'");
if(mysqli_num_rows($barang)==0){
    echo "Barang tidak ditemukan!";
    exit;
}
$b = mysqli_fetch_assoc($barang);

// Hitung total harga
$total_harga = $b['harga_jual'] * $jumlah;

// Simpan ke database TANPA kolom jumlah
$simpan = mysqli_query($koneksi,"
    INSERT INTO penjualan (tgl_jual, id_barang, total_harga, user_id)
    VALUES ('$tgl_jual','$barang_id','$total_harga','$user_id')
");

if($simpan){
    header("location:penjualan.php?pesan=simpan_success");
    exit;
} else {
    echo "Gagal menyimpan: ".mysqli_error($koneksi);
}
?>
