<?php
// koneksi.php - Konfigurasi koneksi database MySQL

$host = 'localhost';
$user = 'root';         // Sesuaikan dengan username MySQL Anda
$password = '';         // Sesuaikan dengan password MySQL Anda
$database = 'tb_prakbasdat';

// Membuat koneksi menggunakan MySQLi
$conn = mysqli_connect($host, $user, $password, $database);

// Periksa koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Atur charset ke utf8mb4 untuk mendukung karakter lengkap
mysqli_set_charset($conn, "utf8mb4");

// Catatan: file ini akan di-include di file lain yang membutuhkan koneksi
?>