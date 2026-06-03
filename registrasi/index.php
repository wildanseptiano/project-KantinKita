<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Buat Akun Pembeli | Kantin-Kita</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400&display=swap" rel="stylesheet"/>
    <style>
        :root {
            --primary: #6F4E37;
            --primary-light: #F5EFEB;
            --bg-cream: #FDFBF7;
            --white: #FFFFFF;
            --border: #E5E1DA;
            --text-dark: #2D241E;
            --text-muted: #8C6A51;
            --shadow: 0 4px 20px rgba(45,36,30,0.08);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--bg-cream) 0%, #F8F5F0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background: var(--white);
            border-radius: 20px;
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .header {
            background: var(--primary-light);
            padding: 2rem;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }

        .logo {
            width: 60px;
            height: 60px;
            background: var(--primary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .form-container {
            padding: 2.5rem 2rem;
        }

        .form-group {
            margin-bottom: 1.75rem;
            position: relative;
        }

        .label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.75rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.25rem;
            z-index: 2;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            background: #FAF9F7;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(111,78,55,0.1);
        }

        .password-actions {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            gap: 0.5rem;
        }

        .password-toggle {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .password-toggle:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .submit-btn {
            width: 100%;
            padding: 1.25rem;
            background: linear-gradient(135deg, var(--primary), #8B6B54);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(111,78,55,0.3);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 1rem;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(111,78,55,0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .footer {
            padding: 1.5rem 2rem 2rem;
            text-align: center;
            border-top: 1px solid var(--border);
            background: #FAF9F7;
        }

        .footer p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .login-link {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            body { padding: 0.5rem; }
            .container { border-radius: 16px; margin: 0.5rem; }
            .form-container { padding: 2rem 1.5rem; }
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">🍽️</div>
            <h1>Kantin-Kita</h1>
            <p>Daftar sebagai pembeli untuk mulai pesan makanan</p>
        </div>

        <!-- Form -->
        <div class="form-container">
            <form action="../BackEnd/auth/proses_registrasi.php" method="POST">
                <input type="hidden" name="role" value="pembeli">
                
                <div class="form-group">
                    <label class="label">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined input-icon">person</span>
                        <input name="nama" class="form-input" placeholder="Masukkan nama lengkap" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="label">Username</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined input-icon">account_circle</span>
                        <input name="username" class="form-input" placeholder="Buat username unik" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="label">Password</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined input-icon">lock</span>
                        <input name="password" id="password" class="form-input" placeholder="Minimal 6 karakter" type="password" required minlength="6">
                        <div class="password-actions">
                            <button class="password-toggle" type="button" title="Tampilkan password">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>
                </div>

                <button class="submit-btn" type="submit">
                    📝 Daftar Akun
                </button>
            </form>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Sudah punya akun? <a href="../Login/Login.php" class="login-link">Masuk sekarang</a></p>
        </div>
    </div>

    <script>
        // Eye toggle cantik
        document.querySelector('.password-toggle').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('.material-symbols-outlined');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                password.type = 'password';
                icon.textContent = 'visibility';
            }
        });
    </script>
</body>
</html>