<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penempatan Loker - TACI Locker Control</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background: #f8fafc;
        color: #1e293b;
        font-family: 'Inter', sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
      }
      .card-edit {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.07);
        padding: 30px;
        width: 100%;
        max-width: 500px;
      }
      .card-edit h2 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 20px;
      }
      .form-label {
        font-weight: 600;
        font-size: 13px;
        color: #475569;
      }
    </style>
</head>
<body>
  <div class="card-edit">
    <h2>Edit Penempatan Loker</h2>
    <div class="mb-3">
      <strong>Karyawan:</strong> <?= htmlspecialchars($assignment['nama'] ?? '-'); ?> (<?= htmlspecialchars($assignment['npk_emp'] ?? '-'); ?>)
    </div>
    <div class="mb-3">
      <strong>No. Loker:</strong> <?= htmlspecialchars($assignment['nomor_locker'] ?? '-'); ?> (<?= htmlspecialchars($assignment['gender'] ?? '-'); ?>)
    </div>

    <form method="POST" action="<?= site_url('locker/edit_penempatan/' . $assignment['id']); ?>">
      <div class="mb-3">
        <label for="mulai" class="form-label">Tanggal Mulai</label>
        <input type="datetime-local" class="form-control" id="mulai" name="mulai" 
               value="<?= (!empty($assignment['mulai']) && strpos($assignment['mulai'], '0000') !== 0) ? date('Y-m-d\TH:i', strtotime($assignment['mulai'])) : ''; ?>" required>
      </div>

      <div class="mb-3">
        <label for="selesai" class="form-label">Tanggal Selesai (Kosongkan jika masih aktif)</label>
        <input type="datetime-local" class="form-control" id="selesai" name="selesai"
               value="<?= (!empty($assignment['selesai']) && strpos($assignment['selesai'], '0000') !== 0) ? date('Y-m-d\TH:i', strtotime($assignment['selesai'])) : ''; ?>">
      </div>

      <div class="mb-3">
        <label for="locker_status" class="form-label">Status Loker</label>
        <select class="form-select" id="locker_status" name="locker_status">
          <?php
            $current_status = $assignment['locker_status'] ?? '';
            $status_options = ['Terisi', 'Kosong', 'Rusak', 'Diperbaiki'];
            foreach ($status_options as $opt) {
                $selected = ($opt === $current_status) ? 'selected' : '';
                echo '<option value="' . htmlspecialchars($opt) . '" ' . $selected . '>' . htmlspecialchars($opt) . '</option>';
            }
          ?>
        </select>
      </div>

      <div class="d-flex gap-2 justify-content-end mt-4">
        <a href="<?= ($assignment['gender'] === 'Perempuan') ? site_url('locker_wanita') : site_url('locker_pria'); ?>" class="btn btn-secondary btn-sm">Batal</a>
        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</body>
</html>
