<?php
// proses_pengaduan.php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelapor = $_POST['nama_pelapor'] ?? '';
    $nik = $_POST['nik'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    $status = 'Diajukan';
    $created_at = date('Y-m-d H:i:s');

    // Upload file KTP
    $foto_ktp = '';
    if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto_ktp']['name'], PATHINFO_EXTENSION);
        $nama_file = 'ktp_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        $target = 'uploads/' . $nama_file;
        if (!is_dir('uploads')) mkdir('uploads', 0777, true);
        if (move_uploaded_file($_FILES['foto_ktp']['tmp_name'], $target)) {
            $foto_ktp = $target;
        }
    }
    // Upload file KK
    $foto_kk = '';
    if (isset($_FILES['foto_kk']) && $_FILES['foto_kk']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto_kk']['name'], PATHINFO_EXTENSION);
        $nama_file = 'kk_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        $target = 'uploads/' . $nama_file;
        if (!is_dir('uploads')) mkdir('uploads', 0777, true);
        if (move_uploaded_file($_FILES['foto_kk']['tmp_name'], $target)) {
            $foto_kk = $target;
        }
    }

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO pengaduan (nama_pelapor, nik, kategori, foto_ktp, foto_kk, deskripsi, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssssssss', $nama_pelapor, $nik, $kategori, $foto_ktp, $foto_kk, $deskripsi, $status, $created_at);
    if ($stmt->execute()) {
        echo "<script>alert('Pengaduan berhasil dikirim!');window.location='pengaduan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengirim pengaduan!');window.location='pengaduan.php';</script>";
    }
    $stmt->close();
    $conn->close();
    exit;
}
?>
