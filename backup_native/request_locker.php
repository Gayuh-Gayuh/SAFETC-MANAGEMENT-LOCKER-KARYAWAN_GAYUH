<?php
include("config.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header('location:login.php');
    exit;
}

$role = $_SESSION['role'] ?? '';

// Hanya admin yang bisa akses
if ($role !== 'Admin') {
    header('location:dashboard.php');
    exit;
}

// Query semua request pending
$sql_requests = "
    SELECT
        r.id,
        r.employees_id,
        r.locker_id,
        r.seksi,
        r.gender,
        r.status,
        r.tanggal_request,
        r.catatan,
        e.npk_emp,
        e.nama AS nama_karyawan
    FROM request_locker r
    LEFT JOIN employees e ON r.employees_id = e.id
    WHERE r.status = 'pending'
    ORDER BY r.tanggal_request DESC
";
$query_requests = mysqli_query($db, $sql_requests);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Locker - TACI</title>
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

        .request-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .request-title {
            font-weight: 600;
            font-size: 16px;
        }

        .request-date {
            color: #64748b;
            font-size: 13px;
        }

        .request-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }

        .info-item label {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .info-item span {
            font-weight: 500;
            font-size: 14px;
        }

        .request-actions {
            display: flex;
            gap: 12px;
        }

        .btn-approve {
            background: #10b981;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-approve:hover {
            background: #059669;
        }

        .btn-reject {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-reject:hover {
            background: #dc2626;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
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
            color: #1e293b;
            margin-bottom: 8px;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 8px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            display: flex;
            flex-direction: column;
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .modal-body {
            padding: 20px;
            overflow-y: auto;
            flex: 1;
            min-height: 0;
        }

        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-shrink: 0;
        }

        .locker-option {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .locker-option:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .locker-option.selected {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="app">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <div class="page-header">
                <h1>Request Locker</h1>
                <p>Daftar permintaan locker yang menunggu persetujuan</p>
            </div>

            <?php if (mysqli_num_rows($query_requests) > 0): ?>
                <?php while ($request = mysqli_fetch_assoc($query_requests)): ?>
                    <div class="request-card">
                        <div class="request-header">
                            <div>
                                <div class="request-title"><?= htmlspecialchars($request['nama_karyawan']); ?> (<?= htmlspecialchars($request['npk_emp']); ?>)</div>
                                <div class="request-date"><?= date('d M Y, H:i', strtotime($request['tanggal_request'])); ?></div>
                            </div>
                            <span class="badge-pending">Pending</span>
                        </div>

                        <div class="request-info">
                            <div class="info-item">
                                <label>Seksi</label>
                                <span><?= htmlspecialchars($request['seksi']); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Gender</label>
                                <span><?= htmlspecialchars($request['gender']); ?></span>
                            </div>
                        </div>

                        <div class="request-actions">
                            <button onclick="showLockerModal(<?= $request['id']; ?>, '<?= addslashes($request['gender']); ?>')" class="btn-approve">
                                Carikan Locker
                            </button>
                            <button onclick="rejectRequest(<?= $request['id']; ?>)" class="btn-reject">
                                Tolak
                            </button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                    <h3>Tidak Ada Request</h3>
                    <p>Belum ada permintaan locker yang perlu diproses</p>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Modal Pilih Locker -->
    <div class="modal-overlay" id="lockerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Pilih Locker Tersedia</h3>
                <button onclick="closeModal()" style="background:none; border:none; font-size:24px; cursor:pointer;">&times;</button>
            </div>
            <div class="modal-body" id="lockerList">
                <!-- List locker akan di-load via AJAX -->
            </div>
            <div class="modal-footer">
                <button onclick="closeModal()" class="btn-secondary">Batal</button>
                <button onclick="confirmAssignment()" class="btn-primary">Konfirmasi</button>
            </div>
        </div>
    </div>

    <script>
        let selectedRequestId = null;
        let selectedLockerId = null;

        function showLockerModal(requestId, gender) {
            console.log('Opening modal for requestId:', requestId, 'gender:', gender);
            selectedRequestId = requestId;
            selectedLockerId = null;

            // Load available lockers via AJAX
            const url = 'get_available_lockers.php?gender=' + encodeURIComponent(gender);
            console.log('Fetching from:', url);

            fetch(url)
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Data received:', data);
                    const lockerList = document.getElementById('lockerList');
                    lockerList.innerHTML = '';

                    if (data.length === 0) {
                        lockerList.innerHTML = '<p style="color:#64748b; text-align:center;">Tidak ada locker tersedia untuk gender ini</p>';
                    } else {
                        data.forEach(locker => {
                            const div = document.createElement('div');
                            div.className = 'locker-option';
                            div.dataset.lockerId = locker.id;
                            div.innerHTML = `
                                <strong>${locker.nomor_locker}</strong>
                            `;
                            div.onclick = function() {
                                document.querySelectorAll('.locker-option').forEach(el => el.classList.remove('selected'));
                                this.classList.add('selected');
                                selectedLockerId = locker.id;
                                console.log('Selected locker ID:', selectedLockerId);
                            };
                            lockerList.appendChild(div);
                        });
                    }

                    document.getElementById('lockerModal').classList.add('active');
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('lockerList').innerHTML = '<p style="color:#ef4444; text-align:center;">Gagal memuat data locker: ' + error.message + '</p>';
                });
        }

        function closeModal() {
            document.getElementById('lockerModal').classList.remove('active');
            selectedRequestId = null;
            selectedLockerId = null;
        }

        function confirmAssignment() {
            if (!selectedLockerId) {
                alert('Silakan pilih locker terlebih dahulu');
                return;
            }

            if (confirm('Apakah Anda yakin ingin menugaskan locker ini?')) {
                const formData = new URLSearchParams();
                formData.append('request_id', selectedRequestId);
                formData.append('locker_id', selectedLockerId);

                fetch('proses_assign_locker.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData.toString()
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Locker berhasil ditugaskan!\n\n' +
                              'Karyawan: ' + data.employee_name + ' (' + data.employee_npk + ')\n' +
                              'Locker: ' + data.locker_number);
                        closeModal();
                        location.reload();
                    } else {
                        alert('Gagal: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memproses request');
                });
            }
        }

        function rejectRequest(requestId) {
            if (confirm('Apakah Anda yakin ingin menolak request ini?')) {
                const formData = new URLSearchParams();
                formData.append('request_id', requestId);

                fetch('proses_reject_request.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData.toString()
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Request berhasil ditolak');
                        location.reload();
                    } else {
                        alert('Gagal: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memproses request');
                });
            }
        }
    </script>
</body>
</html>
