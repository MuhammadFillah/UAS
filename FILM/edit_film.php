<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$error_msg = '';

// 1. MENGAMBIL DATA LAMA
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM movies WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$movie) {
        die("Film tidak ditemukan!");
    }
}

// 2. MENYIMPAN DATA BARU
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $genre = $_POST['genre'];
    $tahun_rilis = $_POST['tahun_rilis'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];
    
    // Ambil path gambar lama dari input hidden
    $poster_path = $_POST['poster_lama']; 

    // PROSES JIKA ADA UPLOAD GAMBAR BARU
    if (isset($_FILES['poster_file']) && $_FILES['poster_file']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['poster_file']['tmp_name'];
        $file_name = $_FILES['poster_file']['name'];
        $nama_unik = time() . '_' . str_replace(" ", "_", $file_name);
        $target_file = "assets/" . $nama_unik;

        if (move_uploaded_file($file_tmp, $target_file)) {
            $poster_path = $target_file; // Gunakan gambar baru
            
            // Hapus gambar lama dari folder uploads agar penyimpanan tidak penuh
            if (!empty($_POST['poster_lama']) && file_exists($_POST['poster_lama'])) {
                unlink($_POST['poster_lama']);
            }
        } else {
            $error_msg = "Gagal mengupload gambar baru.";
        }
    }

    if (empty($error_msg)) {
        $query_update = "UPDATE movies 
                         SET judul=:judul, deskripsi=:deskripsi, genre=:genre, 
                             tahun_rilis=:tahun_rilis, harga=:harga, poster_url=:poster_url, status=:status 
                         WHERE id=:id";
        
        $stmt_update = $db->prepare($query_update);
        $stmt_update->bindParam(':judul', $judul);
        $stmt_update->bindParam(':deskripsi', $deskripsi);
        $stmt_update->bindParam(':genre', $genre);
        $stmt_update->bindParam(':tahun_rilis', $tahun_rilis);
        $stmt_update->bindParam(':harga', $harga);
        $stmt_update->bindParam(':poster_url', $poster_path);
        $stmt_update->bindParam(':status', $status);
        $stmt_update->bindParam(':id', $id);

        if ($stmt_update->execute()) {
            header("Location: admin.php");
            exit();
        } else {
            $error_msg = "Gagal memperbarui data film!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Film - Admin Panel</title>
</head>
<body class="bg-gray-100 font-sans flex min-h-screen items-center justify-center py-10">

    <div class="w-full max-w-2xl bg-white rounded-xl shadow-lg p-8 border border-gray-200">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h2 class="text-2xl font-bold text-gray-800">Edit Data Film</h2>
            <a href="admin.php" class="text-gray-500 hover:text-gray-700 font-medium">&larr; Batal</a>
        </div>

        <?php if($error_msg): ?>
            <div class="bg-red-500 text-white p-3 rounded mb-4 text-sm font-medium">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="edit_film.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" value="<?= $movie['id'] ?>">
            <input type="hidden" name="poster_lama" value="<?= htmlspecialchars($movie['poster_url']) ?>">

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Judul Film</label>
                    <input type="text" name="judul" value="<?= htmlspecialchars($movie['judul']) ?>" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Genre</label>
                    <input type="text" name="genre" value="<?= htmlspecialchars($movie['genre']) ?>" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Tahun Rilis</label>
                    <input type="number" name="tahun_rilis" value="<?= htmlspecialchars($movie['tahun_rilis']) ?>" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-gray-600 text-sm font-semibold mb-2">Harga Sewa (Rp)</label>
                    <input type="number" name="harga" value="<?= round($movie['harga']) ?>" required class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-semibold mb-2">Upload Poster Baru</label>
                <?php if(!empty($movie['poster_url']) && file_exists($movie['poster_url'])): ?>
                    <div class="mb-2">
                        <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="Poster Lama" class="h-24 w-auto rounded border">
                        <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti poster.</p>
                    </div>
                <?php endif; ?>
                <input type="file" name="poster_file" accept="image/*" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-semibold mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"><?= htmlspecialchars($movie['deskripsi']) ?></textarea>
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-semibold mb-2">Status Penayangan</label>
                <select name="status" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="tersedia" <?= ($movie['status'] == 'tersedia') ? 'selected' : '' ?>>Tersedia</option>
                    <option value="tidak_tersedia" <?= ($movie['status'] == 'tidak_tersedia') ? 'selected' : '' ?>>Tidak Tersedia</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition mt-4">
                Update Film
            </button>
        </form>
    </div>

</body>
</html>