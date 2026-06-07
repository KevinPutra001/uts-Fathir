<?php
// edit_siswa.php
require 'session_check.php';
require 'koneksi.php';

// Pastikan parameter ID ada
if (!isset($_GET['id'])) {
    header("Location: lihat_siswa.php");
    exit();
}

$id = $_GET['id'];

// Ambil data siswa berdasarkan ID dengan Prepared Statement
$stmt_get = $conn->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
$stmt_get->bind_param("i", $id);
$stmt_get->execute();
$result = $stmt_get->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Data tidak ditemukan!";
    header("Location: lihat_siswa.php");
    exit();
}
$data = $result->fetch_assoc();
$stmt_get->close();

// Proses jika tombol Update ditekan
if (isset($_POST['update'])) {
    $nis     = htmlspecialchars(trim($_POST['nis']));
    $nama    = htmlspecialchars(trim($_POST['nama_siswa']));
    $kelas   = htmlspecialchars(trim($_POST['kelas']));
    $mapel   = htmlspecialchars(trim($_POST['mata_pelajaran']));
    $nilai   = filter_var($_POST['nilai'], FILTER_VALIDATE_FLOAT);

    if (empty($nis) || empty($nama) || empty($kelas) || empty($mapel) || $nilai === false) {
        $_SESSION['error'] = "Semua kolom harus diisi dengan format yang benar!";
    } else {
        // Update Data menggunakan Prepared Statement
        $stmt_update = $conn->prepare("UPDATE siswa SET nis=?, nama_siswa=?, kelas=?, mata_pelajaran=?, nilai=? WHERE id_siswa=?");
        $stmt_update->bind_param("ssssdi", $nis, $nama, $kelas, $mapel, $nilai, $id);

        if ($stmt_update->execute()) {
            $_SESSION['success'] = "Data siswa berhasil diupdate!";
            header("Location: lihat_siswa.php");
            exit();
        } else {
            $_SESSION['error'] = "Gagal mengupdate data: " . $conn->error;
        }
        $stmt_update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - SI Nilai</title>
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
                        <h4 class="fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Nilai</h4>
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
                                        <input type="text" name="nis" class="form-control bg-light" value="<?= htmlspecialchars($data['nis']); ?>" readonly title="NIS tidak bisa diubah" required>
                                    </div>
                                    <div class="col-md-6 mt-3 mt-md-0">
                                        <label class="form-label fw-medium">Nama Siswa</label>
                                        <input type="text" name="nama_siswa" class="form-control" value="<?= htmlspecialchars($data['nama_siswa']); ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-medium">Kelas</label>
                                        <input type="text" name="kelas" class="form-control" value="<?= htmlspecialchars($data['kelas']); ?>" required>
                                    </div>
                                    <div class="col-md-6 mt-3 mt-md-0">
                                        <label class="form-label fw-medium">Mata Pelajaran</label>
                                        <select name="mata_pelajaran" class="form-select" required>
                                            <option value="Pemrograman Web" <?= ($data['mata_pelajaran'] == 'Pemrograman Web') ? 'selected' : ''; ?>>Pemrograman Web</option>
                                            <option value="Basis Data" <?= ($data['mata_pelajaran'] == 'Basis Data') ? 'selected' : ''; ?>>Basis Data</option>
                                            <option value="Algoritma" <?= ($data['mata_pelajaran'] == 'Algoritma') ? 'selected' : ''; ?>>Algoritma</option>
                                            <option value="Jaringan Komputer" <?= ($data['mata_pelajaran'] == 'Jaringan Komputer') ? 'selected' : ''; ?>>Jaringan Komputer</option>
                                            <option value="Matematika Diskrit" <?= ($data['mata_pelajaran'] == 'Matematika Diskrit') ? 'selected' : ''; ?>>Matematika Diskrit</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-medium">Nilai Akhir</label>
                                    <input type="number" step="0.01" name="nilai" class="form-control" value="<?= htmlspecialchars($data['nilai']); ?>" required>
                                </div>
                                <hr>
                                <button type="submit" name="update" class="btn btn-warning w-100 fw-bold py-2 rounded-pill text-dark">
                                    <i class="bi bi-pencil me-1"></i> UPDATE DATA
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