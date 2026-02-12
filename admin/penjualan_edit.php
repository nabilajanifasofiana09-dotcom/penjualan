<?php
include 'header.php';
include '../koneksi.php';

// Cek login
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

// Ambil id_jual dari URL
if (!isset($_GET['id'])) {
    echo "<div class='container'><div class='alert alert-danger'>ID Penjualan tidak ditemukan!</div></div>";
    exit;
}

$id_jual = $_GET['id'];

// Ambil data penjualan beserta nama barang dan user
$query = mysqli_query($koneksi, "
    SELECT p.*, b.nama_barang, b.harga_jual, u.user_nama
    FROM penjualan p
    LEFT JOIN barang b ON p.id_barang = b.id_barang
    LEFT JOIN user u ON p.user_id = u.user_id
    WHERE p.id_jual='$id_jual'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<div class='container'><div class='alert alert-danger'>Data penjualan tidak ditemukan!</div></div>";
    exit;
}
?>

<style>
body {
    background: #ffe6f0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #8b2f5f;
}
.container {
    margin-top: 50px;
    margin-bottom: 50px;
}
.card-custom {
    background: #fff0f7;
    border-radius: 24px;
    padding: 40px 50px;
    box-shadow: 0 15px 35px rgba(203,75,140,0.08);
    border: 1px solid #f5c7d7;
    max-width: 600px;
    margin: auto;
}
h4 {
    color: #c84b8c;
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
}
label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: #8b2f5f;
}
input, select {
    width: 100%;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid #f5c7d7;
    margin-bottom: 20px;
    font-size: 16px;
    color: #8b2f5f;
    box-sizing: border-box;
}
input[type="submit"] {
    background: #c84b8c;
    color: white;
    border: none;
    cursor: pointer;
    font-weight: 700;
    transition: all 0.3s ease;
    padding: 12px 0;
    border-radius: 20px;
}
input[type="submit"]:hover {
    background: #a43a70;
    box-shadow: 0 5px 15px rgba(164,58,112,0.4);
    transform: translateY(-2px);
}
.btn-back {
    display: inline-block;
    margin-bottom: 20px;
    background: #c84b8c;
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-back:hover {
    background: #a43a70;
    box-shadow: 0 5px 15px rgba(164,58,112,0.4);
    transform: translateY(-2px);
    color: white;
}
</style>

<div class="container">
    <div class="card-custom">

        <h4>Edit Penjualan</h4>

        <a href="penjualan.php" class="btn-back">Kembali</a>

        <form method="post" action="penjualan_update.php">

            <input type="hidden" name="id_jual" value="<?= $data['id_jual'] ?>">

            <label for="tgl_jual">Tanggal Jual</label>
            <input type="date" id="tgl_jual" name="tgl_jual" required value="<?= $data['tgl_jual'] ?>">

            <label for="barang_id">Nama Barang</label>
            <select id="barang_id" name="barang_id" required>
                <option value="">- Pilih Barang -</option>
                <?php
                $barang_list = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");
                while ($b = mysqli_fetch_assoc($barang_list)) {
                    $selected = ($b['id_barang'] == $data['id_barang']) ? "selected" : "";
                    echo '<option value="' . $b['id_barang'] . '" ' . $selected . '>' . htmlspecialchars($b['nama_barang']) . '</option>';
                }
                ?>
            </select>

            <label for="jumlah">Jumlah</label>
            <?php
                // Hitung jumlah barang = total_harga / harga_jual
                $jumlah = ($data['harga_jual'] > 0) ? ($data['total_harga'] / $data['harga_jual']) : 0;
            ?>
            <input type="number" id="jumlah" name="jumlah" min="1" value="<?= $jumlah ?>" required>

            <input type="submit" value="Simpan Perubahan">
        </form>

    </div>
</div>
