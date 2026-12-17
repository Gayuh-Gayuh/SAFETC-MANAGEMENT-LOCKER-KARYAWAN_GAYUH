<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    header('location:login.php');
    exit;
}

$id = $_SESSION['id'] ?? '';
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';

// 1. Data Loker & Okupansi Berdasarkan Gender
$sql_gender = "
    SELECT 
        l.gender,
        COUNT(DISTINCT l.id) AS total_loker,
        COUNT(DISTINCT CASE WHEN a.id IS NOT NULL AND (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW()) THEN l.id END) AS terisi
    FROM locker l
    LEFT JOIN assignment a ON l.id = a.locker_id AND (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW())
    GROUP BY l.gender
";
$result_gender = mysqli_query($db, $sql_gender);

$gender_stats = [
    'Laki-laki' => ['total' => 0, 'terisi' => 0, 'kosong' => 0, 'pct' => 0],
    'Perempuan' => ['total' => 0, 'terisi' => 0, 'kosong' => 0, 'pct' => 0]
];

$total_locker = 0;
$total_terisi = 0;

if ($result_gender) {
    while ($row = mysqli_fetch_assoc($result_gender)) {
        $g = $row['gender'] ?? 'Laki-laki';
        $tot = (int)$row['total_loker'];
        $isi = (int)$row['terisi'];
        $ksg = max(0, $tot - $isi);
        $pct = $tot > 0 ? round(($isi / $tot) * 100, 1) : 0;

        $gender_stats[$g] = [
            'total'  => $tot,
            'terisi' => $isi,
            'kosong' => $ksg,
            'pct'    => $pct
        ];

        $total_locker += $tot;
        $total_terisi += $isi;
    }
}

$total_kosong = max(0, $total_locker - $total_terisi);
$total_pct = $total_locker > 0 ? round(($total_terisi / $total_locker) * 100, 1) : 0;

// 2. Loker Perlu Perhatian (Rusak / Sedang Diperbaiki)
$q_perhatian = mysqli_query($db, "SELECT COUNT(*) AS jml FROM locker WHERE status IN ('Rusak', 'Diperbaiki')");
$perhatian_count = $q_perhatian ? (int)mysqli_fetch_assoc($q_perhatian)['jml'] : 0;

// 2.5 Status Loker berdasarkan database
$sql_status = "
    SELECT
        status,
        COUNT(*) AS total
    FROM locker
    GROUP BY status
";
$result_status = mysqli_query($db, $sql_status);
$status_stats = [
    'Tersedia' => 0,
    'Terisi' => 0,
    'Rusak' => 0,
    'Diperbaiki' => 0
];
if ($result_status) {
    while ($row = mysqli_fetch_assoc($result_status)) {
        $status_stats[$row['status']] = (int)$row['total'];
    }
}

// 3. Top 10 Seksi Pemegang Loker Terbanyak
$sql_seksi = "
    SELECT e.seksi, COUNT(a.id) AS total
    FROM assignment a
    JOIN employees e ON a.employees_id = e.id
    WHERE (a.selesai IS NULL OR CAST(a.selesai AS CHAR) LIKE '0000%' OR a.selesai >= NOW())
      AND e.seksi IS NOT NULL AND TRIM(e.seksi) != ''
    GROUP BY e.seksi
    ORDER BY total DESC
    LIMIT 10
";
$result_seksi = mysqli_query($db, $sql_seksi);
$seksi_labels = [];
$seksi_data = [];
if ($result_seksi) {
    while ($row = mysqli_fetch_assoc($result_seksi)) {
        $seksi_labels[] = $row['seksi'];
        $seksi_data[] = (int)$row['total'];
    }
}

// 4. Data Penempatan Loker Terbaru (Recent Activity)
$sql_recent = "
    SELECT 
        a.id,
        e.npk_emp,
        e.nama,
        e.seksi,
        l.nomor_locker,
        l.gender,
        a.mulai,
        a.selesai
    FROM assignment a
    JOIN employees e ON a.employees_id = e.id
    JOIN locker l ON a.locker_id = l.id
    ORDER BY a.id DESC
    LIMIT 6
