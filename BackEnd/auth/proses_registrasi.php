<?php
session_start();
include '../config/koneksi.php';

if ($_POST) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // CEK USERNAME UDAH ADA
    $cek = mysqli_query($conn, "SELECT id_user FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location='../../Registrasi/index.php';</script>";
        exit;
    }

    // SIMPAN PEMBELI
    $query = "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$password', 'pembeli')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Registrasi berhasil! Silakan login.');
            window.location='../../Login/Login.php';
        </script>";
    } else {
        echo "<script>alert('Gagal Mendaftar: " . mysqli_error($conn) . "'); window.location='../../Registrasi/index.php';</script>";
    }
} else {
    header("Location: ../../Registrasi/index.php");
}
?>