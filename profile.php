<?php
session_start();
include 'koneksi.php'; 

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($query);

if (isset($_POST['update_profile'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $update = "UPDATE users SET nama = '$nama', email = '$email' WHERE id_user = '$id_user'";
    
    if (mysqli_query($conn, $update)) {
        $_SESSION['nama'] = $nama; 
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profile.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Profil Saya - NET'STUDIO</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Edit Profil</h4>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="small fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?= $user['nama']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= $user['email']; ?>" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="update_profile" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="index.php" class="btn btn-light">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>