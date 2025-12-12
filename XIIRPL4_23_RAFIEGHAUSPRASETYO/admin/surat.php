<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

// Handle PDF Report Generation
if (isset($_GET['action']) && $_GET['action'] === 'generate_report') {
    // Include TCPDF library
    require_once '../vendor/tecnickcom/tcpdf/tcpdf.php';

    // Create new PDF document
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // Set document information
    $pdf->SetCreator('Desa Sumberjaya');
    $pdf->SetAuthor('Admin Desa Sumberjaya');
    $pdf->SetTitle('Laporan Rekapitulasi Pengajuan Surat');
    $pdf->SetSubject('Laporan Surat Desa Sumberjaya');

    // Remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Set smaller margins to fit more content on one page
    $pdf->SetMargins(10, 10, 10);

    // Set auto page breaks with smaller margin
    $pdf->SetAutoPageBreak(TRUE, 10);

    // Set font
    $pdf->SetFont('helvetica', '', 10);

    // Add a page
    $pdf->AddPage();

    // Get current date
    $current_date = date('d F Y');

    // Letterhead HTML
    $letterhead = '
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 15%; text-align: center; vertical-align: middle;">
                <img src="../assets/images/desa-logo.png" style="width: 60px; height: auto;" alt="Logo Desa">
            </td>
            <td style="width: 70%; text-align: center; vertical-align: middle;">
                <div style="font-size: 14pt; font-weight: bold;">PEMERINTAH KABUPATEN BEKASI </div>
                <div style="font-size: 16pt; font-weight: bold; margin: 5px 0;">KECAMATAN TAMBUN SELATAN </div>
                <div style="font-size: 18pt; font-weight: bold; margin: 5px 0;">DESA SUMBERJAYA</div>
                <div style="font-size: 10pt;">Jl.Raya Sumberjaya No.72 Blok C.9 Kode Pos 17510</div>
                <div style="font-size: 10pt;">Email: desasumberjaya@email.com | Telp: (021) 12345678</div>
            </td>
            <td style="width: 15%; text-align: center; vertical-align: middle;">
                <!-- Space for additional logo if needed -->
            </td>
        </tr>
    </table>
    <hr style="border: 1px solid #000; margin: 10px 0;">
    ';

    // Title
    $title = '
    <div style="text-align: center; margin: 20px 0;">
        <h2 style="margin: 0; font-size: 14pt;">LAPORAN REKAPITULASI PENGAJUAN SURAT</h2>
        <p style="margin: 5px 0; font-size: 11pt;">Desa Sumberjaya</p>
        <p style="margin: 5px 0; font-size: 10pt;">Tanggal Cetak: ' . $current_date . '</p>
    </div>
    ';

    // Get statistics data
    $stats_query = "SELECT status, COUNT(*) as count FROM surat GROUP BY status";
    $stats_result = mysqli_query($conn, $stats_query);
    $status_counts = [
        'total' => 0,
        'pending' => 0,
        'selesai' => 0,
        'ditolak' => 0
    ];

    while ($stat = mysqli_fetch_assoc($stats_result)) {
        $status_counts[$stat['status']] = $stat['count'];
        $status_counts['total'] += $stat['count'];
    }

    // Get detailed data for all surat
    $detail_query = "
        SELECT s.*, u.nama_lengkap as nama
        FROM surat s
        JOIN users u ON s.user_id = u.id
        ORDER BY s.created_at DESC
    ";
    $detail_result = mysqli_query($conn, $detail_query);

    $total_surat = mysqli_num_rows($detail_result);

    // Summary table
    $summary_table = '
    <div style="margin: 20px 0;">
        <h3 style="font-size: 12pt; margin-bottom: 10px; text-align: center;">RINGKASAN KESELURUHAN</h3>
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Status</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Total Pengajuan</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">' . $status_counts['total'] . '</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Pending</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">' . $status_counts['pending'] . '</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Selesai</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">' . $status_counts['selesai'] . '</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">Ditolak</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">' . $status_counts['ditolak'] . '</td>
                </tr>
            </tbody>
        </table>
    </div>
    ';

    // Detailed breakdown table
    $detail_table = '
    <div style="margin: 20px 0;">
        <h3 style="font-size: 12pt; margin-bottom: 10px; text-align: center;">REKAPITULASI PERMOHONAN PEMBUATAN SURAT</h3>
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Nama</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Jenis Surat</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Keperluan</th>
                    <th style="border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold;">Status</th>
                </tr>
            </thead>
            <tbody>
    ';

    $no = 1;
    while ($row = mysqli_fetch_assoc($detail_result)) {
        $status_class = [
            'pending' => 'warning',
            'selesai' => 'success',
            'ditolak' => 'danger'
        ];
        $status = strtolower($row['status']);
        $class = $status_class[$status] ?? 'secondary';

        $detail_table .= '
                <tr>
                    <td style="border: 1px solid #000; padding: 8px;">' . htmlspecialchars($row['nama']) . '</td>
                    <td style="border: 1px solid #000; padding: 8px;">' . htmlspecialchars($row['jenis_surat']) . '</td>
                    <td style="border: 1px solid #000; padding: 8px;">' . htmlspecialchars($row['keperluan']) . '</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">
                        ' . ucfirst($row['status']) . '
                    </td>
                </tr>
        ';
        $no++;
    }

    $detail_table .= '
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="3" style="border: 1px solid #000; padding: 8px; text-align: center;">JUMLAH KESELURUHAN SURAT YANG DIBUAT</td>
                    <td style="border: 1px solid #000; padding: 8px; text-align: center;">' . $total_surat . '</td>
                </tr>
            </tbody>
        </table>
    </div>
    ';

    // Signature section
    $signature = '
    <table style="width: 100%; margin: 40px 0;">
        <tr>
            <td style="width: 70%;"></td>
            <td style="width: 30%; text-align: center;">
                <p style="margin: 0; font-size: 10pt;">Mengetahui,</p>
                <p style="margin: 5px 0; font-size: 11pt; font-weight: bold;">Kepala Desa Sumberjaya</p>
                <br><br>
                <p style="margin: 0; font-size: 11pt; font-weight: bold; text-decoration: underline;">Ike Rahmawati</p>
            </td>
        </tr>
    </table>
    ';

    // Combine all content
    $html = $letterhead . $title . $summary_table . $detail_table . $signature;

    // Print HTML content
    $pdf->writeHTML($html, true, false, true, false, '');

    // Output PDF
    $filename = 'laporan_surat_' . date('Y-m-d_H-i-s') . '.pdf';
    $pdf->Output($filename, 'D');
    exit();
}

