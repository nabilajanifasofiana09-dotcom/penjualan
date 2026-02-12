<?php 
include 'header.php';
include '../koneksi.php';
// Cek login
if($_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit;
}

// Ambil user_id dari session
$kasir_id = $_SESSION['user_id'];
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
        <h4><b>Selamat Datang Kasir!</b> di Sistem Informasi Penjualan Supermarket</h4>
    </div>

    <!-- Dashboard -->
    <div class="panel">
        <div class="panel-heading main-heading">
            <h4>Dashboard Kasir</h4>
        </div>

        <div class="panel-body">
            <div class="row">

                <!-- Total Barang -->
                <div class="col-md-4">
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

                <!-- Total Transaksi Kasir -->
                <div class="col-md-4">
                    <a href="penjualan.php" class="dashboard-card">
                        <div class="panel" style="background:#ff3385;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-shopping-cart"></i>
                                    <span class="pull-right">
                                        <?php
                                        $t = mysqli_query($koneksi,"SELECT COUNT(*) as total FROM penjualan WHERE user_id='$kasir_id'");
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

                <!-- Total Pendapatan Kasir -->
                <div class="col-md-4">
                    <a href="penjualan.php" class="dashboard-card">
                        <div class="panel" style="background:#e60073;color:#fff;">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-usd"></i>
                                    <span class="pull-right">
                                        <?php
                                        $total = mysqli_query($koneksi,"SELECT SUM(total_harga) AS total FROM penjualan WHERE user_id='$kasir_id'");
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

    <!-- Riwayat Penjualan Kasir -->
    <div class="panel">
        <div class="panel-heading main-heading">
            <h4>Riwayat Penjualan Anda</h4>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr class="table-header">
                    <th>NO</th>
                    <th>Nama Barang</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,"
                    SELECT penjualan.*, barang.nama_barang
                    FROM penjualan
                    JOIN barang ON penjualan.id_barang = barang.id_barang
                    WHERE penjualan.user_id='$kasir_id'
                    ORDER BY penjualan.id_jual DESC
                    LIMIT 10
                ");

                $no=1;
                while($d=mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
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
