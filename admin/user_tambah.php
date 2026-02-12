<?php
include 'header.php';
?>

<div class="container mt-4">
    <h3>Tambah User Baru</h3>

    <form action="user_aksi.php" method="post" class="mt-3">

        <label>Username</label>
        <input type="text" name="username" class="form-control mb-2" required>

        <label>Password</label>
        <input type="password" name="password" class="form-control mb-2" required>

        <label>Nama</label>
        <input type="text" name="nama" class="form-control mb-2" required>

        <label>Status</label>
        <select name="status" class="form-control mb-3" required>
            <option value="Admin">Admin</option>
            <option value="User">kasir</option>
        </select>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="user.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

