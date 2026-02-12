<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
body { background:#fff0f6; color:#8b2f5f; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.panel { border-radius:12px; border:1px solid #f5c7d7; background:#fff0f7; box-shadow:0 10px 25px rgba(203,75,140,0.08); margin-bottom:30px; }
.panel-heading { background:#ff66b2; color:white; font-weight:bold; border-radius:12px 12px 0 0; padding:12px 15px; }

.table th { background:#ffb3d9; color:#660033; font-weight:bold; }
.table td { vertical-align:middle; }

.btn-print { background:#c84b8c; color:#fff; padding:8px 20px; border-radius:20px; font-weight:bold; text-decoration:none; margin-right:5px; transition:all 0.3s ease; }
.btn-print:hover { background:#a43a70; color:#fff; }

.btn-reset { background:#ff66b2; color:#fff; padding:8px 20px; border-radius:20px; font-weight:bold; text-decoration:none; transition:all 0.3s ease; }
.btn-reset:hover { background:#e60073; color:#fff; }
</style>

<div class="container">

    <div class="panel">
        <div class="panel-heading main-heading">
            <h4>Laporan Penjualan Kasir</h4>
        </div>
        <div class="panel-body">

            <!-- Form filter tanggal -->
            <form method="get" class="form-inline" style="margin-bottom:20px;">
                <label>Dari: </label>
                <input type="date" name="tgl1" value="<?= isset($_GET['tgl1']) ? $_GET['tgl1'] : '' ?>" required>
                <label>Sampai: </label>
                <input type="date" name="tgl2" value="<?= isset($_GET['tgl2']) ? $_GET['tgl2'] : '' ?>" required>
                <input type="submit" value="Filter" class="btn btn-print">
                <a href="laporan.php" class="btn btn-reset">Reset</a>
            </form>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Barang</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $where = "";
                if(isset($_GET['tgl1'], $_GET['tgl2'])){
                    $tgl1 = $_GET['tgl1'];
                    $tgl2 = $_GET['tgl2'];
                    $where = "WHERE p.tgl_jual BETWEEN '$tgl1' AND '$tgl2'";
                }

                $query = mysqli_query($koneksi,"
                    SELECT p.*, u.user_nama, b.nama_barang
                    FROM penjualan p
                    JOIN user u ON p.user_id = u.user_id
                    JOIN barang b ON p.id_barang = b.id_barang
                    $where
                    ORDER BY p.id_jual DESC
                ");
                $no = 1;
                $grand_total = 0;
                while($d = mysqli_fetch_assoc($query)){
                    $grand_total += $d['total_harga'];
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $d['tgl_jual'] ?></td>
                        <td><?= $d['user_nama'] ?></td>
                        <td><?= $d['nama_barang'] ?></td>
                        <td>Rp <?= number_format($d['total_harga'],0,",",".") ?></td>
                    </tr>
                <?php } ?>
                    <tr>
                        <td colspan="4" style="text-align:right; font-weight:bold;">Total Pendapatan</td>
                        <td>Rp <?= number_format($grand_total,0,",",".") ?></td>
                    </tr>
                </tbody>
            </table>

            <?php
            // Tombol cetak muncul hanya jika ada filter
            if(isset($_GET['tgl1'], $_GET['tgl2'])) {
                echo '<a href="laporan.php?tgl1='.$tgl1.'&tgl2='.$tgl2.'" target="_blank" class="btn btn-print">Cetak Laporan</a>';
            }
            ?>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
