<?php
session_start();
include 'koneksi.php';

// ambil input dengan trim
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// pakai MD5 karena DB pakai MD5
$password_md5 = md5($password);

// ambil data user berdasarkan username & password
$sql  = "SELECT * FROM user WHERE username=? AND password=?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ss", $username, $password_md5);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) === 1){
    $user = mysqli_fetch_assoc($result);

    // set session
    $_SESSION['user_id']     = $user['user_id'];
    $_SESSION['username']    = $user['username'];
    $_SESSION['user_status'] = strtolower(trim($user['user_status'])); // admin / kasir
    $_SESSION['status']      = "login";

    // redirect sesuai role
    if($_SESSION['user_status'] === 'admin'){
        header("location:admin/index.php");
    } elseif($_SESSION['user_status'] === 'kasir'){
        header("location:kasir/index.php");
    } else {
        // user_status lain atau error
        session_destroy();
        header("location:index.php?pesan=role_salah");
    }
    exit;
} else {
    header("location:index.php?pesan=gagal");
    exit;
}
?>