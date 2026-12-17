<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Loker - TACI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", system-ui, sans-serif;
        }

        body {
            background: #f8fafc;
            color: #1e293b;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            padding: 30px 36px 60px;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
        }

        .table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        th {
            text-align: left;
            padding: 10px 12px;
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .mono {
            font-family: 'IBM Plex Mono', monospace;
            font-weight: 600;
        }

        .status-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .status-form select {
            padding: 6px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
            background: #fff;
        }

        .status-form button {
            padding: 6px 12px;
            background: #1b222c;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .status-form button:hover {
            background: #2a3443;
        }

        .badge-status {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
        }
        .badge-status.kosong { background: #ecfdf5; color: #047857; }
        .badge-status.rusak { background: #fef2f2; color: #dc2626; }
        .badge-status.diperbaiki { background: #fffbeb; color: #b45309; }
        .badge-status.terisi { background: #eff6ff; color: #1d4ed8; }

        .filter-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .filter-bar label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .filter-bar select {
            padding: 7px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
            color: #1e293b;
        }

        .filter-bar button {
            padding: 7px 14px;
            background: #1b222c;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .filter-bar button:hover {
            background: #2a3443;
        }

        tr.clickable-row {
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        tr.clickable-row:hover {
            background-color: #f8fafc;
        }

        /* Modal Riwayat Pengguna */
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
            max-width: 520px;
            width: 100%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.2);
        }
        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h3 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #1e293b;
        }
        .modal-close {
            background: none;
            border: none;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            color: #64748b;
        }
        .modal-body {
            padding: 18px 20px;
        }
        .riwayat-section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin: 14px 0 8px;
        }
        .riwayat-section-title:first-child {
            margin-top: 0;
        }
        .user-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .user-card.current {
            border-color: #10b981;
            background: #ecfdf5;
        }
        .user-info .nama {
            font-weight: 600;
            font-size: 14px;
            color: #1e293b;
        }
        .user-info .meta {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }
        .periode {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
        }
        .periode .selesai-label {
            color: #047857;
        }
        .empty-riwayat {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            padding: 16px 0;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }

        .empty-state h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="app">
        <?php $this->load->view('layout/sidebar'); ?>

        <main class="main-content">
            <div class="page-header">
                <h1>Daftar Loker</h1>
                <p>Daftar seluruh locker beserta statusnya dan pengeditan status</p>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($this->session->flashdata('success')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($this->session->flashdata('error')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="filter-bar">
                <form method="GET" action="<?= site_url('locker_tidak_terpakai'); ?>" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    <label for="status">Filter Status</label>
                    <select name="status" id="status" onchange="this.form.submit()">
                        <?php
                            $filter_options = [
                                'Semua'       => 'Semua Status',
                                'Kosong'      => 'Kosong',
                                'Rusak'       => 'Rusak',
                                'Diperbaiki'  => 'Diperbaiki',
                                'Terisi'      => 'Terisi',
                                'unused'      => 'Tidak Terpakai (Kosong/Rusak/Diperbaiki)'
                            ];
                            foreach ($filter_options as $val => $label) {
                                $selected = ($filter === $val) ? 'selected' : '';
                                echo '<option value="' . $val . '" ' . $selected . '>' . htmlspecialchars($label) . '</option>';
                            }
                        ?>
                    </select>
                    <noscript><button type="submit">Terapkan</button></noscript>
                </form>
                <span style="font-size:12.5px; color:#64748b;">
                    Kosong: <strong><?= (int)($status_counts['Kosong'] ?? 0); ?></strong>
                    &middot; Rusak: <strong><?= (int)($status_counts['Rusak'] ?? 0); ?></strong>
                    &middot; Diperbaiki: <strong><?= (int)($status_counts['Diperbaiki'] ?? 0); ?></strong>
                    &middot; Terisi: <strong><?= (int)($status_counts['Terisi'] ?? 0); ?></strong>
                </span>
            </div>

            <div class="table-card">
                <?php if (!empty($lockers)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Locker</th>
                            <th>Gender</th>
                            <th>Kode</th>
                            <th>PIN</th>
                            <th>Status Saat Ini</th>
                            <th>Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($lockers as $locker): ?>
                        <?php
                            $st = $locker['status'];
                            $st_class = strtolower(str_replace(' ', '-', $st));
                        ?>
                        <tr class="clickable-row" data-locker-id="<?= (int)$locker['id']; ?>">
                            <td><?= $no++; ?></td>
                            <td><span class="mono"><?= htmlspecialchars($locker['nomor_locker']); ?></span></td>
                            <td><?= htmlspecialchars($locker['gender']); ?></td>
                            <td><?= htmlspecialchars($locker['kode'] ?? '-'); ?></td>
                            <td><span class="mono"><?= htmlspecialchars($locker['no_pin'] ?? '-'); ?></span></td>
                            <td><span class="badge-status <?= $st_class; ?>"><?= htmlspecialchars($st); ?></span></td>
                            <td>
                                <form method="POST" action="<?= site_url('locker/update_status'); ?>" class="status-form">
                                    <input type="hidden" name="locker_id" value="<?= (int)$locker['id']; ?>">
                                    <select name="status">
                                        <?php foreach (['Kosong', 'Rusak', 'Diperbaiki', 'Terisi'] as $opt): ?>
                                            <option value="<?= $opt; ?>" <?= ($opt === $st) ? 'selected' : ''; ?>><?= $opt; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <h3>Tidak Ada Data</h3>
                    <p>
                        <?php if (($filter ?? 'Semua') === 'unused'): ?>
                            Semua locker saat ini berstatus Terisi atau belum ada data locker.
                        <?php else: ?>
                            Tidak ada locker dengan status yang dipilih.
                        <?php endif; ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Modal Riwayat Pengguna Locker -->
    <div class="modal-overlay" id="riwayatModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="riwayatTitle">Riwayat Pengguna Locker</h3>
                <button type="button" class="modal-close" onclick="closeRiwayatModal()">&times;</button>
            </div>
            <div class="modal-body" id="riwayatBody">
                <div class="empty-riwayat">Memuat data...</div>
            </div>
        </div>
    </div>

    <script>
        function fmtDate(d) {
            if (!d) return '-';
            const dt = new Date(String(d).replace(' ', 'T'));
            if (isNaN(dt)) return '-';
            return dt.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        }

        function isActiveRow(selesai) {
            if (!selesai) return true;
            const s = String(selesai);
            if (s.substr(0, 4) === '0000') return true;
            const t = new Date(s.replace(' ', 'T'));
            return !isNaN(t) && t >= new Date();
        }

        function openRiwayatModal(lockerId) {
            const modal = document.getElementById('riwayatModal');
            const body = document.getElementById('riwayatBody');
            document.getElementById('riwayatTitle').textContent = 'Riwayat Pengguna Locker';
            body.innerHTML = '<div class="empty-riwayat">Memuat data...</div>';
            modal.classList.add('active');

            fetch('<?= site_url('locker/riwayat'); ?>/' + lockerId)
                .then(r => r.json())
                .then(data => {
                    if (!data.success) {
                        body.innerHTML = '<div class="empty-riwayat">' + (data.message || 'Gagal memuat data') + '</div>';
                        return;
                    }

                    document.getElementById('riwayatTitle').textContent =
                        'Locker ' + data.locker.nomor_locker + ' — Status: ' + data.locker.status;

                    let html = '';

                    // Pengguna saat ini
                    html += '<div class="riwayat-section-title">Pengguna Saat Ini</div>';
                    if (data.current) {
                        const c = data.current;
                        html += '<div class="user-card current">' +
                            '<div class="user-info">' +
                                '<div class="nama">' + escapeHtml(c.nama || '-') + '</div>' +
                                '<div class="meta">NPK: ' + escapeHtml(c.npk_emp || '-') + ' &middot; ' + escapeHtml(c.seksi || '-') + '</div>' +
                            '</div>' +
                            '<div class="periode">' + fmtDate(c.mulai) + ' &mdash; <span class="selesai-label">Sekarang</span></div>' +
                        '</div>';
                    } else {
                        html += '<div class="empty-riwayat">Tidak ada pengguna saat ini</div>';
                    }

                    // Pengguna sebelumnya
                    html += '<div class="riwayat-section-title">Riwayat Pengguna Sebelumnya</div>';
                    if (data.previous && data.previous.length > 0) {
                        data.previous.forEach(function(p) {
                            const aktif = isActiveRow(p.selesai);
                            html += '<div class="user-card">' +
                                '<div class="user-info">' +
                                    '<div class="nama">' + escapeHtml(p.nama || '-') + '</div>' +
                                    '<div class="meta">NPK: ' + escapeHtml(p.npk_emp || '-') + ' &middot; ' + escapeHtml(p.seksi || '-') + '</div>' +
                                '</div>' +
                                '<div class="periode">' + fmtDate(p.mulai) + ' &mdash; ' +
                                    (aktif ? '<span class="selesai-label">Sekarang</span>' : fmtDate(p.selesai)) +
                                '</div>' +
                            '</div>';
                        });
                    } else {
                        html += '<div class="empty-riwayat">Belum ada riwayat pengguna sebelumnya</div>';
                    }

                    body.innerHTML = html;
                })
                .catch(() => {
                    body.innerHTML = '<div class="empty-riwayat">Gagal memuat data. Periksa koneksi.</div>';
                });
        }

        function closeRiwayatModal() {
            document.getElementById('riwayatModal').classList.remove('active');
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, function(m) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
            });
        }

        document.querySelectorAll('tr.clickable-row').forEach(function(row) {
            row.addEventListener('click', function(e) {
                if (e.target.closest('form, button, select, input, a')) return;
                openRiwayatModal(row.dataset.lockerId);
            });
        });

        document.getElementById('riwayatModal').addEventListener('click', function(e) {
            if (e.target === this) closeRiwayatModal();
        });
    </script>
</body>
</html>
