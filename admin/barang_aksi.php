<?php
include '../koneksi.php';

/* ===================== UPDATE ===================== */
if (isset($_POST['action']) && $_POST['action'] === 'update') {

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

    if (!mysqli_query($koneksi, $sql)) {
        die("Error: gagal update data — " . mysqli_error($koneksi));
    }

    header("Location: barang.php?msg=updated");
    exit;
}

/* ===================== DELETE ===================== */
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $sql = "DELETE FROM barang WHERE id_barang = $id";

    if (!mysqli_query($koneksi, $sql)) {
        die("Error: gagal hapus data — " . mysqli_error($koneksi));
    }

    header("Location: barang.php?msg=deleted");
    exit;
}

/* ===================== ADD ===================== */
if (isset($_POST['action']) && $_POST['action'] === 'add') {

    $id_barang   = (int) $_POST['id_barang'];
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga_beli  = (int) $_POST['harga_beli'];
    $harga_jual  = (int) $_POST['harga_jual'];
    $stok        = (int) $_POST['stok'];

    // cek duplikat ID
    $cek = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang = $id_barang");
    if (mysqli_num_rows($cek) > 0) {
        die("ID barang sudah ada!");
    }

    $sql = "INSERT INTO barang (id_barang, nama_barang, harga_beli, harga_jual, stok)
            VALUES ($id_barang, '$nama_barang', $harga_beli, $harga_jual, $stok)";

    if (!mysqli_query($koneksi, $sql)) {
        die("Error: gagal tambah data — " . mysqli_error($koneksi));
    }

    header("Location: barang.php?msg=added");
    exit;
}

/* ===================== DEFAULT ===================== */
header("Location: barang.php");
exit;
?>
