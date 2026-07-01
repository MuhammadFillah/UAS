<?php
session_start();
require_once 'config/database.php';

// Cek sesi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Cek apakah ada ID yang dikirimkan di URL
if (isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $id = $_GET['id'];

    // Eksekusi query hapus
    $query = "DELETE FROM movies WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        // Jika berhasil, kembali ke admin.php
        header("Location: admin.php");
        exit();
    } else {
        echo "Gagal menghapus data!";
    }
} else {
    header("Location: admin.php");
    exit();
}
?>