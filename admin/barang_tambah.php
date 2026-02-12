<?php 
include '../koneksi.php';
include 'header.php';

if (isset($_POST['save'])) {
    $id_barang   = $_POST['id_barang'];
    $nama_barang = $_POST['nama_barang'];
    $harga_beli  = $_POST['harga_beli'];
    $harga_jual  = $_POST['harga_jual'];
    $stok        = $_POST['stok'];

    mysqli_query($koneksi,
        "INSERT INTO barang (id_barang, nama_barang, harga_beli, harga_jual, stok)
         VALUES ('$id_barang', '$nama_barang', '$harga_beli', '$harga_jual', '$stok')"
    );

    header("location: barang.php");
}
?>

<div class="container mt-4">
    <h3>Tambah Barang</h3>

    <form method="post" class="mt-3">

        <label>ID Barang</label>
        <input type="number" name="id_barang" class="form-control mb-3" required>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control mb-3" required>

        <label>Harga Beli</label>
        <input type="number" name="harga_beli" class="form-control mb-3" required>

        <label>Harga Jual</label>
        <input type="number" name="harga_jual" class="form-control mb-3" required>

        <label>Stok</label>
        <input type="number" name="stok" class="form-control mb-3" required>

        <button name="save" class="btn btn-primary">Simpan</button>
        <a href="barang.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
