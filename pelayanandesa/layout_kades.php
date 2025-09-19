<?php
// layout_kades.php - Template sidebar khusus kades
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'kades') {
  header('Location: login.php?error=Hanya Kades yang bisa mengakses dashboard ini');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Kades</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { font-family: Arial, sans-serif; background: #f0fdf4; margin: 0; }
    .sidebar { width: 220px; background: #2563eb; color: #fff; min-height: 100vh; position: fixed; top: 0; left: 0; }
    .sidebar h2 { text-align: center; padding: 1.2rem 0; margin: 0; font-size: 1.3rem; letter-spacing: 1px; }
    .sidebar ul { list-style: none; padding: 0; margin: 0; }
    .sidebar ul li { border-bottom: 1px solid #1e40af; }
    .sidebar ul li a { display: block; color: #fff; text-decoration: none; padding: 1rem 1.5rem; transition: background 0.2s; }
    .sidebar ul li a:hover, .sidebar ul li.active a { background: #1e40af; }
    .main { margin-left: 220px; padding: 2rem 2rem 2rem 2.5rem; }
    @media (max-width: 800px) {
      .sidebar { width: 100%; position: static; min-height: auto; }
      .main { margin-left: 0; padding: 1rem; }
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <div style="display:flex;flex-direction:column;align-items:center;gap:0.7rem;padding-top:1.2rem;">
      <img src="/pelayanandesa/images/logo-desa.png" alt="Logo Desa" style="height:48px;width:auto;border-radius:8px;object-fit:cover;" />
      <img src="/pelayanandesa/images/logo-bandungbedas.gif" alt="Logo Bandung Bedas" style="height:38px;width:auto;border-radius:8px;object-fit:cover;" />
    </div>
    <h2 style="margin-top:0.7rem;">Kades Desa Linggar</h2>
    <ul>
      <li class="active"><a href="kades_dashboard.php"><i class="fa fa-user-tie"></i> Dashboard Kades</a></li>
  <li><a href="/pelayanandesa/logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </div>
  <div class="main">