// Handle status update
if (isset($_POST['surat_id']) && isset($_POST['status'])) {
    $surat_id = (int)$_POST['surat_id'];
    $status = $_POST['status'];
    // Use trimmed raw POST value; prepared statements will handle escaping.
    $alasan_penolakan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';

    // If admin sets status to 'ditolak', require a non-empty alasan_penolakan
    if ($status === 'ditolak' && $alasan_penolakan === '') {
        $_SESSION['error'] = "Harap isi alasan penolakan sebelum menyimpan.";
        header("Location: surat.php");
        exit();
    }
    
    $file_surat_selesai = null;
    
    // Handle file upload for completed document
    if ($status === 'selesai' && isset($_FILES['file_surat_selesai']) && $_FILES['file_surat_selesai']['error'] === 0) {
        $allowed = ['pdf', 'docx', 'doc'];
        $filename = $_FILES['file_surat_selesai']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($filetype, $allowed)) {
            $new_filename = uniqid() . '_surat.' . $filetype;
            $upload_path = "../uploads/surat/selesai/" . $new_filename;
            
            if (move_uploaded_file($_FILES['file_surat_selesai']['tmp_name'], $upload_path)) {
                $file_surat_selesai = $new_filename;
            } else {
                $_SESSION['error'] = "Gagal mengupload file surat!";
                header("Location: surat.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "Format file tidak diizinkan! Hanya PDF dan DOCX yang diperbolehkan.";
            header("Location: surat.php");
            exit();
        }
    }

    // If status is 'selesai' and admin did not upload a file, try to auto-generate
    // a .docx from a template using PhpWord TemplateProcessor (if available).
    if ($status === 'selesai' && !$file_surat_selesai) {
        // Try to load Composer autoloader if present
        $autoloadPath = __DIR__ . '/../vendor/autoload.php';
        if (file_exists($autoloadPath)) {
            require_once $autoloadPath;
        }

        // fetch surat data to populate template first
        $q = "SELECT * FROM surat WHERE id = ? LIMIT 1";
        $st = mysqli_prepare($conn, $q);
        mysqli_stmt_bind_param($st, 'i', $surat_id);
        mysqli_stmt_execute($st);
        $res = mysqli_stmt_get_result($st);
        $suratRow = mysqli_fetch_assoc($res);

        // Support multiple templates mapped by jenis_surat.
        $templateMap = [
            'Surat Keterangan Kematian' => 'template_surat_kematian.docx',
            'Surat Keterangan Usaha' => 'template_surat_sku.docx',
            'Surat Keterangan Tidak Mampu' => 'template_surat_sktm.docx',
            'Surat Keterangan Domisili' => 'template_surat_domisili.docx'
        ];

        $chosenTemplate = ($suratRow['jenis_surat'] ?? '') ? ($templateMap[$suratRow['jenis_surat']] ?? 'surat_template.docx') : 'surat_template.docx';
        $templatePath = __DIR__ . '/../templates/' . $chosenTemplate;

        // Only attempt generation if TemplateProcessor is available and template exists
        if (class_exists('\PhpOffice\\PhpWord\\TemplateProcessor') && file_exists($templatePath) && $suratRow) {
            try {
                $tpl = new \PhpOffice\PhpWord\TemplateProcessor($templatePath);

                // Mapping placeholders -> column names (adjust placeholder names in your template)
                $map = [
                    'NAMA_PEMOHON' => $suratRow['nama_pemohon'] ?? $suratRow['nama'] ?? '',
                    'NIK' => $suratRow['nik_pemohon'] ?? $suratRow['nik'] ?? '',
                    'NOMER_SURAT' => isset($suratRow['nomer_surat']) ? $suratRow['nomer_surat'] . ' / ' . date('m', strtotime($suratRow['created_at'])) . ' / ' . date('Y', strtotime($suratRow['created_at'])) : '',
                    'JENIS_SURAT' => $suratRow['jenis_surat'] ?? '',
                    'KEPERLUAN' => $suratRow['keperluan'] ?? '',
                    'TEMPAT_LAHIR' => $suratRow['tempat_lahir'] ?? '',
                    'TANGGAL_LAHIR' => isset($suratRow['tanggal_lahir']) ? date('d/m/Y', strtotime($suratRow['tanggal_lahir'])) : '',
                    'ALAMAT' => $suratRow['alamat'] ?? '',
                    // Common additional fields — map defensively to possible column names
                    'AGAMA' => $suratRow['agama'] ?? $suratRow['agama_pemohon'] ?? '',
                    'PEKERJAAN' => $suratRow['pekerjaan'] ?? $suratRow['pekerjaan_pemohon'] ?? '',
                    'JENIS_KELAMIN' => $suratRow['jenis_kelamin'] ?? $suratRow['jk'] ?? '',
                    // Prefer explicit tanggal_surat if present, otherwise use created_at
                    'TANGGAL_SURAT' => isset($suratRow['tanggal_surat']) ? date('d/m/Y', strtotime($suratRow['tanggal_surat'])) : (isset($suratRow['created_at']) ? date('d/m/Y', strtotime($suratRow['created_at'])) : date('d/m/Y')),
                    'TANGGAL_PENGAJUAN' => isset($suratRow['created_at']) ? date('d/m/Y', strtotime($suratRow['created_at'])) : date('d/m/Y'),
                    // Business information fields (for Surat Keterangan Usaha)
                    'NAMA_USAHA' => $suratRow['nama_usaha'] ?? '',
                    'JENIS_USAHA' => $suratRow['jenis_usaha'] ?? '',
                    'ALAMAT_USAHA' => $suratRow['alamat_usaha'] ?? '',
                    // Death information fields (for Surat Keterangan Kematian)
                    'TANGGAL_KEMATIAN' => isset($suratRow['tanggal_kematian']) && !empty($suratRow['tanggal_kematian']) ? date('d/m/Y', strtotime($suratRow['tanggal_kematian'])) : '',
                    'SEBAB_KEMATIAN' => $suratRow['sebab_kematian'] ?? '',
                    'TEMPAT_KEMATIAN' => $suratRow['tempat_kematian'] ?? '',
                ];

                foreach ($map as $placeholder => $value) {
                    // TemplateProcessor placeholders are like ${NAMA_PEMOHON}
                    $tpl->setValue($placeholder, $value);
                }

                // Ensure upload dir exists
                $genDir = __DIR__ . '/../uploads/surat/selesai/';
                if (!file_exists($genDir)) mkdir($genDir, 0777, true);

                $genFilename = $surat_id . '_' . uniqid() . '_surat.docx';
                $genPath = $genDir . $genFilename;
                $tpl->saveAs($genPath);

                // save just filename to DB column
                $file_surat_selesai = $genFilename;
            } catch (Exception $e) {
                // if generation fails, record error but continue to DB update (no file)
                $_SESSION['error'] = 'Gagal menghasilkan dokumen dari template: ' . $e->getMessage();
            }
        } else {
            // Provide helpful message if autoloader or library/template missing
            if (!class_exists('\PhpOffice\\PhpWord\\TemplateProcessor')) {
                // don't break workflow; just notify admin to install library
                $_SESSION['error'] = 'Untuk menghasilkan surat otomatis, install paket phpoffice/phpword via Composer dan sediakan file template di /templates/surat_template.docx';
            } elseif (!file_exists($templatePath)) {
                $_SESSION['error'] = 'Template surat tidak ditemukan di /templates/surat_template.docx';
            }
        }
    }
    
    // Update database
    if ($file_surat_selesai) {
        $query = "UPDATE surat SET status = ?, alasan_penolakan = ?, file_surat_selesai = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        if (!$stmt) {
            $_SESSION['error'] = 'DB prepare error: ' . mysqli_error($conn);
            header("Location: surat.php");
            exit();
        }
        mysqli_stmt_bind_param($stmt, "sssi", $status, $alasan_penolakan, $file_surat_selesai, $surat_id);
    } else {
        $query = "UPDATE surat SET status = ?, alasan_penolakan = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        if (!$stmt) {
            $_SESSION['error'] = 'DB prepare error: ' . mysqli_error($conn);
            header("Location: surat.php");
            exit();
        }
        mysqli_stmt_bind_param($stmt, "ssi", $status, $alasan_penolakan, $surat_id);
    }

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Status surat berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui status surat: " . mysqli_stmt_error($stmt);
    }
    
    header("Location: surat.php");
    exit();
}

