<?php
session_start();

// Hapus semua session
$_SESSION = array();
session_destroy();

// Redirect ke halaman login
header("location:index.php?pesan=logout_sukses");
exit;
?>

