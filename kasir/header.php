<?php
session_start();
if($_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Penjualan - Kasir</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <script src="../assets/js/jquery.js"></script>
    <script src="../assets/js/bootstrap.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fff0f6;
            color: #8b2f5f;
        }

        /* Navbar */
        .navbar-custom {
            background: #ff66b2;
            border-radius: 0;
            margin-bottom: 0;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-nav > li > a {
            color: white;
            font-weight: bold;
        }
        .navbar-custom .navbar-nav > li > a:hover {
            background: #e60073;
            color: white;
        }
        .navbar-custom .navbar-right > li > a {
            color: white;
        }
        .navbar-custom .navbar-right > li > a:hover {
            color: #fff;
        }

        /* Logout Button */
        .btn-logout {
            background: #e60073;
            color: white;
            border-radius: 20px;
            padding: 5px 15px;
            font-weight: bold;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-logout:hover {
            background: #a43a70;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-custom navbar-static-top">
    <div class="container-fluid">
        <div class="navbar-header">
            <a class="navbar-brand" href="dashboard_kasir.php">Kasir - Supermarket</a>
        </div>
        <ul class="nav navbar-nav">
            <li><a href="barang.php">Barang</a></li>
            <li><a href="penjualan.php">Penjualan</a></li>
            <li><a href="laporan.php">Laporan</a></li>
        </ul>
        <ul class="nav navbar-nav navbar-right">
            <li>
                <a href="#">
                    <span class="glyphicon glyphicon-user"></span>
                </a>
            </li>
            <li>
                <a href="../logout.php" class="btn-logout">Logout</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container" style="margin-top:20px;">
