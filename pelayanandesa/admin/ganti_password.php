<?php
// ganti_password.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../koneksi.php';
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $q = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $q->bind_param('i', $user_id);
    $q->execute();
    $q->bind_result($hash);
    $q->fetch();
    $q->close();
    if (!password_verify($old, $hash)) {
        $msg = "Password lama salah.";
    } elseif (strlen($new) < 6) {
        $msg = "Password baru minimal 6 karakter.";
    } elseif ($new !== $confirm) {
        $msg = "Konfirmasi password tidak cocok.";
    } else {
        $new_hash = password_hash($new, PASSWORD_DEFAULT);
        $q = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $q->bind_param('si', $new_hash, $user_id);
        $q->execute();
        $q->close();
        $msg = "Password berhasil diganti.";
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center">
    <div class="bg-white p-14 rounded shadow-md w-full max-w-md mt-10">
        <h2 class="text-xl font-bold mb-4 text-green-700">Ganti Password</h2>
        <?php if ($msg): ?>
            <div class="mb-4 text-center text-sm <?= $msg === 'Password berhasil diganti.' ? 'text-green-700' : 'text-red-600' ?> font-semibold"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        <form method="post" onsubmit="return validatePassword()">
            <div class="mb-4 relative">
                <label class="block mb-1 font-semibold">Password Lama</label>
                <input type="password" name="old_password" id="old_password" class="border rounded p-2 w-full pr-10" required>
                <button type="button" class="absolute right-3 top-8 text-gray-500" onclick="togglePassword('old_password')"><i class="fa fa-eye"></i></button>
            </div>
                        <div class="mb-4 relative">
                                <label class="block mb-1 font-semibold">Password Baru</label>
                                <div class="relative">
                                    <input type="password" name="new_password" id="new_password" class="border rounded p-2 w-full pr-10" required>
                                    <span onclick="togglePassword('new_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 cursor-pointer"><i class="fa fa-eye" id="eye_new"></i></span>
                                </div>
                        </div>
                        <div class="mb-4 relative">
                                <label class="block mb-1 font-semibold">Konfirmasi Password Baru</label>
                                <div class="relative">
                                    <input type="password" name="confirm_password" id="confirm_password" class="border rounded p-2 w-full pr-10" required>
                                    <span onclick="togglePassword('confirm_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 cursor-pointer"><i class="fa fa-eye" id="eye_confirm"></i></span>
                                </div>
                        </div>
            <div id="pwError" class="text-red-600 text-sm mb-2" style="display:none;"></div>
            <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">Ganti Password</button>
        </form>
        <script>
        function togglePassword(id) {
            var input = document.getElementById(id);
            var eye = document.getElementById('eye_' + (id === 'new_password' ? 'new' : id === 'confirm_password' ? 'confirm' : 'old'));
            if (input.type === 'password') {
                input.type = 'text';
                if (eye) eye.classList.remove('fa-eye');
                if (eye) eye.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                if (eye) eye.classList.remove('fa-eye-slash');
                if (eye) eye.classList.add('fa-eye');
            }
        }
        function validatePassword() {
            var newPw = document.getElementById('new_password').value;
            var confirmPw = document.getElementById('confirm_password').value;
            var error = '';
            if (newPw.length < 6) {
                error = 'Password baru minimal 6 karakter.';
            } else if (!/[A-Za-z]/.test(newPw) || !/[0-9]/.test(newPw)) {
                error = 'Password baru harus mengandung huruf dan angka.';
            } else if (newPw !== confirmPw) {
                error = 'Konfirmasi password tidak cocok.';
            }
            if (error) {
                document.getElementById('pwError').innerText = error;
                document.getElementById('pwError').style.display = '';
                return false;
            }
            document.getElementById('pwError').style.display = 'none';
            return true;
        }
        </script>
        <a href="index.php" class="block mt-6 text-green-700 hover:underline text-center">Kembali ke Dashboard</a>
    </div>
</body>
</html>
