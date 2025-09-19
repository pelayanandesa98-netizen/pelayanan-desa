<?php
// proses_login.php
session_start();
require 'koneksi.php';

// Session timeout 30 menit
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset(); session_destroy();
}
$_SESSION['LAST_ACTIVITY'] = time();

$nikOrEmail = trim($_POST['nikOrEmail'] ?? '');
$password   = $_POST['password'] ?? '';

if ($nikOrEmail === '' || $password === '') {
    header('Location: login.php?error=Email/NIK dan password wajib diisi!');
    exit;
}

$stmt = $conn->prepare('SELECT id, nama_lengkap, nik, email, password, role FROM users WHERE email=? OR nik=?');
$stmt->bind_param('ss', $nikOrEmail, $nikOrEmail);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama']    = $user['nama_lengkap'];
    $_SESSION['nik']     = $user['nik'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['role']    = $user['role'];
    $_SESSION['LAST_ACTIVITY'] = time();
    if ($user['role'] === 'admin') {
        header('Location: admin/index.php');
    } elseif ($user['role'] === 'kades') {
        header('Location: kades_dashboard.php');
    } else {
        header('Location: index.php');
    }
    exit;
} else {
    header('Location: login.php?error=Login gagal, cek NIK/email dan sandi!');
    exit;
}
?>
