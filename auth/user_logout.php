<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

unset($_SESSION['user_id'], $_SESSION['user_nama'], $_SESSION['user_username']);
if (($_SESSION['auth_role'] ?? '') === 'user') {
    unset($_SESSION['auth_role']);
}

set_flash('success', 'Anda telah keluar dari akun pelanggan.');
header('Location: ../index.php');
exit;
