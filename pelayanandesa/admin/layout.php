<?php
// layout.php - Template dasar admin
if (session_status() === PHP_SESSION_NONE) session_start();
// Session timeout 30 menit
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset(); session_destroy();
    header('Location: ../login.php?error=Sesi habis, silakan login ulang');
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
  header('Location: ../login.php?error=Hanya admin yang bisa mengakses dashboard ini');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { font-family: Arial, sans-serif; background: #f0fdf4; margin: 0; }
    .sidebar { width: 220px; background: #166534; color: #fff; min-height: 100vh; position: fixed; top: 0; left: 0; }
    .sidebar h2 { text-align: center; padding: 1.2rem 0; margin: 0; font-size: 1.3rem; letter-spacing: 1px; }
    .sidebar ul { list-style: none; padding: 0; margin: 0; }
    .sidebar ul li { border-bottom: 1px solid #14532d; }
    .sidebar ul li a { display: block; color: #fff; text-decoration: none; padding: 1rem 1.5rem; transition: background 0.2s; }
    .sidebar ul li a:hover, .sidebar ul li.active a { background: #15803d; }
    .main { margin-left: 220px; padding: 2rem 2rem 2rem 2.5rem; }
    @media (max-width: 800px) {
      .sidebar { width: 100%; position: static; min-height: auto; }
      .main { margin-left: 0; padding: 1rem; }
    }
  </style>
</head>
<body>
  <div class="sidebar">
  <!-- Form pencarian di sidebar dihapus sesuai permintaan -->
    <div style="display:flex;flex-direction:column;align-items:center;gap:0.7rem;padding-top:1.2rem;">
      <img src="/pelayanandesa/images/logo-desa.png" alt="Logo Desa" style="height:48px;width:auto;border-radius:8px;object-fit:cover;" />
      <img src="/pelayanandesa/images/logo-bandungbedas.gif" alt="Logo Bandung Bedas" style="height:38px;width:auto;border-radius:8px;object-fit:cover;" />
  <!-- Foto kepala desa di sidebar dihapus sesuai permintaan -->
    </div>
    <h2 style="margin-top:0.7rem;">Admin Desa Linggar</h2>
    <ul>
      <li class="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>">
        <a href="<?= (strpos($_SERVER['PHP_SELF'], '/detail/') !== false ? '../index.php' : 'index.php') ?>"><i class="fa fa-home"></i> Dashboard</a>
      </li>
      <li class="<?= (basename($_SERVER['PHP_SELF']) == 'kelola_tampilan.php') ? 'active' : '' ?>">
        <a href="<?= (strpos($_SERVER['PHP_SELF'], '/detail/') !== false ? '../kelola_tampilan.php' : 'kelola_tampilan.php') ?>"><i class="fa fa-paint-brush"></i> Kelola Tampilan Depan</a>
      </li>
      <li class="<?= (basename($_SERVER['PHP_SELF']) == 'pelayanan.php' || (isset($_SERVER['PHP_SELF']) && strpos($_SERVER['PHP_SELF'], '/detail/') !== false)) ? 'active' : '' ?>">
        <a href="<?= (strpos($_SERVER['PHP_SELF'], '/detail/') !== false ? '../pelayanan.php' : 'pelayanan.php') ?>"><i class="fa fa-file-alt"></i> Pelayanan Surat</a>
      </li>
      <li class="<?= basename($_SERVER['PHP_SELF']) == 'pengaduan.php' ? 'active' : '' ?>">
        <a href="<?= (strpos($_SERVER['PHP_SELF'], '/detail/') !== false ? '../pengaduan.php' : 'pengaduan.php') ?>"><i class="fa fa-comments"></i> Pengaduan</a>
      </li>
      <li class="<?= basename($_SERVER['PHP_SELF']) == 'user.php' ? 'active' : '' ?>">
        <a href="<?= (strpos($_SERVER['PHP_SELF'], '/detail/') !== false ? '../user.php' : 'user.php') ?>"><i class="fa fa-users"></i> Kelola User</a>
      </li>
      <li><a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>
  <div class="main">
