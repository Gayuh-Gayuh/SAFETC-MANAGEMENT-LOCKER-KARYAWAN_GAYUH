<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TACI Locker Control — Penempatan Loker <?= htmlspecialchars($page_title_suffix); ?></title>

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
        --primary: #b97c1b;
        --primary-soft: #fbf3e4;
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

      .gender-nav-pills {
        display: inline-flex;
        background: #e2e8f0;
        padding: 3px;
        border-radius: 8px;
        gap: 2px;
      }
      .gender-nav-pill {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        text-decoration: none;
        transition: all 0.2s ease;
      }
      .gender-nav-pill:hover {
        color: var(--text-main);
      }
      .gender-nav-pill.active {
        background: #ffffff;
        color: var(--text-main);
        box-shadow: 0 1px 2px rgba(0,0,0,0.08);
      }

      .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
      }
      @media (max-width: 1000px) {
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
      }
      @media (max-width: 580px) {
        .stat-grid { grid-template-columns: 1fr; }
      }

      .kpi-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
      }
      .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
      }
      .kpi-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
      }
      .kpi-label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-muted);
      }
      .kpi-icon-wrap {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .c-total .kpi-icon-wrap { background: #f1f5f9; color: #475569; }
      .c-aktif .kpi-icon-wrap { background: var(--success-soft); color: var(--success); }
      .c-berakhir .kpi-icon-wrap { background: var(--amber-soft); color: var(--amber); }
      .c-tersedia .kpi-icon-wrap { background: var(--primary-soft); color: var(--primary); }

      .kpi-value {
        font-size: 26px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.15;
      }
      .kpi-sub {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 4px;
      }

      .table-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 24px;
        box-shadow: var(--shadow-sm);
      }

      table.table {
        margin-bottom: 0;
      }
      table.table thead th {
        background: #f8fafc;
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid var(--border-color);
        padding: 12px 14px;
      }
      table.table tbody td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 13.5px;
      }
      .clickable-row {
        cursor: pointer;
        transition: background-color 0.15s ease;
      }
      .clickable-row:hover {
        background-color: #f8fafc !important;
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

      .locker-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-family: 'IBM Plex Mono', monospace;
        font-weight: 600;
        font-size: 12px;
        color: #92400e;
        background: #fbf3e4;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #e8d5b0;
      }

      .npk-pill {
        display: inline-block;
        font-family: 'IBM Plex Mono', monospace;
        font-size: 11.5px;
        color: var(--text-muted);
      }

      .btn-action-edit {
        display: inline-block;
        padding: 4px 10px;
        background: #fbf3e4;
        color: #b97c1b;
        border: 1px solid #e8d5b0;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s;
        margin-right: 4px;
      }
      .btn-action-edit:hover {
        background: #b97c1b;
        color: #ffffff;
      }

      .btn-action-delete {
        display: inline-block;
        padding: 4px 10px;
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s;
      }
      .btn-action-delete:hover {
        background: #dc2626;
        color: #ffffff;
      }

      .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
      }
      .detail-item-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 0.04em;
        margin-bottom: 2px;
      }
      .detail-item-val {
        font-size: 14.5px;
        font-weight: 600;
        color: var(--text-main);
      }
    </style>
