<?php
session_start();
include '../../BackEnd/config/koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['id_user'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Belum login'
    ]);
    exit;
}

$id_user   = (int) $_SESSION['id_user'];
$id_produk = (int) ($_POST['id_produk'] ?? 0);
$jumlah    = (int) ($_POST['jumlah'] ?? 1);

if ($id_produk <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'ID produk tidak valid'
    ]);
    exit;
}

// CEK PRODUK
$produk_query = mysqli_query($conn, "
    SELECT * 
    FROM produk 
    WHERE id_produk = $id_produk
");

if (!$produk_query || mysqli_num_rows($produk_query) == 0) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Produk tidak ditemukan'
    ]);

    exit;
}

$produk = mysqli_fetch_assoc($produk_query);

// CEK APAKAH SUDAH ADA DI KERANJANG
$cek = mysqli_query($conn, "
    SELECT * 
    FROM keranjang 
    WHERE id_user = $id_user 
    AND id_produk = $id_produk
");

if (mysqli_num_rows($cek) > 0) {

    // UPDATE JUMLAH
    $row = mysqli_fetch_assoc($cek);

    $new_jumlah = $row['jumlah'] + $jumlah;
    $new_total  = $new_jumlah * $produk['harga'];

    $update = mysqli_query($conn, "
        UPDATE keranjang 
        SET 
            jumlah = $new_jumlah,
            total = $new_total
        WHERE id_keranjang = {$row['id_keranjang']}
    ");

} else {

    // INSERT BARU
    $total = $jumlah * $produk['harga'];

    $update = mysqli_query($conn, "
        INSERT INTO keranjang 
        (
            id_user,
            id_produk,
            jumlah,
            harga,
            total
        )
        VALUES
        (
            $id_user,
            $id_produk,
            $jumlah,
            {$produk['harga']},
            $total
        )
    ");
}

// CEK QUERY BERHASIL
if (!$update) {

    echo json_encode([
        'status' => 'error',
        'message' => mysqli_error($conn)
    ]);

    exit;
}

// HITUNG ULANG TOTAL CART
$count_query = mysqli_query($conn, "
    SELECT SUM(jumlah) as total_cart
    FROM keranjang
    WHERE id_user = $id_user
");

$total_cart = 0;

if ($count_row = mysqli_fetch_assoc($count_query)) {
    $total_cart = (int) $count_row['total_cart'];
}

// RESPONSE
echo json_encode([
    'status' => 'success',
    'message' => 'Ditambahkan ke keranjang',
    'cart_count' => $total_cart
]);
?>