<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

// Handle delete action
if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];

    // Get foto attachment before deleting (column name is 'foto')
    $query = "SELECT foto FROM pengaduan WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $pengaduan = mysqli_fetch_assoc($result);

    // Delete foto if exists
    if ($pengaduan && !empty($pengaduan['foto'])) {
        $file_path = "../uploads/pengaduan/" . $pengaduan['foto'];
        if (file_exists($file_path)) {
            @unlink($file_path);
        }
    }

    // Delete from database
    $query = "DELETE FROM pengaduan WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Data pengaduan berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus data pengaduan!";
    }

    header("Location: pengaduan.php");
    exit();
}

// Handle status update
if (isset($_POST['update_status'])) {
    $id = (int) $_POST['pengaduan_id'];
    $status = $_POST['status'];
    $tanggapan = $_POST['tanggapan'];

    $query = "UPDATE pengaduan SET status = ?, tanggapan = ?, updated_at = NOW() WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssi", $status, $tanggapan, $id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Tanggapan pengaduan berhasil disimpan!";
    } else {
        $_SESSION['error'] = "Gagal menyimpan tanggapan pengaduan!";
    }

    header("Location: pengaduan.php");
    exit();
}

// Pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Filter
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build where clause
$where = [];
if ($status_filter) {
    $where[] = "p.status = '$status_filter'";
}
if ($search) {
    $where[] = "(u.nama_lengkap LIKE '%$search%' OR p.judul LIKE '%$search%' OR p.isi LIKE '%$search%')";
}
$where_clause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Get total records for pagination
$total_query = "SELECT COUNT(*) as total 
                FROM pengaduan p 
                LEFT JOIN users u ON p.user_id = u.id 
                $where_clause";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $per_page);

