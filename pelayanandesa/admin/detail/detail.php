<?php 
// Pastikan path logo dan sidebar tetap benar
include dirname(__DIR__).'/layout.php'; 
?>
<?php
require_once '../../koneksi.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id < 1) {
	echo '<div style="color:red;">ID surat tidak valid.</div>';
	include '../layout_close.php';
	exit;
}
$q = $conn->query("SELECT * FROM pelayanan_surat WHERE id_surat=$id LIMIT 1");
$surat = $q->fetch_assoc();
if (!$surat) {
	echo '<div style="color:red;">Data surat tidak ditemukan.</div>';
	include '../layout_close.php';
	exit;
}
$jenis = $surat['jenis_surat'];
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
$detail = null;
if ($tabel) {
	$q2 = $conn->query("SELECT * FROM $tabel WHERE id_surat=$id LIMIT 1");
	$detail = $q2->fetch_assoc();
}
echo '<h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.2rem;color:#166534;">Detail Surat: '.htmlspecialchars($jenis).'</h1>';
echo '<table style="width:100%;max-width:600px;background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);padding:1.2rem 1.2rem 1.5rem 1.2rem;margin-bottom:2rem;">';
echo '<tr><th style="text-align:left;padding:8px 10px;">Jenis Surat</th><td style="padding:8px 10px;">'.htmlspecialchars($jenis).'</td></tr>';
echo '<tr><th style="text-align:left;padding:8px 10px;">Tanggal Pengajuan</th><td style="padding:8px 10px;">'.htmlspecialchars($surat['tanggal_pengajuan']).'</td></tr>';
echo '<tr><th style="text-align:left;padding:8px 10px;">Status</th><td style="padding:8px 10px;">'.htmlspecialchars($surat['status']).'</td></tr>';
if ($detail) {
	// Tampilkan field sesuai urutan dan label tabel SQL
	$label = [
		// Domisili
		'nama'=>'Nama', 'nik'=>'NIK', 'alamat'=>'Alamat', 'foto_pengantar_rt_rw'=>'Pengantar RT/RW', 'foto_kk'=>'Foto KK', 'foto_ktp'=>'Foto KTP', 'tujuan'=>'Tujuan',
		// Pindah
		'alamat_asal'=>'Alamat Asal', 'alamat_tujuan'=>'Alamat Tujuan', 'jenis_pindah'=>'Jenis Pindah', 'anggota_keluarga'=>'Anggota Keluarga',
		// Kematian
		'ktp_pelapor'=>'KTP Pelapor', 'ktp_almarhum'=>'KTP Almarhum', 'tanggal_meninggal'=>'Tanggal Meninggal', 'jam_meninggal'=>'Jam Meninggal', 'tgl_lahir_almarhum'=>'Tgl Lahir Almarhum',
		// Kelahiran
		'nama_anak'=>'Nama Anak', 'nama_ayah'=>'Nama Ayah', 'nama_ibu'=>'Nama Ibu', 'tgl_lahir_anak'=>'Tgl Lahir Anak', 'tempat_lahir'=>'Tempat Lahir', 'pelapor'=>'Pelapor',
		// Kurang Mampu
		'pengantar_rt_rw'=>'Pengantar RT/RW', 'penghasilan'=>'Penghasilan',
		// Usaha
		'nama_pemilik'=>'Nama Pemilik', 'alamat_usaha'=>'Alamat Usaha', 'foto_usaha'=>'Foto Usaha',
		// Penghasilan
		'nama_pelapor'=>'Nama Pelapor', 'nama_orangtua'=>'Nama Orangtua', 'penghasilan_perbulan'=>'Penghasilan Perbulan', 'foto_struk'=>'Foto Struk',
		// Belum Menikah
		'nama_yang_belum_menikah'=>'Nama Yang Belum Menikah',
		// Pernah Menikah
		'menikah_dengan'=>'Menikah Dengan', 'tgl_menikah'=>'Tanggal Menikah', 'tgl_cerai'=>'Tanggal Cerai', 'status_cerai'=>'Status Cerai',
		// Beda Identitas
		'foto_ktp_lama'=>'Foto KTP Lama', 'foto_ktp_baru'=>'Foto KTP Baru', 'data_salah'=>'Data Salah', 'foto_data_salah'=>'Foto Data Salah', 'data_benar'=>'Data Benar', 'foto_data_benar'=>'Foto Data Benar',
	];
	foreach ($detail as $key => $val) {
			if ($key === 'id' || $key === 'id_surat') continue;
			$lab = isset($label[$key]) ? $label[$key] : ucwords(str_replace('_',' ',$key));
			echo '<tr><th style="text-align:left;padding:8px 10px;">'.$lab.'</th><td style="padding:8px 10px;">';
			// Tampilkan file/gambar jika BLOB
			if (strpos($key,'foto') !== false || strpos($key,'ktp') !== false || strpos($key,'kk') !== false || strpos($key,'file') !== false) {
				if ($val) {
					$img = base64_encode($val);
					echo '<img src="data:image/jpeg;base64,'.$img.'" alt="'.$lab.'" style="max-width:180px;max-height:180px;border-radius:8px;box-shadow:0 2px 8px #ccc;cursor:pointer;" onclick="showModal(this.src)" />';
				} else {
					echo '-';
				}
			} else {
				echo htmlspecialchars($val);
			}
			echo '</td></tr>';
		}
}
echo '</table>';
echo '</table>';
echo '<a href="../pelayanan.php" style="color:#166534;font-weight:600;text-decoration:underline;">&larr; Kembali ke daftar surat</a>';

// Modal preview gambar besar
?>
<div id="imgModal" style="display:none;position:fixed;z-index:9999;left:0;top:0;width:100vw;height:100vh;background:rgba(0,0,0,0.7);align-items:center;justify-content:center;">
	<span onclick="closeModal()" style="position:absolute;top:30px;right:40px;font-size:2.5rem;color:white;cursor:pointer;font-weight:bold;">&times;</span>
	<img id="modalImg" src="" style="max-width:90vw;max-height:90vh;border-radius:12px;box-shadow:0 4px 32px #000;" />
</div>
<script>
function showModal(src) {
	document.getElementById('imgModal').style.display = 'flex';
	document.getElementById('modalImg').src = src;
}
function closeModal() {
	document.getElementById('imgModal').style.display = 'none';
	document.getElementById('modalImg').src = '';
}
document.addEventListener('keydown', function(e){
	if(e.key === 'Escape') closeModal();
});
</script>
?>
<?php include '../layout_close.php'; ?>