</head>
<body>
  <div class="app">
    <?php $this->load->view('layout/sidebar'); ?>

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
            <?php if ($gender_type === 'pria'): ?>
              <a href="<?= site_url('locker_pria?gender=Laki-laki'); ?>" class="gender-nav-pill <?= ($filter_gender === 'Laki-laki') ? 'active' : ''; ?>">Pria</a>
              <a href="<?= site_url('locker_pria?gender=Semua'); ?>" class="gender-nav-pill <?= ($filter_gender === 'Semua') ? 'active' : ''; ?>">Semua</a>
            <?php else: ?>
              <a href="<?= site_url('locker_wanita?gender=Perempuan'); ?>" class="gender-nav-pill <?= ($filter_gender === 'Perempuan') ? 'active' : ''; ?>">Wanita</a>
              <a href="<?= site_url('locker_wanita?gender=Semua'); ?>" class="gender-nav-pill <?= ($filter_gender === 'Semua') ? 'active' : ''; ?>">Semua</a>
            <?php endif; ?>
          </div>
        </div>
      </header>

      <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= $this->session->flashdata('success'); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= $this->session->flashdata('error'); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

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

        <?php $base_action = ($gender_type === 'pria') ? site_url('locker_pria') : site_url('locker_wanita'); ?>

        <!-- Search & Filter Controls -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
          <form method="GET" action="<?= $base_action; ?>" class="d-flex gap-2 flex-wrap" style="flex: 1; min-width: 200px;">
            <input type="hidden" name="gender" value="<?= htmlspecialchars($filter_gender); ?>">
            <input type="hidden" name="per_page" value="<?= htmlspecialchars($items_per_page); ?>">
            <input type="text" name="search" value="<?= htmlspecialchars($search); ?>"
                   placeholder="Cari nama, NPK, seksi, atau no. loker..."
                   style="flex: 1; min-width: 250px; padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 6px; font-size: 13px; outline: none;">
            <button type="submit" style="padding: 8px 16px; background: var(--primary); color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
              Cari
            </button>
            <?php if (!empty($search)): ?>
              <a href="<?= $base_action . '?gender=' . urlencode($filter_gender) . '&per_page=' . urlencode($items_per_page); ?>"
                 style="padding: 8px 16px; background: #f1f5f9; color: var(--text-muted); border: 1px solid var(--border-color); border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">
                Reset
              </a>
            <?php endif; ?>
          </form>

          <div class="d-flex align-items-center gap-2">
            <span style="font-size: 13px; color: var(--text-muted);">Tampilkan:</span>
            <select onchange="window.location.href='<?= $base_action; ?>?gender=<?= urlencode($filter_gender); ?>&per_page='+this.value+'&search=<?= urlencode($search); ?>'"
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
              if (!empty($assignments)) {
                $no = $offset + 1;
                foreach ($assignments as $item) {
                  $isEnded = !empty($item['selesai']) && strpos($item['selesai'], '0000-00-00') !== 0;
                  $assignmentStatus  = $isEnded ? 'Berakhir' : 'Aktif';
                  $lockerStatus = $item['locker_status'] ?? 'Tersedia';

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
                      <a href="<?= site_url('locker/edit_penempatan/' . $item['id']); ?>" class="btn-action-edit">Edit</a>
                      <a href="<?= site_url('locker/hapus_penempatan/' . $item['id']); ?>" class="btn-action-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data penempatan ID <?= $item['id']; ?>?')">Hapus</a>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php
                }
              } else {
              ?>
                <tr>
                  <td colspan="<?= ($role === 'Admin') ? 9 : 8; ?>" style="text-align:center; padding: 30px; color: var(--text-muted);">
                    Tidak ada data penempatan loker yang ditemukan.
                  </td>
                </tr>
              <?php } ?>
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
                  <a class="page-link" href="<?= $base_action . '?' . $params . '&page=1'; ?>" style="color: var(--text-main); border-color: var(--border-color);">Pertama</a>
                </li>
                <li class="page-item">
                  <a class="page-link" href="<?= $base_action . '?' . $params . '&page=' . ($page - 1); ?>" style="color: var(--text-main); border-color: var(--border-color);">&lt;</a>
                </li>
              <?php else: ?>
                <li class="page-item disabled">
                  <span class="page-link" style="color: var(--text-muted); border-color: var(--border-color);">Pertama</span>
                </li>
                <li class="page-item disabled">
                  <span class="page-link" style="color: var(--text-muted); border-color: var(--border-color);">&lt;</span>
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
                    <a class="page-link" href="<?= $base_action . '?' . $params . '&page=' . $i; ?>" style="color: var(--text-main); border-color: var(--border-color);"><?= $i; ?></a>
                  <?php endif; ?>
                </li>
              <?php endfor; ?>

              <?php if ($page < $total_pages): ?>
                <li class="page-item">
                  <a class="page-link" href="<?= $base_action . '?' . $params . '&page=' . ($page + 1); ?>" style="color: var(--text-main); border-color: var(--border-color);">&gt;</a>
                </li>
                <li class="page-item">
                  <a class="page-link" href="<?= $base_action . '?' . $params . '&page=' . $total_pages; ?>" style="color: var(--text-main); border-color: var(--border-color);">Terakhir</a>
                </li>
              <?php else: ?>
                <li class="page-item disabled">
                  <span class="page-link" style="color: var(--text-muted); border-color: var(--border-color);">&gt;</span>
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
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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

      if (tbody) {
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
      }
    });

    // Export PDF Function — Kop surat PT TACI, 2 lembar, tanda tangan Manager GA
    function exportToPDF() {
      const logoSrc = '<?= base_url('assets/logo_taci.png'); ?>';
      const logoPreload = new Image();
      logoPreload.src = logoSrc;

      function runExport() {
      const pdfContainer = document.createElement('div');
      pdfContainer.style.width = '148mm';
      pdfContainer.style.fontFamily = 'Arial, sans-serif';
      pdfContainer.style.fontSize = '11px';
      pdfContainer.style.color = '#1e293b';
      pdfContainer.style.background = '#ffffff';

      const dateStr = new Date().toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      });

      const thStyle = 'border:1px solid #cbd5e1;padding:5px 7px;font-size:10px;font-weight:bold;text-align:center;background:#f1f5f9;';
      const tdStyle = 'border:1px solid #cbd5e1;padding:5px 7px;font-size:10.5px;';

      function buildLetterhead(lembar) {
        const kop = document.createElement('div');
        kop.style.cssText = 'display:flex;justify-content:space-between;align-items:flex-start;padding-bottom:10px;border-bottom:2px solid #1e293b;margin-bottom:14px;';

        const left = document.createElement('div');
        left.style.cssText = 'display:flex;align-items:center;gap:12px;';

        const logo = document.createElement('img');
        logo.src = logoSrc;
        logo.style.cssText = 'height:44px;width:auto;max-width:90px;object-fit:contain;flex:none;';
        left.appendChild(logo);

        const nameWrap = document.createElement('div');
        nameWrap.innerHTML =
          '<div style="font-size:19px;font-weight:bold;letter-spacing:0.5px;">PT TACI</div>' +
          '<div style="font-size:10.5px;color:#64748b;">GENERAL AFFAIRS (GA) &middot; MANAJEMEN LOKER</div>';
        left.appendChild(nameWrap);
        kop.appendChild(left);

        const right = document.createElement('div');
        right.style.textAlign = 'right';
        right.innerHTML =
          '<div style="font-size:11px;font-weight:bold;">Lembar ' + lembar + ' dari 2</div>' +
          '<div style="font-size:10.5px;color:#64748b;margin-top:2px;">Tanggal: ' + dateStr + '</div>';
        kop.appendChild(right);

        return kop;
      }

      function buildPage(isFirst) {
        const page = document.createElement('div');
        page.style.cssText = 'min-height:228mm;box-sizing:border-box;' + (isFirst ? 'page-break-after:always;' : '');
        page.appendChild(buildLetterhead(isFirst ? 1 : 2));
        return page;
      }

      function makeTable(headers, rows) {
        const table = document.createElement('table');
        table.style.cssText = 'width:100%;border-collapse:collapse;margin-bottom:10px;';
        let html = '<thead><tr>';
        headers.forEach(function(h, i) {
          html += '<th style="' + thStyle + (i === 0 ? 'text-align:left;' : '') + '">' + h + '</th>';
        });
        html += '</tr></thead><tbody>';
        rows.forEach(function(r) {
          html += '<tr>';
          r.forEach(function(c, i) {
            html += '<td style="' + tdStyle + (i === 0 ? 'font-weight:bold;' : 'text-align:center;') + '">' + c + '</td>';
          });
          html += '</tr>';
        });
        html += '</tbody>';
        table.innerHTML = html;
        return table;
      }

      // ================= LEMBAR 1 =================
      const page1 = buildPage(true);

      const title = document.createElement('div');
      title.style.cssText = 'text-align:center;margin-bottom:4px;';
      title.innerHTML =
        '<div style="font-size:15px;font-weight:bold;letter-spacing:1px;">LAPORAN STATISTIK PENGGUNAAN LOKER</div>' +
        '<div style="font-size:11px;color:#64748b;margin-top:3px;">Kategori: <?= htmlspecialchars($page_title_suffix); ?> &middot; Per tanggal ' + dateStr + '</div>';
      page1.appendChild(title);

      const sub1 = document.createElement('div');
      sub1.style.cssText = 'font-size:11px;font-weight:bold;margin:10px 0 4px;color:#1e293b;';
      sub1.textContent = 'Tabel 1. Statistik Kapasitas Loker';
      page1.appendChild(sub1);

      page1.appendChild(makeTable(
        ['Kategori', 'Total Kapasitas', 'Terisi (Aktif)', 'Kosong', 'Perlu Perhatian'],
        [
          ['Laki-laki', <?= $stats_data['Laki-laki']['total'] ?? 0; ?>, <?= $stats_data['Laki-laki']['terisi'] ?? 0; ?>, <?= $stats_data['Laki-laki']['kosong'] ?? 0; ?>, <?= $stats_data['Laki-laki']['perlu_perhatian'] ?? 0; ?>],
          ['Perempuan', <?= $stats_data['Perempuan']['total'] ?? 0; ?>, <?= $stats_data['Perempuan']['terisi'] ?? 0; ?>, <?= $stats_data['Perempuan']['kosong'] ?? 0; ?>, <?= $stats_data['Perempuan']['perlu_perhatian'] ?? 0; ?>],
          ['TOTAL', <?= ($stats_data['Laki-laki']['total'] ?? 0) + ($stats_data['Perempuan']['total'] ?? 0); ?>, <?= ($stats_data['Laki-laki']['terisi'] ?? 0) + ($stats_data['Perempuan']['terisi'] ?? 0); ?>, <?= ($stats_data['Laki-laki']['kosong'] ?? 0) + ($stats_data['Perempuan']['kosong'] ?? 0); ?>, <?= ($stats_data['Laki-laki']['perlu_perhatian'] ?? 0) + ($stats_data['Perempuan']['perlu_perhatian'] ?? 0); ?>]
        ]
      ));

      const seksiData = [
        <?php
        if (!empty($seksi_data)) {
          foreach($seksi_data as $seksi) {
            echo "{seksi: '" . htmlspecialchars($seksi['seksi']) . "', total: " . (int)$seksi['total'] . "},";
          }
        }
        ?>
      ];
      const seksiTotal = seksiData.reduce(function(s, d) { return s + d.total; }, 0);

      const sub2 = document.createElement('div');
      sub2.style.cssText = 'font-size:11px;font-weight:bold;margin:10px 0 4px;color:#1e293b;';
      sub2.textContent = 'Tabel 2. Pengguna Locker Berdasarkan Seksi';
      page1.appendChild(sub2);

      if (seksiData.length === 0) {
        const empty = document.createElement('div');
        empty.style.cssText = 'text-align:center;color:#64748b;padding:12px;border:1px solid #cbd5e1;';
        empty.textContent = 'Tidak ada data';
        page1.appendChild(empty);
      } else {
        // Gabungkan seksi yang memiliki jumlah pengguna sama
        const groups = [];
        const groupIndex = {};
        seksiData.forEach(function(item) {
          if (groupIndex[item.total] === undefined) {
            groupIndex[item.total] = groups.length;
            groups.push({ total: item.total, names: [] });
          }
          groups[groupIndex[item.total]].names.push(item.seksi);
        });
        groups.sort(function(a, b) { return b.total - a.total; });

        const rows = groups.map(function(g, idx) {
          const pct = seksiTotal > 0 ? ((g.total / seksiTotal) * 100).toFixed(1) : '0.0';
          return [idx + 1, g.names.join(', '), g.total, pct + '%'];
        });
        page1.appendChild(makeTable(
          ['No', 'Seksi', 'Jumlah Pengguna', 'Persentase'],
          rows
        ));
      }

      // ================= LEMBAR 2 =================
      const page2 = buildPage(false);

      const sub3 = document.createElement('div');
      sub3.style.cssText = 'font-size:11px;font-weight:bold;margin-bottom:4px;color:#1e293b;';
      sub3.textContent = 'Tabel 3. Ringkasan Status Penempatan Loker';
      page2.appendChild(sub3);

      page2.appendChild(makeTable(
        ['Status', 'Jumlah', 'Keterangan'],
        [
          ['Penempatan Aktif', <?= $kpi_data['total_aktif'] ?? 0; ?>, 'Karyawan sedang menggunakan loker'],
          ['Riwayat Berakhir', <?= $kpi_data['total_berakhir'] ?? 0; ?>, 'Kunci loker telah dikembalikan'],
          ['Total Penempatan', <?= $kpi_data['total_assignments'] ?? 0; ?>, 'Seluruh data riwayat tercatat'],
          ['Kapasitas Loker', <?= $total_cap ?? 0; ?>, 'Total unit loker tersedia'],
          ['Loker Kosong', <?= $total_kosong ?? 0; ?>, 'Loker belum ditempati']
        ]
      ));

      const catatan = document.createElement('div');
      catatan.style.cssText = 'font-size:11px;color:#64748b;margin-top:10px;font-style:italic;';
      catatan.textContent = 'Laporan ini merangkum statistik penggunaan loker PT TACI per tanggal ' + dateStr + '.';
      page2.appendChild(catatan);

      const ttd = document.createElement('div');
      ttd.style.cssText = 'margin-top:22mm;text-align:right;';
      ttd.innerHTML =
        '<div>Mengetahui,</div>' +
        '<div style="margin-top:45px;">( ............................................... )</div>' +
        '<div style="font-weight:bold;">Manager GA</div>' +
        '<div style="font-size:11px;color:#64748b;">General Affairs &middot; PT TACI</div>' +
        '<div style="margin-top:8px;">Tanggal: ' + dateStr + '</div>';
      page2.appendChild(ttd);

      pdfContainer.appendChild(page1);
      pdfContainer.appendChild(page2);

      const opt = {
        margin: [30, 30, 30, 30],
        filename: 'laporan_statistik_locker_' + new Date().toISOString().split('T')[0] + '.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        pagebreak: { mode: ['css', 'legacy'] }
      };

      html2pdf().set(opt).from(pdfContainer).save();
      }

      if (logoPreload.complete) {
        runExport();
      } else {
        logoPreload.onload = runExport;
        logoPreload.onerror = runExport;
      }
    }
  </script>
</body>
</html>
