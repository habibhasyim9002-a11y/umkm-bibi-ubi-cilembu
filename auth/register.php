<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_admin_logged_in()) {
    header('Location: ../admin/dashboard.php');
    exit;
}

$errors = [];
$nama = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $nama       = trim((string) ($_POST['nama'] ?? ''));
        $username   = trim((string) ($_POST['username'] ?? ''));
        $password   = (string) ($_POST['password'] ?? '');
        $konfirmasi = (string) ($_POST['konfirmasi_password'] ?? '');

        if ($nama === '' || mb_strlen($nama) < 3) {
            $errors[] = 'Nama lengkap minimal 3 karakter.';
        }
        if ($username === '' || !preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
            $errors[] = 'Username harus 4-30 karakter (huruf, angka, atau garis bawah).';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password minimal 6 karakter.';
        }
        if ($password !== $konfirmasi) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }

        if (empty($errors)) {
            $check = $pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
            $check->execute(['username' => $username]);
            if ($check->fetch()) {
                $errors[] = 'Username sudah digunakan. Silakan pilih username lain.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare('INSERT INTO users (nama, username, password) VALUES (:nama, :username, :password)');
                $insert->execute([
                    'nama'     => $nama,
                    'username' => $username,
                    'password' => $hash,
                ]);

                set_flash('success', 'Registrasi admin berhasil! Silakan login dengan akun baru Anda.');
                header('Location: login.php');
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
  <title>Register Admin — UBI CILEMBU</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-header">
      <div class="brand-icon">🍠</div>
      <h1>Registrasi Admin</h1>
      <p>Buat akun pengelola baru UMKM UBI CILEMBU</p>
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

      <div class="form-group">
        <label for="nama" class="form-label">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" class="form-control" value="<?= e($nama) ?>" placeholder="Contoh: Siti Rahayu" required>
      </div>

      <div class="form-group">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" value="<?= e($username) ?>" placeholder="Minimal 4 karakter tanpa spasi" required>
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
      </div>

      <div class="form-group">
        <label for="konfirmasi_password" class="form-label">Konfirmasi Password</label>
        <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Daftar Akun Admin</button>
    </form>

    <div style="margin-top: 20px; text-align: center; font-size: 0.9rem; display: flex; flex-direction: column; gap: 8px;">
      <span>Sudah punya akun? <a href="login.php" style="color: var(--orange-primary); font-weight: 700;">Login Admin</a></span>
      <a href="../index.php" style="color: var(--brown-muted);">&larr; Kembali ke Beranda Website</a>
    </div>
  </div>
</div>

</body>
</html>
