<?php
session_start();
include '../koneksi.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}


$keyword = "";
if (isset($_POST['search'])) {
    $keyword = $_POST['keyword'];
    $query = "SELECT * FROM studio WHERE nama_studio LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%'";
} else {
    $query = "SELECT * FROM studio";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Studio - NET'STUDIO</title>
    <link href="../css/styles.css" rel="stylesheet" />
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Studio Musik</h2>
            <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <a href="studio_tambah.php" class="btn btn-primary">+ Tambah Studio</a>
                    </div>
                    <div class="col-md-6">
                        <form method="POST" class="d-flex">
                            <input type="text" name="keyword" class="form-control me-2" placeholder="Cari nama studio..." value="<?= $keyword; ?>">
                            <button type="submit" name="search" class="btn btn-outline-primary">Cari</button>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama Studio</th>
                                <th>Harga/Jam</th>
                                <th>Deskripsi</th>
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) : 
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <img src="../assets/img/<?= $row['foto']; ?>" width="80" class="rounded shadow-sm">
                                </td>
                                <td class="fw-bold"><?= $row['nama_studio']; ?></td>
                                <td>Rp <?= number_format($row['harga_per_jam'], 0, ',', '.'); ?></td>
                                <td class="small text-muted"><?= substr($row['deskripsi'], 0, 50); ?>...</td>
                                <td>
                                    <a href="studio_edit.php?id=<?= $row['id_studio']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="studio_hapus.php?id=<?= $row['id_studio']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus studio ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if(mysqli_num_rows($result) == 0) : ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Data studio tidak ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>