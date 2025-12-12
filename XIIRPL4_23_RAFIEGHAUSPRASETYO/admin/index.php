<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

// Ambil statistik untuk dashboard
$query_users = "SELECT COUNT(*) AS total FROM users WHERE role = 'user'";
$query_surat = "SELECT COUNT(*) as total FROM surat";
$query_berita = "SELECT COUNT(*) as total FROM berita";
$query_pengaduan = "SELECT COUNT(*) as total FROM pengaduan";

$result_users = mysqli_query($conn, $query_users);
$result_surat = mysqli_query($conn, $query_surat);
$result_berita = mysqli_query($conn, $query_berita);
$result_pengaduan = mysqli_query($conn, $query_pengaduan);

$total_users = mysqli_fetch_assoc($result_users)['total'];
$total_surat = mysqli_fetch_assoc($result_surat)['total'];
$total_berita = mysqli_fetch_assoc($result_berita)['total'];
$total_pengaduan = mysqli_fetch_assoc($result_pengaduan)['total'];

// Ambil 5 surat terbaru
$query_latest_surat = "SELECT s.*, u.nama_lengkap as nama FROM surat s 
                      JOIN users u ON s.user_id = u.id 
                      ORDER BY s.created_at DESC LIMIT 5";
$result_latest_surat = mysqli_query($conn, $query_latest_surat);

// Ambil 5 pengaduan terbaru
$query_latest_pengaduan = "SELECT p.*, u.nama_lengkap as nama, 
                          p.judul as subjek,
                          CASE 
                              WHEN LENGTH(p.isi) > 30 THEN CONCAT(LEFT(p.isi, 30), '...')
                              ELSE p.isi
                          END as deskripsi 
                          FROM pengaduan p 
                          JOIN users u ON p.user_id = u.id 
                          ORDER BY p.created_at DESC LIMIT 5";
$result_latest_pengaduan = mysqli_query($conn, $query_latest_pengaduan);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Desa Sumberjaya</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1a73e8;
            --secondary-color: #34a853;
            --sidebar-width: 250px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: linear-gradient(135deg, #1a73e8 0%, #34a853 100%);
            padding: 1rem;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .nav-link.active {
            color: white !important;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 4rem;
            opacity: 0.1;
            transform: rotate(-15deg);
        }

        .stat-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3436;
            margin: 0.5rem 0;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
        }

        .card-title {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3436;
        }

        .table {
            margin: 0;
        }

        .table th {
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .table td {
            vertical-align: middle;
            color: #2d3436;
            font-size: 0.9rem;
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 500;
        }

        .btn-action {
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .stat-card {
                margin-bottom: 1rem;
            }
        }

        .latest-items {
            max-height: 400px;
            overflow-y: auto;
        }

        .latest-items::-webkit-scrollbar {
            width: 6px;
        }

        .latest-items::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .latest-items::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .latest-items::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="index.php" class="sidebar-brand">
                <i class="fas fa-landmark me-2"></i>
                Admin Panel
            </a>
            <p class="text-white-50 mb-0">Desa Sumberjaya</p>
        </div>
        <ul class="nav flex-column mt-4">
            <li class="nav-item">
                <a class="nav-link active" href="index.php">
                    <i class="fas fa-chart-line"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="users.php">
                    <i class="fas fa-users"></i>
                    Manajemen User
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="surat.php">
                    <i class="fas fa-envelope"></i>
                    Layanan Surat
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="pengaduan.php">
                    <i class="fas fa-comments"></i>
                    Pengaduan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="berita.php">
                    <i class="fas fa-newspaper"></i>
                    Berita
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="galeri.php">
                    <i class="fas fa-images"></i>
                    Galeri
                </a>
            </li>
            <li class="nav-item mt-4">
                <a class="nav-link" href="../pages/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Toggle Sidebar Button (for mobile) -->
        <button class="btn btn-primary d-md-none mb-3" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <div class="mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <p class="text-muted">Selamat datang di panel admin Desa Sumberjaya</p>
        </div>

        <!-- Statistics -->
        <div class="row" data-aos="fade-up">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card" style="border-left: 4px solid var(--primary-color)">
                    <div class="stat-title">Total Users</div>
                    <div class="stat-value"><?php echo $total_users; ?></div>
                    <i class="fas fa-users stat-icon"></i>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card" style="border-left: 4px solid var(--secondary-color)">
                    <div class="stat-title">Layanan Surat</div>
                    <div class="stat-value"><?php echo $total_surat; ?></div>
                    <i class="fas fa-envelope stat-icon"></i>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card" style="border-left: 4px solid #4c6ef5">
                    <div class="stat-title">Total Berita</div>
                    <div class="stat-value"><?php echo $total_berita; ?></div>
                    <i class="fas fa-newspaper stat-icon"></i>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="stat-card" style="border-left: 4px solid #f59f00">
                    <div class="stat-title">Total Pengaduan</div>
                    <div class="stat-value"><?php echo $total_pengaduan; ?></div>
                    <i class="fas fa-comments stat-icon"></i>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <!-- Latest Letters -->
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="content-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="card-title">
                            <i class="fas fa-envelope me-2 text-primary"></i>
                            Permohonan Surat Terbaru
                        </h6>
                        <a href="surat.php" class="btn btn-sm btn-primary btn-action">Lihat Semua</a>
                    </div>
                    <div class="card-body latest-items p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Jenis Surat</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($surat = mysqli_fetch_assoc($result_latest_surat)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($surat['nama']); ?></td>
                                            <td><?php echo htmlspecialchars($surat['jenis_surat']); ?></td>
                                            <td>
                                                <?php
                                                $status_class = [
                                                    'pending' => 'warning',
                                                    'proses' => 'info',
                                                    'selesai' => 'success',
                                                    'ditolak' => 'danger'
                                                ];
                                                $status = strtolower($surat['status']);
                                                $class = $status_class[$status] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?php echo $class; ?>">
                                                    <?php echo htmlspecialchars($surat['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($surat['created_at'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Latest Complaints -->
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="content-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="card-title">
                            <i class="fas fa-comments me-2 text-primary"></i>
                            Pengaduan Terbaru
                        </h6>
                        <a href="pengaduan.php" class="btn btn-sm btn-primary btn-action">Lihat Semua</a>
                    </div>
                    <div class="card-body latest-items p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Subjek</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($pengaduan = mysqli_fetch_assoc($result_latest_pengaduan)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($pengaduan['nama']); ?></td>
                                            <td><?php echo htmlspecialchars($pengaduan['subjek']); ?></td>
                                            <td>
                                                <?php
                                                $status_class = [
                                                    'pending' => 'warning',
                                                    'proses' => 'info',
                                                    'selesai' => 'success',
                                                    'ditolak' => 'danger'
                                                ];
                                                $status = strtolower($pengaduan['status']);
                                                $class = $status_class[$status] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?php echo $class; ?>">
                                                    <?php echo htmlspecialchars($pengaduan['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($pengaduan['created_at'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out'
        });

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }
    </script>
</body>

</html>