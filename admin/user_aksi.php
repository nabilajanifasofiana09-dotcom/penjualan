<?php
include '../koneksi.php';

// Ambil data dari form
$username = $_POST['username'];
$password = md5($_POST['password']); // hash password
$nama     = $_POST['nama'];
$status   = $_POST['status'];

// Masukkan ke database
mysqli_query($koneksi, "INSERT INTO user(username, password, user_nama, user_status)
                        VALUES('$username', '$password', '$nama','$status')");

// Redirect ke index
header("Location: user.php");
exit();

