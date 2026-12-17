<?php
include("config.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header('location:login.php');
    exit;
}

$id = $_SESSION['id'] ?? '';
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';

// Filter kategori gender (default: Perempuan untuk locker_wanita.php)
$filter_gender = $_GET['gender'] ?? 'Perempuan';
if (!in_array($filter_gender, ['Laki-laki', 'Perempuan', 'Semua'])) {
    $filter_gender = 'Perempuan';
}

// Search functionality
$search = $_GET['search'] ?? '';
$search_where = '';
if (!empty($search)) {
    $search = mysqli_real_escape_string($db, $search);
    $search_where = " AND (e.nama LIKE '%$search%' OR e.npk_emp LIKE '%$search%' OR e.seksi LIKE '%$search%' OR l.nomor_locker LIKE '%$search%')";
}

// Pagination
$items_per_page = $_GET['per_page'] ?? 10;
if (!in_array($items_per_page, [5, 10, 25, 50, 100])) {
    $items_per_page = 10;
}
$page = $_GET['page'] ?? 1;
$page = max(1, (int)$page);
$offset = ($page - 1) * $items_per_page;

$where_clause = "";
$page_title_suffix = "Karyawan Wanita";
if ($filter_gender === 'Laki-laki') {
    $where_clause = "WHERE l.gender = 'Laki-laki'";
    $page_title_suffix = "Karyawan Pria";
} elseif ($filter_gender === 'Perempuan') {
    $where_clause = "WHERE l.gender = 'Perempuan'";
    $page_title_suffix = "Karyawan Wanita";
} else {
    $where_clause = "";
    $page_title_suffix = "Semua Karyawan";
}

// 1. KPI Counts untuk Gender terpilih
$sql_kpi = "
    SELECT
        COUNT(a.id) AS total_assignments,
        COUNT(CASE WHEN (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW()) THEN 1 END) AS total_aktif,
        COUNT(CASE WHEN (a.selesai IS NOT NULL AND CAST(a.selesai AS CHAR) NOT LIKE '0000%' AND a.selesai < NOW()) THEN 1 END) AS total_berakhir
    FROM assignment a
    LEFT JOIN locker l ON a.locker_id = l.id
    $where_clause
";
$res_kpi = mysqli_query($db, $sql_kpi);
$kpi_data = mysqli_fetch_assoc($res_kpi) ?: ['total_assignments' => 0, 'total_aktif' => 0, 'total_berakhir' => 0];

// Total kapasitas loker untuk gender ini
$sql_cap = "SELECT COUNT(*) AS total_cap FROM locker l $where_clause";
$res_cap = mysqli_query($db, $sql_cap);
$total_cap = $res_cap ? (int)mysqli_fetch_assoc($res_cap)['total_cap'] : 0;
$total_kosong = max(0, $total_cap - (int)$kpi_data['total_aktif']);

// 2. Count total records for pagination with search
$sql_count = "
    SELECT COUNT(*) AS total
    FROM assignment a
    LEFT JOIN employees e ON a.employees_id = e.id
    LEFT JOIN locker l ON a.locker_id = l.id
    $where_clause
    $search_where
";
$res_count = mysqli_query($db, $sql_count);
$total_records = $res_count ? (int)mysqli_fetch_assoc($res_count)['total'] : 0;
$total_pages = ceil($total_records / $items_per_page);

// 3. Query Data Assignment Lengkap with pagination and search
$sql_assignments = "
    SELECT
        a.id,
        a.employees_id,
        a.locker_id,
        a.mulai,
        a.selesai,
        e.npk_emp,
        e.nama AS nama_karyawan,
        e.seksi,
        l.nomor_locker,
        l.gender AS locker_gender,
        l.status AS locker_status
    FROM assignment a
    LEFT JOIN employees e ON a.employees_id = e.id
    LEFT JOIN locker l ON a.locker_id = l.id
    $where_clause
    $search_where
    ORDER BY l.nomor_locker ASC
    LIMIT $items_per_page OFFSET $offset
    ";
$query = mysqli_query($db, $sql_assignments);

