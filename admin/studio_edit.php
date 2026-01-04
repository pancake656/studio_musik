<?php
session_start();
include '../koneksi.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$ambil_data = mysqli_query($conn, "SELECT * FROM studio WHERE id_studio = '$id'");
$data = mysqli_fetch_assoc($ambil_data);

if (isset($_POST['update'])) {
    $nama_studio = mysqli_real_escape_string($conn, $_POST['nama_studio']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga       = $_POST['harga'];
    
    $foto_nama = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];

    if (!empty($foto_nama)) {
        move_uploaded_file($foto_tmp, "../assets/img/" . $foto_nama);
        $query = "UPDATE studio SET 
                  nama_studio = '$nama_studio', 
                  deskripsi = '$deskripsi', 
                  harga_per_jam = '$harga', 
                  foto = '$foto_nama' 
                  WHERE id_studio = '$id'";
    } else {
        $query = "UPDATE studio SET 
                  nama_studio = '$nama_studio', 
                  deskripsi = '$deskripsi', 
                  harga_per_jam = '$harga' 
                  WHERE id_studio = '$id'";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='studio_tampil.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Studio - Admin</title>
    <link href="../css/styles.css" rel="stylesheet" />
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-4">Edit Data Studio</h2>
                <hr>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="small fw-bold">Nama Studio</label>
                        <input type="text" name="nama_studio" class="form-control" value="<?= $data['nama_studio']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Harga per Jam</label>
                        <input type="number" name="harga" class="form-control" value="<?= $data['harga_per_jam']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?= $data['deskripsi']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Foto Studio (Kosongkan jika tidak diganti)</label>
                        <input type="file" name="foto" class="form-control">
                        <p class="text-muted small mt-1">Foto saat ini: <?= $data['foto']; ?></p>
                    </div>
                    <div class="mt-4">
                        <button type="submit" name="update" class="btn btn-primary px-4">Update Studio</button>
                        <a href="studio_tampil.php" class="btn btn-light px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>