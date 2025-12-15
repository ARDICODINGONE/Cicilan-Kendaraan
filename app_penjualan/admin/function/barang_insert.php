<?php
include '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barang = $_POST['barang_id'];
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $query = "INSERT INTO barang values(
        '$barang',
        '$nama',
        '$deskripsi',
        '$harga',
        '$stok'
    )";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('User berhasil ditambahkan!'); window.location='../data_barang.php';</script>";
    }else {
        echo "<script>alert('gagal menambahkan user!'); window.history.back();</script>";
    }
}
?>