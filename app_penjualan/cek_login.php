<?php

// memulai sesion
session_start();

// koneksi databse memanggil file koneksi.php
include 'koneksi.php';

// proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ambil data dari form berdasarkan name pada input
    // menghilangkan karakter khusus
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    // enkrip password ke md5
    $password = md5($_POST['password']);


    // query untuk cek username, password, dan hak akses
    $query = "select * from users where username = '$username' AND password = '$password'";
    // var_dump($query);
    // die;
    // $result = $conn->query($sql);
    $result = mysqli_query($koneksi, $query);
    // output dari $result adalah 0 atau 1
    if(mysqli_num_rows($result) === 1 ) {

        $data = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $data['username'];
        $_SESSION['hak_akses'] = $data['hak_akses'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        // echo $_SESSION['nama_lengkap'];
        if ($data['hak_akses'] == 'admin') {
            header('location: admin/home.php');
        }elseif ($data['hak_akses'] == 'kasir') {
            header('location: kasir/home.php');
        }else {
            echo "<script>alert('Hak akses tidak bersedia');
            window.location='index.php';</script>";
        }
    }else {
        echo "<script>alert('Uesername atau password salah!');
        window.location='index.php';</script>";
    }
}


?>