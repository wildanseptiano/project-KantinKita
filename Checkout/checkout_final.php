<?php
session_start();
include '../BackEnd/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Ambil keranjang + nama kantin
$keranjang_query = mysqli_query($conn, "
    SELECT 
        k.*, 
        p.nama_produk, 
        p.harga,
        kt.nama_kantin
    FROM keranjang k
    JOIN produk p ON k.id_produk = p.id_produk
    JOIN kantin kt ON p.id_kantin = kt.id_kantin
    WHERE k.id_user = '$id_user'
");

$total_harga = 0;
$items = [];

while ($item = mysqli_fetch_assoc($keranjang_query)) {
    $subtotal = $item['harga'] * $item['jumlah'];
    $item['subtotal'] = $subtotal;
    $total_harga += $subtotal;
    $items[] = $item;
} 

// =======================
// PROSES CHECKOUT (FIXED & AMAN)
// =======================
if(isset($_POST['checkout'])){
    
    // 1. Tangkap input catatan berupa teks secara aman
    // Gunakan mysqli_real_escape_string agar ketikan tanda petik pembeli tidak merusak query SQL
    $catatan = isset($_POST['catatan']) ? mysqli_real_escape_string($conn, trim($_POST['catatan'])) : '';

    // 2. INSERT DATA KE TABEL PESANAN
    // Jika catatan kosong, kita masukkan NULL atau string kosong '' ke database
    $insert_pesanan = mysqli_query($conn, "
        INSERT INTO pesanan(
            id_user,
            total_harga,
            status,
            catatan,
            dilihat_pembeli
        )
        VALUES(
            '$id_user',
            '$total_harga',
            'menunggu',
            " . ($catatan == '' ? "''" : "'$catatan'") . ",
            0
        )
    ");

    if (!$insert_pesanan) {
        // Jika gagal, baris ini akan langsung memunculkan pesan error spesifik dari MySQL
        die("Gagal menyimpan ke database tabel pesanan: " . mysqli_error($conn));
    }

    // AMBIL ID PESANAN YANG BARU SAJA MASUK
    $id_pesanan = mysqli_insert_id($conn);

    // AMBIL SEMUA ITEM KERANJANG
    $keranjang_checkout = mysqli_query($conn, "
        SELECT *
        FROM keranjang
        WHERE id_user='$id_user'
    ");

    while($k = mysqli_fetch_assoc($keranjang_checkout)){

        $id_produk = $k['id_produk'];
        $jumlah = $k['jumlah'];

        // AMBIL HARGA PRODUK
        $produk = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT harga
            FROM produk
            WHERE id_produk='$id_produk'
        "));

        $harga = $produk['harga'];

       $insert_detail = mysqli_query($conn, "
    INSERT INTO detail_pesanan(
        id_pesanan,
        id_produk,
        jumlah,
        harga
    )
    VALUES(
        '$id_pesanan',
        '$id_produk',
        '$jumlah',
        '$harga'
    )
");

if(!$insert_detail){
    die(mysqli_error($conn));
}
        // KURANGI STOK
        mysqli_query($conn, "
            UPDATE produk
            SET stok = stok - $jumlah
            WHERE id_produk='$id_produk'
        ");
    }

    // HAPUS KERANJANG
    mysqli_query($conn, "
        DELETE FROM keranjang
        WHERE id_user='$id_user'
    "); 
    
    header("Location: nota.php?id=$id_pesanan");
    exit;
}
$id_user = $_SESSION['id_user'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Kantin-Kita</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #FDFBF7;
            --card: #FFFFFF;
            --text: #2D241E;
            --accent: #6F4E37;
            --border: #E5E1DA;
            --shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: var(--bg); 
            color: var(--text);
            line-height: 1.5;
        }

        .header {
            position: sticky; top: 0; z-index: 10;
            background: var(--card); padding: 16px 24px;
            display: flex; align-items: center; gap: 16px;
            border-bottom: 1px solid var(--border); box-shadow: var(--shadow);
        }

        .back-btn { 
            display: flex; align-items: center; gap: 12px; 
            color: var(--text); text-decoration: none; 
            padding: 12px 16px; border-radius: 12px; font-weight: 500;
            transition: all 0.2s;
        }
        .back-btn:hover { background: #f9f7f4; }

        .title { flex: 1; text-align: center; font-weight: 600; font-size: 18px; }

        .main { padding: 24px 20px 140px; }
        .section { 
            background: var(--card); 
            border-radius: 16px; padding: 28px;
            margin-bottom: 24px; border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .section-title {
            font-size: 18px; font-weight: 600; 
            margin-bottom: 24px; padding-bottom: 16px;
            border-bottom: 2px solid var(--border);
        }

        .item-list { max-height: 300px; overflow-y: auto; }
        .item-row { 
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 0; border-bottom: 1px solid #f5f5f5;
        }
        .item-name { font-weight: 600; margin-bottom: 4px; }
        .item-qty { font-size: 14px; color: #6B7280; }
        .item-price { font-weight: 700; color: var(--accent); font-size: 16px; }

        .notes-input {
            width: 100%; min-height: 100px; padding: 16px;
            border: 2px solid var(--border); border-radius: 12px;
            font-family: inherit; font-size: 15px; resize: vertical;
            transition: all 0.2s; background: #FAFAFA;
        }
        .notes-input:focus {
            outline: none; border-color: var(--accent); 
            box-shadow: 0 0 0 4px rgba(111,78,55,0.1); background: white;
        }

        /* ===== METODE PEMBAYARAN ===== */
        .payment-methods {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 24px;
            justify-content: center;
        }

        .payment-method {
            flex: 1 1 calc(50% - 8px);
            min-width: 160px;
            max-width: 200px;
            position: relative;
        }

        .payment-input { display: none; }

        .payment-card {
            width: 100%;
            height: 140px;
            padding: 24px 16px;
            border: 2px solid var(--border);
            border-radius: 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .payment-card:hover:not(.disabled) {
            border-color: #FDBA74;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .payment-card.active {
            border-color: var(--accent);
            background: linear-gradient(135deg, #FFF9F5, #FEF7F0);
            box-shadow: 0 8px 25px rgba(111,78,55,0.15);
            transform: translateY(-4px);
        }

        .payment-card.disabled {
            opacity: 0.6;
            cursor: not-allowed;
            border-style: dashed;
        }

        .payment-card.disabled:hover {
            border-color: #dc3545;
            transform: none;
        }

        .payment-icon {
            font-size: 32px; 
            display: block; 
            margin-bottom: 12px; 
            color: #9CA3AF;
            transition: all 0.25s;
        }

        .payment-card.active .payment-icon,
        .payment-card:hover:not(.disabled) .payment-icon {
            color: var(--accent);
        }

        .payment-name { 
            font-weight: 700; font-size: 16px; margin-bottom: 4px;
            color: var(--text);
        }

        .payment-desc { 
            font-size: 13px; color: #6B7280; font-weight: 500;
        }

        .unavailable-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #dc3545;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 600;
        }

        .payment-error {
            display: none;
            color: #dc3545;
            background: #ffe6e6;
            padding: 12px 16px;
            border-radius: 8px;
            margin-top: 16px;
            font-size: 14px;
            font-weight: 500;
            border-left: 4px solid #dc3545;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .total-section {
            position: fixed; bottom: 0; left: 0; right: 0;
            background: var(--card); padding: 28px 20px;
            border-top: 3px solid var(--accent); box-shadow: 0 -10px 40px rgba(0,0,0,0.1);
        }

        .total-price { 
            font-size: 28px; font-weight: 700; color: var(--accent); 
            text-align: center; margin-bottom: 24px;
        }

        .confirm-btn {
            width: 100%; padding: 20px; border-radius: 16px;
            background: var(--accent); color: white; border: none;
            font-size: 18px; font-weight: 700; cursor: pointer;
            transition: all 0.25s;
        }

        .confirm-btn:hover:not(:disabled) {
            background: #5A3F2C; transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(111,78,55,0.3);
        }

        .confirm-btn:disabled { background: #D1D5DB; cursor: not-allowed; }

        @media (max-width: 480px) {
            .main { padding: 20px 16px 140px; }
            .section { padding: 24px 20px; margin-bottom: 20px; }
            .payment-methods {
                flex-direction: column;
                gap: 14px;
            }
            .payment-method {
                flex: 1 1 100%;
                max-width: none;
            }
            .payment-card {
                height: 120px;
                padding: 20px 16px;
            }
        }

        .empty-state {
            text-align: center; padding: 60px 20px; color: #6B7280;
        }
        .empty-icon { font-size: 64px; display: block; margin-bottom: 20px; opacity: 0.5; }
    </style>
</head>
<body>
    <header class="header">
        <a href="keranjang.php" class="back-btn">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali
        </a>
        <div class="title">Konfirmasi Pesanan</div>
    </header>

    <main class="main">
        <!-- Ringkasan -->
        <div class="section">
            <h3 class="section-title">Ringkasan Pesanan</h3>
            <?php if (empty($items)): ?>
                <div class="empty-state">
                    <span class="material-symbols-outlined empty-icon">shopping_cart</span>
                    <p>Keranjang kosong</p>
                </div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($items as $item): ?>
                        <div class="item-row">
                            <div>
                                <div class="item-name"><?php echo htmlspecialchars($item['nama_produk']); ?></div>
                                <div class="item-qty">
                                    x<?php echo $item['jumlah']; ?>
                                    - <?php echo htmlspecialchars($item['nama_kantin']); ?>
                                </div>
                            </div>
                            <div class="item-price">
                                Rp <?php echo number_format($item['subtotal']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pembayaran -->
        <div class="section">
            <h3 class="section-title">Metode Pembayaran</h3>
            <div class="payment-methods">
                <!-- QRIS - NON-CLICKABLE -->
                <div class="payment-method">
                    <input type="radio" id="qris" name="payment_method" class="payment-input" value="qris" disabled>
                    <label for="qris" class="payment-card disabled" onclick="showPaymentError()">
                        <span class="material-symbols-outlined payment-icon">qr_code</span>
                        <div class="payment-name">QRIS</div>
                        <div class="payment-desc">Scan QR Meja</div>
                        <div class="unavailable-badge">Nonaktif</div>
                    </label>
                </div>

                <!-- Cash -->
                <div class="payment-method">
                    <input type="radio" id="cash" name="payment_method" class="payment-input" value="cash">
                    <label for="cash" class="payment-card">
                        <span class="material-symbols-outlined payment-icon">payments</span>
                        <div class="payment-name">Cash</div>
                        <div class="payment-desc">Bayar Tunai</div>
                    </label>
                </div>
            </div>

            <!-- Pesan Error -->
            <div id="payment-error" class="payment-error">
                <i class="fas fa-exclamation-circle"></i>
                Metode pembayaran ini belum tersedia
            </div>
        </div>
    </main>

    <div class="total-section">
        <div class="total-price">
            Total: Rp <?php echo number_format($total_harga); ?>
        </div>
       <?php if (!empty($items)): ?>

<form method="POST" id="checkoutForm">

    <input type="hidden" name="catatan" id="catatanHidden">
    <input type="hidden" name="metode" id="metodeHidden">

    <button type="submit" name="checkout" class="confirm-btn">

        <span class="material-symbols-outlined" 
        style="vertical-align: middle; margin-right: 12px;">
            check_circle
        </span>

        KONFIRMASI PESANAN

    </button>

</form>

<?php else: ?>
            <button class="confirm-btn" disabled>Tambah Pesanan Dulu</button>
        <?php endif; ?>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentCards = document.querySelectorAll('.payment-card:not(.disabled)');
        
     paymentCards.forEach(card => {
    card.addEventListener('click', function() {

        paymentCards.forEach(c => c.classList.remove('active'));

        this.classList.add('active');

        const radioId = this.getAttribute('for');

        document.getElementById(radioId).checked = true;

    });
});
    });

    function showPaymentError() {
        const errorMsg = document.getElementById('payment-error');
        errorMsg.style.display = 'block';
        
        setTimeout(() => {
            errorMsg.style.display = 'none';
        }, 3000);
    }

  document.getElementById('checkoutForm')
.addEventListener('submit', function(e){

    const notes = document.getElementById('notesInput').value.trim();

    const payment = document.querySelector(
        'input[name="payment_method"]:checked'
    );

    if(!payment){
        e.preventDefault();
        alert('Pilih metode pembayaran!');
        return;
    }

    document.getElementById('catatanHidden').value = notes;

    document.getElementById('metodeHidden').value = payment.value;

});
    </script>
</body>
</html>