<?php
// tambah_siswa.php
require 'session_check.php';
require 'koneksi.php';

// Proses jika tombol Simpan ditekan
if (isset($_POST['simpan'])) {
    $nis     = htmlspecialchars(trim($_POST['nis']));
    $nama    = htmlspecialchars(trim($_POST['nama_siswa']));
    $kelas   = htmlspecialchars(trim($_POST['kelas']));
    $mapel   = htmlspecialchars(trim($_POST['mata_pelajaran']));
    $nilai   = filter_var($_POST['nilai'], FILTER_VALIDATE_FLOAT);

    // Validasi sederhana
    if (empty($nis) || empty($nama) || empty($kelas) || empty($mapel) || $nilai === false) {
        $_SESSION['error'] = "Semua kolom harus diisi dengan format yang benar!";
    } else {
        // Cek apakah NIS sudah pernah ada (NIS harus unik)
        $cek_nis = $conn->prepare("SELECT nis FROM siswa WHERE nis = ?");
        $cek_nis->bind_param("s", $nis);
        $cek_nis->execute();
        $cek_nis->store_result();

        if ($cek_nis->num_rows > 0) {
            $_SESSION['error'] = "NIS sudah terdaftar! Gunakan NIS lain.";
        } else {
            // Prepared Statement untuk Insert Data
            $stmt = $conn->prepare("INSERT INTO siswa (nis, nama_siswa, kelas, mata_pelajaran, nilai) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssd", $nis, $nama, $kelas, $mapel, $nilai);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Data siswa berhasil ditambahkan!";
                header("Location: lihat_siswa.php");
                exit();
            } else {
                $_SESSION['error'] = "Gagal menyimpan data: " . $conn->error;
            }
            $stmt->close();
        }
        $cek_nis->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - SI Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .wrapper { display: flex; width: 100%; align-items: stretch; }
        .main-content { width: 100%; min-height: 100vh; background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%); }
        .card-custom { border: none; border-radius: 15px; background: rgba(255, 255, 255, 0.95); box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content d-flex flex-column">
        <?php include 'navbar.php'; ?>

        <div class="container-fluid p-4 p-md-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 animate__animated animate__fadeInUp">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Tambah Data Nilai</h4>
                        <a href="lihat_siswa.php" class="btn btn-secondary btn-sm rounded-pill px-3">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>

                    <div class="card card-custom">
                        <div class="card-body p-4">
                            <form action="" method="POST">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-medium">NIS</label>
                                        <input type="text" name="nis" class="form-control" required placeholder="Contoh: 2023006" autocomplete="off">
                                    </div>
                                    <div class="col-md-6 mt-3 mt-md-0">
                                        <label class="form-label fw-medium">Nama Siswa</label>
                                        <input type="text" name="nama_siswa" class="form-control" required placeholder="Nama Lengkap" autocomplete="off">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-medium">Kelas</label>
                                        <input type="text" name="kelas" class="form-control" required placeholder="Contoh: 10-A">
                                    </div>
                                    <div class="col-md-6 mt-3 mt-md-0">
                                        <label class="form-label fw-medium">Mata Pelajaran</label>
                                        <select name="mata_pelajaran" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Mata Pelajaran --</option>
                                            <option value="Pemrograman Web">Pemrograman Web</option>
                                            <option value="Basis Data">Basis Data</option>
                                            <option value="Algoritma">Algoritma</option>
                                            <option value="Jaringan Komputer">Jaringan Komputer</option>
                                            <option value="Matematika Diskrit">Matematika Diskrit</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-medium">Nilai Akhir</label>
                                    <input type="number" step="0.01" name="nilai" class="form-control" required placeholder="Contoh: 85.50">
                                </div>
                                <hr>
                                <button type="submit" name="simpan" class="btn btn-primary w-100 fw-bold py-2 rounded-pill">
                                    <i class="bi bi-save me-1"></i> SIMPAN DATA
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if(isset($_SESSION['error'])): ?>
    <script>Swal.fire({icon: 'error', title: 'Gagal', text: '<?= $_SESSION['error']; ?>'});</script>
<?php unset($_SESSION['error']); endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>