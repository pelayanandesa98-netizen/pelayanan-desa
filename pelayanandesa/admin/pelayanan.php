<?php include 'layout.php'; ?>
<h1 style="font-size:1.5rem;font-weight:700;margin-bottom:1.5rem;color:#166534;">Data Pengajuan Surat Warga</h1>
<?php
require_once '../koneksi.php';
$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$where = $search ? "WHERE jenis_surat LIKE '%$search%' OR status LIKE '%$search%' OR tanggal_pengajuan LIKE '%$search%'" : '';
$total = $conn->query("SELECT COUNT(*) FROM pelayanan_surat $where")->fetch_row()[0];
$pages = ceil($total / $perPage);
$offset = ($page - 1) * $perPage;
$belum = $conn->query("SELECT COUNT(*) FROM pelayanan_surat WHERE status='Diajukan' OR status='Diproses'")->fetch_row()[0];
$selesai = $conn->query("SELECT COUNT(*) FROM pelayanan_surat WHERE status='Selesai'")->fetch_row()[0];
$q = $conn->query("SELECT pelayanan_surat.*, users.nik, users.nama_lengkap FROM pelayanan_surat LEFT JOIN users ON pelayanan_surat.id_user = users.id $where ORDER BY tanggal_pengajuan DESC LIMIT $perPage OFFSET $offset");
?>
<style>
@media (max-width: 700px) {
  .admin-card-wrap { flex-direction: column !important; gap: 1rem !important; }
  .admin-card { min-width: 160px !important; padding: 1.1rem 1rem !important; font-size: 0.97rem !important; }
  .admin-table th, .admin-table td { font-size: 0.93rem !important; padding: 7px 4px !important; }
  .admin-pagination a { font-size: 0.97rem !important; padding: 7px 8px !important; }
}
</style>
<div style="margin-bottom:2rem;">
   <div class="admin-card-wrap" style="display:flex;gap:2.5rem;justify-content:center;align-items:center;">
	   <div class="admin-card" style="background:linear-gradient(90deg,#fef08a,#fde047);color:#92400e;padding:2.2rem 2.5rem 2rem 2.5rem;border-radius:1.5rem;box-shadow:0 2px 16px #fef08a80;min-width:260px;text-align:center;">
		   <div style="font-size:2.2rem;font-weight:800;line-height:1;"><?= $belum ?></div>
		   <div style="font-size:1.2rem;font-weight:600;">Belum Diproses</div>
	   </div>
	   <div class="admin-card" style="background:linear-gradient(90deg,#bbf7d0,#4ade80);color:#166534;padding:2.2rem 2.5rem 2rem 2.5rem;border-radius:1.5rem;box-shadow:0 2px 16px #bbf7d080;min-width:260px;text-align:center;">
		   <div style="font-size:2.2rem;font-weight:800;line-height:1;"><?= $selesai ?></div>
		   <div style="font-size:1.2rem;font-weight:600;">Selesai</div>
	   </div>
   </div>
</div>
<?php if (!empty($_GET['error'])): ?>
<div style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:1rem 1.5rem;border-radius:1rem;margin-bottom:1.5rem;font-weight:600;font-size:1.08rem;text-align:center;box-shadow:0 2px 12px #fca5a580;">
  <?= htmlspecialchars($_GET['error']) ?>
</div>
<?php endif; ?>
<div style="margin-bottom:1.2rem;">
	<a href="tambah_pelayanan.php" style="background:#16a34a;color:#fff;padding:0.7rem 1.2rem;border-radius:8px;text-decoration:none;font-weight:600;">+ Tambah Pengajuan</a>
