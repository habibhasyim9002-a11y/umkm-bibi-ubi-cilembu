<?php
declare(strict_types=1);

/**
 * Konfigurasi & Koneksi Database MySQL menggunakan PDO
 * Database: db_umkm_ubi_cilembu
 */

define('DB_HOST', getenv('UBI_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('UBI_DB_PORT') ?: '3306');
define('DB_NAME', getenv('UBI_DB_NAME') ?: 'db_umkm_ubi_cilembu');
define('DB_USER', getenv('UBI_DB_USER') ?: 'root');
define('DB_PASS', getenv('UBI_DB_PASS') !== false ? getenv('UBI_DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
    DB_HOST,
    DB_PORT,
    DB_NAME,
    DB_CHARSET
);

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    http_response_code(500);
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
