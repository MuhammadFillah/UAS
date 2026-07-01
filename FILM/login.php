<?php
// login.php
session_start();
require_once 'config/database.php';

// Jika sudah login sebagai admin, langsung arahkan ke admin.php
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){
    header("Location: admin.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Query mencari user berdasarkan email
    $query = "SELECT id, nama, role, password FROM users WHERE email = :email LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Cek password langsung (Gunakan password_verify() jika password di-hash)
        if ($password === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error_msg = "Password salah!";
        }
    } else {
        $error_msg = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login - Bioskop Online</title>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen px-4">

    <div class="w-full max-w-md bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-700">
        <h2 class="text-3xl font-bold text-white text-center mb-6">Login Admin / User</h2>
        
        <?php if($error_msg): ?>
            <div class="bg-red-500 text-white p-3 rounded mb-4 text-sm text-center font-medium">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-300 text-sm mb-2">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Masukkan email">
            </div>
            <div>
                <label class="block text-gray-300 text-sm mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Masukkan password">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                Masuk
            </button>
        </form>
        
        <p class="text-gray-400 text-sm text-center mt-4">
            Belum punya akun? <a href="register.php" class="text-blue-400 hover:underline font-semibold">Daftar di sini</a>
        </p>
    </div>

</body>
</html>