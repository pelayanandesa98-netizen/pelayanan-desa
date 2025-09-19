<?php
include 'layout.php';
require_once '../koneksi.php';
$jenis_list = [
  'Domisili','Pindah','Kematian','Kelahiran','Kurang Mampu','Usaha','Penghasilan','Belum Menikah','Pernah Menikah','Beda Identitas'
];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$err = '';
if ($id < 1) { echo '<div style="color:red;">ID tidak valid.</div>'; include 'layout_close.php'; exit; }
$q = $conn->query("SELECT * FROM pelayanan_surat WHERE id_surat=$id LIMIT 1");
$data = $q->fetch_assoc();
if (!$data) { echo '<div style="color:red;">Data tidak ditemukan.</div>'; include 'layout_close.php'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $jenis = $_POST['jenis_surat'] ?? '';
  $status = $_POST['status'] ?? '';
  if (!in_array($jenis, $jenis_list)) $err = 'Jenis surat tidak valid!';
  if (!in_array($status, ['Diproses','Disetujui','Ditolak'])) $err = 'Status tidak valid!';
  if (!$err) {
    $conn->query("UPDATE pelayanan_surat SET jenis_surat='$jenis', status='$status' WHERE id_surat=$id");
    header('Location: pelayanan.php?msg=edit'); exit;
  }
}
?>
<h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.2rem;color:#166534;">Edit Pengajuan Surat</h1>
<?php if($err): ?><div style="color:red;"><?= $err ?></div><?php endif; ?>
<form method="post" style="background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);padding:2rem 1.2rem 1.5rem 1.2rem;max-width:400px;">
  <label>Jenis Surat:</label><br>
  <select name="jenis_surat" required style="padding:8px 12px;border-radius:8px;margin-bottom:1.2rem;width:100%;">
    <?php foreach($jenis_list as $j): ?>
      <option value="<?= $j ?>" <?= $data['jenis_surat']===$j?'selected':'' ?>><?= $j ?></option>
    <?php endforeach; ?>
  </select><br>
  <label>Status:</label><br>
  <select name="status" required style="padding:8px 12px;border-radius:8px;margin-bottom:1.2rem;width:100%;">
    <option value="Diproses" <?= $data['status']==='Diproses'?'selected':'' ?>>Diproses</option>
    <option value="Disetujui" <?= $data['status']==='Disetujui'?'selected':'' ?>>Disetujui</option>
    <option value="Ditolak" <?= $data['status']==='Ditolak'?'selected':'' ?>>Ditolak</option>
  </select><br>
  <button type="submit" style="background:#eab308;color:#fff;padding:0.7rem 1.2rem;border-radius:8px;font-weight:600;">Update</button>
  <a href="pelayanan.php" style="margin-left:1.2rem;">Batal</a>
</form>
<?php include 'layout_close.php'; ?>
