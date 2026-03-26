<?php
require "config/database.php";

// =====================
// VALIDASI KONEKSI
// =====================
if (!$connect) {
  die("Koneksi gagal");
}

// =====================
// PARAMETER
// =====================
$cari   = $_GET['cari'] ?? '';
$status = $_GET['status'] ?? '';

// FIX ERROR PAGE (WAJIB)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);

$limit = 5;
$offset = ($page - 1) * $limit;

// =====================
// QUERY FILTER
// =====================
$where = "WHERE 1=1";

if (!empty($cari)) {
  $cari = mysqli_real_escape_string($connect, $cari);
  $where .= " AND nama_siswa LIKE '%$cari%'";
}

if (!empty($status)) {
  $status = mysqli_real_escape_string($connect, $status);
  $where .= " AND status='$status'";
}

// =====================
// TOTAL DATA
// =====================
$qTotal = mysqli_query($connect, "SELECT COUNT(*) as total FROM tb_siswa $where");
$totalData = mysqli_fetch_assoc($qTotal)['total'] ?? 0;
$totalPage = ceil($totalData / $limit);

// =====================
// DATA UTAMA
// =====================
$query = "
  SELECT nama_siswa, nisn, status
  FROM tb_siswa
  $where
  ORDER BY nama_siswa ASC
  LIMIT $limit OFFSET $offset
";

$data = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Siswa</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

  <!-- SIDEBAR -->
  <?php include "sidebaradmin.php"; ?>

  <!-- CONTENT -->
  <main class="flex-1 ml-6 p-6">

    <!-- HEADER -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Data Siswa</h1>
      <p class="text-gray-500">Manajemen data siswa PPDB</p>
    </div>

    <!-- FILTER -->
    <form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 flex flex-col md:flex-row gap-3">

      <input type="text" name="cari" value="<?= htmlspecialchars($cari) ?>"
        placeholder="Cari nama siswa..."
        class="px-4 py-2 border rounded-lg w-full md:w-1/3">

      <select name="status" class="px-4 py-2 border rounded-lg">
        <option value="">Semua Status</option>
        <option value="Lulus" <?= $status=='Lulus'?'selected':'' ?>>Lulus</option>
        <option value="Tidak Lulus" <?= $status=='Tidak Lulus'?'selected':'' ?>>Tidak Lulus</option>
      </select>

      <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
        🔍 Cari
      </button>

    </form>

    <!-- CARD TABLE -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

      <div class="p-4 bg-blue-600 text-white flex justify-between">
        <span>Total: <?= $totalData ?> siswa</span>
      </div>

      <?php if($data && mysqli_num_rows($data) > 0): ?>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="p-3 text-left">Nama</th>
              <th class="p-3 text-center">NISN</th>
              <th class="p-3 text-center">Status</th>
            </tr>
          </thead>

          <tbody>
          <?php while($r = mysqli_fetch_assoc($data)): ?>
            <tr class="border-b hover:bg-gray-50">

              <td class="p-4 font-semibold">
                <?= htmlspecialchars($r['nama_siswa']) ?>
              </td>

              <td class="p-4 text-center">
                <?= htmlspecialchars($r['nisn']) ?>
              </td>

              <td class="p-4 text-center">
                <?php if($r['status'] == 'Lulus'): ?>
                  <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                    LULUS
                  </span>
                <?php else: ?>
                  <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                    TIDAK LULUS
                  </span>
                <?php endif; ?>
              </td>

            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- PAGINATION -->
      <div class="p-4 flex justify-center gap-2 flex-wrap">
        <?php for($i=1; $i <= $totalPage; $i++): ?>
          <a href="?page=<?= $i ?>&cari=<?= urlencode($cari) ?>&status=<?= urlencode($status) ?>"
            class="px-3 py-1 border rounded 
            <?= $i==$page?'bg-blue-600 text-white':'' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>

      <?php else: ?>
        <div class="p-10 text-center text-gray-400">
          Tidak ada data
        </div>
      <?php endif; ?>

    </div>

  </main>

</div>

</body>
</html>