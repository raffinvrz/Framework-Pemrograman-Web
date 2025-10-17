<?php
$host = 'localhost';
$user = 'root'; // sesuaikan dengan user database kamu
$pass = ''; // sesuaikan jika ada password
$db   = 'db_sistem_toko'; // ganti dengan nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
