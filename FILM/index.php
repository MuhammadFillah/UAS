<?php
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Mengambil data film dari database PostgreSQL yang statusnya 'tersedia'
$query = "SELECT * FROM movies WHERE status = 'tersedia' ORDER BY id ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Bioskop Online</title>
</head>
<body class="bg-gray-900 text-white font-sans">
    <nav class="bg-gray-800 px-6 py-4 flex justify-between items-center shadow-md">
        <div class="text-2xl font-bold text-blue-500">NontonYuk</div>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="mr-4 text-gray-300 font-medium">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></span>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg font-semibold transition text-sm">Logout</a>
            <?php else: ?>
                <a href="login.php" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg font-semibold transition">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <header class="text-center py-20 bg-gradient-to-b from-gray-800 to-gray-900">
        <h1 class="text-5xl font-extrabold mb-4">Streaming Film Terbaik</h1>
        <p class="text-gray-400 text-lg">Sewa dan tonton film favoritmu kapan saja dan di mana saja.</p>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">
        <h2 class="text-2xl font-bold mb-6">Sedang Populer</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            
            <?php foreach ($movies as $row) : ?>
            <div class="bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-700">
                <?php if($row['poster_url']): ?>
                    <img src="<?= htmlspecialchars($row['poster_url']) ?>" alt="Poster" class="w-full h-64 object-cover">
                <?php else: ?>
                    <div class="h-64 bg-gray-700 flex items-center justify-center text-gray-500 font-medium text-sm">Tanpa Gambar</div>
                <?php endif; ?>
                
                <div class="p-4">
                    <span class="text-xs bg-gray-700 text-gray-300 px-2 py-1 rounded font-semibold"><?= htmlspecialchars($row['genre']) ?></span>
                    <h3 class="font-bold text-lg mt-2 truncate"><?= htmlspecialchars($row['judul']) ?></h3>
                    <div class="flex justify-between items-center mt-3">
                        <span class="text-blue-400 font-bold">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                        
                        <a href="checkout.php?id=<?= $row['id'] ?>" onclick="return confirm('Sewa film <?= addslashes($row['judul']) ?> seharga Rp <?= number_format($row['harga'], 0, ',', '.') ?>?');" class="bg-blue-600 hover:bg-blue-700 text-sm text-white px-3 py-1 rounded transition inline-block">Sewa</a>
                        
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (count($movies) == 0): ?>
                <p class="text-gray-500 col-span-full text-center">Belum ada film yang tersedia saat ini.</p>
            <?php endif; ?>

        </div>
    </main>
</body>
</html>