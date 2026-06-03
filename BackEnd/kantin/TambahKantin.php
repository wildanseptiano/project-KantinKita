<?php
session_start();
include '../config/koneksi.php';

// CEK LOGIN & ROLE ADMIN
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../Login/Login.php");
    exit();
}

$pesan = "";
$error = "";

// PROSES TAMBAH KANTIN
if (isset($_POST['btn_simpan'])) {
    $nama_kantin = $_POST['nama_kantin'];
    $lokasi = $_POST['lokasi'];
    
    // Data Penjual
    $nama_penjual = $_POST['nama_penjual'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi
    if (empty($nama_kantin) || empty($lokasi) || empty($nama_penjual) || empty($username) || empty($password)) {
        $error = "Semua data wajib diisi!";
    } else {
        // Cek apakah username sudah ada
        $cek = mysqli_query($conn, "SELECT id_user FROM users WHERE username = '$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // 1. Insert ke tabel users (penjual)
            $stmt = $conn->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'penjual')");
            $stmt->bind_param("sss", $nama_penjual, $username, $password);
            $stmt->execute();
            $id_penjual = $stmt->insert_id;

            // 2. Insert ke tabel kantin
            $stmtKantin = $conn->prepare("INSERT INTO kantin (nama_kantin, lokasi, id_penjual) VALUES (?, ?, ?)");
            $stmtKantin->bind_param("ssi", $nama_kantin, $lokasi, $id_penjual);
            $stmtKantin->execute();

            $pesan = "Kantin berhasil ditambahkan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kantin - Kantin-Kita</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Gunakan CSS yang sama seperti login.php / dashboard */
        /* Atau pakai CSS sederhana ini: */
        body { font-family: 'Inter', sans-serif; background: #FDFBF7; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 32px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        h1 { color: #6F4E37; margin-bottom: 24px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #2D241E; }
        input, select { width: 100%; padding: 12px; border: 1px solid #E5E1DA; border-radius: 8px; font-size: 14px; }
        input:focus { outline: none; border-color: #6F4E37; }
        .btn { padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .btn-primary { background: #6F4E37; color: white; width: 100%; }
        .btn-primary:hover { background: #5d432c; }
        .btn-secondary { background: #E5E1DA; color: #2D241E; text-decoration: none; display: inline-block; }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #DCFCE7; color: #166534; }
        .alert-error { background: #FEE2E2; color: #DC2626; }
    </style>
</head>
<body>

<div class="container">
    <h1>Tambah Kantin Baru</h1>

    <?php if($pesan): ?>
        <div class="alert alert-success"><?= $pesan ?></div>
    <?php endif; ?>
    
    <?php if($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <h3 style="margin-bottom: 16px; color: #6F4E37;">Data Kantin</h3>
        
        <div class="form-group">
            <label>Nama Kantin</label>
            <input type="text" name="nama_kantin" placeholder="Contoh: Kantin 11" required>
        </div>

        <h3 style="margin: 24px 0 16px; color: #6F4E37;">Data Penjual</h3>

        <div class="form-group">
            <label>Nama Lengkap Penjual</label>
            <input type="text" name="nama_penjual" placeholder="Nama Penjual" required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Username untuk login" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Password login" required>
        </div>

        <button type="submit" name="btn_simpan" class="btn btn-primary">Simpan Kantin</button>
        
        <br><br>
        <a href="../../Dashboard/DashboardAdmin.php" class="btn btn-secondary">← Kembali</a>
    </form>
</div>

</body>
</html>