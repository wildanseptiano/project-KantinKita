<?php
session_start();
include '../BackEnd/config/koneksi.php'; 

// TAMBAH PENJUAL
if (isset($_POST['tambah_penjual'])) {

    $nama = $_POST['nama'];
    $username_baru = $_POST['username_baru'];
    $password_baru = $_POST['password_baru'];

    // hash password (lebih aman)
    $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

    // insert ke database
    $query = "INSERT INTO users (nama, username, password, role)
              VALUES ('$nama', '$username_baru', '$password_hash', 'penjual')";
              mysqli_query($conn, $query);
              header("Location: DashboardAdmin.php");
exit();

    // refresh halaman biar langsung terlihat
    header("Location: DashboardAdmin.php");
    exit();
}

// HAPUS USER
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    // hapus kantin milik penjual
    mysqli_query($conn, "DELETE FROM kantin WHERE id_penjual='$id'");

    // hapus user
    mysqli_query($conn, "DELETE FROM users WHERE id_user='$id'");

    // refresh halaman
    header("Location: DashboardAdmin.php");
    exit();
}

// CEK LOGIN
if (!isset($_SESSION['id_user'])) {
    header("Location: ../Login/Login.php");
    exit();
}

// CEK ROLE (perbaikan)
if (strtolower(trim($_SESSION['role'])) != 'admin') {
    echo "Akses ditolak!";
    exit();
}

// DATA SESSION
$username = $_SESSION['username'];

// AMBIL DATA DATABASE
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$total_penjual = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='penjual'"));
$total_pembeli = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='pembeli'"));

// AMBIL DATA KANTIN
$query_kantin = mysqli_query($conn, "SELECT k.*, u.nama as nama_penjual FROM kantin k LEFT JOIN users u ON k.id_penjual = u.id_user");



?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Kantin-Kita | Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

