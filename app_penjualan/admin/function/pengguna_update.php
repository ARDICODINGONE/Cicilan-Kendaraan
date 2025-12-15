<?php
include '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $hak_akses = $_POST['hak_akses'];

    $query = "UPDATE users SET
        nama_lengkap='$nama_lengkap',
        username='$username',
        hak_akses='$hak_akses' WHERE id ='$id'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('User berhasil diupdate!'); window.location='../data_pengguna.php';</script>";
    }else {
        echo "<script>alert('gagal menambahkan user!'); window.history.back();</script>";
    }
}
?>