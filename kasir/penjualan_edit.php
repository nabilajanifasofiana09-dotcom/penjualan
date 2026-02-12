<?php
include 'header.php';
include '../koneksi.php';
session_start();

// Cek login
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

// Cek id_jual
if (!isset($_GET['id_jual'])) {
    echo "<div class='container'><div class='alert alert-danger'>ID Penjualan tidak ditemukan!</div></div>";
    exit;
}

$id_jual = $_GET['id_jual'];

// Ambil data penjualan
$penjualan_query = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_jual='$id_jual'");
if(mysqli_num_rows($penjualan_query) == 0){
    echo "<div class='container'><div class='alert alert-danger'>Data penjualan tidak ditemukan!</div></div>";
    exit;
}
$penjualan = mysqli_fetch_assoc($penjualan_query);
?>

<style>
body {
    background: #fff0f6;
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
            <input type="hidden" name="id_jual" value="<?= $penjualan['id_jual'] ?>">

            <label for="tgl_jual">Tanggal Jual</label>
            <input type="date" id="tgl_jual" name="tgl_jual" required value="<?= $penjualan['tgl_jual'] ?>">

            <label for="barang_id">Nama Barang</label>
            <select id="barang_id" name="barang_id" required>
                <option value="">- Pilih Barang -</option>
                <?php
                $barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");
                while($b = mysqli_fetch_assoc($barang)){
                    $selected = ($b['id_barang'] == $penjualan['id_barang']) ? "selected" : "";
                    echo '<option value="'.$b['id_barang'].'" '.$selected.'>'.$b['nama_barang'].'</option>';
                }
                ?>
            </select>

            <label for="jumlah">Jumlah</label>
            <input type="number" id="jumlah" name="jumlah" min="1" required value="<?= $penjualan['jumlah'] ?>">

            <label for="total_harga">Total Harga</label>
            <input type="number" id="total_harga" name="total_harga" readonly value="<?= $penjualan['total_harga'] ?>">

            <input type="submit" value="Simpan">
        </form>
    </div>
</div>

<script>
// Update total_harga otomatis saat barang atau jumlah berubah
const barangSelect = document.getElementById('barang_id');
const jumlahInput = document.getElementById('jumlah');
const totalHargaInput = document.getElementById('total_harga');

barangSelect.addEventListener('change', updateTotal);
jumlahInput.addEventListener('input', updateTotal);

function updateTotal(){
    const barangId = barangSelect.value;
    const jumlah = parseInt(jumlahInput.value) || 0;

    if(!barangId) {
        totalHargaInput.value = 0;
        return;
    }

    // Ambil harga barang via AJAX
    fetch('get_harga.php?id=' + barangId)
    .then(response => response.json())
    .then(data => {
        const harga = parseInt(data.harga_jual);
        totalHargaInput.value = harga * jumlah;
    });
}
</script>

<?php include 'footer.php'; ?>