// Handle delete action
if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    
    // Get file attachments before deleting
    // DB columns use names like 'ktp', 'kk', 'surat_pengantar_rt', and 'file_surat_selesai'
    $query = "SELECT ktp, kk, surat_pengantar_rt, file_surat_selesai FROM surat WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $surat = mysqli_fetch_assoc($result);

    // Delete files if exist
    if ($surat) {
        if (!empty($surat['ktp'])) {
            $file_path = "../uploads/surat/persyaratan/" . $surat['ktp'];
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
        }
        if (!empty($surat['kk'])) {
            $file_path = "../uploads/surat/persyaratan/" . $surat['kk'];
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
        }
        if (!empty($surat['surat_pengantar_rt'])) {
            $file_path = "../uploads/surat/persyaratan/" . $surat['surat_pengantar_rt'];
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
        }
        if (!empty($surat['file_surat_selesai'])) {
            $file_path = "../uploads/surat/selesai/" . $surat['file_surat_selesai'];
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
        }
    }
    
    // Delete from database
    $query = "DELETE FROM surat WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Permohonan surat berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus permohonan surat!";
    }
    
    header("Location: surat.php");
    exit();
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Filter
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build where clause
$where = [];
if ($status_filter) {
    $where[] = "s.status = '$status_filter'";
}
if ($search) {
    $where[] = "(u.nama_lengkap LIKE '%$search%' OR s.jenis_surat LIKE '%$search%' OR s.keperluan LIKE '%$search%')";
}
$where_clause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Get total records for pagination
$total_query = "SELECT COUNT(*) as count 
                FROM surat s 
                JOIN users u ON s.user_id = u.id 
                $where_clause";
