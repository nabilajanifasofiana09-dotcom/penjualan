<?php include 'header.php'; ?>
<?php include '../koneksi.php'; ?>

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
    }
    .title-page {
        color: #c84b8c;
        font-weight: 700;
        font-size: 24px;
        margin-bottom: 30px;
    }
    .btn-pink {
        background: #c84b8c;
        color: white;
        border: none;
        border-radius: 20px;
        padding: 8px 24px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        float: right;
        margin-bottom: 20px;
        text-decoration: none;
        display: inline-block;
    }
    .btn-pink:hover {
        background: #a43a70;
        box-shadow: 0 5px 15px rgba(164,58,112,0.4);
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 15px;
        overflow: hidden;
        background: #ffe6f7;
        box-shadow: 0 0 0 1px #f5c7d7;
    }
    thead tr {
        background-color: #c84b8c;
        color: white;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    thead th {
        padding: 14px 15px;
        text-align: center;
    }
    tbody td {
        padding: 14px 15px;
        text-align: center;
        color: #8b2f5f;
        border-bottom: 1px solid #f5c7d7;
    }
    tbody tr:nth-child(even) td {
        background: #ffe6f3;
    }
    tbody tr:hover td {
        background: #ffd6eb;
    }
    .btn {
        border-radius: 12px;
        font-weight: 600;
        border: none;
        padding: 7px 18px;
        font-size: 14px;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-right: 8px;
        display: inline-block;
        text-decoration: none;
        color: white;
    }
    .btn-warning {
        background: #ff85b3;
    }
    .btn-warning:hover {
        background: #e0618d;
        box-shadow: 0 5px 15px rgba(224,97,141,0.4);
        transform: translateY(-2px);
    }
    .btn-info {
        background: #c84b8c;
    }
    .btn-info:hover {
        background: #a43a70;
        box-shadow: 0 5px 15px rgba(164,58,112,0.4);
        transform: translateY(-2px);
    }
    .btn-danger {
        background: #fd397a;
    }
    .btn-danger:hover {
        background: #d12e68;
        box-shadow: 0 5px 15px rgba(209,46,104,0.4);
        transform: translateY(-2px);
    }
</style>

<div class="container">
    <div class="card-custom">

        <h4 class="title-page">Data Penjualan</h4>

        <a href="penjualan_tambah.php" class="btn-pink">+ Transaksi</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Total Harga</th>
                    <th>Opsi</th>
                </tr>
            </thead>

            <tbody>
                <?php 
                $data = mysqli_query($koneksi, "
                    SELECT 
                        p.id_jual,
                        p.tgl_jual,
                        p.total_harga,
                        b.nama_barang
                    FROM penjualan p
                    JOIN barang b ON p. id_barang = b.id_barang
                    ORDER BY p.id_jual DESC
                ");

                $no = 1;
                while($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?= $no++; ?></td>

                    <td><strong>INV-<?= str_pad($d['id_jual'],4,"0",STR_PAD_LEFT); ?></strong></td>

                    <td><?= date('Y-m-d', strtotime($d['tgl_jual'])); ?></td>

                    <td><?= $d['nama_barang']; ?></td>

                    <td>Rp <?= number_format($d['total_harga'],0,",","."); ?></td>

                    <td>
                        <a href="penjualan_invoice.php?id=<?= $d['id_jual']; ?>" class="btn btn-warning">Invoice</a>
                        <a href="penjualan_edit.php?id=<?= $d['id_jual']; ?>" class="btn btn-info">Edit</a>
                        <a href="penjualan_hapus.php?id=<?= $d['id_jual']; ?>" 
                           class="btn btn-danger"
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
