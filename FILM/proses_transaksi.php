<?php
session_start();
require_once 'config/database.php';

// Pastikan hanya admin yang bisa melakukan aksi ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];
    
    // Tentukan status berdasarkan aksi yang diklik
    if ($aksi == 'setuju') {
        $status = 'berhasil';
    } elseif ($aksi == 'tolak') {
        $status = 'batal';
    } else {
        $status = 'pending';
    }

    // PERBAIKAN POSTGRESQL: Menambahkan "::trx_status" agar PDO tidak bentrok dengan tipe ENUM
    $query = "UPDATE transactions SET status_transaksi = :status::trx_status WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
}

// Kembalikan admin ke halaman dasbor
header("Location: admin.php");
exit();
?>