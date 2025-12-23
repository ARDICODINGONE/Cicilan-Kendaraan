<?php /* tag pembuka */

$hostname = "localhost"; /* nama host */
$username = "root"; /* username default */
$password = ""; /* password kosong(default) */
$database_name = "db_penjualan"; /* nama database */

// menghubungkan ke databse
$koneksi = mysqli_connect($hostname, $username, $password, $database_name);

//periksa koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " .mysqli_connect_error());
}
// else{
//     echo "Koneksi database berhasil";
// }

/* tag penutup */
?>