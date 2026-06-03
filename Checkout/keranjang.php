<?php
session_start();
include '../BackEnd/config/koneksi.php'; 

if (!$conn) {
    die("KONEKSI GAGAL!");
}

if (!isset($_SESSION['id_user'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// GET KERANJANG DATA (demo data, nanti ganti ke real DB)
$keranjang_query = mysqli_query($conn, "
    SELECT k.*, p.nama_produk, p.harga, p.gambar 
    FROM keranjang k 
    JOIN produk p ON k.id_produk = p.id_produk 
    WHERE k.id_user = '$id_user'
");
$total_item = mysqli_num_rows($keranjang_query);
$total_harga = 0;

$keranjang_items = [];
while ($item = mysqli_fetch_assoc($keranjang_query)) {
    $total_harga += $item['jumlah'] * $item['harga'];
    $keranjang_items[] = $item;
}

if (isset($_POST['tambah'])) {
    $id_produk    = $_POST['id_produk'];
    $nama_produk  = $_POST['nama_produk'];
    $harga        = $_POST['harga'];
    $jumlah       = $_POST['jumlah'];

        [
            'id_produk' => $id_produk,
            'nama_produk' => $nama_produk,
            'harga' => $harga,
            'jumlah' => $jumlah
        ];

        if(!isset($_SESSION['keranjang_items'])){
            $_SESSION['keranjang_items'] = [];
        }

        $_SESSION['keranjang_items'][] = $item_baru;

        $_SESSION['total_item'] = count($_SESSION['keranjang_items']);
        $_SESSION['total_harga'] = array_sum(array_map(function($item){
            return $item['harga'] * $item['jumlah'];
        }, $_SESSION['keranjang_items']));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang | Kantin-Kita</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400&display=swap" rel="stylesheet">
    <style>
        :root {
            --background: #FDFBF7;
            --surface: #FFFDF5;
            --text-primary: #2D241E;
            --text-secondary: #5C524B;
            --accent: #6F4E37;
            --accent-gold: #D4A574;
            --accent-soft: #F4EDE8;
            --border: #E5E1DA;
            --success: #2B6B2B;
            --error: #BA1A1A;
            --shadow: 0 4px 20px rgba(111, 78, 55, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text-primary);
            padding-bottom: 120px;
            min-height: 100vh;
        }

        /* HEADER */
        .header {
            position: sticky;
            top: 0;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 100;
            box-shadow: var(--shadow);
        }

        .back-btn, .checkout-btn {
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .back-btn {
            color: var(--text-primary);
            background: var(--accent-soft);
            border: 1px solid var(--accent);
        }

        .checkout-btn {
            color: white;
            background: var(--accent);
        }

        .item-count {
            background: var(--accent);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-secondary);
        }

        .empty-icon {
            font-size: 64px;
            opacity: 0.3;
            margin-bottom: 24px;
            display: block;
        }

        /* ITEMS LIST */
        .cart-list {
            padding: 20px;
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }

        .cart-item {
            background: white;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .item-image {
            width: 64px;
            height: 64px;
            border-radius: 8px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .item-details {
            flex: 1;
            min-width: 0;
        }

        .item-name {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 4px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .item-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 12px;
        }

        .qty-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--accent-soft);
            padding: 8px 12px;
            border-radius: 24px;
            width: fit-content;
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: white;
            border-radius: 50%;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background: var(--accent);
            color: white;
        }

        .qty-display {
            font-weight: 600;
            min-width: 24px;
            text-align: center;
            font-size: 16px;
        }

        .delete-btn {
            color: var(--error);
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .delete-btn:hover {
            background: #fee2e2;
        }

        /* SUMMARY */
        .summary {
            position: fixed;
            bottom: 100px;
            left: 0;
            right: 0;
            background: white;
            padding: 20px;
            border-top: 1px solid var(--border);
            box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .total-row {
            font-size: 20px;
            font-weight: 700;
            color: var(--accent);
            border-top: 1px solid var(--border);
            padding-top: 12px;
            margin-top: 8px;
        }

        .order-btn {
            background: var(--accent);
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 16px;
            transition: all 0.2s;
        }

        .order-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .order-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* RESPONSIVE */
        @media (min-width: 768px) {
            .cart-list {
                max-height: none;
            }
            .summary {
                position: static;
                margin: 0 20px 20px;
                border-radius: 12px;
                border: 1px solid var(--border);
            }
        }

        /* EMPTY ANIM */
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        .empty-icon.bounce {
            animation: bounce 2s infinite;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <a href="../Dashboard/DashboardPembeli.php" class="back-btn">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali
        </a>
       <div class="item-count" id="header-item-count">
    <?php echo $total_item; ?> Item
</div>
        <a href="../Checkout/checkout_final.php" class="checkout-btn" onclick="checkout()">
            <span class="material-symbols-outlined">arrow_forward</span>
            Checkout
        </a>
    </header>

    <?php if (empty($keranjang_items)): ?>
    <!-- EMPTY STATE -->
    <div class="empty-state">
        <span class="material-symbols-outlined empty-icon bounce">shopping_cart</span>
        <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 8px;">Keranjang Kosong</h3>
        <p style="font-size: 16px;">Tambahkan produk dari menu kantin</p>
        <a href="../Dashboard/DashboardPembeli.php" class="back-btn" style="margin-top: 24px; display: inline-block; padding: 12px 24px;">
            Pilih Menu
        </a>
    </div>
    <?php else: ?>
    <!-- CART ITEMS -->
    <div class="cart-list">
        <?php foreach ($keranjang_items as $item): ?>
        <div class="cart-item" data-id="<?php echo $item['id_produk']; ?>">
            <img src="../foto/<?php echo $item['gambar'] ?? 'placeholder.jpg'; ?>" 
                 alt="<?php echo $item['nama_produk']; ?>" 
                 class="item-image"
                 onerror="this.src='https://via.placeholder.com/64?text=?';">
            
            <div class="item-details">
                <div class="item-name"><?php echo htmlspecialchars($item['nama_produk']); ?></div>
                <div class="item-price">
                    Rp <?php echo number_format($item['harga']); ?>
                </div>
            </div>
            
            <div class="qty-controls">
                <button class="qty-btn" onclick="updateQty(<?php echo $item['id_produk']; ?>, -1)">−</button>
                <span class="qty-display" id="qty-<?php echo $item['id_produk']; ?>">
                    <?php echo $item['jumlah']; ?>
                </span>
                <button class="qty-btn" onclick="updateQty(<?php echo $item['id_produk']; ?>, 1)">+</button>
            </div>
            
            <button class="delete-btn" onclick="deleteItem(<?php echo $item['id_produk']; ?>)">
                <span class="material-symbols-outlined">delete</span>
            </button>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- SUMMARY -->
    <div class="summary">
        <div class="summary-row">
            <span>Total Item:</span>
            <span id="total-items"><?php echo $total_item; ?></span>
        </div>
        <div class="summary-row total-row">
            <span>Total Harga:</span>
            <span id="total-price">Rp <?php echo number_format($total_harga); ?></span>
        </div>
        <button class="order-btn" onclick="checkout()">
            PESAN SEKARANG (Rp <?php echo number_format($total_harga); ?>)
        </button>
    </div>
    <?php endif; ?>

    <script>
        let totalHarga = <?php echo $total_harga; ?>;
        let totalItems = <?php echo $total_item; ?>;

        function updateQty(id, change) {
            const qtyEl = document.getElementById(`qty-${id}`);
            let newQty = parseInt(qtyEl.textContent) + change;
            
            if (newQty < 1) newQty = 1;
            
            // Update UI
            qtyEl.textContent = newQty;
            updateTotals();
            
            // AJAX to backend
            fetch('../BackEnd/keranjang/update.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `id_produk=${id}&jumlah=${newQty}`
            });
        }

       function deleteItem(id) {
    if (confirm('Hapus item ini?')) {

        fetch('../BackEnd/keranjang/hapus.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id_produk=${id}`
        })
        .then(response => response.text())
        .then(data => {

            // hapus dari tampilan
            document.querySelector(`[data-id="${id}"]`).remove();

            // update total
            updateTotals();

        });
    }
}

       function updateTotals() {
    const items = document.querySelectorAll('.cart-item');

    totalItems = items.length;
    let totalHargaBaru = 0;

    items.forEach(item => {
        // ambil harga
        const hargaText = item.querySelector('.item-price').textContent;
        const harga = parseInt(hargaText.replace(/[^\d]/g, ''));

        // ambil jumlah
        const qty = parseInt(item.querySelector('.qty-display').textContent);

        // hitung total
        totalHargaBaru += harga * qty;
    });

    // update tampilan
    document.getElementById('total-items').textContent = totalItems;
    document.getElementById('header-item-count').textContent =
    totalItems + ' Item';

    document.getElementById('total-price').textContent =
        'Rp ' + totalHargaBaru.toLocaleString('id-ID');

    document.querySelector('.order-btn').textContent =
        'PESAN SEKARANG (Rp ' + totalHargaBaru.toLocaleString('id-ID') + ')';

    // kalau keranjang kosong
    if (totalItems === 0) {
        document.querySelector('.cart-list').innerHTML = `
            <div class="empty-state" style="padding: 40px 20px;">
                <span class="material-symbols-outlined" style="font-size: 48px; opacity: 0.3;">shopping_cart</span>
                <h3 style="font-size: 20px; margin: 16px 0;">Keranjang Kosong</h3>
                <a href="../pembeli/menu.php" class="back-btn" style="padding: 12px 24px;">
                    Pilih Menu
                </a>
            </div>
        `;
    }
}
        function checkout() {
            if (totalItems > 0) {
                // Go to checkout final
                window.location.href = 'checkout_final.php';
            }
        }
    </script>
</body>
</html>