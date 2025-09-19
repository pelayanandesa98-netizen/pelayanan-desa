<?php
// kelola_tampilan.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
// Ambil data dari file config jika ada
$config_file = '../config_tampilan.json';
$default = [
    'kepala_desa_nama' => 'Deden Suryana, S.Pd',
    'ketua_tppkk_nama' => 'Yani Suryani',
    'kepala_desa_foto' => 'images/kepaladesa.jpg',
    'ketua_tppkk_foto' => 'images/ketuatppkk.jpg'
];
if (file_exists($config_file)) {
    $data = json_decode(file_get_contents($config_file), true);
    $default = array_merge($default, $data);
}
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $default['kepala_desa_nama'] = $_POST['kepala_desa_nama'] ?? $default['kepala_desa_nama'];
    $default['ketua_tppkk_nama'] = $_POST['ketua_tppkk_nama'] ?? $default['ketua_tppkk_nama'];
    // Upload foto jika ada
    foreach ([['field'=>'kepala_desa_foto','file'=>'kepaladesa.jpg'],['field'=>'ketua_tppkk_foto','file'=>'ketuatppkk.jpg']] as $f) {
        if (isset($_FILES[$f['field']]) && $_FILES[$f['field']]['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES[$f['field']]['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif'])) {
                move_uploaded_file($_FILES[$f['field']]['tmp_name'], '../images/'.$f['file']);
                $default[$f['field']] = 'images/'.$f['file'];
            }
        }
    }
    file_put_contents($config_file, json_encode($default));
    $msg = "Berhasil disimpan!";
}
?>
<?php include 'layout.php'; ?>
        <div style="background:linear-gradient(90deg,#16a34a 0%,#166534 100%);color:white;padding:1.7rem 2.2rem 1.2rem 2.2rem;border-radius:0 0 1.5rem 1.5rem;box-shadow:0 6px 32px rgba(22,101,52,0.13);margin-bottom:2.2rem;text-align:center;">
            <h1 style="font-size:2.1rem;font-weight:800;letter-spacing:1px;margin-bottom:0.5rem;">Kelola Tampilan Depan</h1>
            <div style="font-size:1rem;opacity:0.85;">Ubah nama dan foto Kepala Desa & Ketua TP PKK yang tampil di halaman depan website.</div>
        </div>
            <div style="background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);padding:2rem 1.2rem 1.5rem 1.2rem;max-width:520px;margin:0 auto;">
                                <div style="display:flex;gap:1rem;margin-bottom:1.5rem;">
                                    <a href="kelola_slide.php" style="background:#16a34a;color:white;padding:0.5rem 1.2rem;border-radius:7px;font-size:1rem;font-weight:600;text-decoration:none;box-shadow:0 1px 6px #16a34a22;">Kelola Gambar Slide</a>
                                    <a href="../index.php" target="_blank" style="background:#2563eb;color:white;padding:0.5rem 1.2rem;border-radius:7px;font-size:1rem;font-weight:600;text-decoration:none;box-shadow:0 1px 6px #2563eb22;">Lihat Dashboard</a>
                                </div>
            <?php if ($msg): ?>
                <div style="margin-bottom:1.2rem;text-align:center;font-size:1rem;color:#166534;font-weight:600;"> <?= htmlspecialchars($msg) ?> </div>
            <?php endif; ?>
            <form method="post" enctype="multipart/form-data">
                <div style="margin-bottom:1.2rem;">
                    <label style="display:block;margin-bottom:0.4rem;font-weight:600;">Nama Kepala Desa</label>
                    <input type="text" name="kepala_desa_nama" value="<?= htmlspecialchars($default['kepala_desa_nama']) ?>" style="border:1px solid #a7f3d0;border-radius:6px;padding:0.6rem 0.8rem;width:100%;" required>
                </div>
                <div style="margin-bottom:1.2rem;">
                    <label style="display:block;margin-bottom:0.4rem;font-weight:600;">Foto Kepala Desa</label>
                    <img src="../<?= $default['kepala_desa_foto'] ?>?v=<?= file_exists('../'.$default['kepala_desa_foto']) ? filemtime('../'.$default['kepala_desa_foto']) : time() ?>" alt="Kepala Desa" style="width:70px;height:70px;object-fit:cover;border-radius:50%;margin-bottom:0.5rem;border:2px solid #16a34a;">
                    <input type="file" name="kepala_desa_foto" accept="image/*" style="border:1px solid #a7f3d0;border-radius:6px;padding:0.5rem 0.8rem;width:100%;">
                </div>
                <div style="margin-bottom:1.2rem;">
                    <label style="display:block;margin-bottom:0.4rem;font-weight:600;">Nama Ketua TP PKK</label>
                    <input type="text" name="ketua_tppkk_nama" value="<?= htmlspecialchars($default['ketua_tppkk_nama']) ?>" style="border:1px solid #fbcfe8;border-radius:6px;padding:0.6rem 0.8rem;width:100%;" required>
                </div>
                <div style="margin-bottom:1.2rem;">
                    <label style="display:block;margin-bottom:0.4rem;font-weight:600;">Foto Ketua TP PKK</label>
                    <img src="../<?= $default['ketua_tppkk_foto'] ?>?v=<?= file_exists('../'.$default['ketua_tppkk_foto']) ? filemtime('../'.$default['ketua_tppkk_foto']) : time() ?>" alt="Ketua TP PKK" style="width:70px;height:70px;object-fit:cover;border-radius:50%;margin-bottom:0.5rem;border:2px solid #ec4899;">
                    <input type="file" name="ketua_tppkk_foto" accept="image/*" style="border:1px solid #fbcfe8;border-radius:6px;padding:0.5rem 0.8rem;width:100%;">
                </div>
                <button type="submit" style="background:#166534;color:white;padding:0.7rem 1.5rem;border-radius:8px;font-weight:600;font-size:1rem;cursor:pointer;">Simpan</button>
            </form>
        </div>
<?php include 'layout_close.php'; ?>
