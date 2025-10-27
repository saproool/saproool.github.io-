<?php
// Konfigurasi koneksi ke database
$host = "localhost"; // Nama server database
$user = "root";      // Username database (default XAMPP adalah "root")
$pass = "";          // Password database (default XAMPP kosong)
$db   = "db_kafe";   // Nama database yang kita buat tadi

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>