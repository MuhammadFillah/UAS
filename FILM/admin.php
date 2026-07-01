<?php
session_start();
require_once 'config/database.php';

// 1. Cek Keamanan: Pastikan yang masuk hanya Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// 2. Mengambil Data Statistik untuk Dashboard
$stmtTotalFilm = $db->query("SELECT COUNT(*) as total FROM movies");
$totalFilm = $stmtTotalFilm->fetch(PDO::FETCH_ASSOC)['total'];

$stmtPendapatan = $db->query("SELECT SUM(total_harga) as total FROM transactions WHERE status_transaksi = 'berhasil'");
$pendapatan = $stmtPendapatan->fetch(PDO::FETCH_ASSOC)['total'];
$pendapatan = $pendapatan ? $pendapatan : 0; 

$stmtPending = $db->query("SELECT COUNT(*) as total FROM transactions WHERE status_transaksi = 'pending'");
$pendingTransaksi = $stmtPending->fetch(PDO::FETCH_ASSOC)['total'];

// 3. Mengambil Data Master Film
$stmtMovies = $db->query("SELECT * FROM movies ORDER BY id ASC");
$movies = $stmtMovies->fetchAll(PDO::FETCH_ASSOC);

// 4. MENGAMBIL DATA TRANSAKSI (JOIN dengan tabel users dan movies)
$queryTrans = "SELECT t.id, t.tanggal_transaksi, t.total_harga, t.status_transaksi, 
                      u.nama AS nama_user, m.judul AS judul_film
               FROM transactions t
               JOIN users u ON t.user_id = u.id
               JOIN movies m ON t.movie_id = m.id
               ORDER BY t.tanggal_transaksi DESC";
$stmtTrans = $db->query($queryTrans);
$transactions = $stmtTrans->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Dashboard - Bioskop Online</title>
</head>
<body class="bg-gray-100 font-sans flex min-h-screen">

    <aside class="w-64 bg-gray-900 text-white flex flex-col">
        <div class="p-6 text-2xl font-bold text-blue-500 border-b border-gray-800">AdminPanel</div>
        <div class="p-4 text-sm text-gray-400">
            Halo, <span class="font-bold text-white"><?= htmlspecialchars($_SESSION['nama']) ?></span>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="admin.php" class="block bg-blue-600 text-white px-4 py-2 rounded-lg">Dashboard & Film</a>
        </nav>
        <div class="p-4 border-t border-gray-800">
            <a href="logout.php" class="block text-red-400 hover:text-red-300 font-semibold">Log Out</a>
        </div>
    </aside>

    <main class="flex-1 p-8">
        
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard Overview</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 border-l-4 border-l-blue-500">
                <p class="text-gray-500 text-sm font-semibold uppercase">Total Film</p>
                <p class="text-3xl font-bold text-gray-800 mt-2"><?= $totalFilm ?> Judul</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 border-l-4 border-l-green-500">
                <p class="text-gray-500 text-sm font-semibold uppercase">Total Pendapatan</p>
                <p class="text-3xl font-bold text-green-600 mt-2">Rp <?= number_format($pendapatan, 0, ',', '.') ?></p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 border-l-4 border-l-orange-500">
                <p class="text-gray-500 text-sm font-semibold uppercase">Transaksi Pending</p>
                <p class="text-3xl font-bold text-orange-500 mt-2"><?= $pendingTransaksi ?> Order</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-10">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h2 class="text-xl font-bold text-gray-800">Data Master Film</h2>
                <a href="tambah_film.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition inline-block">+ Tambah Film</a>
            </div>
            <div class="overflow-x-auto h-96"> <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 text-gray-600 sticky top-0 shadow-sm">
                        <tr>
                            <th class="p-4 border-b">ID</th>
                            <th class="p-4 border-b">Judul</th>
                            <th class="p-4 border-b">Genre</th>
                            <th class="p-4 border-b">Harga</th>
                            <th class="p-4 border-b">Status</th>
                            <th class="p-4 border-b text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movies as $row) : ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 border-b font-medium text-gray-500"><?= $row['id'] ?></td>
                            <td class="p-4 border-b font-bold text-gray-800"><?= htmlspecialchars($row['judul']) ?></td>
                            <td class="p-4 border-b text-gray-500"><?= htmlspecialchars($row['genre']) ?></td>
                            <td class="p-4 border-b text-gray-800 font-medium">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td class="p-4 border-b">
                                <?php if($row['status'] == 'tersedia'): ?>
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Tersedia</span>
                                <?php else: ?>
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">Tidak Tersedia</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 border-b text-center space-x-2">
                                <a href="edit_film.php?id=<?= $row['id'] ?>" class="text-orange-500 hover:underline text-sm font-semibold">Edit</a>
                                <a href="hapus_film.php?id=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus film ini?');" class="text-red-500 hover:underline text-sm font-semibold">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-gray-50">
                <h2 class="text-xl font-bold text-gray-800">Daftar Transaksi Terbaru</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="p-4 border-b">Tgl Transaksi</th>
                            <th class="p-4 border-b">Nama User</th>
                            <th class="p-4 border-b">Judul Film</th>
                            <th class="p-4 border-b">Total Pembayaran</th>
                            <th class="p-4 border-b">Status</th>
                            <th class="p-4 border-b text-center">Aksi Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $trx) : ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 border-b text-gray-500 text-sm">
                                <?= date('d M Y, H:i', strtotime($trx['tanggal_transaksi'])) ?>
                            </td>
                            <td class="p-4 border-b font-medium"><?= htmlspecialchars($trx['nama_user']) ?></td>
                            <td class="p-4 border-b"><?= htmlspecialchars($trx['judul_film']) ?></td>
                            <td class="p-4 border-b font-bold">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                            
                            <td class="p-4 border-b">
                                <?php if($trx['status_transaksi'] == 'pending'): ?>
                                    <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded text-xs font-bold">Pending</span>
                                <?php elseif($trx['status_transaksi'] == 'berhasil'): ?>
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Berhasil</span>
                                <?php else: ?>
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">Batal</span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="p-4 border-b text-center space-x-2">
                                <?php if($trx['status_transaksi'] == 'pending'): ?>
                                    <a href="proses_transaksi.php?id=<?= $trx['id'] ?>&aksi=setuju" onclick="return confirm('Setujui transaksi ini?');" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs font-bold transition">Setujui</a>
                                    
                                    <a href="proses_transaksi.php?id=<?= $trx['id'] ?>&aksi=tolak" onclick="return confirm('Tolak/batalkan transaksi ini?');" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold transition">Tolak</a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs italic">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if (count($transactions) == 0): ?>
                            <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>