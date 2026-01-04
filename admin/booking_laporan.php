<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT booking.*, users.nama, studio.nama_studio 
          FROM booking 
          JOIN users ON booking.id_user = users.id_user 
          JOIN studio ON booking.id_studio = studio.id_studio 
          ORDER BY booking.id_booking DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Booking - NET'STUDIO</title>
    <link href="../css/styles.css" rel="stylesheet" />
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Laporan Transaksi Booking</h2>
            <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Studio</th>
                                <th>Tgl Latihan</th>
                                <th>Jam</th>
                                <th>Durasi</th>
                                <th>Total Bayar</th>
                                <th>Payment</th> <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total_pendapatan = 0;
                            while ($row = mysqli_fetch_assoc($result)) : 
                                $total_pendapatan += $row['total_bayar'];
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-bold"><?= $row['nama']; ?></td>
                                <td><?= $row['nama_studio']; ?></td>
                                <td><?= date('d-M-Y', strtotime($row['tgl_booking'])); ?></td>
                                <td><?= $row['jam_mulai']; ?></td>
                                <td><?= $row['durasi']; ?> Jam</td>
                                <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                <td><span class="badge bg-secondary text-uppercase"><?= $row['metode_pembayaran']; ?></span></td>
                                <td>
                                    <span class="badge bg-success">Berhasil</span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="6" class="text-end">Total Seluruh Pendapatan:</th>
                                <th colspan="3" class="text-primary">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <?php if(mysqli_num_rows($result) == 0) : ?>
                    <div class="text-center py-4 text-muted">Belum ada transaksi booking masuk.</div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="mt-3">
            <button onclick="window.print()" class="btn btn-outline-dark btn-sm">🖨️ Cetak Laporan</button>
        </div>
    </div>
</body>
</html>