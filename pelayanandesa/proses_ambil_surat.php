<?php
session_start();
require_once 'koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?error=Silakan login untuk mengakses menu ini');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id_surat'])) {
    $id_surat = intval($_POST['id_surat']);
    $user_id = $_SESSION['user_id'];
    // Pastikan surat milik user yang login dan statusnya selesai
    $cek = $conn->query("SELECT id_surat FROM pelayanan_surat WHERE id_surat='$id_surat' AND id_user='$user_id' AND LOWER(status)='selesai'");
    if ($cek && $cek->num_rows > 0) {
        $conn->query("UPDATE pelayanan_surat SET diambil=1 WHERE id_surat='$id_surat'");
        header('Location: riwayat.php?success=Surat sudah diambil');
        exit;
    } else {
        header('Location: riwayat.php?error=Surat tidak valid atau belum selesai');
        exit;
    }
} else {
    header('Location: riwayat.php?error=Permintaan tidak valid');
    exit;
}
?>
