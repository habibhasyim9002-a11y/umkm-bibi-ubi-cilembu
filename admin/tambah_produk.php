<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$adminPageTitle = 'Tambah Produk';
$adminActive    = 'produk';

$kategoriList = $pdo->query('SELECT id, nama_kategori FROM kategori ORDER BY id ASC')->fetchAll();

$errors      = [];
$namaProduk  = '';
$kategoriId  = 0;
$deskripsi   = '';
$harga       = '';
$stok        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid.';
    } else {
        $namaProduk = trim((string) ($_POST['nama_produk'] ?? ''));
        $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
        $deskripsi  = trim((string) ($_POST['deskripsi'] ?? ''));
        $harga      = trim((string) ($_POST['harga'] ?? ''));
        $stok       = trim((string) ($_POST['stok'] ?? ''));

        if ($namaProduk === '' || mb_strlen($namaProduk) < 3) {
            $errors[] = 'Nama produk minimal 3 karakter.';
        }
        if ($kategoriId <= 0) {
            $errors[] = 'Kategori produk wajib dipilih.';
        }
        if ($deskripsi === '' || mb_strlen($deskripsi) < 10) {
            $errors[] = 'Deskripsi produk minimal 10 karakter.';
        }
        if (!is_numeric($harga) || (float) $harga <= 0) {
            $errors[] = 'Harga produk harus berupa angka lebih dari 0.';
        }
        if (!ctype_digit($stok) || (int) $stok < 0) {
            $errors[] = 'Stok produk harus berupa bilangan bulat minimal 0.';
        }

        $uploadedFilename = null;
        if (empty($errors)) {
            $uploadResult = upload_product_image($_FILES['gambar'] ?? []);
            if (!$uploadResult['success']) {
                $errors[] = $uploadResult['error'];
            } else {
                $uploadedFilename = $uploadResult['filename'];
            }
        }

        if (empty($errors) && $uploadedFilename !== null) {
            $stmt = $pdo->prepare('
                INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, stok, gambar)
                VALUES (:kategori_id, :nama_produk, :deskripsi, :harga, :stok, :gambar)
            ');
            $stmt->execute([
                'kategori_id' => $kategoriId,
                'nama_produk' => $namaProduk,
                'deskripsi'   => $deskripsi,
                'harga'       => (float) $harga,
                'stok'        => (int) $stok,
                'gambar'      => $uploadedFilename,
            ]);

            set_flash('success', 'Produk "' . $namaProduk . '" berhasil ditambahkan.');
            header('Location: produk.php');
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-panel" style="max-width: 780px;">
  <div class="admin-panel-header">
    <h2>Tambah Produk Baru</h2>
    <a href="produk.php" class="btn btn-outline-brown btn-sm">&larr; Kembali</a>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error" style="flex-direction: column; align-items: flex-start;">
      <?php foreach ($errors as $err): ?>
        <span>• <?= e($err) ?></span>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="form-group">
      <label for="nama_produk" class="form-label">Nama Produk *</label>
      <input type="text" id="nama_produk" name="nama_produk" class="form-control" value="<?= e($namaProduk) ?>" placeholder="Contoh: Ubi Cilembu Panggang Madu 1 Kg" required>
    </div>

    <div class="form-group">
      <label for="kategori_id" class="form-label">Kategori *</label>
      <select id="kategori_id" name="kategori_id" class="form-control" required>
        <option value="">-- Pilih Kategori --</option>
        <?php foreach ($kategoriList as $kat): ?>
          <option value="<?= (int) $kat['id'] ?>" <?= $kategoriId === (int) $kat['id'] ? 'selected' : '' ?>>
            <?= e($kat['nama_kategori']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="admin-form-row-2">
      <div class="form-group">
        <label for="harga" class="form-label">Harga (Rp) *</label>
        <input type="number" id="harga" name="harga" class="form-control" value="<?= e($harga) ?>" min="1" step="100" placeholder="32000" required>
      </div>

      <div class="form-group">
        <label for="stok" class="form-label">Stok *</label>
        <input type="number" id="stok" name="stok" class="form-control" value="<?= e($stok) ?>" min="0" placeholder="25" required>
      </div>
    </div>

    <div class="form-group">
      <label for="deskripsi" class="form-label">Deskripsi Produk *</label>
      <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan keunggulan, berat bersih, dan detail produk..." required><?= e($deskripsi) ?></textarea>
    </div>

    <div class="form-group">
      <label for="gambar-input" class="form-label">Upload Gambar Produk * (JPG/JPEG/PNG/WEBP, Maks. 2 MB)</label>
      <input type="file" id="gambar-input" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
      <img id="gambar-preview" src="#" alt="Preview Gambar" style="display: none; margin-top: 12px; width: 180px; height: 135px; object-fit: cover; border-radius: 12px; border: 1px solid var(--border-warm);">
    </div>

    <div style="display: flex; gap: 12px; margin-top: 8px;">
      <button type="submit" class="btn btn-primary">Simpan Produk</button>
      <a href="produk.php" class="btn btn-outline-brown">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
