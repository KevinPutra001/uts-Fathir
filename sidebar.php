<!-- sidebar.php -->
<div class="bg-dark text-white p-3 shadow-lg sidebar">
    <div class="text-center mb-4 mt-2">
        <h4 class="fw-bold animate__animated animate__fadeInDown">
            <i class="bi bi-mortarboard-fill text-info"></i> SI Nilai
        </h4>
        <hr class="text-secondary">
    </div>
    <ul class="nav flex-column mb-auto">
        <li class="nav-item mb-2">
            <a href="dashboard.php" class="nav-link text-white active hover-effect">
                <i class="bi bi-house-door me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="lihat_siswa.php" class="nav-link text-white hover-effect">
                <i class="bi bi-person-lines-fill me-2"></i> Data Siswa
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="tambah_siswa.php" class="nav-link text-white hover-effect">
                <i class="bi bi-person-plus-fill me-2"></i> Tambah Data
            </a>
        </li>
    </ul>
    <div class="mt-auto pt-4" style="position: absolute; bottom: 20px; width: 85%;">
        <hr class="text-secondary">
        <a href="logout.php" class="nav-link text-danger hover-effect fw-bold" onclick="return confirm('Yakin ingin keluar dari sistem?');">
            <i class="bi bi-box-arrow-left me-2"></i> Logout
        </a>
    </div>
</div>