<?php
session_start();
include '../BackEnd/config/koneksi.php'; 

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'penjual') {
    header("Location: ../Login/Login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// ✅ AMBIL id_kantin SEBELUM POST handling
$kantin_query = mysqli_query($conn, "SELECT * FROM kantin WHERE id_penjual= '$id_user'");
$kantin = mysqli_fetch_assoc($kantin_query);
$id_kantin = $kantin['id_kantin'] ?? 0;

if (!$id_kantin) {
    die("Kantin tidak ditemukan!");
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // TAMBAH PRODUK
    if (isset($_POST['action']) && $_POST['action'] === 'add_produk') {
        $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
        $harga = (int)$_POST['harga'];
        $stok = (int)$_POST['stok'];
        $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
        $id_kantin_post = (int)$_POST['id_kantin'];
        
        $gambar = '';

        if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
            $namaFile = time() . '_' . $_FILES['gambar']['name'];
            $tmp = $_FILES['gambar']['tmp_name'];
            $path = "../uploads/" . $namaFile;
            move_uploaded_file($tmp, $path);
            $gambar = "../uploads/" . $namaFile;
        }

        $insert = mysqli_query($conn, "
            INSERT INTO produk 
            (id_kantin, nama_produk, harga, stok, deskripsi, gambar, item_baru) 
            VALUES 
            ($id_kantin_post, '$nama_produk', $harga, $stok, '$deskripsi', '$gambar', 1)
        ");
        
        if ($insert) {
            header("Location: DashboardPenjual.php?success=1");
            exit;
        } else {
            header("Location: DashboardPenjual.php?error=1");
            exit;
        }
    }
    
    // Hapus Produk
    if (isset($_POST['action']) && $_POST['action'] === 'delete_produk') {
        $id_produk = (int)$_POST['id_produk'];
        $delete = mysqli_query($conn, "DELETE FROM produk WHERE id_produk = $id_produk");
    }
    
    // TOGGLE STOK
    if (isset($_POST['action']) && $_POST['action'] === 'toggle_stok') {
        $id_produk = (int)$_POST['id_produk'];
        $stok_baru = (int)$_POST['stok_baru'];
        
        $toggle = mysqli_query($conn, "UPDATE produk SET stok = $stok_baru WHERE id_produk = $id_produk");
        
        if ($toggle) {
            header("Location: DashboardPenjual.php");
            exit;
        }
    }

    // UPDATE PRODUK
    if (isset($_POST['action']) && $_POST['action'] === 'update_produk') {
        $id_produk = (int)$_POST['id_produk'];
        $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
        $harga = (int)$_POST['harga'];
        $stok = (int)$_POST['stok'];
        $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

        $update = mysqli_query($conn, "
            UPDATE produk 
            SET 
                nama_produk='$nama_produk',
                harga='$harga',
                stok='$stok',
                deskripsi='$deskripsi'
            WHERE id_produk='$id_produk'
        ");
        
        if ($update) {
            echo "<script>
                alert('Produk berhasil diupdate!');
                window.location.href = 'DashboardPenjual.php';
            </script>";
        } else {
            echo "<script>
                alert('Gagal mengupdate produk');
                window.location.href = 'DashboardPenjual.php';
            </script>";
        }
    }
    
    // ============================================================
// UPDATE STATUS PESANAN (VERSI PER KANTIN)
// ============================================================
    if (isset($_POST['action']) && $_POST['action'] === 'update_status_pesanan') {
        $id_pesanan = (int)$_POST['id_pesanan'];
        $status_baru = mysqli_real_escape_string($conn, $_POST['status']);
        
        // 1. UPDATE status DI detail_pesanan UNTUK KANTIN INI SAJA
        $update_detail = mysqli_query($conn, "
            UPDATE detail_pesanan dp
            INNER JOIN produk pr ON dp.id_produk = pr.id_produk
            SET dp.status_kantin = '$status_baru'
            WHERE dp.id_pesanan = $id_pesanan 
            AND pr.id_kantin = $id_kantin
        ");
        
        // 2. CEK apakah SEMUA KANTIN sudah selesai
        $cek_selesai = mysqli_query($conn, "
            SELECT dp.status_kantin 
            FROM detail_pesanan dp
            WHERE dp.id_pesanan = $id_pesanan
        ");
        
        $semua_selesai = true;
        while($row = mysqli_fetch_assoc($cek_selesai)) {
            if($row['status_kantin'] != 'selesai') {
                $semua_selesai = false;
                break;
            }
        }
        
        // 3. Kalau semua kantin sudah selesai, BARU update status pesanan utama
        if($semua_selesai) {
            mysqli_query($conn, "UPDATE pesanan SET status = 'selesai' WHERE id_pesanan = $id_pesanan");
            
            // Buat notifikasi ke pembeli
            $pesanan_info = mysqli_query($conn, "SELECT id_user FROM pesanan WHERE id_pesanan = $id_pesanan");
            $data = mysqli_fetch_assoc($pesanan_info);
            
            if($data) {
                $id_pembeli = $data['id_user'];
                $nomor = substr($id_pesanan, -4);
                $pesan = "Pesanan #$nomor telah selesai!";
                
                mysqli_query($conn, "
                    INSERT INTO notifikasi (id_user, id_pesanan, pesan, jenis) 
                    VALUES ('$id_pembeli', $id_pesanan, '$pesan', 'pesanan_selesai')
                ");
            }
        }
        
        if ($update_detail) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
        }
        exit;
    }
}

// ========================================================
// QUERY PRODUK & PESANAN
// ========================================================
$produk_query = mysqli_query($conn, "SELECT * FROM produk WHERE id_kantin = $id_kantin");
$pesanan_query = mysqli_query($conn, "
    SELECT 
        p.id_pesanan, 
        p.tanggal_pesanan, 
        p.status, 
        u.nama as nama_pembeli,
        SUM(dp.jumlah * pr.harga) as total_harga_kantin
    FROM pesanan p
    INNER JOIN users u ON p.id_user = u.id_user
    INNER JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
    INNER JOIN produk pr ON dp.id_produk = pr.id_produk
    WHERE pr.id_kantin = $id_kantin
    AND p.status != 'selesai'
    GROUP BY p.id_pesanan, p.tanggal_pesanan, p.status, u.nama
    ORDER BY p.tanggal_pesanan DESC
    LIMIT 30
");
?>

<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
        :root {

    --primary: #6F4E37;
    --primary-light: #F5EFE8;

    --background: #FDFBF7;

    --surface: #FFFFFF;
    --surface-variant: #F9F7F2;

    --on-background: #3B2A22;
    --on-surface-variant: #6B5B52;

    --outline: #E6DDD4;

    --text-secondary: #8A7A70;

    --error: #D9534F;

    --success: #6B8E23;

    --warning: #C27C2C;
}

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background);
            color: var(--on-background);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        /* Sidebar Navigation */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 260px;
            background: var(--surface);
            border-right: 1px solid var(--outline);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 32px 24px;
            text-align: center;
        }

        .profile-img-container {
            width: 64px;
            height: 64px;
            margin: 0 auto 12px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--outline);
        }

        .profile-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-title {
            font-size: 20px;
            font-weight: 800;
            color: var(--on-background);
        }

        .sidebar-subtitle {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-secondary);
        }

        .nav-links {
            flex: 1;
            padding: 0 12px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            text-decoration: none;
            color: var(--on-surface-variant);
            font-weight: 500;
            font-size: 14px;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.2s;
        }

        .nav-item.active {
            background: var(--background);
            color: var(--primary);
            border-right: 3px solid var(--primary);
            border-radius: 8px 0 0 8px;
        }

        .nav-item:hover:not(.active) {
            background: var(--surface-variant);
            color: var(--primary);
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid var(--outline);
        }

        .role-btn {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 16px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            height: 64px;
            background: rgba(255, 255, 255, 0.9);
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

        .header-left {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .mobile-brand { display: none; font-weight: 900; color: var(--primary); }

        .search-bar {
            background: var(--surface-variant);
            border: 1px solid var(--outline);
            border-radius: 20px;
            padding: 6px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 13px;
            width: 180px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .icon-btn {
            background: none;
            border: none;
            color: var(--primary);
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            position: relative;
        }

        .badge {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
            background: #ef4444;
            border-radius: 50%;
        }

        /* Dashboard Canvas */
        .canvas {
            padding: 32px;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        .welcome-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 32px;
        }

        .h2 { font-size: 32px; font-weight: 700; margin-bottom: 4px; }
        .subtitle { color: var(--on-surface-variant); }

        .date-chip {
            background: var(--surface);
            border: 1px solid var(--outline);
            padding: 10px 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--surface);
            padding: 24px;
            border-radius: 16px;
            border: 1px solid var(--outline);
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon-box {
            padding: 8px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 8px;
        }

        .stat-trend { font-weight: 700; font-size: 14px; color: #166534; }
        .stat-label { font-size: 12px; text-transform: uppercase; color: var(--text-secondary); letter-spacing: 0.05em; }
        .stat-value { font-size: 28px; font-weight: 700; }

        .progress-bar {
            height: 4px;
            background: var(--outline);
            border-radius: 2px;
            margin-top: 16px;
            overflow: hidden;
        }
        .progress-fill { height: 100%; background: var(--primary); width: 75%; }

        .wide-card { grid-column: span 2; }

        .chart-placeholder {
            height: 100px;
            display: flex;
            align-items: flex-end;
            gap: 6px;
            margin: 12px 0;
        }
        .chart-bar { flex: 1; background: var(--surface-variant); border-radius: 4px 4px 0 0; transition: background 0.3s; }
        .chart-bar:hover { background: var(--primary); }
        .chart-bar.active { background: var(--primary); height: 100%; }

        /* Main Layout Splits */
        .dashboard-split {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 32px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .orders-list { display: flex; flex-direction: column; gap: 16px; }

        .order-card {
            background: var(--surface);
            padding: 16px;
            border-radius: 12px;
            border: 1px solid var(--outline);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s;
        }

        .order-card:hover { border-color: var(--primary); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

        .order-info { display: flex; align-items: center; gap: 16px; }
        .order-id { width: 48px; height: 48px; background: var(--surface-variant); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--primary); }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .status-preparing { background: #ffedd5; color: #9a3412; }
        .status-pending { background: var(--outline); color: var(--text-secondary); }
        .status-ready { background: #dcfce7; color: #166534; }

        /* Toggles Styling */
        .side-panel { display: flex; flex-direction: column; gap: 24px; }

        .panel-card {
            background: var(--surface);
            padding: 24px;
            border-radius: 16px;
            border: 1px solid var(--outline);
        }

        .toggle-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
        }
        .toggle-item:hover { background: var(--surface-variant); }

        .food-thumb { width: 40px; height: 40px; border-radius: 6px; overflow: hidden; }
        .food-thumb img { width: 100%; height: 100%; object-fit: cover; }

        /* Custom Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: var(--outline);
            transition: .3s;
            border-radius: 24px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 18px; width: 18px;
            left: 3px; bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }
        input:checked + .slider { background-color: var(--primary); }
        input:checked + .slider:before { transform: translateX(20px); }

        /* Checklist */
        .orders-section {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--outline);
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            margin-bottom: 32px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h3 {
            font-size: 20px;
            font-weight: 700;
            color: var(--on-background);
        }

        /* Filter Chips (Opsional) */
        .filter-chips { display: flex; gap: 8px; }
        .chip {
            background: transparent;
            border: 1px solid var(--outline);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            cursor: pointer;
        }
        .chip.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* --- Daftar Pesanan --- */
        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .order-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            background: var(--surface-variant); /* Warna sedikit abu untuk kontras */
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .order-card:hover {
            background: white;
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(111, 78, 55, 0.1);
        }

        /* Bagian Kiri (ID & Nama) */
        .order-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .order-id-badge {
            width: 48px;
            height: 48px;
            background: white;
            color: var(--primary);
            border: 1px solid var(--outline);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        .order-details {
            display: flex;
            flex-direction: column;
        }

        .food-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--on-background);
            margin: 0;
        }

        .order-time {
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        /* Bagian Kanan (Status & Tombol) */
        .order-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Variasi Warna Status */
        .status-badge.status-pending { background: #FEF3C7; color: #92400E; } /* Kuning */
        .status-badge.status-preparing { background: #FFEDD5; color: #C2410C; } /* Oranye */
        .status-badge.status-ready { background: #DCFCE7; color: #15803D; } /* Hijau */

        .action-btn {
            background: white;
            border: 1px solid var(--outline);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            cursor: pointer;
            transition: 0.2s;
        }

        .action-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* --- Responsive Mobile --- */
        @media (max-width: 600px) {
            .order-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            
            .order-right {
                width: 100%;
                justify-content: space-between;
                border-top: 1px solid var(--outline);
                padding-top: 12px;
            }
            
            .order-left {
                width: 100%;
            }
            
            .section-header h3 {
                font-size: 18px;
            }
        }


        /* Footer */
        footer {
            margin-top: auto;
            padding: 32px;
            border-top: 1px solid var(--outline);
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-secondary);
            background: var(--surface);
        }

        /* MOBILE RESPONSIVENESS */
        @media (max-width: 1024px) {
            .dashboard-split {
                grid-template-columns: 1fr;
            }
            .wide-card { grid-column: span 1; }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .main-content {
                margin-left: 0;
            }
        }

            .mobile-brand { display: block; }
            .header-left nav, .search-bar { display: none; }

            .canvas { padding: 20px; }
            
            .welcome-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .order-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .order-actions {
                width: 100%;
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-top: 1px solid var(--outline);
                padding-top: 12px;
            }

            /* Class helper */
            .hidden { 
                display: none !important; 
            }

            /* Produk card enhanced */
            .produk-card {
                background: var(--surface);
                padding: 20px;
                border-radius: 16px;
                border: 1px solid var(--outline);
                display: flex;
                gap: 16px;
                transition: all 0.2s;
            }

            .produk-card:hover {
                border-color: var(--primary);
                box-shadow: 0 8px 24px rgba(111, 78, 55, 0.15);
                transform: translateY(-2px);
            }

            /* Stok indicator */
            .stok-tersedia {
                color: var(--success);
            }

            .stok-habis {
                color: var(--error);
                font-weight: 700;
            }

            /* Section header */
            .section-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 24px;
                flex-wrap: wrap;
                gap: 12px;
            }

            .section-header h3 {
                font-size: 20px;
                font-weight: 700;
            }

                    /* ========================================== */
            /* ADD PRODUCT SECTION - HERO STYLE */
            /* ========================================== */
            
            .add-product-hero {
                background: linear-gradient(135deg, #6F4E37 0%, #5D4037 100%);
                border-radius: 20px;
                padding: 32px;
                margin-bottom: 32px;
                position: relative;
                overflow: hidden;
                box-shadow: 0 8px 32px rgba(111, 78, 55, 0.25);
            }

            .add-product-hero::before {
                content: '';
                position: absolute;
                top: -40%;
                right: -15%;
                width: 280px;
                height: 280px;
                background: rgba(255,255,255,0.07);
                border-radius: 50%;
            }

            .add-product-hero::after {
                content: '';
                position: absolute;
                bottom: -25%;
                left: -8%;
                width: 180px;
                height: 180px;
                background: rgba(255,255,255,0.04);
                border-radius: 50%;
            }

            .add-product-content {
                display: flex;
                justify-content: space-between;
                align-items: center;
                position: relative;
                z-index: 1;
            }

            .add-product-text h3 {
                font-family: 'Playfair Display', serif;
                font-size: 26px;
                font-weight: 700;
                color: white;
                margin-bottom: 8px;
            }

            .add-product-text p {
                color: rgba(255,255,255,0.75);
                font-size: 14px;
            }

            .btn-add-hero {
                background: white;
                color: #6F4E37;
                border: none;
                padding: 14px 28px;
                border-radius: 12px;
                font-size: 15px;
                font-weight: 600;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 10px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            }

            .btn-add-hero:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            }

            /* ========================================== */
            /* MODAL STYLES */
            /* ========================================== */
            
            .modal-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(45, 36, 30, 0.6);
                backdrop-filter: blur(4px);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1000;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }

            .modal-backdrop.active {
                opacity: 1;
                visibility: visible;
            }

            .modal-content {
                background: white;
                border-radius: 20px;
                width: 100%;
                max-width: 520px;
                max-height: 90vh;
                overflow-y: auto;
                transform: scale(0.9) translateY(20px);
                transition: all 0.3s ease;
                box-shadow: 0 24px 48px rgba(111, 78, 55, 0.2);
            }

            .modal-backdrop.active .modal-content {
                transform: scale(1) translateY(0);
            }

            .modal-header {
                padding: 24px 28px;
                border-bottom: 1px solid #E5E1DA;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .modal-header h3 {
                font-family: 'Playfair Display', serif;
                font-size: 22px;
                font-weight: 700;
                color: #2D241E;
            }

            .btn-close-modal {
                width: 36px;
                height: 36px;
                border-radius: 50%;
                border: none;
                background: #F5F1ED;
                color: #8C6A51;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s;
            }

            .btn-close-modal:hover {
                background: #E5E1DA;
                color: #2D241E;
            }

            .modal-body {
                padding: 28px;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-label {
                display: block;
                font-size: 13px;
                font-weight: 600;
                color: #544A42;
                margin-bottom: 8px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .form-input, .form-textarea {
                width: 100%;
                padding: 14px 16px;
                border: 2px solid #E5E1DA;
                border-radius: 12px;
                font-size: 15px;
                font-family: 'Inter', sans-serif;
                color: #2D241E;
                background: white;
                transition: all 0.2s;
            }

            .form-input:focus, .form-textarea:focus {
                outline: none;
                border-color: #6F4E37;
                box-shadow: 0 0 0 4px rgba(111, 78, 55, 0.1);
            }

            .form-textarea {
                min-height: 100px;
                resize: vertical;
            }

            .form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            .btn-submit-form {
                width: 100%;
                padding: 16px;
                background: #6F4E37;
                color: white;
                border: none;
                border-radius: 12px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                transition: all 0.2s;
            }

            .btn-submit-form:hover {
                background: #5D4037;
            }

            /* ========================================== */
            /* PRODUCT GRID SECTION */
            /* ========================================== */
            
            .section-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 24px;
                flex-wrap: wrap;
                gap: 16px;
            }

            .section-title {
                font-family: 'Playfair Display', serif;
                font-size: 24px;
                font-weight: 700;
                color: #2D241E;
            }

            .product-stats {
                display: flex;
                align-items: center;
                gap: 16px;
            }

            .product-count {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 14px;
                color: #8C6A51;
            }

            .count-badge {
                background: #F5EFEB;
                color: #6F4E37;
                padding: 6px 14px;
                border-radius: 20px;
                font-weight: 600;
                font-size: 13px;
            }

            .legend-container {
                display: flex;
                gap: 20px;
            }

            .legend-item {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                color: #8C6A51;
            }

            .legend-dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
            }

            .legend-dot.green { background: #166534; }
            .legend-dot.red { background: #B3261E; }

            /* Product Grid */
            .product-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 20px;
            }

            .product-card {
                background: white;
                border-radius: 16px;
                border: 1px solid #E5E1DA;
                overflow: hidden;
                transition: all 0.3s ease;
            }

            .product-card:hover {
                border-color: #8D6E63;
                box-shadow: 0 12px 32px rgba(111, 78, 55, 0.12);
                transform: translateY(-4px);
            }

            .product-image-area {
                width: 100%;
                height: 160px;
                background: #F9F7F2;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                overflow: hidden;
            }

            .product-image-area img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .product-image-placeholder {
                color: #D4CCC0;
                font-size: 48px;
            }

            .stock-badge {
                position: absolute;
                top: 12px;
                right: 12px;
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
            }

            .stock-badge.available {
                background: rgba(22, 163, 74, 0.9);
                color: white;
            }

            .stock-badge.unavailable {
                background: rgba(179, 38, 30, 0.9);
                color: white;
            }

            .product-details {
                padding: 20px;
            }

            .product-name {
                font-size: 17px;
                font-weight: 600;
                color: #2D241E;
                margin-bottom: 4px;
            }

            .product-price {
                font-size: 18px;
                font-weight: 700;
                color: #6F4E37;
                margin-bottom: 12px;
            }

            .product-stock {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 12px;
            }

            .stock-indicator {
                width: 10px;
                height: 10px;
                border-radius: 50%;
            }

            .stock-indicator.available { background: #166534; }
            .stock-indicator.unavailable { background: #B3261E; }

            .stock-text {
                font-size: 13px;
                color: #544A42;
            }

            .stock-text.out { color: #B3261E; font-weight: 600; }

            .product-description {
                font-size: 12px;
                color: #8C6A51;
                line-height: 1.5;
                margin-bottom: 16px;
            }

            .product-actions {
                display: flex;
                gap: 10px;
                padding-top: 16px;
                border-top: 1px solid #E5E1DA;
            }

            .btn-action {
                flex: 1;
                padding: 10px;
                border-radius: 8px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                transition: all 0.2s;
            }

            .btn-toggle {
                background: #F5EFEB;
                color: #6F4E37;
                border: 1px solid #E5E1DA;
            }

            .btn-toggle:hover {
                background: #6F4E37;
                color: white;
            }

            .btn-delete {
                background: white;
                color: #B3261E;
                border: 1px solid #FECDD3;
            }

            .btn-delete:hover {
                background: #B3261E;
                color: white;
            }

            /* Empty State */
            .empty-state {
                grid-column: 1 / -1;
                text-align: center;
                padding: 60px 20px;
            }

            .empty-icon {
                font-size: 56px;
                color: #E5E1DA;
                margin-bottom: 16px;
            }

            .empty-title {
                font-size: 18px;
                font-weight: 600;
                color: #2D241E;
                margin-bottom: 8px;
            }

            .empty-text {
                font-size: 14px;
                color: #8C6A51;
            }

            /* Touch Optimization */
            .toggle-item {
                padding: 16px 12px; /* Larger tap target */
            }
            .switch {
                width: 52px;
                height: 28px;
            }
            .slider:before {
                height: 22px; width: 22px;
            }
            input:checked + .slider:before { transform: translateX(24px); }

            footer {
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 24px 20px;
            }
            .footer-links {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 16px;
            }
            .form-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            .form-title {
                font-size: 22px;
                font-weight: 700;
                margin-bottom: 24px;
                color: var(--primary);
            }

            .btn-submit {
                background: var(--primary);
                color: white;
                border: none;
                padding: 14px 20px;
                border-radius: 10px;
                font-weight: 600;
                cursor: pointer;
                transition: 0.2s;
            }

            .btn-submit:hover {
                background: #5d4037;
            }

            @media(max-width:768px){
                .form-grid{
                    grid-template-columns: 1fr;
                }
            }

            .produk-list{
                display:grid;
                grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
                gap:20px;
            }

            .produk-card{
                background:white;
                border:1px solid var(--outline);
                border-radius:16px;
                overflow:hidden;
                transition:0.3s;
            }

            .produk-card:hover{
                transform:translateY(-4px);
                box-shadow:0 10px 30px rgba(0,0,0,0.08);
            }

            .produk-img{
                width:100%;
                height:180px;
                overflow:hidden;
                background:var(--surface-variant);
            }

            .produk-img img{
                width:100%;
                height:100%;
                object-fit:cover;
            }

            .produk-info{
                padding:18px;
            }

            .produk-nama{
                font-size:18px;
                font-weight:700;
            }

            .produk-harga{
                color:var(--primary);
                font-size:20px;
                font-weight:700;
                margin-top:6px;
            }

            .produk-actions{
                display:flex;
                gap:10px;
                margin-top:18px;
            }

            .btn-action{
                flex:1;
                border:none;
                padding:10px;
                border-radius:10px;
                cursor:pointer;
                font-weight:600;
                background:var(--primary-light);
                color:var(--primary);
            }

            .btn-danger{
                background:#fee2e2;
                color:#dc2626;
            }

            /* ========================================= */
            /* BUTTON ORANGE MODERN */
            /* ========================================= */

            .btn-orange {
                background: linear-gradient(135deg, #FF7A30, #FF5E2E);
                color: white;
                border: none;
                border-radius: 14px;
                padding: 14px 24px;
                font-size: 15px;
                font-weight: 700;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                gap: 10px;
                transition: 0.25s ease;
                box-shadow: 0 6px 18px rgba(255, 122, 48, 0.25);
            }

            .btn-orange:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 24px rgba(255, 122, 48, 0.35);
            }

            /* ========================================= */
            /* CARD FORM TAMBAH PRODUK */
            /* ========================================= */

            .add-product-card {
    background: white;
    border: 1px solid var(--outline);
    border-radius: 24px;
    padding: 28px;
    margin-top: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
}

/* TITLE */
.form-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 28px;
    color: var(--on-background);
}

/* GRID */
.form-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
}

/* CARD */
.input-card {
    border: 1px solid #ECE7E2;
    border-radius: 18px;
    padding: 18px;
    background: #fff;
    transition: 0.2s;
    width: 100%;
}

.input-card:hover {
    border-color: #FF7A30;
    box-shadow: 0 8px 18px rgba(255,122,48,0.08);
}

/* LABEL */
.input-card label {
    display: block;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 14px;
    color: #2D241E;
}

/* WRAP */
.input-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
}

/* ICON */
.input-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    background: #FFF1E8;
    color: #FF7A30;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

/* INPUT */
.form-input-modern {
    width: 100%;
    min-width: 0;
    border: 1px solid #E8E1DA;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 14px;
    outline: none;
    transition: 0.2s;
}

/* FOCUS */
.form-input-modern:focus {
    border-color: #FF7A30;
    box-shadow: 0 0 0 4px rgba(255,122,48,0.08);
}

/* TEXTAREA */
.textarea-modern {
    min-height: 100px;
    resize: vertical;
}

/* BUTTON */
.btn-save {
    background: #FF7A30;
    color: white;
    border: none;
    padding: 14px 24px;
    border-radius: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.btn-save:hover {
    background: #e86822;
}

/* MOBILE */
@media(max-width:768px){

    .form-title{
        font-size: 22px;
    }

    .add-product-card{
        padding: 18px;
    }

    .input-wrap{
        flex-direction: row;
    }

    .btn-save{
        width: 100%;
    }
}

    </style>
</head>
<body>
<!-- Sidebar Navigation -->
<aside class="sidebar">
<div class="sidebar-header">

<h1 class="sidebar-title">Kantin-Kita</h1>
<p class="sidebar-subtitle">Penjual Kita</p>
</div>
<nav class="nav-links">
<a class="nav-item active" href="DashboardPenjual.php">
<span class="material-symbols-outlined">dashboard</span>
                Beranda
            </a>

<div class="sidebar-footer">
<a class="nav-item" href="../Login/Login.php" style="color: var(--error)"><span class="material-symbols-outlined">logout</span> Sign Out</a>
</div>
</aside>
<!-- Main Content Area -->
<main class="main-content">
<header>
<div class="header-left">
<span class="mobile-brand">Kantin-Kita</span>
<nav class="desktop-nav" style="display: flex; gap: 20px;">
</div>
<div class="header-actions">
<div class="search-bar">
<span class="material-symbols-outlined" style="font-size: 18px; color: var(--text-secondary)">search</span>
<input placeholder="Cari Menu..." type="text"/>
</div>
<div style="width: 32px; height: 32px; border-radius: 50%; overflow: hidden; border: 1px solid var(--outline);">

    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDClpImjef_40SE-pJ3TKkuqGfC6KwIktXw1I9Ss4j242ApULfV62l3The01G1rP7wNm-pT2kiaClY3BmA4EKfqz4zCBHLGOVGM-Ua0E0yY1lIAcrL8_R-4eWc3W6esMkvisd9v7yOHsqSKX3PRpaHLsCR5WmheE8ZVl2ik1HZy4SG8gTJgLaBhusFDNFcQobl6zBweO5jcUNvgss7SRF6DQ4ZIt1uI4dILyOcQ5ehQCzPVwH1cLxRfG21JWy0frX0Z2AEAYy0h-q4" style="width: 100%; height: 100%; object-fit: cover;"/>
    <a href="../Profil/profil_penjual.php" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></a>
</div>
</div>
</header>
<div class="canvas">
<div class="welcome-section">
<div>
<h2 class="h2"><?php echo $kantin['nama_kantin']; ?></h2>
<p class="subtitle">Selamat datang.</p>
</div>
</div>

<!-- ============================================ -->
<!-- MANAJEMEN PRODUK + KETERANGAN STOK -->
<!-- ============================================ -->

<!-- FORM TAMBAH PRODUK -->
<div id="formTambah" class="add-product-card">

    <h3 class="form-title">
        <i class="fas fa-utensils" style="color:#FF7A30;"></i>
        Tambah Produk Baru
    </h3>

   <form method="POST" action="../Dashboard/DashboardPenjual.php" enctype="multipart/form-data">

        <input type="hidden" name="action" value="add_produk">
        <input type="hidden" name="id_kantin" value="<?= $id_kantin ?>">

        <div class="form-grid-modern">

            <!-- NAMA PRODUK -->
            <div class="input-card">
                <label>Nama Produk</label>

                <div class="input-wrap">
                    <div class="input-icon">
                        <i class="fas fa-burger"></i>
                    </div>

                    <input 
                        type="text"
                        name="nama_produk"
                        class="form-input-modern"
                        placeholder="Contoh: Nasi Ayam"
                        required
                    >
                </div>
            </div>

            <!-- HARGA -->
            <div class="input-card">
                <label>Harga (Rp)</label>

                <div class="input-wrap">
                    <div class="input-icon">
                        <i class="fas fa-tags"></i>
                    </div>

                    <input 
                        type="number"
                        name="harga"
                        class="form-input-modern"
                        placeholder="10000"
                        required
                    >
                </div>
            </div>

            <!-- STOK -->
            <div class="input-card">
                <label>Stok Awal</label>

                <div class="input-wrap">
                    <div class="input-icon">
                        <i class="fas fa-box"></i>
                    </div>

                    <input 
                        type="number"
                        name="stok"
                        class="form-input-modern"
                        placeholder="50"
                        required
                    >
                </div>
            </div>

            <!-- FOTO PRODUK -->
            <div class="input-card">
                <label>Foto Produk</label>

                <div class="input-wrap">
                    <div class="input-icon">
                        <i class="fas fa-image"></i>
                    </div>

                    <input 
                        type="file"
                        name="gambar"
                        class="form-input-modern"
                        accept="image/*"
                    >
                </div>
            </div>

            <!-- DESKRIPSI -->
            <div class="input-card">
                <label>Deskripsi</label>

                <div class="input-wrap" style="align-items:flex-start;">
                    <div class="input-icon">
                        <i class="fas fa-note-sticky"></i>
                    </div>

                    <textarea 
                        name="deskripsi"
                        class="form-input-modern textarea-modern"
                        placeholder="Deskripsi produk..."
                    ></textarea>
                </div>
            </div>

        </div>

        <!-- BUTTON SIMPAN -->
        <button type="submit" class="btn-orange">
            <i class="fas fa-floppy-disk"></i>
            Simpan Produk
        </button>

    </form>
</div>

<!-- Daftar Produk + Keterangan Stok -->
<div class="section-header" style="margin-top: 32px;">
    <h3>Daftar Produk</h3>
    <div style="display: flex; gap: 16px; align-items: center;">
        <!-- Legend Stok -->
        <div style="display: flex; gap: 16px; font-size: 12px;">
            <span style="display: flex; align-items: center; gap: 6px;">
                <span style="width: 8px; height: 8px; background: var(--success); border-radius: 50%;"></span>
                Tersedia
            </span>
            <span style="display: flex; align-items: center; gap: 6px;">
                <span style="width: 8px; height: 8px; background: var(--error); border-radius: 50%;"></span>
                Habis
            </span>
        </div>
        <span style="color: var(--text-secondary); font-size: 14px;">
            <?= mysqli_num_rows($produk_query) ?> produk
        </span>
    </div>
</div>

<div class="produk-list">
    <?php 
    mysqli_data_seek($produk_query, 0);
    
    if (mysqli_num_rows($produk_query) > 0):
        while ($produk = mysqli_fetch_assoc($produk_query)): 
            $is_stok = $produk['stok'] > 0;
    ?>
        <div class="produk-card">
            <!-- Gambar Produk -->
            <div class="produk-img">
                <?php if(!empty($produk['gambar'])): ?>
                    <img src="../foto/<?= $produk['gambar'] ?>" alt="<?= $produk['nama_produk'] ?>">
                <?php else: ?>
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--surface-variant);">
                        <i class="fas fa-utensils" style="font-size: 24px; color: var(--text-secondary);"></i>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Info Produk -->
            <div class="produk-info">
                <h4 class="produk-nama"><?= htmlspecialchars($produk['nama_produk']) ?></h4>
                <div class="produk-harga">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></div>
                
                <!-- KETERANGAN STOK -->
                <div class="produk-stok <?= !$is_stok ? 'stok-habis' : '' ?>" 
                     style="display: flex; align-items: center; gap: 8px; margin-top: 8px;">
                    <?php if($is_stok): ?>
                        <span style="width: 10px; height: 10px; background: var(--success); border-radius: 50%;"></span>
                        <span>Tersedia: <strong><?= $produk['stok'] ?></strong> unit</span>
                    <?php else: ?>
                        <span style="width: 10px; height: 10px; background: var(--error); border-radius: 50%;"></span>
                        <span style="color: var(--error); font-weight: 700;">STOK HABIS</span>
                    <?php endif; ?>
                </div>
                
                <!-- Deskripsi Produk -->
                <?php if(!empty($produk['deskripsi'])): ?>
                    <div style="font-size: 11px; color: var(--text-secondary); margin-top: 6px; line-height: 1.4;">
                        <?= htmlspecialchars($produk['deskripsi']) ?>
                    </div>
                <?php endif; ?>
                
                <button 
                    type="button"
                    class="btn-action"
                   onclick='openEditModal(
    <?= $produk['id_produk'] ?>,
    <?= json_encode($produk['nama_produk']) ?>,
    <?= $produk['harga'] ?>,
    <?= $produk['stok'] ?>,
    <?= json_encode($produk['deskripsi']) ?>
)'
                >
                    <i class="fas fa-pen"></i>
                    Edit
                </button>
                <!-- Aksi: Toggle Stok & Hapus -->
                <div class="produk-actions">
                    <!-- Toggle Stok (Aktif/Nonaktif) -->
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="toggle_stok">
                        <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">
                        <input type="hidden" name="stok_baru" value="<?= $produk['stok'] ?>">
                        <button type="button" class="btn-action" onclick="toggleStok(<?= $produk['id_produk'] ?>, <?= $produk['stok'] ?>)" title="<?= $is_stok ? 'Jual Habis' : 'Aktifkan' ?>">
                            <i class="fas <?= $is_stok ? 'fa-toggle-on' : 'fa-toggle-off' ?>"></i>
                            <?= $is_stok ? 'Sedia' : 'Nonaktif' ?>
                        </button>
                    </form>
                    
                    <!-- Hapus Produk -->
                    <form method="POST" style="display: inline;" 
                          onsubmit="return confirm('Yakin hapus produk &#34;<?= $produk['nama_produk'] ?>&#34;?\n\nData pesanan terkait produk ini juga akan dihapus.')">
                        <input type="hidden" name="action" value="delete_produk">
                        <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">
                        <button type="submit" class="btn-action btn-danger" title="Hapus Produk">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php 
        endwhile; 
    else: 
    ?>
        <div class="empty-state" style="grid-column: span 3;">
            <i class="fas fa-utensils" style="font-size: 48px; margin-bottom: 16px; color: var(--outline);"></i>
            <p style="font-size: 16px; font-weight: 600;">Belum ada produk</p>
            <p style="font-size: 14px; color: var(--text-secondary);">Klik &quot;Tambah Produk&quot; untuk menambahkan menu pertama Anda!</p>
        </div>
    <?php endif; ?>
</div>


<!-- Dashboard Main Split -->
<div class="dashboard-split">

<!-- Orders Column -->
<section class="orders-section">
    <div class="section-header">
        <h3>Pesanan Masuk</h3>
    </div>

    <!-- MODAL EDIT -->
<div id="editModal" class="modal-backdrop">

    <div class="modal-content">

        <div class="modal-header">
            <h3>Edit Produk</h3>

            <button 
                class="btn-close-modal"
                onclick="closeEditModal()"
            >
                ✕
            </button>
        </div>

        <div class="modal-body">

            <form method="POST">

                <input type="hidden" name="action" value="update_produk">

                <input type="hidden" name="id_produk" id="edit_id">

                <div class="form-group">
                    <label>Nama Produk</label>

                    <input 
                        type="text"
                        name="nama_produk"
                        id="edit_nama"
                        class="form-input"
                    >
                </div>

                <div class="form-group">
                    <label>Harga</label>

                    <input 
                        type="number"
                        name="harga"
                        id="edit_harga"
                        class="form-input"
                    >
                </div>

                <div class="form-group">
                    <label>Stok</label>

                    <input 
                        type="number"
                        name="stok"
                        id="edit_stok"
                        class="form-input"
                    >
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>

                    <textarea 
                        name="deskripsi"
                        id="edit_deskripsi"
                        class="form-textarea"
                    ></textarea>
                </div>

                <button type="submit" class="btn-submit-form">
                    Update Produk

                </button>

            </form>

        </div>

    </div>

</div>

        <div class="orders-list">
        <?php 
        if (mysqli_num_rows($pesanan_query) > 0):
            while ($pesanan = mysqli_fetch_assoc($pesanan_query)): 
                $id_pesanan = $pesanan['id_pesanan'];
                $status = $pesanan['status'];
                $waktu = date('h:i A', strtotime($pesanan['tanggal_pesanan']));
        ?>
        
        <!-- START KARTU PESANAN -->
      <div class="order-card" data-id="<?= $id_pesanan ?>" onclick="toggleOrderDetail('<?= $id_pesanan ?>')">
    <div class="order-left">
        <div class="order-id-badge">#<?= substr($id_pesanan, -3) ?></div>
        <div class="order-details">
            <h4 class="food-name">Pesanan #<?= substr($id_pesanan, -4) ?></h4>
            <span class="order-time" style="color: #8C6A51; font-size: 12px;">
                <i class="fas fa-user"></i> <?= htmlspecialchars($pesanan['nama_pembeli']) ?> • <?= $waktu ?>
            </span>
        </div>
    </div>
    
    <div class="order-right">
        <?php
// Ambil status per kantin ini dari detail_pesanan
$status_kantin_query = mysqli_query($conn, "
    SELECT dp.status_kantin 
    FROM detail_pesanan dp
    INNER JOIN produk pr ON dp.id_produk = pr.id_produk
    WHERE dp.id_pesanan = $id_pesanan AND pr.id_kantin = $id_kantin
    LIMIT 1
");
$status_kantin = mysqli_fetch_assoc($status_kantin_query)['status_kantin'] ?? 'pending';
?>
<span class="status-badge status-<?= $status_kantin ?>">
    <?php 
    if($status_kantin == 'pending') echo 'Baru';
    elseif($status_kantin == 'preparing') echo 'Siap';
    elseif($status_kantin == 'ready') echo 'Selesai';
    else echo $status_kantin;
    ?>
</span>
        <button class="action-btn check-btn" title="Tandai Selesai" onclick="event.stopPropagation();">
            <i class="fas fa-check"></i>
        </button>
    </div>
</div>

<!-- DETAIL PESANAN (Hidden by default) -->
<div class="order-detail" id="detail-<?= $id_pesanan ?>" style="display: none; padding: 16px; background: #F9F7F2; border-radius: 12px; margin-top: 8px;">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
        <i class="fas fa-utensils" style="color: #6F4E37;"></i>
        <span style="font-weight: 600; color: #2D241E;">Daftar Pesanan:</span>
    </div>
    <div style="display: flex; flex-direction: column; gap: 8px;">
        <?php 
        $detail_query = mysqli_query($conn, "
            SELECT dp.jumlah, pr.nama_produk, pr.harga
            FROM detail_pesanan dp
            INNER JOIN produk pr ON dp.id_produk = pr.id_produk
            WHERE dp.id_pesanan = $id_pesanan
            AND pr.id_kantin = $id_kantin
        ");
        while($detail = mysqli_fetch_assoc($detail_query)):
        ?>
            <div style="display: flex; justify-content: space-between; padding: 8px 12px; background: white; border-radius: 8px;">
              <span style="font-weight: 500;">
                <?= htmlspecialchars($detail['nama_produk']) ?>
            </span>
                <div style="display: flex; gap: 12px; color: #544A42;">
                    <span>x<?= $detail['jumlah'] ?></span>
                   <span style="font-weight: 700;">Rp <?= number_format($pesanan['total_harga_kantin'],0,',','.') ?></span>
            </div>
<?php endwhile; ?>
        
       <div style="display: flex; justify-content: space-between; padding: 12px; background: #6F4E37; color: white; border-radius: 8px; margin-top: 4px;">
    <span style="font-weight: 600;">TOTAL</span>
    <span style="font-weight: 700;">Rp <?= number_format($pesanan['total_harga_kantin'],0,',','.') ?></span>
</div>
    </div>
</div>

        
        <!-- END KARTU PESANAN -->

        <?php 
            endwhile; 
        else: 
        ?>
        <div class="empty-state">
            <p>Tidak ada pesanan masuk.</p>
        </div>
        <?php endif; ?>
    </div>
</section>
<div class="panel-card" style="background: var(--surface-variant);">
<div class="section-header" style="margin-bottom: 12px;">
<div style="display: flex; align-items: center; gap: 8px; color: var(--primary);">
<span class="material-symbols-outlined" style="font-size: 16px;">bolt</span>
<h4 style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.1em;">Peringatan</h4>
</div>
</div>
<div style="display: flex; flex-direction: column; gap: 12px;">
<div style="display: flex; gap: 12px;">
<div style="width: 8px; height: 8px; background: var(--primary); border-radius: 50%; margin-top: 4px;"></div>
<div>
<p style="font-size: 12px; font-weight: 600;">Stok Menipis: Le Mineral</p>
<p style="font-size: 10px; color: var(--text-secondary);">Hanya Tersisa 2 Unit</p>
</div>
</div>
</div>
</div>
</aside>
</div>
</div>
<footer>
<p>© 2026 Kantin-Kita</p>
</footer>
</main>

<script>

function openEditModal(id, nama, harga, stok, deskripsi){

    document.getElementById('editModal').classList.add('active');

    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_harga').value = harga;
    document.getElementById('edit_stok').value = stok;
    document.getElementById('edit_deskripsi').value = deskripsi;
}

function closeEditModal(){

    document.getElementById('editModal').classList.remove('active');
}

function toggleStok(id, stok) {
    var stokBaru = (stok > 0) ? 0 : 1;
    var konfirmasi = confirm(stok > 0 ? "Jual habis produk ini?" : "Aktifkan kembali produk ini?");
    if (konfirmasi) {
        var formData = new FormData();
        formData.append('action', 'toggle_stok');
        formData.append('id_produk', id);
        formData.append('stok_baru', stokBaru);
        fetch('', { method: 'POST', body: formData })
        .then(() => location.reload());
    }
}

function toggleForm() {
    const form = document.getElementById('formTambah');

    if (form.style.display === 'none' || form.style.display === '') {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}
// ============================================================
// FUNGSI UPDATE STATUS PESANAN
// ============================================================

async function updateStatus(idPesanan, statusBaru) {
    try {
        const formData = new FormData();
        formData.append('action', 'update_status_pesanan');
        formData.append('id_pesanan', idPesanan);
        formData.append('status', statusBaru);

        const response = await fetch('', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            // Cari element kartu pesanan
            const card = document.querySelector(`.order-card[data-id="${idPesanan}"]`);
            if (card) {
                // Hapus kartu dengan animasi
                card.style.transition = 'all 0.3s ease';
                card.style.opacity = '0';
                card.style.transform = 'translateX(100px)';

                // Hapus juga detail
        const detail = document.getElementById('detail-' + idPesanan);
        if (detail) detail.remove();
                
                setTimeout(() => {
                    card.remove();
                    
                    // Cek apakah tidak ada pesanan lagi
                    const remainingOrders = document.querySelectorAll('.order-card');
                    if (remainingOrders.length === 0) {
                        const ordersList = document.querySelector('.orders-list');
                        ordersList.innerHTML = `
                            <div class="empty-state">
                                <i class="fas fa-check-circle" style="font-size: 48px; color: var(--success); margin-bottom: 16px;"></i>
                                <p style="font-size: 16px; font-weight: 600;">Semua pesanan selesai!</p>
                                <p style="font-size: 14px; color: var(--text-secondary);">Tidak ada pesanan masuk saat ini.</p>
                            </div>
                        `;
                    }
                }, 300);
            }
        } else {
            alert('Gagal mengupdate pesanan: ' + (result.error || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengupdate pesanan');
    }
}

// Toggle Detail Pesanan (UNTUK TOMBOL PADA KARTU)
function toggleOrderDetail(idPesanan) {
    const detail = document.getElementById('detail-' + idPesanan);
    if (detail.style.display === 'none') {
        detail.style.display = 'block';
    } else {
        detail.style.display = 'none';
    }
}

// Event listener untuk semua button centang
document.querySelectorAll('.check-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        
        // Ambil ID pesanan dari attribute data
        const orderCard = this.closest('.order-card');
        const idPesanan = orderCard.getAttribute('data-id');
        
        if (idPesanan) {
            updateStatus(idPesanan, 'selesai');
        }
    });
});

</script>
</body>
</html>