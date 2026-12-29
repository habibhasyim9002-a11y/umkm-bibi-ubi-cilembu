<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$adminPageTitle = 'Detail Pesanan';
$adminActive    = 'pesanan';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'ID pesanan tidak valid.');
    header('Location: pesanan.php');
    exit;
}

$allowedStatus = ['Pending', 'Diproses', 'Selesai'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
    } else {
        $newStatus = (string) ($_POST['status'] ?? '');
        if (in_array($newStatus, $allowedStatus, true)) {
            $upd = $pdo->prepare('UPDATE pesanan SET status = :status WHERE id = :id');
            $upd->execute(['status' => $newStatus, 'id' => $id]);
            set_flash('success', 'Status pesanan berhasil diperbarui menjadi ' . $newStatus . '.');
        }
    }
    header('Location: detail_pesanan.php?id=' . $id);
    exit;
}

$stmt = $pdo->prepare('
    SELECT ps.*, pl.nama AS nama_pelanggan, pl.whatsapp, pl.alamat
    FROM pesanan ps
    INNER JOIN pelanggan pl ON pl.id = ps.pelanggan_id
    WHERE ps.id = :id
    LIMIT 1
');
$stmt->execute(['id' => $id]);
$pesanan = $stmt->fetch();

if (!$pesanan) {
    set_flash('error', 'Data pesanan tidak ditemukan.');
    header('Location: pesanan.php');
    exit;
}

$detailStmt = $pdo->prepare('
    SELECT dp.*, p.nama_produk, p.gambar
    FROM detail_pesanan dp
    INNER JOIN produk p ON p.id = dp.produk_id
    WHERE dp.pesanan_id = :id
');
$detailStmt->execute(['id' => $id]);
$items = $detailStmt->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-panel">
  <div class="admin-panel-header">
    <div>
      <h2>Detail Pesanan #UBI-<?= str_pad((string) $pesanan['id'], 4, '0', STR_PAD_LEFT) ?></h2>
      <small style="color: var(--brown-muted);">Dipesan pada <?= e(format_tanggal($pesanan['tanggal_pesanan'])) ?></small>
    </div>
    <div class="action-group">
      <span class="badge <?= e(status_badge_class($pesanan['status'])) ?>"><?= e($pesanan['status']) ?></span>
      <a href="pesanan.php" class="btn btn-outline-brown btn-sm">&larr; Kembali ke Pesanan</a>
    </div>
  </div>

  <div class="detail-meta-grid">
    <div style="background: var(--cream-bg); border: 1px solid var(--border-warm); border-radius: var(--radius-sm); padding: 18px;">
      <h3 style="font-size: 1rem; margin-bottom: 12px;">Informasi Pelanggan</h3>
      <p style="margin-bottom: 6px;"><strong>Nama:</strong> <?= e($pesanan['nama_pelanggan']) ?></p>
      <p style="margin-bottom: 6px;"><strong>WhatsApp:</strong> <?= e($pesanan['whatsapp']) ?></p>
      <p style="margin-bottom: 6px;"><strong>Alamat:</strong> <?= e($pesanan['alamat']) ?></p>
      <p><strong>Catatan:</strong> <?= e($pesanan['catatan'] ?: '-') ?></p>
    </div>

    <div style="background: var(--cream-bg); border: 1px solid var(--border-warm); border-radius: var(--radius-sm); padding: 18px;">
      <h3 style="font-size: 1rem; margin-bottom: 12px;">Ubah Status Pesanan</h3>
      <form method="POST" action="" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <select name="status" class="form-control" style="max-width: 220px;">
          <?php foreach ($allowedStatus as $st): ?>
            <option value="<?= e($st) ?>" <?= $pesanan['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Perbarui Status</button>
      </form>
      <div style="margin-top: 16px;">
        <small style="color: var(--brown-muted);">Total Pembayaran:</small>
        <div style="font-size: 1.5rem; font-weight: 700; color: var(--orange-primary);">
          <?= format_rupiah($pesanan['total_harga']) ?>
        </div>
      </div>
    </div>
  </div>

  <h3 style="font-size: 1.05rem; margin-bottom: 12px;">Daftar Produk yang Dipesan</h3>
  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Harga Satuan</th>
          <th>Jumlah</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td>
              <div style="display: flex; align-items: center; gap: 12px;">
                <img src="<?= e(product_image_src($it['gambar'], '../')) ?>" alt="<?= e($it['nama_produk']) ?>" class="table-thumb">
                <strong><?= e($it['nama_produk']) ?></strong>
              </div>
            </td>
            <td><?= format_rupiah($it['harga']) ?></td>
            <td><?= (int) $it['jumlah'] ?> pcs</td>
            <td><strong><?= format_rupiah($it['subtotal']) ?></strong></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" style="text-align: right;">Total Pembayaran</th>
          <th style="color: var(--orange-primary); font-size: 1.1rem;"><?= format_rupiah($pesanan['total_harga']) ?></th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