// Data statistik untuk PDF export
$sql_stats = "
    SELECT
        l.gender,
        COUNT(DISTINCT l.id) AS total_loker,
        COUNT(DISTINCT CASE WHEN a.id IS NOT NULL AND (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW()) THEN l.id END) AS terisi,
        COUNT(DISTINCT CASE WHEN l.status = 'Rusak' OR l.status = 'Diperbaiki' THEN l.id END) AS perlu_perhatian
    FROM locker l
    LEFT JOIN assignment a ON l.id = a.locker_id AND (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW())
    GROUP BY l.gender
";
$result_stats = mysqli_query($db, $sql_stats);
$stats_data = [];
if ($result_stats) {
    while ($row = mysqli_fetch_assoc($result_stats)) {
        $g = $row['gender'] ?? 'Laki-laki';
        $stats_data[$g] = [
            'total' => (int)$row['total_loker'],
            'terisi' => (int)$row['terisi'],
            'kosong' => max(0, (int)$row['total_loker'] - (int)$row['terisi']),
            'perlu_perhatian' => (int)$row['perlu_perhatian']
        ];
    }
}

// Data pengguna berdasarkan seksi
$sql_seksi = "
    SELECT
        e.seksi,
        COUNT(a.id) AS total
    FROM assignment a
    JOIN employees e ON a.employees_id = e.id
    WHERE (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW())
    GROUP BY e.seksi
    ORDER BY total DESC
