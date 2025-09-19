<?php
// kelola_slide.php
include 'layout.php';
$slide_file = '../config_slide.json';
$slide_dir = '../images/';
$slides = [
        ['src' => 'images/desalinggarutama.jpg', 'alt' => 'Desa Linggar Utama'],
        ['src' => 'images/Medsosweb.jpg', 'alt' => 'Medsos Web Desa']
];
if (file_exists($slide_file)) {
        $data = json_decode(file_get_contents($slide_file), true);
        if (is_array($data)) $slides = $data;
}
$msg = "";
// Hapus gambar
if (isset($_GET['hapus']) && isset($slides[$_GET['hapus']])) {
        $del = $slides[$_GET['hapus']];
        if (strpos($del['src'], 'images/') === 0 && file_exists($slide_dir . basename($del['src'])) && !in_array($del['src'], ['images/desalinggarutama.jpg','images/Medsosweb.jpg'])) {
                @unlink($slide_dir . basename($del['src']));
        }
        array_splice($slides, $_GET['hapus'], 1);
        file_put_contents($slide_file, json_encode($slides));
        header('Location: kelola_slide.php?msg=deleted');
        exit;
}
// Tambah gambar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['slide_gambar']) && $_FILES['slide_gambar']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['slide_gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
                $new_name = 'slide_' . time() . '_' . rand(100,999) . '.' . $ext;
                $target = $slide_dir . $new_name;
                if (move_uploaded_file($_FILES['slide_gambar']['tmp_name'], $target)) {
                        $slides[] = ['src' => 'images/' . $new_name, 'alt' => $_POST['slide_alt'] ?: 'Slide'];
                        file_put_contents($slide_file, json_encode($slides));
                        $msg = "Gambar slide berhasil ditambahkan.";
                } else {
                        $msg = "Gagal upload gambar.";
                }
        } else {
                $msg = "Format file tidak didukung.";
        }
}
if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') $msg = 'Gambar slide berhasil dihapus.';
?>
        <div style="background:linear-gradient(90deg,#16a34a 0%,#166534 100%);color:white;padding:1.7rem 2.2rem 1.2rem 2.2rem;border-radius:0 0 1.5rem 1.5rem;box-shadow:0 6px 32px rgba(22,101,52,0.13);margin-bottom:2.2rem;text-align:center;">
            <h1 style="font-size:2.1rem;font-weight:800;letter-spacing:1px;margin-bottom:0.5rem;">Kelola Slide Gambar</h1>
            <div style="font-size:1rem;opacity:0.85;">Tambah, hapus, dan atur gambar yang tampil di slider halaman depan.</div>
        </div>
        <div style="background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);padding:2rem 1.2rem 1.5rem 1.2rem;max-width:520px;margin:0 auto;">
            <?php if ($msg): ?>
                <div style="margin-bottom:1.2rem;text-align:center;font-size:1rem;color:#166534;font-weight:600;"> <?= htmlspecialchars($msg) ?> </div>
            <?php endif; ?>
            <form method="post" enctype="multipart/form-data" style="margin-bottom:1.5rem;">
                <div style="margin-bottom:1.2rem;">
                    <label style="display:block;margin-bottom:0.4rem;font-weight:600;">Tambah Gambar Slide</label>
                    <input type="file" name="slide_gambar" accept="image/*" style="border:1px solid #a7f3d0;border-radius:6px;padding:0.5rem 0.8rem;width:100%;" required>
                </div>
                <div style="margin-bottom:1.2rem;">
                    <label style="display:block;margin-bottom:0.4rem;">Deskripsi/Alt (opsional)</label>
                    <input type="text" name="slide_alt" style="border:1px solid #a7f3d0;border-radius:6px;padding:0.5rem 0.8rem;width:100%;" placeholder="Deskripsi gambar">
                </div>
                <button type="submit" style="background:#166534;color:white;padding:0.7rem 1.5rem;border-radius:8px;font-weight:600;font-size:1rem;cursor:pointer;">Tambah Slide</button>
            </form>
            <div>
                <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:1rem;color:#166534;">Daftar Gambar Slide</h3>
                <ul style="padding:0;list-style:none;">
                    <?php foreach ($slides as $i => $slide): ?>
                    <li style="display:flex;align-items:center;gap:1rem;margin-bottom:1.1rem;background:#f0fdf4;padding:0.7rem 1rem;border-radius:8px;">
                        <img src="../<?= htmlspecialchars($slide['src']) ?>" alt="" style="width:80px;height:56px;object-fit:cover;border-radius:6px;box-shadow:0 1px 6px #16a34a22;border:1px solid #a7f3d0;">
                        <span style="flex:1;font-size:0.97rem;color:#166534;"> <?= htmlspecialchars($slide['alt']) ?> </span>
                        <?php if ($slide['src'] !== 'images/desalinggarutama.jpg' && $slide['src'] !== 'images/Medsosweb.jpg'): ?>
                            <a href="?hapus=<?= $i ?>" onclick="return confirm('Hapus gambar ini dari slide?')" style="color:#dc2626;font-size:0.95rem;text-decoration:underline;">Hapus</a>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a href="kelola_tampilan.php" style="display:block;margin-top:2rem;color:#166534;text-align:center;text-decoration:underline;font-size:1rem;">Kembali ke Kelola Tampilan Depan</a>
        </div>
<?php include 'layout_close.php'; ?>
