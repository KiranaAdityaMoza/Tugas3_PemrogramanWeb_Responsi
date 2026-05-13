<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $delete = mysqli_query($conn, "DELETE FROM users WHERE id = '$id'");
    
    if ($delete) {
        header("Location: dashboard.php");
    } else {
        echo "Gagal menghapus data.";
    }
} else {
    header("Location: dashboard.php");
}
?>