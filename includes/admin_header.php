<?php
$adminPageTitle = $adminPageTitle ?? 'Dashboard Admin';
$adminActive    = $adminActive ?? 'dashboard';
$flash          = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminPageTitle) ?> — Admin UBI CILEMBU</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">

<div class="sidebar-backdrop"></div>

<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="admin-sidebar-brand">
      <span class="brand-icon">🍠</span>
      <div class="brand-text">
        <span class="brand-title">UBI CILEMBU</span>
        <span class="brand-subtitle" style="color: var(--orange-bright);">Panel Admin UMKM</span>
      </div>
    </div>

    <ul class="admin-nav">
      <li>
        <a href="dashboard.php" class="<?= $adminActive === 'dashboard' ? 'active' : '' ?>">
          <span>📊</span> Dashboard
        </a>
      </li>
      <li>
        <a href="produk.php" class="<?= $adminActive === 'produk' ? 'active' : '' ?>">
          <span>🍠</span> Kelola Produk
        </a>
      </li>
      <li>
        <a href="kategori.php" class="<?= $adminActive === 'kategori' ? 'active' : '' ?>">
          <span>🏷️</span> Kelola Kategori
        </a>
      </li>
      <li>
        <a href="pesanan.php" class="<?= $adminActive === 'pesanan' ? 'active' : '' ?>">
          <span>🧾</span> Kelola Pesanan
        </a>
      </li>
      <li>
        <a href="kelola_admin.php" class="<?= $adminActive === 'admin' ? 'active' : '' ?>">
          <span>👤</span> Kelola Admin
        </a>
      </li>
    </ul>

    <div class="admin-sidebar-footer">
      <a href="../index.php" class="btn btn-outline btn-sm" style="border-color: rgba(255,255,255,0.28); color: #FFFBF5;">
        🌐 Lihat Website
      </a>
      <a href="../auth/logout.php" class="btn btn-danger btn-sm" data-confirm="Yakin ingin logout dari panel admin?">
        🚪 Logout
      </a>
    </div>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <div class="admin-topbar-title">
        <button type="button" class="sidebar-toggle" aria-label="Buka Sidebar">☰</button>
        <h1><?= e($adminPageTitle) ?></h1>
      </div>

      <div class="admin-user-pill">
        <span>👤</span>
        <span><?= e($_SESSION['admin_nama'] ?? 'Admin') ?></span>
      </div>
    </header>

    <main class="admin-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>">
          <span><?= e($flash['message']) ?></span>
        </div>
      <?php endif; ?>
