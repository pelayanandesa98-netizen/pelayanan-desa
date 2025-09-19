<?php
include 'layout.php';
require_once '../koneksi.php';

$jenis_list = [
  'Domisili','Pindah','Kematian','Kelahiran','Kurang Mampu','Usaha','Penghasilan','Belum Menikah','Pernah Menikah','Beda Identitas'
];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $jenis = $_POST['jenis_surat'] ?? '';
  $tanggal = date('Y-m-d');
  $status = 'Diproses';
  if (!in_array($jenis, $jenis_list)) $err = 'Jenis surat tidak valid!';
  if (!$err) {
    $conn->query("INSERT INTO pelayanan_surat (jenis_surat, tanggal_pengajuan, status) VALUES ('$jenis', '$tanggal', '$status')");
    $id_surat = $conn->insert_id;
    // Insert ke tabel detail sesuai jenis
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
    if ($tabel) {
      $conn->query("INSERT INTO $tabel (id_surat) VALUES ($id_surat)");
    }
    header('Location: pelayanan.php?msg=tambah'); exit;
  }
}
?>
<h1 style="font-size:1.3rem;font-weight:700;margin-bottom:1.2rem;color:#166534;">Tambah Pengajuan Surat</h1>
<?php if($err): ?><div style="color:red;"><?= $err ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" id="formTambah" style="background:#fff;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);padding:2rem 1.2rem 1.5rem 1.2rem;max-width:600px;">
  <label>Jenis Surat:</label><br>
  <select name="jenis_surat" id="jenis_surat" required style="padding:8px 12px;border-radius:8px;margin-bottom:1.2rem;width:100%;">
    <option value="">- Pilih Jenis Surat -</option>
    <?php foreach($jenis_list as $j): ?>
      <option value="<?= $j ?>"><?= $j ?></option>
    <?php endforeach; ?>
  </select><br>
  <div id="formDetail"></div>
  <button type="submit" style="background:#16a34a;color:#fff;padding:0.7rem 1.2rem;border-radius:8px;font-weight:600;">Simpan</button>
  <a href="pelayanan.php" style="margin-left:1.2rem;">Batal</a>
