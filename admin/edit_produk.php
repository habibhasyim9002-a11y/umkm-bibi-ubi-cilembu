<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$adminPageTitle = 'Edit Produk';
$adminActive    = 'produk';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'ID produk tidak valid.');
    header('Location: produk.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM produk WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$produk = $stmt->fetch();

if (!$produk) {
    set_flash('error', 'Data produk tidak ditemukan.');
    header('Location: produk.php');
    exit;
}

$kategoriList = $pdo->query('SELECT id, nama_kategori FROM kategori ORDER BY id ASC')->fetchAll();

$errors      = [];
$namaProduk  = $produk['nama_produk'];
$kategoriId  = (int) $produk['kategori_id'];
$deskripsi   = $produk['deskripsi'];
$harga       = (string) (int) $produk['harga'];
$stok        = (string) (int) $produk['stok'];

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

        $newFilename = $produk['gambar'];
        $hasNewUpload = isset($_FILES['gambar']) && ($_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if (empty($errors) && $hasNewUpload) {
            $uploadResult = upload_product_image($_FILES['gambar']);
            if (!$uploadResult['success']) {
                $errors[] = $uploadResult['error'];
            } else {
                $newFilename = $uploadResult['filename'];
            }
        }

        if (empty($errors)) {
            $update = $pdo->prepare('
                UPDATE produk
                SET kategori_id = :kategori_id,
                    nama_produk = :nama_produk,
                    deskripsi = :deskripsi,
                    harga = :harga,
                    stok = :stok,
                    gambar = :gambar
                WHERE id = :id
            ');
            $update->execute([
                'kategori_id' => $kategoriId,
                'nama_produk' => $namaProduk,
                'deskripsi'   => $deskripsi,
                'harga'       => (float) $harga,
                'stok'        => (int) $stok,
                'gambar'      => $newFilename,
                'id'          => $id,
            ]);

            if ($hasNewUpload && $produk['gambar'] !== $newFilename) {
                delete_uploaded_image($produk['gambar']);
            }

            set_flash('success', 'Perubahan produk "' . $namaProduk . '" berhasil disimpan.');
            header('Location: produk.php');
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-panel" style="max-width: 780px;">
  <div class="admin-panel-header">
    <h2>Edit Produk</h2>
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
      <input type="text" id="nama_produk" name="nama_produk" class="form-control" value="<?= e($namaProduk) ?>" required>
    </div>

    <div class="form-group">
      <label for="kategori_id" class="form-label">Kategori *</label>
      <select id="kategori_id" name="kategori_id" class="form-control" required>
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
        <input type="number" id="harga" name="harga" class="form-control" value="<?= e($harga) ?>" min="1" step="100" required>
      </div>

      <div class="form-group">
        <label for="stok" class="form-label">Stok *</label>
        <input type="number" id="stok" name="stok" class="form-control" value="<?= e($stok) ?>" min="0" required>
      </div>
    </div>

    <div class="form-group">
      <label for="deskripsi" class="form-label">Deskripsi Produk *</label>
      <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4" required><?= e($deskripsi) ?></textarea>
    </div>

    <div class="form-group">
      <label for="gambar-input" class="form-label">Ganti Gambar Produk (Opsional, JPG/PNG/WEBP Maks. 2 MB)</label>
      <div style="margin-bottom: 10px;">
        <img id="gambar-preview" src="<?= e(product_image_src($produk['gambar'], '../')) ?>" alt="<?= e($produk['nama_produk']) ?>" style="width: 180px; height: 135px; object-fit: cover; border-radius: 12px; border: 1px solid var(--border-warm);">
      </div>
      <input type="file" id="gambar-input" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <div style="display: flex; gap: 12px; margin-top: 8px;">
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      <a href="produk.php" class="btn btn-outline-brown">Batal</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
