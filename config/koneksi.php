<?php
$host = "127.0.0.1";
$user = "root";
$pass = ""; // Disesuaikan dengan konfigurasi Herd / MySQL Anda (default biasanya kosong atau root)
$db   = "kasir_ver2_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