";
$result_recent = mysqli_query($db, $sql_recent);
$recent_assignments = [];
if ($result_recent) {
    while ($row = mysqli_fetch_assoc($result_recent)) {
        $recent_assignments[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TACI Locker Control — Dashboard</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>

    <style>
      :root {
        --bg-page: #f4f6f9;
        --card-bg: #ffffff;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --primary: #b97c1b;
        --primary-soft: #fbf3e4;
        --success: #10b981;
        --success-soft: #ecfdf5;
        --female-pink: #ec4899;
        --female-soft: #fdf2f8;
        --male-blue: #2563eb;
        --male-soft: #eff6ff;
        --amber: #f59e0b;
        --amber-soft: #fffbeb;
        --slate: #64748b;
        --slate-soft: #f1f5f9;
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

      body {
        margin: 0;
        padding: 0;
        background: var(--bg-page);
        color: var(--text-main);
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 14.5px;
        line-height: 1.5;
      }

      /* App Shell */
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

      /* Main Content Layout */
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

      /* Topbar */
      .dash-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 26px;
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
      .dash-meta {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .badge-date {
        background: #ffffff;
        border: 1px solid var(--border-color);
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        color: var(--text-muted);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: var(--shadow-sm);
      }
      .badge-date svg {
        color: var(--primary);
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
      }
      .btn-action-primary:hover {
        background: #2a3443;
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
      }

      /* KPI Stat Cards Grid */
      .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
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
        padding: 20px 22px;
        box-shadow: var(--shadow-sm);
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
      }
      .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
        border-color: #cbd5e1;
      }
      .kpi-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
      }
      .kpi-label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
      }
      .kpi-icon-wrap {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .c-total .kpi-icon-wrap { background: var(--primary-soft); color: var(--primary); }
      .c-terisi .kpi-icon-wrap { background: var(--success-soft); color: var(--success); }
      .c-kosong .kpi-icon-wrap { background: var(--amber-soft); color: var(--amber); }
      .c-perhatian .kpi-icon-wrap { background: var(--danger-soft); color: var(--danger); }

      .kpi-value {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.1;
        margin-bottom: 8px;
      }
      .kpi-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
      }
      .badge-emerald { background: var(--success-soft); color: #047857; }
      .badge-amber { background: var(--amber-soft); color: #b45309; }
      .badge-slate { background: var(--slate-soft); color: #475569; }

      .kpi-foot {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 8px;
        border-top: 1px solid #f1f5f9;
      }
      .kpi-foot a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
      }
      .kpi-foot a:hover { text-decoration: underline; }

      /* Gender Quick Cards */
      .gender-cards-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 24px;
      }
      @media (max-width: 820px) {
        .gender-cards-grid { grid-template-columns: 1fr; }
      }

      .gender-banner-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 22px 24px;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
      }
      .gender-card-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
      }
      .gender-card-title {
        display: flex;
        align-items: center;
        gap: 10px;
      }
      .gender-avatar {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .pria .gender-avatar { background: var(--male-soft); color: var(--male-blue); }
      .wanita .gender-avatar { background: var(--female-soft); color: var(--female-pink); }

      .gender-card-title h3 {
        margin: 0;
        font-size: 16.5px;
        font-weight: 700;
        color: var(--text-main);
      }
      .gender-card-title span {
        font-size: 12px;
        color: var(--text-muted);
      }

      .gender-stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 16px;
        background: rgba(255, 255, 255, 0.7);
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #eef2f6;
      }
      .g-stat-item .g-val {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-main);
      }
      .g-stat-item .g-sub {
        font-size: 11px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-top: 2px;
      }

      /* Progress Bar */
      .progress-wrap {
        margin-top: 4px;
      }
      .progress-labels {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 6px;
      }
      .progress-bar-track {
        width: 100%;
        height: 8px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
      }
      .progress-bar-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
      }
      .pria .progress-bar-fill { background: linear-gradient(90deg, #3b82f6, #1d4ed8); }
      .wanita .progress-bar-fill { background: linear-gradient(90deg, #f472b6, #db2777); }

      /* Charts Section */
      .charts-row-1 {
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: 18px;
        margin-bottom: 24px;
      }
      @media (max-width: 960px) {
        .charts-row-1 { grid-template-columns: 1fr; }
      }

      .chart-panel {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 22px 24px;
        box-shadow: var(--shadow-sm);
      }
      .chart-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 8px;
      }
      .chart-head h3 {
        margin: 0;
        font-size: 16.5px;
        font-weight: 700;
        color: var(--text-main);
      }
      .chart-head .hint {
        font-size: 12px;
        color: var(--text-muted);
      }
      .chart-canvas-container {
        position: relative;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      /* Full Width Seksi Chart */
      .full-chart-panel {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 22px 24px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
      }

      /* Recent Assignments Table */
      .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 22px 24px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
      }
      .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
      }
      .table-header h3 {
        margin: 0;
        font-size: 16.5px;
        font-weight: 700;
        color: var(--text-main);
      }
      .table-header a {
        font-size: 12.5px;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
      }
      .table-header a:hover {
        text-decoration: underline;
      }
      .responsive-table {
        width: 100%;
        overflow-x: auto;
      }
      .custom-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
      }
      .custom-table th {
        text-align: left;
        padding: 10px 14px;
        background: #f8fafc;
        color: var(--text-muted);
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid var(--border-color);
      }
      .custom-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-main);
      }
      .custom-table tr:last-child td {
        border-bottom: none;
      }
      .custom-table tr:hover td {
        background: #fbfcfe;
      }
      .badge-gender {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
      }
      .badge-gender.pria { background: var(--male-soft); color: var(--male-blue); }
      .badge-gender.wanita { background: var(--female-soft); color: var(--female-pink); }
      
      .badge-status-aktif {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        background: var(--success-soft);
        color: #059669;
      }
      .badge-status-aktif::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #10b981;
      }

      .footer-note {
        font-size: 12px;
        color: var(--text-muted);
        text-align: center;
        padding-top: 10px;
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
          <h1>Dashboard Okupansi Loker</h1>
          <p>Monitoring data kapasitas, penggunaan loker karyawan, dan seksi kerja secara real-time</p>
        </div>
        <div class="dash-meta">
          <div class="badge-date">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
              <line x1="16" y1="2" x2="16" y2="6"></line>
              <line x1="8" y1="2" x2="8" y2="6"></line>
              <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            <span><?= date('d M Y'); ?></span>
          </div>
          <?php if ($role === 'Admin'): ?>
            
          <?php else: ?>
            <a href="tambah_locker.php" class="btn-action-primary">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <rect x="4" y="3" width="16" height="18" rx="1"></rect>
                <line x1="4" y1="12" x2="20" y2="12"></line>
              </svg>
              <span>Ajukan Loker</span>
            </a>
          <?php endif; ?>
        </div>
      </header>

      <!-- 4 KPI Summary Cards -->
      <section class="stat-grid">
        <!-- Card 1: Total Loker -->
        <div class="kpi-card c-total">
          <div>
            <div class="kpi-header">
              <span class="kpi-label">Total Kapasitas Loker</span>
              <div class="kpi-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                  <line x1="3" y1="9" x2="21" y2="9"></line>
                  <line x1="9" y1="21" x2="9" y2="9"></line>
                </svg>
              </div>
            </div>
            <div class="kpi-value"><?= number_format($total_locker, 0, ',', '.'); ?></div>
            <span class="kpi-badge badge-slate"><?= number_format($gender_stats['Laki-laki']['total'], 0, ',', '.'); ?> Pria &middot; <?= number_format($gender_stats['Perempuan']['total'], 0, ',', '.'); ?> Wanita</span>
          </div>
          <div class="kpi-foot">
            <span>Semua grup loker</span>
            <a href="locker_pria.php">Lihat Detail</a>
          </div>
        </div>

        <!-- Card 2: Loker Terisi -->
        <div class="kpi-card c-terisi">
          <div>
            <div class="kpi-header">
              <span class="kpi-label">Loker Terisi (Aktif)</span>
              <div class="kpi-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="8.5" cy="7" r="4"></circle>
                  <polyline points="17 11 19 13 23 9"></polyline>
                </svg>
              </div>
            </div>
            <div class="kpi-value"><?= number_format($total_terisi, 0, ',', '.'); ?></div>
            <span class="kpi-badge badge-emerald"><?= $total_pct; ?>% Okupansi Total</span>
          </div>
          <div class="kpi-foot">
            <span><?= number_format($gender_stats['Laki-laki']['terisi'], 0, ',', '.'); ?> Pria &middot; <?= number_format($gender_stats['Perempuan']['terisi'], 0, ',', '.'); ?> Wanita</span>
            <span>Terpakai</span>
          </div>
        </div>

        <!-- Card 3: Loker Kosong -->
        <div class="kpi-card c-kosong">
          <div>
            <div class="kpi-header">
              <span class="kpi-label">Loker Kosong (Tersedia)</span>
              <div class="kpi-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                  <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
              </div>
            </div>
            <div class="kpi-value"><?= number_format($total_kosong, 0, ',', '.'); ?></div>
            <span class="kpi-badge badge-amber"><?= round(100 - $total_pct, 1); ?>% Siap Digunakan</span>
          </div>
          <div class="kpi-foot">
            <span><?= number_format($gender_stats['Laki-laki']['kosong'], 0, ',', '.'); ?> Pria &middot; <?= number_format($gender_stats['Perempuan']['kosong'], 0, ',', '.'); ?> Wanita</span>
            <a href="locker_pria.php">Cari Loker Kosong</a>
          </div>
        </div>

        <!-- Card 4: Perlu Perhatian -->
        <div class="kpi-card c-perhatian">
          <div>
            <div class="kpi-header">
              <span class="kpi-label">Perlu Perhatian</span>
              <div class="kpi-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                  <line x1="12" y1="9" x2="12" y2="13"></line>
                  <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
              </div>
            </div>
            <div class="kpi-value"><?= $perhatian_count; ?></div>
            <span class="kpi-badge <?= $perhatian_count > 0 ? 'badge-amber' : 'badge-emerald'; ?>">
              <?= $perhatian_count > 0 ? $perhatian_count . ' unit rusak/servis' : 'Semua Unit Normal'; ?>
            </span>
          </div>
          <div class="kpi-foot">
            <span>Kondisi fisik &amp; kunci</span>
            <span><?= $perhatian_count > 0 ? 'Perlu tindakan' : 'Aman'; ?></span>
          </div>
        </div>
      </section>

      <!-- Highlight Cards per Gender -->
      <section class="gender-cards-grid">
        <!-- Pria -->
        <div class="gender-banner-card pria">
          <div>
            <div class="gender-card-head">
              <div class="gender-card-title">
                <div class="gender-avatar">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="4" y="3" width="16" height="18" rx="1"></rect>
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <circle cx="8" cy="8" r="1" fill="currentColor" stroke="none"></circle>
                  </svg>
                </div>
                <div>
                  <h3>Loker Karyawan Pria</h3>
                  <span>Blok &amp; Grup Loker Laki-laki</span>
                </div>
              </div>
              <span class="kpi-badge badge-slate"><?= $gender_stats['Laki-laki']['pct']; ?>% Terisi</span>
            </div>

            <div class="gender-stats-row">
              <div class="g-stat-item">
                <div class="g-val"><?= number_format($gender_stats['Laki-laki']['total'], 0, ',', '.'); ?></div>
                <div class="g-sub">Total Loker</div>
              </div>
              <div class="g-stat-item">
                <div class="g-val" style="color:var(--male-blue);"><?= number_format($gender_stats['Laki-laki']['terisi'], 0, ',', '.'); ?></div>
                <div class="g-sub">Terisi</div>
              </div>
              <div class="g-stat-item">
                <div class="g-val" style="color:var(--text-muted);"><?= number_format($gender_stats['Laki-laki']['kosong'], 0, ',', '.'); ?></div>
                <div class="g-sub">Kosong</div>
              </div>
            </div>
          </div>

          <div class="progress-wrap">
            <div class="progress-labels">
              <span>Tingkat Penggunaan</span>
              <b><?= $gender_stats['Laki-laki']['pct']; ?>%</b>
            </div>
            <div class="progress-bar-track">
              <div class="progress-bar-fill" style="width: <?= $gender_stats['Laki-laki']['pct']; ?>%;"></div>
            </div>
          </div>
        </div>

        <!-- Wanita -->
        <div class="gender-banner-card wanita">
          <div>
            <div class="gender-card-head">
              <div class="gender-card-title">
                <div class="gender-avatar">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="4" y="3" width="16" height="18" rx="1"></rect>
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <circle cx="8" cy="8" r="1" fill="currentColor" stroke="none"></circle>
                  </svg>
                </div>
                <div>
                  <h3>Loker Karyawan Wanita</h3>
                  <span>Blok &amp; Grup Loker Perempuan</span>
                </div>
              </div>
              <span class="kpi-badge badge-slate"><?= $gender_stats['Perempuan']['pct']; ?>% Terisi</span>
            </div>

            <div class="gender-stats-row">
              <div class="g-stat-item">
                <div class="g-val"><?= number_format($gender_stats['Perempuan']['total'], 0, ',', '.'); ?></div>
                <div class="g-sub">Total Loker</div>
              </div>
              <div class="g-stat-item">
                <div class="g-val" style="color:var(--female-pink);"><?= number_format($gender_stats['Perempuan']['terisi'], 0, ',', '.'); ?></div>
                <div class="g-sub">Terisi</div>
              </div>
              <div class="g-stat-item">
                <div class="g-val" style="color:var(--text-muted);"><?= number_format($gender_stats['Perempuan']['kosong'], 0, ',', '.'); ?></div>
                <div class="g-sub">Kosong</div>
              </div>
            </div>
          </div>

          <div class="progress-wrap">
            <div class="progress-labels">
              <span>Tingkat Penggunaan</span>
              <b><?= $gender_stats['Perempuan']['pct']; ?>%</b>
            </div>
            <div class="progress-bar-track">
              <div class="progress-bar-fill" style="width: <?= $gender_stats['Perempuan']['pct']; ?>%;"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- Charts Baris 1: ChartJS Per Gender -->
      <section class="charts-row-1">
        <!-- Chart A: Komparasi Status Terisi vs Kosong per Gender (Grouped Bar Chart) -->
        <div class="chart-panel">
          <div class="chart-head">
            <div>
              <h3>Komparasi Status Okupansi per Gender</h3>
              <span class="hint">Jumlah loker Terisi vs Kosong untuk Laki-laki dan Perempuan</span>
            </div>
          </div>
          <div class="chart-canvas-container" style="height:310px;">
            <canvas id="genderStatusChart"></canvas>
          </div>
        </div>

        <!-- Chart B: Proporsi Total Loker Berdasarkan Gender (Doughnut Chart) -->
        <div class="chart-panel">
          <div class="chart-head">
            <div>
              <h3>Proporsi Kapasitas Gender</h3>
              <span class="hint">Persentase total loker Pria vs Wanita</span>
            </div>
          </div>
          <div class="chart-canvas-container" style="height:310px;">
            <canvas id="genderDonutChart"></canvas>
          </div>
        </div>
      </section>

      <!-- Charts Baris 2: Top 10 Seksi Terbanyak -->
      <section class="full-chart-panel">
        <div class="chart-head">
          <div>
            <h3>10 Seksi dengan Loker Terisi Terbanyak</h3>
            <span class="hint">Distribusi penempatan loker aktif berdasarkan seksi kerja karyawan</span>
          </div>
        </div>
        <div class="chart-canvas-container" style="height:320px;">
          <canvas id="seksiBarChart"></canvas>
        </div>
      </section>

      <!-- Recent Assignments Activity -->
      <section class="table-card">
        <div class="table-header">
          <div>
            <h3>Aktivitas Penempatan Loker Terbaru</h3>
            <span style="font-size: 12px; color: var(--text-muted);">Daftar karyawan yang baru saja terhubung dengan loker</span>
          </div>
          <a href="locker_pria.php">Lihat Semua Data Penempatan</a>
        </div>
        <div class="responsive-table">
          <table class="custom-table">
            <thead>
              <tr>
                <th>No</th>
                <th>NPK</th>
                <th>Nama Karyawan</th>
                <th>Seksi</th>
                <th>No. Loker</th>
                <th>Kategori</th>
                <th>Tanggal Penempatan</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($recent_assignments)): ?>
                <?php $no = 1; foreach ($recent_assignments as $item): ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><strong style="font-family:'IBM Plex Mono',monospace;"><?= htmlspecialchars($item['npk_emp']); ?></strong></td>
                    <td><?= htmlspecialchars($item['nama']); ?></td>
                    <td><?= htmlspecialchars($item['seksi']); ?></td>
                    <td><strong style="color:var(--primary);"><?= htmlspecialchars($item['nomor_locker']); ?></strong></td>
                    <td>
                      <span class="badge-gender <?= ($item['gender'] === 'Perempuan') ? 'wanita' : 'pria'; ?>">
                        <?= htmlspecialchars($item['gender']); ?>
                      </span>
                    </td>
                    <td>
                      <?= (!empty($item['mulai']) && $item['mulai'] !== '0000-00-00 00:00:00') ? date('d M Y', strtotime($item['mulai'])) : '-'; ?>
                    </td>
                    <td>
                      <span class="badge-status-aktif">Aktif</span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" style="text-align:center; padding: 32px 24px; color: var(--text-muted);">
                    Belum ada penempatan loker yang tercatat. Data akan muncul di sini setelah admin memproses permintaan locker.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>

      <div class="footer-note">
        PT Toyota Auto Body - Tokai Extrusion (TACI) &middot; Sistem Manajemen Loker Karyawan
      </div>
    </main>
  </div>

  <!-- Chart.js Scripts -->
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    // 1. ChartJS: Komparasi Terisi vs Kosong per Gender (Grouped Bar)
    const ctxGenderStatus = document.getElementById('genderStatusChart').getContext('2d');
    new Chart(ctxGenderStatus, {
      type: 'bar',
      data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [
          {
            label: 'Loker Terisi',
            data: [
              <?= (int)$gender_stats['Laki-laki']['terisi']; ?>,
              <?= (int)$gender_stats['Perempuan']['terisi']; ?>
            ],
            backgroundColor: '#10b981',
            hoverBackgroundColor: '#059669',
            borderRadius: 8,
            barPercentage: 0.65,
            categoryPercentage: 0.7
          },
          {
            label: 'Loker Kosong',
            data: [
              <?= (int)$gender_stats['Laki-laki']['kosong']; ?>,
              <?= (int)$gender_stats['Perempuan']['kosong']; ?>
            ],
            backgroundColor: '#cbd5e1',
            hoverBackgroundColor: '#94a3b8',
            borderRadius: 8,
            barPercentage: 0.65,
            categoryPercentage: 0.7
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
            labels: {
              boxWidth: 14,
              boxHeight: 14,
              usePointStyle: true,
              pointStyle: 'circle',
              font: { family: 'Inter', size: 12, weight: '500' }
            }
          },
          tooltip: {
            backgroundColor: '#1e293b',
            titleFont: { family: 'Inter', size: 13, weight: '600' },
            bodyFont: { family: 'Inter', size: 12 },
            padding: 12,
            cornerRadius: 8,
            callbacks: {
              label: function(context) {
                const val = context.raw || 0;
                const total = context.dataIndex === 0 
                  ? <?= (int)$gender_stats['Laki-laki']['total']; ?> 
                  : <?= (int)$gender_stats['Perempuan']['total']; ?>;
                const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                return ` ${context.dataset.label}: ${val.toLocaleString('id-ID')} unit (${pct}%)`;
              }
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { font: { family: 'Inter', size: 13, weight: '600' }, color: '#334155' }
          },
          y: {
            beginAtZero: true,
            grid: { color: '#f1f5f9' },
            ticks: {
              font: { family: 'Inter', size: 11 },
              color: '#64748b',
              callback: function(val) { return val.toLocaleString('id-ID'); }
            }
          }
        }
      }
    });

    // 2. ChartJS: Proporsi Total Loker Berdasarkan Gender (Doughnut)
    const ctxGenderDonut = document.getElementById('genderDonutChart').getContext('2d');
    new Chart(ctxGenderDonut, {
      type: 'doughnut',
      data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [{
          data: [
            <?= (int)$gender_stats['Laki-laki']['total']; ?>,
            <?= (int)$gender_stats['Perempuan']['total']; ?>
          ],
          backgroundColor: ['#2563eb', '#ec4899'],
          hoverBackgroundColor: ['#1d4ed8', '#db2777'],
          borderWidth: 3,
          borderColor: '#ffffff',
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              boxWidth: 14,
              boxHeight: 14,
              usePointStyle: true,
              pointStyle: 'circle',
              font: { family: 'Inter', size: 12, weight: '500' },
              padding: 16
            }
          },
          tooltip: {
            backgroundColor: '#1e293b',
            titleFont: { family: 'Inter', size: 13, weight: '600' },
            bodyFont: { family: 'Inter', size: 12 },
            padding: 12,
            cornerRadius: 8,
            callbacks: {
              label: function(context) {
                const val = context.raw || 0;
                const grandTotal = <?= (int)$total_locker; ?>;
                const pct = grandTotal > 0 ? ((val / grandTotal) * 100).toFixed(1) : 0;
                return ` ${context.label}: ${val.toLocaleString('id-ID')} loker (${pct}%)`;
              }
            }
          }
        }
      }
    });

    // 3. ChartJS: Top 10 Seksi Pemegang Loker (Horizontal Bar)
    const ctxSeksi = document.getElementById('seksiBarChart').getContext('2d');
    new Chart(ctxSeksi, {
      type: 'bar',
      data: {
        labels: <?= json_encode($seksi_labels); ?>,
        datasets: [{
          label: 'Loker Terisi',
          data: <?= json_encode($seksi_data); ?>,
          backgroundColor: '#b97c1b',
          hoverBackgroundColor: '#8a5a12',
          borderRadius: 6,
          barPercentage: 0.65
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#1e293b',
            titleFont: { family: 'Inter', size: 13, weight: '600' },
            bodyFont: { family: 'Inter', size: 12 },
            padding: 12,
            cornerRadius: 8,
            callbacks: {
              label: function(context) {
                return ` Terisi: ${context.raw} loker`;
              }
            }
          }
        },
        scales: {
          x: {
            beginAtZero: true,
            grid: { color: '#f1f5f9' },
            ticks: { font: { family: 'Inter', size: 11 }, color: '#64748b' }
          },
          y: {
            grid: { display: false },
            ticks: { font: { family: 'Inter', size: 12, weight: '500' }, color: '#334155' }
          }
        }
      }
    });
  });
  </script>
</body>
</html>