<?php
// logout.php
session_start();

// Hapus semua data di session
session_unset();
session_destroy();

// Mulai session baru hanya untuk mengirim pesan sukses ke halaman login
session_start();
$_SESSION['success'] = "Anda berhasil logout dengan aman.";
header("Location: login.php");
exit();
?>