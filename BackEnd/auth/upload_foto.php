<?php
// upload_foto.php

// Aktifkan error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../BackEnd/config/koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['id_user'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Belum login', 'debug' => 'Session id_user tidak ada']);
    exit;
}

$id_user = $_SESSION['id_user'];

// Konfigurasi
$targetDir = "Profile/"; // <-- PERUBAHAN: Jangan pakai ../ jika file ada di level yang sama
$maxFileSize = 2 * 1024 * 1024;
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

// Cek Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Method salah']);
    exit;
}

// Cek File
if (!isset($_FILES['foto_profil'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Tidak ada file', 'debug' => $_FILES]);
    exit;
}

$file = $_FILES['foto_profil'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    $errors = [
        1 => 'File melebihi MAX_FILE_SIZE',
        2 => 'File melebihi limits form',
        3 => 'Upload terpotong',
        4 => 'Tidak ada file',
        6 => 'Tmp folder missing',
        7 => 'Gagal write',
        8 => 'Extension stopped'
    ];
    $msg = $errors[$file['error']] ?? 'Error tidak diketahui';
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $msg, 'code' => $file['error']]);
    exit;
}

// Validasi Ukuran
if ($file['size'] > $maxFileSize) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'File terlalu besar']);
    exit;
}

// Validasi Tipe
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file['tmp_name']);

if (!in_array($mimeType, $allowedTypes)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Tipe file tidak diizinkan: ' . $mimeType]);
    exit;
}

// Buat Folder
if (!is_dir($targetDir)) {
    if (!mkdir($targetDir, 0755, true)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Gagal buat folder']);
        exit;
    }
}

// Nama File Baru
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$newFileName = 'user_' . $id_user . '_' . time() . '.' . $extension;
$targetPath = $targetDir . $newFileName;

// Validasi Gambar
if (!getimagesize($file['tmp_name'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'File bukan gambar']);
    exit;
}

// Upload
if (move_uploaded_file($file['tmp_name'], $targetPath)) {
    
    // Update DB
    $stmt = $conn->prepare("UPDATE users SET foto_profil = ? WHERE id_user = ?");
    $stmt->bind_param("si", $targetPath, $id_user);
    
    if ($stmt->execute()) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true, 
            'message' => 'Berhasil', 
            'data' => ['path' => $targetPath]
        ]);
    } else {
        unlink($targetPath); // Hapus file jika gagal DB
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Gagal update DB: ' . $conn->error]);
    }
    
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Gagal move file', 'debug' => [
        'tmp' => $file['tmp_name'],
        'target' => $targetPath,
        'dir_exists' => is_dir($targetDir),
        'is_writable' => is_writable($targetDir)
    ]]);
}
?>