<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pendaftaran - TACI Locker Control</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", system-ui, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #f8fafc;
            margin: 0;
        }
        .box {
            background: #fff;
            padding: 30px 40px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            text-align: center;
        }
        .msg {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .msg.error { color: #dc2626; }
        .msg.success { color: #16a34a; }
        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="box">
        <?php if (!empty($error)): ?>
            <div class="msg error"><?= htmlspecialchars($error); ?></div>
            <div><a href="<?= $back_url ?? site_url('daftar'); ?>">Back</a></div>
        <?php else: ?>
            <div class="msg success"><?= htmlspecialchars($success ?? 'Pendaftaran Berhasil'); ?>, kembali ke <a href="<?= $target_url ?? site_url('dashboard'); ?>"><?= htmlspecialchars($target_label ?? 'Dashboard'); ?></a></div>
        <?php endif; ?>
    </div>
</body>
</html>
