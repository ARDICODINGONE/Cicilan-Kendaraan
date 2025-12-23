<?php
include '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $query = "DELETE FROM users WHERE id ='$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('User berhasil diupdate!'); window.location='../data_pengguna.php';</script>";
    }else {
        echo "<script>alert('gagal menambahkan user!'); window.history.back();</script>";
    }
}
?>