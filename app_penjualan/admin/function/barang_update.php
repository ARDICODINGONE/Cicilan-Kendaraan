<?php
include '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barang = $_POST['barang_id'];
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $query = "UPDATE barang SET
        nama='$nama',
        deskripsi='$deskripsi',
        harga='$harga',
        stok='$stok' WHERE barang_id ='$barang'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('User berhasil diupdate!'); window.location='../data_barang.php';</script>";
    }else {
        echo "<script>alert('gagal menambahkan user!'); window.history.back();</script>";
    }
}
?>