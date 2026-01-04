<?php
session_start();
include 'koneksi.php'; 

$query = mysqli_query($conn, "SELECT * FROM studio ORDER BY id_studio DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>NET'STUDIO - Booking Musik Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <style>
    .card-studio img { height: 250px; object-fit: cover; }
    
    header.masthead { 
        position: relative;
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/studio.png') no-repeat center center !important;
        background-size: cover !important;
        background-position: center 50% !important; 
        padding-top: 10rem;
        padding-bottom: 10rem;
        z-index: 1;
    }

    header.masthead:before {
        display: none !important;
    }

    header.masthead .container {
        position: relative;
        z-index: 10;
    }

    .masthead h1 {
        text-shadow: 2px 2px 10px rgba(0,0,0,0.9);
        color: white !important;
        font-weight: 800 !important;
        letter-spacing: 1px;
    }

    .text-primary {
        color: #45392e !important; 
        font-weight: bold;
    }

    .btn-primary {
        background-color: #45392e !important; 
        border-color: #45392e !important;
        color: white !important;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #3A3027 !important;
        border-color: #3A3027 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .btn-outline-primary {
        color: #45392e !important;
        border-color: #45392e !important;
        font-weight: 600;
    }

    .btn-outline-primary:hover {
        background-color: #3A3027 !important;
        color: white !important;
    }
</style>
</head>
<body>
    <nav class="navbar navbar-light bg-light static-top shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="index.php">NET'STUDIO</a>
            <div>
                <?php if(isset($_SESSION['role'])): ?>
                    <span class="me-3 d-none d-md-inline small">Halo, <strong><?= $_SESSION['nama']; ?></strong></span>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a class="btn btn-warning btn-sm" href="admin/index.php">Panel Admin</a>
                    <?php endif; ?>
                    
                    <a class="btn btn-outline-dark btn-sm" href="profile.php">Profil</a>
                    <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-primary btn-sm me-2" href="login.php">Sign In</a>
                    <a class="btn btn-primary btn-sm" href="register.php">Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <header class="masthead text-white text-center">
        <div class="container">
            <h1 class="mb-5 fw-bold display-4">Turn Your Vibes Into Real Sound with NET'STUDIO</h1>
            <a href="#studio" class="btn btn-primary btn-lg shadow px-5">Booking Now</a>
        </div>
    </header>

    <section class="py-5" id="studio">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Studios</h2>
                <p class="text-muted">Your Space. Your Sound. Your Rules.</p>
            </div>
            
            <div class="row g-4">
                <?php if(mysqli_num_rows($query) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow border-0 card-studio">
                            <img src="assets/img/<?= $row['foto']; ?>" class="card-img-top" alt="Studio">
                            <div class="card-body">
                                <h5 class="fw-bold"><?= $row['nama_studio']; ?></h5>
                                <p class="card-text small text-muted"><?= $row['deskripsi']; ?></p>
                                <h5 class="text-primary fw-bold">Rp <?= number_format($row['harga_per_jam'], 0, ',', '.'); ?> <small class="text-muted fw-light">/ Hours</small></h5>
                            </div>
                            <div class="card-footer bg-white border-0 pb-3">
                                <div class="d-grid">
                                    <?php if(isset($_SESSION['role'])): ?>
                                        <a href="booking.php?id=<?= $row['id_studio']; ?>" class="btn btn-primary shadow-sm">Lock Your Studio</a>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-outline-primary">Sign in to book</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted italic">Belum ada studio yang tersedia saat ini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="footer bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <div class="mb-3">
            <a href="https://facebook.com" class="text-white me-3 text-decoration-none" target="_blank">
                <i class="bi bi-facebook fs-4"></i>
            </a>
            <a href="https://instagram.com" class="text-white text-decoration-none" target="_blank">
                <i class="bi bi-instagram fs-4"></i>
            </a>
        </div>
        <p class="small mb-0">&copy; 2025 NET'STUDIO. All Rights Reserved.</p>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>