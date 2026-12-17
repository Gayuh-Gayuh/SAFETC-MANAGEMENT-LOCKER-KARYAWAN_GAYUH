<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - TACI Locker Control</title>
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
        .error-msg {
            color: #dc2626;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
        }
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
        <div class="error-msg"><?= htmlspecialchars($error); ?></div>
        <div><a href="<?= site_url('login'); ?>">Back</a></div>
    </div>
</body>
</html>