";
$result_seksi = mysqli_query($db, $sql_seksi);
$seksi_data = [];
if ($result_seksi) {
    while ($row = mysqli_fetch_assoc($result_seksi)) {
        $seksi_data[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TACI Locker Control — Penempatan Loker <?= $page_title_suffix; ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- html2pdf.js for PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
      :root {
        --bg-page: #f4f6f9;
        --card-bg: #ffffff;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --primary: #3b82f6;
        --primary-soft: #eff6ff;
        --success: #10b981;
        --success-soft: #ecfdf5;
        --male-blue: #2563eb;
        --male-soft: #eff6ff;
        --female-pink: #ec4899;
        --female-soft: #fdf2f8;
        --amber: #f59e0b;
        --amber-soft: #fffbeb;
        --danger: #ef4444;
        --danger-soft: #fef2f2;
        --radius: 12px;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.06);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.07), 0 2px 4px -1px rgba(0,0,0,0.04);
        --shadow-hover: 0 10px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -2px rgba(0,0,0,0.04);
      }

      * {
        box-sizing: border-box;
      }

      /* PENTING: Body tanpa margin & padding agar sidebar menempel di tepi persis seperti dashboard */
      body {
        margin: 0;
        padding: 0;
        background: var(--bg-page);
        color: var(--text-main);
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 14.5px;
        line-height: 1.5;
      }

      /* Container Utama Flex */
      .app {
        display: flex;
        min-height: 100vh;
        width: 100%;
      }

      @media (max-width: 820px) {
        .app {
          flex-direction: column;
        }
      }

      /* Konten Utama */
      .main-content {
        flex: 1;
        min-width: 0;
        background: var(--bg-page);
        min-height: 100vh;
        padding: 30px 36px 60px;
        box-sizing: border-box;
      }

      @media (max-width: 900px) {
        .main-content {
          padding: 20px 16px 40px;
        }
      }

      /* Topbar Header */
      .dash-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
      }
      .dash-title h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: var(--text-main);
        letter-spacing: -0.02em;
      }
      .dash-title p {
        margin: 4px 0 0;
        font-size: 13.5px;
        color: var(--text-muted);
      }
      .dash-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
      }

      /* Tab Filter Gender */
      .gender-nav-pills {
        display: inline-flex;
        background: #e2e8f0;
        padding: 4px;
        border-radius: 9px;
        gap: 4px;
      }
      .gender-nav-pill {
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.2s ease;
      }
      .gender-nav-pill:hover {
        color: var(--text-main);
      }
      .gender-nav-pill.active {
        background: #ffffff;
        color: var(--text-main);
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
      }

      .btn-action-primary {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #1b222c;
        color: #ffffff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.2s ease;
        border: none;
      }
      .btn-action-primary:hover {
        background: #2a3443;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
      }

      /* Stat Cards (KPI) */
      .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
      }
      @media (max-width: 1100px) {
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
      }
      @media (max-width: 600px) {
        .stat-grid { grid-template-columns: 1fr; }
      }

      .kpi-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
      }
      .kpi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3.5px;
        background: transparent;
      }
      .kpi-card.c-total::before { background: var(--primary); }
      .kpi-card.c-aktif::before { background: var(--success); }
      .kpi-card.c-berakhir::before { background: var(--slate); }
      .kpi-card.c-tersedia::before { background: var(--amber); }

      .kpi-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
      }
      .kpi-label {
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
      }
      .kpi-icon-wrap {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .c-total .kpi-icon-wrap { background: var(--primary-soft); color: var(--primary); }
      .c-aktif .kpi-icon-wrap { background: var(--success-soft); color: var(--success); }
      .c-berakhir .kpi-icon-wrap { background: #f1f5f9; color: var(--text-muted); }
      .c-tersedia .kpi-icon-wrap { background: var(--amber-soft); color: var(--amber); }

      .kpi-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.1;
      }
      .kpi-sub {
        font-size: 11.5px;
        color: var(--text-muted);
        margin-top: 6px;
      }

      /* Card Tabel */
      .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 24px;
        box-shadow: var(--shadow-sm);
      }

      /* Tabel Desain Baru */
      table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 16px;
        margin-bottom: 16px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        overflow: hidden;
      }
      table thead th {
        background: #f8fafc;
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 14px;
        border-bottom: 1px solid var(--border-color);
      }
      table tbody td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-main);
        vertical-align: middle;
      }
      table tbody tr:last-child td {
        border-bottom: none;
      }
      table tbody tr.clickable-row {
        cursor: pointer;
        transition: background 0.15s ease;
      }
      table tbody tr.clickable-row:hover td {
        background-color: #f8fafc;
      }

      /* Badge & Pill */
      .locker-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-family: 'IBM Plex Mono', monospace;
        font-weight: 600;
        font-size: 12px;
        color: #1e40af;
        background: #eff6ff;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #dbeafe;
      }
      .npk-pill {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 12px;
        color: #475569;
        font-weight: 600;
      }
      .badge-aktif {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        background: var(--success-soft);
        color: #047857;
      }
      .badge-aktif::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #10b981;
      }
      .badge-berakhir {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        background: #f1f5f9;
        color: #64748b;
      }
      .badge-gender-sm {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 600;
        padding: 2px 6px;
        border-radius: 4px;
      }
      .badge-gender-sm.pria { background: var(--male-soft); color: var(--male-blue); }
      .badge-gender-sm.wanita { background: var(--female-soft); color: var(--female-pink); }

      /* Action Buttons */
      .btn-action-edit {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s;
      }
      .btn-action-edit:hover {
        background: #fde68a;
        color: #78350f;
      }
      .btn-action-delete {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s;
      }
      .btn-action-delete:hover {
        background: #fecaca;
        color: #991b1b;
      }

      /* Pagination Styling */
      .pagination {
        margin: 0;
      }
      .page-link {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        transition: all 0.2s;
      }
      .page-link:hover {
        background: #f1f5f9;
      }
      .page-item.active .page-link {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
      }
      .page-item.disabled .page-link {
        background: #f8fafc;
        color: var(--text-muted);
      }

      /* Search Input Focus */
      input[type="text"]:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15);
      }

      /* Modal Styling */
      .modal-content {
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-md);
      }
      .modal-header {
        background: #1b222c;
        color: #ffffff;
        border-top-left-radius: var(--radius);
        border-top-right-radius: var(--radius);
        padding: 16px 20px;
      }
      .modal-title {
        font-size: 16px;
        font-weight: 700;
      }
      .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        font-size: 13.5px;
      }
      .detail-item-label {
        font-size: 11px;
        text-transform: uppercase;
        color: var(--text-muted);
        font-weight: 600;
        letter-spacing: 0.04em;
        margin-bottom: 2px;
      }
      .detail-item-val {
        font-weight: 600;
        color: var(--text-main);
      }
    </style>
