<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$redirect = safe_redirect_target($_GET['redirect'] ?? ($_POST['redirect'] ?? ''), '../pages/pemesanan.php');

if (is_user_logged_in()) {
    header('Location: ' . $redirect);
    exit;
}

$error    = '';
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
            $stmt = $pdo->prepare('SELECT id, nama, username, password FROM pelanggan WHERE username = :username AND password IS NOT NULL LIMIT 1');
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, (string) $user['password'])) {
                session_regenerate_id(true);
                unset($_SESSION['admin_id'], $_SESSION['admin_nama'], $_SESSION['admin_username']);
                $_SESSION['auth_role']     = 'user';
                $_SESSION['user_id']       = (int) $user['id'];
                $_SESSION['user_nama']     = $user['nama'];
                $_SESSION['user_username'] = $user['username'];

                set_flash('success', 'Selamat datang, ' . $user['nama'] . '! Data pelanggan Anda siap digunakan untuk pemesanan.');
                header('Location: ' . $redirect);
                exit;
            }

            $error = 'Username atau password pelanggan tidak sesuai.';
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
  <title>Login Pelanggan — UBI CILEMBU</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-header">
      <div class="brand-icon">🍠</div>
      <h1>Login Pelanggan</h1>
      <p>Masuk agar data pengiriman terisi otomatis saat memesan &amp; pantau riwayat pesanan Anda.</p>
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
      <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

      <div class="form-group">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" value="<?= e($username) ?>" placeholder="Masukkan username Anda" required autofocus>
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 6px;">Masuk &amp; Lanjutkan</button>
    </form>

    <div style="margin-top: 18px; padding: 12px 14px; background: var(--cream-alt); border-radius: var(--radius-sm); font-size: 0.84rem; color: var(--brown-warm);">
      <strong>Akun Demo Pelanggan:</strong><br>
      Username: <code>rina</code> &bull; Password: <code>user123</code>
    </div>

    <div style="margin-top: 18px; text-align: center; font-size: 0.9rem; display: flex; flex-direction: column; gap: 8px;">
      <span>Belum punya akun pelanggan? <a href="user_register.php?redirect=<?= e(rawurlencode($redirect)) ?>" style="color: var(--orange-primary); font-weight: 700;">Daftar Sekarang</a></span>
      <a href="../index.php" style="color: var(--brown-muted);">&larr; Kembali ke Beranda Website</a>
    </div>
  </div>
</div>

</body>
</html>
