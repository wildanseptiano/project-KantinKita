<?php
session_start();
include '../../BackEnd/config/koneksi.php';

if (!isset($_SESSION['id_user'])) exit;

$id_user = $_SESSION['id_user'];
$id_produk = $_POST['id_produk'];

mysqli_query($conn, "DELETE FROM keranjang WHERE id_user = $id_user AND id_produk = $id_produk");

echo json_encode(['status' => 'success']);
?>