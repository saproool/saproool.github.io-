<?php
require_once 'koneksi.php';

// Ambil 3 item menu secara acak yang memiliki gambar
$query_menu = "SELECT * FROM menu_items WHERE gambar IS NOT NULL AND gambar != '' ORDER BY RAND() LIMIT 3";
$result_menu = mysqli_query($koneksi, $query_menu);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stance Coffee Studio - Manajemen Menu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
            .hero-section {
    background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('assets/img/suasana-kafe.jpg') no-repeat center center;
    background-size: cover;
    background-attachment: scroll; /* Kunci agar stabil dan tidak 'pindah-pindah' */
    color: white;
    text-align: center;

    /* Menggunakan Flexbox untuk centering sempurna */
    display: flex;
    align-items: center; /* Centering vertikal */
    justify-content: center; /* Centering horizontal */
    min-height: 50vh; /* Tinggi minimal 50% dari tinggi layar */
        }
        .hero-section h1 {
            font-weight: 800;
            font-size: 3.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        }
        .hero-section p {
            font-size: 1.25rem;
            max-width: 600px;
            margin: 20px auto;
        }
        .btn-custom {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
            font-weight: 700;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.15);
        }
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            font-weight: 700;
        }
        .feature-icon {
            font-size: 3rem;
            color: #185a9d;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        .menu-card {
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}
.menu-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
.menu-card img {
    height: 250px;
    object-fit: cover;
}
/* Styling untuk Galeri */
.gallery-item {
    border-radius: 12px;
    overflow: hidden; /* Agar gambar mengikuti sudut rounded */
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}
.gallery-item:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.gallery-item img {
    width: 100%;
    height: 280px;
    object-fit: cover; /* Memastikan gambar mengisi bingkai tanpa distorsi */
}
html {
    scroll-behavior: smooth;
}
/* Style untuk navbar saat transparan */
.navbar-transparent {
    background-color: transparent !important;
    box-shadow: none;
}
.navbar-transparent .navbar-brand,
.navbar-transparent .nav-link {
    color: white !important;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
}

/* Style untuk navbar saat di-scroll */
.navbar-scrolled {
    background-color: white !important;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    transition: background-color 0.3s ease-in-out;
}
    </style>
</head>
<body>

   <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
            <img src="assets/img/stance-logo.png" alt="Stance Coffee Studio Logo" width="40" class="me-2">
            Stance Coffee Studio
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#menu-andalan">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#galeri">Galeri</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a href="login.php" class="btn btn-dark">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <section class="hero-section">
        <div class="container">
            <h1>Your Daily Stance</h1>
            <p>Dapatkan semangat untuk memulai hari Anda dengan kopi terbaik dan suasana nyaman yang hanya ada di Stance Coffee Studio.</p>
            <a href="app.php" class="btn btn-custom">Mulai Kelola Menu</a>
        </div>
    </section>
    

   <section class="py-5">
    <div class="container">
        <h2 class="section-title">Galeri Stance Coffee Studio</h2>
        <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="gallery-item">
                                <img src="assets/img/orange-coffee.jpg" class="d-block w-100" alt="Suasana Kafe">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="gallery-item">
                                <img src="assets/img/latte-art.jpg" class="d-block w-100" alt="Latte Art">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="gallery-item">
                                <img src="assets/img/matcha-ice.jpg" class="d-block w-100" alt="Manual Brew">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="gallery-item">
                                <img src="assets/img/ketan-item.jpg" class="d-block w-100" alt="Meja Pelanggan">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="gallery-item">
                                <img src="assets/img/chees-cake.jpg" class="d-block w-100" alt="Tampak Depan">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="gallery-item">
                                <img src="assets/img/donat-kampung.jpg" class="d-block w-100" alt="Barista">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="gallery-item">
                                <img src="assets/img/suasana-kafe.jpg" class="d-block w-100" alt="Gambar 7">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="gallery-item">
                                <img src="assets/img/depan.jpg" class="d-block w-100" alt="Gambar 8">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="gallery-item">
                                <img src="assets/img/samping.jpg" class="d-block w-100" alt="Gambar 9">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

    <footer>
        <div class="container">
            <p>&copy; 2025 Stance Coffee Studio. All Rights Reserved.</p>
        </div>
    </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>