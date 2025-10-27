<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

require_once 'koneksi.php';

// Query untuk menghitung total item menu
// ... dan seterusnya
require_once 'koneksi.php';

// Query untuk menghitung total item menu
$query_total_items = "SELECT COUNT(id) as total FROM menu_items";
$result_total_items = mysqli_query($koneksi, $query_total_items);
$data_total_items = mysqli_fetch_assoc($result_total_items);
$total_items = $data_total_items['total'];

// Query for untuk menghitung rata-rata harga
$query_avg_price = "SELECT AVG(harga) as rata_rata FROM menu_items";
$result_avg_price = mysqli_query($koneksi, $query_avg_price);
$data_avg_price = mysqli_fetch_assoc($result_avg_price);
$avg_price = $data_avg_price['rata_rata'];

// Query untuk mencari item termahal
$query_max_price = "SELECT nama_item, harga FROM menu_items ORDER BY harga DESC LIMIT 1";
$result_max_price = mysqli_query($koneksi, $query_max_price);
$data_max_price = mysqli_fetch_assoc($result_max_price);

// Query untuk mencari item termurah
$query_min_price = "SELECT nama_item, harga FROM menu_items ORDER BY harga ASC LIMIT 1";
$result_min_price = mysqli_query($koneksi, $query_min_price);
$data_min_price = mysqli_fetch_assoc($result_min_price);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Manajemen Menu</title>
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
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease-in-out;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .stat-card .card-body {
            display: flex;
            align-items: center;
        }
        .stat-card i {
            font-size: 3rem;
            opacity: 0.3;
        }
        .stat-card .stat-text {
            margin-left: 20px;
        }
        .stat-card h3 {
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Daftar Menu</a>
        </div>
        <hr>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body">
                        <i class="fas fa-utensils"></i>
                        <div class="stat-text">
                            <p class="mb-0">Total Item Menu</p>
                            <h3><?php echo $total_items; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body">
                        <i class="fas fa-dollar-sign"></i>
                        <div class="stat-text">
                            <p class="mb-0">Rata-rata Harga</p>
                            <h3>Rp <?php echo number_format($avg_price, 0, ',', '.'); ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card stat-card bg-danger text-white">
                    <div class="card-body">
                        <i class="fas fa-arrow-up"></i>
                        <div class="stat-text">
                            <p class="mb-0">Item Termahal</p>
                            <h3><?php echo htmlspecialchars($data_max_price['nama_item'] ?? 'N/A'); ?></h3>
                            <small>Rp <?php echo number_format($data_max_price['harga'] ?? 0, 0, ',', '.'); ?></small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card stat-card bg-info text-white">
                    <div class="card-body">
                        <i class="fas fa-arrow-down"></i>
                        <div class="stat-text">
                            <p class="mb-0">Item Termurah</p>
                            <h3><?php echo htmlspecialchars($data_min_price['nama_item'] ?? 'N/A'); ?></h3>
                            <small>Rp <?php echo number_format($data_min_price['harga'] ?? 0, 0, ',', '.'); ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>