// Get pengaduan with user information
$query = "SELECT p.*, u.nama_lengkap as nama_pengirim
          FROM pengaduan p
          LEFT JOIN users u ON p.user_id = u.id
          $where_clause
          ORDER BY p.created_at DESC
          LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $per_page, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengaduan - Admin Panel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        :root {
            --primary-color: #1a73e8;
            --secondary-color: #34a853;
            --sidebar-width: 250px;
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
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .statistics-cards .col-md-3 {
            padding: 0.75rem;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(to right, rgba(26, 115, 232, 0.1), rgba(52, 168, 83, 0.1));
        }

        .table thead th {
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            color: #1a73e8;
            padding: 1.2rem 1rem;
            white-space: nowrap;
        }

        .table tbody td {
            border-color: #f8f9fa;
            padding: 1.2rem 1rem;
            vertical-align: middle;
            font-size: 0.9rem;
            color: #333;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(26, 115, 232, 0.05);
        }

        .badge {
            padding: 0.5rem 1rem;
            font-weight: 500;
            border-radius: 30px;
        }
    </style>
</head>

<body>
    <div class="wrapper position-relative">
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
                    <a class="nav-link" href="index.php">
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
                    <a class="nav-link active" href="pengaduan.php">
                        <i class="fas fa-comment"></i>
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
                    <a class="nav-link text-warning" href="../pages/logout.php">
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

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 mb-1">
                            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Pengaduan</li>
                        </ol>
                    </nav>
                    <h1 class="h3 mb-0">Manajemen Pengaduan</h1>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row statistics-cards">
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2 text-muted">Total Pengaduan</h6>
                                    <?php
                                    $total_query = "SELECT COUNT(*) as count FROM pengaduan";
                                    $total_result = mysqli_query($conn, $total_query);
                                    $total = mysqli_fetch_assoc($total_result)['count'];
                                    ?>
                                    <h2 class="card-title mb-0"><?= $total ?></h2>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-3 rounded">
                                    <i class="fas fa-comments fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2 text-muted">Menunggu</h6>
                                    <?php
                                    $pending_query = "SELECT COUNT(*) as count FROM pengaduan WHERE status = 'pending'";
                                    $pending_result = mysqli_query($conn, $pending_query);
                                    $pending = mysqli_fetch_assoc($pending_result)['count'];
                                    ?>
                                    <h2 class="card-title mb-0"><?= $pending ?></h2>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-3 rounded">
                                    <i class="fas fa-clock fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2 text-muted">Diproses</h6>
                                    <?php
                                    $process_query = "SELECT COUNT(*) as count FROM pengaduan WHERE status = 'proses'";
                                    $process_result = mysqli_query($conn, $process_query);
                                    $process = mysqli_fetch_assoc($process_result)['count'];
                                    ?>
                                    <h2 class="card-title mb-0"><?= $process ?></h2>
                                </div>
                                <div class="bg-info bg-opacity-10 p-3 rounded">
                                    <i class="fas fa-spinner fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-2 text-muted">Selesai</h6>
                                    <?php
                                    $completed_query = "SELECT COUNT(*) as count FROM pengaduan WHERE status = 'selesai'";
                                    $completed_result = mysqli_query($conn, $completed_query);
                                    $completed = mysqli_fetch_assoc($completed_result)['count'];
                                    ?>
                                    <h2 class="card-title mb-0"><?= $completed ?></h2>
                                </div>
                                <div class="bg-success bg-opacity-10 p-3 rounded">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter Card -->
            <div class="card search-card" data-aos="fade-up">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 ps-0"
                                    placeholder="Cari berdasarkan nama pengadu, judul, atau isi pengaduan..."
                                    name="search"
                                    value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="status" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="pending" <?= isset($_GET['status']) && $_GET['status'] == 'pending' ? 'selected' : '' ?>>Menunggu</option>
                                <option value="proses" <?= isset($_GET['status']) && $_GET['status'] == 'proses' ? 'selected' : '' ?>>Sedang Diproses</option>
                                <option value="selesai" <?= isset($_GET['status']) && $_GET['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Cari
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- SweetAlert2 notifications (replace bootstrap alerts) -->
            <?php if (isset($_SESSION['success'])): ?>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: <?= json_encode($_SESSION['success']) ?>,
                            showConfirmButton: false,
                            timer: 2000
                        });
                    });
                </script>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: <?= json_encode($_SESSION['error']) ?>,
                            showConfirmButton: true
                        });
                    });
                </script>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">No</th>
                                <th class="border-0">Nama Pengadu</th>
                                <th class="border-0">Judul Pengaduan</th>
                                <th class="border-0">Isi Pengaduan</th>
                                <th class="border-0">Lampiran</th>
                                <th class="border-0">Status</th>
                                <th class="border-0">Tanggal</th>
                                <th class="border-0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = $offset + 1;
                            // buffer for modal HTML to render after the table (prevents z-index/backdrop issues)
                            $modals = '';
                            while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama_pengirim']) ?></td>
                                    <td><?= htmlspecialchars($row['judul']) ?></td>
                                    <td><?= htmlspecialchars(substr($row['isi'], 0, 100)) ?>...</td>
                                    <td>
                                        <?php if (isset($row['foto']) && $row['foto']): ?>
                                            <a href="../uploads/pengaduan/<?= htmlspecialchars($row['foto']) ?>"
                                                target="_blank">
                                                <i class="fas fa-file"></i> Lihat Lampiran
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <span class="badge text-dark badge-<?= $row['status'] == 'pending' ? 'warning' :
                                            ($row['status'] == 'proses' ? 'info' :
                                                ($row['status'] == 'selesai' ? 'success' : 'secondary')) ?>">
                                            <?php
                                            switch ($row['status']) {
                                                case 'pending':
                                                    echo 'Menunggu';
                                                    break;
                                                case 'proses':
                                                    echo 'Sedang Diproses';
                                                    break;
                                                case 'selesai':
                                                    echo 'Selesai';
                                                    break;
                                                default:
                                                    echo ucfirst($row['status']);
                                            }
                                            ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                data-bs-target="#updateModal<?= $row['id'] ?>" title="Tanggapi Pengaduan"
                                                <?php echo $row['status'] === 'selesai' ? 'disabled' : ''; ?>>
                                                <i class="fas fa-comment-dots"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#detailModal<?= $row['id'] ?>" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <!-- Hapus: ubah menjadi button yang memicu SweetAlert2 -->
                                            <form action="" method="POST" class="d-inline delete-form">
                                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                                <button type="button" class="btn btn-sm btn-danger btn-delete"
                                                    title="Hapus Pengaduan" data-id="<?= $row['id'] ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                                <?php ob_start(); ?>
                                <!-- Detail Modal -->
                                <div class="modal fade" id="detailModal<?= $row['id'] ?>" tabindex="-1" role="dialog"
                                    aria-labelledby="detailModalLabel<?= $row['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="detailModalLabel<?= $row['id'] ?>">Detail
                                                    Pengaduan</h5>
                                                <button type="button" class="close" data-bs-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p><strong>Nama Pengadu:</strong><br>
                                                            <?= htmlspecialchars($row['nama_pengirim']) ?></p>
                                                        <p><strong>Tanggal Pengaduan:</strong><br>
                                                            <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></p>
                                                        <p><strong>Status:</strong><br>
                                                            <span
                                                                class="badge text-dark badge-<?= $row['status'] == 'pending' ? 'warning' :
                                                                    ($row['status'] == 'proses' ? 'info' :
                                                                        ($row['status'] == 'selesai' ? 'success' : 'secondary')) ?>">
                                                                <?php
                                                                switch ($row['status']) {
                                                                    case 'pending':
                                                                        echo 'Menunggu';
                                                                        break;
                                                                    case 'proses':
                                                                        echo 'Sedang Diproses';
                                                                        break;
                                                                    case 'selesai':
                                                                        echo 'Selesai';
                                                                        break;
                                                                    default:
                                                                        echo ucfirst($row['status']);
                                                                }
                                                                ?>
                                                            </span>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Judul Pengaduan:</strong><br>
                                                            <?= htmlspecialchars($row['judul']) ?></p>
                                                        <p><strong>Lampiran:</strong><br>
                                                            <?php if (isset($row['foto']) && $row['foto']): ?>
                                                                <a href="../uploads/pengaduan/<?= htmlspecialchars($row['foto']) ?>"
                                                                    target="_blank" class="btn btn-sm btn-outline-primary">
                                                                    <i class="fas fa-file"></i> Lihat Lampiran
                                                                </a>
                                                            <?php else: ?>
                                                                <span class="text-muted">Tidak ada lampiran</span>
                                                            <?php endif; ?>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <p><strong>Isi Pengaduan:</strong><br>
                                                            <?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                                                    </div>
                                                    <?php if ($row['tanggapan']): ?>
                                                        <div class="col-md-12">
                                                            <p><strong>Tanggapan Admin:</strong><br>
                                                                <?= nl2br(htmlspecialchars($row['tanggapan'] ?? '')) ?></p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Update Modal -->
                                <div class="modal fade" id="updateModal<?= $row['id'] ?>" tabindex="-1" role="dialog"
                                    aria-labelledby="updateModalLabel<?= $row['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                        <div class="modal-content border-0">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title" id="updateModalLabel<?= $row['id'] ?>">
                                                    <i class="fas fa-comment-dots mr-2"></i>
                                                    Tanggapi Pengaduan
                                                </h5>
                                                <button type="button" class="close text-white" data-bs-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="" method="POST">
                                                <div class="modal-body p-4">
                                                    <input type="hidden" name="pengaduan_id" value="<?= $row['id'] ?>">
                                                    <div class="alert alert-info mb-4">
                                                        <h6 class="alert-heading mb-2"><i
                                                                class="fas fa-info-circle me-2"></i>Detail Pengaduan</h6>
                                                        <strong><?= htmlspecialchars($row['judul']) ?></strong></h6>
                                                        <small class="text-muted">Diajukan oleh
                                                            <?= htmlspecialchars($row['nama_pengirim']) ?> pada
                                                            <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></small>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">Status Pengaduan</label>
                                                        <select name="status" class="form-control custom-select" required>
                                                            <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Menunggu</option>
                                                            <option value="proses" <?= $row['status'] == 'proses' ? 'selected' : '' ?>>Sedang Diproses</option>
                                                            <option value="selesai" <?= $row['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">Tanggapan Admin</label>
                                                        <textarea name="tanggapan" class="form-control" rows="4"
                                                            placeholder="Masukkan tanggapan untuk pengaduan ini..."
                                                            style="resize: none;"><?= htmlspecialchars($row['tanggapan'] ?? '') ?></textarea>
                                                        <small class="text-muted">
                                                            Berikan tanggapan yang jelas dan solusi untuk pengaduan ini
                                                        </small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="fas fa-times mr-1"></i> Tutup
                                                    </button>
                                                    <button type="submit" name="update_status" class="btn btn-primary">
                                                        <i class="fas fa-paper-plane mr-1"></i> Kirim Tanggapan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php $modals .= ob_get_clean(); ?>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?page=<?= $page - 1 ?>&status=<?= $status_filter ?>&search=<?= urlencode($search) ?>">Previous</a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link"
                                        href="?page=<?= $i ?>&status=<?= $status_filter ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?page=<?= $page + 1 ?>&status=<?= $status_filter ?>&search=<?= urlencode($search) ?>">Next</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
        </main>
    </div>
    </div>

    <?php
    // Render buffered modals (ensures modal markup is outside table and near end of body)
    if (!empty($modals)) {
        echo $modals;
    }
    ?>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // After DOM is loaded
        document.addEventListener('DOMContentLoaded', function () {
            // Handle sidebar
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                    mainContent.classList.toggle('full-width');
                });
            }

            // Initialize Bootstrap tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Handle chained modals: when a button has data-chain-close and data-chain-target
            document.querySelectorAll('[data-chain-close][data-chain-target]').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    const closeSelector = this.getAttribute('data-chain-close');
                    const targetSelector = this.getAttribute('data-chain-target');

                    const closeModalEl = document.querySelector(closeSelector);
                    const targetModalEl = document.querySelector(targetSelector);

                    if (closeModalEl && targetModalEl) {
                        // hide the source modal then show the target when hidden
                        const bsClose = bootstrap.Modal.getInstance(closeModalEl) || new bootstrap.Modal(closeModalEl);
                        closeModalEl.addEventListener('hidden.bs.modal', function handler() {
                            // cleanup any leftover backdrops
                            const backdrops = document.querySelectorAll('.modal-backdrop');
                            backdrops.forEach(b => b.remove());
                            const bsTarget = new bootstrap.Modal(targetModalEl);
                            bsTarget.show();
                            closeModalEl.removeEventListener('hidden.bs.modal', handler);
                        });
                        bsClose.hide();
                    }
                });
            });

            // Handle mobile sidebar
            if (window.innerWidth <= 768) {
                document.addEventListener('click', function (event) {
                    if (sidebar && !sidebar.contains(event.target) && sidebarToggle && !sidebarToggle.contains(event.target)) {
                        sidebar.classList.remove('show');
                        mainContent.classList.add('full-width');
                    }
                });
            }

            // SweetAlert2 delete confirmation
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function () {
                    const id = this.getAttribute('data-id');
                    // find the closest form to this button
                    const form = this.closest('form');

                    Swal.fire({
                        title: "Yakin ingin menghapus?",
                        text: "Data pengaduan akan dihapus permanen!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Ya, hapus",
                        cancelButtonText: "Batal"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // submit the found form
                            if (form) {
                                form.submit();
                            } else {
                                // fallback: create and submit a form
                                const fallbackForm = document.createElement('form');
                                fallbackForm.method = 'POST';
                                fallbackForm.action = '';
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'delete_id';
                                input.value = id;
                                fallbackForm.appendChild(input);
                                document.body.appendChild(fallbackForm);
                                fallbackForm.submit();
                            }
                        }
                    });
                });
            });

        });
    </script>
</body>

</html>