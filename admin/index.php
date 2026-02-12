<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
body{
    background:#fff0f6;
}

/* Card Dashboard */
.dashboard-card{
    display:block;
    text-decoration:none;
    color:inherit;
    transition:all .3s ease;
}
.dashboard-card:hover{
    transform:translateY(-8px) scale(1.03);
    box-shadow:0 15px 30px rgba(255,105,180,.35);
    text-decoration:none;
    color:#fff;
}
.dashboard-card:active{
    transform:scale(.97);
}

.panel{
    border-radius:12px;
    border-color:#ffb6d9 !important;
}

.panel-heading{
    border-radius:12px;
}

/* Heading utama */
.main-heading{
    background:#ff66b2 !important;
    color:white !important;
    font-weight:bold;
}

/* Alert Welcome */
.alert-pink{
    background:#ffcce6;
    color:#99004d;
    border:none;
}

/* Table Header */
.table-header{
    background:#ffb3d9;
    color:#660033;
}
</style>

<div class="container">

    <!-- Welcome -->
    <div class="alert alert-pink text-center">
        <h4><b>Selamat Datang Admin!</b> di Sistem Informasi Penjualan Supermarket</h4>
    </div>

    <!-- Dashboard -->
    <div class="panel">
        <div class="panel-heading main-heading">
            <h4>Dashboard Admin</h4>
        </div>

        <div class="panel-body">
            <div class="row">

                <!-- Total User -->
                <div class="col-md-3">
                    <a href="user.php" class="dashboard-card">
                        <div class="panel" style="background:#ff66b2;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-user"></i>
                                    <span class="pull-right">
                                        <?php
                                        $u = mysqli_query($koneksi,"SELECT COUNT(*) as total FROM user");
                                        $dataUser = mysqli_fetch_assoc($u);
                                        echo $dataUser['total'];
                                        ?>
                                    </span>
                                </h1>
                                Total User
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Barang -->
                <div class="col-md-3">
                    <a href="barang.php" class="dashboard-card">
                        <div class="panel" style="background:#ff4da6;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-modal-window"></i>
                                    <span class="pull-right">
                                        <?php
                                        $p = mysqli_query($koneksi,"SELECT COUNT(*) as total FROM barang");
                                        $dataBarang = mysqli_fetch_assoc($p);
                                        echo $dataBarang['total'];
                                        ?>
                                    </span>
                                </h1>
                                Total Barang
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Transaksi -->
                <div class="col-md-3">
                    <a href="penjualan.php" class="dashboard-card">
                        <div class="panel" style="background:#ff3385;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-shopping-cart"></i>
                                    <span class="pull-right">
                                        <?php
                                        $t = mysqli_query($koneksi,"SELECT COUNT(*) as total FROM penjualan");
                                        $dataTransaksi = mysqli_fetch_assoc($t);
                                        echo $dataTransaksi['total'];
                                        ?>
                                    </span>
                                </h1>
                                Total Transaksi
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Pendapatan -->
                <div class="col-md-3">
                    <a href="penjualan.php" class="dashboard-card">
                        <div class="panel" style="background:#e60073;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-usd"></i>
                                    <span class="pull-right">
                                        <?php
                                        $total = mysqli_query($koneksi,"SELECT SUM(total_harga) AS total FROM penjualan");
                                        $row = mysqli_fetch_assoc($total);
                                        echo "Rp ".number_format($row['total'],0,",",".");
                                        ?>
                                    </span>
                                </h1>
                                Total Pendapatan
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- Riwayat Penjualan -->
    <div class="panel">
        <div class="panel-heading main-heading">
            <h4>Riwayat Penjualan Terakhir</h4>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr class="table-header">
                    <th>NO</th>
                    <th>Nama User</th>
                    <th>Nama Barang</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,"
                    SELECT penjualan.*, user.user_nama, barang.nama_barang
                    FROM penjualan
                    JOIN user ON penjualan.user_id = user.user_id
                    JOIN barang ON penjualan.id_barang = barang.id_barang
                    ORDER BY penjualan.id_jual DESC
                    LIMIT 10
                ");

                $no=1;
                while($d=mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['user_nama'] ?></td>
                    <td><?= $d['nama_barang'] ?></td>
                     <td>Rp <?= number_format($d['total_harga'],0,",",".") ?></td>
                    <td><?= $d['tgl_jual'] ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
