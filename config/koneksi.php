<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_sekolah";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// DEFINISI BASE URL (Ganti sesuai nama folder kamu di htdocs)
// Pastikan diakhiri garis miring '/'
$base_url = "http://localhost/manajemen-sekolah/";
?>