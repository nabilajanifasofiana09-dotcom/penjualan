<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
.btn-invoice {
    background: #ff66b2;
    color: #fff;
    border-radius: 12px;
    padding: 5px 12px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s ease;
}
.btn-invoice:hover {
    background: #e60073;
    color: #fff;
}
.table th {
    background: #ffb3d9;
    color: #660033;
    font-weight: bold;
}
.table td {
    vertical-align: middle;
}
</style>

<div class="container">

    <div class="panel">
        <div class="panel-heading main-heading">
            <h4>Daftar Penjualan</h4>
        </div>
        <div class="panel-body">
            <a href="penjualan_tambah.php" class="btn btn-add">Tambah Penjualan</a>
            <br><br>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Barang</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "
                        SELECT p.*, u.user_nama, b.nama_barang
                        FROM penjualan p
                        JOIN user u ON p.user_id = u.user_id
                        JOIN barang b ON p.id_barang = b.id_barang
                        ORDER BY p.id_jual DESC
                    ");
                    $no=1;
                    while($d = mysqli_fetch_assoc($query)){
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $d['tgl_jual'] ?></td>
                        <td><?= $d['user_nama'] ?></td>
                        <td><?= $d['nama_barang'] ?></td>
                        <td>Rp <?= number_format($d['total_harga'],0,",",".") ?></td>
                        <td>
                            <a href="penjualan_invoice.php?id=<?= $d['id_jual'] ?>" class="btn-invoice" target="_blank">Invoice</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
