<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Token keamanan tidak valid.');
        header('Location: produk.php');
        exit;
    }

    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        set_flash('error', 'ID produk tidak valid.');
        header('Location: produk.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, nama_produk, gambar FROM produk WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $produk = $stmt->fetch();

    if (!$produk) {
        set_flash('error', 'Produk tidak ditemukan.');
        header('Location: produk.php');
        exit;
    }

    $checkRef = $pdo->prepare('SELECT COUNT(*) FROM detail_pesanan WHERE produk_id = :id');
    $checkRef->execute(['id' => $id]);
    if ((int) $checkRef->fetchColumn() > 0) {
        set_flash('error', 'Produk "' . $produk['nama_produk'] . '" tidak dapat dihapus karena sudah memiliki riwayat pesanan. Silakan ubah stoknya menjadi 0 jika tidak lagi dijual.');
        header('Location: produk.php');
        exit;
    }

    $del = $pdo->prepare('DELETE FROM produk WHERE id = :id');
    $del->execute(['id' => $id]);

    delete_uploaded_image($produk['gambar']);
    set_flash('success', 'Produk "' . $produk['nama_produk'] . '" berhasil dihapus.');
    header('Location: produk.php');
    exit;
}

// Jika diakses via GET (?id=...), tampilkan halaman konfirmasi hapus yang aman
$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id, nama_produk FROM produk WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$produk = $stmt->fetch();

if (!$produk) {
    set_flash('error', 'Produk tidak ditemukan.');
    header('Location: produk.php');
    exit;
}

$adminPageTitle = 'Konfirmasi Hapus Produk';
$adminActive    = 'produk';
require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-panel" style="max-width: 560px;">
  <h2 style="font-family: var(--font-display); margin-bottom: 12px;">Hapus Produk?</h2>
  <p style="color: var(--brown-muted); margin-bottom: 20px;">
    Apakah Anda yakin ingin menghapus produk <strong><?= e($produk['nama_produk']) ?></strong>? Tindakan ini tidak dapat dibatalkan.
  </p>

  <form method="POST" action="" style="display: flex; gap: 12px;">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= (int) $produk['id'] ?>">
    <button type="submit" class="btn btn-danger">Ya, Hapus Produk</button>
    <a href="produk.php" class="btn btn-outline-brown">Batal</a>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
