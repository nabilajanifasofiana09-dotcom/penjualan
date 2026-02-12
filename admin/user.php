<?php
include 'header.php';       // pastikan header.php sudah include html/doctype & link CSS bootstrap
include '../koneksi.php';   // koneksi database
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data User</h4>
        <a href="user_tambah.php" class="btn btn-primary btn-sm">+ Tambah User</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Nama</th>
                <th>Status</th>
                <th width="15%">Opsi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM user");
        if (!$data) {
            echo "<tr><td colspan='6'>Error: " . mysqli_error($koneksi) . "</td></tr>";
        } elseif (mysqli_num_rows($data) == 0) {
            echo "<tr><td colspan='6'>Belum ada data user.</td></tr>";
        } else {
            while ($d = mysqli_fetch_array($data)) {
                // escape output untuk keamanan
                $username = htmlspecialchars($d['username']);
                $nama     = htmlspecialchars($d['user_nama']);
                $status   = htmlspecialchars($d['user_status']);
                $id       = (int)$d['user_id'];
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $username; ?></td>
                <td><?= $nama; ?></td>
                <td><?= $status; ?></td>
                <td>
                    <a href="user_edit.php?id=<?= $id; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a onclick="return confirm('Hapus user ini?')" href="user_hapus.php?id=<?= $id; ?>" class="btn btn-sm btn-danger">Hapus</a>
                </td>
            </tr>
        <?php
            }
        }
        ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>  <!-- jika kamu punya footer -->