<style>
:root {
    --primary: #6F4E37;
    --background: #FDFBF7;
    --surface: #FFFFFF;
    --on-surface: #2D241E;
    --on-surface-variant: #6B5E55;
    --outline: #E5E1DA;
    --card-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
    --radius: 0.5rem;
}

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background);
            color: var(--on-surface);
            line-height: 1.6;
            font-size: 16px;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
            vertical-align: middle;
        }

        /* Layout Structure */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Side Navigation */
        aside {
            width: 256px;
            background: var(--surface);
            border-right: 1px solid var(--outline);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .aside-header {
            padding: 24px;
        }

        .aside-header h1 {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .aside-header p {
            font-size: 0.75rem;
            color: var(--on-surface-variant);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 4px;
        }

        nav {
            flex: 1;
            margin-top: 16px;
            overflow-y: auto;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            text-decoration: none;
            color: var(--on-surface-variant);
            font-size: 0.875rem;
            transition: 0.2s;
        }

        .nav-item.active {
            background: var(--background);
            color: var(--primary);
            border-right: 3px solid var(--primary);
        }

        .aside-footer {
            padding: 16px;
            border-top: 1px solid var(--outline);
        }

        .switch-role-btn {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px;
            border-radius: var(--radius);
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 16px;
        }

        /* Main Content */
        main {
            flex: 1;
            margin-left: 256px;
            display: flex;
            flex-direction: column;
        }

        header {
            height: 64px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--outline);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .search-bar {
            background: var(--background);
            border: 1px solid var(--outline);
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 0.75rem;
            width: 256px;
        }

        .dashboard-content {
            padding: 32px;
            max-width: 1440px;
            margin: 0 auto;
            width: 100%;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-header h2 {
            font-size: 2.25rem;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            gap: 16px;
        }

        .btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: var(--radius);
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid transparent;
            transition: 0.2s;
        }

        .btn-outline {
            background: white;
            border-color: var(--outline);
            color: var(--on-surface);
            box-shadow: var(--card-shadow);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: var(--card-shadow);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--surface);
            padding: 24px;
            border-radius: 12px;
            border: 1px solid var(--outline);
            box-shadow: var(--card-shadow);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-card.featured {
            background: var(--primary);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            background: rgba(111, 78, 55, 0.1);
            color: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-card.featured .stat-icon-bg {
            position: absolute;
            top: 0;
            right: 0;
            opacity: 0.1;
            font-size: 64px;
            padding: 16px;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 4px 0;
        }

        .stat-label {
            color: var(--on-surface-variant);
            font-size: 0.875rem;
        }

        .stat-card.featured .stat-label {
            color: rgba(255,255,255,0.8);
        }

        /* Middle Section */
        .middle-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--outline);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .card-header {
            padding: 24px;
            border-bottom: 1px solid var(--outline);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        /* Table Responsive Wrapper */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: var(--background);
            padding: 16px 24px;
            font-size: 0.875rem;
            color: var(--on-surface-variant);
            font-weight: 500;
        }

        td {
            padding: 16px 24px;
            border-bottom: 1px solid var(--outline);
            font-size: 0.875rem;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Reports Section */
        .report-list {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .report-item {
            padding: 16px;
            background: var(--background);
            border-radius: 8px;
            border-left: 4px solid var(--outline);
        }

        .report-item.urgent {
            border-left-color: var(--primary);
        }

        /* Transaction Logs */
        .logs-section {
            padding: 24px;
        }

        .log-row {
            display: grid;
            grid-template-columns: 48px repeat(4, 1fr) 40px;
            gap: 16px;
            align-items: center;
            padding: 16px;
            border: 1px solid var(--outline);
            border-radius: 12px;
            background: white;
            margin-bottom: 12px;
        }

        .log-row.error {
            border-color: #FCA5A5;
        }

        .log-icon {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            background: rgba(111, 78, 55, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .log-icon.error {
            background: #FEE2E2;
            color: #DC2626;
        }

        /* FAB */
        .fab {
            position: fixed;
            bottom: 32px;
            right: 32px;
            width: 56px;
            height: 56px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            cursor: pointer;
            z-index: 110;
        }

        /* Footer */
        footer {
            padding: 32px 48px;
            border-top: 1px solid var(--outline);
            background: white;
            font-size: 0.75rem;
            color: var(--on-surface-variant);
            display: flex;
            justify-content: space-between;
        }

        footer .links {
            display: flex;
            gap: 32px;
        }

        /* MOBILE RESPONSIVENESS */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .middle-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            aside {
                transform: translateX(-100%);
            }
            
            main {
                margin-left: 0;
            }

            header {
                padding: 0 16px;
            }

            .search-bar {
                display: none;
            }

            .dashboard-content {
                padding: 16px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .page-header h2 {
                font-size: 1.75rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .log-row {
                grid-template-columns: 48px 1fr 1fr;
                grid-template-areas: 
                    "icon title amount"
                    "icon sub1 status";
            }
            
            .log-row > div:nth-child(1) { grid-area: icon; }
            .log-row > div:nth-child(2) { grid-area: title; }
            .log-row > div:nth-child(3) { grid-area: sub1; }
            .log-row > div:nth-child(4) { display: none; } 
            .log-row > div:nth-child(5) { grid-area: amount; text-align: right; }
            .log-row > div:nth-child(6) { display: none; }

            footer {
                flex-direction: column;
                gap: 16px;
                text-align: center;
                padding: 24px 16px;
            }
            
            footer .links {
                justify-content: center;
                gap: 12px;
            }
        }

        @media (max-width: 600px) {
            .table-wrapper table, 
            .table-wrapper thead, 
            .table-wrapper tbody, 
            .table-wrapper th, 
            .table-wrapper td, 
            .table-wrapper tr { 
                display: block; 
            }
            
            .table-wrapper thead tr { 
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            
            .table-wrapper tr { border: 1px solid var(--outline); margin-bottom: 8px; border-radius: 8px; background: white; }
            
            .table-wrapper td { 
                border: none;
                border-bottom: 1px solid #eee; 
                position: relative;
                padding-left: 50%; 
                text-align: right;
            }
            
            .table-wrapper td:before { 
                position: absolute;
                top: 16px;
                left: 16px;
                width: 45%; 
                padding-right: 10px; 
                white-space: nowrap;
                text-align: left;
                font-weight: bold;
                content: attr(data-label);
            }
        }
</style>

</head>
<body>

 

<aside>
<div class="aside-header">
<h1>Kantin-Kita</h1>
<p>Admin Portal</p>
</div>

<nav>
<a class="nav-item active" href="javascript:void(0)" onclick="showPage('beranda')">
<span class="material-symbols-outlined">dashboard</span>
Beranda
</a>

<a class="nav-item" href="javascript:void(0)" onclick="showPage('laporan')">
<span class="material-symbols-outlined">bar_chart</span>
Laporan
</a>
<a class="nav-item" href="javascript:void(0)" onclick="showPage('tambah-kantin')">
<span class="material-symbols-outlined">storefront</span>
Tambah Kantin
</a>

<a class="nav-item" href="javascript:void(0)" onclick="showPage('manajemen-user')">
<span class="material-symbols-outlined">group</span>
Manajemen User
</a>

</nav>

<a class="nav-item" href="../Login/Logout.php">
    <span class="material-symbols-outlined">logout</span> Keluar
</a>

</div>
</aside>
 
<main>

<header>
<div style="display:flex; gap:24px;">
<span style="font-weight:900; color:var(--primary);">Kantin-Kita</span>
</div>

<div style="display:flex; align-items:center; gap:16px;">
<span style="font-size:12px; font-weight:600;">
<?php echo $username; ?>
</span>
</div>
</header>
 

<div class="dashboard-content">
<!-- HALAMAN BERANDA -->
<div id="beranda-page">

<div class="page-header">

<div>
<h2>Pantauan Sistem</h2>
<p>Pemantauan kondisi sistem</p>
</div>

</div>

<div class="stats-grid">

<div class="stat-card">
<p class="stat-label">Total Pengguna</p>
<p class="stat-value"><?php echo $total_user; ?></p>
</div>

<div class="stat-card">
<p class="stat-label">Total Penjual</p>
<p class="stat-value"><?php echo $total_penjual; ?></p>
</div>

<div class="stat-card">
<p class="stat-label">Total Pembeli</p>
<p class="stat-value"><?php echo $total_pembeli; ?></p>
</div>

</div>

<div class="middle-grid">

<div class="card">
<div class="card-header">
<h3>Daftar Kantin</h3>
</div>

<div class="table-wrapper">
<table>
<thead>
<tr>
<th>Nama Kantin</th>
<th>Penjual</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php
while($data = mysqli_fetch_assoc($query_kantin)){
    $status_class = ($data['status'] == 'buka') ? 'status-buka' : 'status-tutup';
?>

<tr>
<td data-label="Nama Kantin"><?php echo $data['nama_kantin']; ?></td>
<td data-label="Penjual"><?php echo $data['nama_penjual'] ?? '-'; ?></td>
<td data-label="Status">
<span class="status-badge <?php echo $status_class; ?>">
<?php echo ucfirst($data['status']); ?>
</span>
</td>
</tr>

<?php } ?>

</tbody>
</table>
</div>
</div>


<div class="card">
<div class="card-header">
<h3>Info Sistem</h3>
</div>

<div style="padding:20px;">
<p>Total pengguna aktif sistem kantin</p>
<p style="font-weight:bold; font-size:18px;">
<?php echo $total_user; ?> User
</p>
<br>
<p>Kantin yang beroperasi</p>
<p style="font-weight:bold; font-size:18px;">
<?php echo mysqli_num_rows($query_kantin); ?> Kantin
</p>
</div>

</div>
</div>
<div class="card">

<div class="card-header">
<h3>Log Aktivitas</h3>
</div>

<div style="padding:20px;">

<div class="log-row">
<div class="log-icon">
<span class="material-symbols-outlined">person</span>
</div>

<div>
<p>Admin Login</p>
<p style="font-size:12px;">Session Active</p>
</div>

<div>
<p><?php echo date("H:i"); ?></p>
<p style="font-size:12px;"><?php echo date("d M Y"); ?></p>
</div>

<div>
<p style="color:green;">Berhasil</p>
</div>
</div>
</div>
</div>
</div>
<!-- AKHIR HALAMAN BERANDA -->

 <!-- HALAMAN TAMBAH KANTIN -->
<div id="tambah-kantin" style="display:none;">

<div class="card" style="margin-top:32px;">

<div class="card-header">
<h3>Tambah Kantin Baru</h3>
</div>

<div style="padding:24px;">

<?php
$pesan = "";
$error = "";

// PROSES TAMBAH KANTIN
if (isset($_POST['btn_simpan'])) {

    $nama_kantin = $_POST['nama_kantin'];

    // Data Penjual
    $nama_penjual = $_POST['nama_penjual'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi
    if (
        empty($nama_kantin) ||
        empty($nama_penjual) ||
        empty($username) ||
        empty($password)
    ) {

        $error = "Semua data wajib diisi!";

    } else {

        // cek username
        $cek = mysqli_query($conn,
            "SELECT id_user FROM users WHERE username='$username'"
        );

        if(mysqli_num_rows($cek) > 0){

            $error = "Username sudah digunakan!";

        } else {

            // insert penjual
            $insertUser = mysqli_query($conn,"
                INSERT INTO users(
                    nama,
                    username,
                    password,
                    role
                )
                VALUES(
                    '$nama_penjual',
                    '$username',
                    '$password',
                    'penjual'
                )
            ");

            $id_penjual = mysqli_insert_id($conn);

            // insert kantin
            mysqli_query($conn,"
                INSERT INTO kantin(
                    nama_kantin,
                    status,
                    id_penjual
                )
                VALUES(
                    '$nama_kantin',
                    'buka',
                    '$id_penjual'
                )
            ");

            $pesan = "Kantin berhasil ditambahkan!";
            echo "
            <script>
            alert('Kantin berhasil didaftarkan dan sudah masuk dashboard penjual!');
            </script>
            ";
        }
    }
}

?>



<?php if($pesan != ""): ?>
<div style="
background:#DCFCE7;
color:#166534;
padding:12px;
border-radius:8px;
margin-bottom:20px;
">
<?= $pesan ?>
</div>
<?php endif; ?>

<?php if($error != ""): ?>
<div style="
background:#FEE2E2;
color:#DC2626;
padding:12px;
border-radius:8px;
margin-bottom:20px;
">
<?= $error ?>
</div>
<?php endif; ?>

<form method="POST">

<div style="display:grid; gap:16px;">

<h3 style="margin-bottom:16px;">
Data Kantin
</h3>

<p style="margin-top:10px;">
<b>Nama Kantin</b>
</p>
<input type="text"
name="nama_kantin"
placeholder="Contoh: Kantin 11"
required
style="padding:12px; border:1px solid #ddd; border-radius:8px;">


<h3 style="margin-top:10px;">
Data Penjual
</h3>

<p style="margin-top:10px;">
<b>Nama Penjual</b>
</p>
<input type="text"
name="nama_penjual"
placeholder="Nama Penjual"
required
style="padding:12px; border:1px solid #ddd; border-radius:8px;">

<p style="margin-top:10px;">
<b>Username</b>
</p>
<input type="text"
name="username"
placeholder="Username"
required
style="padding:12px; border:1px solid #ddd; border-radius:8px;">

<p style="margin-top:10px;">
<b>Password</b>
</p>
<input type="password"
name="password"
placeholder="Password"
required
style="padding:12px; border:1px solid #ddd; border-radius:8px;">

<button
type="submit"
name="btn_simpan"
style="
padding:12px;
background:var(--primary);
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-weight:bold;
">

Simpan Kantin

</button>

</div>
</form>

</div>
</div>
</div>
<!-- AKHIR HALAMAN TAMBAH KANTIN -->

<!-- HALAMAN LAPORAN -->
<div id="laporan-page" style="display: block;">
    <div class="dashboard-box" style="background: #ffffff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin: 20px;">
        <h3 style="color: #333; margin-bottom: 5px; font-family: sans-serif;">Laporan Grafik Per Kantin</h3>
        <p id="status-grafik" style="color: #666; font-size: 14px; margin-bottom: 25px; font-family: sans-serif;">
            Memuat data tren penjualan masing-masing kantin...
        </p>

        <div class="chart-container" style="position: relative; height: 400px; width: 100%;">
            <canvas id="grafikPerKantin"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctxPerKantin = document.getElementById('grafikPerKantin').getContext('2d');

fetch('../BackEnd/auth/proses_laporan.php')
    .then(response => response.json())
    .then(data => {
        // Debug dulu di console browser
        console.log("Data dari server:", data);

        // Cek error dari PHP
        if (data.error) {
            document.getElementById('status-grafik').innerText = "Error: " + data.error;
            if (data.debug_hint) {
                console.warn("Debug Hint:", data.debug_hint);
            }
            return;
        }

        // Cek jika tidak ada minggu
        if (!data.weeks || data.weeks.length === 0) {
            document.getElementById('status-grafik').innerText = "Belum ada data penjualan di database.";
            return;
        }

        document.getElementById('status-grafik').innerText = "Visualisasi perbandingan tren omset mingguan per kantin";

        const labelMinggu = data.weeks;
        const kantinData = data.kantin_data;
        
        // === 10 KANTIN DENGAN WARNA BERBEDA ===
        const kumpulanDatasetKantin = [];

        // Warna untuk 10 kantin
        const warnaKantin = {
            'Kantin Ceria':      { utama: 'rgba(46, 204, 113, 1)',      bg: 'rgba(46, 204, 113, 0.2)' },    // Hijau
            'Kantin Mardika':    { utama: 'rgba(52, 152, 219, 1)',     bg: 'rgba(52, 152, 219, 0.2)' },    // Biru
            'Kantin Bu Dian':    { utama: 'rgba(155, 89, 182, 1)',      bg: 'rgba(155, 89, 182, 0.2)' },    // Ungu
            'Kantin Bu Kom':     { utama: 'rgba(241, 196, 15, 1)',      bg: 'rgba(241, 196, 15, 0.2)' },    // Kuning
            'Kantin Erna':       { utama: 'rgba(231, 76, 60, 1)',      bg: 'rgba(231, 76, 60, 0.2)' },    // Merah
            'Kantin Pak Angga':  { utama: 'rgba(30, 136, 229, 1)',      bg: 'rgba(30, 136, 229, 0.2)' },    // Biru Muda
            'Kantin Pak Basuni': { utama: 'rgba(255, 112, 67, 1)',     bg: 'rgba(255, 112, 67, 0.2)' },    // Oranye
            'Kantin Pak Fajar':  { utama: 'rgba(0, 150, 136, 1)',      bg: 'rgba(0, 150, 136, 0.2)' },    // Teal
            'Kantin Pak Sahudi': { utama: 'rgba(121, 85, 72, 1)',      bg: 'rgba(121, 85, 72, 0.2)' },    // Coklat
            'Kantin Pak Sukamto':{ utama: 'rgba(158, 158, 158, 1)',    bg: 'rgba(158, 158, 158, 0.2)' }     // Abu
        };

        // Default warna kalau nama kantin tidak dikenal
        const warnaDefault = { utama: 'rgba(100, 100, 100, 1)', bg: 'rgba(100, 100, 100, 0.2)' };

        Object.keys(kantinData).forEach(namaKantin => {
            // Ambil warna sesuai kantin
            const warna = warnaKantin[namaKantin] || warnaDefault;

            // Ambil data omset per minggu (pake 0 kalau kosong)
            const dataOmset = labelMinggu.map(minggu => {
                return kantinData[namaKantin][minggu] || 0;
            });

            // Push ke dataset
            kumpulanDatasetKantin.push({
                label: namaKantin,
                data: dataOmset,
                backgroundColor: warna.bg,
                borderColor: warna.utama,
                borderWidth: 3,
                tension: 0.3,
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true
            });
        });

        // Gambar Grafik
        new Chart(ctxPerKantin, {
            type: 'line',
            data: {
                labels: labelMinggu,
                datasets: kumpulanDatasetKantin
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => 'Rp ' + value.toLocaleString('id-ID')
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: context => {
                                let label = context.dataset.label || '';
                                if (label) label += ': ';
                                if (context.parsed.y !== null) {
                                    label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                                return label;
                            }
                        }
                    },
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });

    })
    .catch(err => {
        console.error("Fetch Error:", err);
        document.getElementById('status-grafik').innerText = "Gagal konek ke server. Cek Console (F12).";
    });
</script>
<!-- AKHIR HALAMAN LAPORAN -->

<div id="manajemen-user" style="display:none;">
<div class="card" style="margin-top:32px;">

<div class="card-header">
<h3>Manajemen User</h3>
</div>

<div style="padding:24px;">

<form action="" method="POST" style="margin-bottom:24px;">

<h4 style="margin-bottom:16px;">Tambah Penjual</h4>

<div style="display:grid; gap:16px;">

<input type="text" name="nama" placeholder="Nama Penjual" required
style="padding:12px; border:1px solid #ddd; border-radius:8px;">

<input type="text" name="username_baru" placeholder="Username" required
style="padding:12px; border:1px solid #ddd; border-radius:8px;">

<input type="password" name="password_baru" placeholder="Password" required
style="padding:12px; border:1px solid #ddd; border-radius:8px;">

<button type="submit" name="tambah_penjual"
style="padding:12px; background:var(--primary); color:white; border:none; border-radius:8px; cursor:pointer;">

Tambah Penjual

</button>

</div>
</form>

<div class="table-wrapper">

<table>

<thead>
<tr>
<th>Nama</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$result_user = mysqli_query($conn, "SELECT * FROM users");

while($user = mysqli_fetch_assoc($result_user)){
?>

<tr>

<td data-label="Nama">
<?php echo $user['nama']; ?>
</td>

<td data-label="Username">
<?php echo $user['username']; ?>
</td>

<td data-label="Role">
<?php echo ucfirst($user['role']); ?>
</td>
<td data-label="Aksi">

<?php if($user['role'] != 'admin'){ ?>

<a href="?hapus=<?php echo $user['id_user']; ?>"
onclick="return confirm('Yakin ingin menghapus user ini?')"
style="padding:8px 12px; background:red; color:white; border-radius:6px; text-decoration:none; font-size:12px;">

Hapus

</a>

<?php } else { ?>

<span style="color:gray; font-size:12px;">
Admin Utama
</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>
<footer>
<div>© 2026 Kantin-Kita</div>
</footer>

</main>
</div> 

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Objek global untuk menyimpan grafik agar tidak terjadi tumpang tindih (error: chart already exists)
let chartInstance = null; 

function showPage(page){
    let beranda = document.getElementById("beranda-page");
    let laporan = document.getElementById("laporan-page");
    let tambahKantin = document.getElementById("tambah-kantin");
    let user = document.getElementById("manajemen-user");

    if (beranda) beranda.style.display = "none";
    if (laporan) laporan.style.display = "none";
    if (tambahKantin) tambahKantin.style.display = "none";
    if (user) user.style.display = "none";

    if(page == "beranda" && beranda) beranda.style.display = "block";
    if(page == "tambah-kantin" && tambahKantin) tambahKantin.style.display = "block";
    if(page == "manajemen-user" && user) user.style.display = "block";
    
    // JIKA MENU LAPORAN DIKLIK
    if(page == "laporan" && laporan){
        laporan.style.display = "block";
        // Panggil fungsi untuk menggambar grafik SETELAH elemennya tampil di layar
        muatGrafikDinamis(); 
    }
}

// Jalankan halaman pertama kali
showPage('beranda');

// Fungsi khusus untuk mengambil data dan menggambar grafik
function muatGrafikDinamis() {
    const ctx = document.getElementById('grafikPerKantin');
    if (!ctx) return;

    // Ambil data dari BackEnd
    fetch('../BackEnd/auth/proses_laporan.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                document.getElementById('status-grafik').innerText = "Error: " + data.error;
                return;
            }

            if (!data.weeks || data.weeks.length === 0) {
                document.getElementById('status-grafik').innerText = "Belum ada data penjualan dengan status 'selesai'.";
                return;
            }

            document.getElementById('status-grafik').innerText = "Visualisasi perbandingan tren omset mingguan per kantin";

            const labelMinggu = data.weeks;
            const kantinData = data.kantin_data;
            const kumpulanDataset = [];

            // Mengenerate warna
            const ambilWarna = () => {
                const r = Math.floor(Math.random() * 130) + 80;
                const g = Math.floor(Math.random() * 130) + 80;
                const b = Math.floor(Math.random() * 130) + 80;
                return { bg: `rgba(${r}, ${g}, ${b}, 0.2)`, border: `rgba(${r}, ${g}, ${b}, 1)` };
            };

            Object.keys(kantinData).forEach(namaKantin => {
                const warna = ambilWarna();
                const dataOmset = labelMinggu.map(minggu => kantinData[namaKantin][minggu] || 0);

                kumpulanDataset.push({
                    label: namaKantin,
                    data: dataOmset,
                    backgroundColor: warna.bg,
                    borderColor: warna.border,
                    borderWidth: 3,
                    tension: 0.3,
                    pointRadius: 5,
                    fill: false
                });
            });

            // Hancurkan grafik lama jika sebelumnya sudah pernah digambar (mencegah error duplikasi)
            if (chartInstance !== null) {
                chartInstance.destroy();
            }

            // Gambar ulang grafik dengan data terbaru
            chartInstance = new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: labelMinggu,
                    datasets: kumpulanDataset
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: value => 'Rp ' + value.toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        })
        .catch(err => {
            document.getElementById('status-grafik').innerText = "Gagal memuat data dari server.";
            console.error(err);
        });
}
</script>

</body>
</html>