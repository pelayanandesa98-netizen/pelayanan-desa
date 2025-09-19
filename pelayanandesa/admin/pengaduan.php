<?php include 'layout.php'; ?>
<h1 style="font-size:1.5rem;font-weight:700;margin-bottom:1.5rem;color:#166534;">Data Pengaduan Warga</h1>
<?php
require_once '../koneksi.php';
$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$where = $search ? "WHERE nama_pelapor LIKE '%$search%' OR nik LIKE '%$search%' OR kategori LIKE '%$search%' OR deskripsi LIKE '%$search%' OR status LIKE '%$search%' OR created_at LIKE '%$search%'" : '';
$total = $conn->query("SELECT COUNT(*) FROM pengaduan $where")->fetch_row()[0];
$pages = ceil($total / $perPage);
$offset = ($page - 1) * $perPage;
$q = $conn->query("SELECT * FROM pengaduan $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
?>
<div style="background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);padding:2rem 1.2rem 1.5rem 1.2rem;overflow-x:auto;">
		<form method="get" style="margin-bottom:1.2rem;display:flex;gap:0.7rem;align-items:center;">
			<input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari pengaduan..." style="border:1px solid #a7f3d0;border-radius:7px;padding:0.5rem 1rem;font-size:1rem;">
			<button type="submit" style="background:#166534;color:#fff;padding:7px 18px;border-radius:7px;font-weight:600;font-size:1rem;">Cari</button>
		</form>
		<table style="width:100%;border-collapse:collapse;min-width:800px;">
				<thead>
						<tr style="background:#f0fdf4;color:#166534;">
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">No</th>
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Nama Pelapor</th>
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">NIK</th>
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Kategori</th>
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Deskripsi</th>
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Status</th>
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Tanggal</th>
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">KTP</th>
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">KK</th>
								<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Aksi</th>
						</tr>
				</thead>
				<tbody>
				<?php $no = $offset + 1; while($row = $q->fetch_assoc()): ?>
						<tr style="border-bottom:1px solid #e5e7eb;">
								<td style="padding:8px 6px; text-align:center;"> <?= $no++; ?> </td>
								<td style="padding:8px 6px;"> <?= htmlspecialchars($row['nama_pelapor']) ?> </td>
								<td style="padding:8px 6px;"> <?= htmlspecialchars($row['nik']) ?> </td>
								<td style="padding:8px 6px;"> <?= htmlspecialchars($row['kategori']) ?> </td>
								<td style="padding:8px 6px;max-width:220px;overflow-wrap:break-word;"> <?= nl2br(htmlspecialchars($row['deskripsi'])) ?> </td>
								<td style="padding:8px 6px;"> <?= htmlspecialchars($row['status']) ?> </td>
								<td style="padding:8px 6px;"> <?= htmlspecialchars($row['created_at']) ?> </td>
								<td style="padding:8px 6px; text-align:center;">
										<?php if ($row['foto_ktp']): ?>
												<a href="../<?= htmlspecialchars($row['foto_ktp']) ?>" target="_blank" style="color:#16a34a;text-decoration:underline;">Lihat</a>
										<?php else: ?>-
										<?php endif; ?>
								</td>
								<td style="padding:8px 6px; text-align:center;">
										<?php if ($row['foto_kk']): ?>
												<a href="../<?= htmlspecialchars($row['foto_kk']) ?>" target="_blank" style="color:#16a34a;text-decoration:underline;">Lihat</a>
										<?php else: ?>-
										<?php endif; ?>
								</td>
								<td style="padding:8px 6px; text-align:center;">
									<form method="post" action="proses_pengaduan_admin.php" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
										<input type="hidden" name="id" value="<?= $row['id_pengaduan'] ?>">
										<input type="hidden" name="aksi" value="hapus">
										<button type="submit" style="background:none;border:none;color:#dc2626;font-weight:600;cursor:pointer;">Hapus</button>
									</form>
								</td>
						</tr>
				<?php endwhile; ?>
				</tbody>
		</table>
		<!-- Pagination -->
		<div style="margin-top:1.2rem;text-align:center;">
			<?php if ($pages > 1): ?>
				<div style="display:inline-flex;gap:0.3rem;">
					<?php for($i=1;$i<=$pages;$i++): ?>
						<a href="?search=<?= urlencode($search) ?>&page=<?= $i ?>" style="padding:6px 13px;border-radius:6px;font-weight:600;font-size:1rem;<?= $i==$page?'background:#166534;color:#fff;':'background:#f0fdf4;color:#166534;' ?>text-decoration:none;display:inline-block;"> <?= $i ?> </a>
					<?php endfor; ?>
				</div>
			<?php endif; ?>
		</div>
</div>
<?php include 'layout_close.php'; ?>
