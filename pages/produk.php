<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$basePrefix = '../';
$pageTitle  = 'Katalog Produk — UBI CILEMBU';
$activePage = 'produk';

$keyword    = trim((string) ($_GET['cari'] ?? ''));
$kategoriId = (int) ($_GET['kategori'] ?? 0);
$sort       = (string) ($_GET['urut'] ?? 'terbaru');

$kategoriList = $pdo->query('SELECT id, nama_kategori FROM kategori ORDER BY id ASC')->fetchAll();

$where  = [];
$params = [];

if ($keyword !== '') {
    $where[] = '(p.nama_produk LIKE :keyword1 OR p.deskripsi LIKE :keyword2)';
    $params['keyword1'] = '%' . $keyword . '%';
    $params['keyword2'] = '%' . $keyword . '%';
}

if ($kategoriId > 0) {
    $where[] = 'p.kategori_id = :kategori_id';
    $params['kategori_id'] = $kategoriId;
}

$orderBy = match ($sort) {
    'harga_asc'  => 'p.harga ASC',
    'harga_desc' => 'p.harga DESC',
    default      => 'p.created_at DESC, p.id DESC',
};

$sql = 'SELECT p.*, k.nama_kategori
        FROM produk p
        INNER JOIN kategori k ON k.id = p.kategori_id';

if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY ' . $orderBy;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produkList = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="../index.php">Beranda</a> / <span>Katalog Produk</span>
    </div>
    <h1>Katalog Produk Ubi Cilembu</h1>
    <p>Temukan aneka produk Ubi Cilembu asli Sumedang mulai dari ubi mentah, ubi panggang madu, hingga keripik dan kue olahan.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <form method="GET" action="" class="filter-bar">
      <div>
        <input type="text" name="cari" class="form-control" value="<?= e($keyword) ?>" placeholder="Cari nama produk (mis. panggang, keripik, stik)...">
      </div>

      <div>
        <select name="kategori" class="form-control">
          <option value="0">Semua Kategori</option>
          <?php foreach ($kategoriList as $kat): ?>
            <option value="<?= (int) $kat['id'] ?>" <?= $kategoriId === (int) $kat['id'] ? 'selected' : '' ?>>
              <?= e($kat['nama_kategori']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <select name="urut" class="form-control">
          <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
          <option value="harga_asc" <?= $sort === 'harga_asc' ? 'selected' : '' ?>>Harga: Termurah</option>
          <option value="harga_desc" <?= $sort === 'harga_desc' ? 'selected' : '' ?>>Harga: Termahal</option>
        </select>
      </div>

      <div style="display: flex; gap: 8px;">
        <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
        <?php if ($keyword !== '' || $kategoriId > 0 || $sort !== 'terbaru'): ?>
          <a href="produk.php" class="btn btn-outline-brown btn-sm">Reset</a>
        <?php endif; ?>
      </div>
    </form>

    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
      <p style="color: var(--brown-muted); font-size: 0.94rem;">
        Menampilkan <strong><?= count($produkList) ?></strong> produk
        <?php if ($keyword !== ''): ?>
          untuk pencarian "<strong><?= e($keyword) ?></strong>"
        <?php endif; ?>
      </p>
    </div>

    <?php if (empty($produkList)): ?>
      <div class="card-box" style="text-align: center; padding: 48px 24px;">
        <h3 style="margin-bottom: 8px;">Produk Tidak Ditemukan</h3>
        <p style="color: var(--brown-muted); margin-bottom: 20px;">Maaf, tidak ada produk yang cocok dengan kata kunci atau filter yang Anda pilih.</p>
        <a href="produk.php" class="btn btn-primary">Lihat Semua Produk</a>
      </div>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($produkList as $prod): ?>
          <article class="product-card">
            <div class="product-thumb">
              <img src="<?= e(product_image_src($prod['gambar'], '../')) ?>" alt="<?= e($prod['nama_produk']) ?>">
              <span class="product-cat-pill"><?= e($prod['nama_kategori']) ?></span>
            </div>
            <div class="product-body">
              <h3 class="product-title"><?= e($prod['nama_produk']) ?></h3>
              <p class="product-desc"><?= e($prod['deskripsi']) ?></p>

              <div class="product-meta">
                <span class="product-price"><?= format_rupiah($prod['harga']) ?></span>
                <?php if ((int) $prod['stok'] > 0): ?>
                  <span class="product-stock">Stok: <?= (int) $prod['stok'] ?></span>
                <?php else: ?>
                  <span class="product-stock out">Stok Habis</span>
                <?php endif; ?>
              </div>

              <div class="product-actions">
                <a href="detail_produk.php?id=<?= (int) $prod['id'] ?>" class="btn btn-outline btn-sm">Detail</a>
                <?php if ((int) $prod['stok'] > 0): ?>
                  <a href="pemesanan.php?produk_id=<?= (int) $prod['id'] ?>" class="btn btn-primary btn-sm">Pesan</a>
                <?php else: ?>
                  <button type="button" class="btn btn-outline-brown btn-sm" disabled style="opacity: 0.5; cursor: not-allowed;">Habis</button>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
