<?php
// proses_login.php
session_start();
require 'koneksi.php';

// Pastikan request datang dari tombol submit form
if (isset($_POST['login'])) {
    // Ambil input dan hilangkan spasi berlebih
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validasi input kosong (Backend check)
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username dan Password tidak boleh kosong!";
        header("Location: login.php");
        exit();
    }

    // Siapkan query dengan Prepared Statements
    $stmt = $conn->prepare("SELECT id_user, username, password_hash, nama, hakakses FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Cek apakah username ditemukan
    if ($result->num_rows > 0) {
        $data_user = $result->fetch_assoc();
        
        // Verifikasi kesesuaian password biasa dengan hash di database
        if (password_verify($password, $data_user['password_hash'])) {
            // Password cocok, set variabel session
            $_SESSION['id_user']  = $data_user['id_user'];
            $_SESSION['username'] = $data_user['username'];
            $_SESSION['nama']     = $data_user['nama'];
            $_SESSION['hakakses'] = $data_user['hakakses'];
            
            // Redirect ke halaman dashboard (akan kita buat di Tahap 3)
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "Password yang Anda masukkan salah!";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Username tidak ditemukan di sistem!";
        header("Location: login.php");
        exit();
    }
    
    $stmt->close();
} else {
    // Jika tidak ada POST login, kembalikan ke login.php
    header("Location: login.php");
    exit();
}
?>