<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_admin_logged_in()) {
    header('Location: ../admin/dashboard.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
        } else {
            $stmt = $pdo->prepare('SELECT id, nama, username, password FROM users WHERE username = :username LIMIT 1');
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                unset($_SESSION['user_id'], $_SESSION['user_nama'], $_SESSION['user_username']);
                $_SESSION['auth_role']      = 'admin';
                $_SESSION['admin_id']       = (int) $user['id'];
                $_SESSION['admin_nama']     = $user['nama'];
                $_SESSION['admin_username'] = $user['username'];

                set_flash('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
                header('Location: ../admin/dashboard.php');
                exit;
            }

            $error = 'Username atau password tidak sesuai.';
        }
    }
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — UBI CILEMBU</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-header">
      <div class="brand-icon">🍠</div>
      <h1>Login Admin</h1>
      <p>Masuk ke panel pengelolaan UMKM UBI CILEMBU</p>
    </div>

    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>">
        <span><?= e($flash['message']) ?></span>
      </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error">
        <span><?= e($error) ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

      <div class="form-group">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" value="<?= e($username) ?>" placeholder="Masukkan username admin" required autofocus>
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Masuk ke Dashboard</button>
    </form>

    <div style="margin-top: 20px; padding: 12px 14px; background: var(--cream-alt); border-radius: var(--radius-sm); font-size: 0.84rem; color: var(--brown-warm);">
      <strong>Akun Demo Admin:</strong><br>
      Username: <code>admin</code> &bull; Password: <code>admin123</code>
    </div>

    <div style="margin-top: 20px; text-align: center; font-size: 0.9rem; display: flex; flex-direction: column; gap: 8px;">
      <span>Belum punya akun admin? <a href="register.php" style="color: var(--orange-primary); font-weight: 700;">Daftar Admin</a></span>
      <a href="../index.php" style="color: var(--brown-muted);">&larr; Kembali ke Beranda Website</a>
    </div>
  </div>
</div>

</body>
</html>
