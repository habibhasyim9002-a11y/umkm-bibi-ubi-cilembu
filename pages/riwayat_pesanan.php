<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_user_login('../auth/user_login.php?redirect=' . rawurlencode('../pages/riwayat_pesanan.php'));

$basePrefix = '../';
$pageTitle  = 'Pesanan Saya — UBI CILEMBU';
$activePage = 'riwayat';

$user = current_user($pdo);
if ($user === null) {
    header('Location: ../auth/user_login.php');
    exit;
}

$profileErrors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_profile') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $profileErrors[] = 'Sesi formulir tidak valid.';
    } else {
        $nama     = trim((string) ($_POST['nama'] ?? ''));
        $whatsapp = trim((string) ($_POST['whatsapp'] ?? ''));
        $alamat   = trim((string) ($_POST['alamat'] ?? ''));

        if ($nama === '' || mb_strlen($nama) < 3) {
            $profileErrors[] = 'Nama lengkap minimal 3 karakter.';
        }
        if ($whatsapp === '' || !preg_match('/^[0-9+\-\s]{8,20}$/', $whatsapp)) {
            $profileErrors[] = 'Nomor WhatsApp tidak valid.';
        }
        if ($alamat === '' || mb_strlen($alamat) < 10) {
            $profileErrors[] = 'Alamat pengiriman minimal 10 karakter.';
        }

        if (empty($profileErrors)) {
            $upd = $pdo->prepare('UPDATE pelanggan SET nama = :nama, whatsapp = :whatsapp, alamat = :alamat WHERE id = :id');
            $upd->execute([
                'nama'     => $nama,
                'whatsapp' => $whatsapp,
                'alamat'   => $alamat,
                'id'       => (int) $user['id'],
            ]);
            $_SESSION['user_nama'] = $nama;
            set_flash('success', 'Profil pengiriman berhasil diperbarui.');
            header('Location: riwayat_pesanan.php');
            exit;
        }
    }
}

$ordersStmt = $pdo->prepare('
    SELECT ps.*
    FROM pesanan ps
    WHERE ps.pelanggan_id = :pelanggan_id
    ORDER BY ps.tanggal_pesanan DESC, ps.id DESC
');
$ordersStmt->execute(['pelanggan_id' => (int) $user['id']]);
$orders = $ordersStmt->fetchAll();

$itemsByOrder = [];
if (!empty($orders)) {
    $orderIds = array_map(static fn(array $o): int => (int) $o['id'], $orders);
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $detailStmt = $pdo->prepare("
        SELECT dp.*, p.nama_produk
        FROM detail_pesanan dp
        INNER JOIN produk p ON p.id = dp.produk_id
        WHERE dp.pesanan_id IN ($placeholders)
    ");
    $detailStmt->execute($orderIds);
    foreach ($detailStmt->fetchAll() as $row) {
        $itemsByOrder[(int) $row['pesanan_id']][] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="../index.php">Beranda</a> / <span>Pesanan Saya</span>
    </div>
    <h1>Profil &amp; Riwayat Pesanan</h1>
    <p>Kelola data pengiriman Anda agar otomatis terisi saat memesan dan pantau status pesanan Anda.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="order-grid">
      <div>
        <div class="card-box">
          <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px;">
            <h2 style="font-family: var(--font-display); font-size: 1.35rem;">Riwayat Pesanan Anda</h2>
            <a href="pemesanan.php" class="btn btn-primary btn-sm">+ Pesan Lagi</a>
          </div>

          <?php if (empty($orders)): ?>
            <p style="color: var(--brown-muted);">Anda belum memiliki pesanan. Yuk mulai pesan oleh-oleh Ubi Cilembu!</p>
          <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <?php foreach ($orders as $ord): ?>
                <?php $oid = (int) $ord['id']; ?>
                <div style="border: 1px solid var(--border-warm); border-radius: var(--radius-sm); padding: 18px; background: var(--cream-bg);">
                  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                    <div>
                      <strong>#UBI-<?= str_pad((string) $oid, 4, '0', STR_PAD_LEFT) ?></strong>
                      <span style="font-size: 0.85rem; color: var(--brown-muted); margin-left: 8px;"><?= e(format_tanggal($ord['tanggal_pesanan'])) ?></span>
                    </div>
                    <span class="badge <?= e(status_badge_class($ord['status'])) ?>"><?= e($ord['status']) ?></span>
                  </div>

                  <?php if (!empty($itemsByOrder[$oid])): ?>
                    <ul style="list-style: none; margin: 10px 0; font-size: 0.92rem; color: var(--brown-deep);">
                      <?php foreach ($itemsByOrder[$oid] as $it): ?>
                        <li style="display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px dashed var(--border-warm);">
                          <span><?= e($it['nama_produk']) ?> &times; <?= (int) $it['jumlah'] ?></span>
                          <span><?= format_rupiah($it['subtotal']) ?></span>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>

                  <?php if (!empty($ord['catatan'])): ?>
                    <p style="font-size: 0.84rem; color: var(--brown-muted); margin-top: 8px;">Catatan: <?= e($ord['catatan']) ?></p>
                  <?php endif; ?>

                  <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px;">
                    <span style="font-size: 0.88rem; color: var(--brown-muted);">Total Pembayaran</span>
                    <strong style="font-size: 1.08rem; color: var(--orange-primary);"><?= format_rupiah($ord['total_harga']) ?></strong>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <aside class="card-box">
        <h2 style="font-family: var(--font-display); font-size: 1.3rem; margin-bottom: 6px;">Data Pengiriman Tersimpan</h2>
        <p style="font-size: 0.86rem; color: var(--brown-muted); margin-bottom: 16px;">
          Username: <code>@<?= e($user['username']) ?></code>
        </p>

        <?php if (!empty($profileErrors)): ?>
          <div class="alert alert-error" style="flex-direction: column; align-items: flex-start;">
            <?php foreach ($profileErrors as $err): ?>
              <span>• <?= e($err) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="update_profile">

          <div class="form-group">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= e($user['nama']) ?>" required>
          </div>

          <div class="form-group">
            <label for="whatsapp" class="form-label">Nomor WhatsApp</label>
            <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="<?= e($user['whatsapp']) ?>" required>
          </div>

          <div class="form-group">
            <label for="alamat" class="form-label">Alamat Pengiriman</label>
            <textarea id="alamat" name="alamat" class="form-control" rows="3" required><?= e($user['alamat']) ?></textarea>
          </div>

          <button type="submit" class="btn btn-secondary" style="width: 100%;">Simpan Data Profil</button>
        </form>
      </aside>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
