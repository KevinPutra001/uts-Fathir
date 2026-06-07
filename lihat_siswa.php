<?php
// lihat_siswa.php
require 'session_check.php';
require 'koneksi.php';

// Menangkap kata kunci pencarian jika ada
$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = trim($_GET['cari']);
    // Query pencarian dengan Prepared Statement
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE nama_siswa LIKE ? OR nis LIKE ? ORDER BY nama_siswa ASC");
    $search_param = "%" . $keyword . "%";
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Query default jika tidak ada pencarian
    $query = "SELECT * FROM siswa ORDER BY id_siswa DESC";
    $result = $conn->query($query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SI Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        .wrapper { display: flex; width: 100%; align-items: stretch; }
        .main-content {
            width: 100%;
            min-height: 100vh;
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%);
        }
        .hover-effect { transition: all 0.3s ease; border-radius: 8px; padding: 10px 15px; }
        .hover-effect:hover { background-color: rgba(255,255,255,0.1); transform: translateX(5px); }
        .card-custom {
            border: none;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        /* Hover pada baris tabel */
        .table-hover tbody tr:hover {
            background-color: #f1f8ff;
            transition: background-color 0.2s ease;
        }
        /* Penanda khusus jika nilai kurang dari KKM (misal KKM 75) */
        .nilai-merah {
            color: #dc3545;
            font-weight: 600;
        }
        .nilai-hijau {
            color: #198754;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="main-content d-flex flex-column">
        <?php include 'navbar.php'; ?>

        <div class="container-fluid p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeInDown">
                <h3 class="fw-bold text-dark mb-0"><i class="bi bi-person-lines-fill me-2"></i> Data Nilai Siswa</h3>
                <a href="tambah_siswa.php" class="btn btn-primary shadow-sm rounded-pill px-4 fw-medium">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Data
                </a>
            </div>

            <!-- Card Pembungkus Tabel -->
            <div class="card card-custom animate__animated animate__fadeInUp">
                <div class="card-body p-4">
                    
                    <!-- Form Pencarian -->
                    <form action="" method="GET" class="mb-4">
                        <div class="row g-2 justify-content-end">
                            <div class="col-md-5 col-lg-4">
                                <div class="input-group shadow-sm">
                                    <input type="text" name="cari" class="form-control border-end-0" placeholder="Cari Nama atau NIS..." value="<?= htmlspecialchars($keyword); ?>" autocomplete="off">
                                    <button type="submit" class="btn btn-outline-primary border-start-0 bg-white text-primary">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                                <?php if(!empty($keyword)): ?>
                                    <div class="mt-2 text-end">
                                        <a href="lihat_siswa.php" class="text-danger text-decoration-none small"><i class="bi bi-x-circle me-1"></i>Reset Pencarian</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>

                    <!-- Tabel Responsif -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">NIS</th>
                                    <th width="25%">Nama Siswa</th>
                                    <th width="10%">Kelas</th>
                                    <th width="20%">Mata Pelajaran</th>
                                    <th width="10%">Nilai</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if($result->num_rows > 0) {
                                    $no = 1;
                                    while($row = $result->fetch_assoc()) { 
                                        // Logika sederhana untuk warna nilai (KKM = 75)
                                        $kelas_nilai = ($row['nilai'] < 75) ? 'nilai-merah' : 'nilai-hijau';
                                ?>
                                <tr class="text-center">
                                    <td><?= $no++; ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nis']); ?></span></td>
                                    <td class="text-start fw-medium"><?= htmlspecialchars($row['nama_siswa']); ?></td>
                                    <td><?= htmlspecialchars($row['kelas']); ?></td>
                                    <td><?= htmlspecialchars($row['mata_pelajaran']); ?></td>
                                    <td class="<?= $kelas_nilai; ?> fs-5"><?= htmlspecialchars($row['nilai']); ?></td>
                                    <td>
                                        <a href="edit_siswa.php?id=<?= $row['id_siswa']; ?>" class="btn btn-sm btn-warning shadow-sm me-1" title="Edit Data">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-danger shadow-sm btn-hapus" data-id="<?= $row['id_siswa']; ?>" data-nama="<?= htmlspecialchars($row['nama_siswa']); ?>" title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else { 
                                ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                        Data siswa tidak ditemukan.
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>

        </div>
    </div>
</div>

<!-- SweetAlert2 untuk Notifikasi Action (Nanti berguna saat selesai Edit/Hapus) -->
<?php if(isset($_SESSION['success'])): ?>
    <script>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= $_SESSION['success']; ?>', timer: 2000, showConfirmButton: false });
    </script>
<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <script>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: '<?= $_SESSION['error']; ?>' });
    </script>
<?php unset($_SESSION['error']); endif; ?>

<!-- Script untuk Interaksi Tombol Hapus (Dummy dulu sampai Tahap 6) -->
<script>
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const idSiswa = this.getAttribute('data-id');
            const namaSiswa = this.getAttribute('data-nama');
            
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Yakin ingin menghapus data nilai " + namaSiswa + "?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Nanti di Tahap 6 kita hubungkan ke file hapus_siswa.php
                    window.location.href = `hapus_siswa.php?id=${idSiswa}`;
                }
            })
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>