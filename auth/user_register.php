<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$redirect = safe_redirect_target($_GET['redirect'] ?? ($_POST['redirect'] ?? ''), '../pages/pemesanan.php');

if (is_user_logged_in()) {
    header('Location: ' . $redirect);
    exit;
}

$errors   = [];
$nama     = '';
$username = '';
$whatsapp = '';
$alamat   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $nama       = trim((string) ($_POST['nama'] ?? ''));
        $username   = trim((string) ($_POST['username'] ?? ''));
        $whatsapp   = trim((string) ($_POST['whatsapp'] ?? ''));
        $alamat     = trim((string) ($_POST['alamat'] ?? ''));
        $password   = (string) ($_POST['password'] ?? '');
        $konfirmasi = (string) ($_POST['konfirmasi_password'] ?? '');

        if ($nama === '' || mb_strlen($nama) < 3) {
            $errors[] = 'Nama lengkap minimal 3 karakter.';
        }
        if ($username === '' || !preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
            $errors[] = 'Username harus 4-30 karakter (huruf, angka, atau garis bawah).';
        }
        if ($whatsapp === '' || !preg_match('/^[0-9+\-\s]{8,20}$/', $whatsapp)) {
            $errors[] = 'Nomor WhatsApp tidak valid (contoh: 081234567890).';
        }
        if ($alamat === '' || mb_strlen($alamat) < 10) {
            $errors[] = 'Alamat pengiriman lengkap minimal 10 karakter.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password minimal 6 karakter.';
        }
        if ($password !== $konfirmasi) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }

        if (empty($errors)) {
            $check = $pdo->prepare('SELECT id FROM pelanggan WHERE username = :username LIMIT 1');
            $check->execute(['username' => $username]);
            if ($check->fetch()) {
                $errors[] = 'Username sudah terdaftar. Silakan gunakan username lain.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare('
                    INSERT INTO pelanggan (nama, username, whatsapp, alamat, password)
                    VALUES (:nama, :username, :whatsapp, :alamat, :password)
                ');
                $insert->execute([
                    'nama'     => $nama,
                    'username' => $username,
                    'whatsapp' => $whatsapp,
                    'alamat'   => $alamat,
                    'password' => $hash,
                ]);

                session_regenerate_id(true);
                unset($_SESSION['admin_id'], $_SESSION['admin_nama'], $_SESSION['admin_username']);
                $_SESSION['auth_role']     = 'user';
                $_SESSION['user_id']       = (int) $pdo->lastInsertId();
                $_SESSION['user_nama']     = $nama;
                $_SESSION['user_username'] = $username;

                set_flash('success', 'Pendaftaran berhasil! Selamat datang, ' . $nama . '. Data Anda sekarang otomatis terisi saat memesan.');
                header('Location: ' . $redirect);
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Pelanggan — UBI CILEMBU</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card" style="max-width: 500px;">
    <div class="auth-header">
      <div class="brand-icon">🍠</div>
      <h1>Daftar Akun Pelanggan</h1>
      <p>Simpan profil &amp; alamat pengiriman Anda agar pemesanan berikutnya lebih cepat.</p>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error" style="flex-direction: column; align-items: flex-start;">
        <?php foreach ($errors as $err): ?>
          <span>• <?= e($err) ?></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

      <div class="form-group">
        <label for="nama" class="form-label">Nama Lengkap *</label>
        <input type="text" id="nama" name="nama" class="form-control" value="<?= e($nama) ?>" placeholder="Contoh: Andi Wijaya" required>
      </div>

      <div class="admin-form-row-2">
        <div class="form-group">
          <label for="username" class="form-label">Username *</label>
          <input type="text" id="username" name="username" class="form-control" value="<?= e($username) ?>" placeholder="Min. 4 karakter" required>
        </div>

        <div class="form-group">
          <label for="whatsapp" class="form-label">Nomor WhatsApp *</label>
          <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="<?= e($whatsapp) ?>" placeholder="081234567890" required>
        </div>
      </div>

      <div class="form-group">
        <label for="alamat" class="form-label">Alamat Pengiriman Lengkap *</label>
        <textarea id="alamat" name="alamat" class="form-control" rows="2" placeholder="Jalan, nomor rumah, RT/RW, kecamatan, kota/kabupaten" required><?= e($alamat) ?></textarea>
      </div>

      <div class="admin-form-row-2">
        <div class="form-group">
          <label for="password" class="form-label">Password *</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
        </div>

        <div class="form-group">
          <label for="konfirmasi_password" class="form-label">Konfirmasi Password *</label>
          <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Daftar &amp; Masuk</button>
    </form>

    <div style="margin-top: 18px; text-align: center; font-size: 0.9rem; display: flex; flex-direction: column; gap: 8px;">
      <span>Sudah punya akun? <a href="user_login.php?redirect=<?= e(rawurlencode($redirect)) ?>" style="color: var(--orange-primary); font-weight: 700;">Login Pelanggan</a></span>
      <a href="../index.php" style="color: var(--brown-muted);">&larr; Kembali ke Beranda Website</a>
    </div>
  </div>
</div>

</body>
</html>
