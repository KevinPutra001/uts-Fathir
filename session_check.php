<?php
// session_check.php
session_start();

// Jika session id_user belum ada (belum login), tendang kembali ke login.php
if (!isset($_SESSION['id_user'])) {
    $_SESSION['error'] = "Akses ditolak! Silakan login terlebih dahulu.";
    header("Location: login.php");
    exit();
}
?>