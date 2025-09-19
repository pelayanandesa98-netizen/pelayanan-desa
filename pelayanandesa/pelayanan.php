<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php?error=Silakan login untuk mengakses menu ini');
  exit;
}
include 'navbar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pelayanan Surat Desa Linggar</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { font-family: Arial, sans-serif; background: #f0fdf4; margin: 0; padding: 0; }
    .container { max-width: 1100px; margin: 40px auto; padding: 20px; }
    h1 { text-align: center; color: #166534; margin-bottom: 15px; }
    p { text-align: center; color: #555; margin-bottom: 30px; }
    .grid { display: grid; gap: 20px; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
    .card { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); cursor: pointer; transition: transform 0.2s; }
    .card:hover { transform: translateY(-4px); }
    .card h3 { margin: 0 0 10px; color: #166534; font-size: 18px; }
    .card p { margin: 0; color: #555; font-size: 14px; }
    a { text-decoration: none; color: inherit; }
    @media (max-width: 700px) {
      .container { padding: 7px; }
      h1 { font-size: 1.2rem; }
      p { font-size: 0.97rem; }
      .grid { grid-template-columns: 1fr; gap: 12px; }
      .card { padding: 13px; font-size: 0.97rem; }
      #formPelayanan { padding: 1.2rem 0.7rem 1.1rem 0.7rem; }
      select, input[type="text"], input[type="number"], input[type="date"], input[type="time"], input[type="file"] {
        font-size: 0.97rem !important;
        padding: 8px 7px !important;
      }
      button[type="submit"] { font-size: 1rem; padding: 10px 12px; }
    }
  </style>
</head>
<body>
  <section class="container">
    <div style="display:flex;justify-content:center;margin-bottom:18px;">
      <img src="images/logo-desa.png" alt="Logo Desa" style="height:70px;width:auto;border-radius:10px;" />
    </div>
    <h1>Pelayanan Surat Desa Linggar</h1>
    <p>Silakan pilih jenis surat yang ingin Anda ajukan. Pastikan Anda sudah menyiapkan dokumen persyaratan sesuai kebutuhan.</p>

  <form id="formPelayanan" method="POST" action="proses_pelayanan.php" enctype="multipart/form-data" style="max-width:600px;margin:0 auto;background:#fff;padding:2.2rem 1.5rem 1.7rem 1.5rem;border-radius:1.2rem;box-shadow:0 2px 16px rgba(22,101,52,0.07);">
      <div style="margin-bottom:1.2rem;">
        <div style="background:#f0fdf4;border-left:4px solid #16a34a;padding:0.7rem 1rem 0.7rem 1.1rem;margin-bottom:0.7rem;color:#166534;font-size:1rem;border-radius:7px;">
          Pilih jenis surat yang sesuai dengan kebutuhan Anda. Setiap jenis surat memiliki persyaratan dokumen yang berbeda. Pastikan Anda membaca dan menyiapkan dokumen sebelum melanjutkan.
        </div>
        <label for="jenis_surat" style="font-weight:600;color:#166534;display:block;margin-bottom:0.5rem;">Pilih Jenis Surat</label>
        <select name="jenis_surat" id="jenis_surat" required style="width:100%;padding:11px 10px;margin:0;border-radius:8px;border:1px solid #ccc;font-size:1rem;">
          <option value="">-- Pilih Jenis Surat --</option>
          <option value="Kematian">Keterangan Kematian</option>
          <option value="Kelahiran">Keterangan Kelahiran</option>
          <option value="Usaha">Keterangan Usaha</option>
          <option value="Penghasilan">Penghasilan Orang Tua</option>
          <option value="Belum Menikah">Keterangan Belum Menikah</option>
          <option value="Pernah Menikah">Keterangan Pernah Menikah</option>
          <option value="Domisili">Keterangan Domisili</option>
          <option value="Pindah">Keterangan Pindah</option>
          <option value="Kurang Mampu">Keterangan Kurang Mampu</option>
          <option value="Beda Identitas">Beda Identitas</option>
        </select>
      </div>
      <div id="formDetail"></div>
      <button type="submit" style="margin-top:1.5rem;background:#16a34a;color:white;padding:13px 18px;border:none;border-radius:8px;cursor:pointer;font-weight:bold;font-size:16px;width:100%;">Ajukan Surat</button>
    </form>
    <script>
    // Validasi ukuran file upload maksimal 2MB
    document.addEventListener('change', function(e) {
      if (e.target && e.target.type === 'file') {
        if (e.target.files[0] && e.target.files[0].size > 2 * 1024 * 1024) {
          alert('Ukuran file maksimal 2MB!');
          e.target.value = '';
        }
      }
    });
    // Form dinamis berdasarkan jenis surat
    const formDetail = document.getElementById('formDetail');
    document.getElementById('jenis_surat').addEventListener('change', function() {
      const jenis = this.value;
      let html = '';
      function input(label, name, type = 'text', extra = '') {
        return `<div style='margin-bottom:1.1rem;'><label style='display:block;font-weight:500;margin-bottom:0.4rem;'>${label}</label><input name='${name}' required class='input-pelayanan' type='${type}' style='width:100%;padding:10px 9px;border-radius:7px;border:1px solid #ccc;font-size:1rem;' ${extra}></div>`;
      }
      function fileInput(label, name, accept = 'image/*', required = true) {
        return `<div style='margin-bottom:1.1rem;'><label style='display:block;font-weight:500;margin-bottom:0.4rem;'>${label}</label><input name='${name}' type='file' ${required ? 'required' : ''} accept='${accept}' style='width:100%;padding:7px 0;border-radius:7px;border:1px solid #ccc;font-size:1rem;background:#f9fafb;'><div style='font-size:0.93rem;color:#b91c1c;margin-top:0.2rem;'>* Maksimal 2MB, format JPG/PNG/GIF</div></div>`;
      }
      function select(label, name, options) {
        let opts = options.map(o => `<option value='${o}'>${o}</option>`).join('');
        return `<div style='margin-bottom:1.1rem;'><label style='display:block;font-weight:500;margin-bottom:0.4rem;'>${label}</label><select name='${name}' required style='width:100%;padding:10px 9px;border-radius:7px;border:1px solid #ccc;font-size:1rem;'>${opts}</select></div>`;
      }
      if(jenis === 'Kematian') {
        html =
          input('Tanggal Meninggal', 'tanggal_meninggal', 'date') +
          input('Jam Meninggal', 'jam_meninggal', 'time') +
          input('Alamat', 'alamat') +
          input('Tanggal Lahir Almarhum', 'tgl_lahir_almarhum', 'date') +
          fileInput('KTP Pelapor', 'foto_ktp') +
          fileInput('KTP Almarhum', 'foto_ktp_almarhum');
      } else if(jenis === 'Kelahiran') {
        html =
          input('Nama Anak', 'nama_anak') +
          input('Nama Ayah', 'nama_ayah') +
          input('Nama Ibu', 'nama_ibu') +
          input('Tanggal Lahir Anak', 'tgl_lahir_anak', 'date') +
          input('Tempat Lahir', 'tempat_lahir') +
          input('Pelapor', 'pelapor');
      } else if(jenis === 'Usaha') {
        html =
          input('Nama Pemilik Usaha', 'nama_pemilik') +
          input('Alamat Usaha', 'alamat_usaha') +
          input('Tujuan', 'tujuan') +
          fileInput('Foto Usaha', 'foto_usaha');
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
      } else if(jenis === 'Domisili') {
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
      } else if(jenis === 'Kurang Mampu') {
        html =
          input('Nama', 'nama') +
          input('NIK', 'nik') +
          fileInput('Foto KTP', 'foto_ktp') +
          fileInput('Foto KK', 'foto_kk') +
          fileInput('Pengantar RT/RW', 'pengantar_rt_rw') +
          input('Penghasilan', 'penghasilan', 'number', "step='0.01'") +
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
  </section>
  <?php include 'footer.php'; ?>
</body>
</html>