</head>
<body>
  <div class="app">
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
      <!-- Topbar Header -->
      <header class="dash-topbar">
        <div class="dash-title">
          <h1>Penempatan Loker <?= htmlspecialchars($page_title_suffix); ?></h1>
          <p>Manajemen data penempatan, riwayat penggunaan, dan status loker terintegrasi</p>
        </div>
        <div class="dash-actions">
          <!-- Filter Kategori Gender -->
          <div class="gender-nav-pills">
            <a href="locker_wanita.php?gender=Perempuan" class="gender-nav-pill <?= ($filter_gender === 'Perempuan') ? 'active' : ''; ?>">Wanita</a>
            <a href="locker_wanita.php?gender=Semua" class="gender-nav-pill <?= ($filter_gender === 'Semua') ? 'active' : ''; ?>">Semua</a>
          </div>

          
        </div>
      </header>

      <!-- KPI Summary Cards -->
      <section class="stat-grid">
        <div class="kpi-card c-total">
          <div class="kpi-header">
            <span class="kpi-label">Total Penempatan</span>
            <div class="kpi-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
            </div>
          </div>
          <div class="kpi-value"><?= number_format($kpi_data['total_assignments'], 0, ',', '.'); ?></div>
          <div class="kpi-sub">Data riwayat tercatat</div>
        </div>

        <div class="kpi-card c-aktif">
          <div class="kpi-header">
            <span class="kpi-label">Penempatan Aktif</span>
            <div class="kpi-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
          </div>
          <div class="kpi-value"><?= number_format($kpi_data['total_aktif'], 0, ',', '.'); ?></div>
          <div class="kpi-sub">Loker sedang digunakan</div>
        </div>

        <div class="kpi-card c-berakhir">
          <div class="kpi-header">
            <span class="kpi-label">Riwayat Berakhir</span>
            <div class="kpi-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
            </div>
          </div>
          <div class="kpi-value"><?= number_format($kpi_data['total_berakhir'], 0, ',', '.'); ?></div>
          <div class="kpi-sub">Kunci telah dikembalikan</div>
        </div>

        <div class="kpi-card c-tersedia">
          <div class="kpi-header">
            <span class="kpi-label">Kapasitas Kosong</span>
            <div class="kpi-icon-wrap">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                <line x1="9" y1="3" x2="9" y2="21"></line>
              </svg>
            </div>
          </div>
          <div class="kpi-value"><?= number_format($total_kosong, 0, ',', '.'); ?></div>
          <div class="kpi-sub">Dari <?= number_format($total_cap, 0, ',', '.'); ?> total unit loker</div>
        </div>
      </section>

      <!-- Main Table Card -->
      <section class="table-card">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
          <div>
            <h3 style="margin: 0; font-size: 17px; font-weight: 700; color: var(--text-main);">
              Daftar Penempatan Loker
            </h3>
            <span style="font-size: 12.5px; color: var(--text-muted);">
              Klik pada baris data untuk melihat rincian informasi lengkap
            </span>
          </div>
          <button onclick="exportToPDF()" class="btn-action-primary" style="display: inline-flex; align-items: center; gap: 7px; background: #1e293b; color: #ffffff; text-decoration: none; font-size: 13px; font-weight: 600; padding: 8px 16px; border-radius: 6px; transition: all 0.2s ease; border: none; cursor: pointer;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <polyline points="14 2 14 8 20 8"></polyline>
              <line x1="16" y1="13" x2="8" y2="13"></line>
              <line x1="16" y1="17" x2="8" y2="17"></line>
              <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
            <span>Export Statistik PDF</span>
          </button>
        </div>

        <!-- Search & Filter Controls -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
          <form method="GET" class="d-flex gap-2 flex-wrap" style="flex: 1; min-width: 200px;">
            <input type="hidden" name="gender" value="<?= htmlspecialchars($filter_gender); ?>">
            <input type="hidden" name="per_page" value="<?= htmlspecialchars($items_per_page); ?>">
            <input type="text" name="search" value="<?= htmlspecialchars($search); ?>"
                   placeholder="Cari nama, NPK, seksi, atau no. loker..."
                   style="flex: 1; min-width: 250px; padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 6px; font-size: 13px; outline: none;">
            <button type="submit" style="padding: 8px 16px; background: var(--primary); color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
              Cari
            </button>
            <?php if (!empty($search)): ?>
              <a href="locker_pria.php?gender=<?= htmlspecialchars($filter_gender); ?>&per_page=<?= htmlspecialchars($items_per_page); ?>"
                 style="padding: 8px 16px; background: #f1f5f9; color: var(--text-muted); border: 1px solid var(--border-color); border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">
                Reset
              </a>
            <?php endif; ?>
          </form>

          <div class="d-flex align-items-center gap-2">
            <span style="font-size: 13px; color: var(--text-muted);">Tampilkan:</span>
            <select onchange="window.location.href='?gender=<?= htmlspecialchars($filter_gender); ?>&per_page='+this.value+'&search=<?= htmlspecialchars($search); ?>'"
                    style="padding: 6px 10px; border: 1px solid var(--border-color); border-radius: 6px; font-size: 13px;">
              <option value="5" <?= $items_per_page == 5 ? 'selected' : ''; ?>>5</option>
              <option value="10" <?= $items_per_page == 10 ? 'selected' : ''; ?>>10</option>
              <option value="25" <?= $items_per_page == 25 ? 'selected' : ''; ?>>25</option>
              <option value="50" <?= $items_per_page == 50 ? 'selected' : ''; ?>>50</option>
              <option value="100" <?= $items_per_page == 100 ? 'selected' : ''; ?>>100</option>
            </select>
          </div>
        </div>

        <div class="table-responsive" id="tableContainer">
          <table id="assignmentTable" class="table table-hover">
            <thead>
              <tr>
                <th style="width: 50px;">No</th>
                <th>Karyawan</th>
                <th>Seksi</th>
                <th>No. Loker</th>
                <th>Kategori</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Status Locker</th>
                <?php if ($role === 'Admin'): ?>
                  <th class="text-end" style="width: 140px;">Aksi</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php
              if ($query) {
                $no = $offset + 1;
                while ($item = mysqli_fetch_assoc($query)) {
                  $isEnded = !empty($item['selesai']) && strpos($item['selesai'], '0000-00-00') !== 0;
                  $assignmentStatus  = $isEnded ? 'Berakhir' : 'Aktif';
                  $lockerStatus = $item['locker_status'] ?? 'Tersedia';

                  // Badge berdasarkan status locker dari database
                  $lockerBadge = '';
                  switch($lockerStatus) {
                    case 'Tersedia':
                      $lockerBadge = '<span class="badge-aktif">Tersedia</span>';
                      break;
                    case 'Terisi':
                      $lockerBadge = '<span class="badge-berakhir">Terisi</span>';
                      break;
                    case 'Rusak':
                      $lockerBadge = '<span style="display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:999px;font-size:11.5px;font-weight:600;background:#fef2f2;color:#dc2626;">Rusak</span>';
                      break;
                    case 'Diperbaiki':
                      $lockerBadge = '<span style="display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:999px;font-size:11.5px;font-weight:600;background:#fffbeb;color:#b45309;">Diperbaiki</span>';
                      break;
                    default:
                      $lockerBadge = '<span class="badge-aktif">' . htmlspecialchars($lockerStatus) . '</span>';
                  }

                  $mulaiDisplay   = (!empty($item['mulai']) && strpos($item['mulai'], '0000-00-00') !== 0) ? date('d-m-Y', strtotime($item['mulai'])) : '-';
                  $selesaiDisplay = $isEnded ? date('d-m-Y', strtotime($item['selesai'])) : '-';
                  $namaKaryawan   = $item['nama_karyawan'] ?? '–';
                  $npkEmp         = $item['npk_emp'] ?? '-';
                  $seksiEmp       = $item['seksi'] ?? '-';
                  $nomorLoker     = $item['nomor_locker'] ?? ('Loker #' . $item['locker_id']);
                  $genderLoker    = $item['locker_gender'] ?? '-';
              ?>
                <tr class="clickable-row"
                    data-id="<?= htmlspecialchars($item['id']); ?>"
                    data-employees_id="<?= htmlspecialchars($item['employees_id']); ?>"
                    data-nama="<?= htmlspecialchars($namaKaryawan); ?>"
                    data-npk="<?= htmlspecialchars($npkEmp); ?>"
                    data-seksi="<?= htmlspecialchars($seksiEmp); ?>"
                    data-locker_id="<?= htmlspecialchars($item['locker_id']); ?>"
                    data-nomor_locker="<?= htmlspecialchars($nomorLoker); ?>"
                    data-gender="<?= htmlspecialchars($genderLoker); ?>"
                    data-mulai="<?= htmlspecialchars($mulaiDisplay); ?>"
                    data-selesai="<?= htmlspecialchars($selesaiDisplay); ?>"
                    data-status="<?= htmlspecialchars($assignmentStatus); ?>"
                    data-locker-status="<?= htmlspecialchars($lockerStatus); ?>">

                  <td><strong style="color: var(--text-muted);"><?= $no++; ?></strong></td>
                  <td>
                    <div style="font-weight: 600; color: var(--text-main);"><?= htmlspecialchars($namaKaryawan); ?></div>
                    <div class="npk-pill"><?= htmlspecialchars($npkEmp); ?></div>
                  </td>
                  <td><?= htmlspecialchars($seksiEmp); ?></td>
                  <td>
                    <span class="locker-pill">
                      <?= htmlspecialchars($nomorLoker); ?>
                    </span>
                  </td>
                  <td>
                    <span class="badge-gender-sm <?= ($genderLoker === 'Perempuan') ? 'wanita' : 'pria'; ?>">
                      <?= htmlspecialchars($genderLoker); ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($mulaiDisplay); ?></td>
                  <td><?= htmlspecialchars($selesaiDisplay); ?></td>
                  <td><?= $lockerBadge; ?></td>

                  <?php if ($role === 'Admin'): ?>
                    <td class="text-end" onclick="event.stopPropagation();">
                      <a href="edit_penempatan_wanita.php?id=<?= $item['id']; ?>" class="btn-action-edit">Edit</a>
                      <a href="hapus_penempatan.php?id=<?= $item['id']; ?>" class="btn-action-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data penempatan ID <?= $item['id']; ?>?')">Hapus</a>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php
                }
              }
              ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
          <div style="font-size: 13px; color: var(--text-muted);">
            Menampilkan <?= number_format($offset + 1, 0, ',', '.'); ?> - <?= number_format(min($offset + $items_per_page, $total_records), 0, ',', '.'); ?> dari <?= number_format($total_records, 0, ',', '.'); ?> data
          </div>
          <nav>
            <ul class="pagination pagination-sm mb-0" style="gap: 4px;">
              <?php
              $params = http_build_query(array_filter([
                'gender' => $filter_gender,
                'search' => $search,
                'per_page' => $items_per_page
              ]));
              ?>

              <?php if ($page > 1): ?>
                <li class="page-item">
                  <a class="page-link" href="?<?= $params; ?>&page=1" style="color: var(--text-main); border-color: var(--border-color);">Pertama</a>
                </li>
                <li class="page-item">
                  <a class="page-link" href="?<?= $params; ?>&page=<?= $page - 1; ?>" style="color: var(--text-main); border-color: var(--border-color);"><</a>
                </li>
              <?php else: ?>
                <li class="page-item disabled">
                  <span class="page-link" style="color: var(--text-muted); border-color: var(--border-color);">Pertama</span>
                </li>
                <li class="page-item disabled">
                  <span class="page-link" style="color: var(--text-muted); border-color: var(--border-color);"><</span>
                </li>
              <?php endif; ?>

              <?php
              $start_page = max(1, $page - 2);
              $end_page = min($total_pages, $page + 2);
              for ($i = $start_page; $i <= $end_page; $i++):
              ?>
                <li class="page-item <?= $i == $page ? 'active' : ''; ?>">
                  <?php if ($i == $page): ?>
                    <span class="page-link" style="background: var(--primary); border-color: var(--primary); color: white;"><?= $i; ?></span>
                  <?php else: ?>
                    <a class="page-link" href="?<?= $params; ?>&page=<?= $i; ?>" style="color: var(--text-main); border-color: var(--border-color);"><?= $i; ?></a>
                  <?php endif; ?>
                </li>
              <?php endfor; ?>

              <?php if ($page < $total_pages): ?>
                <li class="page-item">
                  <a class="page-link" href="?<?= $params; ?>&page=<?= $page + 1; ?>" style="color: var(--text-main); border-color: var(--border-color);">></a>
                </li>
                <li class="page-item">
                  <a class="page-link" href="?<?= $params; ?>&page=<?= $total_pages; ?>" style="color: var(--text-main); border-color: var(--border-color);">Terakhir</a>
                </li>
              <?php else: ?>
                <li class="page-item disabled">
                  <span class="page-link" style="color: var(--text-muted); border-color: var(--border-color);">></span>
                </li>
                <li class="page-item disabled">
                  <span class="page-link" style="color: var(--text-muted); border-color: var(--border-color);">Terakhir</span>
                </li>
              <?php endif; ?>
            </ul>
          </nav>
        </div>
        <?php endif; ?>
      </section>
    </main>
  </div>

  <!-- ================= MODAL DETAIL POPUP ================= -->
  <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailModalLabel">Rincian Penempatan Loker</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="detail-grid">
            <div>
              <div class="detail-item-label">Status Locker</div>
              <div class="detail-item-val" id="m-locker-status">-</div>
            </div>
            <div>
              <div class="detail-item-label">Nama Karyawan</div>
              <div class="detail-item-val" id="m-nama">-</div>
            </div>
            <div>
              <div class="detail-item-label">NPK</div>
              <div class="detail-item-val" id="m-npk">-</div>
            </div>
            <div>
              <div class="detail-item-label">Seksi Kerja</div>
              <div class="detail-item-val" id="m-seksi">-</div>
            </div>
            <div>
              <div class="detail-item-label">Nomor Loker</div>
              <div class="detail-item-val" id="m-nomor_locker">-</div>
            </div>
            <div>
              <div class="detail-item-label">Kategori Gender</div>
              <div class="detail-item-val" id="m-gender">-</div>
            </div>
            <div>
              <div class="detail-item-label">Tanggal Mulai</div>
              <div class="detail-item-val text-success" id="m-mulai">-</div>
            </div>
            <div>
              <div class="detail-item-label">Tanggal Selesai</div>
              <div class="detail-item-val text-danger" id="m-selesai">-</div>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Handle klik baris tabel untuk membuka Modal Detail -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
      const tbody = document.querySelector('#assignmentTable tbody');

      tbody.addEventListener('click', function(e) {
        if (e.target.closest('a') || e.target.closest('button')) return;

        const row = e.target.closest('tr.clickable-row');
        if (!row) return;

        document.getElementById('m-nama').textContent = row.dataset.nama || '-';
        document.getElementById('m-npk').textContent = row.dataset.npk || '-';
        document.getElementById('m-seksi').textContent = row.dataset.seksi || '-';
        document.getElementById('m-nomor_locker').textContent = row.dataset.nomor_locker || '-';
        document.getElementById('m-gender').textContent = row.dataset.gender || '-';
        document.getElementById('m-mulai').textContent = row.dataset.mulai || '-';
        document.getElementById('m-selesai').textContent = row.dataset.selesai || '-';
        document.getElementById('m-locker-status').textContent = row.dataset.lockerStatus || '-';

        detailModal.show();
      });
    });

    // Export PDF Function
    function exportToPDF() {
      // Create a container for PDF
      const pdfContainer = document.createElement('div');
      pdfContainer.style.padding = '30px';
      pdfContainer.style.fontFamily = 'Arial, sans-serif';

      // Add title
      const title = document.createElement('h2');
      title.textContent = 'Laporan Statistik Loker PT TACI';
      title.style.marginBottom = '10px';
      title.style.color = '#1e293b';
      title.style.fontSize = '24px';
      title.style.fontWeight = 'bold';
      pdfContainer.appendChild(title);

      // Add date
      const date = document.createElement('p');
      date.textContent = 'Tanggal Cetak: ' + new Date().toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      });
      date.style.marginBottom = '30px';
      date.style.color = '#64748b';
      pdfContainer.appendChild(date);

      // Tabel 1: Statistik Kapasitas Loker
      const section1 = document.createElement('h3');
      section1.textContent = '1. Statistik Kapasitas Loker';
      section1.style.marginBottom = '15px';
      section1.style.marginTop = '30px';
      section1.style.color = '#1e293b';
      pdfContainer.appendChild(section1);

      const table1 = document.createElement('table');
      table1.style.width = '100%';
      table1.style.borderCollapse = 'collapse';
      table1.style.marginBottom = '30px';

      table1.innerHTML = `
        <thead>
          <tr style="background: #f8fafc;">
            <th style="border: 1px solid #e2e8f0; padding: 10px; text-align: left;">Kategori</th>
            <th style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;">Total Kapasitas</th>
            <th style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;">Terisi (Aktif)</th>
            <th style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;">Kosong</th>
            <th style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;">Perlu Perhatian</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="border: 1px solid #e2e8f0; padding: 10px; font-weight: bold;">Laki-laki</td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= $stats_data['Laki-laki']['total'] ?? 0; ?></td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= $stats_data['Laki-laki']['terisi'] ?? 0; ?></td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= $stats_data['Laki-laki']['kosong'] ?? 0; ?></td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= $stats_data['Laki-laki']['perlu_perhatian'] ?? 0; ?></td>
          </tr>
          <tr>
            <td style="border: 1px solid #e2e8f0; padding: 10px; font-weight: bold;">Perempuan</td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= $stats_data['Perempuan']['total'] ?? 0; ?></td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= $stats_data['Perempuan']['terisi'] ?? 0; ?></td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= $stats_data['Perempuan']['kosong'] ?? 0; ?></td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= $stats_data['Perempuan']['perlu_perhatian'] ?? 0; ?></td>
          </tr>
          <tr style="background: #f8fafc; font-weight: bold;">
            <td style="border: 1px solid #e2e8f0; padding: 10px;">TOTAL</td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= ($stats_data['Laki-laki']['total'] ?? 0) + ($stats_data['Perempuan']['total'] ?? 0); ?></td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= ($stats_data['Laki-laki']['terisi'] ?? 0) + ($stats_data['Perempuan']['terisi'] ?? 0); ?></td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= ($stats_data['Laki-laki']['kosong'] ?? 0) + ($stats_data['Perempuan']['kosong'] ?? 0); ?></td>
            <td style="border: 1px solid #e2e8f0; padding: 10px; text-align: center;"><?= ($stats_data['Laki-laki']['perlu_perhatian'] ?? 0) + ($stats_data['Perempuan']['perlu_perhatian'] ?? 0); ?></td>
          </tr>
        </tbody>
      `;
      pdfContainer.appendChild(table1);

      // Tabel 2: Pengguna Locker Berdasarkan Seksi (Bar Chart)
      const section2 = document.createElement('h3');
      section2.textContent = '2. Pengguna Locker Berdasarkan Seksi';
      section2.style.marginBottom = '15px';
      section2.style.marginTop = '30px';
      section2.style.color = '#1e293b';
      pdfContainer.appendChild(section2);

      // Seksi data from PHP
      const seksiData = [
        <?php
        if (!empty($seksi_data)) {
          foreach($seksi_data as $seksi) {
            echo "{seksi: '" . htmlspecialchars($seksi['seksi']) . "', total: " . $seksi['total'] . "},";
          }
        }
        ?>
      ];

      const chartContainer = document.createElement('div');
      chartContainer.style.marginBottom = '30px';

      if (seksiData.length === 0) {
        chartContainer.innerHTML = '<p style="text-align: center; color: #64748b;">Tidak ada data</p>';
      } else {
        const maxVal = Math.max(...seksiData.map(d => d.total));
        let chartHTML = '';
        seksiData.forEach(item => {
          const percentage = (item.total / maxVal) * 100;
          chartHTML += `
            <div style="display: flex; align-items: center; margin-bottom: 12px; page-break-inside: avoid;">
              <div style="width: 150px; font-size: 11px; color: #334155; flex-shrink: 0;">${item.seksi}</div>
              <div style="flex: 1; margin: 0 10px; background: #f1f5f9; border-radius: 4px; height: 24px; position: relative; overflow: hidden;">
                <div style="width: ${percentage}%; height: 100%; background: linear-gradient(90deg, #3b82f6, #2563eb); border-radius: 4px;"></div>
              </div>
              <div style="width: 40px; font-size: 11px; color: #334155; text-align: right; flex-shrink: 0; font-weight: bold;">${item.total}</div>
            </div>
          `;
        });
        chartContainer.innerHTML = chartHTML;
      }
      pdfContainer.appendChild(chartContainer);

      // Footer
      const footer = document.createElement('p');
      footer.textContent = 'Laporan ini menampilkan statistik penggunaan locker PT TACI per tanggal ' + new Date().toLocaleDateString('id-ID');
      footer.style.marginTop = '30px';
      footer.style.color = '#64748b';
      footer.style.fontSize = '12px';
      footer.style.fontStyle = 'italic';
      pdfContainer.appendChild(footer);

      // PDF options
      const opt = {
        margin: [10, 10, 10, 10],
        filename: 'laporan_statistik_locker_' + new Date().toISOString().split('T')[0] + '.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
      };

      // Generate PDF
      html2pdf().set(opt).from(pdfContainer).save();
    }
  </script>
</body>
</html>