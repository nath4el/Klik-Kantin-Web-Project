<?php
declare(strict_types=1);

// db.php - KONEKSI DATABASE CERDAS (Lokal + Hosting)
$remote_addr = $_SERVER['REMOTE_ADDR'] ?? '';
$http_host   = $_SERVER['HTTP_HOST'] ?? '';

$is_local = in_array($remote_addr, ['127.0.0.1', '::1'], true)
    || str_contains($http_host, 'localhost')
    || str_starts_with($remote_addr, '192.168.');

if ($is_local) {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'klik_kantin';
} else {
    $host = 'mysql.hostinger.com';
    $database = 'u560890298_klikkantin_db';
    $username = 'u560890298_kk_user';
    $password = 'Kantin2025*';
}

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    if ($is_local) {
        die("Koneksi gagal: " . htmlspecialchars($conn->connect_error));
    }
    die("Sedang maintenance.");
}

$conn->set_charset('utf8mb4');

/** @var mysqli $conn */
?>