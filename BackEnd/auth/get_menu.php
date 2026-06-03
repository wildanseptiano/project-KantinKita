<?php
header('Content-Type: application/json');
include 'config/koneksi.php';

$id_kantin = $_GET['id'] ?? 1;
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id_kantin = $id_kantin");
$menu = [];
while($row = mysqli_fetch_assoc($query)) {
    $menu[] = $row;
}
echo json_encode($menu);
?>