<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}
?>
// Panggil file koneksi
require_once 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Buat query SQL untuk delete data
$query = "DELETE FROM menu_items WHERE id = $id";

// Eksekusi query
if (mysqli_query($koneksi, $query)) {
    // Jika berhasil, redirect kembali ke halaman utama
    header("Location: app.php");
    exit();
} else {
    // Jika gagal, tampilkan error
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}
?>