<?php
include "../koneksi.php";

$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $nama_barang = $_POST['nama_barang'];
    $harga_beli  = $_POST['harga_beli'];
    $harga_jual  = $_POST['harga_jual'];
    $stok        = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE barang SET 
        nama_barang='$nama_barang',
        harga_beli='$harga_beli',
        harga_jual='$harga_jual',
        stok='$stok'
    WHERE id_barang='$id'");

    header("Location: barang.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #ffeef6; 
            margin: 0;
            padding: 0;
        }

        .container{
            width: 400px;
            margin: 60px auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(255, 140, 180, 0.3);
            border: 2px solid #ffb6d9;
        }

        h2{
            text-align: center;
            color: #d45a86;
            margin-bottom: 20px;
        }

        label{
            font-weight: bold;
            color: #d45a86;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1.5px solid #ffb6d9;
            border-radius: 8px;
            outline: none;
        }

        input:focus{
            border-color: #ff6faa;
            box-shadow: 0 0 5px rgba(255, 110, 165, 0.4);
        }

        button{
            width: 100%;
            padding: 12px;
            border: none;
            background: #ff6faa;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover{
            background: #e25492;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Barang</h2>

    <form method="post">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="<?= $d['nama_barang']; ?>" required>

        <label>Harga Beli</label>
        <input type="number" name="harga_beli" value="<?= $d['harga_beli']; ?>" required>

        <label>Harga Jual</label>
        <input type="number" name="harga_jual" value="<?= $d['harga_jual']; ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" value="<?= $d['stok']; ?>" required>

        <button name="update">Update</button>
    </form>
</div>

</body>
</html>
