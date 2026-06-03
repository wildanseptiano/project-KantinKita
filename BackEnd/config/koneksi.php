
<?php
$conn = mysqli_connect("localhost", "root", "", "kantin_online");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>