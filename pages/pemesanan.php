<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$basePrefix = '../';
$pageTitle  = 'Pemesanan Produk — UBI CILEMBU';
$activePage = 'pemesanan';

$produkStmt = $pdo->query('
    SELECT p.id, p.nama_produk, p.harga, p.stok, k.nama_kategori
    FROM produk p
    INNER JOIN kategori k ON k.id = p.kategori_id
    WHERE p.stok > 0
    ORDER BY p.nama_produk ASC
');
$availableProducts = $produkStmt->fetchAll();

$preselectedId  = (int) ($_GET['produk_id'] ?? 0);
$preselectedQty = max(1, (int) ($_GET['qty'] ?? 1));

$loggedUser = current_user($pdo);

$errors = [];
$orderSuccess = null;

$nama     = $loggedUser['nama'] ?? '';
$whatsapp = $loggedUser['whatsapp'] ?? '';
$alamat   = $loggedUser['alamat'] ?? '';
$catatan  = '';

$submittedItems = [];
if ($preselectedId > 0) {
    $submittedItems[] = ['produk_id' => $preselectedId, 'jumlah' => $preselectedQty];
} elseif (!empty($availableProducts)) {
    $submittedItems[] = ['produk_id' => (int) $availableProducts[0]['id'], 'jumlah' => 1];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $nama     = trim((string) ($_POST['nama'] ?? ''));
        $whatsapp = trim((string) ($_POST['whatsapp'] ?? ''));
        $alamat   = trim((string) ($_POST['alamat'] ?? ''));
        $catatan  = trim((string) ($_POST['catatan'] ?? ''));

        $rawProductIds = $_POST['produk_id'] ?? [];
        $rawQuantities = $_POST['jumlah'] ?? [];

        $mergedItems = [];
        $submittedItems = [];

        if (is_array($rawProductIds) && is_array($rawQuantities)) {
            $count = count($rawProductIds);
            for ($i = 0; $i < $count; $i++) {
                $pid = (int) ($rawProductIds[$i] ?? 0);
                $qty = (int) ($rawQuantities[$i] ?? 0);
                if ($pid > 0 && $qty > 0) {
                    $submittedItems[] = ['produk_id' => $pid, 'jumlah' => $qty];
                    $mergedItems[$pid] = ($mergedItems[$pid] ?? 0) + $qty;
                }
            }
        }

        if ($nama === '' || mb_strlen($nama) < 3) {
            $errors[] = 'Nama lengkap pelanggan minimal 3 karakter.';
        }
        if ($whatsapp === '' || !preg_match('/^[0-9+\-\s]{8,20}$/', $whatsapp)) {
            $errors[] = 'Nomor WhatsApp tidak valid (contoh: 081234567890).';
        }
        if ($alamat === '' || mb_strlen($alamat) < 10) {
            $errors[] = 'Alamat lengkap pengiriman wajib diisi dengan jelas.';
        }
        if (empty($mergedItems)) {
            $errors[] = 'Pilih minimal 1 produk dan tentukan jumlah pesanan.';
        }

        if (empty($errors)) {
            try {
                $pdo->beginTransaction();

                $totalHarga = 0.0;
                $validatedDetails = [];

                $lockStmt = $pdo->prepare('SELECT id, nama_produk, harga, stok FROM produk WHERE id = :id FOR UPDATE');
                foreach ($mergedItems as $pid => $qty) {
                    $lockStmt->execute(['id' => $pid]);
                    $prod = $lockStmt->fetch();

                    if (!$prod) {
                        throw new RuntimeException('Salah satu produk yang dipilih tidak ditemukan.');
                    }
                    if ((int) $prod['stok'] < $qty) {
                        throw new RuntimeException(
                            'Stok produk "' . $prod['nama_produk'] . '" tidak mencukupi (tersisa ' . (int) $prod['stok'] . ').'
                        );
                    }

                    $harga    = (float) $prod['harga'];
                    $subtotal = $harga * $qty;
                    $totalHarga += $subtotal;

                    $validatedDetails[] = [
                        'produk_id'   => (int) $prod['id'],
                        'nama_produk' => $prod['nama_produk'],
                        'jumlah'      => $qty,
                        'harga'       => $harga,
                        'subtotal'    => $subtotal,
                    ];
                }

                if ($loggedUser !== null) {
                    $pelangganId = (int) $loggedUser['id'];
                    $pelangganUpd = $pdo->prepare('UPDATE pelanggan SET nama = :nama, whatsapp = :whatsapp, alamat = :alamat WHERE id = :id');
                    $pelangganUpd->execute([
                        'nama'     => $nama,
                        'whatsapp' => $whatsapp,
                        'alamat'   => $alamat,
                        'id'       => $pelangganId,
                    ]);
                    $_SESSION['user_nama'] = $nama;
                } else {
                    $pelangganStmt = $pdo->prepare('INSERT INTO pelanggan (nama, whatsapp, alamat) VALUES (:nama, :whatsapp, :alamat)');
                    $pelangganStmt->execute([
                        'nama'     => $nama,
                        'whatsapp' => $whatsapp,
                        'alamat'   => $alamat,
                    ]);
                    $pelangganId = (int) $pdo->lastInsertId();
                }

                $pesananStmt = $pdo->prepare('
                    INSERT INTO pesanan (pelanggan_id, tanggal_pesanan, total_harga, status, catatan)
                    VALUES (:pelanggan_id, NOW(), :total_harga, :status, :catatan)
                ');
                $pesananStmt->execute([
                    'pelanggan_id' => $pelangganId,
                    'total_harga'  => $totalHarga,
                    'status'       => 'Pending',
                    'catatan'      => $catatan !== '' ? $catatan : null,
                ]);
                $pesananId = (int) $pdo->lastInsertId();

                $detailStmt = $pdo->prepare('
                    INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga, subtotal)
                    VALUES (:pesanan_id, :produk_id, :jumlah, :harga, :subtotal)
                ');
                $updateStokStmt = $pdo->prepare('UPDATE produk SET stok = stok - :qty WHERE id = :id');

                foreach ($validatedDetails as $item) {
                    $detailStmt->execute([
                        'pesanan_id' => $pesananId,
                        'produk_id'  => $item['produk_id'],
                        'jumlah'     => $item['jumlah'],
                        'harga'      => $item['harga'],
                        'subtotal'   => $item['subtotal'],
                    ]);

                    $updateStokStmt->execute([
                        'qty' => $item['jumlah'],
                        'id'  => $item['produk_id'],
                    ]);
                }

                $pdo->commit();

                $orderSuccess = [
                    'pesanan_id'  => $pesananId,
                    'nama'        => $nama,
                    'whatsapp'    => $whatsapp,
                    'alamat'      => $alamat,
                    'catatan'     => $catatan,
                    'total_harga' => $totalHarga,
                    'items'       => $validatedDetails,
                ];

                // Refresh stok tersedia
                $availableProducts = $pdo->query('
                    SELECT p.id, p.nama_produk, p.harga, p.stok, k.nama_kategori
                    FROM produk p
                    INNER JOIN kategori k ON k.id = p.kategori_id
                    WHERE p.stok > 0
                    ORDER BY p.nama_produk ASC
                ')->fetchAll();
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $errors[] = $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="../index.php">Beranda</a> / <span>Pemesanan Produk</span>
    </div>
    <h1>Formulir Pemesanan Produk</h1>
    <p>Pilih produk Ubi Cilembu pilihan Anda, atur jumlah pesanan, dan lengkapi data pengiriman.</p>
  </div>
</section>

<section class="section">
  <div class="container">

    <?php if ($orderSuccess !== null): ?>
      <div class="card-box" style="max-width: 780px; margin: 0 auto;">
        <div class="alert alert-success">
          <span><strong>Pesanan Berhasil Dikirim!</strong> Nomor Pesanan Anda: <strong>#UBI-<?= str_pad((string) $orderSuccess['pesanan_id'], 4, '0', STR_PAD_LEFT) ?></strong></span>
        </div>

        <h2 style="font-family: var(--font-display); margin-bottom: 14px;">Ringkasan Pesanan Anda</h2>
        <p style="color: var(--brown-muted); margin-bottom: 18px;">
          Terima kasih <strong><?= e($orderSuccess['nama']) ?></strong>, pesanan Anda telah tersimpan dengan status <span class="badge badge-pending">Pending</span> dan akan segera diproses oleh admin kami.
        </p>

        <div style="background: var(--cream-bg); border: 1px solid var(--border-warm); border-radius: var(--radius-sm); padding: 18px; margin-bottom: 20px;">
          <p><strong>WhatsApp:</strong> <?= e($orderSuccess['whatsapp']) ?></p>
          <p><strong>Alamat:</strong> <?= e($orderSuccess['alamat']) ?></p>
          <?php if ($orderSuccess['catatan'] !== ''): ?>
            <p><strong>Catatan:</strong> <?= e($orderSuccess['catatan']) ?></p>
          <?php endif; ?>
        </div>

        <div class="table-responsive" style="margin-bottom: 20px;">
          <table class="data-table">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($orderSuccess['items'] as $it): ?>
                <tr>
                  <td><?= e($it['nama_produk']) ?></td>
                  <td><?= format_rupiah($it['harga']) ?></td>
                  <td><?= (int) $it['jumlah'] ?></td>
                  <td><strong><?= format_rupiah($it['subtotal']) ?></strong></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <th colspan="3" style="text-align: right;">Total Pembayaran</th>
                <th style="color: var(--orange-primary); font-size: 1.1rem;"><?= format_rupiah($orderSuccess['total_harga']) ?></th>
              </tr>
            </tfoot>
          </table>
        </div>

        <?php
          $waLines = [
              'Halo Admin UMKM Ubi Cilembu, saya baru saja membuat pesanan:',
              'No. Pesanan: #UBI-' . str_pad((string) $orderSuccess['pesanan_id'], 4, '0', STR_PAD_LEFT),
              'Nama: ' . $orderSuccess['nama'],
              'Total: ' . format_rupiah($orderSuccess['total_harga']),
          ];
          $waUrl = 'https://wa.me/6281234567890?text=' . rawurlencode(implode("\n", $waLines));
        ?>
        <div style="display: flex; flex-wrap: wrap; gap: 12px;">
          <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener" class="btn btn-primary">Konfirmasi via WhatsApp</a>
          <a href="produk.php" class="btn btn-outline">Pesan Produk Lainnya</a>
          <a href="../index.php" class="btn btn-outline-brown">Kembali ke Beranda</a>
        </div>
      </div>

    <?php elseif (empty($availableProducts)): ?>
      <div class="card-box" style="text-align: center; padding: 48px 24px;">
        <h3>Semua Stok Produk Sedang Kosong</h3>
        <p style="color: var(--brown-muted); margin: 10px 0 20px;">Silakan hubungi admin melalui WhatsApp untuk menanyakan jadwal panggang berikutnya.</p>
        <a href="kontak.php" class="btn btn-primary">Hubungi Kami</a>
      </div>

    <?php else: ?>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-error" style="flex-direction: column; align-items: flex-start;">
          <?php foreach ($errors as $err): ?>
            <span>• <?= e($err) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="order-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="card-box">
          <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px;">
            <h2 style="font-family: var(--font-display); font-size: 1.35rem;">1. Pilih Produk &amp; Jumlah</h2>
            <button type="button" id="add-order-item" class="btn btn-outline btn-sm">+ Tambah Produk</button>
          </div>

          <div id="order-items-container">
            <?php foreach ($submittedItems as $row): ?>
              <div class="order-item-row">
                <div>
                  <label class="form-label">Pilih Produk</label>
                  <select name="produk_id[]" class="form-control item-select" required>
                    <option value="">-- Pilih Produk Ubi Cilembu --</option>
                    <?php foreach ($availableProducts as $prod): ?>
                      <option
                        value="<?= (int) $prod['id'] ?>"
                        data-harga="<?= (float) $prod['harga'] ?>"
                        data-stok="<?= (int) $prod['stok'] ?>"
                        data-nama="<?= e($prod['nama_produk']) ?>"
                        <?= (int) $row['produk_id'] === (int) $prod['id'] ? 'selected' : '' ?>
                      >
                        <?= e($prod['nama_produk']) ?> — <?= format_rupiah($prod['harga']) ?> (Stok: <?= (int) $prod['stok'] ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <small class="item-stock-hint" style="display: block; margin-top: 5px; color: var(--brown-muted);"></small>
                </div>

                <div>
                  <label class="form-label">Jumlah</label>
                  <input type="number" name="jumlah[]" class="form-control item-qty" min="1" value="<?= (int) $row['jumlah'] ?>" required>
                </div>

                <div>
                  <button type="button" class="btn btn-danger btn-sm remove-item-btn" title="Hapus baris">&times;</button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <template id="order-item-template">
            <div class="order-item-row">
              <div>
                <label class="form-label">Pilih Produk</label>
                <select name="produk_id[]" class="form-control item-select" required>
                  <option value="">-- Pilih Produk Ubi Cilembu --</option>
                  <?php foreach ($availableProducts as $prod): ?>
                    <option
                      value="<?= (int) $prod['id'] ?>"
                      data-harga="<?= (float) $prod['harga'] ?>"
                      data-stok="<?= (int) $prod['stok'] ?>"
                      data-nama="<?= e($prod['nama_produk']) ?>"
                    >
                      <?= e($prod['nama_produk']) ?> — <?= format_rupiah($prod['harga']) ?> (Stok: <?= (int) $prod['stok'] ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
                <small class="item-stock-hint" style="display: block; margin-top: 5px; color: var(--brown-muted);"></small>
              </div>

              <div>
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah[]" class="form-control item-qty" min="1" value="1" required>
              </div>

              <div>
                <button type="button" class="btn btn-danger btn-sm remove-item-btn" title="Hapus baris">&times;</button>
              </div>
            </div>
          </template>

          <hr style="border: none; border-top: 1px solid var(--border-warm); margin: 24px 0;">

          <h2 style="font-family: var(--font-display); font-size: 1.35rem; margin-bottom: 14px;">2. Data Pelanggan &amp; Pengiriman</h2>

          <?php if ($loggedUser !== null): ?>
            <div class="alert alert-success" style="margin-bottom: 18px;">
              <span>
                Login sebagai <strong><?= e($loggedUser['nama']) ?></strong> (<code>@<?= e($loggedUser['username']) ?></code>). Data nama, WhatsApp, dan alamat sudah terisi otomatis.
              </span>
              <a href="riwayat_pesanan.php" class="btn btn-outline btn-sm">Pesanan Saya</a>
            </div>
          <?php else: ?>
            <div class="alert alert-info" style="margin-bottom: 18px; flex-wrap: wrap;">
              <span>Sudah punya akun? Login agar data pemesanan terisi otomatis &amp; riwayat pesanan tersimpan.</span>
              <div style="display: flex; gap: 8px;">
                <a href="../auth/user_login.php?redirect=<?= e(rawurlencode('../pages/pemesanan.php')) ?>" class="btn btn-primary btn-sm">Login User</a>
                <a href="../auth/user_register.php?redirect=<?= e(rawurlencode('../pages/pemesanan.php')) ?>" class="btn btn-outline btn-sm">Daftar</a>
              </div>
            </div>
          <?php endif; ?>

          <div class="form-group">
            <label for="nama" class="form-label">Nama Lengkap *</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= e($nama) ?>" placeholder="Masukkan nama lengkap Anda" required>
          </div>

          <div class="form-group">
            <label for="whatsapp" class="form-label">Nomor WhatsApp *</label>
            <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="<?= e($whatsapp) ?>" placeholder="Contoh: 081234567890" required>
          </div>

          <div class="form-group">
            <label for="alamat" class="form-label">Alamat Pengiriman Lengkap *</label>
            <textarea id="alamat" name="alamat" class="form-control" rows="3" placeholder="Jalan, nomor rumah, RT/RW, kecamatan, kota/kabupaten" required><?= e($alamat) ?></textarea>
          </div>

          <div class="form-group" style="margin-bottom: 0;">
            <label for="catatan" class="form-label">Catatan Pesanan (Opsional)</label>
            <textarea id="catatan" name="catatan" class="form-control" rows="2" placeholder="Contoh: Pilih ukuran ubi sedang, kirim sore hari, atau packing oleh-oleh"><?= e($catatan) ?></textarea>
          </div>
        </div>

        <aside class="card-box order-summary-box">
          <h2 style="font-family: var(--font-display); font-size: 1.3rem; margin-bottom: 16px;">Ringkasan Pesanan</h2>
          <div id="summary-items-list"></div>
          <div class="summary-total">
            <span>Total Estimasi</span>
            <span id="summary-grand-total">Rp 0</span>
          </div>
          <p style="font-size: 0.82rem; color: var(--brown-muted); margin: 12px 0 20px;">
            Total harga dihitung otomatis sesuai harga resmi produk. Stok akan divalidasi kembali saat pesanan dikirim.
          </p>
          <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Konfirmasi &amp; Kirim Pesanan</button>
        </aside>
      </form>
    <?php endif; ?>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
