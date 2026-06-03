<?php
session_start();
include '../BackEnd/config/koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['id_user'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// SIMPAN RATING
if(isset($_POST['kirim_rating'])){

    $id_produk = (int)$_POST['id_produk'];
    $rating = (int)$_POST['rating'];

    // CEK APAKAH SUDAH PERNAH RATING
    $cek_rating = mysqli_query($conn, "
        SELECT * FROM rating_produk
        WHERE id_user = '$id_user'
        AND id_produk = '$id_produk'
    ");

    // JIKA BELUM
    if(mysqli_num_rows($cek_rating) == 0){

        mysqli_query($conn, "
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
    }
}

// QUERY RIWAYAT PESANAN
$query = mysqli_query($conn, "
    SELECT 
        p.id_pesanan,
        p.tanggal_pesanan,
        p.status,
        p.total_harga,
        dp.jumlah,
        pr.id_produk,
        pr.nama_produk,
        pr.harga as harga_produk,
        k.nama_kantin
    FROM pesanan p
    LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
    LEFT JOIN produk pr ON dp.id_produk = pr.id_produk
    LEFT JOIN kantin k ON pr.id_kantin = k.id_kantin
    WHERE p.id_user = '$id_user'
    ORDER BY p.tanggal_pesanan DESC
");

$pesanan = [];
while($row = mysqli_fetch_assoc($query)) {
    $pesanan[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pesanan - Kantin-Kita</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root{
    --orange:#6F4E37;
    --orange-dark:#5C3D2E;

    --bg:#FDFBF7;
    --white:#ffffff;

    --text:#3B2A22;
    --gray:#8A7A70;

    --border:#E6DDD4;

    --shadow:0 10px 30px rgba(111, 78, 55, 0.12);

    --radius:24px;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:linear-gradient(180deg,#fff7f3 0%,#f5f7fb 100%);
    min-height:100vh;
    padding:30px 20px;
    color:var(--text);
}

.container{
    max-width:520px;
    margin:auto;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-bottom:18px;
    text-decoration:none;
    color:var(--text);
    font-weight:600;
    background:white;
    padding:12px 18px;
    border-radius:16px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    transition:0.2s;
}

.back-btn:hover{
    transform:translateY(-2px);
}

.profile-card{
    background:var(--white);
    border-radius:32px;
    overflow:hidden;
    box-shadow:var(--shadow);
    border:1px solid rgba(255,255,255,0.4);
}

.profile-header{
    background:linear-gradient(135deg,var(--orange),var(--orange-dark));
    padding:45px 30px 60px;
    text-align:center;
}

.profile-header h2{
    color:white;
    font-size:28px;
    font-weight:800;
    margin-top:18px;
}

.profile-header p{
    color:rgba(255,255,255,0.85);
    margin-top:6px;
    font-size:14px;
}

.profile-content{
    padding:65px 24px 24px;
}

.order-item{
    background:#fafafa;
    border:1px solid var(--border);
    border-radius:20px;
    padding:20px;
    margin-bottom:18px;
    transition:0.2s ease;
}

.order-item:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(0,0,0,0.05);
}

.order-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:16px;
    padding-bottom:12px;
    border-bottom:1px solid var(--border);
}

.order-id{
    font-size:13px;
    color:var(--gray);
    font-weight:600;
}

.order-date{
    font-size:12px;
    color:var(--gray);
}

.status-badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:700;
    text-transform:capitalize;
}

.status-selesai{
    background:rgba(34,197,94,0.2);
    color:#10b981;
}

.status-menunggu{
    background:rgba(251,191,36,0.2);
    color:#f59e0b;
}

.order-details{
    padding:12px 0;
    border-bottom:1px solid #f0f0f0;
}

.product-name{
    font-size:16px;
    font-weight:700;
    margin-bottom:4px;
}

.product-info{
    font-size:13px;
    color:var(--gray);
    display:flex;
    gap:12px;
}

.product-price{
    font-weight:700;
    color:var(--text);
    font-size:15px;
}

.order-total{
    margin-top:16px;
    padding-top:16px;
    border-top:2px solid var(--orange);
    text-align:right;
}

.total-amount{
    font-size:20px;
    font-weight:800;
    color:var(--orange);
}

.empty-state{
    text-align:center;
    padding:60px 20px;
    color:var(--gray);
}

.empty-icon{
    font-size:64px;
    margin-bottom:20px;
    opacity:0.5;
}

.action-btn{
    width:100%;
    height:56px;
    border:none;
    border-radius:18px;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    transition:0.25s ease;
    margin-top:14px;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

.order-btn{
    background:linear-gradient(135deg,var(--orange),var(--orange-dark));
    color:white;
    box-shadow:0 10px 20px rgba(255,107,53,0.25);
}

.order-btn:hover{
    transform:translateY(-3px);
}

.rating-btn{
    margin-top:14px;
    width:100%;
    border:none;
    border-radius:16px;
    padding:14px;
    background:linear-gradient(135deg,#FFD54F,#FFC107);
    color:#212121;
    font-weight:700;
    cursor:pointer;
    transition:0.2s;
    font-size:14px;
}

.rating-btn:hover{
    transform:translateY(-2px);
}

.nota-btn{
    margin-top:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    width:100%;
    height:50px;
    border-radius:16px;
    text-decoration:none;
    font-weight:700;
    color:white;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    transition:0.2s;
}

.nota-btn:hover{
    transform:translateY(-2px);
}

.back-btn-bottom{
    background:#fff1f2;
    color:var(--text);
    border:2px solid var(--border);
}

@media(max-width:600px){
    body{padding:15px;}
    .profile-header{padding:40px 20px 60px;}
    .profile-content{padding:60px 18px 20px;}
    .profile-header h2{font-size:24px;}
}
</style>
</head>

<body>

<div class="container">

<a href="../Dashboard/DashboardPembeli.php" class="action-btn back-btn-bottom">
                ← Kembali ke Beranda
            </a>

    <div class="profile-card">
        <div class="profile-header">
            <h2>📦 Riwayat Pesanan</h2>
            <p>Semua pesanan kamu di Kantin-Kita</p>
        </div>

        <div class="profile-content">
            <?php if(empty($pesanan)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3 style="font-size:24px; font-weight:700; color:var(--text); margin-bottom:8px;">
                        Belum ada pesanan
                    </h3>
                    <p style="font-size:15px; margin-bottom:24px;">
                        Pesan makanan favoritmu sekarang!
                    </p>
                    <a href="../Dashboard/DashboardPembeli.php" class="action-btn order-btn">
                        🛒 Mulai Belanja
                    </a>
                </div>
            <?php else: ?>
                <?php 
                // GROUP BY pesanan
                $grouped = [];
                foreach($pesanan as $item) {
                    $id_pesanan = $item['id_pesanan'];
                    if(!isset($grouped[$id_pesanan])) {
                        $grouped[$id_pesanan] = [
                            'id_pesanan' => $id_pesanan,
                            'tanggal_pesanan' => $item['tanggal_pesanan'],
                            'status' => $item['status'],
                            'total_harga' => $item['total_harga'],
                            'items' => []
                        ];
                    }
                    if($item['nama_produk']) {
                        $grouped[$id_pesanan]['items'][] = $item;
                    }
                }
                ?>

                <?php foreach($grouped as $pesan): ?>
                    <div class="order-item">
                        <!-- HEADER PESANAN -->
                        <div class="order-header">
                            <div>
                                <div class="order-id">Pesanan #<?= $pesan['id_pesanan'] ?></div>
                                <div class="order-date">
                                    <?= date('d M Y • H:i', strtotime($pesan['tanggal_pesanan'])) ?>
                                </div>
                            </div>
                            <div class="status-badge status-<?= strtolower($pesan['status']) ?>">
                                <?= $pesan['status'] ?>
                            </div>
                        </div>

                        <!-- DETAIL ITEMS -->
                        <?php foreach($pesan['items'] as $item): ?>
                            <div class="order-details">
                                <div class="product-name"><?= htmlspecialchars($item['nama_produk']) ?></div>
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div class="product-info">
                                        <span><?= $item['nama_kantin'] ?></span>
                                        <span>•</span>
                                        <span><?= $item['jumlah'] ?>x Rp <?= number_format($item['harga_produk'],0,',','.') ?></span>
                                    </div>
                                    <div class="product-price">
                                        Rp <?= number_format($item['harga_produk'] * $item['jumlah'],0,',','.') ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
    <?php if(strtolower($pesan['status']) == 'selesai'): ?>

    <?php foreach($pesan['items'] as $item): ?>

        <?php

        // cek apakah sudah rating
        $id_produk = $item['id_produk'] ?? 0;

        $cek = mysqli_query($conn,"
            SELECT * FROM rating_produk
            WHERE id_user='$id_user'
            AND id_produk='$id_produk'
        ");

        ?>

        <?php if(mysqli_num_rows($cek) == 0): ?>

            <form method="POST">

                <input 
                    type="hidden" 
                    name="id_produk" 
                    value="<?= $id_produk ?>"
                >

                <select name="rating" class="rating-btn">
                    <option value="5">⭐⭐⭐⭐⭐ Sangat Enak</option>
                    <option value="4">⭐⭐⭐⭐ Enak</option>
                    <option value="3">⭐⭐⭐ Lumayan</option>
                    <option value="2">⭐⭐ Kurang</option>
                    <option value="1">⭐ Buruk</option>
                </select>

                <button 
                    type="submit" 
                    name="kirim_rating"
                    class="rating-btn"
                >
                    ⭐ Beri Rating untuk <?= htmlspecialchars($item['nama_produk']) ?>
                </button>

            </form>

        <?php else: ?>

            <div style="
                margin-top:12px;
                background:#ecfdf5;
                color:#10b981;
                padding:14px;
                border-radius:16px;
                font-weight:700;
                text-align:center;
            ">
                ✅ Kamu sudah memberi rating
            </div>

        <?php endif; ?>
    <?php endforeach; ?>

<?php endif; ?>
                        <!-- TOTAL -->
                        <div class="order-total">
                            <div class="total-amount">
                                Total: Rp <?= number_format($pesan['total_harga'],0,',','.') ?>
                            </div>
                            <a 
                                href="nota.php?id=<?= $pesan['id_pesanan'] ?>" 
                                class="nota-btn"
                            >
                                🧾 Tampilkan Nota
                            </a>

                        </div>
                    </div>

                    <?php endforeach; ?>
                    <?php endif; ?>

            
        </div>
    </div>
</div>

</body>
</html>