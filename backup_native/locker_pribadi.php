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
$npk_log = $_SESSION['npk_log'] ?? '';

// Query untuk mendapatkan data locker milik user berdasarkan NPK
$sql_locker_pribadi = "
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
        l.no_pin,
        l.gender AS locker_gender,
        l.status AS locker_status
    FROM assignment a
    LEFT JOIN employees e ON a.employees_id = e.id
    LEFT JOIN locker l ON a.locker_id = l.id
    WHERE e.npk_emp = '$npk_log'
    ORDER BY a.mulai DESC
";
$query = mysqli_query($db, $sql_locker_pribadi);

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
    <title>TACI Locker Control — Locker Pribadi</title>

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

      body {
        margin: 0;
        padding: 0;
        background: var(--bg-page);
        color: var(--text-main);
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 14.5px;
        line-height: 1.5;
      }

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

      .locker-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 420px));
        gap: 20px;
        justify-content: center;
        margin-top: 16px;
        margin-bottom: 8px;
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

      .id-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
      }
      .id-card:hover {
        box-shadow: var(--shadow-hover);
        transform: translateY(-2px);
      }

      .id-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 18px;
        border-bottom: 1px solid var(--border-color);
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
      }
      .id-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: var(--primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 15px;
        flex-shrink: 0;
      }
      .id-card-header .id-name {
        font-weight: 700;
        font-size: 14.5px;
        color: var(--text-main);
        line-height: 1.25;
      }
      .id-card-header .id-npk {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 11.5px;
        color: var(--text-muted);
      }
      .id-card-status {
        margin-left: auto;
        flex-shrink: 0;
      }

      .id-card-body {
        padding: 14px 18px 16px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 14px;
      }
      .id-field {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
      }
      .id-field.full {
        grid-column: 1 / -1;
      }
      .id-field-label {
        font-size: 10.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-muted);
      }
      .id-field-value {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-main);
      }
      .pin-display {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 15px;
        font-weight: 600;
        letter-spacing: 0.18em;
        color: #1e40af;
        background: #eff6ff;
        border: 1px dashed #93c5fd;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
      }

      .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 24px;
        box-shadow: var(--shadow-sm);
      }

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

      .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
      }
      .empty-state svg {
        width: 64px;
        height: 64px;
        margin-bottom: 16px;
        opacity: 0.4;
      }
      .empty-state h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 8px;
      }
      .empty-state p {
        font-size: 14px;
        margin-bottom: 24px;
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
          <h1>Locker Pribadi</h1>
          <p>Lihat status dan riwayat locker milik Anda berdasarkan NPK: <strong><?= htmlspecialchars($npk_log); ?></strong></p>
        </div>
      </header>

      <!-- Main Table Card -->
      <section class="table-card">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
          <div>
            <h3 style="margin: 0; font-size: 17px; font-weight: 700; color: var(--text-main);">
              Daftar Locker Pribadi
            </h3>
            <span style="font-size: 12.5px; color: var(--text-muted);">
              Riwayat penempatan locker untuk NPK <?= htmlspecialchars($npk_log); ?>
            </span>
          </div>
          <div class="d-flex gap-2">
            <a href="tambah_locker.php" class="btn-action-primary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <rect x="4" y="3" width="16" height="18" rx="1"></rect>
                  <line x1="4" y1="12" x2="20" y2="12"></line>
                </svg>
                <span>Ajukan Loker</span>
            </a>
          </div>
        </div>

        <?php if (mysqli_num_rows($query) > 0): ?>
        <div class="locker-grid">
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <?php
              $is_aktif = ($row['selesai'] === NULL ||
                          (strtotime($row['selesai']) !== false &&
                           (substr($row['selesai'], 0, 4) === '0000' ||
                            strtotime($row['selesai']) >= time())));

              // Badge berdasarkan status locker dari database
              $lockerStatus = $row['locker_status'] ?? 'Tersedia';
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

              // Inisial nama untuk avatar
              $nama_parts = explode(' ', trim($row['nama_karyawan'] ?? ''));
              $initials = '';
              foreach (array_slice($nama_parts, 0, 2) as $p) {
                  $initials .= strtoupper(substr($p, 0, 1));
              }
              if ($initials === '') $initials = '?';

              $statusBadge = $is_aktif
                  ? '<span class="badge-aktif">Sedang Digunakan</span>'
                  : '<span class="badge-berakhir">Selesai</span>';
            ?>
            <div class="id-card">
              <div class="id-card-header">
                <div class="id-avatar"><?= htmlspecialchars($initials); ?></div>
                <div>
                  <div class="id-name"><?= htmlspecialchars($row['nama_karyawan']); ?></div>
                  <div class="id-npk"><?= htmlspecialchars($row['npk_emp']); ?></div>
                </div>
                <div class="id-card-status"><?= $statusBadge; ?></div>
              </div>
              <div class="id-card-body">
                <div class="id-field">
                  <span class="id-field-label">Seksi</span>
                  <span class="id-field-value"><?= htmlspecialchars($row['seksi']); ?></span>
                </div>
                <div class="id-field">
                  <span class="id-field-label">Nomor Locker</span>
                  <span class="id-field-value"><span class="locker-pill"><?= htmlspecialchars($row['nomor_locker']); ?></span></span>
                </div>
                <div class="id-field">
                  <span class="id-field-label">PIN Locker</span>
                  <span class="id-field-value">
                    <?php if (!empty($row['no_pin'])): ?>
                      <span class="pin-display"><?= htmlspecialchars($row['no_pin']); ?></span>
                    <?php else: ?>
                      <span style="color: var(--text-muted); font-weight: 400; font-style: italic;">-</span>
                    <?php endif; ?>
                  </span>
                </div>
                <div class="id-field">
                  <span class="id-field-label">Gender Locker</span>
                  <span class="id-field-value">
                    <span class="badge-gender-sm <?= ($row['locker_gender'] === 'Laki-laki') ? 'pria' : 'wanita'; ?>">
                      <?= htmlspecialchars($row['locker_gender']); ?>
                    </span>
                  </span>
                </div>
                <div class="id-field">
                  <span class="id-field-label">Status Locker</span>
                  <span class="id-field-value"><?= $lockerBadge; ?></span>
                </div>
                <div class="id-field">
                  <span class="id-field-label">Tanggal Mulai</span>
                  <span class="id-field-value"><?= date('d M Y', strtotime($row['mulai'])); ?></span>
                </div>
                <div class="id-field">
                  <span class="id-field-label">Tanggal Selesai</span>
                  <span class="id-field-value">
                    <?php if ($row['selesai'] && substr($row['selesai'], 0, 4) !== '0000'): ?>
                      <?= date('d M Y', strtotime($row['selesai'])); ?>
                    <?php else: ?>
                      <span style="color: var(--text-muted); font-weight: 400; font-style: italic;">-</span>
                    <?php endif; ?>
                  </span>
                </div>
              </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="3" y="3" width="18" height="18" rx="2"></rect>
            <line x1="9" y1="3" x2="9" y2="21"></line>
          </svg>
          <h3>Tidak Ada Data Locker</h3>
          <p>Anda belum memiliki penempatan locker. Silakan hubungi admin untuk peminjaman locker.</p>
        </div>
        <?php endif; ?>
      </section>
    </main>
  </div>

  <!-- Export PDF Function -->
  <script>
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
