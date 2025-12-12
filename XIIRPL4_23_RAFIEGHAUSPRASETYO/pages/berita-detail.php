<?php
session_start();
require_once '../config/database.php';

// Ambil ID berita dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Query untuk mengambil detail berita
$query = "SELECT * FROM berita WHERE id = $id";
$result = mysqli_query($conn, $query);
$berita = mysqli_fetch_assoc($result);

// Jika berita tidak ditemukan, redirect ke halaman berita
if (!$berita) {
    header("Location: berita.php");
    exit();
}

// Ambil berita terkait
$kategori = mysqli_real_escape_string($conn, $berita['kategori']);
$related_query = "SELECT * FROM berita WHERE kategori = '$kategori' AND id != $id ORDER BY created_at DESC LIMIT 3";
$related_result = mysqli_query($conn, $related_query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $berita['judul']; ?> - Desa Sumberjaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <!-- Font Awesome (needed for site icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../assets/css/style.css" rel="stylesheet">
    <!-- Share buttons -->
    <script type="text/javascript"
        src="https://platform-api.sharethis.com/js/sharethis.js#property=your-property-id&product=inline-share-buttons"
        async="async"></script>
    <style>
        /* Navbar styles copied from berita.php for consistent header */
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

        .news-hero .img-cover {
            width: 100%;
            height: 320px;
            object-fit: cover;
        }

        .news-meta {
            font-size: 0.95rem;
        }

        .news-article .content {
            line-height: 1.8;
            color: #333;
        }

        @media (max-width: 576px) {
            .news-hero .img-cover {
                height: 200px;
            }
        }

        /* Page spacing when navbar is not fixed */
        .page-content {
            padding-top: 30px;
        }

        @media (max-width: 992px) {
            .page-content {
                padding-top: 20px;
            }
        }

        @media (max-width: 576px) {
            .page-content {
                padding-top: 10px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar (copied from berita.php for consistency) - not fixed on this page to avoid overlap -->
    <nav class="navbar navbar-expand-lg">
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
                        <a class="nav-link" href="layanan-surat.php">Layanan Surat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pengaduan.php">Pengaduan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="berita.php">Berita</a>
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

    <!-- Content -->
    <div class="container py-5 page-content">
        <div class="row">
            <div class="col-lg-8">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="berita.php">Berita</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo $berita['judul']; ?></li>
                    </ol>
                </nav>

                <!-- Berita Detail -->
                <article class="news-article">
                    <div class="card mb-4 shadow-sm">
                        <?php if ($berita['gambar']): ?>
                            <div class="news-hero">
                                <img src="../uploads/berita/<?php echo $berita['gambar']; ?>" class="img-cover"
                                    alt="<?php echo $berita['judul']; ?>">
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h1 class="h3 fw-bold mb-2"><?php echo $berita['judul']; ?></h1>
                            <div class="d-flex flex-wrap align-items-center text-muted mb-3 small news-meta">
                                <div class="me-3 d-flex align-items-center"><i class="bi bi-calendar-event me-1"></i>
                                    <?php echo date('d M Y', strtotime($berita['created_at'])); ?>
                                </div>
                                <?php if ($berita['kategori']): ?>
                                    <div class="me-3 d-flex align-items-center"><i class="bi bi-tag me-1"></i>
                                        <?php echo htmlspecialchars($berita['kategori']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="content mb-3">
                                <?php echo nl2br(htmlspecialchars($berita['isi'])); ?>
                            </div>

                            <div class="mt-3">
                                <div class="sharethis-inline-share-buttons"></div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <!-- Berita Terkait -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Berita Terkait</h5>
                        <?php while ($related = mysqli_fetch_assoc($related_result)): ?>
                            <div class="d-flex mb-3">
                                <?php if ($related['gambar']): ?>
                                    <div class="flex-shrink-0 me-3" style="width:80px;">
                                        <img src="../uploads/berita/<?php echo $related['gambar']; ?>" class="img-fluid rounded"
                                            alt="<?php echo $related['judul']; ?>">
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h6 class="mb-1">
                                        <a href="berita-detail.php?id=<?php echo $related['id']; ?>"
                                            class="text-dark text-decoration-none">
                                            <?php echo $related['judul']; ?>
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        <?php echo date('d M Y', strtotime($related['created_at'])); ?>
                                    </small>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <!-- Kategori -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Kategori</h5>
                        <?php
                        $kategori_query = "SELECT kategori, COUNT(*) as total FROM berita GROUP BY kategori";
                        $kategori_result = mysqli_query($conn, $kategori_query);
                        ?>
                        <ul class="list-unstyled">
                            <?php while ($kat = mysqli_fetch_assoc($kategori_result)): ?>
                                <li class="mb-2">
                                    <a href="berita.php?kategori=<?php echo urlencode($kat['kategori']); ?>"
                                        class="text-decoration-none">
                                        <?php echo $kat['kategori']; ?>
                                        <span class="badge bg-secondary float-end"><?php echo $kat['total']; ?></span>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer (match homepage) -->
    <footer class="bg-light py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-landmark me-2"></i>Desa Sumberjaya</h5>
                    <p class="text-muted">Website resmi Desa Sumberjaya yang menyediakan layanan informasi dan
                        administrasi online untuk meningkatkan pelayanan kepada masyarakat.</p>
                    <div class="social-links mt-4">
                        <a href="#" class="me-3 text-primary"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="me-3 text-info"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="me-3 text-danger"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-success"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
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
</body>

</html>