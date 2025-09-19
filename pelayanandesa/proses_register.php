<?php
// proses_register.php
require 'koneksi.php';

// Ambil dan trim input
$nama    = trim($_POST['nama'] ?? '');
$nik     = trim($_POST['nik'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
$nohp    = trim($_POST['nohp'] ?? '');
$email   = trim($_POST['email'] ?? '');
$password= $_POST['password'] ?? '';
$ulangi  = $_POST['ulangi'] ?? '';

// Validasi nama (hanya huruf dan spasi)
if (!preg_match('/^[a-zA-Z\s]+$/u', $nama)) {
    header('Location: register.php?error=Nama hanya boleh huruf dan spasi');
    exit;
}
// Validasi NIK 16 digit
if (!preg_match('/^\d{16}$/', $nik)) {
    header('Location: register.php?error=NIK harus 16 digit angka');
    exit;
}
// Validasi no HP Indonesia
if (!preg_match('/^(\+62|62|08)[0-9]{8,13}$/', $nohp)) {
    header('Location: register.php?error=No HP tidak valid');
    exit;
}
// Validasi email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: register.php?error=Format email tidak valid');
    exit;
}
// Validasi password
if ($password !== $ulangi) {
    header('Location: register.php?error=Konfirmasi sandi tidak cocok');
    exit;
}
if (strlen($password) < 6) {
    header('Location: register.php?error=Kata sandi minimal 6 karakter');
    exit;
}

// Cek email/nik sudah terdaftar
$stmt = $conn->prepare('SELECT id FROM users WHERE email=? OR nik=?');
$stmt->bind_param('ss', $email, $nik);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    header('Location: register.php?error=Email atau NIK sudah terdaftar');
    exit;
}
$stmt->close();

// Simpan user baru
$hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'warga';
$stmt = $conn->prepare('INSERT INTO users (nama_lengkap, nik, alamat, no_hp, email, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->bind_param('sssssss', $nama, $nik, $alamat, $nohp, $email, $hash, $role);
if ($stmt->execute()) {
    header('Location: login.php?success=Registrasi berhasil, silakan login!');
} else {
    header('Location: register.php?error=Registrasi gagal');
}
$stmt->close();
$conn->close();
?>
