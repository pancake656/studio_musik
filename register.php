<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = "Konfirmasi password tidak sesuai!";
    } else {
        $cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
        if (mysqli_num_rows($cek_email) > 0) {
            $error = "Email sudah digunakan!";
        } else {
            $password_safe = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password_safe', 'user')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Pendaftaran NET\'STUDIO berhasil!'); window.location='login.php';</script>";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - NET'STUDIO</title>
    <link href="css/styles.css" rel="stylesheet" />
    <style>
    body {
        background-color: #f8f9fa;
        display: flex;
        align-items: center;     
        justify-content: center;  
        min-height: 100vh;        
        margin: 0;
        padding: 20px;
    }

    .register-container {
        width: 100%;
        max-width: 450px; 
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        padding: 20px;
    }

    h2.fw-bold {
        color: #333;
        letter-spacing: 1px;
    }

    .btn-primary {
        background-color: #45392e !important;
        border-color: #45392e !important;
        font-weight: bold;
        padding: 12px;
        transition: 0.3s;
        width: 100%; 
    }

    .btn-primary:hover {
        background-color: #3A3027 !important;
        transform: translateY(-1px);
    }

    .small a {
        color: #45392e;
        text-decoration: none;
        font-weight: 600;
    }

    .small a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold">NET'STUDIO</h2>
                            <p class="text-muted">Create New Account</p>
                        </div>
                        
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger py-2 small"><?= $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="small fw-bold mb-1">Name</label>
                                <input type="text" name="nama" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold mb-1">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold mb-1">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="********" required>
                            </div>
                            <div class="mb-4">
                                <label class="small fw-bold mb-1">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" placeholder="********" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="register" class="btn btn-primary btn-lg">Sign Up</button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="small mb-0">Already have an account? <a href="login.php" class="text-decoration-none">Sign In</a></p>
                            <a href="index.php" class="small text-muted text-decoration-none">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>