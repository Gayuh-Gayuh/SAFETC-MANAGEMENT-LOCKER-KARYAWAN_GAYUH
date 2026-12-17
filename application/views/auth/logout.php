<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logout - TACI Locker Control</title>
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
            padding: 35px 45px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            text-align: center;
        }
        h2 {
            color: #1e293b;
            font-size: 20px;
            margin-bottom: 12px;
        }
        p {
            color: #64748b;
            font-size: 14px;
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
        <h2>anda telah berhasil logout...</h2>
        <p>silahkan klik <a href="<?= site_url('login'); ?>">disini</a> untuk Login kembali.</p>
    </div>
</body>
</html>
