<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../BackEnd/config/koneksi.php';

// Cek login
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pembeli') {
    header("Location: ../Login/Login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$message = '';
$error = '';

// Proses ubah password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_password'])) {
    
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    // Validasi input tidak kosong
    if (empty($password_lama) || empty($password_baru) || empty($konfirmasi_password)) {
        $error = "Semua kolom harus diisi!";
    } 
    // Validasi panjang password
    elseif (strlen($password_baru) < 6) {
        $error = "Password baru minimal 6 karakter!";
    }
    // Validasi konfirmasi password
    elseif ($password_baru !== $konfirmasi_password) {
        $error = "Password baru dan konfirmasi tidak cocok!";
    }
    else {
        // Ambil password lama dari database
        $query = mysqli_query($conn, "SELECT password FROM users WHERE id_user = '$id_user'");
        $data = mysqli_fetch_assoc($query);
        
        // Verifikasi password lama
        $password_sesuai = false;
        
        if (password_verify($password_lama, $data['password'])) {
            $password_sesuai = true;
        } elseif ($password_lama === $data['password']) {
            $password_sesuai = true;
        }
        
        if ($password_sesuai) {
            $password_baru_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $update = mysqli_query($conn, "UPDATE users SET password = '$password_baru_hash' WHERE id_user = '$id_user'");
            
            if ($update) {
                $message = "Password berhasil diubah!";
                mysqli_query($conn, "INSERT INTO notifikasi (id_user, pesan, dibuat_at) VALUES ('$id_user', 'Password berhasil diubah', NOW())");
            } else {
                $error = "Gagal mengubah password.";
            }
        } else {
            $error = "Password lama salah!";
        }
    }
}

// Ambil data user - SESUAIKAN dengan column yang ADA di database lu!
$user_query = mysqli_query($conn, "SELECT nama, username FROM users WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($user_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password - Kantin Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {

    --primary-orange: #6F4E37;
    --primary-orange-dark: #5C3D2E;

    --secondary-green: #8B6A55;

    --dark-900: #3B2A22;
    --dark-600: #8A7A70;

    --gray-100: #FDFBF7;
    --gray-200: #F5EFE8;
    --gray-300: #E6DDD4;

    --white: #FFFFFF;

    --error-red: #D9534F;

    --gradient-primary:
        linear-gradient(
            135deg,
            var(--primary-orange) 0%,
            var(--primary-orange-dark) 100%
        );

    --shadow-md:
        0 4px 6px -1px rgb(111 78 55 / 0.10),
        0 2px 4px -2px rgb(111 78 55 / 0.10);

    --shadow-lg:
        0 10px 15px -3px rgb(111 78 55 / 0.12),
        0 4px 6px -4px rgb(111 78 55 / 0.12);

    --radius-md: 12px;
    --radius-lg: 16px;
}

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            background: var(--gray-100);
            color: var(--dark-900);
            line-height: 1.6;
            min-height: 100vh;
        }
        .header {
            background: var(--white);
            padding: 16px 24px;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo {
            width: 48px;
            height: 48px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 24px;
            font-weight: 800;
            text-decoration: none;
        }
        .header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .container {
            max-width: 500px;
            margin: 40px auto;
            padding: 0 24px;
        }
        .card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 32px;
            border: 1px solid var(--gray-200);
        }
        .card-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .card-header h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .card-header p {
            color: var(--dark-600);
            font-size: 14px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            background: var(--gray-100);
            border-radius: var(--radius-md);
            margin-bottom: 24px;
        }
        .user-avatar {
            width: 56px;
            height: 56px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 24px;
            font-weight: 700;
        }
        .user-details h3 {
            font-size: 16px;
            font-weight: 600;
        }
        .user-details p {
            font-size: 14px;
            color: var(--dark-600);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
            color: var(--dark-900);
        }
        .input-wrapper {
            position: relative;
        }
        .form-input {
            width: 100%;
            height: 52px;
            padding: 0 16px 0 48px;
            border: 2px solid var(--gray-300);
            border-radius: var(--radius-md);
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: var(--white);
        }
        .form-input:focus {
            outline: none;
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.1);
        }
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--dark-600);
            font-size: 20px;
        }
        .btn-simpan {
            width: 100%;
            height: 52px;
            background: var(--gradient-primary);
            color: var(--white);
            border: none;
            border-radius: var(--radius-md);
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
        }
        .btn-simpan:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        .alert {
            padding: 16px;
            border-radius: var(--radius-md);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .password-strength {
            margin-top: 8px;
            display: flex;
            gap: 4px;
        }
        .strength-bar {
            height: 4px;
            flex: 1;
            background: var(--gray-200);
            border-radius: 2px;
        }
        .strength-text {
            font-size: 12px;
            margin-top: 4px;
            color: var(--dark-600);
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 24px;
        }
        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--dark-600);
            cursor: pointer;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="profil_pembeli.php" class="logo">🍽️</a>
        <h1>Kantin Digital</h1>
    </header>

    <div class="container">
        <a href="profil_pembeli.php" class="back-link">
            <i class="material-icons-round">arrow_back</i>
            Kembali ke Profil
        </a>

        <div class="card">
            <div class="card-header">
                <div style="font-size: 48px; margin-bottom: 16px;">🔐</div>
                <h2>Ubah Password</h2>
                <p>Masukkan password lama dan baru</p>
            </div>

            <div class="user-info">
                <div class="user-avatar"><?php echo strtoupper(substr($user['nama'], 0, 1)); ?></div>
                <div class="user-details">
                    <h3><?php echo htmlspecialchars($user['nama']); ?></h3>
                    <p><?php echo htmlspecialchars($user['username']); ?></p>
                </div>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Password Lama</label>
                    <div class="input-wrapper">
                        <i class="material-icons-round input-icon">lock</i>
                        <input type="password" name="password_lama" class="form-input" id="passwordLama" placeholder="Masukkan password lama" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('passwordLama')">
                            <i class="material-icons-round" id="icon-passwordLama">visibility_off</i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <div class="input-wrapper">
                        <i class="material-icons-round input-icon">lock</i>
                        <input type="password" name="password_baru" class="form-input" id="passwordBaru" placeholder="Minimal 6 karakter" required minlength="6">
                        <button type="button" class="toggle-password" onclick="togglePassword('passwordBaru')">
                            <i class="material-icons-round" id="icon-passwordBaru">visibility_off</i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>
                    <div class="input-wrapper">
                        <i class="material-icons-round input-icon">lock</i>
                        <input type="password" name="konfirmasi_password" class="form-input" id="konfirmasiPassword" placeholder="Masukkan ulang password baru" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('konfirmasiPassword')">
                            <i class="material-icons-round" id="icon-konfirmasiPassword">visibility_off</i>
                        </button>
                    </div>
                </div>

                <button type="submit" name="ubah_password" class="btn-simpan">
                    <i class="fas fa-save"></i> Simpan Password
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            var input = document.getElementById(inputId);
            var icon = document.getElementById('icon-' + inputId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = 'visibility';
            } else {
                input.type = 'password';
                icon.innerHTML = 'visibility_off';
            }
        }
    </script>
</body>
</html>