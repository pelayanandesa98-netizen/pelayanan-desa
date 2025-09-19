<?php
// proses_pelayanan.php
// Proses penyimpanan data pelayanan beserta upload file KTP/KK

include 'koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis = $_POST['jenis'] ?? $_POST['jenis_surat'] ?? '';
    $jenis = trim($jenis);
    $status = 'Diajukan';
    $tanggal_pengajuan = date('Y-m-d H:i:s');

    // Helper ambil file BLOB
    function get_blob($field) {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg','image/png','image/gif','image/jpg'];
            if ($_FILES[$field]['size'] > 2 * 1024 * 1024) {
                echo '<div style="background:#fee2e2;color:#b91c1c;padding:14px 18px;border-radius:8px;font-weight:600;margin:30px auto;max-width:400px;text-align:center;">Ukuran file terlalu besar. Maksimal 2MB.<br><a href="javascript:history.back()" style="color:#166534;text-decoration:underline;">Kembali</a></div>';
                exit;
            }
            if (!in_array(mime_content_type($_FILES[$field]['tmp_name']), $allowed)) {
                echo '<div style="background:#fee2e2;color:#b91c1c;padding:14px 18px;border-radius:8px;font-weight:600;margin:30px auto;max-width:400px;text-align:center;">Format file tidak valid. Hanya gambar JPG, PNG, GIF yang diizinkan.<br><a href="javascript:history.back()" style="color:#166534;text-decoration:underline;">Kembali</a></div>';
                exit;
            }
            return file_get_contents($_FILES[$field]['tmp_name']);
        }
        return null;
    }

    // 1. Simpan ke pelayanan_surat (utama) beserta id_user
    $id_user = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO pelayanan_surat (id_user, jenis_surat, tanggal_pengajuan, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('isss', $id_user, $jenis, $tanggal_pengajuan, $status);
    $stmt->execute();
    $id_surat = $stmt->insert_id;
    $stmt->close();

    // Kirim email notifikasi ke admin via PHPMailer SMTP Gmail
    require_once __DIR__.'/vendor/PHPMailer/PHPMailerAutoload.php';
    $qUser = $conn->query("SELECT nama_lengkap, nik, email FROM users WHERE id=$id_user LIMIT 1");
    $userData = $qUser ? $qUser->fetch_assoc() : [];
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'pelayanandesa98@gmail.com'; // Ganti dengan email pengirim
    $mail->Password = 'isi_password_email_anda'; // Ganti dengan password/aplikasi khusus Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->From = 'pelayanandesa98@gmail.com';
    $mail->FromName = 'Pelayanan Desa';
    $mail->addAddress('pelayanandesa98@gmail.com', 'Admin Desa');
    $mail->Subject = 'Pengajuan Surat Baru dari Website Desa';
    $mail->isHTML = false;
    $mail->Body = "Ada pengajuan surat baru:\n\n" .
        "Jenis Surat: $jenis\n" .
        "Nama Pemohon: " . ($userData['nama_lengkap'] ?? '-') . "\n" .
        "NIK: " . ($userData['nik'] ?? '-') . "\n" .
        "Email: " . ($userData['email'] ?? '-') . "\n" .
        "Tanggal Pengajuan: $tanggal_pengajuan\n\n" .
        "Silakan cek dashboard admin untuk detail lebih lanjut.";
    if(!$mail->send()) {
        // Jika gagal, tampilkan error (atau log)
        error_log('Mailer Error: ' . $mail->ErrorInfo);
    }

    // 2. Simpan ke tabel detail sesuai jenis surat
    if ($jenis === 'Domisili') {
        $nama = $_POST['nama'] ?? '';
        $nik = $_POST['nik'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $tujuan = $_POST['tujuan'] ?? '';
        $foto_pengantar_rt_rw = get_blob('foto_pengantar_rt_rw');
        $foto_kk = get_blob('foto_kk');
        $foto_ktp = get_blob('foto_ktp');
        $stmt = $conn->prepare("INSERT INTO surat_domisili (id_surat, nama, nik, alamat, foto_pengantar_rt_rw, foto_kk, foto_ktp, tujuan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('isssssss', $id_surat, $nama, $nik, $alamat, $foto_pengantar_rt_rw, $foto_kk, $foto_ktp, $tujuan);
        $stmt->execute();
        $stmt->close();
    } else if ($jenis === 'Pindah') {
        $nama = $_POST['nama'] ?? '';
        $nik = $_POST['nik'] ?? '';
        $alamat_asal = $_POST['alamat_asal'] ?? '';
        $alamat_tujuan = $_POST['alamat_tujuan'] ?? '';
        $jenis_pindah = $_POST['jenis_pindah'] ?? '';
        $anggota_keluarga = $_POST['anggota_keluarga'] ?? '';
        $kk = get_blob('foto_kk');
        $ktp = get_blob('foto_ktp');
        $stmt = $conn->prepare("INSERT INTO surat_pindah (id_surat, kk, ktp, nama, nik, alamat_asal, alamat_tujuan, jenis_pindah, anggota_keluarga) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('issssssss', $id_surat, $kk, $ktp, $nama, $nik, $alamat_asal, $alamat_tujuan, $jenis_pindah, $anggota_keluarga);
        $stmt->execute();
        $stmt->close();
    } else if ($jenis === 'Kematian') {
        $ktp_pelapor = get_blob('foto_ktp');
        $ktp_almarhum = get_blob('foto_ktp_almarhum');
        $tanggal_meninggal = $_POST['tanggal_meninggal'] ?? null;
        $jam_meninggal = $_POST['jam_meninggal'] ?? null;
        $alamat = $_POST['alamat'] ?? '';
        $tgl_lahir_almarhum = $_POST['tgl_lahir_almarhum'] ?? null;
        $stmt = $conn->prepare("INSERT INTO surat_kematian (id_surat, ktp_pelapor, ktp_almarhum, tanggal_meninggal, jam_meninggal, alamat, tgl_lahir_almarhum) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('issssss', $id_surat, $ktp_pelapor, $ktp_almarhum, $tanggal_meninggal, $jam_meninggal, $alamat, $tgl_lahir_almarhum);
        $stmt->execute();
        $stmt->close();
    } else if ($jenis === 'Kelahiran') {
        $nama_anak = $_POST['nama_anak'] ?? '';
        $nama_ayah = $_POST['nama_ayah'] ?? '';
        $nama_ibu = $_POST['nama_ibu'] ?? '';
        $tgl_lahir_anak = $_POST['tgl_lahir_anak'] ?? null;
        $tempat_lahir = $_POST['tempat_lahir'] ?? '';
        $pelapor = $_POST['pelapor'] ?? '';
        $stmt = $conn->prepare("INSERT INTO surat_kelahiran (id_surat, nama_anak, nama_ayah, nama_ibu, tgl_lahir_anak, tempat_lahir, pelapor) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('issssss', $id_surat, $nama_anak, $nama_ayah, $nama_ibu, $tgl_lahir_anak, $tempat_lahir, $pelapor);
        $stmt->execute();
        $stmt->close();
    } else if ($jenis === 'Kurang Mampu') {
        $nama = $_POST['nama'] ?? '';
        $nik = $_POST['nik'] ?? '';
        $foto_ktp = get_blob('foto_ktp');
        $foto_kk = get_blob('foto_kk');
        $pengantar_rt_rw = get_blob('pengantar_rt_rw');
        $penghasilan = $_POST['penghasilan'] ?? null;
        $tujuan = $_POST['tujuan'] ?? '';
        $stmt = $conn->prepare("INSERT INTO surat_kurang_mampu (id_surat, nama, nik, foto_ktp, foto_kk, pengantar_rt_rw, penghasilan, tujuan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('isssssds', $id_surat, $nama, $nik, $foto_ktp, $foto_kk, $pengantar_rt_rw, $penghasilan, $tujuan);
        $stmt->execute();
        $stmt->close();
    } else if ($jenis === 'Usaha') {
        $nama_pemilik = $_POST['nama_pemilik'] ?? '';
        $alamat_usaha = $_POST['alamat_usaha'] ?? '';
        $tujuan = $_POST['tujuan'] ?? '';
        $foto_usaha = get_blob('foto_usaha');
        $stmt = $conn->prepare("INSERT INTO surat_usaha (id_surat, nama_pemilik, alamat_usaha, tujuan, foto_usaha) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('issss', $id_surat, $nama_pemilik, $alamat_usaha, $tujuan, $foto_usaha);
        $stmt->execute();
        $stmt->close();
    } else if ($jenis === 'Penghasilan') {
        $nama_pelapor = $_POST['nama_pelapor'] ?? '';
        $nama_orangtua = $_POST['nama_orangtua'] ?? '';
        $penghasilan_perbulan = $_POST['penghasilan_perbulan'] ?? null;
        $foto_struk = get_blob('foto_struk');
        $tujuan = $_POST['tujuan'] ?? '';
        $stmt = $conn->prepare("INSERT INTO surat_penghasilan (id_surat, nama_pelapor, nama_orangtua, penghasilan_perbulan, foto_struk, tujuan) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('issdss', $id_surat, $nama_pelapor, $nama_orangtua, $penghasilan_perbulan, $foto_struk, $tujuan);
        $stmt->execute();
        $stmt->close();
    } else if ($jenis === 'Belum Menikah') {
        $nama_pelapor = $_POST['nama_pelapor'] ?? '';
        $nama_yang_belum_menikah = $_POST['nama_yang_belum_menikah'] ?? '';
        $nik = $_POST['nik'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $tujuan = $_POST['tujuan'] ?? '';
        $stmt = $conn->prepare("INSERT INTO surat_belum_menikah (id_surat, nama_pelapor, nama_yang_belum_menikah, nik, alamat, tujuan) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('isssss', $id_surat, $nama_pelapor, $nama_yang_belum_menikah, $nik, $alamat, $tujuan);
        $stmt->execute();
        $stmt->close();
    } else if ($jenis === 'Pernah Menikah') {
        $nama_pelapor = $_POST['nama_pelapor'] ?? '';
        $menikah_dengan = $_POST['menikah_dengan'] ?? '';
        $tgl_menikah = $_POST['tgl_menikah'] ?? null;
        $tgl_cerai = $_POST['tgl_cerai'] ?? null;
        $status_cerai = $_POST['status_cerai'] ?? '';
        $tujuan = $_POST['tujuan'] ?? '';
        $stmt = $conn->prepare("INSERT INTO surat_pernah_menikah (id_surat, nama_pelapor, menikah_dengan, tgl_menikah, tgl_cerai, status_cerai, tujuan) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('issssss', $id_surat, $nama_pelapor, $menikah_dengan, $tgl_menikah, $tgl_cerai, $status_cerai, $tujuan);
        $stmt->execute();
        $stmt->close();
    } else if ($jenis === 'Beda Identitas') {
        $nama_pelapor = $_POST['nama_pelapor'] ?? '';
        $nik = $_POST['nik'] ?? '';
        $foto_ktp_lama = get_blob('foto_ktp_lama');
        $foto_ktp_baru = get_blob('foto_ktp_baru');
        $data_salah = $_POST['data_salah'] ?? '';
        $foto_data_salah = get_blob('foto_data_salah');
        $data_benar = $_POST['data_benar'] ?? '';
        $foto_data_benar = get_blob('foto_data_benar');
        $tujuan = $_POST['tujuan'] ?? '';
        $stmt = $conn->prepare("INSERT INTO surat_beda_identitas (id_surat, nama_pelapor, nik, foto_ktp_lama, foto_ktp_baru, data_salah, foto_data_salah, data_benar, foto_data_benar, tujuan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('isssssssss', $id_surat, $nama_pelapor, $nik, $foto_ktp_lama, $foto_ktp_baru, $data_salah, $foto_data_salah, $data_benar, $foto_data_benar, $tujuan);
        $stmt->execute();
        $stmt->close();
    }

    echo "<script>alert('Pengajuan pelayanan berhasil dikirim!');window.location='pelayanan.php';</script>";
    exit;
}
?>
