<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}
?>
// Panggil file koneksi
require_once 'koneksi.php';

// Cek apakah form telah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_item = $_POST['nama_item'];
    $deskripsi = $_POST['deskripsi'];
    $harga     = $_POST['harga'];
    $kategori  = $_POST['kategori'];
    $gambar_nama = '';

    // Logika untuk upload gambar
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads/";
        $gambar_nama = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar_nama;

        // Pindahkan file yang di-upload ke folder 'uploads'
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    // Buat query SQL untuk insert data
    $query = "INSERT INTO menu_items (nama_item, deskripsi, harga, kategori, gambar) VALUES ('$nama_item', '$deskripsi', '$harga', '$kategori', '$gambar_nama')";

    // Eksekusi query
    if (mysqli_query($koneksi, $query)) {
        header("Location: app.php");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Baru</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Tambah Menu Baru</h2>
            </div>
            <div class="card-body">
                <form action="tambah.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nama_item" class="form-label">Nama Item</label>
                        <input type="text" class="form-control" id="nama_item" name="nama_item" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="kategori" name="kategori" placeholder="Contoh: Kopi, Non-Kopi, Makanan" required>
                    </div>
                    <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar Menu</label>
                    <input type="file" class="form-control" id="gambar" name="gambar">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>