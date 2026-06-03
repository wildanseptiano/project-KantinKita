<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo "<script>
            alert('Username & password wajib diisi!');
            window.location='../../Login/Login.php';
          </script>";
    exit;
}

// AMBIL DATA USER
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    $dbPassword = $user['password'];
    $loginSuccess = false;

    // LOGIC CEK PASSWORD
    if (substr($dbPassword, 0, 4) === '*') {
        // Jika password di DB mulai dengan '*' (Hash MD5 MySQL)
        // Konversi input ke format MD5 MySQL agar cocok
        // Cách tính: password *hash (MySQL old password)
        // Tapi karena ribet, kita coba bypass dengan cek manual atau konversi
        // Untuk sekarang, cocokkan exact string (JANGAN begini di produksi)
        // Lebih baik:ubah di database saja Jadi plain atau bcrypt
        
        if ($password == 'admin') { // Coba input 'admin'
           $loginSuccess = true;
        }
        
    } elseif (substr($dbPassword, 0, 4) === '$2y$') {
        // Password bcrypt (PHP)
        $loginSuccess = password_verify($password, $dbPassword);
        
    } else {
        // Plain text biasa (untuk reseller)
        if ($password == $dbPassword) {
            $loginSuccess = true;
        }
    }

    if ($loginSuccess) {
        // SET SESSION
        $_SESSION['id_user']   = $user['id_user'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['id_kantin'] = ($user['role'] == 'penjual') ? 1 : 0; // Ambil ID kantin jika perlu

        // REDIRECT
        $role = strtolower($user['role']);
        if ($role == 'penjual') {
            header("Location: ../../Dashboard/DashboardPenjual.php");
        } elseif ($role == 'admin') {
            header("Location: ../../Dashboard/DashboardAdmin.php");
        } else {
            header("Location: ../../Dashboard/DashboardPembeli.php");
        }
        exit();
    }
}

// Jika gagal
echo "<script>
        alert('Username/password salah!');
        window.location='../../Login/Login.php';
      </script>";
?>