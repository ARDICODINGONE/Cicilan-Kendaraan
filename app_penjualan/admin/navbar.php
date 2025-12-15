<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar  navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">APP PENJUALAN</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'home.php') ? 'active' : ''; ?>" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'data_pengguna.php') ? 'active' : ''; ?>" href="data_pengguna.php">Data pengguna</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'data_barang.php') ? 'active' : ''; ?>" href="data_barang.php">Data barang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="#">Transaksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>