</form>
<script>
const formDetail = document.getElementById('formDetail');
document.getElementById('jenis_surat').addEventListener('change', function() {
  const jenis = this.value;
  let html = '';
  function input(label, name, type = 'text', extra = '') {
    return `<div style='margin-bottom:1.1rem;'><label style='display:block;font-weight:500;margin-bottom:0.4rem;'>${label}</label><input type='${type}' name='${name}' required style='width:100%;padding:10px 9px;border-radius:7px;border:1px solid #ccc;font-size:1rem;' ${extra}></div>`;
  }
  function fileInput(label, name) {
    return `<div style='margin-bottom:1.1rem;'><label style='display:block;font-weight:500;margin-bottom:0.4rem;'>${label}</label><input type='file' name='${name}' accept='image/*' style='width:100%;' required></div>`;
  }
  function select(label, name, options) {
    let opts = options.map(o => `<option value='${o}'>${o}</option>`).join('');
    return `<div style='margin-bottom:1.1rem;'><label style='display:block;font-weight:500;margin-bottom:0.4rem;'>${label}</label><select name='${name}' required style='width:100%;padding:10px 9px;border-radius:7px;border:1px solid #ccc;font-size:1rem;'>${opts}</select></div>`;
  }
  if(jenis === 'Domisili') {
    html =
      input('Nama', 'nama') +
      input('NIK', 'nik') +
      input('Alamat', 'alamat') +
      fileInput('Pengantar RT/RW', 'foto_pengantar_rt_rw') +
      fileInput('Foto KK', 'foto_kk') +
      fileInput('Foto KTP', 'foto_ktp') +
      input('Tujuan', 'tujuan');
  } else if(jenis === 'Pindah') {
    html =
      input('Nama', 'nama') +
      input('NIK', 'nik') +
      input('Alamat Asal', 'alamat_asal') +
      input('Alamat Tujuan', 'alamat_tujuan') +
      select('Jenis Pindah', 'jenis_pindah', ['Kepala Keluarga','Seluruh Anggota','Sebagian Anggota']) +
      fileInput('Foto KK', 'foto_kk') +
      fileInput('Foto KTP', 'foto_ktp') +
      input('Anggota Keluarga', 'anggota_keluarga');
  } else if(jenis === 'Kematian') {
    html =
      input('Nama Pelapor', 'nama_pelapor') +
      input('NIK Pelapor', 'nik_pelapor') +
      fileInput('KTP Pelapor', 'ktp_pelapor') +
      input('Nama Almarhum', 'nama_almarhum') +
      input('NIK Almarhum', 'nik_almarhum') +
      fileInput('KTP Almarhum', 'ktp_almarhum') +
      input('Tanggal Meninggal', 'tanggal_meninggal', 'date') +
      input('Jam Meninggal', 'jam_meninggal', 'time') +
      input('Tgl Lahir Almarhum', 'tgl_lahir_almarhum', 'date');
  } else if(jenis === 'Kelahiran') {
    html =
      input('Nama Anak', 'nama_anak') +
      input('Nama Ayah', 'nama_ayah') +
      input('Nama Ibu', 'nama_ibu') +
      input('Tgl Lahir Anak', 'tgl_lahir_anak', 'date') +
      input('Tempat Lahir', 'tempat_lahir') +
      input('Pelapor', 'pelapor');
  } else if(jenis === 'Kurang Mampu') {
    html =
      input('Nama', 'nama') +
      input('NIK', 'nik') +
      fileInput('Foto KTP', 'foto_ktp') +
      fileInput('Foto KK', 'foto_kk') +
      fileInput('Pengantar RT/RW', 'pengantar_rt_rw') +
      input('Penghasilan', 'penghasilan', 'number', "step='0.01'") +
      input('Tujuan', 'tujuan');
  } else if(jenis === 'Usaha') {
    html =
      input('Nama Pemilik', 'nama_pemilik') +
      input('Alamat Usaha', 'alamat_usaha') +
      fileInput('Foto Usaha', 'foto_usaha') +
      input('Tujuan', 'tujuan');
  } else if(jenis === 'Penghasilan') {
    html =
      input('Nama Pelapor', 'nama_pelapor') +
      input('Nama Orangtua', 'nama_orangtua') +
      input('Penghasilan Perbulan', 'penghasilan_perbulan', 'number', "step='0.01'") +
      fileInput('Foto Struk', 'foto_struk') +
      input('Tujuan', 'tujuan');
  } else if(jenis === 'Belum Menikah') {
    html =
      input('Nama Pelapor', 'nama_pelapor') +
      input('Nama Yang Belum Menikah', 'nama_yang_belum_menikah') +
      input('NIK', 'nik') +
      input('Alamat', 'alamat') +
      input('Tujuan', 'tujuan');
  } else if(jenis === 'Pernah Menikah') {
    html =
      input('Nama Pelapor', 'nama_pelapor') +
      input('Menikah Dengan', 'menikah_dengan') +
      input('Tanggal Menikah', 'tgl_menikah', 'date') +
      input('Tanggal Cerai', 'tgl_cerai', 'date') +
      select('Status Cerai', 'status_cerai', ['Hidup','Meninggal']) +
      input('Tujuan', 'tujuan');
  } else if(jenis === 'Beda Identitas') {
    html =
      input('Nama Pelapor', 'nama_pelapor') +
      input('NIK', 'nik') +
      fileInput('Foto KTP Lama', 'foto_ktp_lama') +
      fileInput('Foto KTP Baru', 'foto_ktp_baru') +
      input('Data Salah', 'data_salah') +
      fileInput('Foto Data Salah', 'foto_data_salah') +
      input('Data Benar', 'data_benar') +
      fileInput('Foto Data Benar', 'foto_data_benar') +
      input('Tujuan', 'tujuan');
  }
  formDetail.innerHTML = html;
});
</script>
<?php include 'layout_close.php'; ?>