$total_result = mysqli_query($conn, $total_query);
$total_records = mysqli_fetch_assoc($total_result)['count'];
$total_pages = ceil($total_records / $per_page);

// Get surat with pagination
$query = "SELECT s.*, u.nama_lengkap as nama, u.nik 
          FROM surat s 
          JOIN users u ON s.user_id = u.id 
          $where_clause 
          ORDER BY s.created_at DESC 
          LIMIT $offset, $per_page";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Surat - Admin Desa Sumberjaya</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        body {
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
            border-bottom: 1px solid rgba(255,255,255,0.1);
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
            color: rgba(255,255,255,0.8) !important;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            color: white !important;
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }

        .nav-link.active {
            color: white !important;
            background: rgba(255,255,255,0.2);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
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

        #sidebarToggle {
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1050;
            display: none;
            border: none;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 4px;
            padding: 0.5rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            cursor: pointer;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .search-card {
            background-color: white;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .table-card {
            margin-bottom: 1.5rem;
        }

        .statistics-cards {
            margin-bottom: 1.5rem;
        }

        .statistics-cards .card {
            margin-bottom: 0;
        }

        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background-color: #f8f9fa;
        }

        .table thead th {
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            color: #6c757d;
            padding: 1rem;
        }

        .table tbody td {
            border-color: #f8f9fa;
            padding: 1rem;
            vertical-align: middle;
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 500;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin: 0 2px;
        }

        .modal-open {
            overflow: hidden;
            padding-right: 0 !important;
        }
        
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 9999 !important;
            display: none;
            width: 100%;
            height: 100%;
            overflow-x: hidden;
            overflow-y: auto;
            outline: 0;
        }

        /* Default: hide any backdrop that is not visible to avoid artifacts on page load */
        .modal-backdrop {
            z-index: 9998 !important;
            background-color: rgba(0, 0, 0, 0.5);
            pointer-events: none !important;
            opacity: 0 !important;
            display: none !important;
            visibility: hidden !important;
        }
        
        .modal-backdrop.show {
            opacity: 1 !important;
            pointer-events: auto !important;
            z-index: 9998 !important;
            display: block !important;
            visibility: visible !important;
        }

        /* Extra safeguard: forcibly hide any backdrop that is not the "show" state
           (sometimes Bootstrap leaves a backdrop without .show on reload) */
        .modal-backdrop:not(.show) {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }

        .modal.show {
            z-index: 9999 !important;
        }

        /* Make dialogs large but not overly wide; responsive rules make them narrower
           on smaller screens, and capped on large screens for readability */
        .modal-dialog {
            position: relative;
            width: 80% !important; /* default for desktop, narrower */
            max-width: 900px !important; /* cap reduced for readability */
            margin: 1.75rem auto;
            pointer-events: auto;
        }

        @media (max-width: 1200px) {
            .modal-dialog { width: 85% !important; }
        }

        @media (max-width: 768px) {
            .modal-dialog { width: 95% !important; }
        }

        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out;
            transform: translateY(-50px);
        }

        .modal.show .modal-dialog {
            transform: translateY(0);
        }

        .modal-lg {
            width: 85% !important;
            max-width: 900px !important;
        }

        /* modal-xl is Bootstrap default for .modal-xl (around 1140px) */
        .modal-xl {
            width: 98% !important;
            max-width: 1300px !important;
        }

        @media (max-width: 768px) {
            .modal-xl { width: 99% !important; }
        }

        .modal-content {
            position: relative;
            display: flex;
            flex-direction: column;
            width: 100%;
            max-height: 90vh;
            pointer-events: auto;
            background-color: #fff;
            background-clip: padding-box;
            border: 0;
            border-radius: 15px;
            outline: 0;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        @media (min-width: 576px) {
            .modal-dialog-scrollable {
                max-height: calc(100% - 3.5rem);
            }
        }

        .modal-header {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            background-color: #fff;
        }
        
        .modal-body {
            position: relative;
            flex: 1 1 auto;
            padding: 1rem;
            overflow-y: auto;
            max-height: calc(90vh - 120px);
        }
        
        .modal-footer {
            display: flex;
            flex-wrap: wrap;
            flex-shrink: 0;
            align-items: center;
            justify-content: flex-end;
            padding: 0.75rem;
            border-top: 1px solid #dee2e6;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            background-color: #fff;
        }

        .btn-close {
            position: relative;
            z-index: 2;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            border: none;
            margin: 0 3px;
            border-radius: 5px;
            color: #6c757d;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            color: white;
        }

        @media (max-width: 768px) {
            #sidebarToggle {
                display: block;
            }
            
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

            .main-content.full-width {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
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
                <a class="nav-link" href="users.php">
                    <i class="fas fa-users"></i>
                    Manajemen User
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="surat.php">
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
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-2 mb-3">
                    <div>
                        <h1 class="h2 mb-0">Manajemen Layanan Surat</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                <li class="breadcrumb-item active">Layanan Surat</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="surat.php?action=generate_report" class="btn btn-success">
                            <i class="fas fa-file-pdf me-2"></i>Generate Laporan PDF
                        </a>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row statistics-cards">
                    <?php
                    // Get statistics
                    $status_counts = [
                        'total' => $total_records,
                        'pending' => 0,
                        'selesai' => 0,
                        'ditolak' => 0
                    ];

                    $stats_query = "SELECT status, COUNT(*) as count FROM surat GROUP BY status";
                    $stats_result = mysqli_query($conn, $stats_query);
                    while ($stat = mysqli_fetch_assoc($stats_result)) {
                        $status_counts[$stat['status']] = $stat['count'];
                    }
                    ?>
                    <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-subtitle mb-2 text-muted">Total Surat</h6>
                                        <h2 class="card-title mb-0"><?php echo $status_counts['total']; ?></h2>
                                    </div>
                                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                                        <i class="fas fa-envelope-open fa-2x text-primary"></i>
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
                                        <h6 class="card-subtitle mb-2 text-muted">Pending</h6>
                                        <h2 class="card-title mb-0"><?php echo $status_counts['pending']; ?></h2>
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
                                        <h6 class="card-subtitle mb-2 text-muted">Selesai</h6>
                                        <h2 class="card-title mb-0"><?php echo $status_counts['selesai']; ?></h2>
                                    </div>
                                    <div class="bg-success bg-opacity-10 p-3 rounded">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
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
                                        <h6 class="card-subtitle mb-2 text-muted">Ditolak</h6>
                                        <h2 class="card-title mb-0"><?php echo $status_counts['ditolak']; ?></h2>
                                    </div>
                                    <div class="bg-danger bg-opacity-10 p-3 rounded">
                                        <i class="fas fa-times-circle fa-2x text-danger"></i>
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

                <!-- Search & Filter Card -->
                <div class="card search-card" data-aos="fade-up">
                    <div class="card-body">
                        <form class="row g-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-start-0 ps-0" 
                                           placeholder="Cari berdasarkan nama, jenis surat, atau keperluan..." 
                                           name="search" 
                                           value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select" name="status" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="selesai" <?php echo $status_filter === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                    <option value="ditolak" <?php echo $status_filter === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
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

                <!-- Surat Table -->
                <div class="card table-card" data-aos="fade-up">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Pemohon</th>
                                        <th style="width: 15%;">NIK</th>
                                        <th style="width: 15%;">Jenis Surat</th>
                                        <th style="width: 20%;">Keperluan</th>
                                        <th style="width: 10%;">Status</th>
                                        <th style="width: 10%;">Tanggal</th>
                                        <th class="text-center" style="width: 10%;">Aksi</th>
                                    </tr>
                                </thead>
                        <tbody>
                            <?php 
                            $no = $offset + 1;
                            // Buffer for modal HTML so modals are rendered outside the table (prevents z-index/backdrop issues)
                            $modals = '';
                            while ($row = mysqli_fetch_assoc($result)):
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo htmlspecialchars($row['nik']); ?></td>
                                <td><?php echo htmlspecialchars($row['jenis_surat']); ?></td>
                                <td><?php echo htmlspecialchars($row['keperluan']); ?></td>
                                <td>
                                    <?php 
                                    $status_class = [
                                        'pending' => 'warning',
                                        'selesai' => 'success',
                                        'ditolak' => 'danger'
                                    ];
                                    $status = strtolower($row['status']);
                                    $class = $status_class[$status] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $class; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" 
                                                class="btn btn-action btn-info"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailModal<?php echo $row['id']; ?>"
                                                title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-action btn-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#updateModal<?php echo $row['id']; ?>"
                                                title="Update Status"
                                                <?php echo ($row['status'] === 'selesai' || $row['status'] === 'ditolak') ? 'disabled' : ''; ?>>
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-action btn-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal<?php echo $row['id']; ?>"
                                                title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>

                                    <?php ob_start(); ?>
                                    <!-- Detail Modal -->
                                    <div class="modal fade" id="detailModal<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="detailModalLabel<?php echo $row['id']; ?>">Detail Permohonan Surat</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <table class="table table-borderless">
                                                        <tr>
                                                            <td width="200">Nama Pemohon</td>
                                                            <td>: <?php echo htmlspecialchars($row['nama']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>NIK</td>
                                                            <td>: <?php echo htmlspecialchars($row['nik']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Jenis Surat</td>
                                                            <td>: <?php echo htmlspecialchars($row['jenis_surat']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Keperluan</td>
                                                            <td>: <?php echo htmlspecialchars($row['keperluan']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Surat Pengantar</td>
                                                            <td>: 
                                                                <?php if ($row['surat_pengantar_rt']): ?>
                                                                    <a href="../uploads/persyaratan/<?php echo $row['surat_pengantar_rt']; ?>" target="_blank">
                                                                        Lihat File
                                                                    </a>
                                                                <?php else: ?>
                                                                    Tidak ada file
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>File KTP</td>
                                                            <td>: 
                                                                <?php if ($row['ktp']): ?>
                                                                    <a href="../uploads/persyaratan/<?php echo $row['ktp']; ?>" target="_blank">
                                                                        Lihat File
                                                                    </a>
                                                                <?php else: ?>
                                                                    Tidak ada file
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>File KK</td>
                                                            <td>: 
                                                                <?php if ($row['kk']): ?>
                                                                    <a href="../uploads/persyaratan/<?php echo $row['kk']; ?>" target="_blank">
                                                                        Lihat File
                                                                    </a>
                                                                <?php else: ?>
                                                                    Tidak ada file
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Status</td>
                                                            <td>: 
                                                                <span class="badge bg-<?php echo $class; ?>">
                                                                    <?php echo ucfirst($row['status']); ?>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Tanggal Pengajuan</td>
                                                            <td>: <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Update Status Modal -->
                                    <div class="modal fade" id="updateModal<?php echo $row['id']; ?>" 
                                         tabindex="-1" 
                                         aria-labelledby="updateModalLabel<?php echo $row['id']; ?>" 
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Update Status Surat</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="surat.php" method="POST" enctype="multipart/form-data">
                                                    <input type="hidden" name="surat_id" value="<?php echo $row['id']; ?>">
                                                    <div class="modal-body">
                                                        <!-- Lampiran yang Diupload -->
                                                        <div class="mb-4">
                                                            <h6 class="mb-3">Lampiran yang Diupload</h6>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="card bg-light">
                                                                        <div class="card-body">
                                                                            <h6 class="card-title">KTP</h6>
                                                                            <?php if ($row['ktp']): ?>
                                                                                <a href="../uploads/persyaratan/<?php echo $row['ktp']; ?>" 
                                                                                   class="btn btn-sm btn-primary" target="_blank">
                                                                                    <i class="fas fa-file-alt me-1"></i> Lihat KTP
                                                                                </a>
                                                                            <?php else: ?>
                                                                                <p class="text-muted mb-0">Tidak ada file</p>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="card bg-light">
                                                                        <div class="card-body">
                                                                            <h6 class="card-title">Kartu Keluarga</h6>
                                                                            <?php if ($row['kk']): ?>
                                                                                <a href="../uploads/persyaratan/<?php echo $row['kk']; ?>" 
                                                                                   class="btn btn-sm btn-primary" target="_blank">
                                                                                    <i class="fas fa-file-alt me-1"></i> Lihat KK
                                                                                </a>
                                                                            <?php else: ?>
                                                                                <p class="text-muted mb-0">Tidak ada file</p>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="card bg-light">
                                                                        <div class="card-body">
                                                                            <h6 class="card-title">Surat Pengantar</h6>
                                                                            <?php if ($row['surat_pengantar_rt']): ?>
                                                                                <a href="../uploads/persyaratan/<?php echo $row['surat_pengantar_rt']; ?>" 
                                                                                   class="btn btn-sm btn-primary" target="_blank">
                                                                                    <i class="fas fa-file-alt me-1"></i> Lihat Surat
                                                                                </a>
                                                                            <?php else: ?>
                                                                                <p class="text-muted mb-0">Tidak ada file</p>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="mb-4">
                                                            <div class="d-flex align-items-center mb-2">
                                                                <label for="status" class="form-label mb-0 me-2">Status</label>
                                                                <span class="badge <?php
                                                                    echo match($row['status']) {
                                                                        'pending' => 'bg-warning',
                                                                        'selesai' => 'bg-success',
                                                                        'ditolak' => 'bg-danger',
                                                                        default => 'bg-secondary'
                                                                    };
                                                                ?>">Status Saat Ini: <?php echo ucfirst($row['status']); ?></span>
                                                            </div>
                                                            <select class="form-select" name="status" id="statusSelect<?php echo $row['id']; ?>" 
                                                                    onchange="toggleFields(<?php echo $row['id']; ?>)" required
                                                                    <?php echo ($row['status'] === 'selesai' || $row['status'] === 'ditolak') ? 'disabled' : ''; ?>>
                                                                <option value="selesai" <?php echo $row['status'] === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                                                <option value="ditolak" <?php echo $row['status'] === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                                            </select>
                                                            <?php if ($row['status'] === 'selesai' || $row['status'] === 'ditolak'): ?>
                                                                <div class="alert alert-info mt-2 mb-0">
                                                                    <i class="fas fa-lock me-1"></i>
                                                                    Status sudah final dan tidak dapat diubah.
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="form-text">
                                                                    <i class="fas fa-info-circle me-1"></i>
                                                                    Pilih status baru untuk surat ini
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>



                                                        <!-- Rejection Reason - Only for Ditolak -->
                                                        <div class="mb-3" id="keteranganGroup<?php echo $row['id']; ?>" style="display: none;">
                                                            <label for="keterangan" class="form-label">
                                                                Alasan Penolakan
                                                                <span class="text-danger" id="requiredMark<?php echo $row['id']; ?>">*</span>
                                                            </label>
                                                            <textarea class="form-control" name="keterangan" rows="3"
                                                                id="keteranganText<?php echo $row['id']; ?>"><?php echo isset($row['alasan_penolakan']) ? htmlspecialchars($row['alasan_penolakan']) : ''; ?></textarea>
                                                            <div class="form-text mt-2" id="keteranganHelp<?php echo $row['id']; ?>">
                                                                Harap berikan alasan penolakan surat.
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            <i class="fas fa-times me-1"></i> Batal
                                                        </button>
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="fas fa-save me-1"></i> Update Status
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteModalLabel<?php echo $row['id']; ?>">Konfirmasi Hapus</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="mb-0">Apakah Anda yakin ingin menghapus permohonan surat ini?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <form action="surat.php" method="POST">
                                                        <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            <i class="fas fa-times me-1"></i> Batal
                                                        </button>
                                                        <button type="submit" class="btn btn-danger">
                                                            <i class="fas fa-trash-alt me-1"></i> Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php $modals .= ob_get_clean(); ?>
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
                            <a class="page-link" href="?page=<?php echo $page-1; ?>&status=<?php echo urlencode($status_filter); ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                        </li>
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo urlencode($status_filter); ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page+1; ?>&status=<?php echo urlencode($status_filter); ?>&search=<?php echo urlencode($search); ?>">Next</a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <?php
    // Render buffered modals as direct children of <body> so Bootstrap sizing/backdrop works correctly
    if (!empty($modals)) {
        echo $modals;
    }
    ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true
    });

    // Function to toggle fields based on status
    function toggleFields(id) {
        const status = document.getElementById('statusSelect' + id).value;
        const keteranganGroup = document.getElementById('keteranganGroup' + id);
        const keteranganText = document.getElementById('keteranganText' + id);
        const fileUploadGroup = document.getElementById('fileUploadGroup' + id);
        const requiredMark = document.getElementById('requiredMark' + id);
        
        // Only show keterangan if status is "ditolak"
        if (status === 'ditolak') {
            keteranganGroup.style.display = 'block';
            keteranganText.setAttribute('required', 'required');
            // Hide file upload when ditolak
            fileUploadGroup.style.display = 'none';
        } else {
            keteranganGroup.style.display = 'none';
            keteranganText.removeAttribute('required');
            // Show file upload for other statuses
            fileUploadGroup.style.display = 'block';
        }
    }

    // After DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Aggressive backdrop cleanup - remove ALL backdrops immediately on page load
        function cleanupBackdrops() {
            document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }
        
        cleanupBackdrops();
        
        // Handle status updates for update modals when shown
        const bsModals = document.querySelectorAll('.modal');
        bsModals.forEach(modalEl => {
            // Ensure we remove any stray backdrops right before showing a new modal
            modalEl.addEventListener('show.bs.modal', function() {
                cleanupBackdrops();
            });
            if (modalEl.id.startsWith('updateModal')) {
                modalEl.addEventListener('shown.bs.modal', function() {
                    const id = this.id.replace('updateModal', '');
                    toggleFields(id);
                });
            }
            
            // Enhanced cleanup when modal is hidden or closing
            modalEl.addEventListener('hidden.bs.modal', function() {
                setTimeout(cleanupBackdrops, 50);
            });
            
            // Also cleanup on hide event (before it's actually hidden)
            modalEl.addEventListener('hide.bs.modal', function() {
                setTimeout(cleanupBackdrops, 10);
            });
        });

        // Close modal when clicking backdrop or modal overlay itself
        // - Clicking the backdrop should hide any open modal
        // - Clicking the modal background (outside modal-content) should hide that modal
        $(document).on('click', '.modal-backdrop, .modal', function(e) {
            if (e.target !== this) return; // only if clicked on the element itself

            // If backdrop is clicked: hide all visible modals
            if (this.classList.contains('modal-backdrop')) {
                document.querySelectorAll('.modal.show').forEach(function(modalEl) {
                    const bsInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    if (bsInstance) bsInstance.hide();
                });
                // Remove stray backdrops immediately as a safeguard
                cleanupBackdrops();
                return;
            }

            // If modal area (outside .modal-content) is clicked: hide that modal
            if (this.classList.contains('modal')) {
                const bsInstance = bootstrap.Modal.getInstance(this) || new bootstrap.Modal(this);
                if (bsInstance) bsInstance.hide();
            }
        });

        // Periodic cleanup every 100ms to catch stuck backdrops
        setInterval(function() {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            if (backdrops.length > 0 && !document.querySelector('.modal.show')) {
                cleanupBackdrops();
            }
        }, 100);

        // MutationObserver to watch for new backdrops added by Bootstrap and remove them
        // unless they belong to a currently shown modal (defensive guard for race conditions)
        const mo = new MutationObserver(mutations => {
            mutations.forEach(m => {
                m.addedNodes.forEach(node => {
                    if (!(node instanceof Element)) return;
                    if (node.classList.contains('modal-backdrop')) {
                        // If it's not a proper show backdrop or no modal is open, remove it
                        const isShow = node.classList.contains('show');
                        const anyShown = !!document.querySelector('.modal.show');
                        if (!isShow || !anyShown) {
                            node.remove();
                        }
                    }
                });
            });
        });

        mo.observe(document.body, { childList: true, subtree: true });

        // Handle sidebar
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.querySelector('.main-content');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('show');
                mainContent.classList.toggle('full-width');
            });
        }

        // Handle mobile sidebar
        if (window.innerWidth <= 768) {
            document.addEventListener('click', function(event) {
                if (sidebar && !sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                    mainContent.classList.add('full-width');
                }
            });
        }
    });
</script>
</body>
</html>