</div>
<div style="background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);padding:2rem 1.2rem 1.5rem 1.2rem;overflow-x:auto;">
	 <form method="get" style="margin-bottom:1.2rem;display:flex;gap:0.7rem;align-items:center;flex-wrap:wrap;">
		 <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari surat..." style="border:1px solid #a7f3d0;border-radius:7px;padding:0.5rem 1rem;font-size:1rem;min-width:180px;">
		 <button type="submit" style="background:#166534;color:#fff;padding:7px 18px;border-radius:7px;font-weight:600;font-size:1rem;">Cari</button>
	 </form>
	 <div style="overflow-x:auto;">
	 <table class="admin-table" style="width:100%;border-collapse:collapse;min-width:700px;">
		<thead>
			<tr style="background:#f0fdf4;color:#166534;">
				<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">No</th>
				<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">NIK</th>
				<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Nama Lengkap</th>
				<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Jenis Surat</th>
				<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Tanggal Pengajuan</th>
				<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Status</th>
				<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Aksi</th>
				<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Ubah Status</th>
				<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Chat WA</th>
			</tr>
		</thead>
		<tbody>
		<?php $no = $offset + 1; while($row = $q->fetch_assoc()): ?>
			<tr style="border-bottom:1px solid #e5e7eb;">
				<td style="padding:8px 6px; text-align:center;"> <?= $no++; ?> </td>
				<td style="padding:8px 6px;"> <?= htmlspecialchars($row['nik']) ?> </td>
				<td style="padding:8px 6px;"> <?= htmlspecialchars($row['nama_lengkap']) ?> </td>
				<td style="padding:8px 6px;"> <?= htmlspecialchars($row['jenis_surat']) ?> </td>
				<td style="padding:8px 6px;"> <?= htmlspecialchars($row['tanggal_pengajuan']) ?> </td>
				<td style="padding:8px 6px;"> <?= htmlspecialchars($row['status']) ?> </td>
				<td style="padding:8px 6px; text-align:center;">
					<a href="detail/detail.php?id=<?= $row['id_surat'] ?>" style="color:#16a34a;font-weight:600;text-decoration:underline;">Detail</a> |
					<form method="post" action="proses_pelayanan_admin.php" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
						<input type="hidden" name="id" value="<?= $row['id_surat'] ?>">
						<input type="hidden" name="aksi" value="hapus">
						<button type="submit" style="background:none;border:none;color:#dc2626;font-weight:600;cursor:pointer;">Hapus</button>
					</form>
				</td>
				<td style="padding:8px 6px; text-align:center;">
					<form method="post" action="proses_pelayanan_admin.php" style="display:inline-block;" onsubmit="return cekKeteranganTolak(this)">
						<input type="hidden" name="id" value="<?= $row['id_surat'] ?>">
						<input type="hidden" name="aksi" value="status">
						<select name="status" class="status-select" style="padding:4px 8px;border-radius:6px;" onchange="toggleKeteranganTolak(this)">
							<option value="Diajukan" <?= $row['status']==='Diajukan'?'selected':'' ?>>Diajukan</option>
							<option value="Diproses" <?= $row['status']==='Diproses'?'selected':'' ?>>Diproses</option>
							<option value="Selesai" <?= $row['status']==='Selesai'?'selected':'' ?>>Selesai</option>
							<option value="Ditolak" <?= $row['status']==='Ditolak'?'selected':'' ?>>Ditolak</option>
						</select>
						<input type="text" name="keterangan" placeholder="Keterangan penolakan" style="display:none;margin-top:4px;padding:4px 8px;border-radius:6px;border:1px solid #f87171;width:140px;" class="keterangan-tolak">
						<button type="submit" style="background:#16a34a;color:#fff;padding:2px 10px;border-radius:6px;border:none;font-weight:600;">Ubah</button>
					</form>
					<script>
					function toggleKeteranganTolak(select) {
						var input = select.form.querySelector('.keterangan-tolak');
						if (select.value === 'Ditolak') {
							input.style.display = '';
							input.required = true;
						} else {
							input.style.display = 'none';
							input.required = false;
						}
					}
					function cekKeteranganTolak(form) {
						var select = form.querySelector('.status-select');
						var input = form.querySelector('.keterangan-tolak');
						if (select.value === 'Ditolak' && (!input.value || input.value.trim() === '')) {
							alert('Keterangan penolakan wajib diisi!');
							input.focus();
							return false;
						}
						return true;
					}
					</script>
				</td>
				<td style="padding:8px 6px; text-align:center;">
					<?php
						// Ambil nomor HP dari tabel users
						$nohp = '';
						if (!empty($row['nik'])) {
							$qhp = $conn->query("SELECT no_hp FROM users WHERE nik='".$conn->real_escape_string($row['nik'])."' LIMIT 1");
							if ($qhp && ($rhp = $qhp->fetch_assoc())) {
								$nohp = preg_replace('/[^0-9]/', '', $rhp['no_hp']);
								if (substr($nohp,0,1)==='0') $nohp = '62'.substr($nohp,1);
							}
						}
						if ($nohp):
					?>
						<a href="https://wa.me/<?= $nohp ?>" target="_blank" style="background:#25d366;color:white;padding:6px 14px;border-radius:7px;font-weight:600;text-decoration:none;box-shadow:0 1px 6px #25d36622;display:inline-block;">
							<i class="fa fa-whatsapp"></i> Chat WA
						</a>
					<?php else: ?>
						<span style="color:#aaa;font-size:0.95rem;">-</span>
					<?php endif; ?>
				</td>
			</tr>
		<?php endwhile; ?>
		</tbody>
	</table>
		 <!-- Pagination -->
		 <div style="margin-top:1.2rem;text-align:center;">
			 <?php if ($pages > 1): ?>
				 <div class="admin-pagination" style="display:inline-flex;gap:0.3rem;flex-wrap:wrap;">
					 <?php for($i=1;$i<=$pages;$i++): ?>
						 <a href="?search=<?= urlencode($search) ?>&page=<?= $i ?>" style="padding:6px 13px;border-radius:6px;font-weight:600;font-size:1rem;<?= $i==$page?'background:#166534;color:#fff;':'background:#f0fdf4;color:#166534;' ?>text-decoration:none;display:inline-block;"> <?= $i ?> </a>
					 <?php endfor; ?>
				 </div>
			 <?php endif; ?>
		 </div>
		 </div>
</div>
<?php include 'layout_close.php'; ?>
