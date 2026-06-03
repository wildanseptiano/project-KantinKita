<?php
session_start();
include '../BackEnd/config/koneksi.php';

// Cek login pembeli
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pembeli') {
    header("Location: ../Login/Login.php");
    exit;
}

$id_kantin = $_GET['kantin'] ?? 1;

// AMBIL DATA KANTIN
$kantin_query = mysqli_query($conn, "SELECT * FROM kantin WHERE id_kantin = $id_kantin");
$kantin = mysqli_fetch_assoc($kantin_query);

if (!$kantin) {
    $id_kantin = 1;
    $kantin_query = mysqli_query($conn, "SELECT * FROM kantin WHERE id_kantin = 1");
    $kantin = mysqli_fetch_assoc($kantin_query);
}

// AMBIL MENU
    $makanan_query = mysqli_query($conn, "
    SELECT * FROM produk
    WHERE id_kantin = $id_kantin
    ORDER BY nama_produk
    ");

    if ($makanan_query) {
        die("Query error: " . mysqli_error($conn));
    }
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($kantin['nama_kantin']); ?> - Kantin Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined|Material+Icons+Round" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #fffdf5;
            --bg-secondary: #fefaf6;
            --bg-card: #ffffff;
            --bg-surface: #faf7f3;
            --text-primary: #1a150f;
            --text-secondary: #5c5349;
            --text-muted: #8b8177;
            --accent-primary: #d97706;
            --accent-secondary: #f59e0b;
            --accent-container: #fef3c7;
            --border-light: #f5f5f4;
            --border-default: #e5e5e5;
            --border-accent: #fcd34d;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-surface) 100%);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Header */
        .header {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-light);
            z-index: 100;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 clamp(16px, 5vw, 32px);
            box-shadow: var(--shadow-sm);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .logo {
            height: 36px;
            width: 36px;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
            box-shadow: var(--shadow-md);
        }

        .header-title {
            font-size: clamp(18px, 4vw, 22px);
            font-weight: 700;
            background: linear-gradient(135deg, var(--text-primary), var(--accent-primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-actions {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-default);
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
            font-size: 20px;
        }

        .btn-icon:hover {
            background: var(--bg-card);
            border-color: var(--accent-primary);
            color: var(--accent-primary);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        /* Kantin Switcher */
        .kantin-switcher {
            position: sticky;
            top: 70px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            z-index: 90;
            padding: 12px clamp(16px, 5vw, 32px);
            border-bottom: 1px solid var(--border-light);
            box-shadow: var(--shadow-sm);
        }

        .switcher-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
        }

        .kantin-chip {
            padding: 12px 16px;
            border-radius: var(--radius-lg);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            border: 2px solid var(--border-default);
            background: white;
            color: var(--text-primary);
            text-align: center;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }

        .kantin-chip::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }

        .kantin-chip:hover::before {
            left: 100%;
        }

        .kantin-chip.active {
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            color: white;
            border-color: var(--accent-primary);
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            max-width: 800px;
            margin: 0 auto;
            padding: clamp(20px, 5vw, 40px) clamp(16px, 5vw, 32px);
        }

        /* Search */
        .search-section {
            margin-bottom: 32px;
        }

        .search-container {
            position: relative;
            max-width: 480px;
            margin: 0 auto 32px;
        }

        .search-input {
            width: 100%;
            height: 56px;
            padding: 0 20px 0 56px;
            border: 2px solid var(--border-default);
            border-radius: var(--radius-xl);
            font-size: 16px;
            font-weight: 500;
            background: white;
            color: var(--text-primary);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-sm);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 4px rgba(217, 119, 6, 0.1), var(--shadow-md);
            transform: translateY(-1px);
        }

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 20px;
            z-index: 1;
        }

        /* Promo Banner */
        .promo-banner {
            margin-bottom: 40px;
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-xl);
            position: relative;
            height: clamp(200px, 40vw, 280px);
        }

        .promo-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .promo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.3) 100%);
            display: flex;
            align-items: center;
            padding: clamp(24px, 6vw, 40px);
            color: white;
        }

        .promo-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .promo-title {
            font-size: clamp(28px, 6vw, 36px);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .promo-subtitle {
            font-size: 16px;
            opacity: 0.95;
            font-weight: 500;
        }

        /* Section Header */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid var(--border-light);
        }

        .section-title {
            font-size: clamp(24px, 5vw, 32px);
            font-weight: 800;
            background: linear-gradient(135deg, var(--text-primary), var(--accent-primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-action {
            color: var(--accent-primary);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
        }

        .section-action:hover {
            background: var(--accent-container);
            transform: translateX(4px);
        }

        /* Food Grid */
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 48px;
        }

        .food-card {
            background: white;
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--border-light);
            position: relative;
        }

        .food-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: var(--shadow-xl);
            border-color: var(--accent-primary);
        }

        .food-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .food-card:hover .food-image {
            transform: scale(1.05);
        }

        .food-content {
            padding: 24px;
        }

        .food-name {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .food-price {
            font-size: 24px;
            font-weight: 800;
            color: var(--accent-primary);
            margin-bottom: 16px;
        }

        .food-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .stock-badge {
            background: #fef3c7;
            color: #92400e;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .add-to-cart-btn {
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            color: white;
            border: none;
            border-radius: var(--radius-lg);
            padding: 14px 24px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-md);
            min-width: 140px;
            justify-content: center;
        }

        .add-to-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .add-to-cart-btn:active {
            transform: translateY(0);
        }

        /* Bottom Nav */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 84px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(30px);
            border-top: 1px solid var(--border-light);
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 12px 24px;
            z-index: 1000;
            box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.1);
            border-top-left-radius: 32px;
            border-top-right-radius: 32px;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--text-muted);
            padding: 12px;
            border-radius: 20px;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-item.active {
            color: var(--accent-primary);
            background: rgba(250, 204, 21, 0.1);
        }

        .nav-item .material-icons-outlined {
            font-size: 24px;
            margin-bottom: 4px;
        }

        .nav-label {
            font-size: 12px;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .food-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .main-content {
                padding: 20px 16px;
            }
            
            .bottom-nav {
                display: flex;
            }
        }

        @media (min-width: 769px) {
            .bottom-nav {
                display: none;
            }
        }

        @media (max-width: 480px) {
            html {
                font-size: 15px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .food-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .food-card:nth-child(odd) { animation-delay: 0.1s; }
        .food-card:nth-child(even) { animation-delay: 0.2s; }

        .mobile-menu {
            position: absolute;
            top: 70px;
            right: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            padding: 10px;
            display: none;
            flex-direction: column;
            gap: 10px;
            z-index: 999;
        }

        .mobile-menu a {
            text-decoration: none;
            color: var(--text-primary);
            padding: 10px;
            border-radius: 8px;
        }

        .mobile-menu a:hover {
            background: var(--accent-container);
        }

        /* Toggle tanpa JS */
        #menu-toggle:checked ~ .mobile-menu {
            display: flex;
        
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <div class="logo">🍽️</div>
            <div class="header-title"><?php echo htmlspecialchars($kantin['nama_kantin']); ?></div>
        </div>
        <div class="header-actions">
            <input type="checkbox" id="menu-toggle" hidden>
            <lable for="menu-toggle" class="btn-icon">
            <span class="material-icons-outlined">menu</span>
            </lable>
            <button class="btn-icon" aria-label="Notifications">
                <span class="material-icons-outlined">notifications</span>
            </button>
        </div>
    </header>

    <div class="mobile-menu">
    <a href="../Dashboard/DashboardPembeli.php">Beranda</a>
    <a href="../Checkout/checkout_final.php">Keranjang</a>
    <a href="../Checkout/keranjang.php">Pesanan</a>
    </div>

    <!-- Kantin Switcher -->
    <div class="kantin-switcher">
        <div class="switcher-grid">
            <?php
            $kantin_list = mysqli_query($conn, "SELECT id_kantin, nama_kantin FROM kantin WHERE status='buka' ORDER BY nama_kantin");
            while ($k = mysqli_fetch_assoc($kantin_list)) {
                $active = $k['id_kantin'] == $id_kantin ? 'active' : '';
                echo "<a href='?kantin={$k['id_kantin']}' class='kantin-chip $active'>" . htmlspecialchars($k['nama_kantin']) . "</a>";
            }
            ?>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Search -->
        <section class="search-section">
            <div class="search-container">
                <span class="material-icons-outlined search-icon">search</span>
                <input class="search-input" placeholder="Cari nasi goreng, soto, minuman..." type="text" />
            </div>
        </section>

        <!-- Promo Banner -->
        <div class="promo-banner">
            <img src="<?php echo $promo_banners[array_rand($promo_banners)]['image']; ?>" alt="Promo" class="promo-image" loading="lazy">
            <div class="promo-overlay">
                <div>
                    <div class="promo-badge">
                        <span class="material-icons-outlined" style="font-size: 16px;">local_offer</span>
                        Promo Terbatas
                    </div>
                    <h2 class="promo-title"><?php echo $promo_banners[array_rand($promo_banners)]['title']; ?></h2>
                    <p class="promo-subtitle"><?php echo $promo_banners[array_rand($promo_banners)]['subtitle']; ?></p>
                </div>
            </div>
        </div>

        <!-- Makanan -->
       <?php if ($makanan_query && mysqli_num_rows($makanan_query) > 0): ?>
<section>
    <div class="section-header">
        <h2 class="section-title">🍽️ Menu Kantin</h2>
    </div>

    <div class="food-grid">
        <?php while($row = mysqli_fetch_assoc($makanan_query)): ?>
            <article class="food-card">

                <img 
                    src="<?php echo $row['gambar'] ?: 'https://via.placeholder.com/300'; ?>" 
                    class="food-image"
                >

                <div class="food-content">
                    <h3 class="food-name">
                        <?php echo htmlspecialchars($row['nama_produk']); ?>
                    </h3>

                    <div class="food-price">
                        Rp <?php echo number_format($row['harga'],0,',','.'); ?>
                    </div>

                    <div class="food-footer">

                        <?php if($row['stok'] < 5): ?>
                            <div class="stock-badge">Stok <?php echo $row['stok']; ?></div>
                        <?php endif; ?>

                        <!-- TANPA JS -->
                        <form method="POST" action="../Checkout/tambah_keranjang.php">
                            <input type="hidden" name="id_produk" value="<?php echo $row['id_produk']; ?>">
                            <button type="submit" class="add-to-cart-btn">
                                Tambah
                            </button>
                        </form>

                    </div>
                </div>

            </article>
        <?php endwhile; ?>
    </div>
</section>
<?php else: ?>
    <p style="text-align:center;">Menu belum tersedia</p>
<?php endif; ?>
    </main>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="../Dashboard/DashboardPembeli.php" class="nav-item active" aria-label="Beranda">
            <span class="material-icons-outlined">home</span>
            <span class="nav-label">Beranda</span>
        </a>
        <a href="../Checkout/checkout_final.php" class="nav-item" aria-label="Keranjang">
            <span class="material-icons-outlined">shopping_cart</span>
            <span class="nav-label">Keranjang</span>
        </a>
        <a href="../Checkout/keranjang.php" class="nav-item" aria-label="Pesanan">
            <span class="material-icons-outlined">receipt_long</span>
            <span class="nav-label">Pesanan</span>
        </a>
        <a href="" class="nav-item" aria-label="Profil">
            <span class="material-icons-outlined">person</span>
            <span class="nav-label">Profil</span>
        </a>
    </nav>

    <script>
        // Smart image fallback function
        function getFoodImage(name) {
            const foods = {
                'nasi': 'https://images.unsplash.com/photo-1579586140626-5984dc36a58f?w=400&fit=crop',
                'goreng': 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&fit=crop',
                'ayam': 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&fit=crop',
                'soto': 'https://images.unsplash.com/photo-1617096700797-f596a7991c90?w=400&fit=crop',
                'mie': 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?w=400&fit=crop',
                'default': 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&fit=crop'
            };
            const keyword = name.toLowerCase();
            for (let key in foods) {
                if (keyword.includes(key)) return foods[key];
            }
            return foods.default;
        }

        function getDrinkImage(name) {
            const drinks = {
                'minuman': 'https://images.unsplash.com/photo-1623226878986-6e6e9f3f4de1?w=400&fit=crop',
                'jus': 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&fit=crop',
                'teh': 'https://images.unsplash.com/photo-1571933564126-fe5fbc7999c6?w=400&fit=crop',
                'air': 'https://images.unsplash.com/photo-1579586140626-5984dc36a58f?w=400&fit=crop',
                'susu': 'https://images.unsplash.com/photo-1571755624223-47d1b1a7b5b5?w=400&fit=crop',
                'default': 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&fit=crop'
            };
            const keyword = name.toLowerCase();
            for (let key in drinks) {
                if (keyword.includes(key)) return drinks[key];
            }
            return drinks.default;
        }

        // Intersection Observer for animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        });

        document.querySelectorAll('.food-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                to { transform: translateX(0); }
            }
            @keyframes slideOut {
                to { transform: translateX(400px); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>