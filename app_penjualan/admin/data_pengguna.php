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
    <?php 
        include "navbar.php";
        include 'modal/pengguna_add.php';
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
        <button type="button" class="btn btn-primary mt-1" data-bs-toggle="modal" data-bs-target="#tambahpengguna">Tambah Data</button>
        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Hak Akses</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = "SELECT * FROM users";
                $result = mysqli_query($koneksi, $query);

                foreach ($result as $data) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['nama_lengkap']; ?></td>
                        <td><?= $data['username']; ?></td>
                        <td><?= $data['hak_akses']; ?></td>
                        <td><button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editmodal<?= $data['id']; ?>">Edit</button>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapusmodal<?= $data['id']; ?>">Hapus</button></td>
                    </tr>
                    <?php 
                include 'modal/pengguna_edit.php';
                include 'modal/pengguna_delete.php';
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