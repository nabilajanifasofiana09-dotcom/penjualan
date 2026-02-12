<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id='$id'");
$d = mysqli_fetch_assoc($q);
?>

<div class="container mt-4">
    <h3>Edit User</h3>

    <form action="user_update.php" method="post" class="mt-3">
        <input type="hidden" name="id" value="<?= $d['user_id']; ?>">

        <label>Username</label>
        <input type="text" name="username" value="<?= $d['username']; ?>" class="form-control mb-2" required>

        <label>Password (kosongkan jika tidak ingin diubah)</label>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password baru">

        <label>Nama</label>
        <input type="text" name="nama" value="<?= $d['user_nama']; ?>" class="form-control mb-2" required>

        <label>Status</label>
        <select name="status" class="form-control mb-3" required>
            <option value="Admin" <?= $d['user_status']=='Admin' ? 'selected' : '' ?>>Admin</option>
            <option value="User" <?= $d['user_status']=='User' ? 'selected' : '' ?>>Kasir</option>
        </select>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="user.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
