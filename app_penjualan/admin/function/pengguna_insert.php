<?php
include '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);
    $hak_akses = $_POST['hak_akses'];

    $query = "INSERT INTO users values(
        '',
        '$nama_lengkap',
        '$username',
        '$password',
        '$hak_akses'
    )";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('User berhasil ditambahkan!'); window.location='../data_pengguna.php';</script>";
    }else {
        echo "<script>alert('gagal menambahkan user!'); window.history.back();</script>";
    }
}
?>