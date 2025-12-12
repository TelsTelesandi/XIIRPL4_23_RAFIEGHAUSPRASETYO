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

    // Jangan izinkan menghapus diri sendiri
    if ($id == $_SESSION['user_id']) {
        $_SESSION['error'] = "Anda tidak dapat menghapus akun Anda sendiri!";
    } else {
        // Cek apakah ada data terkait di tabel lain yang menggunakan user_id (untuk menghindari error FK)
        $relatedTables = ['pengaduan', 'surat', 'berita'];
        $hasRelated = false;
        foreach ($relatedTables as $tbl) {
            // Only check tables that actually have a 'user_id' column to avoid SQL errors
            $colCheck = mysqli_query($conn, "SHOW COLUMNS FROM `$tbl` LIKE 'user_id'");
            if ($colCheck && mysqli_num_rows($colCheck) > 0) {
                $chkQuery = "SELECT COUNT(*) as cnt FROM `$tbl` WHERE user_id = ?";
                if ($stmtChk = mysqli_prepare($conn, $chkQuery)) {
                    mysqli_stmt_bind_param($stmtChk, "i", $id);
                    mysqli_stmt_execute($stmtChk);
                    mysqli_stmt_bind_result($stmtChk, $cnt);
                    mysqli_stmt_fetch($stmtChk);
                    mysqli_stmt_close($stmtChk);
                    if (!empty($cnt) && $cnt > 0) {
                        $hasRelated = true;
                        break;
                    }
                }
            }
            // if 'user_id' column doesn't exist in this table, skip checking it
        }

        if ($hasRelated) {
            $_SESSION['error'] = "Tidak dapat menghapus user karena terdapat data terkait (surat/pengaduan/berita). Hapus atau pindahkan data terkait terlebih dahulu.";
        } else {
            $query = "DELETE FROM users WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success'] = "User berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus user!";
            }
        }
    }

    header("Location: users.php");
    exit();
}

// Handle status change
if (isset($_POST['user_id']) && isset($_POST['status'])) {
    $user_id = (int) $_POST['user_id'];
    $status = $_POST['status'] === 'active' ? 'active' : 'inactive';

    $query = "UPDATE users SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $status, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Status user berhasil diubah!";
    } else {
        $_SESSION['error'] = "Gagal mengubah status user!";
    }

    header("Location: users.php");
    exit();
}

// Pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where = "WHERE role != 'admin'"; // Selalu filter user non-admin
if ($search) {
    $where .= " AND (nama_lengkap LIKE '%$search%' OR email LIKE '%$search%' OR nik LIKE '%$search%')";
}

// Get total records for pagination
$total_query = "SELECT COUNT(*) as count FROM users $where";
$total_result = mysqli_query($conn, $total_query);
$total_records = mysqli_fetch_assoc($total_result)['count'];
$total_pages = ceil($total_records / $per_page);

