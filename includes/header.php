<?php
$basePrefix  = $basePrefix ?? '';
$pageTitle   = $pageTitle ?? 'UBI CILEMBU — Manis Alami, Lezatnya Khas Cilembu';
$activePage  = $activePage ?? 'beranda';
$flash       = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="UMKM Ubi Cilembu khas Sumedang. Pusat oleh-oleh dan produk olahan Ubi Cilembu panggang madu, ubi mentah, keripik ubi, dan stik ubi berkualitas.">
  <link rel="stylesheet" href="<?= e($basePrefix) ?>assets/css/style.css">
</head>
<body>

<header class="navbar">
  <div class="container navbar-inner">
    <a href="<?= e($basePrefix) ?>index.php" class="brand-logo">
      <span class="brand-icon">🍠</span>
      <span class="brand-text">
        <span class="brand-title">UBI CILEMBU</span>
        <span class="brand-subtitle">Manis Alami Khas Sumedang</span>
      </span>
    </a>

    <nav aria-label="Navigasi Utama">
      <ul class="nav-links">
        <li><a href="<?= e($basePrefix) ?>index.php" class="<?= $activePage === 'beranda' ? 'active' : '' ?>">Beranda</a></li>
        <li><a href="<?= e($basePrefix) ?>pages/tentang.php" class="<?= $activePage === 'tentang' ? 'active' : '' ?>">Tentang Kami</a></li>
        <li><a href="<?= e($basePrefix) ?>pages/produk.php" class="<?= $activePage === 'produk' ? 'active' : '' ?>">Produk</a></li>
        <li><a href="<?= e($basePrefix) ?>index.php#cara-pemesanan" class="<?= $activePage === 'pemesanan' ? 'active' : '' ?>">Cara Pemesanan</a></li>
        <li><a href="<?= e($basePrefix) ?>pages/kontak.php" class="<?= $activePage === 'kontak' ? 'active' : '' ?>">Kontak</a></li>
      </ul>
    </nav>

    <div class="nav-actions">
      <a href="<?= e($basePrefix) ?>pages/pemesanan.php" class="btn btn-primary btn-sm">Pesan Sekarang</a>
      <?php if (is_user_logged_in()): ?>
        <a href="<?= e($basePrefix) ?>pages/riwayat_pesanan.php" class="btn btn-outline btn-sm">
          👤 <?= e(explode(' ', trim((string) ($_SESSION['user_nama'] ?? 'Akun')))[0]) ?>
        </a>
        <a href="<?= e($basePrefix) ?>auth/user_logout.php" class="btn btn-outline-brown btn-sm">Logout</a>
      <?php elseif (is_admin_logged_in()): ?>
        <a href="<?= e($basePrefix) ?>admin/dashboard.php" class="btn btn-secondary btn-sm">Dashboard Admin</a>
        <a href="<?= e($basePrefix) ?>auth/logout.php" class="btn btn-outline-brown btn-sm">Logout</a>
      <?php else: ?>
        <a href="<?= e($basePrefix) ?>auth/user_login.php" class="btn btn-outline btn-sm">Login User</a>
        <a href="<?= e($basePrefix) ?>auth/login.php" class="btn btn-outline-brown btn-sm">Login Admin</a>
      <?php endif; ?>
    </div>

    <button type="button" class="nav-toggle" aria-label="Buka Menu">☰</button>
  </div>
</header>

<?php if ($flash): ?>
  <div class="container" style="margin-top: 18px;">
    <div class="alert alert-<?= e($flash['type']) ?>">
      <span><?= e($flash['message']) ?></span>
    </div>
  </div>
<?php endif; ?>
