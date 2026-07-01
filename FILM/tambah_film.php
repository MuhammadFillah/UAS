<?php
session_start();
require_once 'config/database.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $genre = $_POST['genre'];
    $tahun_rilis = $_POST['tahun_rilis'];
    $harga = $_POST['harga'];
    $status = $_POST['status']; 
    
    $poster_path = ''; // Default kosong jika tidak ada gambar

    // PROSES UPLOAD GAMBAR
    if (isset($_FILES['poster_file']) && $_FILES['poster_file']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['poster_file']['tmp_name'];
        $file_name = $_FILES['poster_file']['name'];
        
        // Buat nama file unik agar tidak bentrok jika ada nama gambar yang sama
        $nama_unik = time() . '_' . str_replace(" ", "_", $file_name);
        $target_dir = "assets/";
        $target_file = $target_dir . $nama_unik;

        // Pindahkan file dari penyimpanan sementara ke folder uploads/
        if (move_uploaded_file($file_tmp, $target_file)) {
            $poster_path = $target_file; // Ini yang disimpan ke database (misal: uploads/169000_gambar.jpg)
        } else {
            $error_msg = "Gagal memindahkan file gambar ke folder uploads.";
        }
    }

    // Jika tidak ada error upload, lanjutkan simpan ke database
    if (empty($error_msg)) {
        $query = "INSERT INTO movies (judul, deskripsi, genre, tahun_rilis, harga, poster_url, status) 
                  VALUES (:judul, :deskripsi, :genre, :tahun_rilis, :harga, :poster_url, :status)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':judul', $judul);
        $stmt->bindParam(':deskripsi', $deskripsi);
        $stmt->bindParam(':genre', $genre);
        $stmt->bindParam(':tahun_rilis', $tahun_rilis);
        $stmt->bindParam(':harga', $harga);
        $stmt->bindParam(':poster_url', $poster_path); // Simpan path gambarnya
        $stmt->bindParam(':status', $status);

        if ($stmt->execute()) {
            header("Location: admin.php");
            exit();
        } else {
            $error_msg = "Gagal menyimpan data film ke database!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Tambah Film - Admin Panel</title>
</head>
<body class="bg-gray-100 font-sans flex min-h-screen items-center justify-center py-10">

    <div class="w-full max-w-2xl bg-white rounded-xl shadow-lg p-8 border border-gray-200">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Data Film Baru</h2>
            <a href="admin.php" class="text-gray-500 hover:text-gray-700 font-medium">&larr; Kembali</a>
        </div>

        <?php if($error_msg): ?>
            <div class="bg-red-500 text-white p-3 rounded mb-4 text-sm font-medium">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="tambah_film.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Judul Film</label>
                    <input type="text" name="judul" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Genre</label>
                    <input type="text" name="genre" required placeholder="Contoh: Sci-Fi, Action" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Tahun Rilis</label>
                    <input type="number" name="tahun_rilis" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Harga Sewa (Rp)</label>
                    <input type="number" name="harga" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-semibold mb-2">Upload Poster (Gambar)</label>
                <input type="file" name="poster_file" accept="image/*" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-semibold mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"></textarea>
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-semibold mb-2">Status Penayangan</label>
                <select name="status" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="tersedia">Tersedia</option>
                    <option value="tidak_tersedia">Tidak Tersedia</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition mt-4">
                Simpan Film
            </button>
        </form>
    </div>

</body>
</html>