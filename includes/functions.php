<?php
declare(strict_types=1);

/**
 * Helper umum untuk keamanan, format data, upload gambar, dan session auth.
 */

function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function format_rupiah(float|int|string $angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function format_tanggal(string $datetime): string
{
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return e($datetime);
    }
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $hari = date('d', $timestamp);
    $bln  = $bulan[(int) date('n', $timestamp)] ?? date('M', $timestamp);
    $thn  = date('Y', $timestamp);
    $jam  = date('H:i', $timestamp);
    return "$hari $bln $thn, $jam WIB";
}

function project_root_dir(): string
{
    return dirname(__DIR__);
}

function product_image_src(?string $filename, string $basePrefix = ''): string
{
    $cleanName = basename((string) $filename);
    $root = project_root_dir();

    if ($cleanName !== '' && is_file($root . '/assets/uploads/' . $cleanName)) {
        return $basePrefix . 'assets/uploads/' . rawurlencode($cleanName);
    }
    if ($cleanName !== '' && is_file($root . '/assets/images/' . $cleanName)) {
        return $basePrefix . 'assets/images/' . rawurlencode($cleanName);
    }
    return $basePrefix . 'assets/images/ubi-panggang.jpg';
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function require_admin_login(string $loginUrl = '../auth/login.php'): void
{
    if (!is_admin_logged_in()) {
        set_flash('error', 'Silakan login sebagai admin terlebih dahulu untuk mengakses halaman admin.');
        header('Location: ' . $loginUrl);
        exit;
    }
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']) && ($_SESSION['auth_role'] ?? '') === 'admin';
}

function is_user_logged_in(): bool
{
    return !empty($_SESSION['user_id']) && ($_SESSION['auth_role'] ?? '') === 'user';
}

function require_user_login(string $loginUrl = '../auth/user_login.php'): void
{
    if (!is_user_logged_in()) {
        set_flash('info', 'Silakan login sebagai pelanggan terlebih dahulu untuk mengakses halaman ini.');
        header('Location: ' . $loginUrl);
        exit;
    }
}

function current_user(PDO $pdo): ?array
{
    if (!is_user_logged_in()) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT id, nama, username, whatsapp, alamat FROM pelanggan WHERE id = :id AND password IS NOT NULL LIMIT 1');
    $stmt->execute(['id' => (int) $_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user) {
        unset($_SESSION['user_id'], $_SESSION['user_nama'], $_SESSION['user_username']);
        return null;
    }
    return $user;
}

function safe_redirect_target(?string $target, string $fallback = '../index.php'): string
{
    $target = trim((string) $target);
    if ($target === '') {
        return $fallback;
    }
    if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://') || str_starts_with($target, '//')) {
        return $fallback;
    }
    if (!preg_match('/^[a-zA-Z0-9_\-\.\/\?\=\&]+$/', $target)) {
        return $fallback;
    }
    return $target;
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'Pending'  => 'badge-pending',
        'Diproses' => 'badge-diproses',
        'Selesai'  => 'badge-selesai',
        default    => 'badge-pending',
    };
}

/**
 * Validasi dan proses upload gambar produk ke assets/uploads/
 * Mengembalikan ['success' => bool, 'filename' => ?string, 'error' => ?string]
 */
function upload_product_image(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'filename' => null, 'error' => 'File gambar belum dipilih.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => null, 'error' => 'Terjadi kesalahan saat mengunggah gambar.'];
    }

    $maxBytes = 2 * 1024 * 1024; // 2 MB
    if ($file['size'] > $maxBytes) {
        return ['success' => false, 'filename' => null, 'error' => 'Ukuran gambar maksimal 2 MB.'];
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return ['success' => false, 'filename' => null, 'error' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowedMime, true)) {
        return ['success' => false, 'filename' => null, 'error' => 'File bukan gambar yang valid.'];
    }

    $uploadDir = project_root_dir() . '/assets/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $newFilename = 'produk_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destination = $uploadDir . '/' . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'filename' => null, 'error' => 'Gagal menyimpan file gambar ke server.'];
    }

    return ['success' => true, 'filename' => $newFilename, 'error' => null];
}

function delete_uploaded_image(?string $filename): void
{
    $clean = basename((string) $filename);
    if ($clean === '') {
        return;
    }
    $path = project_root_dir() . '/assets/uploads/' . $clean;
    if (is_file($path)) {
        @unlink($path);
    }
}
