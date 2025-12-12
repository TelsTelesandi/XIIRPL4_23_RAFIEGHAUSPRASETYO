<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cek apakah ada parameter surat_id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID surat tidak valid";
    header("Location: layanan-surat.php");
    exit();
}

$surat_id = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

// Ambil data surat berdasarkan ID dan pastikan milik user yang login
$query_surat = "SELECT * FROM surat WHERE id = $surat_id AND user_id = $user_id";
$result_surat = mysqli_query($conn, $query_surat);

if (!$result_surat || mysqli_num_rows($result_surat) == 0) {
    $_SESSION['error'] = "Data surat tidak ditemukan";
    header("Location: layanan-surat.php");
    exit();
}

$surat = mysqli_fetch_assoc($result_surat);

// Pastikan status surat sudah selesai
if ($surat['status'] != 'selesai') {
    $_SESSION['error'] = "Lampiran hanya dapat dilihat untuk surat yang sudah selesai diproses";
    header("Location: layanan-surat.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lampiran Persyaratan - Desa Sumberjaya</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-nav .nav-link {
            color: #333 !important;
            font-weight: 500;
            padding: 0.8rem 1.2rem;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #007bff !important;
            transform: translateY(-2px);
        }

        .navbar-nav .nav-link.active {
            color: #007bff !important;
        }

        .attachment-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .attachment-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .btn-attachment {
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            width: 100%;
            position: relative;
            z-index: 10;
        }

        .btn-attachment:hover {
            transform: translateY(-2px);
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(45deg, #1a73e8, #34a853);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #1557b0, #2e7d32);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="../index.php">
                <i class="fas fa-landmark me-2"></i>Desa Sumberjaya</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profil.php">Profil Desa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="layanan-surat.php">Layanan Surat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pengaduan.php">Pengaduan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="berita.php">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="galeri.php">Galeri</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="container py-5" style="padding-top: 120px;">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5">
                    <h2 class="mb-3">
                        <i class="fas fa-paperclip text-primary me-2"></i>Lampiran Persyaratan
                    </h2>
                    <p class="text-muted">Dokumen persyaratan yang telah Anda ajukan untuk
                        <?php echo htmlspecialchars($surat['jenis_surat']); ?></p>
                    <div class="bg-light p-3 rounded">
                        <strong>Nomor Surat:</strong> <?php echo htmlspecialchars($surat['nomer_surat']); ?><br>
                        <strong>Tanggal Pengajuan:</strong>
                        <?php echo date('d/m/Y H:i', strtotime($surat['created_at'])); ?>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- KTP -->
                    <?php if (!empty($surat['ktp'])): ?>
                        <div class="col-md-6">
                            <div class="attachment-card card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-id-card fa-3x text-primary mb-3"></i>
                                    <h5 class="card-title">KTP</h5>
                                    <p class="card-text text-muted small">Kartu Tanda Penduduk</p>
                                    <a href="../uploads/persyaratan/<?php echo htmlspecialchars($surat['ktp'] ?? ''); ?>"
                                        target="_blank" class="btn btn-primary btn-attachment">
                                        <i class="fas fa-external-link-alt me-2"></i>Lihat KTP
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Kartu Keluarga -->
                    <?php if (!empty($surat['kk'])): ?>
                        <div class="col-md-6">
                            <div class="attachment-card card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                                    <h5 class="card-title">Kartu Keluarga</h5>
                                    <p class="card-text text-muted small">KK</p>
                                    <a href="../uploads/persyaratan/<?php echo htmlspecialchars($surat['kk'] ?? ''); ?>"
                                        target="_blank" class="btn btn-primary btn-attachment">
                                        <i class="fas fa-external-link-alt me-2"></i>Lihat KK
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Surat Pengantar RT/RW -->
                    <?php if (!empty($surat['surat_pengantar_rt'])): ?>
                        <div class="col-md-6">
                            <div class="attachment-card card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-file-signature fa-3x text-info mb-3"></i>
                                    <h5 class="card-title">Surat Pengantar</h5>
                                    <p class="card-text text-muted small">RT/RW</p>
                                    <a href="../uploads/persyaratan/<?php echo htmlspecialchars($surat['surat_pengantar_rt']); ?>"
                                        target="_blank" class="btn btn-primary btn-attachment">
                                        <i class="fas fa-external-link-alt me-2"></i>Lihat Surat Pengantar
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Dokumen Pendukung -->
                    <?php if (!empty($surat['dokumen_pendukung'])): ?>
                        <div class="col-md-6">
                            <div class="attachment-card card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-file-alt fa-3x text-warning mb-3"></i>
                                    <h5 class="card-title">Dokumen Tambahan</h5>
                                    <p class="card-text text-muted small">
                                        <?php
                                        switch ($surat['jenis_surat']) {
                                            case 'Surat Keterangan Tidak Mampu':
                                                echo 'Surat Pernyataan Tidak Mampu';
                                                break;
                                            case 'Surat Keterangan Usaha':
                                                echo 'Foto Usaha / Surat Kepemilikan';
                                                break;
                                            case 'Surat Keterangan Kematian':
                                                echo 'Surat Keterangan Rumah Sakit';
                                                break;
                                            default:
                                                echo 'Dokumen Pendukung';
                                        }
                                        ?>
                                    </p>
                                    <a href="../uploads/persyaratan/<?php echo htmlspecialchars($surat['dokumen_pendukung'] ?? ''); ?>"
                                        target="_blank" class="btn btn-primary btn-attachment">
                                        <i class="fas fa-external-link-alt me-2"></i>Lihat Dokumen
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (empty($surat['ktp']) && empty($surat['kk']) && empty($surat['surat_pengantar_rt']) && empty($surat['dokumen_pendukung'])): ?>
                    <div class="text-center mt-5">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle fa-2x mb-3"></i>
                            <h5>Tidak ada lampiran</h5>
                            <p class="mb-0">Belum ada dokumen persyaratan yang diupload untuk surat ini.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <a href="layanan-surat.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Riwayat Surat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-landmark me-2"></i>Desa Sumberjaya</h5>
                    <p class="text-muted">Website resmi Desa Sumberjaya yang menyediakan layanan informasi dan
                        administrasi online untuk meningkatkan pelayanan kepada masyarakat.</p>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-4">Link Cepat</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="profil.php" class="text-muted text-decoration-none">Profil Desa</a>
                        </li>
                        <li class="mb-2"><a href="berita.php" class="text-muted text-decoration-none">Berita</a></li>
                        <li class="mb-2"><a href="galeri.php" class="text-muted text-decoration-none">Galeri</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-4">Layanan</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="layanan-surat.php" class="text-muted text-decoration-none">Layanan
                                Surat</a></li>
                        <li class="mb-2"><a href="pengaduan.php" class="text-muted text-decoration-none">Pengaduan</a>
                        </li>
                        <li class="mb-2"><a href="register.php" class="text-muted text-decoration-none">Pendaftaran</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-4">Kontak Kami</h6>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                            Jl.Raya Sumberjaya No.72 Blok C.9, Sumberjaya, Kecamatan Tambun Selatan
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope me-2 text-primary"></i>
                            info@desasumber.id
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-2 text-primary"></i>
                            (021) 1234567
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center text-muted">
                <small>&copy; 2025 Desa Sumberjaya. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php include __DIR__ . '/../components/logout_modal.php'; ?>
</body>

</html>