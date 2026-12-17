<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Peminjaman Locker - TACI</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", system-ui, sans-serif;
        }

        body {
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 30px 16px;
        }

        header {
            text-align: center;
            margin-bottom: 24px;
        }

        .app-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #1e293b;
            margin-bottom: 4px;
        }

        header img {
            height: 56px;
            width: auto;
            margin-bottom: 12px;
        }

        header h2 {
            font-size: 24px;
            color: #1e293b;
            font-weight: 700;
        }

        form {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        fieldset {
            width: 100%;
            max-width: 600px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        label {
            margin-bottom: 8px;
            font-weight: 500;
            color: #334155;
            font-size: 14px;
        }

        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
            transition: border-color 0.2s;
            font-size: 14px;
            background: #ffffff;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        select:focus {
            border-color: #2563eb;
        }

        input[readonly] {
            background: #f1f5f9;
            color: #64748b;
        }

        .options-wrapper {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-top: 8px;
        }

        .radio-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 400;
            color: #334155;
            cursor: pointer;
            font-size: 14px;
        }

        input[type="radio"] {
            accent-color: #2563eb;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            grid-column: span 2;
        }

        .btn-daftar {
            flex: 1;
            padding: 12px;
            background: #1e293b;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.2s;
            font-weight: 600;
        }

        .btn-daftar:hover {
            background: #334155;
        }

        .batal {
            flex: 1;
            text-align: center;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .batal a {
            color: #64748b;
            text-decoration: none;
            display: block;
            width: 100%;
            padding: 12px;
            font-weight: 500;
            font-size: 14px;
        }

        .batal:hover {
            background: #f1f5f9;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width,
            .button-group {
                grid-column: span 1;
            }

            .button-group {
                flex-direction: column;
            }

            fieldset {
                padding: 24px 20px;
            }

            img {
                width: 64px;
                height: auto;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="app-name">SAFETC</div>
        <img src="<?= base_url('assets/logo_taci.png'); ?>" alt="Logo TACI">
        <h2>Ajukan Permintaan Locker</h2>
        <p style="color: #64748b; margin-top: 8px;">Isi form di bawah untuk mengajukan permintaan locker kepada admin</p>
    </header>

    <form action="<?= site_url('request_locker/proses_tambah'); ?>" method="POST">
        <input type="hidden" id="id" name="id" value="<?= htmlspecialchars($id ?? ''); ?>">
        <fieldset>
            <div class="form-grid">
                <div class="form-group">
                    <label for="npk_emp">NPK :</label>
                    <input type="text" id="npk_emp" name="npk_emp" required value="<?= htmlspecialchars($npk_log ?? ''); ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="nama">Nama :</label>
                    <input type="text" id="nama" name="nama" required value="<?= htmlspecialchars($username ?? ''); ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="seksi">Seksi :</label>
                    <input type="text" id="seksi" name="seksi" placeholder="Isi Seksi Dept Anda..." required value="<?= htmlspecialchars($user_seksi ?? ''); ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Gender :</label>
                    <div class="options-wrapper">
                        <label class="radio-label">
                            <input type="radio" name="gender" value="Laki-laki" <?= (($user_gender ?? '') === 'Laki-laki') ? 'checked' : ''; ?> required> Laki-laki
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="gender" value="Perempuan" <?= (($user_gender ?? '') === 'Perempuan') ? 'checked' : ''; ?> required> Perempuan
                        </label>
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-daftar" name="daftar">Daftar</button>
                    <div class="batal">
                        <a href="<?= ($role === 'Admin') ? site_url('dashboard') : site_url('locker_pribadi'); ?>">Batal</a>
                    </div>
                </div>
            </div>
        </fieldset>
    </form>
</body>
</html>
