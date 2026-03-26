<?php
session_start();
require "../config/database.php";

// CEK LOGIN
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

// AMBIL DATA USER (opsional kalau ada tabel admin)
$nama  = $_SESSION['nama'];
$email = $_SESSION['email'] ?? '-';
$role  = $_SESSION['role'] ?? 'Admin';

// UPDATE PROFIL
if (isset($_POST['update'])) {

    $nama_baru = $_POST['nama'];
    $email_baru = $_POST['email'];

    // Simpan ke session (simple version)
    $_SESSION['nama'] = $nama_baru;
    $_SESSION['email'] = $email_baru;

    // kalau punya tabel admin, update DB juga
    // mysqli_query($connect, "UPDATE admin SET nama='$nama_baru', email='$email_baru' WHERE id=...");

    echo "<script>alert('Profil berhasil diupdate');</script>";
}

// UPDATE PASSWORD
if (isset($_POST['password'])) {

    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];

    if ($pass1 != $pass2) {
        echo "<script>alert('Password tidak sama');</script>";
    } else {
        // simpan ke DB (kalau ada tabel admin)
        // $hash = password_hash($pass1, PASSWORD_DEFAULT);
        // mysqli_query($connect, "UPDATE admin SET password='$hash' WHERE id=...");

        echo "<script>alert('Password berhasil diubah');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<?php include 'sidebar.php'; ?>

<main class="ml-64 p-8">

<h1 class="text-2xl font-bold mb-6">Profil Saya</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

<!-- PROFIL -->
<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold mb-4">Data Profil</h2>

    <form method="POST">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= $nama ?>" class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="text" name="email" value="<?= $email ?>" class="w-full border p-2 rounded">
        </div>

        <button name="update" class="bg-blue-500 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>

<!-- PASSWORD -->
<div class="bg-white p-6 rounded shadow">
    <h2 class="font-semibold mb-4">Ubah Password</h2>

    <form method="POST">
        <div class="mb-3">
            <label>Password Baru</label>
            <input type="password" name="pass1" class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Ulangi Password</label>
            <input type="password" name="pass2" class="w-full border p-2 rounded">
        </div>

        <button name="password" class="bg-green-500 text-white px-4 py-2 rounded">
            Ubah Password
        </button>
    </form>
</div>

</div>

</main>
</body>
</html>