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
        background: #f8fafc;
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
        color: #92400e;
        background: #fbf3e4;
        border: 1px dashed #e8d5b0;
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

      .id-card-actions {
        padding: 0 18px 16px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
      }
      .btn-report {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--danger-soft);
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.15s ease;
      }
      .btn-report:hover {
        background: #fee2e2;
      }
      .report-pending-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: #b45309;
        background: var(--amber-soft);
        border: 1px solid #fde68a;
        padding: 5px 10px;
        border-radius: 999px;
      }

      /* Modal Laporan Kerusakan */
      .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 16px;
      }
      .modal-overlay.active {
        display: flex;
      }
      .modal-content {
        background: #fff;
        border-radius: 12px;
        max-width: 460px;
        width: 100%;
        box-shadow: var(--shadow-md);
        overflow: hidden;
      }
      .modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      .modal-header h3 {
        margin: 0;
        font-size: 15.5px;
        font-weight: 700;
        color: var(--text-main);
      }
      .modal-close {
        background: none;
        border: none;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        color: var(--text-muted);
      }
      .modal-body {
        padding: 18px 20px;
      }
      .modal-body label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
      }
      .modal-body select,
      .modal-body textarea {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--text-main);
        background: #fff;
      }
      .modal-body select:focus,
      .modal-body textarea:focus {
        outline: none;
        border-color: var(--primary);
      }
      .modal-body .mb-3 {
        margin-bottom: 14px;
      }
      .modal-body input[type="file"] {
        width: 100%;
        padding: 8px 10px;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        background: #f8fafc;
      }
      .foto-preview {
        display: none;
        margin-top: 10px;
        text-align: center;
      }
      .foto-preview img {
        max-width: 100%;
        max-height: 180px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
      }
      .foto-hint {
        font-size: 11.5px;
        color: var(--text-muted);
        margin-top: 4px;
      }
      .modal-footer {
        padding: 14px 20px;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
      }
      .btn-modal-secondary {
        background: #fff;
        border: 1px solid #cbd5e1;
        color: #475569;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
      }
      .btn-modal-primary {
        background: #b91c1c;
        border: none;
        color: #fff;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
      }
      .btn-modal-primary:hover {
        background: #991b1b;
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
          <h1>Locker Pribadi</h1>
          <p>Lihat status dan riwayat locker milik Anda berdasarkan NPK: <strong><?= htmlspecialchars($npk_log); ?></strong></p>
        </div>
      </header>

      <?php if ($this->input->get('status') === 'request_terkirim' || $this->session->flashdata('status') === 'request_terkirim'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          Permintaan loker berhasil diajukan! Silakan menunggu persetujuan admin.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('status') === 'laporan_terkirim'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          Laporan kerusakan berhasil dikirim ke admin. Permintaan locker pengganti sedang diproses.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php elseif ($this->session->flashdata('status') === 'laporan_gagal'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          Laporan kerusakan gagal dikirim. Pastikan locker masih aktif dan belum ada laporan pending.
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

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
            <a href="<?= site_url('tambah_locker'); ?>" class="btn-action-primary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <rect x="4" y="3" width="16" height="18" rx="1"></rect>
                  <line x1="4" y1="12" x2="20" y2="12"></line>
                </svg>
                <span>Ajukan Loker</span>
            </a>
          </div>
        </div>

        <?php if (!empty($personal_lockers)): ?>
        <?php
          $report_map = [];
          foreach (($damage_reports ?? []) as $rep) {
              if ($rep['status'] === 'pending') {
                  $report_map[$rep['assignment_id']] = $rep;
              }
          }
        ?>
        <div class="locker-grid">
            <?php foreach ($personal_lockers as $row): ?>
            <?php
              $is_aktif = ($row['selesai'] === NULL ||
                          (strtotime($row['selesai']) !== false &&
                           (substr($row['selesai'], 0, 4) === '0000' ||
                            strtotime($row['selesai']) >= time())));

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
              <?php if ($is_aktif): ?>
              <div class="id-card-actions">
                <?php if (isset($report_map[$row['id']])): ?>
                  <span class="report-pending-badge">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                      <circle cx="12" cy="12" r="10"></circle>
                      <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    Laporan kerusakan terkirim — menunggu admin
                  </span>
                  <?php if (!empty($report_map[$row['id']]['foto'])): ?>
                    <a href="<?= base_url('assets/uploads/' . $report_map[$row['id']]['foto']); ?>"
                       target="_blank"
                       style="display:inline-flex;align-items:center;gap:5px;font-size:11.5px;font-weight:600;color:#2563eb;text-decoration:none;">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                      </svg>
                      Lihat Foto
                    </a>
                  <?php endif; ?>
                <?php else: ?>
                  <button type="button" class="btn-report"
                          onclick='openReportModal(<?= (int)$row["id"]; ?>, <?= json_encode($row["nomor_locker"] ?? "-"); ?>)'>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                      <line x1="12" y1="9" x2="12" y2="13"></line>
                      <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <span>Laporkan Kerusakan</span>
                  </button>
                <?php endif; ?>
              </div>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="3" y="3" width="18" height="18" rx="2"></rect>
            <line x1="9" y1="3" x2="9" y2="21"></line>
          </svg>
          <h3>Tidak Ada Data Locker</h3>
          <p>Anda belum memiliki penempatan locker. Silakan ajukan permintaan locker.</p>
        </div>
        <?php endif; ?>
      </section>
    </main>
  </div>

  <!-- Modal Laporan Kerusakan -->
  <div class="modal-overlay" id="reportModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Laporkan Kerusakan Locker</h3>
        <button type="button" class="modal-close" onclick="closeReportModal()">&times;</button>
      </div>
      <form method="POST" action="<?= site_url('locker_pribadi/lapor'); ?>" enctype="multipart/form-data">
        <input type="hidden" name="assignment_id" id="reportAssignmentId">
        <div class="modal-body">
          <p style="margin: 0 0 14px; font-size: 13px; color: var(--text-muted);">
            Locker: <strong id="reportLockerInfo" style="color: var(--text-main);"></strong>
            — laporkan kerusakan ke admin untuk diproses dan diganti.
          </p>
          <div class="mb-3">
            <label for="alasan">Alasan Kerusakan</label>
            <select name="alasan" id="alasan" required>
              <option value="">— Pilih alasan —</option>
              <option value="Kunci Rusak">Kunci Rusak</option>
              <option value="Kunci Hilang">Kunci Hilang</option>
              <option value="Locker Jebol">Locker Jebol</option>
              <option value="Pintu Rusak">Pintu Rusak</option>
              <option value="Body Penyok">Body Penyok</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="3" placeholder="Jelaskan detail kerusakan..." required></textarea>
          </div>
          <div class="mb-3">
            <label for="foto">Foto Kerusakan (opsional)</label>
            <input type="file" name="foto" id="foto" accept="image/jpeg,image/png" required>
            <div class="foto-hint">Format JPG/PNG, maksimal 2MB</div>
            <div class="foto-preview" id="fotoPreview">
              <img id="fotoPreviewImg" alt="Preview foto kerusakan">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-modal-secondary" onclick="closeReportModal()">Batal</button>
          <button type="submit" class="btn-modal-primary">Kirim Laporan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openReportModal(assignmentId, nomorLocker) {
      document.getElementById('reportAssignmentId').value = assignmentId;
      document.getElementById('reportLockerInfo').textContent = nomorLocker;
      document.getElementById('reportModal').classList.add('active');
    }
    function closeReportModal() {
      document.getElementById('reportModal').classList.remove('active');
    }
    document.getElementById('foto').addEventListener('change', function(e) {
      const file = e.target.files[0];
      const preview = document.getElementById('fotoPreview');
      const img = document.getElementById('fotoPreviewImg');
      if (file) {
        img.src = URL.createObjectURL(file);
        preview.style.display = 'block';
      } else {
        preview.style.display = 'none';
      }
    });
    document.getElementById('reportModal').addEventListener('click', function(e) {
      if (e.target === this) closeReportModal();
    });
  </script>
</body>
</html>
