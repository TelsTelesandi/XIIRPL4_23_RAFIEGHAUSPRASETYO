<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';

// Query untuk mengambil berita dengan pagination
$items_per_page = 6;
$current_page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($current_page - 1) * $items_per_page;
$page = $current_page; // Untuk kompatibilitas dengan kode lama

// Filter kategori dan pencarian
$where_clauses = array();

if (isset($_GET['kategori']) && !empty($_GET['kategori'])) {
    $kategori = mysqli_real_escape_string($conn, $_GET['kategori']);
    $where_clauses[] = "kategori = '$kategori'";
}

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where_clauses[] = "(judul LIKE '%$search%' OR isi LIKE '%$search%')";
}

$where_clause = empty($where_clauses) ? "" : "WHERE " . implode(" AND ", $where_clauses);

// Hitung total berita
$count_query = "SELECT COUNT(*) as total FROM berita $where_clause";
$count_result = mysqli_query($conn, $count_query);
$total_items = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_items / $items_per_page);

// Query untuk mengambil berita
$query = "SELECT * FROM berita $where_clause 
          ORDER BY created_at DESC LIMIT $start, $items_per_page";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error in query: " . mysqli_error($conn));
}

// Query untuk kategori unik
$kategori_query = "SELECT DISTINCT kategori FROM berita WHERE kategori IS NOT NULL";
$kategori_result = mysqli_query($conn, $kategori_query);
$categories = [];
while ($row = mysqli_fetch_assoc($kategori_result)) {
    if (!empty($row['kategori'])) {
        $categories[] = $row['kategori'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - Desa Sumberjaya</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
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

        .page-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding-top: 120px;
            padding-bottom: 60px;
        }

        .page-header h1 {
            font-weight: 700;
            background: linear-gradient(45deg, #1a73e8, #34a853);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .content-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: #2d3436;
        }

        .card-text {
            color: #636e72;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .kategori-badge {
            font-size: 0.8rem;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            background: rgba(0, 123, 255, 0.1);
            color: #007bff;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .kategori-badge:hover {
            background: #007bff;
            color: white;
        }

        .meta-info {
            font-size: 0.85rem;
            color: #a0a0a0;
        }

        .meta-info i {
            margin-right: 0.5rem;
        }

        .page-link {
            border: none;
            padding: 0.75rem 1rem;
            margin: 0 0.25rem;
            border-radius: 8px;
            color: #007bff;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background: #007bff;
            color: white;
            transform: translateY(-2px);
        }

        .page-item.active .page-link {
            background: #007bff;
            color: white;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.2);
        }

        .kategori-filter {
            padding: 1rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .search-box {
            padding: 1rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .search-box .form-control {
            border-radius: 25px;
            padding: 0.75rem 1.25rem;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .search-box .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.1);
            border-color: #007bff;
        }

        .search-box .btn {
            border-radius: 25px;
            padding: 0.75rem 2rem;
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

    <!-- Header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-4 mb-3">Berita Desa</h1>
                    <p class="lead text-muted">Informasi terkini seputar kegiatan dan perkembangan Desa Sumberjaya.</p>

                    <!-- Search Box -->
                    <div class="search-box">
                        <form action="" method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control me-2" placeholder="Cari berita..."
                                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            <?php if (isset($_GET['kategori'])): ?>
                                <input type="hidden" name="kategori"
                                    value="<?php echo htmlspecialchars($_GET['kategori']); ?>">
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="../assets/images/desa-hero.png" alt="Berita Desa" class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container py-5">
        <!-- Filter Kategori -->
        <?php if (!empty($categories)): ?>
            <div class="kategori-filter mb-4" data-aos="fade-up">
                <h5 class="mb-3">Filter Kategori:</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="berita.php<?php echo isset($_GET['search']) ? '?search=' . urlencode($_GET['search']) : ''; ?>"
                        class="kategori-badge text-decoration-none 
                   <?php echo !isset($_GET['kategori']) ? 'bg-primary text-white' : ''; ?>">
                        Semua
                    </a>
                    <?php foreach ($categories as $category): ?>
                        <a href="?kategori=<?php echo urlencode($category); ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>"
                            class="kategori-badge text-decoration-none
                   <?php echo (isset($_GET['kategori']) && $_GET['kategori'] == $category) ? 'bg-primary text-white' : ''; ?>">
                            <?php echo htmlspecialchars($category); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Daftar Berita -->
        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($berita = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up">
                        <div class="content-card card h-100">
                            <?php if ($berita['gambar']): ?>
                                <img src="../uploads/berita/<?php echo htmlspecialchars($berita['gambar']); ?>" class="card-img-top"
                                    alt="<?php echo htmlspecialchars($berita['judul']); ?>">
                            <?php else: ?>
                                <img src="../assets/images/desa-hero.png" class="card-img-top" alt="Default Image">
                            <?php endif; ?>
                            <div class="card-body">
                                <?php if ($berita['kategori']): ?>
                                    <a href="?kategori=<?php echo urlencode($berita['kategori']); ?>"
                                        class="kategori-badge text-decoration-none">
                                        <?php echo htmlspecialchars($berita['kategori']); ?>
                                    </a>
                                <?php endif; ?>
                                <h5 class="card-title mt-3">
                                    <a href="berita-detail.php?id=<?php echo $berita['id']; ?>"
                                        class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($berita['judul']); ?>
                                    </a>
                                </h5>
                                <p class="card-text">
                                    <?php
                                    $excerpt = strip_tags($berita['isi']);
                                    echo strlen($excerpt) > 150 ? htmlspecialchars(substr($excerpt, 0, 150)) . "..." : htmlspecialchars($excerpt);
                                    ?>
                                </p>
                                <div class="meta-info mt-3">
                                    <span class="me-3">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo date('d/m/Y', strtotime($berita['created_at'])); ?>
                                    </span>
                                </div>
                                <a href="berita-detail.php?id=<?php echo $berita['id']; ?>"
                                    class="btn btn-outline-primary mt-3">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5" data-aos="fade-up">
                    <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                    <p class="lead text-muted">
                        <?php if (isset($_GET['search'])): ?>
                            Tidak ada berita yang sesuai dengan pencarian Anda.
                        <?php else: ?>
                            Belum ada berita yang dipublikasikan.
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php if ($current_page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $current_page - 1; ?>
                                <?php echo isset($_GET['kategori']) ? '&kategori=' . urlencode($_GET['kategori']) : ''; ?>
                                <?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $current_page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>
                                <?php echo isset($_GET['kategori']) ? '&kategori=' . urlencode($_GET['kategori']) : ''; ?>
                                <?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($current_page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $current_page + 1; ?>
                                <?php echo isset($_GET['kategori']) ? '&kategori=' . urlencode($_GET['kategori']) : ''; ?>
                                <?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <!-- Footer -->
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
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <?php include __DIR__ . '/../components/logout_modal.php'; ?>
</body>

</html>