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

    // Get image filename before deleting
    $query = "SELECT gambar FROM berita WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $berita = mysqli_fetch_assoc($result);

    // Delete file if exists
    if ($berita && $berita['gambar']) {
        $file_path = "../uploads/berita/" . $berita['gambar'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // Delete from database
    $query = "DELETE FROM berita WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Berita berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus berita!";
    }

    header("Location: berita.php");
    exit();
}

// Pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where = '';
if ($search) {
    $where = "WHERE judul LIKE '%$search%' OR kategori LIKE '%$search%'";
}

// Get total records for pagination
$total_query = "SELECT COUNT(*) as count FROM berita $where";
$total_result = mysqli_query($conn, $total_query);
$total_records = mysqli_fetch_assoc($total_result)['count'];
$total_pages = ceil($total_records / $per_page);

// Get berita with pagination
$query = "SELECT * FROM berita $where ORDER BY created_at DESC LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Berita - Admin Panel</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            padding: 1rem;
            white-space: nowrap;
        }

        .table tbody td {
            border-color: #f8f9fa;
            padding: 1rem;
            vertical-align: middle;
            font-size: 0.875rem;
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

        .btn-add {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 500;
        }

        .thumbnail-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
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
                        <a class="nav-link" href="pengaduan.php">
                            <i class="fas fa-comment"></i>
                            Pengaduan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="berita.php">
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent p-0 mb-1">
                                <li class="breadcrumb-item"><a href="index.php"
                                        class="text-decoration-none">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Berita</li>
                            </ol>
                        </nav>
                        <h1 class="h3 mb-0">Manajemen Berita</h1>
                    </div>
                    <a href="berita-form.php" class="btn btn-primary btn-add">
                        <i class="fas fa-plus mr-2"></i>Tambah Berita
                    </a>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body d-flex align-items-center p-4">
                                <div class="mr-3 bg-primary text-white p-3 rounded">
                                    <i class="fas fa-newspaper fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase mb-1 small">Total Berita</h6>
                                    <?php
                                    $total_query = "SELECT COUNT(*) as count FROM berita";
                                    $total_result = mysqli_query($conn, $total_query);
                                    $total = mysqli_fetch_assoc($total_result)['count'];
                                    ?>
                                    <h2 class="mb-0"><?= $total ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body d-flex align-items-center p-4">
                                <div class="mr-3 bg-success text-white p-3 rounded">
                                    <i class="fas fa-calendar-alt fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase mb-1 small">Berita Bulan Ini</h6>
                                    <?php
                                    $month_query = "SELECT COUNT(*) as count FROM berita WHERE MONTH(created_at) = MONTH(CURRENT_DATE())";
                                    $month_result = mysqli_query($conn, $month_query);
                                    $month = mysqli_fetch_assoc($month_result)['count'];
                                    ?>
                                    <h2 class="mb-0"><?= $month ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body d-flex align-items-center p-4">
                                <div class="mr-3 bg-info text-white p-3 rounded">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase mb-1 small">Berita Hari Ini</h6>
                                    <?php
                                    $today_query = "SELECT COUNT(*) as count FROM berita WHERE DATE(created_at) = CURDATE()";
                                    $today_result = mysqli_query($conn, $today_query);
                                    $today = mysqli_fetch_assoc($today_result)['count'];
                                    ?>
                                    <h2 class="mb-0"><?= $today ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                <?php endif; ?>

                <!-- Search Box -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <form method="GET" class="row align-items-center">
                            <div class="col-md-10">
                                <div class="input-group shadow-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0">
                                            <i class="fas fa-search text-primary"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control border-left-0" id="search" name="search"
                                        placeholder="Cari berdasarkan judul atau kategori berita..."
                                        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block">
                                    Cari
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Berita Table -->
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0">No</th>
                                    <th class="border-0">Gambar</th>
                                    <th class="border-0">Judul</th>
                                    <th class="border-0">Kategori</th>
                                    <th class="border-0">Tanggal</th>
                                    <th class="border-0">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = $offset + 1;
                                while ($row = mysqli_fetch_assoc($result)):
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <?php if (isset($row['gambar']) && $row['gambar']): ?>
                                                <img src="../uploads/berita/<?= htmlspecialchars($row['gambar']) ?>"
                                                    alt="Thumbnail" class="thumbnail-preview">
                                            <?php else: ?>
                                                <span class="text-muted">No image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['judul']); ?></td>
                                        <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="../pages/berita-detail.php?id=<?php echo $row['id']; ?>"
                                                    class="btn btn-info" target="_blank" title="Lihat">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="berita-form.php?id=<?php echo $row['id']; ?>"
                                                    class="btn btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="berita.php" method="POST" style="display: inline;"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita \'<?php echo htmlspecialchars($row['judul']); ?>\'?')">
                                                    <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" class="btn btn-danger" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                    <a class="page-link"
                                        href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                                </li>
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                        <a class="page-link"
                                            href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                    <a class="page-link"
                                        href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>