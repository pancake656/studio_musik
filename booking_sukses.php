<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Booking Berhasil - NET'STUDIO</title>
    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
    .btn-primary {
        background-color: #45392e !important;
        border-color: #45392e !important;
        padding: 12px 30px;
        font-weight: bold;
    }

    .btn-primary:hover {
        background-color: #3A3027 !important;
    }

    .text-success {
        color: #45392e !important;
    }
</style>
</head>
<body class="bg-light">
    <div class="container py-5 mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card shadow border-0 p-5">
                    <div class="mb-4">
                        <i class="bi bi-envelope-check-fill text-success" style="font-size: 5rem;"></i>
                    </div>
                    <h2 class="fw-bold">Booking Confirmed!</h2>
                    <p class="text-muted lead">Your booking has been confirmed and sent to your email. Please check your inbox or spam folder.</p>
                    <hr>
                    <p class="small text-muted mb-4">Thanks for choosing NET'STUDIO.</p>
                    <a href="index.php" class="btn btn-primary btn-lg px-5 shadow">Back To Home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>