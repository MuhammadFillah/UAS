<?php
// register.php
session_start();
require_once 'config/database.php';

// Jika pengguna sudah login, arahkan ke halaman utama
if(isset($_SESSION['role'])){
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

$database = new Database();
$db = $database->getConnection();
$error_msg = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // 1. Validasi konfirmasi password
    if ($password !== $konfirmasi_password) {
        $error_msg = "Password dan Konfirmasi Password tidak cocok!";
    } else {
        // 2. Cek apakah email sudah terdaftar di database
        $check_query = "SELECT id FROM users WHERE email = :email";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':email', $email);
        $check_stmt->execute();

        if ($check_stmt->rowCount() > 0) {
            $error_msg = "Email sudah terdaftar! Silakan gunakan email lain atau langsung Login.";
        } else {
            // 3. Masukkan data ke database (Role otomatis akan menjadi 'customer')
            // Catatan: Untuk keamanan web asli, password wajib di-hash menggunakan password_hash()
            $insert_query = "INSERT INTO users (nama, email, password) VALUES (:nama, :email, :password)";
            $insert_stmt = $db->prepare($insert_query);
            $insert_stmt->bindParam(':nama', $nama);
            $insert_stmt->bindParam(':email', $email);
            $insert_stmt->bindParam(':password', $password);

            if ($insert_stmt->execute()) {
                $success_msg = "Registrasi berhasil! Silakan menuju halaman Login.";
            } else {
                $error_msg = "Terjadi kesalahan sistem. Registrasi gagal.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Daftar Akun - Bioskop Online</title>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen py-10">
    <div class="w-full max-w-md bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-700">
        <h2 class="text-3xl font-bold text-white text-center mb-6">Daftar Akun Baru</h2>
        
        <?php if($error_msg): ?>
            <div class="bg-red-500 text-white p-3 rounded mb-4 text-sm text-center font-medium">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <?php if($success_msg): ?>
            <div class="bg-green-500 text-white p-3 rounded mb-4 text-sm text-center font-medium">
                <?php echo $success_msg; ?>
                <br>
                <a href="login.php" class="underline font-bold mt-2 inline-block">Klik di sini untuk Login</a>
            </div>
        <?php endif; ?>

        <?php if(!$success_msg): ?>
        <form action="register.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-300 text-sm mb-2">Nama Lengkap</label>
                <input type="text" name="nama" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Masukkan nama Anda">
            </div>
            <div>
                <label class="block text-gray-300 text-sm mb-2">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Masukkan email aktif">
            </div>
            <div>
                <label class="block text-gray-300 text-sm mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Buat password">
            </div>
            <div>
                <label class="block text-gray-300 text-sm mb-2">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Ulangi password">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition mt-4">
                Daftar Sekarang
            </button>
        </form>
        <?php endif; ?>

        <div class="mt-6 text-center text-sm text-gray-400">
            Sudah punya akun? <a href="login.php" class="text-blue-400 hover:underline font-semibold">Login di sini</a>
        </div>
    </div>
</body>
</html>