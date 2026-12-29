<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$adminPageTitle = 'Dashboard Admin';
$adminActive    = 'dashboard';

$totalProduk   = (int) $pdo->query('SELECT COUNT(*) FROM produk')->fetchColumn();
$totalKategori = (int) $pdo->query('SELECT COUNT(*) FROM kategori')->fetchColumn();
$totalPesanan  = (int) $pdo->query('SELECT COUNT(*) FROM pesanan')->fetchColumn();
$pesananPending  = (int) $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status = 'Pending'")->fetchColumn();
$pesananDiproses = (int) $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status = 'Diproses'")->fetchColumn();
$pesananSelesai  = (int) $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status = 'Selesai'")->fetchColumn();

$recentOrders = $pdo->query('
    SELECT ps.*, pl.nama AS nama_pelanggan, pl.whatsapp
    FROM pesanan ps
    INNER JOIN pelanggan pl ON pl.id = ps.pelanggan_id
    ORDER BY ps.tanggal_pesanan DESC, ps.id DESC
    LIMIT 6
')->fetchAll();

$lowStockProducts = $pdo->query('
    SELECT p.*, k.nama_kategori
    FROM produk p
    INNER JOIN kategori k ON k.id = p.kategori_id
    ORDER BY p.stok ASC, p.id ASC
    LIMIT 5
')->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="stats-grid">
  <div class="stat-card">
    <div>
      <div class="stat-label">Total Produk</div>
      <div class="stat-value"><?= $totalProduk ?></div>
    </div>
    <div class="stat-icon">🍠</div>
  </div>

  <div class="stat-card">
    <div>
      <div class="stat-label">Total Kategori</div>
      <div class="stat-value"><?= $totalKategori ?></div>
    </div>
    <div class="stat-icon">🏷️</div>
  </div>

  <div class="stat-card">
    <div>
      <div class="stat-label">Total Pesanan</div>
      <div class="stat-value"><?= $totalPesanan ?></div>
    </div>
    <div class="stat-icon">🧾</div>
  </div>

  <div class="stat-card">
    <div>
      <div class="stat-label">Pesanan Pending</div>
      <div class="stat-value" style="color: #B45309;"><?= $pesananPending ?></div>
    </div>
    <div class="stat-icon" style="background: var(--warning-bg); color: var(--warning-text);">⏳</div>
  </div>

  <div class="stat-card">
    <div>
      <div class="stat-label">Pesanan Diproses</div>
      <div class="stat-value" style="color: #0369A1;"><?= $pesananDiproses ?></div>
    </div>
    <div class="stat-icon" style="background: var(--info-bg); color: var(--info-text);">🚚</div>
  </div>

  <div class="stat-card">
    <div>
      <div class="stat-label">Pesanan Selesai</div>
      <div class="stat-value" style="color: #15803D;"><?= $pesananSelesai ?></div>
    </div>
    <div class="stat-icon" style="background: var(--success-bg); color: var(--success-text);">✅</div>
  </div>
</div>

<div class="admin-panel">
  <div class="admin-panel-header">
    <h2>Pesanan Terbaru</h2>
    <a href="pesanan.php" class="btn btn-outline btn-sm">Lihat Semua Pesanan</a>
  </div>

  <?php if (empty($recentOrders)): ?>
    <p style="color: var(--brown-muted);">Belum ada pesanan masuk.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>No. Pesanan</th>
            <th>Pelanggan</th>
            <th>WhatsApp</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentOrders as $ord): ?>
            <tr>
              <td><strong>#UBI-<?= str_pad((string) $ord['id'], 4, '0', STR_PAD_LEFT) ?></strong></td>
              <td><?= e($ord['nama_pelanggan']) ?></td>
              <td><?= e($ord['whatsapp']) ?></td>
              <td><?= e(format_tanggal($ord['tanggal_pesanan'])) ?></td>
              <td><strong><?= format_rupiah($ord['total_harga']) ?></strong></td>
              <td>
                <span class="badge <?= e(status_badge_class($ord['status'])) ?>">
                  <?= e($ord['status']) ?>
                </span>
              </td>
              <td>
                <a href="detail_pesanan.php?id=<?= (int) $ord['id'] ?>" class="btn btn-primary btn-sm">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<div class="admin-panel">
  <div class="admin-panel-header">
    <h2>Pemantauan Stok Produk</h2>
    <a href="tambah_produk.php" class="btn btn-primary btn-sm">+ Tambah Produk</a>
  </div>

  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lowStockProducts as $prod): ?>
          <tr>
            <td><strong><?= e($prod['nama_produk']) ?></strong></td>
            <td><?= e($prod['nama_kategori']) ?></td>
            <td><?= format_rupiah($prod['harga']) ?></td>
            <td>
              <?php if ((int) $prod['stok'] <= 5): ?>
                <span class="badge badge-habis"><?= (int) $prod['stok'] ?> unit</span>
              <?php else: ?>
                <span class="badge badge-selesai"><?= (int) $prod['stok'] ?> unit</span>
              <?php endif; ?>
            </td>
            <td>
              <a href="edit_produk.php?id=<?= (int) $prod['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
