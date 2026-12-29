<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$adminPageTitle = 'Kelola Kategori';
$adminActive    = 'kategori';

$errors   = [];
$editData = null;

if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $stmt = $pdo->prepare('SELECT * FROM kategori WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $editId]);
    $editData = $stmt->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid.';
    } else {
        $action = (string) ($_POST['action'] ?? '');

        if ($action === 'create' || $action === 'update') {
            $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
            $deskripsi    = trim((string) ($_POST['deskripsi'] ?? ''));
            $id           = (int) ($_POST['id'] ?? 0);

            if ($namaKategori === '' || mb_strlen($namaKategori) < 3) {
                $errors[] = 'Nama kategori minimal 3 karakter.';
            }

            if (empty($errors)) {
                $dupStmt = $pdo->prepare('SELECT id FROM kategori WHERE nama_kategori = :nama AND id != :id LIMIT 1');
                $dupStmt->execute(['nama' => $namaKategori, 'id' => $id]);
                if ($dupStmt->fetch()) {
                    $errors[] = 'Nama kategori sudah terdaftar.';
                }
            }

            if (empty($errors)) {
                if ($action === 'create') {
                    $ins = $pdo->prepare('INSERT INTO kategori (nama_kategori, deskripsi) VALUES (:nama, :deskripsi)');
                    $ins->execute([
                        'nama'      => $namaKategori,
                        'deskripsi' => $deskripsi,
                    ]);
                    set_flash('success', 'Kategori "' . $namaKategori . '" berhasil ditambahkan.');
                } else {
                    $upd = $pdo->prepare('UPDATE kategori SET nama_kategori = :nama, deskripsi = :deskripsi WHERE id = :id');
                    $upd->execute([
                        'nama'      => $namaKategori,
                        'deskripsi' => $deskripsi,
                        'id'        => $id,
                    ]);
                    set_flash('success', 'Kategori "' . $namaKategori . '" berhasil diperbarui.');
                }
                header('Location: kategori.php');
                exit;
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $check = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE kategori_id = :id');
            $check->execute(['id' => $id]);

            if ((int) $check->fetchColumn() > 0) {
                set_flash('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh beberapa produk.');
            } else {
                $del = $pdo->prepare('DELETE FROM kategori WHERE id = :id');
                $del->execute(['id' => $id]);
                set_flash('success', 'Kategori berhasil dihapus.');
            }
            header('Location: kategori.php');
            exit;
        }
    }
}

$kategoriList = $pdo->query('
    SELECT k.*, COUNT(p.id) AS total_produk
    FROM kategori k
    LEFT JOIN produk p ON p.kategori_id = k.id
    GROUP BY k.id
    ORDER BY k.id ASC
')->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-split-grid">
  <div class="admin-panel">
    <div class="admin-panel-header">
      <h2><?= $editData ? 'Edit Kategori' : 'Tambah Kategori' ?></h2>
      <?php if ($editData): ?>
        <a href="kategori.php" class="btn btn-outline-brown btn-sm">Batal Edit</a>
      <?php endif; ?>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error" style="flex-direction: column; align-items: flex-start;">
        <?php foreach ($errors as $err): ?>
          <span>• <?= e($err) ?></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="<?= $editData ? 'update' : 'create' ?>">
      <?php if ($editData): ?>
        <input type="hidden" name="id" value="<?= (int) $editData['id'] ?>">
      <?php endif; ?>

      <div class="form-group">
        <label for="nama_kategori" class="form-label">Nama Kategori *</label>
        <input type="text" id="nama_kategori" name="nama_kategori" class="form-control" value="<?= e($editData['nama_kategori'] ?? '') ?>" placeholder="Contoh: Ubi Cilembu Panggang" required>
      </div>

      <div class="form-group">
        <label for="deskripsi" class="form-label">Deskripsi Singkat</label>
        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Penjelasan singkat kategori..."><?= e($editData['deskripsi'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%;">
        <?= $editData ? 'Simpan Perubahan' : 'Tambah Kategori' ?>
      </button>
    </form>
  </div>

  <div class="admin-panel">
    <div class="admin-panel-header">
      <h2>Daftar Kategori Produk</h2>
      <span class="badge badge-orange"><?= count($kategoriList) ?> Kategori</span>
    </div>

    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Jumlah Produk</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($kategoriList as $idx => $kat): ?>
            <tr>
              <td><?= $idx + 1 ?></td>
              <td><strong><?= e($kat['nama_kategori']) ?></strong></td>
              <td style="font-size: 0.85rem; color: var(--brown-muted);"><?= e($kat['deskripsi'] ?: '-') ?></td>
              <td><span class="badge badge-orange"><?= (int) $kat['total_produk'] ?> Produk</span></td>
              <td>
                <div class="action-group">
                  <a href="kategori.php?edit=<?= (int) $kat['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                  <form method="POST" action="" data-confirm-submit="Yakin ingin menghapus kategori '<?= e($kat['nama_kategori']) ?>'?">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $kat['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
