<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../BackEnd/config/koneksi.php';

// Cek login pembeli
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pembeli') {
    header("Location: ../Login/Login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
// ============================================================
// AMBIL NOTIFIKASI
// ============================================================
$notifikasi_query = mysqli_query($conn, "
    SELECT * FROM notifikasi 
    WHERE id_user = '$id_user' 
    AND dibaca = 0 
    ORDER BY dibuat_at DESC
    LIMIT 5
");

$jumlah_notif = mysqli_num_rows($notifikasi_query);

// Tandai notifikasi sudah dibaca saat halaman dimuat
if ($jumlah_notif > 0) {
    mysqli_query($conn, "
        UPDATE notifikasi 
        SET dibaca = 1 
        WHERE id_user = '$id_user' AND dibaca = 0
    ");
}

// SIMPAN RATING MANUAL
if(isset($_POST['rating_produk'])){

    $id_produk = (int)$_POST['id_produk'];
    $rating = (int)$_POST['rating'];

    // cek apakah user sudah pernah rating
    $cek = mysqli_query($conn,"
        SELECT * FROM rating_produk
        WHERE id_user='$id_user'
        AND id_produk='$id_produk'
    ");

    if(mysqli_num_rows($cek) == 0){

        mysqli_query($conn,"
            INSERT INTO rating_produk(
                id_user,
                id_produk,
                rating
            )
            VALUES(
                '$id_user',
                '$id_produk',
                '$rating'
            )
        ");

    } else {

        mysqli_query($conn,"
            UPDATE rating_produk
            SET rating='$rating'
            WHERE id_user='$id_user'
            AND id_produk='$id_produk'
        ");
    }
}
$nama_user = $_SESSION['nama'] ?? 'Pembeli';

// Ambil nama user dari DB
$user_query = mysqli_query($conn, "SELECT nama FROM users WHERE id_user = '$id_user'");
if ($user_query && $row = mysqli_fetch_assoc($user_query)) {
    $nama_user = $row['nama'];
}

// Ambil id Kantin
if (isset($_GET['kantin'])) { 
    $id_kantin = (int)$_GET['kantin'];
     } else { 
// ambil kantin pertama otomatis
    $default_kantin_query = mysqli_query($conn, " SELECT id_kantin FROM kantin ORDER BY id_kantin ASC LIMIT 1 "); 
    $default_kantin = mysqli_fetch_assoc($default_kantin_query);
    $id_kantin = $default_kantin['id_kantin'] ?? 0; }

    //ambil data kantin

    $kantin_query = mysqli_query($conn, " SELECT * FROM kantin WHERE id_kantin = $id_kantin ");
    $kantin = mysqli_fetch_assoc($kantin_query);

    // jika kantin tidak ada 
    if (!$kantin) { $kantin = [ 'nama_kantin' => 'Kantin Tidak Ditemukan' ]; }
    
// SEARCH
$search = isset($_GET['search']) 
    ? mysqli_real_escape_string($conn, $_GET['search']) 
    : '';

// AMBIL MENU
if (!empty($search)) {

    // SEARCH KE SEMUA KANTIN
    $makanan_query = mysqli_query($conn, "
        SELECT 
            produk.*,
            kantin.nama_kantin,

            COALESCE(AVG(rating_produk.rating),0) as avg_rating,
            COUNT(rating_produk.id_rating) as total_rating

        FROM produk

        LEFT JOIN kantin 
            ON produk.id_kantin = kantin.id_kantin

        LEFT JOIN rating_produk
            ON produk.id_produk = rating_produk.id_produk

        WHERE produk.nama_produk LIKE '%$search%'
        AND produk.stok > 0

        GROUP BY produk.id_produk

        ORDER BY avg_rating DESC
    ");

} else {

    // DEFAULT = KANTIN YANG DIBUKA
    $makanan_query = mysqli_query($conn, "
        SELECT 
            produk.*,
            kantin.nama_kantin,

            COALESCE(AVG(rating_produk.rating),0) as avg_rating,
            COUNT(rating_produk.id_rating) as total_rating

        FROM produk

        LEFT JOIN kantin 
            ON produk.id_kantin = kantin.id_kantin

        LEFT JOIN rating_produk
            ON produk.id_produk = rating_produk.id_produk

        WHERE produk.id_kantin = $id_kantin
        AND produk.stok > 0

        GROUP BY produk.id_produk

        ORDER BY avg_rating DESC
    ");
}

// Cek error query
if (!$makanan_query) {
    die("Query error: " . mysqli_error($conn));
}

// Promo Banner Data - GrabFood Style
// $promo_banners = [
//      ['title' => 'Diskon Hingga 50%', 'subtitle' => 'Pesan Sekarang!', 'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=800&fit=crop', 'badge' => 'HOT'],
//      ['title' => 'Menu Terlaris', 'subtitle' => 'Nasi Goreng Spesial', 'image' => 'https://images.unsplash.com/photo-1623226878986-6e6e9f3f4de1?w=800&fit=crop', 'badge' => '⭐ 4.9']
// ];

// Cart count dari DB
$cart_count_query = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM keranjang WHERE id_user = '$id_user'");
$cart_count = 0;
if ($cart_count_query && $cart_count_row = mysqli_fetch_assoc($cart_count_query)) {
    $cart_count = (int)$cart_count_row['total'];
}

// HANDLE TAMBAH KERANJANG VIA AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' 
    && isset($_POST['action']) 
    && $_POST['action'] === 'add_to_cart') {

    header('Content-Type: application/json');

    $id_produk = isset($_POST['id_produk']) ? (int)$_POST['id_produk'] : 0;
    $jumlah = 1;

    if ($id_produk <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID produk tidak valid']);
        exit;
    }

    // Cek apakah sudah ada di keranjang
    $check_cart = mysqli_query($conn, "
        SELECT id_keranjang, jumlah 
        FROM keranjang 
        WHERE id_user = '$id_user' AND id_produk = $id_produk
    ");

    if ($check_cart && mysqli_num_rows($check_cart) > 0) {
        $cart_item = mysqli_fetch_assoc($check_cart);
        $new_jumlah = $cart_item['jumlah'] + 1;

        $update = mysqli_query($conn, "
            UPDATE keranjang 
            SET jumlah = $new_jumlah 
            WHERE id_keranjang = {$cart_item['id_keranjang']}
        ");

    } else {
        $update = mysqli_query($conn, "
            INSERT INTO keranjang (id_user, id_produk, jumlah) 
            VALUES ('$id_user', $id_produk, $jumlah)
        ");
    }

    if (!$update) {
        echo json_encode([
            'success' => false,
            'message' => mysqli_error($conn)
        ]);
        exit;
    }

    // Hitung ulang cart
    $count_query = mysqli_query($conn, "
        SELECT SUM(jumlah) as total 
        FROM keranjang 
        WHERE id_user = '$id_user'
    ");

    $cart_count = 0;
    if ($row = mysqli_fetch_assoc($count_query)) {
        $cart_count = (int)$row['total'];
    }

    echo json_encode([
        'success' => true,
        'cart_count' => $cart_count
    ]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($kantin['nama_kantin']); ?> - Kantin Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined|Material+Icons+Round|Material+Icons+Two+Tone" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {

    /* WARNA UTAMA */
    --primary-orange: #6F4E37;
    --primary-orange-dark: #5C3D2E;
    --primary-orange-light: #8B6A55;

    /* WARNA TAMBAHAN */
    --secondary-green: #00C851;
    /* TEXT */
    --dark-900: #3B2A22;
    --dark-800: #5A463A;
    --dark-700: #7A6558;
    --dark-600: #9A877B;
    --dark-500: #B8A79B;

    /* BACKGROUND */
    --gray-100: #FDFBF7;
    --gray-200: #F5EFE8;
    --gray-300: #E8DDD3;
    --gray-400: #D8C8BB;

    --white: #FFFFFF;
    --black: #000000;

    /* GRADIENT */
    --gradient-primary:
        linear-gradient(
            135deg,
            var(--primary-orange) 0%,
            var(--primary-orange-dark) 100%
        );

    --gradient-success:
        linear-gradient(
            135deg,
            #8B6A55 0%,
            #6F4E37 100%
        );

    /* SHADOW */
    --shadow-xs:
        0 1px 2px 0 rgb(111 78 55 / 0.05);

    --shadow-sm:
        0 1px 3px 0 rgb(111 78 55 / 0.10),
        0 1px 2px -1px rgb(111 78 55 / 0.10);

    --shadow-md:
        0 4px 6px -1px rgb(111 78 55 / 0.10),
        0 2px 4px -2px rgb(111 78 55 / 0.10);

    --shadow-lg:
        0 10px 15px -3px rgb(111 78 55 / 0.10),
        0 4px 6px -4px rgb(111 78 55 / 0.10);

    --shadow-xl:
        0 20px 25px -5px rgb(111 78 55 / 0.15),
        0 8px 10px -6px rgb(111 78 55 / 0.15);

    --shadow-2xl:
        0 25px 50px -12px rgb(111 78 55 / 0.25);

    /* RADIUS */
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 16px;
    --radius-xl: 24px;
    --radius-2xl: 32px;
}

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; font-size: 16px; scroll-padding-top: 90px; }
        body {
            font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--gray-100);
            color: var(--dark-900);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .loading-screen {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: var(--white); display: flex; flex-direction: column;
            align-items: center; justify-content: center; z-index: 9999;
            transition: opacity 0.5s ease;
        }

        .loading-spinner {
            width: 60px; height: 60px; border: 4px solid var(--gray-200);
            border-top: 4px solid var(--primary-orange); border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        .header {
            position: sticky; top: 0; z-index: 100; background: var(--white);
            backdrop-filter: blur(20px); box-shadow: var(--shadow-sm);
            border-bottom: 1px solid var(--gray-200); height: 80px;
            padding: 0 24px; display: flex; align-items: center;
            justify-content: space-between;
        }

        .header-left { display: flex; align-items: center; gap: 16px; }
        .logo {
            width: 48px; height: 48px; background: var(--gradient-primary);
            border-radius: var(--radius-xl); display: flex; align-items: center;
            justify-content: center; color: var(--white); font-size: 24px;
            font-weight: 800; box-shadow: var(--shadow-lg); flex-shrink: 0;
        }

        .header-title {
            font-family: 'Poppins', sans-serif; font-size: 20px; font-weight: 700;
            background: var(--gradient-primary); -webkit-background-clip: text;
            -webkit-text-fill-color: transparent; background-clip: text;
        }

        .welcome-title{
    font-size: 42px;
    font-weight: 800;
    text-align: center;
    color: #6F4E37;
    
    margin-top: 40px;
    margin-bottom: 20px;

    letter-spacing: 1px;
    line-height: 1.2;

    text-shadow: 2px 2px 10px rgba(111, 78, 55, 0.15);

    animation: fadeUp 0.8s ease;
}

@keyframes fadeUp{
    from{
        opacity: 0;
        transform: translateY(20px);
    }

    to{
        opacity: 1;
        transform: translateY(0);
    }
}

        .header-actions { display: flex; align-items: center; gap: 12px; }
        .btn-icon {
            width: 48px; height: 48px; border-radius: var(--radius-xl);
            border: 1px solid var(--gray-300); background: var(--white);
            display: flex; align-items: center; justify-content: center;
            color: var(--dark-700); cursor: pointer; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 24px; position: relative; backdrop-filter: blur(10px);
        }

        .btn-icon:hover {
            background: var(--primary-orange-light); border-color: var(--primary-orange);
            color: var(--white); transform: translateY(-2px); box-shadow: var(--shadow-md);
        }

        .cart-badge {
            position: absolute; top: -4px; right: -4px; background: var(--secondary-green);
            color: var(--white); border-radius: 50%; width: 24px; height: 24px;
            font-size: 12px; font-weight: 700; display: flex; align-items: center;
            justify-content: center; border: 2px solid var(--white); box-shadow: var(--shadow-md);
        }

        .sidebar { position: fixed; top: 0; right: -320px; width: 320px; height: 100vh;
            background: var(--white); z-index: 10001; transition: right 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: -4px 0 24px rgba(0, 0, 0, 0.15); overflow-y: auto;
        }

        .sidebar.active { right: 0; }
        .sidebar-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.5); z-index: 10000; opacity: 0; visibility: hidden;
            transition: all 0.3s ease;
        }

        .sidebar-overlay.active { opacity: 1; visibility: visible; }
        .sidebar-header {
            padding: 24px; border-bottom: 1px solid var(--gray-200);
            display: flex; justify-content: space-between; align-items: center;
        }

        .user-avatar {
            width: 56px; height: 56px; border-radius: 50%; background: var(--gradient-primary);
            display: flex; align-items: center; justify-content: center;
            color: var(--white); font-size: 24px; font-weight: 700; box-shadow: var(--shadow-lg);
        }

        .user-info h3 { font-size: 18px; font-weight: 700; margin-bottom: 4px; color: var(--dark-900); }
        .user-role { font-size: 14px; color: var(--dark-600); font-weight: 500; }

        .sidebar-menu { padding: 24px 0; }
        .menu-item {
            display: flex; align-items: center; gap: 16px; padding: 16px 24px;
            text-decoration: none; color: var(--dark-900); font-weight: 600;
            transition: all 0.2s ease; border-left: 4px solid transparent; position: relative;
        }

        .menu-item:hover, .menu-item.active {
            background: var(--gray-100); color: var(--primary-orange);
            border-left-color: var(--primary-orange); transform: translateX(4px);
        }

        .menu-icon { font-size: 24px; width: 24px; flex-shrink: 0; }

        .search-section {
            position: sticky; top: 80px; background: var(--white); z-index: 90;
            padding: 16px 24px; box-shadow: var(--shadow-sm);
            border-bottom: 1px solid var(--gray-200);
        }

        .search-container { position: relative; max-width: 600px; margin: 0 auto; }
        .search-input {
            width: 100%; height: 56px; padding: 0 20px 0 60px; border: 2px solid var(--gray-300);
            border-radius: var(--radius-2xl); font-size: 16px; background: var(--white);
            color: var(--dark-900); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-sm);
        }

        .search-input:focus {
            outline: none; border-color: var(--primary-orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.1), var(--shadow-lg);
            transform: translateY(-2px);
        }

        .search-icon {
            position: absolute; left: 24px; top: 50%; transform: translateY(-50%);
            color: var(--dark-500); font-size: 24px;
        }

        .kantin-header {
            background: var(--white); border-radius: var(--radius-xl); padding: 24px;
            margin: 24px; box-shadow: var(--shadow-lg); position: relative; overflow: hidden;
        }

        .kantin-header::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
            background: var(--gradient-primary);
        }

        .kantin-name {
            font-family: 'Poppins', sans-serif; font-size: 28px; font-weight: 800;
            color: var(--dark-900); margin-bottom: 8px;
        }

        .kantin-status {
            display: flex; align-items: center; gap: 8px; color: var(--secondary-green);
            font-weight: 600; font-size: 16px;
        }

        .status-dot {
            width: 12px; height: 12px; background: var(--secondary-green);
            border-radius: 50%; animation: pulse 2s infinite;
        }

        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }

        .promo-section { margin: 24px; position: relative; }
        .promo-carousel {
            position: relative; height: 200px; border-radius: var(--radius-2xl);
            overflow: hidden; box-shadow: var(--shadow-2xl);
        }

        .promo-slide {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-size: cover; background-position: center; display: flex;
            align-items: flex-end; padding: 32px; color: var(--white);
            transition: opacity 0.6s ease;
        }

        .promo-content { max-width: 60%; }
        .promo-badge {
            display: inline-flex; background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px); padding: 6px 12px; border-radius: var(--radius-lg);
            font-size: 12px; font-weight: 700; margin-bottom: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .promo-title {
            font-family: 'Poppins', sans-serif; font-size: 28px; font-weight: 800;
            line-height: 1.2; margin-bottom: 8px; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .promo-subtitle {
            font-size: 16px; opacity: 0.95; text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        .food-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px; padding: 0 24px 80px; max-width: 1200px; margin: 0 auto;
        }

        .food-card {
            background: var(--white); border-radius: var(--radius-xl); overflow: hidden;
            box-shadow: var(--shadow-lg); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--gray-200); position: relative;
        }

        .food-card:hover {
            transform: translateY(-12px); box-shadow: var(--shadow-2xl);
            border-color: var(--primary-orange);
        }

        .food-image { width: 100%; height: 200px; object-fit: cover; position: relative; }
        .food-image img { width: 100%; height: 100%; object-fit: cover; }

        .food-badge {
            position: absolute; top: 16px; right: 16px; background: var(--gradient-primary);
            color: var(--white); padding: 8px 12px; border-radius: var(--radius-lg);
            font-size: 12px; font-weight: 700;
        }

        .food-content { padding: 24px; }
        .food-name {
            font-family: 'Poppins', sans-serif; font-size: 20px; font-weight: 700;
            color: var(--dark-900); margin-bottom: 8px; line-height: 1.3;
        }

        .food-price {
            font-family: 'Poppins', sans-serif; font-size: 24px; font-weight: 800;
            color: var(--primary-orange); margin-bottom: 12px;
        }

        .food-stock {
            display: flex; align-items: center; gap: 8px; color: var(--dark-600);
            font-size: 14px; margin-bottom: 16px;
        }

        .stock-indicator {
            width: 8px; height: 8px; border-radius: 50%; background: var(--secondary-green);
        }

        .food-description {
            color: var(--dark-600); font-size: 14px; line-height: 1.5; margin-bottom: 20px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }

        .add-to-cart-btn {
            width: 100%; height: 56px; border: none; background: var(--gradient-primary);
            color: var(--white); border-radius: var(--radius-lg);
            font-family: 'Poppins', sans-serif; font-size: 16px; font-weight: 700;
            cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative; overflow: hidden;
        }

        .add-to-cart-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow-xl); }
        .add-to-cart-btn:disabled {
            background: var(--gray-400); cursor: not-allowed; transform: none;
        }

        .add-to-cart-btn.loading::after {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .bottom-nav {
            position: fixed; bottom: 0; left: 0; right: 0; height: 84px;
            background: var(--white); border-top: 1px solid var(--gray-200);
            display: none; justify-content: space-around; align-items: center;
            padding: 12px 20px; z-index: 1000; box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(20px);
        }

        .nav-item {
            display: flex; flex-direction: column; align-items: center;
            text-decoration: none; color: var(--dark-600); padding: 8px 12px;
            border-radius: var(--radius-xl); transition: all 0.2s ease; position: relative;
        }

        .nav-item.active, .nav-item:hover {
            color: var(--primary-orange); background: rgba(255, 107, 53, 0.1);
            transform: translateY(-4px);
        }

        .nav-icon { font-size: 24px; margin-bottom: 4px; }
        .nav-label { font-size: 12px; font-weight: 600; }

       
 .kantin-switcher {
            position: sticky; top: 80px; background: var(--white); z-index: 95;
            padding: 20px 24px; box-shadow: var(--shadow-md);
            border-bottom: 2px solid var(--gray-200); margin-bottom: 34px;
        }
        .switcher-header {
            margin-bottom: 16px; padding-bottom: 12px;
            border-bottom: 1px solid var(--gray-300);
        }

        .swiper-container { position: relative; height: 190px; overflow: hidden; border-radius: var(--radius-xl); }
        .swiper-wrapper {
            display: flex; transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            height: 100%; gap: 12px; padding: 0 56px;
        }

        .kantin-slide { min-width: 190px; height: 100%; flex-shrink: 0; }
        .kantin-card {
            width: 100%; height: 100%; background: var(--white);
            border-radius: var(--radius-xl); box-shadow: var(--shadow-lg);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;
            text-decoration: none; display: flex; flex-direction: column;
            border: 2px solid transparent; overflow: hidden;
        }

        .kantin-card:hover {
            transform: translateY(-4px); box-shadow: var(--shadow-xl);
            border-color: var(--primary-orange);
        }

        .kantin-card.active {
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.15), var(--shadow-2xl);
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.05) 0%, transparent 100%);
        }

        .kantin-image-placeholder {
            width: 100%; height: 72px; background: var(--gradient-primary);
            border-radius: var(--radius-lg) var(--radius-lg) 0 0; display: flex;
            align-items: center; justify-content: center;
        }
/* 
        .kantin-info { padding: 12px 12px px; flex: 1; display: flex; flex-direction: column; } */
        .kantin-name {
            font-weight: 700; font-size: 14px; color: var(--dark-900);
            margin-bottom: 4px; line-height: 1.3;
        }

        .kantin-status {
            display: flex; align-items: center; gap: 6px; font-size: 12px;
            color: var(--secondary-green); font-weight: 600;
        }

        .status-dot-small {
            width: 6px; height: 6px; background: var(--secondary-green);
            border-radius: 50%;
        }

        .swiper-button {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 44px; height: 44px; border-radius: 50%; background: var(--white);
            border: 2px solid var(--gray-300); box-shadow: var(--shadow-lg);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; z-index: 10; transition: all 0.2s ease;
        }

        .swiper-button:hover {
            background: var(--primary-orange); border-color: var(--primary-orange);
            color: var(--white); transform: translateY(-50%) scale(1.1);
        }

        .swiper-button-prev { left: 0; }
        .swiper-button-next { right: 0; }

        .swiper-button:disabled { opacity: 0.3; cursor: not-allowed; }

        .toast {
            position: fixed; top: 120px; right: 24px; z-index: 10002;
            background: var(--gradient-success); color: var(--white);
            padding: 20px 24px; border-radius: var(--radius-xl);
            box-shadow: var(--shadow-2xl); display: flex; align-items: center;
            gap: 12px; font-weight: 600; transform: translateX(400px); opacity: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .toast.show { transform: translateX(0); opacity: 1; }

        .toast-icon { font-size: 24px; }

        .empty-state { text-align: center; padding: 80px 24px; color: var(--dark-500); }
        .empty-icon { font-size: 64px; margin-bottom: 24px; opacity: 0.5; }

        @media (max-width: 768px) {
            .bottom-nav { display: flex; }
            .food-grid { grid-template-columns: 1fr; gap: 16px; padding: 0 16px 80px; }
            html { font-size: 15px; }
            .kantin-slide { min-width: 130px; }
            .kantin-switcher { padding: 30px 26px; }
        }

        @media (max-width: 480px) {
            .header { padding: 0 16px; }
            .search-section { padding: 16px; }
            .kantin-header, .promo-section { margin: 16px; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .food-card { animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
        .food-card:nth-child(odd) { animation-delay: 0.1s; }
        .food-card:nth-child(even) { animation-delay: 0.2s; }

        .kantin-image{
    width: 100%;
    height: 140px;
    overflow: hidden;
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
}

.kantin-image img{
    width: 100%;
    height: 140%;
    object-fit: cover;
}

.rating-stars{
    color:#FFC107;
    font-size:15px;
}
    </style>
</head>
<body>
    <!-- LOADING SCREEN -->
    <div class="loading-screen" id="loadingScreen">
        <div class="loading-spinner"></div>
        <p style="margin-top: 24px; font-size: 16px; color: var(--dark-600);">Memuat menu...</p>
    </div>

    <!-- HEADER -->
    <header class="header">
        <div class="header-left">
            <div class="logo">🍽️</div>
            <div class="header-title"><?php echo htmlspecialchars($kantin['nama_kantin']); ?></div>
        </div>
        <div class="header-actions">
    <!-- NOTIFIKASI ICON -->
    <a href="javascript:void(0)" onclick="toggleNotifikasi()" class="btn-icon" title="Notifikasi" style="position: relative;">
        <i class="material-icons-round">notifications</i>
        <?php if($jumlah_notif > 0): ?>
            <div class="cart-badge" style="background: #ff4757;"><?php echo $jumlah_notif; ?></div>
        <?php endif; ?>
    </a>

    <!-- KERANJANG -->
    <a href="../Checkout/keranjang.php" class="btn-icon" title="Keranjang"> 
        <i class="material-icons-round">shopping_cart</i> 
        <?php if($cart_count > 0): ?> 
            <div class="cart-badge"><?php echo $cart_count; ?></div>
        <?php endif; ?> 
    </a>
    <button id="menuBtn" class="btn-icon" title="Menu">
        <i class="material-icons-round">menu</i>
    </button>
</div>

<!-- NOTIFIKASI PANEL -->
<div id="notifikasiPanel" style="
    display: none;
    position: fixed;
    top: 90px;
    right: 24px;
    width: 320px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    z-index: 9999;
    max-height: 400px;
    overflow-y: auto;
">
    <div style="padding: 16px 20px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-weight: 700; margin: 0;">Notifikasi</h3>
        <button onclick="toggleNotifikasi()" style="border:none; background:none; cursor:pointer;">
            <i class="material-icons-round">close</i>
        </button>
    </div>
    
    <div>
        <?php 
        mysqli_data_seek($notifikasi_query, 0);
        if (mysqli_num_rows($notifikasi_query) > 0):
            while($notif = mysqli_fetch_assoc($notifikasi_query)):
        ?>
            <div style="padding: 16px 20px; border-bottom: 1px solid #f5f5f5; display: flex; gap: 12px; align-items: flex-start;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #00C851, #00A676); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0;">
                    <i class="material-icons-round">check_circle</i>
                </div>
                <div style="flex: 1;">
                    <p style="font-size: 14px; font-weight: 600; margin: 0 0 4px 0;"><?php echo htmlspecialchars($notif['pesan']); ?></p>
                    <p style="font-size: 12px; color: #9e9e9e; margin: 0;">
                        <?php 
                        $waktu = strtotime($notif['dibuat_at']);
                        echo date('H:i', $waktu);
                        ?>
                    </p>
                </div>
            </div>
            <?php endwhile; else: ?>
            <div style="padding: 40px 20px; text-align: center; color: #9e9e9e;">
                <i class="material-icons-round" style="font-size: 48px;">notifications_none</i>
                <p>Tidak ada notifikasi</p>
            </div>
        <?php endif; ?>
    </div>
</div>
    </header>

    <!-- SIDEBAR MENU -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div class="user-avatar"><?php echo strtoupper(substr($nama_user, 0, 1)); ?></div>
                <div>
                    <h3><?php echo htmlspecialchars($nama_user); ?></h3>
                    <div class="user-role">Pembeli</div>
                </div>
            </div>
            <button id="closeSidebar" class="btn-icon">
                <i class="material-icons-round">close</i>
            </button>
        </div>
        <nav class="sidebar-menu">
            <a href="../Dashboard/DashboardPembeli.php" class="menu-item active">
                <i class="material-icons-round menu-icon">home</i><span>Beranda</span>
            </a>
            <a href="../Checkout/keranjang.php" class="menu-item">
                <i class="material-icons-round menu-icon">shopping_cart</i>
                <span>Keranjang (<?php echo $cart_count; ?>)</span>
            </a>
            <a href="../Checkout/pesanan.php" class="menu-item">
                <i class="material-icons-round menu-icon">receipt_long</i><span>Pesanan</span>
            </a>
            <a href="../Profil/profil_pembeli.php" class="menu-item">
                <i class="material-icons-round menu-icon">person</i><span>Profil</span>
            </a>
            <a href="../Login/logout.php" class="menu-item" style="color: #FF5722;">
                <i class="material-icons-round menu-icon">logout</i><span>Keluar</span>
            </a>
        </nav>
    </div>
<h1 class="welcome-title">
    Selamat Datang di Kantin Kita
</h1>
    <!-- SEARCH SECTION -->
    <div class="search-section">
        <div class="search-container">
            <i class="material-icons-round search-icon">search</i>
           <input 
    type="text" 
    class="search-input" 
    placeholder="Cari makanan dari semua kantin..." 
    id="searchInput"
    value="<?php echo htmlspecialchars($search); ?>"
>
        </div>
    </div>

    <!-- KANTIN SWITCHER -->
<div class="kantin-switcher">
    <div class="switcher-header">
        <h3 style="font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 18px; color: var(--dark-900);">Pilih Kantin</h3>
    </div>
    <div class="swiper-container" id="kantinSwiper">
        <div class="swiper-wrapper" id="kantinWrapper">
            <?php
            $all_kantin_query = mysqli_query($conn, "SELECT id_kantin, nama_kantin FROM kantin ORDER BY nama_kantin");
            if ($all_kantin_query && mysqli_num_rows($all_kantin_query) > 0) {
                while($k = mysqli_fetch_assoc($all_kantin_query)):
            ?>
                <div class="kantin-slide">
                    <a href="?kantin=<?php echo $k['id_kantin']; ?>" 
                       class="kantin-card <?php echo $k['id_kantin'] == $id_kantin ? 'active' : ''; ?>"
                       data-kantin-id="<?php echo $k['id_kantin']; ?>">
                        <div class="kantin-image">
                            <img src="
                            <?php
                                if($k['nama_kantin'] == 'Kantin Ceria'){
                                    echo '../foto/ceria.jpeg';
                                } elseif($k['nama_kantin'] == 'Kantin Mardika'){
                                    echo '../foto/mardika.jpeg';
                                } elseif ($k['nama_kantin'] == 'Kantin Bu Kom'){
                                    echo '../foto/bukom.jpeg';
                                } elseif ($k['nama_kantin'] == 'Kantin Bu Dian'){
                                    echo '../foto/dian.jpeg';
                                } elseif ($k['nama_kantin'] == 'Kantin Erna'){
                                    echo '../foto/erna.jpeg';
                                } elseif ($k['nama_kantin'] == 'Kantin Pak Angga'){
                                    echo '../foto/angga.jpeg';
                                } elseif ($k['nama_kantin'] == 'Kantin Pak Basuni'){
                                    echo '../foto/basuni.jpeg';
                                } elseif ($k['nama_kantin'] == 'Kantin Pak Fajar'){
                                    echo '../foto/fajar.jpeg';
                                } elseif ($k['nama_kantin'] == 'Kantin Pak Sahudi'){
                                    echo '../foto/sahudi.jpeg';
                                } elseif ($k['nama_kantin'] == 'Kantin Pak Sukamto'){
                                    echo '../foto/sukamto.jpeg';
                                }
                            ?>
                            " alt="<?php echo htmlspecialchars($k['nama_kantin']); ?>">
                        </div>
                        <div class="kantin-info">
                            <div class="kantin-name"><?php echo htmlspecialchars($k['nama_kantin']); ?></div>
                            <div class="kantin-status">
                                <div class="status-dot-small"></div>
                                Buka
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; } ?>
        </div>
        <button class="swiper-button swiper-button-prev" id="prevBtn">
            <i class="material-icons-round">chevron_left</i>
        </button>
        <button class="swiper-button swiper-button-next" id="nextBtn">
            <i class="material-icons-round">chevron_right</i>
        </button>
    </div>
</div> 

    <!-- MAIN CONTENT -->
    <main>
        <!-- KANTIN HEADER -->
        <div class="kantin-header">
            <h1 class="kantin-name"><?php echo htmlspecialchars($kantin['nama_kantin']); ?></h1>
            <div class="kantin-status">
                <div class="status-dot"></div>Sedang Buka • Estimasi 15 menit
            </div>
        </div>

        <!-- PROMO CAROUSEL -->
        <!-- <div class="promo-section">
            <div class="promo-carousel" id="promoCarousel">
                <?php foreach($promo_banners as $i => $banner): ?>
                <div class="promo-slide" style="background-image: url('<?php echo $banner['image']; ?>'); opacity: <?php echo $i === 0 ? 1 : 0; ?>;" data-slide="<?php echo $i; ?>">
                    <div class="promo-content">
                        <div class="promo-badge"><?php echo $banner['badge']; ?></div>
                        <div class="promo-title"><?php echo $banner['title']; ?></div>
                        <div class="promo-subtitle"><?php echo $banner['subtitle']; ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div> -->

        <!-- FOOD GRID -->
<?php if (mysqli_num_rows($makanan_query) > 0): ?>
<div class="food-grid" id="foodGrid">
    <?php 
    mysqli_data_seek($makanan_query, 0);
    while($row = mysqli_fetch_assoc($makanan_query)): 
    ?>
    <div class="food-card" data-name="<?php echo strtolower($row['nama_produk']); ?>">
        <div class="food-image">
            <!-- GAMBAR DENGAN FALLBACK -->
            <img src="<?php 
                $gambar = $row['gambar'] ?? '';
                if(!empty($gambar) && file_exists('../foto/' . $gambar)) {
                    echo '../foto/' . $gambar;
                } else {
                    echo 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&fit=crop';
                }
            ?>" 
                 alt="<?php echo htmlspecialchars($row['nama_produk']); ?>" 
                 onerror="this.src='https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&fit=crop';">
            
            <!-- BADGE STOK -->
            <?php if($row['stok'] > 10): ?>
                <div class="food-badge">TERLARIS</div>
            <?php elseif($row['stok'] > 0 && $row['stok'] <= 5): ?>
                <div class="food-badge">⚡ Stok <?php echo $row['stok']; ?></div>
            <?php endif; ?>
        </div>
                <div class="food-content">
                    <h3 class="food-name"><?php echo htmlspecialchars($row['nama_produk']); ?></h3>
                    <div style="
    font-size: 13px;
    font-weight: 600;
    color: var(--primary-orange);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
">
    <i class="fas fa-store"></i>
    <?php echo htmlspecialchars($row['nama_kantin']); ?>
</div>

<form method="POST">

    <input 
        type="hidden"
        name="id_produk"
        value="<?php echo $row['id_produk']; ?>"
    >

    <button 
        type="button"
        onclick="bukaRating(this)"
        
        data-id="<?php echo $row['id_produk']; ?>"

        style="
            border:none;
            background:none;
            padding:0;
            cursor:pointer;
            margin-bottom:10px;
        "
    >

        <div style="
            display:flex;
            align-items:center;
            gap:6px;
        ">

            <div style="
                color:#FFC107;
                font-size:15px;
            ">
                ⭐
            </div>

            <div style="
                font-size:14px;
                font-weight:700;
                color:#424242;
            ">
                <?php echo number_format($row['avg_rating'],1); ?>
            </div>

            <div style="
                font-size:13px;
                color:#757575;
            ">
                (<?php echo $row['total_rating']; ?> rating)
            </div>

        </div>

    </button>

    <input 
        type="hidden"
        name="rating"
        id="ratingInput<?php echo $row['id_produk']; ?>"
    >

    <button 
        type="submit"
        name="rating_produk"
        id="submitRating<?php echo $row['id_produk']; ?>"
        style="display:none;"
    >
    </button>

</form>
                    <div class="food-price">Rp <?php echo number_format($row['harga'],0,',','.'); ?></div>
                    
                    <?php if(!empty($row['deskripsi'])): ?>
                  <div class="food-description"> <?php echo htmlspecialchars(substr($row['deskripsi'] ?? '', 0, 100)) . '...'; ?> </div>
                    <?php endif; ?>
                    
                    <div class="food-stock">
                        <div class="stock-indicator"></div>
                        Stok: <?php echo number_format($row['stok']); ?> 
                    </div>
                    
                    <button class="add-to-cart-btn" 
                            data-id-produk="<?php echo $row['id_produk']; ?>"
                            data-id-kantin="<?php echo $id_kantin; ?>"
                            data-harga="<?php echo $row['harga']; ?>"
                            <?php echo $row['stok'] == 0 ? 'disabled' : ''; ?>>
                        <?php if($row['stok'] == 0): ?>
                            <i class="fas fa-ban"></i> Habis
                        <?php else: ?>
                            <i class="fas fa-plus"></i> Tambah Rp <?php echo number_format($row['harga'],0,',','.'); ?>
                        <?php endif; ?>
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">🍽️</div>
            <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 12px;">Menu belum tersedia</h3>
            <p>Cek lagi nanti ya, chef sedang menyiapkan menu spesial!</p>
        </div>
        <?php endif; ?>
    </main>

    <!-- BOTTOM NAV -->
    <nav class="bottom-nav">
        <a href="../Dashboard/DashboardPembeli.php" class="nav-item active">
            <i class="material-icons-round nav-icon">home</i><span class="nav-label">Beranda</span>
        </a>
        <a href="../Checkout/keranjang.php" class="nav-item">
            <i class="material-icons-round nav-icon">shopping_cart</i><span class="nav-label">Keranjang</span>
        </a>
        <a href="../Checkout/pesanan.php" class="nav-item">
            <i class="material-icons-round nav-icon">receipt_long</i><span class="nav-label">Pesanan</span>
        </a>
        <a href="../Profil/profil_pembeli.php" class="nav-item">
            <i class="material-icons-round nav-icon">person</i><span class="nav-label">Profil</span>
        </a>
    </nav>

    <script>
        // Global state
        let cartCount = <?php echo $cart_count; ?>;

        // DOM Elements
        const loadingScreen = document.getElementById('loadingScreen');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const menuBtn = document.getElementById('menuBtn');
        const closeSidebar = document.getElementById('closeSidebar');
        const searchInput = document.getElementById('searchInput');
        const foodGrid = document.getElementById('foodGrid');
        const promoCarousel = document.getElementById('promoCarousel');

        // Hide loading screen
        window.addEventListener('load', () => {
            setTimeout(() => {
                loadingScreen.style.opacity = '0';
                setTimeout(() => loadingScreen.remove(), 500);
            }, 800);
        });

        // Sidebar Menu
        function toggleSidebar() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar controls
            if (menuBtn) menuBtn.onclick = toggleSidebar;
            if (closeSidebar) closeSidebar.onclick = toggleSidebar;
            if (sidebarOverlay) sidebarOverlay.onclick = toggleSidebar;

          // Search semua kantin
if (searchInput) {

    let timeout = null;

    searchInput.addEventListener('input', function() {

        clearTimeout(timeout);

        timeout = setTimeout(() => {

            const query = this.value.trim();

            if (query.length > 0) {

                window.location.href = `?search=${encodeURIComponent(query)}`;

            } else {

                window.location.href = `?kantin=<?php echo $id_kantin; ?>`;

            }

        }, 500);

    });
}

            // Add to cart functionality
            document.querySelectorAll('.add-to-cart-btn:not([disabled])').forEach(btn => {
                btn.addEventListener('click', function() {
                    const btn = this;
                    const id_produk = this.dataset.idProduk;
                    const id_kantin = this.dataset.idKantin;
                    const harga = this.dataset.harga;

                    // Loading state
                    const originalHTML = btn.innerHTML;
                    btn.disabled = true;
                    btn.classList.add('loading');
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menambahkan...';

                    // AJAX request
                   fetch(window.location.href, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `action=add_to_cart&id_produk=${id_produk}&id_kantin=${id_kantin}`
                    })
                    .then(async (response) => {
                        const text = await response.text();

                        console.log("RAW RESPONSE:", text); // debug tetap ada

                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            throw new Error("Response bukan JSON:\n" + text);
                        }
                    })
                    .then(data => {
                        if (data.success) {
                            cartCount = data.cart_count;
                            updateCartCount();
                            showToast('Ditambahkan ke keranjang! 🛒');
                        } else {
                            showToast(data.message || 'Gagal dari server');
                        }
                    })
                    .catch(error => {
                        console.error("ERROR DETAIL:", error);
                        showToast('Gagal menambahkan ke keranjang!');
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.classList.remove('loading');
                        btn.innerHTML = originalHTML;
                    });
                });
            });

            // Promo carousel
            if (promoCarousel) initPromoCarousel();

            // Active nav states
            document.querySelectorAll('.menu-item, .nav-item').forEach(item => {
                item.addEventListener('click', function() {
                    if (this.closest('.sidebar-menu')) {
                        this.closest('.sidebar-menu').querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                        this.classList.add('active');
                    }
                    if (this.closest('.bottom-nav')) {
                        this.closest('.bottom-nav').querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                        this.classList.add('active');
                    }
                });
            });

            // Kantin swiper
            initKantinSwiper();
        });

        // Promo Carousel
        let currentPromoIndex = 0;
        function initPromoCarousel() {
            const promoSlides = promoCarousel.querySelectorAll('.promo-slide');
            if (promoSlides.length === 0) return;
            
            setInterval(() => {
                promoSlides[currentPromoIndex].style.opacity = '0';
                currentPromoIndex = (currentPromoIndex + 1) % promoSlides.length;
                promoSlides[currentPromoIndex].style.opacity = '1';
            }, 4000);
        }

        // Toast Notification
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.innerHTML = `<i class="material-icons-round toast-icon">shopping_cart</i>${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.classList.add('show'), 100);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 400);
            }, 3000);
        }

        // Update Cart Count
        function updateCartCount() {
            const badges = document.querySelectorAll('.cart-badge');
            badges.forEach(badge => {
                badge.textContent = cartCount;
                badge.style.display = cartCount > 0 ? 'flex' : 'none';
            });
            
            // Update sidebar cart count
            const cartMenuItem = document.querySelector('.menu-item[href*="keranjang"] span');
            if (cartMenuItem) {
                cartMenuItem.innerHTML = `Keranjang (${cartCount})`;
            }
        }

        // KANTIN SWIPER
        let currentKantinIndex = 0;
        let totalKantinSlides = 0;

        function initKantinSwiper() {
            const wrapper = document.getElementById('kantinWrapper');
            if (!wrapper) return;
            
            const slides = wrapper.querySelectorAll('.kantin-slide');
            totalKantinSlides = slides.length;
            
            if (totalKantinSlides === 0) return;
            
            // Set active slide berdasarkan URL
            const urlParams = new URLSearchParams(window.location.search);
            const activeKantinId = urlParams.get('kantin') || '1';
            const activeSlide = wrapper.querySelector(`[data-kantin-id="${activeKantinId}"]`);
            if (activeSlide) {
                currentKantinIndex = Array.from(slides).indexOf(activeSlide.closest('.kantin-slide'));
            }
            
            updateKantinSwiper();
            
            // Controls
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            if (prevBtn) prevBtn.onclick = () => slideKantinPrev();
            if (nextBtn) nextBtn.onclick = () => slideKantinNext();
        }

        function slideKantinNext() {
            currentKantinIndex = (currentKantinIndex + 1) % totalKantinSlides;
            updateKantinSwiper();
        }

        function slideKantinPrev() {
            currentKantinIndex = (currentKantinIndex - 1 + totalKantinSlides) % totalKantinSlides;
            updateKantinSwiper();
        }

        function updateKantinSwiper() {
            const wrapper = document.getElementById('kantinWrapper');
            const slides = wrapper.querySelectorAll('.kantin-slide');
            const slideWidth = slides[0]?.offsetWidth || 0;
            
            wrapper.style.transform = `translateX(-${currentKantinIndex * (slideWidth + 12)}px)`;
            
            // Update buttons
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            if (prevBtn) prevBtn.disabled = currentKantinIndex === 0;
            if (nextBtn) nextBtn.disabled = currentKantinIndex === totalKantinSlides - 1;
        }

        function bukaRating(button){

    const idProduk = button.dataset.id;

    let rating = prompt(
        "Beri rating 1 - 5 ⭐"
    );

    if(rating == null) return;

    rating = parseInt(rating);

    if(rating < 1 || rating > 5 || isNaN(rating)){

        alert("Masukkan angka 1 sampai 5");

        return;
    }

    document.getElementById(
        'ratingInput' + idProduk
    ).value = rating;

    document.getElementById(
        'submitRating' + idProduk
    ).click();
}

// ============================================================
// TOGGLE NOTIFIKASI
// ============================================================
function toggleNotifikasi() {
    const panel = document.getElementById('notifikasiPanel');
    panel.style.display = (panel.style.display === 'none' || panel.style.display === '') ? 'block' : 'none';
}

// Tutup panel saat klik di luar
document.addEventListener('click', function(e) {
    const panel = document.getElementById('notifikasiPanel');
    const btn = e.target.closest('a[onclick*="toggleNotifikasi"]');
    if (panel && !panel.contains(e.target) && !btn) {
        panel.style.display = 'none';
    }
});

</script>
</body>
</html>