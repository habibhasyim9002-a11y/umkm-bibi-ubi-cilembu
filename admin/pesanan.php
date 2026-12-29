<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$adminPageTitle = 'Kelola Pesanan';
$adminActive    = 'pesanan';

$allowedStatus = ['Pending', 'Diproses', 'Selesai'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        header('Location: pesanan.php');
        exit;
    }

    $action    = (string) ($_POST['action'] ?? '');
    $pesananId = (int) ($_POST['id'] ?? 0);

    if ($action === 'update_status' && $pesananId > 0) {
        $newStatus = (string) ($_POST['status'] ?? '');
        if (in_array($newStatus, $allowedStatus, true)) {
            $upd = $pdo->prepare('UPDATE pesanan SET status = :status WHERE id = :id');
            $upd->execute(['status' => $newStatus, 'id' => $pesananId]);
            set_flash('success', 'Status pesanan #UBI-' . str_pad((string) $pesananId, 4, '0', STR_PAD_LEFT) . ' diubah menjadi ' . $newStatus . '.');
        }
        header('Location: pesanan.php');
        exit;
    }

    if ($action === 'delete' && $pesananId > 0) {
        $del = $pdo->prepare('DELETE FROM pesanan WHERE id = :id');
        $del->execute(['id' => $pesananId]);
        set_flash('success', 'Pesanan berhasil dihapus.');
        header('Location: pesanan.php');
        exit;
    }
}

$filterStatus = (string) ($_GET['status'] ?? '');
$keyword      = trim((string) ($_GET['cari'] ?? ''));

$where  = [];
$params = [];

if (in_array($filterStatus, $allowedStatus, true)) {
    $where[] = 'ps.status = :status';
    $params['status'] = $filterStatus;
}

if ($keyword !== '') {
    $where[] = '(pl.nama LIKE :kw1 OR pl.whatsapp LIKE :kw2)';
    $params['kw1'] = '%' . $keyword . '%';
    $params['kw2'] = '%' . $keyword . '%';
}

$sql = '
    SELECT ps.*, pl.nama AS nama_pelanggan, pl.whatsapp,
           COALESCE(SUM(dp.jumlah), 0) AS total_item
    FROM pesanan ps
    INNER JOIN pelanggan pl ON pl.id = ps.pelanggan_id
    LEFT JOIN detail_pesanan dp ON dp.pesanan_id = ps.id
';
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' GROUP BY ps.id ORDER BY ps.tanggal_pesanan DESC, ps.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pesananList = $stmt->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-panel">
  <div class="admin-panel-header">
    <h2>Daftar Pesanan Pelanggan</h2>
    <span class="badge badge-orange"><?= count($pesananList) ?> Pesanan</span>
  </div>

  <form method="GET" action="" class="filter-bar" style="box-shadow: none; background: var(--cream-bg); grid-template-columns: 1.5fr 1fr auto;">
    <div>
      <input type="text" name="cari" class="form-control" value="<?= e($keyword) ?>" placeholder="Cari nama pelanggan atau nomor WhatsApp...">
    </div>
    <div>
      <select name="status" class="form-control">
        <option value="">Semua Status</option>
        <?php foreach ($allowedStatus as $st): ?>
          <option value="<?= e($st) ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= e($st) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display: flex; gap: 8px;">
      <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
      <?php if ($filterStatus !== '' || $keyword !== ''): ?>
        <a href="pesanan.php" class="btn btn-outline-brown btn-sm">Reset</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if (empty($pesananList)): ?>
    <p style="color: var(--brown-muted);">Tidak ada pesanan yang sesuai filter.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>No. Pesanan</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Jumlah Item</th>
            <th>Total Pembayaran</th>
            <th>Status</th>
            <th>Ubah Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pesananList as $ord): ?>
            <tr>
              <td><strong>#UBI-<?= str_pad((string) $ord['id'], 4, '0', STR_PAD_LEFT) ?></strong></td>
              <td><?= e(format_tanggal($ord['tanggal_pesanan'])) ?></td>
              <td>
                <strong><?= e($ord['nama_pelanggan']) ?></strong><br>
                <small style="color: var(--brown-muted);"><?= e($ord['whatsapp']) ?></small>
              </td>
              <td><?= (int) $ord['total_item'] ?> pcs</td>
              <td><strong><?= format_rupiah($ord['total_harga']) ?></strong></td>
              <td>
                <span class="badge <?= e(status_badge_class($ord['status'])) ?>">
                  <?= e($ord['status']) ?>
                </span>
              </td>
              <td>
                <form method="POST" action="" style="display: flex; gap: 6px; align-items: center;">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="update_status">
                  <input type="hidden" name="id" value="<?= (int) $ord['id'] ?>">
                  <select name="status" class="form-control" style="padding: 6px 10px; font-size: 0.84rem; min-width: 115px;">
                    <?php foreach ($allowedStatus as $st): ?>
                      <option value="<?= e($st) ?>" <?= $ord['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </form>
              </td>
              <td>
                <div class="action-group">
                  <a href="detail_pesanan.php?id=<?= (int) $ord['id'] ?>" class="btn btn-outline btn-sm">Detail</a>
                  <form method="POST" action="" data-confirm-submit="Yakin ingin menghapus pesanan #UBI-<?= str_pad((string) $ord['id'], 4, '0', STR_PAD_LEFT) ?>?">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $ord['id'] ?>">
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
