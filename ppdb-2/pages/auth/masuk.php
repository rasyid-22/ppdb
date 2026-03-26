<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SMK ISFI BANJARMASIN</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<!-- HERO -->
<section
  class="min-h-screen bg-cover bg-center flex items-center justify-center relative"
  style="background-image:url('assets/img/halaman-utama-4.jpg')">

  <!-- Overlay gradient -->
  <div class="absolute inset-0 bg-gradient-to-b from-blue-900/80 via-blue-900/70 to-black/80"></div>

  <!-- Konten -->
  <div
    class="relative z-10 text-center text-white px-8 py-10 rounded-2xl backdrop-blur-md bg-white/10 shadow-2xl space-y-6 max-w-xl">

    <h1 class="text-4xl md:text-5xl font-extrabold tracking-wide">
      SMK ISFI BANJARMASIN
    </h1>

    <p class="text-sm md:text-base text-blue-100">
      Sekolah Menengah Kejuruan Islami Berprestasi
    </p>

    <div class="flex flex-col md:flex-row gap-4 justify-center pt-4">
      <button
        onclick="openAuth()"
        class="bg-white text-blue-700 px-8 py-3 rounded-xl shadow-lg hover:bg-blue-50 hover:scale-105 transition duration-300 font-semibold">
        Login / Daftar
      </button>

      <a href="?page=ppdb-pengumuman">
        <button
          class="border border-white px-8 py-3 rounded-xl shadow-lg hover:bg-white hover:text-blue-700 hover:scale-105 transition duration-300 font-semibold">
          Pengumuman
        </button>
      </a>
    </div>
  </div>
</section>


<!-- MODAL -->
<div id="authOverlay"
  class="fixed inset-0 hidden items-center justify-center bg-black/60 z-50">

  <div class="bg-white w-full max-w-md rounded-xl overflow-hidden">

    <!-- TAB -->
    <div class="grid grid-cols-3 text-center border-b">
      <button onclick="switchTab('admin')" id="tabAdmin"
        class="py-3 border-b-2 border-blue-600 font-semibold text-blue-600">
        Admin
      </button>
      <button onclick="switchTab('user')" id="tabUser"
        class="py-3 font-semibold text-gray-500">
        User
      </button>
      <button onclick="switchTab('register')" id="tabRegister"
        class="py-3 font-semibold text-gray-500">
        Daftar
      </button>
    </div>

    <!-- LOGIN ADMIN -->
    <form action="index.php?page=dashboard" method="POST"
      id="adminForm" class="p-6 space-y-4">

      <input name="email" required placeholder="Email Admin"
        class="w-full border px-3 py-2 rounded">

      <input type="password" name="password" required placeholder="Password"
        class="w-full border px-3 py-2 rounded">

      <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
        Login Admin
      </button>
    </form>

    <!-- LOGIN USER -->
    <?php include 'login_user.php'; ?>

    <!-- REGISTER -->
    <form action="index.php?page=registrasi" method="POST"
      id="registerForm" class="p-6 space-y-4 hidden">

      <input name="nama" required placeholder="Nama Lengkap"
        class="w-full border px-3 py-2 rounded">

      <input name="nisn" required placeholder="NISN"
        class="w-full border px-3 py-2 rounded">

      <input type="password" name="password" required placeholder="Password"
        class="w-full border px-3 py-2 rounded">

      <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
        Daftar Akun
      </button>
    </form>

    <div class="text-center pb-4">
      <button onclick="closeAuth()" class="text-sm text-gray-500 hover:text-gray-700">
        Tutup
      </button>
    </div>

  </div>
</div>

<!-- SCRIPT -->
<script>
const overlay = document.getElementById('authOverlay');
const adminForm = document.getElementById('adminForm');
const userForm = document.getElementById('userForm');
const registerForm = document.getElementById('registerForm');

const tabAdmin = document.getElementById('tabAdmin');
const tabUser = document.getElementById('tabUser');
const tabRegister = document.getElementById('tabRegister');

function openAuth(){
  overlay.classList.remove('hidden');
  overlay.classList.add('flex');
  switchTab('admin');
}

function closeAuth(){
  overlay.classList.add('hidden');
}

function resetTab(){
  adminForm.classList.add('hidden');
  userForm.classList.add('hidden');
  registerForm.classList.add('hidden');

  tabAdmin.className = tabUser.className = tabRegister.className =
    'py-3 font-semibold text-gray-500';
}

function switchTab(tab){
  resetTab();

  if(tab === 'admin'){
    adminForm.classList.remove('hidden');
    tabAdmin.classList.add('text-blue-600','border-b-2','border-blue-600');
  }

  if(tab === 'user'){
    userForm.classList.remove('hidden');
    tabUser.classList.add('text-blue-600','border-b-2','border-blue-600');
  }

  if(tab === 'register'){
    registerForm.classList.remove('hidden');
    tabRegister.classList.add('text-blue-600','border-b-2','border-blue-600');
  }
}
</script>

</body>
</html>
