<!DOCTYPE html>

<html lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Login - KANTIN-KITA</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        :root {
            --chocolate: #3d2b1f;
            --chocolate-light: #5d432c;
            --tan: #d2b48c;
            --cream: #f5f5dc;
            --cream-dark: #e8e8c8;
            --white: #ffffff;
            --surface: #ffffff;
            --outline: #dcd6d0;
            --text-main: #2d1e15;
            --text-muted: #6b5a4d;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--cream);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 1100px;
            min-height: 700px;
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(61, 43, 31, 0.15);
            margin: 2rem;
        }

        /* Hero Section (Left Side) */
        .hero-side {
            flex: 1;
            background: linear-gradient(135deg, var(--chocolate), var(--chocolate-light));
            padding: 90px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--cream);
            position: relative;
            overflow: hidden;
        }

        .hero-side::after {
            content: 'ac_unit';
            font-family: 'Material Symbols Outlined';
            position: absolute;
            bottom: -100px;
            right: -50px;
            font-size: 300px;
            opacity: 0.05;
            transform: rotate(-15deg);
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            background: var(--tan);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 32px;
            color: var(--chocolate);
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
            max-width: 400px;
        }

        /* Form Section (Right Side) */
        .form-side {
            flex: 1.2;
            padding: 60px;
            background: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 40px;
        }

        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--chocolate);
        }

        .form-header p {
            color: var(--text-muted);
            font-size: 14px;
        }

        .role-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 32px;
        }

        .role-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 16px;
            border: 1px solid var(--outline);
            border-radius: 12px;
            background: transparent;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .role-btn.active {
            border-color: var(--chocolate);
            background: var(--cream);
        }

        .role-btn:hover:not(.active) {
            background: #faf9f6;
            border-color: var(--tan);
        }

        .role-btn .material-symbols-outlined {
            font-size: 24px;
            margin-bottom: 8px;
            color: var(--text-muted);
        }

        .role-btn.active .material-symbols-outlined {
            color: var(--chocolate);
        }

        .role-btn span:last-child {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group-label-row {
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 8px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-muted);
        }

        .form-group-label-row label {
            margin-bottom: 0;
        }

        .forgot-password {
            font-size: 11px; 
            color: var(--chocolate); 
            font-weight: 700; 
            text-transform: uppercase;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .material-symbols-outlined {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 20px;
        }

        .input-field {
            width: 100%;
            padding: 12px 12px 12px 46px;
            border: 1px solid var(--outline);
            border-radius: 8px;
            font-size: 14px;
            background: #fdfcfb;
            transition: border-color 0.2s;
            outline: none;
            font-family: inherit;
        }

        .input-field:focus {
            border-color: var(--chocolate);
            box-shadow: 0 0 0 3px rgba(61, 43, 31, 0.05);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--chocolate);
            color: var(--cream);
            border: none;
            border-radius: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
            font-family: inherit;
        }

        .btn-submit:hover {
            background: var(--chocolate-light);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 32px 0;
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--outline);
        }

        .divider span {
            padding: 0 16px;
        }

        .btn-google {
            width: 100%;
            padding: 12px;
            background: var(--white);
            border: 1px solid var(--outline);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            font-family: inherit;
        }

        .btn-google:hover {
            background: #f9f8f6;
        }

        .google-icon {
            width: 20px;
            height: 20px;
        }

        .footer-links {
            margin-top: 32px;
            text-align: center;
            font-size: 14px;
            color: var(--text-muted);
        }

        .footer-links a {
            color: var(--chocolate);
            font-weight: 700;
            text-decoration: none;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        /* Responsiveness */
        @media (max-width: 1024px) {
            .login-container {
                margin: 1rem;
                max-width: 900px;
                min-height: 600px;
            }
            .hero-side, .form-side {
                padding: 40px;
            }
        }

        @media (max-width: 850px) {
            .login-container {
                flex-direction: column;
                max-width: 550px;
                min-height: auto;
                margin: 1.5rem;
            }

            .hero-side {
                flex: none;
                padding: 48px 40px;
                text-align: center;
                align-items: center;
            }

            .brand-icon {
                margin-bottom: 24px;
            }

            .hero-title {
                font-size: 2rem;
                margin-bottom: 1rem;
            }

            .hero-subtitle {
                font-size: 1rem;
                max-width: 100%;
            }

            .hero-side::after {
                font-size: 200px;
                bottom: -30px;
                right: -30px;
            }

            .form-side {
                flex: none;
                padding: 48px 40px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                margin: 0;
                border-radius: 0;
            }

            body {
                background-color: var(--white);
            }

            .hero-side {
                padding: 10px 14px;
                border-radius: 0 0 32px 32px;
            }

            .form-side {
                padding: 40px 24px;
            }

            .role-selector {
                gap: 8px;
            }

            .role-btn {
                padding: 12px 8px;
            }

            .role-btn .material-symbols-outlined {
                font-size: 20px;
            }

            .role-btn span:last-child {
                font-size: 9px;
            }
        }
    </style>
</head>
<body>
<main class="login-container">
<!-- Split Screen: Hero Section -->
<section class="hero-side">
 <img src="../foto/logoo.png" alt="Kantin-Kita" style="width: 250px; height: 300px;"/>
<h1 class="hero-title">Kantin-Kita</h1>
<p class="hero-subtitle">Nikmati kemudahan pemesanan kantin sekolah yang modern.</p>
</section>

<!-- Split Screen: Form Section -->
<section class="form-side">
<div class="form-header">
<h2>Selamat Datang Kembali</h2>
<p>Silakan masuk ke akun Anda</p>
</div>

<form id="loginForm" 
action="../BackEnd/auth/proses_login.php" 
method="POST"> 

 <input type="hidden" name="role" id="roleInput"
        value="pembeli">

    <div class="form-group">
       

        <label for="username" id="usernameLabel">
            Username
        </label>

        <div class="input-wrapper">

            <span class="material-symbols-outlined" id="usernameIcon">
                person
            </span>

            <input 
                class="input-field"
                id="username"
                name="username"
                placeholder="Masukkan username"
                type="text"
            />

        </div>
    </div>

    <div class="form-group">

        <div class="form-group-label-row">

            <label for="password">
                Password
            </label>

        </div>

        <div class="input-wrapper">

            <span class="material-symbols-outlined">
                lock
            </span>

            <input 
                class="input-field"
                id="password"
                name="password"
                placeholder="••••••••"
                type="password"
            />

        </div>
    </div>

    <button class="btn-submit" type="submit">
        Masuk Sekarang
    </button>

</form> 

<div class="divider">
    <span>atau</span>
</div>



<div class="footer-links">
    Belum punya akun? 
    
    <a href="../registrasi/index.php">
        Daftar sekarang
    </a>
</div>
<script>
const roleBtns = document.querySelectorAll('.role-btn');
const usernameLabel = document.getElementById('usernameLabel');
const usernameInput = document.getElementById('username');
const usernameIcon = document.getElementById('usernameIcon');
const loginForm = document.getElementById('loginForm');

let selectedRole = "pembeli"; // default

// ROLE SELECT
roleBtns.forEach(btn => {
    btn.addEventListener('click', () => {

        roleBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        selectedRole = btn.dataset.role;

        console.log("ROLE DIPILIH:", selectedRole);

        // update UI
        if (selectedRole === 'pembeli') {
            usernameLabel.textContent = 'Masukkan Username';
            usernameInput.placeholder = 'NISN / NIP';
            usernameIcon.textContent = 'person';
        } 
        else if (selectedRole === 'penjual') {
            usernameLabel.textContent = 'Username';
            usernameInput.placeholder = 'Username penjual';
            usernameIcon.textContent = 'storefront';
        } 
        else {
            usernameLabel.textContent = 'Username';
            usernameInput.placeholder = 'Masukkan username admin';
            usernameIcon.textContent = 'admin_panel_settings';
        }
    });
});

// LOGIN

    loginForm.addEventListener('submit', function(e) {

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    if (!username || !password) {
        alert("Isi username & password!");
        e.preventDefault(); // ❗ hanya blok kalau kosong
        return;
    }

    // kirim role ke backend
    document.getElementById("roleInput").value = selectedRole;

});
    </script>
</body></html>