<?php
// index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pelayanan Online Desa Linggar</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

  <?php include 'navbar.php'; ?>
<body class="min-h-screen flex flex-col bg-gradient-to-b from-green-50 to-white">

  <!-- Hero Section -->
  <section class="bg-green-700 text-white py-12 shadow-md">
    <div class="container mx-auto px-4 text-center">
      <h1 class="flex items-center justify-center gap-2 text-3xl md:text-5xl font-extrabold tracking-wide">
        <i class="fa-solid fa-landmark text-3xl md:text-5xl"></i>
        Pelayanan Online Desa Linggar
      </h1>
      <p class="mt-3 text-lg md:text-2xl italic text-green-100">
        "Linggar Manunggal"
      </p>
      <p class="mt-4 max-w-2xl mx-auto text-sm md:text-base text-green-200">
        Website ini hadir untuk memudahkan masyarakat Desa Linggar dalam
        mengakses layanan administrasi dan pengaduan secara cepat, efisien,
        dan transparan.
      </p>
    </div>
  </section>

  <!-- ...existing code... -->
  <!-- Konten Utama -->
  <section class="flex-1 container mx-auto px-4 py-10">
    <!-- Foto Utama Slider -->
    <div class="flex flex-col items-center mb-8">
      <?php
        $slide_file = 'config_slide.json';
        $slides = [
          ['src' => 'images/desalinggarutama.jpg', 'alt' => 'Desa Linggar Utama'],
          ['src' => 'images/Medsosweb.jpg', 'alt' => 'Medsos Web Desa']
        ];
        if (file_exists($slide_file)) {
          $data = json_decode(file_get_contents($slide_file), true);
          if (is_array($data)) $slides = $data;
        }
      ?>
      <div class="w-full max-w-3xl rounded-2xl overflow-hidden shadow-lg bg-white relative">
        <img id="sliderImage" src="<?= htmlspecialchars($slides[0]['src']) ?>" alt="<?= htmlspecialchars($slides[0]['alt']) ?>"
             class="object-cover w-full h-64 sm:h-80 md:h-[420px] transition-all duration-500">
        <!-- Tombol navigasi -->
        <button onclick="prevSlide()"
          class="absolute left-2 top-1/2 -translate-y-1/2 bg-green-700 bg-opacity-70 text-white rounded-full p-2 hover:bg-green-800">
          &#8592;
        </button>
        <button onclick="nextSlide()"
          class="absolute right-2 top-1/2 -translate-y-1/2 bg-green-700 bg-opacity-70 text-white rounded-full p-2 hover:bg-green-800">
          &#8594;
        </button>
      </div>
      <?php if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="admin/kelola_slide.php" class="mt-3 inline-block bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800 text-sm shadow">Kelola Gambar Slide</a>
      <?php endif; ?>
      <!-- Kepala Desa & Ketua TP PKK Simple Card (Dynamic) -->
      <?php
        $config_file = 'config_tampilan.json';
        $kepala_desa_nama = 'Deden Suryana, S.Pd';
        $ketua_tppkk_nama = 'Yani Suryani';
        $kepala_desa_foto = 'images/kepaladesa.jpg';
        $ketua_tppkk_foto = 'images/ketuatppkk.jpg';
        if (file_exists($config_file)) {
          $data = json_decode(file_get_contents($config_file), true);
          if (!empty($data['kepala_desa_nama'])) $kepala_desa_nama = $data['kepala_desa_nama'];
          if (!empty($data['ketua_tppkk_nama'])) $ketua_tppkk_nama = $data['ketua_tppkk_nama'];
          if (!empty($data['kepala_desa_foto'])) $kepala_desa_foto = $data['kepala_desa_foto'];
          if (!empty($data['ketua_tppkk_foto'])) $ketua_tppkk_foto = $data['ketua_tppkk_foto'];
        }
      ?>
      <div class="mt-10 w-full max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Card Kepala Desa -->
        <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center border border-green-100">
          <img src="<?= htmlspecialchars($kepala_desa_foto) ?>?v=<?= file_exists($kepala_desa_foto) ? filemtime($kepala_desa_foto) : time() ?>" alt="Kepala Desa Linggar" class="w-24 h-24 object-cover rounded-full border-2 border-green-600 mb-2">
          <div class="font-bold text-green-700 text-lg mb-1">Kepala Desa Linggar</div>
          <div class="text-gray-800 text-base mb-1"><?= htmlspecialchars($kepala_desa_nama) ?></div>
        </div>
        <!-- Card Ketua TP PKK -->
        <div class="bg-white rounded-xl shadow p-5 flex flex-col items-center border border-pink-100">
          <img src="<?= htmlspecialchars($ketua_tppkk_foto) ?>?v=<?= file_exists($ketua_tppkk_foto) ? filemtime($ketua_tppkk_foto) : time() ?>" alt="Ketua TP PKK Desa Linggar" class="w-24 h-24 object-cover rounded-full border-2 border-pink-500 mb-2">
          <div class="font-bold text-pink-700 text-lg mb-1">Ketua TP PKK Desa Linggar</div>
          <div class="text-gray-800 text-base mb-1"><?= htmlspecialchars($ketua_tppkk_nama) ?></div>
        </div>
      </div>
    </div>

    <!-- Penjelasan Singkat -->
    <div class="text-center mb-16">
      <h2 class="text-2xl md:text-3xl font-bold text-green-700 mb-4">
        Kenapa Memilih Pelayanan Online Desa?
      </h2>
      <p class="max-w-2xl mx-auto text-sm md:text-base leading-relaxed text-gray-700">
        Dengan adanya sistem pelayanan online ini, warga Desa Linggar dapat
        mengajukan berbagai jenis surat dan menyampaikan pengaduan tanpa
        harus datang langsung ke kantor desa, sehingga lebih cepat, efisien,
        dan nyaman.
      </p>
    </div>

    <!-- Highlight Fitur -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
      <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition">
        <i class="fa-solid fa-file-alt text-green-600 text-4xl mb-4"></i>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">
          Pelayanan Surat
        </h3>
        <p class="text-sm text-gray-600">
          Ajukan berbagai surat administrasi seperti kelahiran, kematian,
          domisili, dan lainnya secara online.
        </p>
      </div>
      <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition">
        <i class="fa-solid fa-comments text-green-600 text-4xl mb-4"></i>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">
          Pengaduan & Pertanyaan
        </h3>
        <p class="text-sm text-gray-600">
          Sampaikan keluhan, aspirasi, atau pertanyaan Anda langsung kepada
          perangkat desa.
        </p>
      </div>
      <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition">
        <i class="fa-solid fa-users text-green-600 text-4xl mb-4"></i>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">
          Transparansi & Akses Mudah
        </h3>
        <p class="text-sm text-gray-600">
          Semua layanan dirancang untuk transparan dan dapat diakses kapan
          saja serta di mana saja.
        </p>
      </div>
    </div>

    <!-- Jam Kerja Modern (Atas, Terpisah) -->
    <div class="w-full flex flex-col items-center justify-center mt-2 mb-12">
      <div class="bg-gradient-to-r from-green-400 via-green-200 to-green-400 border-l-8 border-green-600 text-green-900 px-7 py-4 rounded-xl shadow-lg w-full max-w-xl">
        <div class="flex items-center gap-3 mb-2">
          <i class="fa fa-clock text-green-700 text-2xl"></i>
          <span class="font-bold text-xl tracking-wide">Jam Kerja Pelayanan Desa</span>
        </div>
        <div class="flex flex-row gap-6 justify-center items-center text-base font-semibold mb-1">
          <span class="bg-green-600 text-white px-3 py-1 rounded-full">Senin - Jumat</span>
          <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full">08:00 - 16:00</span>
        </div>
        <div class="text-sm text-green-700 text-center">Pelayanan surat dan administrasi hanya dapat dilakukan pada jam kerja tersebut.</div>
      </div>
    </div>
    <!-- Alamat -->
    <div class="text-center mb-12">
      <div class="flex items-center justify-center gap-2 text-green-700 mb-3">
        <!-- Alamat Kantor Desa -->
        <div class="mt-2"></div>
        <i class="fa-solid fa-map-pin"></i>
        <h2 class="text-2xl font-bold">Alamat Kantor Desa</h2>
      </div>
      <p class="max-w-xl mx-auto text-sm md:text-base leading-relaxed text-gray-700 mb-6">
        Jl. Warung Cina No. 26, Desa Linggar, Kec. Rancaekek, Kab. Bandung,
        Jawa Barat
      </p>

      <!-- Google Maps -->
      <h3 class="text-lg font-semibold text-gray-800 mb-3">
        Lokasi Kantor Desa di Peta
      </h3>
      <div class="relative w-full max-w-3xl mx-auto aspect-video rounded-lg shadow-lg overflow-hidden">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.370267896284!2d107.79517167499701!3d-6.965572893034967!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c459f335cdf7%3A0x204ef4cac5655797!2sKantor%20Desa%20Linggar!5e0!3m2!1sid!2sid!4v1754225953494!5m2!1sid!2sid"
          style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          class="w-full h-full"></iframe>
      </div>
    </div>

    <!-- Tombol Masuk -->
    <div class="text-center">
      <a href="login.php"
        class="inline-flex items-center justify-center px-6 py-3 bg-green-700 text-white rounded-full shadow-lg hover:bg-green-800 transition">
        Masuk Pelayanan Desa
        <i class="fa-solid fa-arrow-right ml-2"></i>
      </a>
    </div>

  </section>

  <?php include 'footer.php'; ?>

  <script>
    const slides = <?php echo json_encode($slides); ?>;
    let current = 0;
    function showSlide(index) {
      const img = document.getElementById("sliderImage");
      img.src = slides[index].src;
      img.alt = slides[index].alt;
    }
    function nextSlide() {
      current = (current + 1) % slides.length;
      showSlide(current);
    }
    function prevSlide() {
      current = (current - 1 + slides.length) % slides.length;
      showSlide(current);
    }
    setInterval(nextSlide, 5000);
  </script>
</body>
</html>
