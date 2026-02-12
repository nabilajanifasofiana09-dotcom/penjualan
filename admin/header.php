<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Penjualan Supermarket</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script type="text/javascript" src="../assets/js/jquery.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>

    <style>
        /* 1. BACKGROUND BODY */
        body {
            background: #ffe6f0;
        }

        /* 2. NAVBAR */
        .navbar-inverse {
            background: #ffc0cb;
            border: 1px solid #ffb6c1;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* 3. BRAND */
        .navbar-inverse .navbar-brand {
            color: #990033 !important;
            font-weight: bold;
            letter-spacing: 1px;
            font-size: 18px;
        }

        /* 4. MENU */
        .navbar-inverse .navbar-nav > li > a {
            color: #990033 !important;
            font-weight: 500;
            padding: 15px 18px;
        }

        /* 5. HOVER */
        .navbar-inverse .navbar-nav > li > a:hover {
            background: #ff99bb !important;
            color: #fff !important;
            transition: 0.3s;
        }

        /* 6. ACTIVE MENU */
        .navbar-inverse .navbar-nav > .active > a,
        .navbar-inverse .navbar-nav > .active > a:hover,
        .navbar-inverse .navbar-nav > .active > a:focus {
            background: #ff6699 !important;
            color: #fff !important;
        }

        /* 7. TEXT HALO ADMIN */
        .navbar-inverse .navbar-text {
            color: #990033 !important;
            font-weight: bold;
        }
    </style>
</head>

<body>

<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}
?>

<nav class="navbar navbar-inverse" style="border-radius:0;">
    <div class="container-fluid">

        <!-- Brand / Logo -->
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">
                <i class="glyphicon glyphicon-shopping-cart"></i> Supermarket
            </a>
        </div>

        <!-- Menu -->
        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav">
                <li class="active">
                    <a href="index.php">
                        <i class="glyphicon glyphicon-home"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="barang.php">
                        <i class="glyphicon glyphicon-modal-window"></i> Barang
                    </a>
                </li>
                <li>
                    <a href="penjualan.php">
                        <i class="glyphicon glyphicon-user"></i> Penjualan
                    </a>
                </li>
                <li>
                    <a href="laporan.php">
                        <i class="glyphicon glyphicon-retweet"></i> Laporan
                    </a>
                </li>
                <li>
                    <!-- Link logout diperbaiki -->
                    <a href="../logout.php">
                        <i class="glyphicon glyphicon-log-out"></i> Logout
                    </a>
                </li>
            </ul>

            <!-- Right Side -->
            <ul class="nav navbar-nav navbar-right">
                <li>
                    <p class="navbar-text">
                        Halo, <b><?php echo $_SESSION['username']; ?></b>!
                    </p>
                </li>
            </ul>
        </div>

    </div>
</nav>
