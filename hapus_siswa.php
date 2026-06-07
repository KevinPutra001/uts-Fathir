<?php
// hapus_siswa.php
require 'session_check.php';
require 'koneksi.php';

// Pastikan ada parameter ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Gunakan Prepared Statement untuk mencegah SQL Injection
    $stmt = $conn->prepare("DELETE FROM siswa WHERE id_siswa = ?");
    $stmt->bind_param("i", $id);

    // Eksekusi query penghapusan
    if ($stmt->execute()) {
        // Jika berhasil, buat pesan sukses di session
        $_SESSION['success'] = "Data nilai siswa berhasil dihapus!";
    } else {
        // Jika gagal, buat pesan error
        $_SESSION['error'] = "Gagal menghapus data: " . $conn->error;
    }

    $stmt->close();
} else {
    // Jika file diakses langsung tanpa parameter ID
    $_SESSION['error'] = "ID siswa tidak ditemukan untuk dihapus!";
}

// Kembalikan user ke halaman data siswa setelah proses selesai
header("Location: lihat_siswa.php");
exit();
?>