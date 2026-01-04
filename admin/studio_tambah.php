<?php
session_start();
include '../koneksi.php'; 


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}


if (isset($_POST['simpan'])) {
    
    $nama_studio = mysqli_real_escape_string($conn, $_POST['nama_studio']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga       = $_POST['harga']; // Sesuai dengan name="harga" di HTML
    
    
    $foto        = $_FILES['foto']['name'];
    $tmp_foto    = $_FILES['foto']['tmp_name'];
    
    if ($foto != "") {
       
        move_uploaded_file($tmp_foto, "../assets/img/" . $foto);
    }

    
    $query = "INSERT INTO studio (nama_studio, deskripsi, harga_per_jam, foto) 
              VALUES ('$nama_studio', '$deskripsi', '$harga', '$foto')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Studio Berhasil Ditambahkan!'); window.location='studio_tampil.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Studio - NET'STUDIO</title>
    <link href="../css/styles.css" rel="stylesheet" />
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-4">Tambah Studio Baru</h2>
                <hr>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="small fw-bold">Nama Studio</label>
                        <input type="text" name="nama_studio" class="form-control" placeholder="Contoh: VIP Room" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="small fw-bold">Harga per Jam</label>
                        <input type="number" name="harga" class="form-control" placeholder="Contoh: 85000" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="small fw-bold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Fasilitas studio..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="small fw-bold">Foto Studio</label>
                        <input type="file" name="foto" class="form-control" required>
                    </div>
                    
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" name="simpan" class="btn btn-primary px-4">Simpan Studio</button>
                        <a href="studio_tampil.php" class="btn btn-light px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>