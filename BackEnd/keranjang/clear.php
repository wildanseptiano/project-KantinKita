<?php
session_start();
include '../../BackEnd/config/koneksi.php';

$id_user = $_SESSION['id_user'];
mysqli_query($conn, "DELETE FROM keranjang WHERE id_user = $id_user");
echo json_encode(['status' => 'success']);
?>