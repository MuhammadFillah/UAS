<?php
session_start();
require_once 'config/database.php';

// 1. Cek apakah user sudah login dan merupakan 'customer'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    // Jika belum login, tendang ke halaman login
    echo "<script>
            alert('Silakan login sebagai pelanggan terlebih dahulu untuk menyewa film!'); 
            window.location.href='login.php';
          </script>";
    exit();
}

if (isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $movie_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // 2. Ambil data harga dari tabel movies berdasarkan ID
    $stmt_movie = $db->prepare("SELECT harga FROM movies WHERE id = :id");
    $stmt_movie->bindParam(':id', $movie_id);
    $stmt_movie->execute();
    $movie = $stmt_movie->fetch(PDO::FETCH_ASSOC);
    
    if ($movie) {
        $total_harga = $movie['harga'];
        
        // 3. Masukkan data ke tabel transactions dengan status default 'pending'
        $query = "INSERT INTO transactions (user_id, movie_id, total_harga, status_transaksi) 
                  VALUES (:user_id, :movie_id, :total_harga, 'pending')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':movie_id', $movie_id);
        $stmt->bindParam(':total_harga', $total_harga);
        
        if ($stmt->execute()) {
            echo "<script>
                    alert('Berhasil menyewa film! Silakan tunggu konfirmasi dari Admin.'); 
                    window.location.href='index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Terjadi kesalahan, gagal memproses transaksi.'); 
                    window.location.href='index.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Film tidak ditemukan.'); 
                window.location.href='index.php';
              </script>";
    }
} else {
    header("Location: index.php");
}
?>