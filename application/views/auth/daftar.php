<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - TACI Locker Control</title>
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
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 40px 32px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .register-logo {
            display: block;
            height: 128px;
            width: auto;
            margin: 0 auto 16px;
        }

        .register-container h1 {
            text-align: center;
            margin-bottom: 8px;
            color: #1e293b;
            font-size: 24px;
            font-weight: 700;
        }

        .register-subtitle {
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

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
            transition: border-color 0.2s;
            font-size: 14px;
            background: #ffffff;
            color: #1e293b;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #2563eb;
        }

        .btn-daftar {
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

        .btn-daftar:hover {
            background: #334155;
        }

        .register-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        .register-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <form action="<?= site_url('auth/proses_daftar'); ?>" method="post">
            <img src="<?= base_url('assets/logo_taci.png'); ?>" alt="Logo TACI" class="register-logo">
            <h1>SAFETC</h1>
            <p class="register-subtitle">Sistem Manajemen Loker PT TACI</p>

            <div class="form-group">
                <label for="npk_log">NPK</label>
                <input name="npk_log" type="text" id="npk_log" placeholder="Masukkan NPK Anda" required>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input name="username" type="text" id="username" placeholder="Masukkan Username" required>
            </div>

            <div class="form-group">
                <label for="seksi">Seksi</label>
                <input name="seksi" type="text" id="seksi" placeholder="Masukkan Seksi / Departemen Anda" required>
            </div>

            <div class="form-group">
                <label for="gender">Gender</label>
                <select name="gender" id="gender" required>
                    <option value="">— Pilih Gender —</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="pass">Password</label>
                <input name="pass" type="password" id="pass" placeholder="Masukkan Password" required>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select name="role" id="role">
                    <option value="Employee">USER</option>
                    <option value="Admin">ADMIN</option>
                </select>
            </div>

            <button type="submit" class="btn-daftar">Daftar</button>

            <div class="register-footer">
                Kembali ke <a href="<?= site_url('dashboard'); ?>">Dashboard</a>
            </div>
        </form>
    </div>
</body>
</html>
