<?php
session_start();
include "config/database.php";

// CEK LOGIN
if (!isset($_SESSION['user'])) {
  header("Location: index.php?page=login-user");
  exit;
}

$nisn = $_SESSION['user']['nisn'];

// AMBIL DATA SISWA
$query = mysqli_query($connect, "
  SELECT nama_siswa, nisn, status
  FROM tb_siswa
  WHERE nisn='$nisn'
");
$siswa = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard User PPDB</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="bg-white w-full max-w-xl rounded-xl shadow-lg p-6">
    
    <h1 class="text-2xl font-bold text-blue-600 mb-4">
      🎓 Dashboard PPDB
    </h1>

    <div class="space-y-2 mb-6">
      <p><span class="font-semibold">Nama:</span>
        <?= $siswa['nama_siswa'] ?? '-' ?>
      </p>
      <p><span class="font-semibold">NISN:</span>
        <?= $siswa['nisn'] ?? '-' ?>
      </p>
    </div>

    <!-- STATUS -->
    <?php if ($siswa): ?>
      <?php
        $status = $siswa['status'];
        $warna = match($status) {
          'Lulus' => 'bg-green-100 text-green-700',
          'Tidak Lulus' => 'bg-red-100 text-red-700',
          default => 'bg-yellow-100 text-yellow-700'
        };
      ?>
      <div class="p-4 rounded text-center font-bold <?= $warna ?>">
        Status Pendaftaran: <?= $status ?>
      </div>
    <?php else: ?>
      <div class="p-4 rounded bg-yellow-100 text-yellow-700 text-center font-bold">
        Data belum terdaftar
      </div>
    <?php endif; ?>

    <!-- ACTION -->
    <div class="mt-6 flex justify-end">
      <a href="logout.php"
         class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
        Logout
      </a>
    </div>

  </div>

</body>
</html>
