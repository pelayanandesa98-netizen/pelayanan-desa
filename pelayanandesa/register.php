<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Akun Warga Desa</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">
  <section class="max-w-md mx-auto bg-white rounded-xl shadow p-8 mt-12">
    <h1 class="text-2xl font-bold text-green-700 mb-6 text-center">
      Form Registrasi Akun Warga Desa
    </h1>
    <form method="POST" action="proses_register.php" class="space-y-4">
      <div>
        <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
        <input 
          type="text" 
          name="nama" 
          required 
          class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-700 focus:outline-none" 
          placeholder="Nama lengkap Anda">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Nomor Induk Kependudukan (NIK)</label>
        <input 
          type="text" 
          name="nik" 
          maxlength="16" 
          required 
          class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-700 focus:outline-none" 
          placeholder="16 digit di KTP">
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
        <input 
          type="text" 
          name="alamat" 
          required 
          class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-700 focus:outline-none" 
          placeholder="Alamat lengkap sesuai KTP">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Nomor HP / WhatsApp</label>
        <input 
          type="text" 
          name="nohp" 
          required 
          class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-700 focus:outline-none" 
          placeholder="08xxxxxxxxxx">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input 
          type="email" 
          name="email" 
          required 
          class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-700 focus:outline-none" 
          placeholder="Alamat email aktif">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Buat Kata Sandi</label>
        <div class="relative">
          <input 
            type="password" 
            name="password" 
            id="passwordInput"
            required 
            class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-700 focus:outline-none pr-10" 
            placeholder="Kata sandi minimal 6 karakter">
          <button type="button" id="togglePassword" tabindex="-1" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);" class="text-gray-500 hover:text-green-700 focus:outline-none">
            <i class="fa fa-eye" id="eyeOpen"></i>
            <i class="fa fa-eye-slash" id="eyeClosed" style="display:none;"></i>
          </button>
        </div>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Ulangi Kata Sandi</label>
        <div class="relative">
          <input 
            type="password" 
            name="ulangi" 
            id="ulangiInput"
            required 
            class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-700 focus:outline-none pr-10" 
            placeholder="Ulangi kata sandi">
          <button type="button" id="toggleUlangi" tabindex="-1" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);" class="text-gray-500 hover:text-green-700 focus:outline-none">
            <i class="fa fa-eye" id="eyeOpenUlangi"></i>
            <i class="fa fa-eye-slash" id="eyeClosedUlangi" style="display:none;"></i>
          </button>
        </div>
      </div>
      <?php if (!empty($_GET['error'])): ?>
        <div class="text-red-600 text-sm">
          <?= htmlspecialchars($_GET['error']); ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($_GET['success'])): ?>
        <div class="text-green-700 text-sm">
          <?= htmlspecialchars($_GET['success']); ?>
        </div>
      <?php endif; ?>
      <button 
        type="submit" 
        class="w-full bg-green-700 text-white py-2 px-4 rounded-lg hover:bg-green-800 transition">
        Daftar
      </button>
    </form>
  </section>
  <script>
    // Toggle password utama
    const passwordInput = document.getElementById('passwordInput');
    const togglePassword = document.getElementById('togglePassword');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    togglePassword.addEventListener('click', function() {
      const isPassword = passwordInput.type === 'password';
      passwordInput.type = isPassword ? 'text' : 'password';
      eyeOpen.style.display = isPassword ? 'none' : '';
      eyeClosed.style.display = isPassword ? '' : 'none';
    });
    // Toggle ulangi password
    const ulangiInput = document.getElementById('ulangiInput');
    const toggleUlangi = document.getElementById('toggleUlangi');
    const eyeOpenUlangi = document.getElementById('eyeOpenUlangi');
    const eyeClosedUlangi = document.getElementById('eyeClosedUlangi');
    toggleUlangi.addEventListener('click', function() {
      const isPassword = ulangiInput.type === 'password';
      ulangiInput.type = isPassword ? 'text' : 'password';
      eyeOpenUlangi.style.display = isPassword ? 'none' : '';
      eyeClosedUlangi.style.display = isPassword ? '' : 'none';
    });
  </script>
  <?php include 'footer.php'; ?>
</body>
</html>
