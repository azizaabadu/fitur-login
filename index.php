<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    // Jika belum, arahkan kembali ke login.php dengan pesan error
    header("Location: login.php?pesan=wajib_login");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Perpustakaan</title>
</head>
<body>
    <h1>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h1>
    <p>Ini adalah halaman utama perpustakaan yang hanya bisa diakses setelah login.</p>

    <br>
    <a href="logout.php">Logout</a>
</body>
</html>