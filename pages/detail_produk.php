<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$basePrefix = '../';
$activePage = 'produk';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'Produk tidak ditemukan.');
    header('Location: produk.php');
    exit;
}

$stmt = $pdo->prepare('
    SELECT p.*, k.nama_kategori
    FROM produk p
    INNER JOIN kategori k ON k.id = p.kategori_id
    WHERE p.id = :id
    LIMIT 1
');
$stmt->execute(['id' => $id]);
$produk = $stmt->fetch();

if (!$produk) {
    set_flash('error', 'Data produk tidak tersedia.');
    header('Location: produk.php');
    exit;
}

$pageTitle = $produk['nama_produk'] . ' — UBI CILEMBU';

$relatedStmt = $pdo->prepare('
    SELECT p.*, k.nama_kategori
    FROM produk p
    INNER JOIN kategori k ON k.id = p.kategori_id
    WHERE p.kategori_id = :kategori_id AND p.id != :id
    ORDER BY p.id DESC
    LIMIT 3
');
$relatedStmt->execute([
    'kategori_id' => $produk['kategori_id'],
    'id'          => $produk['id'],
]);
$relatedProducts = $relatedStmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="../index.php">Beranda</a> /
      <a href="produk.php">Produk</a> /
      <span><?= e($produk['nama_produk']) ?></span>
    </div>
    <h1>Detail Produk</h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="detail-grid">
      <div class="detail-image-box">
        <img src="<?= e(product_image_src($produk['gambar'], '../')) ?>" alt="<?= e($produk['nama_produk']) ?>">
      </div>

      <div class="detail-info-card">
        <span class="badge badge-orange"><?= e($produk['nama_kategori']) ?></span>
        <h2 style="font-family: var(--font-display); font-size: 1.85rem; margin-top: 12px; color: var(--brown-deep);">
          <?= e($produk['nama_produk']) ?>
        </h2>

        <div class="detail-price"><?= format_rupiah($produk['harga']) ?></div>

        <div style="margin-bottom: 18px;">
          <?php if ((int) $produk['stok'] > 0): ?>
            <span class="badge badge-selesai">Tersedia: <?= (int) $produk['stok'] ?> unit</span>
          <?php else: ?>
            <span class="badge badge-habis">Stok Habis</span>
          <?php endif; ?>
        </div>

        <p style="color: var(--brown-muted); margin-bottom: 24px; line-height: 1.75;">
          <?= nl2br(e($produk['deskripsi'])) ?>
        </p>

        <?php if ((int) $produk['stok'] > 0): ?>
          <form method="GET" action="pemesanan.php" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: end;">
            <input type="hidden" name="produk_id" value="<?= (int) $produk['id'] ?>">
            <div style="width: 120px;">
              <label for="qty" class="form-label">Jumlah</label>
              <input type="number" id="qty" name="qty" class="form-control" value="1" min="1" max="<?= (int) $produk['stok'] ?>" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Pesan Sekarang</button>
            <a href="produk.php" class="btn btn-outline-brown">Kembali ke Katalog</a>
          </form>
        <?php else: ?>
          <div class="alert alert-error">
            <span>Maaf, stok produk ini sedang habis. Silakan pilih produk unggulan lainnya.</span>
          </div>
          <a href="produk.php" class="btn btn-secondary">Kembali ke Katalog</a>
        <?php endif; ?>
      </div>
    </div>

    <?php if (!empty($relatedProducts)): ?>
      <div style="margin-top: 64px;">
        <h2 class="section-title" style="font-size: 1.65rem; margin-bottom: 24px;">Produk Terkait Lainnya</h2>
        <div class="product-grid">
          <?php foreach ($relatedProducts as $rel): ?>
            <article class="product-card">
              <div class="product-thumb">
                <img src="<?= e(product_image_src($rel['gambar'], '../')) ?>" alt="<?= e($rel['nama_produk']) ?>">
                <span class="product-cat-pill"><?= e($rel['nama_kategori']) ?></span>
              </div>
              <div class="product-body">
                <h3 class="product-title"><?= e($rel['nama_produk']) ?></h3>
                <p class="product-desc"><?= e($rel['deskripsi']) ?></p>
                <div class="product-meta">
                  <span class="product-price"><?= format_rupiah($rel['harga']) ?></span>
                  <span class="product-stock">Stok: <?= (int) $rel['stok'] ?></span>
                </div>
                <div class="product-actions">
                  <a href="detail_produk.php?id=<?= (int) $rel['id'] ?>" class="btn btn-outline btn-sm">Detail</a>
                  <a href="pemesanan.php?produk_id=<?= (int) $rel['id'] ?>" class="btn btn-primary btn-sm">Pesan</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
