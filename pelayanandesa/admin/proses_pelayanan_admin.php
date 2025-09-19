<?php
require_once '../koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'hapus' && $id > 0) {
        // Hapus dari tabel pelayanan_surat dan detail surat terkait
        $q = $conn->query("SELECT jenis_surat FROM pelayanan_surat WHERE id_surat=$id");
        $jenis = $q ? $q->fetch_assoc()['jenis_surat'] : '';
        $tabel = '';
        switch($jenis) {
            case 'Domisili': $tabel = 'surat_domisili'; break;
            case 'Pindah': $tabel = 'surat_pindah'; break;
            case 'Kematian': $tabel = 'surat_kematian'; break;
            case 'Kelahiran': $tabel = 'surat_kelahiran'; break;
            case 'Kurang Mampu': $tabel = 'surat_kurang_mampu'; break;
            case 'Usaha': $tabel = 'surat_usaha'; break;
            case 'Penghasilan': $tabel = 'surat_penghasilan'; break;
            case 'Belum Menikah': $tabel = 'surat_belum_menikah'; break;
            case 'Pernah Menikah': $tabel = 'surat_pernah_menikah'; break;
            case 'Beda Identitas': $tabel = 'surat_beda_identitas'; break;
        }
        if ($tabel) $conn->query("DELETE FROM $tabel WHERE id_surat=$id");
        $conn->query("DELETE FROM pelayanan_surat WHERE id_surat=$id");
        header('Location: pelayanan.php?msg=hapus'); exit;
    }
    if ($aksi === 'status' && $id > 0) {
        $status = $_POST['status'] ?? '';
        if (in_array($status, ['Diajukan','Diproses','Selesai','Ditolak'])) {
            $keterangan = '';
            if ($status === 'Ditolak') {
                $keterangan = trim($_POST['keterangan'] ?? '');
                if ($keterangan === '') {
                    header('Location: pelayanan.php?msg=tolak_keterangan'); exit;
                }
                $conn->query("UPDATE pelayanan_surat SET status='$status', keterangan='".$conn->real_escape_string($keterangan)."' WHERE id_surat=$id");
            } else {
                $conn->query("UPDATE pelayanan_surat SET status='$status', keterangan='' WHERE id_surat=$id");
            }
            // Kirim notif WhatsApp jika status Selesai
            if ($status === 'Selesai') {
                // Ambil id_user dari pelayanan_surat
                $qUser = $conn->query("SELECT id_user FROM pelayanan_surat WHERE id_surat=$id");
                if ($qUser && ($rowUser = $qUser->fetch_assoc())) {
                    $id_user = $rowUser['id_user'];
                    $qNoHp = $conn->query("SELECT no_hp FROM users WHERE id=$id_user");
                    if ($qNoHp && ($rowHp = $qNoHp->fetch_assoc())) {
                        $nohp = preg_replace('/[^0-9]/', '', $rowHp['no_hp']);
                        if (substr($nohp,0,1)==='0') $nohp = '62'.substr($nohp,1);
                        $pesan = 'Surat anda sudah selesai diproses. Silakan ambil ke kantor desa.';
                        // Kirim via API Wablas
                        $curl = curl_init();
                        curl_setopt_array($curl, array(
                            CURLOPT_URL => 'https://console.wablas.com/api/v2/send-message',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => '',
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 30,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => 'POST',
                            CURLOPT_POSTFIELDS => json_encode([
                                'phone' => $nohp,
                                'message' => $pesan,
                                'device' => '082219598542'
                            ]),
                            CURLOPT_HTTPHEADER => array(
                                'Authorization: t838GnUvMzTlDc6xQh15ab9JOIhQrEEdL3SFNV5ZVBrqV9zQ3BnGlg6',
                                'Content-Type: application/json',
                                'Accept: application/json',
                                'secret: gTb8LgNP'
                            ),
                        ));
                        $response = curl_exec($curl);
                        $err = curl_error($curl);
                        curl_close($curl);
                        // Log response dan error ke file untuk debugging
                        $log = date('Y-m-d H:i:s') . " | To: $nohp | Pesan: $pesan | Response: $response | Error: $err\n";
                        file_put_contents(__DIR__.'/wablas_log.txt', $log, FILE_APPEND);
                    }
                }
            }
            header('Location: pelayanan.php?msg=status'); exit;
        }
    }
    if ($aksi === 'ambil' && $id > 0) {
        // Update status jadi Selesai dan simpan ke riwayat_pengambilan
        $conn->query("UPDATE pelayanan_surat SET status='Selesai' WHERE id_surat=$id");
        $admin = $_SESSION['username'] ?? 'admin';
        $conn->query("INSERT INTO riwayat_pengambilan (id_surat, admin_ambil) VALUES ($id, '$admin')");
        header('Location: pelayanan.php?msg=ambil'); exit;
    }
}
header('Location: pelayanan.php');
