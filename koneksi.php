<?php
// Konfigurasi koneksi database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'ujikom';

// Membuat koneksi ke database MySQL
$conn = new mysqli($host, $username, $password, $database);

// Cek apakah koneksi berhasil
if ($conn->connect_error) {
    // Jika gagal, hentikan program dan tampilkan pesan error
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset ke UTF-8 agar mendukung berbagai karakter
$conn->set_charset("utf8");
?>