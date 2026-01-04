<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') { header("Location: admin/index.php"); }
    else { header("Location: index.php"); }
}

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
    
        if (password_verify($password, $row['password'])) {
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['nama']    = $row['nama'];
            $_SESSION['role']    = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NET'STUDIO</title>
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

    .container {
        max-width: 500px;
        width: 100%;
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .btn-primary {
        background-color: #45392e !important;
        border-color: #45392e !important;
        font-weight: bold;
        padding: 12px;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #3A3027 !important;
        transform: translateY(-1px);
    }
</style>
</head>
<body>
    <div class="container login-container">
        <div class="card shadow border-0">
            <div class="card-body p-5">
                <h3 class="text-center fw-bold mb-4">NET'STUDIO</h3>
                <p class="text-center text-muted mb-4">Please sign in to your account</p>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger small py-2"><?= $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="********" required>
                    </div>
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" name="login" class="btn btn-primary py-2">Sign in now</button>
                    </div>
                </form>
                
                <hr class="my-4">
                <div class="text-center">
                    <p class="small mb-0">Don’t have an account? <a href="register.php" class="text-decoration-none">Sign up here</a></p>
                    <a href="index.php" class="small text-muted text-decoration-none">← Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>