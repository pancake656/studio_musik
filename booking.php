<?php
session_start();
include 'koneksi.php'; 

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$id_studio = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM studio WHERE id_studio = '$id_studio'");
$studio = mysqli_fetch_assoc($query);

if (isset($_POST['proses_booking'])) {
    $id_user = $_SESSION['id_user'];
    $tgl = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $durasi = $_POST['durasi'];
    $metode = $_POST['metode_pembayaran']; 
    $total = $studio['harga_per_jam'] * $durasi;

    $cek = mysqli_query($conn, "SELECT * FROM booking WHERE id_studio = '$id_studio' AND tgl_booking = '$tgl' AND jam_mulai = '$jam'");
    
    if (mysqli_num_rows($cek) > 0) {
        $error = "Maaf, jadwal pada jam tersebut sudah penuh/dipesan orang lain.";
    } else {
        $insert = "INSERT INTO booking (id_user, id_studio, tgl_booking, jam_mulai, durasi, total_bayar, status_pembayaran, metode_pembayaran) 
                   VALUES ('$id_user', '$id_studio', '$tgl', '$jam', '$durasi', '$total', 'pending', '$metode')";
        
        if (mysqli_query($conn, $insert)) {
            header("Location: booking_sukses.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Booking - NET'STUDIO</title>
    <link href="css/styles.css" rel="stylesheet" />
    <script>
        function tampilkanInfoBank() {
            var metode = document.getElementById("metode_pembayaran").value;
            var infoBank = document.getElementById("info_bank");
            if (metode === "transfer") {
                infoBank.style.display = "block";
            } else {
                infoBank.style.display = "none";
            }
        }
    </script>
    <style>
    .btn-primary {
        background-color: #45392e !important;
        border-color: #45392e !important;
        color: white !important;
        font-weight: bold;
        padding: 12px;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #3A3027 !important;
        border-color: #3A3027 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .form-control:focus, .form-select:focus {
        border-color: #45392e !important;
        box-shadow: 0 0 0 0.25rem rgba(139, 69, 19, 0.25) !important;
    }
</style>
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4 text-center">Book Your Session</h3>
                        <hr>
                        <p>Studio: <strong><?= $studio['nama_studio']; ?></strong></p>
                        <p>Price: <strong>Rp <?= number_format($studio['harga_per_jam'], 0, ',', '.'); ?>/Hours</strong></p>
                        
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger small"><?= $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="small fw-bold">Select Date</label>
                                <input type="date" name="tanggal" class="form-control" required min="<?= date('Y-m-d'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold">Start Time</label>
                                <select name="jam" class="form-control" required>
                                    <option value="08:00">08:00</option>
                                    <option value="09:00">09:00</option>
                                    <option value="10:00">10:00</option>
                                    <option value="11:00">11:00</option>
                                    <option value="12:00">12:00</option>
                                    <option value="13:00">13:00</option>
                                    <option value="14:00">14:00</option>
                                    <option value="15:00">15:00</option>
                                    <option value="16:00">16:00</option>
                                    <option value="17:00">17:00</option>
                                    <option value="18:00">18:00</option>
                                    <option value="19:00">19:00</option>
                                    <option value="20:00">20:00</option>
                                </select>
                            </div>
                            <div class="mb-3">
    <label class="small fw-bold">Duration (Hours)</label>
    <input type="number" name="durasi" id="duration" class="form-control" min="1" max="5" value="1" required oninput="calculateTotal()">
</div>

<div class="mb-3 p-3 rounded" style="background-color: #FFF8E1; border: 1px solid #45392e;">
    <label class="small fw-bold d-block text-muted mb-1">Total Price</label>
    <h5 class="fw-bold mb-0" style="color: #45392e;">
        Rp <span id="total_display"><?= number_format($studio['harga_per_jam'], 0, ',', '.'); ?></span>
    </h5>
</div>

                            <div class="mb-3">
                                <label class="small fw-bold">Payment Method</label>
                                <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" required onchange="tampilkanInfoBank()">
                                    <option value="cash">Cash (Pay on the Spot)</option>
                                    <option value="transfer">Bank Transfer</option>
                                </select>
                            </div>

                            <div id="info_bank" class="alert py-3 text-center" style="display:none; background-color: #FFF8E1; border: 1px solid #3A3027; color: #3A3027;">
    <small class="fw-bold d-block mb-2">Please scan the QR Code below to pay:</small>
    
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=Mandiri-66016215-NETSTUDIO" 
         alt="Payment QR Code" 
         class="img-fluid mb-2 shadow-sm" 
         style="border: 5px solid white; border-radius: 10px;">
    
    <div class="mt-2">
        <strong class="d-block">Bank Mandiri: 66016215</strong>
        <small class="text-muted">Account Name: NET'STUDIO</small>
    </div>
</div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="proses_booking" class="btn btn-primary btn-lg shadow">Lock Your Studio</button>
                                <a href="index.php" class="btn btn-light">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
function calculateTotal() {
    const pricePerHour = <?= $studio['harga_per_jam']; ?>;
    const durationInput = document.getElementById('duration');
    const durationValue = parseInt(durationInput.value) || 0;
    const total = pricePerHour * durationValue;
    const displayElement = document.getElementById('total_display');
    displayElement.innerText = total.toLocaleString('id-ID');
}
</script>
</body>
</html>