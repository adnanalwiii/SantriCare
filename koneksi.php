<?php
// koneksi.php
// File koneksi database MySQL untuk aplikasi SantriCare

$host = 'localhost';
$user = 'root';          // Ubah jika username MySQL Anda berbeda
$pass = '';              // Ubah jika ada password MySQL
$db   = 'santricaret';   // Harus sama dengan nama database di database.sql

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// Opsional: set charset agar mendukung UTF-8
mysqli_set_charset($koneksi, 'utf8mb4');
?>
