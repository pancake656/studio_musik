<?php
session_start();
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $hapus = mysqli_query($conn, "DELETE FROM users WHERE id_user = '$id'");
    
    if ($hapus) {
        echo "<script>alert('User berhasil dihapus!'); window.location='user_tampil.php';</script>";
    }
}
?>