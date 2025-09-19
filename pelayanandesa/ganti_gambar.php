<?php
// ganti_gambar.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$target_dir = "images/";
$uploadOk = 1;
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['gambar_baru']) && $_FILES['gambar_baru']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['gambar_baru']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $target_file = $target_dir . "desalinggarutama.jpg";
            if (move_uploaded_file($_FILES['gambar_baru']['tmp_name'], $target_file)) {
                $msg = "Gambar berhasil diganti.";
            } else {
                $msg = "Gagal mengupload gambar.";
            }
        } else {
            $msg = "Format file tidak didukung.";
        }
    } else {
        $msg = "Tidak ada file yang diupload.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Gambar Utama</title>
    <link rel="stylesheet" href="https://cdn.tailwindcss.com">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md mt-10">
        <h2 class="text-xl font-bold mb-4 text-green-700">Ganti Gambar Utama</h2>
        <?php if ($msg): ?>
            <div class="mb-4 text-center text-sm text-green-700 font-semibold"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block mb-2">Pilih gambar baru (jpg/png/gif):</label>
                <input type="file" name="gambar_baru" accept="image/*" class="border rounded p-2 w-full" required>
            </div>
            <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">Upload</button>
        </form>
        <a href="index.php" class="block mt-6 text-green-700 hover:underline text-center">Kembali ke Beranda</a>
    </div>
</body>
</html>
