<?php
include '../koneksi.php';
session_start();

// Cek login
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

// Cek apakah id dikirim
if (!isset($_GET['id'])) {
    header("location:penjualan.php");
    exit;
}

$id = intval($_GET['id']); // amankan id jadi integer

// Hapus data berdasarkan id_jual
mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_jual='$id'");

// Redirect kembali
header("location:penjualan.php?pesan=hapus_berhasil");
exit;
?>
