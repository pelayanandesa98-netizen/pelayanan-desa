<?php
// proses_pengaduan_admin.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
require_once '../koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'hapus' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    // Hapus file KTP dan KK jika ada
    $q = $conn->query("SELECT foto_ktp, foto_kk FROM pengaduan WHERE id_pengaduan=$id");
    if ($row = $q->fetch_assoc()) {
        if (!empty($row['foto_ktp']) && file_exists('../'.$row['foto_ktp'])) {
            @unlink('../'.$row['foto_ktp']);
        }
        if (!empty($row['foto_kk']) && file_exists('../'.$row['foto_kk'])) {
            @unlink('../'.$row['foto_kk']);
        }
    }
    $conn->query("DELETE FROM pengaduan WHERE id_pengaduan=$id");
    header('Location: pengaduan.php?msg=hapus_sukses');
    exit;
}
header('Location: pengaduan.php?error=invalid');
exit;
