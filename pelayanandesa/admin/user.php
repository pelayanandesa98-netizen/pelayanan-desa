<?php
include 'layout.php';
require_once '../koneksi.php';
$msg = '';
// Hapus user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $hapus_id = intval($_POST['hapus_id']);
    if ($hapus_id > 0) {
        $conn->query("DELETE FROM users WHERE id=$hapus_id");
        $msg = '<div style="color:#dc2626;font-weight:600;margin-bottom:1rem;">User berhasil dihapus.</div>';
    }
}
// Ubah role
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['role'])) {
    $id = intval($_POST['id']);
    $role = $_POST['role'];
    if (in_array($role, ['warga','admin','kades'])) {
        $conn->query("UPDATE users SET role='$role' WHERE id=$id");
        $msg = '<div style="color:#16a34a;font-weight:600;margin-bottom:1rem;">Role user berhasil diubah.</div>';
    }
}
// Pencarian dan pagination
$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$where = $search ? "WHERE nik LIKE '%$search%' OR nama_lengkap LIKE '%$search%' OR email LIKE '%$search%'" : '';
$total = $conn->query("SELECT COUNT(*) FROM users $where")->fetch_row()[0];
$pages = ceil($total / $perPage);
$offset = ($page - 1) * $perPage;
$q = $conn->query("SELECT id, nik, nama_lengkap, email, no_hp, role FROM users $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
?>
<style>
@media (max-width: 700px) {
    .admin-user-table th, .admin-user-table td { font-size: 0.93rem !important; padding: 7px 4px !important; }
    .admin-user-pagination a { font-size: 0.97rem !important; padding: 7px 8px !important; }
    .admin-user-modal { max-width: 98vw !important; padding: 1.1rem 0.5rem 1.1rem 0.5rem !important; }
}
</style>
<div style="background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);padding:2rem 1.2rem 1.5rem 1.2rem;">
    <h2 style="font-size:1.25rem;font-weight:700;margin-bottom:1.2rem;color:#166534;">Kelola User & Role</h2>
    <?= $msg ?>
    <form method="get" style="margin-bottom:1.2rem;display:flex;gap:0.7rem;align-items:center;">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari user..." style="border:1px solid #a7f3d0;border-radius:7px;padding:0.5rem 1rem;font-size:1rem;">
      <button type="submit" style="background:#166534;color:#fff;padding:7px 18px;border-radius:7px;font-weight:600;font-size:1rem;">Cari</button>
    </form>
    <button onclick="showTambahUserModal()" style="background:#166534;color:#fff;padding:7px 18px;border-radius:7px;font-weight:600;font-size:1rem;margin-bottom:1.2rem;cursor:pointer;">+ Tambah User</button>
    <div style="overflow-x:auto;">
    <table class="admin-user-table" style="width:100%;border-collapse:collapse;min-width:600px;">
            <thead>
                <tr style="background:#f0fdf4;color:#166534;">
                    <th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">NIK</th>
                    <th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Nama</th>
                    <th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Email</th>
                    <th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">No HP</th>
                    <th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Role</th>
                    <th style="padding:10px 8px;border-bottom:2px solid #a7f3d0;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $q->fetch_assoc()): ?>
                <tr style="border-bottom:1px solid #e5e7eb;">
                    <td style="padding:8px 6px;"> <?= htmlspecialchars($row['nik']) ?> </td>
                    <td style="padding:8px 6px;"> <?= htmlspecialchars($row['nama_lengkap']) ?> </td>
                    <td style="padding:8px 6px;"> <?= htmlspecialchars($row['email']) ?> </td>
                    <td style="padding:8px 6px;"> <?= htmlspecialchars($row['no_hp']) ?> </td>
                    <td style="padding:8px 6px;"> <?= htmlspecialchars($row['role']) ?> </td>
                    <td style="padding:8px 6px;">
                        <form method="post" style="display:inline-block;margin-right:6px;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <select name="role" style="padding:2px 8px;">
                                <option value="warga" <?= $row['role']=='warga'?'selected':'' ?>>warga</option>
                                <option value="admin" <?= $row['role']=='admin'?'selected':'' ?>>admin</option>
                                <option value="kades" <?= $row['role']=='kades'?'selected':'' ?>>kades</option>
                            </select>
                            <button type="submit" style="background:#16a34a;color:#fff;border:none;padding:3px 10px;border-radius:5px;margin-left:4px;">Ubah</button>
                        </form>
                        <form method="post" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                            <input type="hidden" name="hapus_id" value="<?= $row['id'] ?>">
                            <button type="submit" style="background:#dc2626;color:#fff;border:none;padding:3px 10px;border-radius:5px;">Hapus</button>
                        </form>
                        <button type="button" onclick="showPasswordModal(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['nama_lengkap'])) ?>')" style="background:#166534;color:#fff;border:none;padding:3px 10px;border-radius:5px;margin-left:4px;cursor:pointer;font-weight:600;">Ganti Password</button>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
                                        </table>
                                        <!-- Pagination -->
                                        <div style="margin-top:1.2rem;text-align:center;">
                                            <?php if ($pages > 1): ?>
                                                <div class="admin-user-pagination" style="display:inline-flex;gap:0.3rem;flex-wrap:wrap;">
                                                    <?php for($i=1;$i<=$pages;$i++): ?>
                                                        <a href="?search=<?= urlencode($search) ?>&page=<?= $i ?>" style="padding:6px 13px;border-radius:6px;font-weight:600;font-size:1rem;<?= $i==$page?'background:#166534;color:#fff;':'background:#f0fdf4;color:#166534;' ?>text-decoration:none;display:inline-block;"> <?= $i ?> </a>
                                                    <?php endfor; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                <!-- Modal Tambah User -->
                                <div id="tambahUserModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:9999;align-items:center;justify-content:center;">
                                    <div class="admin-user-modal" style="background:#fff;padding:2.2rem 2rem 2rem 2rem;border-radius:1.1rem;box-shadow:0 2px 16px #16653422;max-width:370px;width:95%;margin:auto;position:relative;display:flex;flex-direction:column;align-items:stretch;">
                                        <button onclick="closeTambahUserModal()" style="position:absolute;top:10px;right:14px;background:none;border:none;font-size:1.3rem;color:#dc2626;cursor:pointer;">&times;</button>
                                        <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:1.1rem;color:#166534;text-align:center;letter-spacing:0.5px;">Tambah User Baru</h3>
                                        <form method="post" id="tambahUserForm" style="display:flex;flex-direction:column;gap:0.7rem;">
                                            <div style="display:flex;flex-direction:column;gap:0.2rem;">
                                                <label style="font-weight:600;margin-bottom:2px;">NIK</label>
                                                <input type="text" name="tambah_nik" required maxlength="20" style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:0.5rem 0.8rem;">
                                            </div>
                                            <div style="display:flex;flex-direction:column;gap:0.2rem;">
                                                <label style="font-weight:600;margin-bottom:2px;">Nama Lengkap</label>
                                                <input type="text" name="tambah_nama" required maxlength="100" style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:0.5rem 0.8rem;">
                                            </div>
                                            <div style="display:flex;flex-direction:column;gap:0.2rem;">
                                                <label style="font-weight:600;margin-bottom:2px;">Email</label>
                                                <input type="email" name="tambah_email" required maxlength="100" style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:0.5rem 0.8rem;">
                                            </div>
                                            <div style="display:flex;flex-direction:column;gap:0.2rem;">
                                                <label style="font-weight:600;margin-bottom:2px;">Password</label>
                                                <input type="password" name="tambah_password" required minlength="6" style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:0.5rem 0.8rem;">
                                            </div>
                                            <div style="display:flex;flex-direction:column;gap:0.2rem;">
                                                <label style="font-weight:600;margin-bottom:2px;">Role</label>
                                                <select name="tambah_role" required style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:0.5rem 0.8rem;">
                                                    <option value="warga">warga</option>
                                                    <option value="admin">admin</option>
                                                    <option value="kades">kades</option>
                                                </select>
                                            </div>
                                            <button type="submit" style="background:#166534;color:white;padding:0.7rem 0;border-radius:7px;font-weight:700;font-size:1.08rem;cursor:pointer;margin-top:0.3rem;letter-spacing:0.2px;box-shadow:0 1px 6px #16653422;">Tambah User</button>
                                        </form>
                                    </div>
                                </div>
                                <script>
                                function showTambahUserModal() {
                                    document.getElementById('tambahUserModal').style.display = 'flex';
                                }
                                function closeTambahUserModal() {
                                    document.getElementById('tambahUserModal').style.display = 'none';
                                }
                                // Tutup modal jika klik di luar
                                window.onclick = function(event) {
                                    var modal = document.getElementById('tambahUserModal');
                                    if (event.target === modal) closeTambahUserModal();
                                    var modal2 = document.getElementById('passwordModal');
                                    if (event.target === modal2) closePasswordModal();
                                }
                                </script>
                        <!-- Modal Ganti Password User -->
                                                <div id="passwordModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:9999;align-items:center;justify-content:center;">
                                                      <div class="admin-user-modal" style="background:#fff;padding:3rem 2rem 2rem 2rem;border-radius:1.1rem;box-shadow:0 2px 16px #16653422;max-width:370px;width:95%;margin:auto;position:relative;display:flex;flex-direction:column;align-items:stretch;">
                                                        <button onclick="closePasswordModal()" style="position:absolute;top:10px;right:14px;background:none;border:none;font-size:1.3rem;color:#dc2626;cursor:pointer;">&times;</button>
                                                        <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:1.1rem;color:#166534;text-align:center;letter-spacing:0.5px;">Ganti Password User</h3>
                                                        <form method="post" id="passwordForm" style="display:flex;flex-direction:column;gap:0.7rem;">
                                                            <input type="hidden" name="ganti_password_id" id="ganti_password_id">
                                                            <div style="display:flex;flex-direction:column;gap:0.2rem;">
                                                                <label style="font-weight:600;margin-bottom:2px;">Nama User</label>
                                                                <input type="text" id="ganti_password_nama" disabled style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:0.5rem 0.8rem;background:#f9fafb;color:#222;">
                                                            </div>
                                                            <div style="display:flex;flex-direction:column;gap:0.2rem;">
                                                                <label style="font-weight:600;margin-bottom:2px;">Password Baru</label>
                                                                <input type="password" name="ganti_password_baru" minlength="6" required style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:0.5rem 0.8rem;">
                                                            </div>
                                                            <div style="display:flex;flex-direction:column;gap:0.2rem;">
                                                                <label style="font-weight:600;margin-bottom:2px;">Konfirmasi Password</label>
                                                                <input type="password" name="ganti_password_konfirmasi" minlength="6" required style="width:100%;border:1px solid #d1d5db;border-radius:6px;padding:0.5rem 0.8rem;">
                                                            </div>
                                                            <button type="submit" style="background:#166534;color:white;padding:0.7rem 0;border-radius:7px;font-weight:700;font-size:1.08rem;cursor:pointer;margin-top:0.3rem;letter-spacing:0.2px;box-shadow:0 1px 6px #16653422;">Simpan Password</button>
                                                        </form>
                                                    </div>
                                                </div>
                        <script>
                        function showPasswordModal(id, nama) {
                            document.getElementById('passwordModal').style.display = 'flex';
                            document.getElementById('ganti_password_id').value = id;
                            document.getElementById('ganti_password_nama').value = nama;
                        }
                        function closePasswordModal() {
                            document.getElementById('passwordModal').style.display = 'none';
                        }
                        // Tutup modal jika klik di luar
                        window.onclick = function(event) {
                            var modal = document.getElementById('passwordModal');
                            if (event.target === modal) closePasswordModal();
                        }
                        </script>
    </div>
</div>
<?php
// Proses tambah user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_nik'])) {
    $nik = trim($_POST['tambah_nik']);
    $nama = trim($_POST['tambah_nama']);
    $email = trim($_POST['tambah_email']);
    $password = $_POST['tambah_password'];
    $role = $_POST['tambah_role'];
    $err = '';
    if (strlen($nik) < 8) $err = 'NIK minimal 8 digit.';
    elseif (strlen($password) < 6) $err = 'Password minimal 6 karakter.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Email tidak valid.';
    else {
        $cek = $conn->query("SELECT id FROM users WHERE nik='".$conn->real_escape_string($nik)."' OR email='".$conn->real_escape_string($email)."'");
        if ($cek->num_rows > 0) $err = 'NIK atau Email sudah terdaftar.';
    }
    if ($err) {
        echo '<div style="color:#dc2626;font-weight:600;margin:1rem 0;">'.$err.'</div>';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (nik, nama_lengkap, email, password, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param('sssss', $nik, $nama, $email, $hash, $role);
        $stmt->execute();
        $stmt->close();
        echo '<div style="color:#16a34a;font-weight:600;margin:1rem 0;">User baru berhasil ditambahkan.</div>';
    }
}
// Proses ganti password user oleh admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ganti_password_id'])) {
    $uid = intval($_POST['ganti_password_id']);
    $baru = $_POST['ganti_password_baru'] ?? '';
    $konf = $_POST['ganti_password_konfirmasi'] ?? '';
    echo '<script>setTimeout(() => closePasswordModal(), 800);</script>';
    if (strlen($baru) < 6) {
        echo '<div style="color:#dc2626;font-weight:600;margin:1rem 0;">Password minimal 6 karakter.</div>';
    } elseif ($baru !== $konf) {
        echo '<div style="color:#dc2626;font-weight:600;margin:1rem 0;">Konfirmasi password tidak cocok.</div>';
    } else {
        $hash = password_hash($baru, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$hash' WHERE id=$uid");
        echo '<div style="color:#16a34a;font-weight:600;margin:1rem 0;">Password user berhasil diganti.</div>';
    }
}
?>
<?php include 'layout_close.php'; ?>