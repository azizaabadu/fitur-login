<?php
session_start(); // Memulai session agar bisa dihapus

// Menghapus semua data session
session_unset();

// Menghancurkan/menghentikan session
session_destroy();

// Mengarahkan pengguna kembali ke halaman login
header("Location: login.php");
exit();
?>