<?php
// koneksi.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "akademik";

// Membuat koneksi dengan mode exception untuk error handling yang lebih baik
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// AUTO-SEEDER: Membuat user admin default jika tabel user masih kosong
$cek_admin = $conn->query("SELECT id_user FROM user WHERE username = 'admin'");

if ($cek_admin->num_rows === 0) {
    $username_default = 'admin';
    $password_default = 'admin123';
    $nama_default     = 'Administrator';
    $hakakses_default = 'admin';
    
    // Hash password menggunakan Bcrypt (standar keamanan PHP modern)
    $hashed_password  = password_hash($password_default, PASSWORD_DEFAULT);
    
    // Gunakan Prepared Statement untuk insert
    $stmt = $conn->prepare("INSERT INTO user (username, password_hash, nama, hakakses) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username_default, $hashed_password, $nama_default, $hakakses_default);
    $stmt->execute();
    $stmt->close();
}
?>