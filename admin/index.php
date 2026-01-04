<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NET'STUDIO</title>
    <link href="../css/styles.css" rel="stylesheet" />
    <style>
        body { background-color: #f4f7f6; }
        .sidebar { height: 100vh; background: #212529; color: white; padding-top: 20px; }
        .nav-link { color: #adb5bd; }
        .nav-link:hover { color: white; }
        .card-box { border: none; border-radius: 10px; transition: 0.3s; }
        .card-box:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar d-none d-md-block">
                <h4 class="text-center fw-bold mb-4">NET'STUDIO</h4>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link active text-white" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="studio_tampil.php"><i class="bi bi-music-note-beamed"></i> Kelola Studio</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="booking_laporan.php"><i class="bi bi-cart-check"></i> Laporan Booking</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="user_tampil.php"><i class="bi bi-people"></i> Data Pengunjung</a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
                    </li>
                </ul>
            </div>

            <div class="col-md-10 p-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Dashboard Admin</h2>
                    <span class="badge bg-primary px-3 py-2">Halo, <?php echo $_SESSION['nama']; ?></span>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card card-box shadow-sm bg-white p-4">
                            <h6 class="text-muted">Total Studio</h6>
                            <h3>
                                <?php 
                                $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM studio");
                                $data = mysqli_fetch_assoc($q);
                                echo $data['total'];
                                ?>
                            </h3>
                            <a href="studio_tampil.php" class="small text-primary text-decoration-none">Detail Studio →</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card card-box shadow-sm bg-white p-4">
                            <h6 class="text-muted">Booking Masuk</h6>
                            <h3>
                                <?php 
                                $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM booking");
                                $data = mysqli_fetch_assoc($q);
                                echo $data['total'];
                                ?>
                            </h3>
                            <a href="booking_laporan.php" class="small text-success text-decoration-none">Lihat Laporan →</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card card-box shadow-sm bg-white p-4">
                            <h6 class="text-muted">Total Member</h6>
                            <h3>
                                <?php 
                                $q = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'");
                                $data = mysqli_fetch_assoc($q);
                                echo $data['total'];
                                ?>
                            </h3>
                            <a href="user_tampil.php" class="small text-info text-decoration-none">Kelola User →</a>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-4 bg-white rounded shadow-sm">
                    <h5>Manage</h5>
                    <div class="d-flex gap-2 mt-3">
                        <a href="studio_tambah.php" class="btn btn-primary">+ Tambah Studio Baru</a>
                        <a href="../index.php" target="_blank" class="btn btn-outline-secondary">Lihat Tampilan Web</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>