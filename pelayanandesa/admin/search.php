<?php
// search.php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
  header('Location: ../login.php');
  exit;
}
require_once '../koneksi.php';
$q = trim($_GET['q'] ?? '');
$results = [];
if ($q !== '') {
  // Cari di users
  $users = $conn->query("SELECT * FROM users WHERE nik LIKE '%$q%' OR nama_lengkap LIKE '%$q%' OR email LIKE '%$q%' ");
  while($row = $users->fetch_assoc()) $results['users'][] = $row;
  // Cari di pelayanan_surat
  $surat = $conn->query("SELECT * FROM pelayanan_surat WHERE nama LIKE '%$q%' OR keterangan LIKE '%$q%' ");
  while($row = $surat->fetch_assoc()) $results['pelayanan_surat'][] = $row;
  // Cari di pengaduan
  $pengaduan = $conn->query("SELECT * FROM pengaduan WHERE isi_pengaduan LIKE '%$q%' OR nama LIKE '%$q%' ");
  while($row = $pengaduan->fetch_assoc()) $results['pengaduan'][] = $row;
}
include 'layout.php';
?>
<div style="background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px #16653422;padding:2rem 1.2rem 1.5rem 1.2rem;max-width:900px;margin:2rem auto;">
  <h2 style="font-size:1.25rem;font-weight:700;margin-bottom:1.2rem;color:#166534;">Hasil Pencarian: <span style="color:#16a34a;">"<?= htmlspecialchars($q) ?>"</span></h2>
  <?php if ($q === ''): ?>
    <div style="color:#dc2626;">Masukkan kata kunci pencarian.</div>
  <?php else: ?>
    <?php if (empty($results)): ?>
      <div style="color:#dc2626;">Tidak ada data ditemukan.</div>
    <?php endif; ?>
    <?php if (!empty($results['users'])): ?>
      <h3 style="margin-top:1.5rem;color:#166534;font-size:1.1rem;">User</h3>
      <table style="width:100%;margin-bottom:1.2rem;border-collapse:collapse;">
        <tr style="background:#f0fdf4;color:#166534;">
          <th style="padding:8px 6px;">NIK</th><th>Nama</th><th>Email</th><th>Role</th>
        </tr>
        <?php foreach($results['users'] as $u): ?>
        <tr style="border-bottom:1px solid #e5e7eb;">
          <td style="padding:8px 6px;"> <?= htmlspecialchars($u['nik']) ?> </td>
          <td style="padding:8px 6px;"> <?= htmlspecialchars($u['nama_lengkap']) ?> </td>
          <td style="padding:8px 6px;"> <?= htmlspecialchars($u['email']) ?> </td>
          <td style="padding:8px 6px;"> <?= htmlspecialchars($u['role']) ?> </td>
        </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
    <?php if (!empty($results['pelayanan_surat'])): ?>
      <h3 style="margin-top:1.5rem;color:#166534;font-size:1.1rem;">Pelayanan Surat</h3>
      <table style="width:100%;margin-bottom:1.2rem;border-collapse:collapse;">
        <tr style="background:#f0fdf4;color:#166534;">
          <th style="padding:8px 6px;">Nama</th><th>Keterangan</th><th>Status</th>
        </tr>
        <?php foreach($results['pelayanan_surat'] as $s): ?>
        <tr style="border-bottom:1px solid #e5e7eb;">
          <td style="padding:8px 6px;"> <?= htmlspecialchars($s['nama']) ?> </td>
          <td style="padding:8px 6px;"> <?= htmlspecialchars($s['keterangan']) ?> </td>
          <td style="padding:8px 6px;"> <?= htmlspecialchars($s['status']) ?> </td>
        </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
    <?php if (!empty($results['pengaduan'])): ?>
      <h3 style="margin-top:1.5rem;color:#166534;font-size:1.1rem;">Pengaduan</h3>
      <table style="width:100%;margin-bottom:1.2rem;border-collapse:collapse;">
        <tr style="background:#f0fdf4;color:#166534;">
          <th style="padding:8px 6px;">Nama</th><th>Isi Pengaduan</th><th>Status</th>
        </tr>
        <?php foreach($results['pengaduan'] as $p): ?>
        <tr style="border-bottom:1px solid #e5e7eb;">
          <td style="padding:8px 6px;"> <?= htmlspecialchars($p['nama']) ?> </td>
          <td style="padding:8px 6px;"> <?= htmlspecialchars($p['isi_pengaduan']) ?> </td>
          <td style="padding:8px 6px;"> <?= htmlspecialchars($p['status']) ?> </td>
        </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php include 'layout_close.php'; ?>
