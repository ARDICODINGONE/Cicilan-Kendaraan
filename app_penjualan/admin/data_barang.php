<?php
//memeulai session
session_start();

include "../koneksi.php";
include "function/fungsi.php";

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
    <?php 
        include "navbar.php";
        include 'modal/barang_add.php';
    ?>

    
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                selamat datang, <?php echo $_SESSION['username']; ?>!
            </div>
            <div class="card-body">
            <p>hai <?php echo $_SESSION['nama_lengkap']; ?> </p>
                <p>Ini adalah halaman data pengguna setealah login.</p>
            </div>
        </div>
        <button type="button" class="btn btn-primary mt-1" data-bs-toggle="modal" data-bs-target="#tambahbarang">Tambah Data</button>
        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>stok</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = "SELECT * FROM barang";
                $result = mysqli_query($koneksi, $query);

                foreach ($result as $data) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['barang_id']; ?></td>
                        <td><?= $data['nama']; ?></td>
                        <td><?= $data['deskripsi']; ?></td>
                        <td><?= $data['harga']; ?></td>
                        <td><?= $data['stok']; ?></td>
                        <td><button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editbarang<?= $data['barang_id']; ?>">Edit</button>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapusmodal<?= $data['barang_id']; ?>">Hapus</button></td>
                    </tr>
                    <?php 
                include 'modal/barang_edit.php';
                include 'modal/barang_delete.php';
                } ?>
                
            </table>
                
            </tbody>
    </div>
    <!-- <ul>
        <li><a href="">Dashboard</a></li>
        <li><a href="">Barang</a></li>
        <li><a href="../logout.php">logout</a></li>
    </ul> -->
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>