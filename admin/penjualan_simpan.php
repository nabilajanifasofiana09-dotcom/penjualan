<?php
include '../koneksi.php';
session_start();

// Pastikan form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tgl_jual   = $_POST['tgl_jual'];
    $id_barang  = $_POST['barang_id'];
    $jumlah     = intval($_POST['jumlah']);
    $user_id    = $_SESSION['user_id']; // pastikan user sudah login

    // Ambil harga jual barang
    $barang_query = mysqli_query($koneksi, "SELECT harga_jual FROM barang WHERE id_barang='$id_barang'");
    $barang = mysqli_fetch_assoc($barang_query);
    $harga_satuan = $barang['harga_jual'];

    $total_harga = $harga_satuan * $jumlah;

    // Simpan ke tabel penjualan (tanpa kolom jumlah karena tidak ada di db)
    mysqli_query($koneksi, "
        INSERT INTO penjualan (tgl_jual, id_barang, total_harga, user_id)
        VALUES ('$tgl_jual', '$id_barang', '$total_harga', '$user_id')
    ") or die(mysqli_error($koneksi));

    // Redirect ke daftar penjualan
    header("location:penjualan.php");
    exit;

} else {
    echo "Akses ditolak!";
}
?>
