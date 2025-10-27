<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}
?>
require_once 'koneksi.php';

// ---- LOGIKA UNTUK MENANGANI UPDATE DATA (METHOD POST) ----
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id        = $_POST['id'];
    $nama_item = $_POST['nama_item'];
    $deskripsi = $_POST['deskripsi'];
    $harga     = $_POST['harga'];
    $kategori  = $_POST['kategori'];

    // Buat query SQL untuk update data
    $query = "UPDATE menu_items SET 
                nama_item = '$nama_item', 
                deskripsi = '$deskripsi', 
                harga = '$harga', 
                kategori = '$kategori' 
              WHERE id = $id";

    // Eksekusi query
    if (mysqli_query($koneksi, $query)) {
        header("Location: app.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($koneksi);
    }
}

// ---- LOGIKA UNTUK MENGAMBIL DATA LAMA (METHOD GET) ----
// Ambil ID dari URL
$id = $_GET['id'];
// Query untuk mengambil data item menu berdasarkan ID
$query_select = "SELECT * FROM menu_items WHERE id = $id";
$result = mysqli_query($koneksi, $query_select);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    echo "Item tidak ditemukan!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale-1.0">
    <title>Edit Menu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        .card-header {
            background: linear-gradient(90deg, #43cea2 0%, #185a9d 100%);
            color: white;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            padding: 1.25rem;
        }
        .btn i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Edit Menu Item</h2>
            </div>
            <div class="card-body">
                <form action="edit.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">

                    <div class="mb-3">
                        <label for="nama_item" class="form-label">Nama Item</label>
                        <input type="text" class="form-control" id="nama_item" name="nama_item" value="<?php echo $item['nama_item']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required><?php echo $item['deskripsi']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $item['harga']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="kategori" name="kategori" value="<?php echo $item['kategori']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>