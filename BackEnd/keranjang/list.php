<?php
session_start();
include '../../BackEnd/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    echo json_encode([]);
    exit;
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query($conn, "
    SELECT k.*, p.nama_produk, p.harga, p.gambar 
    FROM keranjang k 
    JOIN produk p ON k.id_produk = p.id_produk 
    WHERE k.id_user = $id_user
");

$items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($query)) {
    $total += $row['total'];
    $items[] = $row;
}

echo json_encode([
    'items' => $items,
    'total_items' => count($items),
    'total_harga' => $total
]);
?>