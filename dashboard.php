<?php
// dashboard.php
require 'session_check.php';
require 'koneksi.php';

// 1. Mengambil Total Siswa
$query_siswa = $conn->query("SELECT COUNT(*) as total FROM siswa");
$total_siswa = $query_siswa->fetch_assoc()['total'];

// 2. Mengambil Rata-Rata Nilai Keseluruhan
$query_nilai = $conn->query("SELECT AVG(nilai) as rata_rata FROM siswa");
// Cek jika null (belum ada data) maka set 0
$rata_rata   = $query_nilai->fetch_assoc()['rata_rata'] ?? 0;
$rata_rata   = number_format($rata_rata, 2);

// 3. Mengambil Jumlah Mata Pelajaran (Unik)
$query_mapel = $conn->query("SELECT COUNT(DISTINCT mata_pelajaran) as total_mapel FROM siswa");
$total_mapel = $query_mapel->fetch_assoc()['total_mapel'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SI Nilai</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        /* Gradient background (Biru ke Ungu lembut) */
        .main-content {
            width: 100%;
            min-height: 100vh;
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%); 
        }
        /* Hover effect untuk sidebar */
        .hover-effect {
            transition: all 0.3s ease;
            border-radius: 8px;
            padding: 10px 15px;
        }
        .hover-effect:hover {
            background-color: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        /* Card modern dengan shadow */
        .card-stat {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
        }
        .card-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
        }
        .icon-box {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 30px;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Panggil Layout Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Area Konten Utama -->
    <div class="main-content d-flex flex-column">
        <!-- Panggil Layout Navbar -->
        <?php include 'navbar.php'; ?>

        <div class="container-fluid p-4 p-md-5">
            <!-- Welcome Message -->
            <div class="row mb-4 animate__animated animate__fadeInDown">
                <div class="col-12">
                    <div class="card shadow-sm border-0 rounded-4" style="background: rgba(255,255,255,0.9);">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="me-4 d-none d-md-block">
                                <i class="bi bi-person-workspace text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <div>
                                <h2 class="fw-bold text-dark mb-1">Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?>! 👋</h2>
                                <p class="text-muted mb-0">Kamu login sebagai <strong><?= htmlspecialchars(strtoupper($_SESSION['hakakses'])); ?></strong>. Berikut adalah ringkasan data akademik saat ini.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Statistik -->
            <div class="row animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                
                <!-- Stat: Total Siswa -->
                <div class="col-md-4 mb-4">
                    <div class="card card-stat shadow-sm h-100">
                        <div class="card-body d-flex align-items-center p-4">
                            <div class="icon-box bg-primary text-white me-4 shadow-sm">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1 fw-bold text-uppercase">Total Siswa</h6>
                                <h2 class="mb-0 fw-bold"><?= $total_siswa; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stat: Rata-Rata Nilai -->
                <div class="col-md-4 mb-4">
                    <div class="card card-stat shadow-sm h-100">
                        <div class="card-body d-flex align-items-center p-4">
                            <div class="icon-box bg-success text-white me-4 shadow-sm">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1 fw-bold text-uppercase">Rata-Rata Nilai</h6>
                                <h2 class="mb-0 fw-bold"><?= $rata_rata; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stat: Mata Pelajaran -->
                <div class="col-md-4 mb-4">
                    <div class="card card-stat shadow-sm h-100">
                        <div class="card-body d-flex align-items-center p-4">
                            <div class="icon-box bg-warning text-dark me-4 shadow-sm">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1 fw-bold text-uppercase">Mata Pelajaran</h6>
                                <h2 class="mb-0 fw-bold"><?= $total_mapel; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>