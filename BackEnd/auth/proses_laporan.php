<?php
header('Content-Type: application/json');
require_once '../config/koneksi.php'; 

if (!isset($conn)) {
    echo json_encode(['error' => 'Variabel koneksi database ($conn) tidak ditemukan.']);
    exit;
}

try {
    // Pakai YEARWEEK(tanggal, 1) dan Filter Tahun Ini
    // Sekarang sudah ada 10 Kantin!
    $query = "
SELECT 
    CONCAT('Minggu ke-', WEEK(p.tanggal_pesanan, 1)) AS minggu,
    k.nama_kantin,
    SUM(dp.harga * dp.jumlah) AS total
FROM pesanan p
JOIN detail_pesanan dp 
    ON p.id_pesanan = dp.id_pesanan
JOIN produk pr 
    ON dp.id_produk = pr.id_produk
JOIN kantin k 
    ON pr.id_kantin = k.id_kantin
WHERE p.status IN ('menunggu', 'selesai')
    AND YEAR(p.tanggal_pesanan) = YEAR(CURDATE())
GROUP BY WEEK(p.tanggal_pesanan, 1), k.nama_kantin
ORDER BY WEEK(p.tanggal_pesanan, 1) ASC
";

    $result = $conn->query($query);

    if (!$result) {
        throw new Exception($conn->error);
    }

    $raw_data = $result->fetch_all(MYSQLI_ASSOC);

    $weeks = [];
    $kantin_omset = [];

    // 10 Kantin yang tersedia
    $semua_kantin = [
        'Kantin Ceria',
        'Kantin Mardika',
        'Kantin Bu Dian',
        'Kantin Bu Kom',
        'Kantin Erna',
        'Kantin Pak Angga',
        'Kantin Pak Basuni',
        'Kantin Pak Fajar',
        'Kantin Pak Sahudi',
        'Kantin Pak Sukamto'
    ];

    // Kalau tidak ada data 'selesai'
    if (empty($raw_data)) {
        echo json_encode([
            'error' => 'Belum ada pesanan dengan status selesai.',
            'debug_hint' => 'Coba ubah query menjadi WHERE status IN (menunggu, diterima, disiapkan, selesai)'
        ]);
        exit;
    }

    // Ambil daftar minggu saja
    foreach ($raw_data as $row) {
        if (!in_array($row['minggu'], $weeks)) {
            $weeks[] = $row['minggu'];
        }
    }

    // Set nilai default 0 untuk SEMUA kantin
    foreach ($weeks as $w) {
        foreach ($semua_kantin as $k) {
            $kantin_omset[$k][$w] = 0;
        }
    }

    // Isi data
    foreach ($raw_data as $row) {
        if (isset($kantin_omset[$row['nama_kantin']][$row['minggu']])) {
            $kantin_omset[$row['nama_kantin']][$row['minggu']] = (int)$row['total'];
        }
    }

    echo json_encode([
        'weeks' => $weeks,
        'kantin_data' => $kantin_omset
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>