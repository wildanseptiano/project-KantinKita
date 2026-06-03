<?php
session_start();
include '../BackEnd/config/koneksi.php';

if(!isset($_GET['id'])){
    die("Pesanan tidak ditemukan");
}

$id_pesanan = $_GET['id'];

// ======================
// AMBIL DATA PESANAN
// ======================

$query = mysqli_query($conn,"
    SELECT 
        pesanan.*,
        users.nama
    FROM pesanan
    JOIN users ON pesanan.id_user = users.id_user
    WHERE pesanan.id_pesanan='$id_pesanan'
");

$data = mysqli_fetch_assoc($query);

// ======================
// AMBIL DETAIL PESANAN
// ======================

$detail = mysqli_query($conn,"
    SELECT 
        detail_pesanan.*,
        produk.nama_produk,
        produk.id_kantin,
        kantin.nama_kantin
    FROM detail_pesanan
    JOIN produk 
    ON detail_pesanan.id_produk = produk.id_produk
    JOIN kantin
    ON produk.id_kantin = kantin.id_kantin
    WHERE detail_pesanan.id_pesanan='$id_pesanan'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Pembelian</title>

<style>
/* Import Font Kanit untuk nuansa Gacoan */
@import url('https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600;700&display=swap');

body{
    font-family: 'Kanit', sans-serif;
    background:#e9e9e9;
    display:flex;
    justify-content:center;
    flex-direction:column;
    align-items:center;
    min-height:100vh;
    margin:0;
    padding:20px;
}

/* Container struk kecil seperti kertas recibo */
.nota{
    background:#fff;
    width:100%;
    max-width:380px; /* Lebar struk standar */
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    position:relative;
}

/* Garis putus-putus di atas seperti sobotan kertas */
.nota::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 10px;
    background: linear-gradient(135deg, #fff 50%, #e9e9e9 50%);
    background-size: 20px 20px;
    display: block;
}

h2{
    text-align:center;
    color:#d32f2f; /* Merah Gacoan */
    text-transform:uppercase;
    font-weight:700;
    margin-top:10px;
    margin-bottom:20px;
    border-bottom:2px dashed #ddd;
    padding-bottom:15px;
}

.info-group {
    margin-bottom: 20px;
    font-size: 14px;
    color: #333;
}

.info-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 4px;
}

.label { color: #666; font-weight: 400; }
.value { font-weight: 600; }

/* Tabel struk */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
    font-size:13px;
}

th{
    text-align:left;
    text-transform:uppercase;
    color:#888;
    font-size:11px;
    border-bottom:1px solid #333;
    padding:5px 0;
}

td{
    padding:8px 0;
    border-bottom:1px dotted #ccc;
    color:#000;
}

/* Kolom angka rata kanan */
.col-right { text-align: right; }

/* Total harga besar */
.total-container {
    margin-top: 20px;
    text-align: right;
    border-top: 2px solid #d32f2f;
    padding-top: 10px;
}

.total-label {
    font-size: 14px;
    color: #333;
    text-transform: uppercase;
    display: block;
}

.total-amount {
    font-size: 28px;
    color: #d32f2f;
    font-weight: 700;
    line-height: 1.2;
}

.status-badge {
    background: #eee;
    padding: 2px 8px;
    border-radius: 4px;
    font-weight: bold;
    color: #333;
}

/* Tombol Print */
.print-btn{
    display:block;
    width:100%;
    margin-top:30px;
    padding:12px;
    border:none;
    background:#d32f2f;
    color:white;
    font-family:'Kanit', sans-serif;
    font-weight:bold;
    font-size:16px;
    text-transform:uppercase;
    cursor:pointer;
    transition:background 0.3s;
}

.print-btn:hover{
    background:#b71c1c;
}

.footer {
    margin-top: 30px;
    text-align: center;
    font-size: 12px;
    color: #888;
    font-style: italic;
}

.back-btn-bottom{
    background:#fff1f2;
    color:var(--text);
    border:2px solid var(--border);
}

.action-btn{
    width:fit-content;
    padding:0 25px;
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

@media print {

    .back-btn-bottom,
    .print-btn{
        display:none;
    }

    body{
        background:white;
    }

    .nota{
        box-shadow:none;
        border:none;
    }
}

/* Responsive */
@media (max-width: 400px) {
    .nota { width: 90%; }
}
</style>
</head>

<body>

<a href="../Dashboard/DashboardPembeli.php" class="action-btn back-btn-bottom">
                ← Kembali ke Beranda
            </a>
            

<div class="nota">

    <h2>Nota Pembelian</h2>

    <div class="info-group">
        <div class="info-row">
            <span class="label">No. Struk</span>
            <span class="value">#<?= htmlspecialchars($data['id_pesanan']) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Tgl Pesan</span>
            <span class="value"><?= date('d/m/Y H:i', strtotime($data['tanggal_pesanan'])) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Pelanggan</span>
            <span class="value"><?= htmlspecialchars($data['nama']) ?></span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Menu</th>
                <th class="col-right">Jml</th>
                <th class="col-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php while($d = mysqli_fetch_assoc($detail)) { ?>
            <tr>
                <td>
                    <?= htmlspecialchars($d['nama_produk']) ?>
                    <div style="font-size:10px; color:#999;"><?= $d['nama_kantin'] ?></div>
                </td>
                <td class="col-right"><?= $d['jumlah'] ?></td>
                <td class="col-right"><?= number_format($d['harga'] * $d['jumlah']) ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="total-container">
        <span class="total-label">Total Bayar</span>
        <span class="total-amount">Rp <?= number_format($data['total_harga']) ?></span>
    </div>
    
    <div style="text-align: right; margin-top: 10px;">
        Status: <span class="status-badge"><?= strtoupper($data['status']) ?></span>
    </div>

    <button onclick="window.print()" class="print-btn">
        Print Struk
    </button>

    <div class="footer">
        -----------------------------------------------------------<br>
    Tunjukkan Nota Ini Kepada Penjual Kantin<br>
        Selamat menikmati!
    </div>

</div>

</body>
</html>