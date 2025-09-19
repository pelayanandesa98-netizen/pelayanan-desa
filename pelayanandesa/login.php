<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Akun Warga Desa</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome CDN for footer icons -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
 
 
</head>
<body class="bg-gray-100">
  <section class="max-w-md mx-auto bg-white rounded-xl shadow p-8 mt-12">
    
    <!-- Logo -->
    <div class="flex flex-col items-center mb-4">
      <img src="images/logo-desa.png" alt="Logo Desa" class="w-16 h-16 mb-2 object-contain">
    </div>

    <!-- Judul -->
    <h1 class="text-2xl font-bold text-green-700 mb-6 text-center">
      Login Akun Warga Desa
    </h1>

    <!-- Form Login -->
    <form method="POST" action="proses_login.php" class="space-y-4">
      <div>
        <label class="block text-sm font-medium mb-1">NIK / Email</label>
        <input 
          type="text" 
          name="nikOrEmail" 
          required 
          class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-700 focus:outline-none" 
          placeholder="Masukkan NIK (16 digit) atau Email">
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Kata Sandi</label>
        <div class="relative">
          <input 
            type="password" 
            name="password" 
            id="passwordInput"
            required 
            class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-green-700 focus:outline-none pr-10" 
            placeholder="Kata sandi">
          <button type="button" id="togglePassword" tabindex="-1" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);" class="text-gray-500 hover:text-green-700 focus:outline-none">
            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
            <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95m3.362-2.675A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.043 5.197M15 12a3 3 0 11-6 0 3 3 0 016 0zm-6.364 6.364L6 18m0 0l-2-2m2 2l2-2m8 2l2-2m-2 2l-2-2" /></svg>
          </button>
        </div>
      </div>

      <!-- Error pesan (opsional, tinggal aktifkan dengan PHP) -->
      <?php if (!empty($_GET['error'])): ?>
        <div class="text-red-600 text-sm">
          <?= htmlspecialchars($_GET['error']); ?>
        </div>
      <?php endif; ?>

      <button 
        type="submit" 
        class="w-full bg-green-700 text-white py-2 px-4 rounded-lg hover:bg-green-800 transition">
        Login
      </button>
    </form>

    <!-- Link ke register -->
    <div class="text-center mt-4 text-sm">
      Belum punya akun? 
      <a href="register.php" class="text-green-700 underline">Daftar di sini</a>
    </div>
  </section>
  <script>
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
  </script>
  <?php include 'footer.php'; ?>
</body>
</html>
