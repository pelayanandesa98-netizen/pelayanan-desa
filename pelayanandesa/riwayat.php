<?php
session_start();
// Session timeout 30 menit
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
	session_unset(); session_destroy();
	header('Location: login.php?error=Sesi habis, silakan login ulang');
	exit;
}
$_SESSION['LAST_ACTIVITY'] = time();
if (!isset($_SESSION['user_id'])) {
	header('Location: login.php?error=Silakan login untuk mengakses menu ini');
	exit;
}
include 'navbar.php';
require_once 'koneksi.php';
$user_id = $_SESSION['user_id'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Riwayat Pengajuan & Pengaduan</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
	   <style>
		   body { font-family: Arial, sans-serif; background: #f0fdf4; margin: 0; padding: 0; }
		   .container { max-width: 1100px; margin: 40px auto; padding: 20px; }
		   h1 { text-align: center; color: #166534; margin-bottom: 15px; }
		   h2 { color: #166534; margin-top: 2.5rem; margin-bottom: 1rem; }
		   .table-responsive { width: 100%; overflow-x: auto; }
		   table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 1.2rem; box-shadow: 0 2px 16px rgba(22,101,52,0.07); margin-bottom: 2.5rem; min-width: 500px; }
		   th, td { padding: 10px 8px; border-bottom: 1px solid #e5e7eb; word-break: break-word; }
		   th { background: #f0fdf4; color: #166534; }
		   td { color: #333; }
		   .aksi-link { color: #16a34a; text-decoration: underline; font-weight: 600; }
		   @media (max-width: 700px) {
			   .container { padding: 4px; }
			   table { font-size: 12px; min-width: 320px; }
			   th, td { padding: 7px 4px; }
		   }
	   </style>
</head>
<body>
	<section class="container">
		<h1>Riwayat Pengajuan Surat Anda</h1>

		<h2>Pengajuan Surat</h2>
		<div style="background:#fef9c3;color:#92400e;padding:10px 18px;border-radius:8px;font-weight:600;margin-bottom:18px;font-size:1rem;">
				Mohon tunggu proses surat Anda selama <b>10-30 menit</b> setelah pengajuan. Status surat akan diperbaharui oleh admin.
		</div>
		<?php
		$notif = '';
		// Tambahkan field 'diambil' pada query jika sudah ada di database
		$qnotif = $conn->query("SELECT COUNT(*) as jml FROM pelayanan_surat WHERE id_user='$user_id' AND LOWER(status)='selesai' AND (diambil IS NULL OR diambil=0)");
		if ($qnotif && ($rowNotif = $qnotif->fetch_assoc()) && $rowNotif['jml'] > 0) {
			echo '<div id="notif-selesai" style="background:#d1fae5;color:#065f46;padding:12px 18px;border-radius:8px;font-weight:600;margin-bottom:18px;">Ada surat yang sudah selesai, silakan ambil ke desa.</div>';
		}
		?>
		<div class="table-responsive">
		<table>
			<thead>
				<tr>
					<th>No</th>
					<th>Jenis Surat</th>
					<th>Tanggal Pengajuan</th>
					<th>Status</th>
					<th>Diambil</th>
				</tr>
			</thead>
			<tbody>
			<?php
			$q = $conn->query("
				SELECT id_surat, jenis_surat, tanggal_pengajuan, status, keterangan, diambil
				FROM pelayanan_surat
				WHERE id_user = '$user_id'
				ORDER BY tanggal_pengajuan DESC
			");
			$no=1;
			while($row = $q->fetch_assoc()): ?>
				<tr>
					<td><?= $no++ ?></td>
					<td><?= htmlspecialchars($row['jenis_surat']) ?></td>
					<td><?= htmlspecialchars($row['tanggal_pengajuan']) ?></td>
					<td>
						<?php if (strtolower($row['status']) === 'selesai'): ?>
							<span style="color:#16a34a;font-weight:600;">Selesai, silahkan ambil ke desa</span>
							<div style="color:#166534;font-size:0.97em;margin-top:2px;">Keterangan: Anda akan dihubungi via WhatsApp jika surat sudah beres.</div>
						<?php elseif (strtolower($row['status']) === 'ditolak'): ?>
							<span style="color:#dc2626;font-weight:600;">Ditolak</span>
							<?php if (!empty($row['keterangan'])): ?>
								<div style="color:#b91c1c;font-size:0.97em;margin-top:2px;">Keterangan: <?= htmlspecialchars($row['keterangan']) ?></div>
							<?php endif; ?>
						<?php else: ?>
							<?= htmlspecialchars($row['status']) ?>
						<?php endif; ?>
					</td>
					<td style="text-align:center;">
						<?php if (!empty($row['diambil']) && $row['diambil']): ?>
							<span style="color:#166534;font-weight:600;">Sudah diambil</span>
						<?php elseif (strtolower($row['status']) === 'selesai'): ?>
							<form method="post" action="proses_ambil_surat.php" style="display:inline;">
            <input type="hidden" name="id_surat" value="<?= $row['id_surat'] ?>">
            <button type="submit" style="background:#16a34a;color:#fff;padding:6px 14px;border-radius:7px;font-weight:600;border:none;cursor:pointer;">Sudah Diambil</button>
        </form>
						<?php else: ?>
							<span style="color:#b91c1c;font-weight:600;">Belum diambil</span>
						<?php endif; ?>
					</td>
				</tr>
			<?php endwhile; ?>
			</tbody>
		</table>
		</div>


	</section>
	<?php include 'footer.php'; ?>
</body>
</html>
