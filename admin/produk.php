<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$adminPageTitle = 'Kelola Produk';
$adminActive    = 'produk';

$keyword    = trim((string) ($_GET['cari'] ?? ''));
$kategoriId = (int) ($_GET['kategori'] ?? 0);
$sort       = (string) ($_GET['urut'] ?? 'terbaru');

$kategoriList = $pdo->query('SELECT id, nama_kategori FROM kategori ORDER BY id ASC')->fetchAll();

$where  = [];
$params = [];

if ($keyword !== '') {
    $where[] = 'p.nama_produk LIKE :keyword';
    $params['keyword'] = '%' . $keyword . '%';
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

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-panel">
  <div class="admin-panel-header">
    <h2>Daftar Produk UMKM</h2>
    <a href="tambah_produk.php" class="btn btn-primary btn-sm">+ Tambah Produk</a>
  </div>

  <form method="GET" action="" class="filter-bar" style="box-shadow: none; background: var(--cream-bg); margin-bottom: 22px;">
    <div>
      <input type="text" name="cari" class="form-control" value="<?= e($keyword) ?>" placeholder="Cari nama produk...">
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
        <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
        <option value="harga_asc" <?= $sort === 'harga_asc' ? 'selected' : '' ?>>Harga Termurah</option>
        <option value="harga_desc" <?= $sort === 'harga_desc' ? 'selected' : '' ?>>Harga Termahal</option>
      </select>
    </div>
    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
      <?php if ($keyword !== '' || $kategoriId > 0 || $sort !== 'terbaru'): ?>
        <a href="produk.php" class="btn btn-outline-brown btn-sm">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if (empty($produkList)): ?>
    <p style="color: var(--brown-muted);">Tidak ada data produk yang ditemukan.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($produkList as $idx => $prod): ?>
            <tr>
              <td><?= $idx + 1 ?></td>
              <td>
                <img src="<?= e(product_image_src($prod['gambar'], '../')) ?>" alt="<?= e($prod['nama_produk']) ?>" class="table-thumb">
              </td>
              <td>
                <strong><?= e($prod['nama_produk']) ?></strong>
                <div style="font-size: 0.8rem; color: var(--brown-muted); max-width: 280px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                  <?= e($prod['deskripsi']) ?>
                </div>
              </td>
              <td><span class="badge badge-orange"><?= e($prod['nama_kategori']) ?></span></td>
              <td><strong><?= format_rupiah($prod['harga']) ?></strong></td>
              <td>
                <?php if ((int) $prod['stok'] > 0): ?>
                  <span class="badge badge-selesai"><?= (int) $prod['stok'] ?></span>
                <?php else: ?>
                  <span class="badge badge-habis">Habis</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="action-group">
                  <a href="edit_produk.php?id=<?= (int) $prod['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                  <form method="POST" action="hapus_produk.php" data-confirm-submit="Yakin ingin menghapus produk '<?= e($prod['nama_produk']) ?>'?">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $prod['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
