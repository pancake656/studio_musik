<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];


$data = mysqli_query($conn, "SELECT foto FROM studio WHERE id_studio = '$id'");
$row = mysqli_fetch_assoc($data);
unlink("../assets/img/" . $row['foto']);

$query = "DELETE FROM studio WHERE id_studio = '$id'";
if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='studio_tampil.php';</script>";
}
?>