<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
body{
    background:#e9cfd6;
}

/* Card utama */
.card-custom{
    background:#ead7dd;
    border-radius:25px;
    padding:40px 50px; /* padding kiri-kanan lebih lega */
    margin-top:50px;    /* jarak atas lebih luas */
    margin-bottom:50px; /* jarak bawah juga */
    box-shadow:0 0 0 1px rgba(200,150,160,0.3);
}

/* Judul */
.title-page{
    color:#c24b86;
    font-weight:600;
    margin-bottom: 25px; /* jarak bawah judul */
}

/* Tombol tambah */
.btn-pink{
    background:#d65a9e;
    color:white;
    border:none;
    border-radius:20px;
    padding:8px 20px;
    font-size:14px;
    margin-left: 10px; /* jarak dari judul kalau horizontal */
}
.btn-pink:hover{
    background:#bf4a8a;
    color:white;
}

/* Wrapper tombol dan judul */
.header-flex{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px; /* jarak bawah */
}

/* Table */
.table{
    border-radius:15px;
    overflow:hidden;
}

.table thead{
    background:#c24b86;
    color:white;
}

.table thead th{
    border:none !important;
    text-align:center;
    padding: 14px 12px;
}

.table tbody td{
    text-align:center;
    vertical-align:middle;
    padding: 14px 12px;
}

.table tbody tr:nth-child(even){
    background:#d9d9d9;
}

/* Tombol aksi */
.btn-action{
    border:none;
    border-radius:20px;
    padding:6px 18px;
    font-size:14px;
    color:white;
    margin-right: 8px; /* jarak antar tombol */
}

.btn-edit{
    background:#c24b86;
}

.btn-hapus{
    background:#ff4d6d;
}

.btn-edit:hover{
    background:#a63d73;
}

.btn-hapus:hover{
    background:#e60039;
}
</style>

<div class="container">

    <div class="card-custom">

        <div class="header-flex">
            <h4 class="title-page">Data Barang</h4>
            <a href="barang_tambah.php" class="btn btn-pink">Tambah</a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Opsi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $no = 1;
            $data = mysqli_query($koneksi,"SELECT * FROM barang ORDER BY id_barang DESC");
            while($d = mysqli_fetch_array($data)){
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['id_barang'] ?></td>
                    <td><?= $d['nama_barang'] ?></td>
                    <td>Rp <?= number_format($d['harga_beli'],0,",",".") ?></td>
                    <td>Rp <?= number_format($d['harga_jual'],0,",",".") ?></td>
                    <td><?= $d['stok'] ?></td>
                    <td>
                        <a href="barang_edit.php?id=<?= $d['id_barang']; ?>" 
                           class="btn btn-action btn-edit">Edit</a>
                        <a href="barang_hapus.php?id=<?= $d['id_barang']; ?>" 
                           class="btn btn-action btn-hapus"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
