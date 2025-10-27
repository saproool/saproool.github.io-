<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}
?>
// Memanggil file koneksi.php untuk menghubungkan ke database
require_once 'koneksi.php';

// Logika Pencarian
$search_keyword = '';
if (isset($_GET['search'])) {
    $search_keyword = $_GET['search'];
    // Query untuk mencari data berdasarkan nama_item atau kategori
    $query = "SELECT * FROM menu_items 
              WHERE nama_item LIKE '%$search_keyword%' OR kategori LIKE '%$search_keyword%' 
              ORDER BY id DESC";
} else {
    // Query default untuk mengambil semua data
    $query = "SELECT * FROM menu_items ORDER BY id DESC";
}

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu Kafe</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
<style>
    /* Menggunakan font Poppins untuk seluruh halaman */
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4f7f6;
    }
    /* Memberi efek 'mengambang' pada card utama */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }
    /* Mengubah warna header card */
    .card-header {
        background: linear-gradient(90deg, #43cea2 0%, #185a9d 100%);
        color: white;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        padding: 1.25rem;
    }
    /* Mengubah warna header tabel */
    .table thead {
        background-color: #343a40;
        color: white;
    }
    /* Memberi efek hover pada baris tabel */
    .table tbody tr:hover {
        background-color: #e9ecef;
        cursor: pointer;
    }
    /* Memberi efek transisi pada tombol */
    .btn {
        transition: all 0.2s ease-in-out;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    /* Menambahkan sedikit jarak antar ikon dan teks */
    .btn i {
        margin-right: 5px;
    }
</style>
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h2>WARKOP KAGET</h2>
                <?php
// Memanggil file koneksi.php untuk menghubungkan ke database
require_once 'koneksi.php';

// Logika Pencarian
$search_keyword = '';
if (isset($_GET['search'])) {
    $search_keyword = $_GET['search'];
    // Query untuk mencari data berdasarkan nama_item atau kategori
    $query = "SELECT * FROM menu_items 
              WHERE nama_item LIKE '%$search_keyword%' OR kategori LIKE '%$search_keyword%' 
              ORDER BY id DESC";
} else {
    // Query default untuk mengambil semua data
    $query = "SELECT * FROM menu_items ORDER BY id DESC";
}

$result = mysqli_query($koneksi, $query);
?>
            </div>
            <div class="card-body">
                <a href="tambah.php" class="btn btn-dark mb-3">Tambah Menu Baru</a>
                <a href="dashboard.php" class="btn btn-info mb-3"><i class="fas fa-chart-line"></i> Dashboard</a>
                <form action="index.php" method="GET" class="mt-3 mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari nama menu atau kategori...">
        <button class="btn btn-primary" type="submit">Cari</button>
    </div>
</form>
                <table class="table table-bordered table-striped">
<thead class="table-dark">
    <tr>
        <th>Gambar</th>
        <th>ID</th>
        <th>Nama Item</th>
        <th>Deskripsi</th>
        <th>Harga</th>
        <th>Kategori</th>
        <th style="width: 150px;">Aksi</th>
    </tr>
</thead>
                    <tbody>
                        <tbody>
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            // 1. BARIS BARU UNTUK MENAMPILKAN GAMBAR DITAMBAHKAN DI SINI
            echo "<td><img src='uploads/" . htmlspecialchars($row['gambar']) . "' alt='" . htmlspecialchars($row['nama_item']) . "' width='100'></td>";
            
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['nama_item'] . "</td>";
            echo "<td>" . $row['deskripsi'] . "</td>";
            echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
            echo "<td>" . $row['kategori'] . "</td>";
            echo "<td>";
            echo "<a href='edit.php?id=" . $row['id'] . "' class='btn btn-primary btn-sm'><i class='fas fa-pencil-alt'></i></a> ";
            echo "<a href='hapus.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Apakah Anda yakin ingin menghapus item ini?');\"><i class='fas fa-trash-alt'></i></a>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        // 2. ANGKA COLSPAN DIUBAH MENJADI 7
        echo "<tr><td colspan='7' class='text-center'>Belum ada data menu.</td></tr>";
    }
    ?>
</tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>