<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!-- navbar.php -->
<style>
  .navbar-main {background:#166534;padding:1.1rem 0.5rem;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100;box-shadow:0 2px 8px rgba(0,0,0,0.04);min-height:68px;}
  .navbar-brand {display:flex;align-items:center;gap:0.9rem;}
  .navbar-brand img {height:44px;width:auto;border-radius:6px;object-fit:cover;}
  .navbar-brand span {font-weight:bold;color:white;font-size:1.15rem;letter-spacing:1px;white-space:nowrap;}
  .navbar-menu {list-style:none;display:flex;gap:2rem;margin:0;padding:0;}
  .navbar-menu li a {color:white;text-decoration:none;font-weight:500;}
  .navbar-toggle {display:none;background:none;border:none;color:white;font-size:2rem;cursor:pointer;}
  @media (max-width: 900px) {
    .navbar-menu {gap:1.1rem;}
    .navbar-brand img {height:38px;}
    .navbar-brand span {font-size:1rem;}
  }
  @media (max-width: 700px) {
    .navbar-main {flex-wrap:wrap;padding:0.7rem 0.5rem;}
    .navbar-menu {flex-direction:column;gap:0.5rem;width:100%;background:#166534;position:absolute;left:0;top:100%;display:none;box-shadow:0 2px 8px rgba(0,0,0,0.08);padding:0.7rem 0;}
    .navbar-menu.active {display:flex;}
    .navbar-toggle {display:block;}
  }
</style>
<nav class="navbar-main">
  <div class="navbar-brand">
    <img src="images/logo-desa.png" alt="Logo 1" />
    <img src="images/logo-bandungbedas.gif" alt="Logo 2" />
    <span>Desa Linggar</span>
  </div>
  <button class="navbar-toggle" aria-label="Menu" onclick="document.querySelector('.navbar-menu').classList.toggle('active')">
    <span class="fa fa-bars"></span>
  </button>
  <ul class="navbar-menu">
    <li><a href="index.php">Home</a></li>
    <?php if (isset($_SESSION['user_id'])): ?>
      <li><a href="pelayanan.php">Pelayanan</a></li>
      <li><a href="riwayat.php">Riwayat</a></li>
    <?php endif; ?>
    <li><a href="pengaduan.php">Pengaduan</a></li>
    <?php if (isset($_SESSION['user_id'])): ?>
      <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>
<script>
  // Tutup menu saat klik di luar menu pada mobile
  document.addEventListener('click', function(e) {
    const menu = document.querySelector('.navbar-menu');
    const toggle = document.querySelector('.navbar-toggle');
    if(menu && toggle && menu.classList.contains('active')) {
      if(!menu.contains(e.target) && !toggle.contains(e.target)) {
        menu.classList.remove('active');
      }
    }
  });
</script>
