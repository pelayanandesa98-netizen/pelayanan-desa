<?php 
include 'layout.php'; 
require_once '../koneksi.php';
$admin_nama = htmlspecialchars($_SESSION['nama'] ?? '-');
$admin_role = htmlspecialchars($_SESSION['role'] ?? '-');
// Pencarian dan pagination
$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$where = $search ? "AND (nik LIKE '%$search%' OR nama_lengkap LIKE '%$search%' OR email LIKE '%$search%')" : '';
$total = $conn->query("SELECT COUNT(*) FROM users WHERE role='warga' $where")->fetch_row()[0];
$pages = ceil($total / $perPage);
$offset = ($page - 1) * $perPage;
$q = $conn->query("SELECT nik, nama_lengkap, email, created_at, last_login FROM users WHERE role='warga' $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
?>
<div style="margin-left:0;">
	<div style="background:linear-gradient(90deg,#16a34a 0%,#166534 100%);color:white;padding:1.7rem 2.2rem 1.2rem 2.2rem;border-radius:0 0 1.5rem 1.5rem;box-shadow:0 6px 32px rgba(22,101,52,0.13);margin-bottom:2.2rem;text-align:center;">
		<h1 style="font-size:2.1rem;font-weight:800;letter-spacing:1px;margin-bottom:0.5rem;">Dashboard Admin</h1>
		<div style="font-size:1.1rem;margin-bottom:0.7rem;opacity:0.93;">Selamat datang, <b><?= $admin_nama ?></b> (<?= $admin_role ?>)</div>
		<div style="font-size:1rem;opacity:0.85;">Kelola data pelayanan dan pengaduan warga melalui menu di samping.</div>
	</div>

	<div style="background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);padding:2rem 1.2rem 1.5rem 1.2rem;">
		<h2 style="font-size:1.25rem;font-weight:700;margin-bottom:1.2rem;color:#166534;">Daftar User Login (Warga)</h2>
		<form method="get" style="margin-bottom:1.2rem;display:flex;gap:0.7rem;align-items:center;">
		  <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari user..." style="border:1px solid #a7f3d0;border-radius:7px;padding:0.5rem 1rem;font-size:1rem;">
		  <button type="submit" style="background:#166534;color:#fff;padding:7px 18px;border-radius:7px;font-weight:600;font-size:1rem;">Cari</button>
		</form>
		<div style="overflow-x:auto;">
			<table style="width:100%;border-collapse:collapse;min-width:600px;">
				<thead>
					<tr style="background:#f0fdf4;color:#166534;">
						<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">NIK</th>
						<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Nama</th>
						<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Email</th>
						<th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Waktu Daftar</th>
					</tr>
				</thead>
				<tbody>
				<?php while($row = $q->fetch_assoc()): ?>
					<tr style="border-bottom:1px solid #e5e7eb;">
						<td style="padding:8px 6px;"><?= htmlspecialchars($row['nik']) ?></td>
						<td style="padding:8px 6px;"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
						<td style="padding:8px 6px;"><?= htmlspecialchars($row['email']) ?></td>
						<td style="padding:8px 6px;"><?= htmlspecialchars($row['created_at']) ?></td>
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
	</div>
</div>
<?php include 'layout_close.php'; ?>