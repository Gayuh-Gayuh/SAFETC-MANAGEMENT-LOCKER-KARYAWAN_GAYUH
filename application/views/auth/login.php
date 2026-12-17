<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TACI Locker Control</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", system-ui, sans-serif;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #f8fafc;
        }

        .login-container {
            width: 100%;
            max-width: 380px;
            background: #ffffff;
            padding: 40px 32px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .login-logo {
            display: block;
            height: 128px;
            width: auto;
            margin: 0 auto 16px;
        }

        .login-container h1 {
            text-align: center;
            margin-bottom: 8px;
            color: #1e293b;
            font-size: 24px;
            font-weight: 700;
        }

        .login-subtitle {
            text-align: center;
            margin-bottom: 32px;
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 500;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
            transition: border-color 0.2s;
            font-size: 14px;
            background: #ffffff;
        }

        .form-group input:focus {
            border-color: #2563eb;
        }

        .btn-login {
            width: 100%;
            margin-top: 8px;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background: #1e293b;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background: #334155;
        }

        .login-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        .login-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <form action="<?= site_url('auth/proses_login'); ?>" method="post">
            <img src="<?= base_url('assets/logo_taci.png'); ?>" alt="Logo TACI" class="login-logo">
            <h1>SAFETC</h1>
            <p class="login-subtitle">Sistem Manajemen Loker PT TACI</p>

            <div class="form-group">
                <label for="npk_log">NPK</label>
                <input name="npk_log" type="text" id="npk_log" placeholder="Masukkan NPK Anda" required>
            </div>

            <div class="form-group">
                <label for="pass">Password</label>
                <input name="pass" type="password" id="pass" placeholder="Masukkan Password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>

            <div class="login-footer">
                Belum punya akun? Hubungi Admin
            </div>
        </form>
    </div>
</body>
</html>
