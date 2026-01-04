<?php
session_start();
include '../koneksi.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$id_admin = $_SESSION['id_user'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user != '$id_admin' ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola User - Admin NET'STUDIO</title>
    <link href="../css/styles.css" rel="stylesheet" />
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Daftar Pengguna Website</h2>
            <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
        </div>

        <div class="card shadow border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center pe-3">Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($query) > 0): ?>
                            <?php while($user = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td class="ps-3 fw-bold"><?= $user['nama']; ?></td>
                                <td><?= $user['email']; ?></td>
                                <td>
                                    <span class="badge <?= $user['role'] == 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                        <?= strtoupper($user['role']); ?>
                                    </span>
                                </td>
                                <td class="text-center pe-3">
                                    <a href="user_hapus.php?id=<?= $user['id_user']; ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Yakin ingin menghapus user ini?')">
                                       Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada pengguna lain yang terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>