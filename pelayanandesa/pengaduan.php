<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Pengaduan Desa</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { font-family: Arial, sans-serif; background: #f0fdf4; margin: 0; padding: 0; }
    .container { max-width: 700px; margin: 40px auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    .logo-desa { display: flex; justify-content: center; margin-bottom: 18px; }
    .logo-desa img { height: 70px; width: auto; border-radius: 10px; }
    h1 { text-align: center; color: #166534; margin-bottom: 15px; }
    p { text-align: center; color: #555; margin-bottom: 25px; }
    label { display: block; margin-top: 15px; font-weight: bold; color: #374151; }
    input, select, textarea { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; }
    textarea { resize: vertical; }
    button { margin-top: 20px; background: #16a34a; color: white; padding: 12px 18px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 15px; }
    button:hover { background: #15803d; }
    @media (max-width: 700px) {
      .container { padding: 7px; }
      h1 { font-size: 1.2rem; }
      p { font-size: 0.97rem; }
      input, select, textarea { font-size: 0.97rem !important; padding: 8px !important; }
      button { font-size: 1rem; padding: 10px 12px; }
    }
  </style>
</head>
<body>
  <section class="container">
    <div class="logo-desa">
      <img src="images/logo-desa.png" alt="Logo Desa" />
    </div>
    <h1>Form Pengaduan & Pertanyaan</h1>
    <p>Sampaikan pertanyaan atau pengaduan Anda melalui formulir ini. Data Anda akan kami tindaklanjuti sesegera mungkin.</p>

  <form method="POST" action="proses_pengaduan.php" enctype="multipart/form-data">
      <label>Nama Pelapor</label>
      <input type="text" name="nama_pelapor" placeholder="Masukkan nama Anda" maxlength="100" required>

      <label>NIK (16 digit)</label>
      <input type="text" name="nik" placeholder="Masukkan NIK Anda" maxlength="16" required>

      <label>Kategori Pengaduan</label>
      <select name="kategori" required>
        <option value="">Pilih Kategori</option>
        <option value="Infrastruktur">Infrastruktur</option>
        <option value="Sosial">Sosial</option>
        <option value="Lingkungan">Lingkungan</option>
        <option value="Keamanan">Keamanan</option>
        <option value="Lainnya">Lainnya</option>
      </select>

      <label>Upload Foto KTP (wajib, JPG/PNG)</label>
      <input type="file" name="foto_ktp" accept="image/*" required>

      <label>Upload Foto KK (wajib, JPG/PNG)</label>
      <input type="file" name="foto_kk" accept="image/*" required>

      <label>Deskripsi Pengaduan</label>
      <textarea name="deskripsi" rows="5" placeholder="Tuliskan detail pengaduan Anda" required></textarea>

      <button type="submit">Kirim</button>
    </form>
  </section>
  <?php include 'footer.php'; ?>
</body>
</html>