// Get users with pagination
$query = "SELECT * FROM users $where ORDER BY created_at DESC LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Admin Desa Sumberjaya</title>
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
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-left: var(--sidebar-width);
            transition: padding-left 0.3s ease;
        }

        @media (max-width: 768px) {
            body {
                padding-left: 0;
            }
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
            flex: 1;
            width: 100%;
            padding: 1.5rem;
            margin-left: 0;
            transition: all 0.3s ease;
        }

        .statistics-cards {
            margin-bottom: 1.5rem;
        }

        .statistics-cards .card {
            margin-bottom: 0;
        }

        .search-card {
            background-color: white;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .table-card {
            margin-bottom: 1.5rem;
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .stats-card {
            border-radius: 15px;
            border-left: 5px solid #3498db;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .table thead {
            background-color: #2c3e50;
            color: white;
        }

        .pagination .page-link {
            color: #2c3e50;
            border: none;
            margin: 0 3px;
            border-radius: 5px;
        }

        .pagination .page-item.active .page-link {
            background-color: #3498db;
            color: white;
        }

        .btn-action {
            border-radius: 8px;
            padding: 5px 10px;
            margin: 0 2px;
        }

        .search-card {
            background-color: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
        }

        /* Fix untuk modal backdrop */
        .modal.fade {
            z-index: 1050 !important;
        }

        .modal-backdrop {
            z-index: 1040 !important;
        }

        /* Pastikan modal dialog bisa diklik */
        .modal-dialog {
            pointer-events: auto !important;
        }

        .modal-content {
            pointer-events: auto !important;
        }

        .btn {
            pointer-events: auto !important;
        }
    </style>
</head>

<body>
    <!-- Sidebar Toggle Button -->
    <button id="sidebarToggle" class="d-md-none">
        <i class="fas fa-bars"></i>
    </button>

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
                <a class="nav-link active" href="users.php">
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
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-2 mb-4">
            <div>
                <h1 class="h2 mb-0">Manajemen User</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Manajemen User</li>
                    </ol>
                </nav>
            </div>
            <a href="user-form.php" class="btn btn-primary" data-aos="fade-left">
                <i class="fas fa-user-plus"></i> Tambah User
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="row statistics-cards">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">Total User</h6>
                                <h2 class="card-title mb-0"><?php echo $total_records; ?></h2>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">User Aktif</h6>
                                <?php
                                $active_query = "SELECT COUNT(*) as count FROM users WHERE status = 'active' AND role != 'admin'";
                                $active_result = mysqli_query($conn, $active_query);
                                $active_count = mysqli_fetch_assoc($active_result)['count'];
                                ?>
                                <h2 class="card-title mb-0"><?php echo $active_count; ?></h2>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-user-check fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">User Baru Bulan Ini</h6>
                                <?php
                                $month_query = "SELECT COUNT(*) as count FROM users WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND role != 'admin'";
                                $month_result = mysqli_query($conn, $month_query);
                                $month_count = mysqli_fetch_assoc($month_result)['count'];
                                ?>
                                <h2 class="card-title mb-0"><?php echo $month_count; ?></h2>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-user-plus fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
                <?php
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                <?php
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Search Form -->
        <div class="card search-card" data-aos="fade-up">
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0"
                                placeholder="Cari berdasarkan nama, email, atau NIK..." name="search"
                                value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100" type="submit">
                            <i class="fas fa-search me-1"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users Table -->
        <div class="card" data-aos="fade-up">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">No</th>
                                <th style="width: 20%;">Nama</th>
                                <th style="width: 20%;">Email</th>
                                <th style="width: 15%;">NIK</th>
                                <th style="width: 10%;">Role</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 10%;">Terdaftar</th>
                                <th class="text-center" style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = $offset + 1;
                            while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nik']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $row['role'] === 'admin' ? 'danger' : 'info'; ?>">
                                            <?php echo ucfirst($row['role']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                            <form action="users.php" method="POST" class="d-inline">
                                                <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                                <?php
                                                $current_status = isset($row['status']) ? $row['status'] : 'active';
                                                $new_status = $current_status === 'active' ? 'inactive' : 'active';
                                                $btn_class = $current_status === 'active' ? 'success' : 'warning';
                                                ?>
                                                <input type="hidden" name="status" value="<?php echo $new_status; ?>">
                                                <button type="submit" class="btn btn-sm btn-<?php echo $btn_class; ?>">
                                                    <?php echo ucfirst($current_status); ?>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="user-form.php?id=<?php echo $row['id']; ?>"
                                                class="btn btn-sm btn-action btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                                <button type="button" class="btn btn-sm btn-action btn-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal<?php echo $row['id']; ?>" title="Hapus">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Delete Modal -->
                                        <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                            <div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Apakah Anda yakin ingin menghapus user
                                                            "<?php echo htmlspecialchars($row['nama_lengkap']); ?>"?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <form action="users.php" method="POST">
                                                                <input type="hidden" name="delete_id"
                                                                    value="<?php echo $row['id']; ?>">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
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
            </div>
    </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Sidebar toggle functionality
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('show');
            document.querySelector('.main-content').classList.toggle('full-width');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function (event) {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');

            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                    document.querySelector('.main-content').classList.add('full-width');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('show');
                document.querySelector('.main-content').classList.remove('full-width');
            }
        });

        // Fix untuk membersihkan modal backdrop yang tertinggal
        document.addEventListener('hidden.bs.modal', function (e) {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(backdrop => backdrop.remove());
            // Pastikan body tidak overflow:hidden
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        });

        // Pastikan modal bisa dibuka dan ditutup dengan benar
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('show.bs.modal', function () {
                // Move modal element to body to avoid being clipped by parent stacking contexts
                if (modal.parentElement !== document.body) {
                    document.body.appendChild(modal);
                }
                // Ensure modal is above sidebar and page content
                modal.style.zIndex = 1060;
                document.body.style.overflow = 'hidden';
            });
        });
    </script>
</body>

</html>