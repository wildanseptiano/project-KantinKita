<?php
session_start();
include '../../BackEnd/config/koneksi.php';

if (!isset($_SESSION['id_user'])) exit;

$id_user = $_SESSION['id_user'];
$id_produk = $_POST['id_produk'];
$jumlah = (int)$_POST['jumlah'];

if ($jumlah < 1) {
    // Hapus jika 0
    mysqli_query($conn, "DELETE FROM keranjang WHERE id_user = $id_user AND id_produk = $id_produk");
} else {
    // Update
    $produk = mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk = $id_produk");
    $produk = mysqli_fetch_assoc($produk);
    $total = $jumlah * $produk['harga'];
    
    mysqli_query($conn, "UPDATE keranjang SET jumlah = $jumlah, total = $total WHERE id_user = $id_user AND id_produk = $id_produk");
}

echo json_encode(['status' => 'success']);
?>