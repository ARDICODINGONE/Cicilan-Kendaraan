<?php
include '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['barang_id'];
    $query = "DELETE FROM barang WHERE barang_id ='$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('User berhasil diupdate!'); window.location='../data_barang.php';</script>";
    }else {
        echo "<script>alert('gagal menambahkan user!'); window.history.back();</script>";
    }
}
?>