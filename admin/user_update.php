<?php
include '../koneksi.php';

$id       = $_POST['id'];
$username = $_POST['username'];
$password = $_POST['password']; // boleh kosong
$nama     = $_POST['nama'];
$status   = $_POST['status'];

// Ambil data lama
$cek = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id='$id'");
$d   = mysqli_fetch_assoc($cek);

// Jika password kosong gunakan lama
if($password == "") {
    $password_final = $d['password'];
} else {
    $password_final = md5($password);
}

mysqli_query($koneksi, "UPDATE user SET 
    username='$username',
    password='$password_final',
    user_nama='$nama',
    user_status='$status'
    WHERE user_id='$id'
");

header("Location: user.php");
exit();
