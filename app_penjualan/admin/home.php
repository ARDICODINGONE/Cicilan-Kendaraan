<?php
//memeulai session
session_start();

include "../koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['hak_akses'] !== 'admin' )  {
    header("location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>app-penjualan</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include "navbar.php";?>

    
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                selamat datang, <?php echo $_SESSION['username']; ?>!
            </div>
            <div class="card-body">
            <p>hai <?php echo $_SESSION['nama_lengkap']; ?> </p>
                <p>Ini adalah halaman utama setealah login.</p>
            </div>
        </div>
    </div>
    <!-- <ul>
        <li><a href="">Dashboard</a></li>
        <li><a href="">Barang</a></li>
        <li><a href="../logout.php">logout</a></li>
    </ul> -->
    <script scr="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>