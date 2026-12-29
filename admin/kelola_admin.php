<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$adminPageTitle = 'Kelola Admin';
$adminActive    = 'admin';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid.';
    } else {
        $action = (string) ($_POST['action'] ?? '');

        if ($action === 'create') {
            $nama     = trim((string) ($_POST['nama'] ?? ''));
            $username = trim((string) ($_POST['username'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if ($nama === '' || mb_strlen($nama) < 3) {
                $errors[] = 'Nama lengkap minimal 3 karakter.';
            }
            if ($username === '' || !preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
                $errors[] = 'Username harus 4-30 karakter (huruf, angka, atau garis bawah).';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Password minimal 6 karakter.';
            }

            if (empty($errors)) {
                $check = $pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
                $check->execute(['username' => $username]);
                if ($check->fetch()) {
                    $errors[] = 'Username sudah digunakan.';
                } else {
                    $ins = $pdo->prepare('INSERT INTO users (nama, username, password) VALUES (:nama, :username, :password)');
                    $ins->execute([
                        'nama'     => $nama,
                        'username' => $username,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                    ]);
                    set_flash('success', 'Akun admin "' . $username . '" berhasil ditambahkan.');
                    header('Location: kelola_admin.php');
                    exit;
                }
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id === (int) $_SESSION['admin_id']) {
                set_flash('error', 'Anda tidak dapat menghapus akun admin yang sedang digunakan login.');
            } else {
                $del = $pdo->prepare('DELETE FROM users WHERE id = :id');
                $del->execute(['id' => $id]);
                set_flash('success', 'Akun admin berhasil dihapus.');
            }
            header('Location: kelola_admin.php');
            exit;
        }
    }
}

$admins = $pdo->query('SELECT id, nama, username, created_at FROM users ORDER BY id ASC')->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-split-grid">
  <div class="admin-panel">
    <div class="admin-panel-header">
      <h2>Tambah Admin Baru</h2>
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
      <input type="hidden" name="action" value="create">

      <div class="form-group">
        <label for="nama" class="form-label">Nama Lengkap *</label>
        <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama pengelola" required>
      </div>

      <div class="form-group">
        <label for="username" class="form-label">Username *</label>
        <input type="text" id="username" name="username" class="form-control" placeholder="Minimal 4 karakter" required>
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Password *</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%;">Tambah Admin</button>
    </form>
  </div>

  <div class="admin-panel">
    <div class="admin-panel-header">
      <h2>Daftar Akun Admin</h2>
      <span class="badge badge-orange"><?= count($admins) ?> Admin</span>
    </div>

    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Terdaftar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($admins as $idx => $adm): ?>
            <tr>
              <td><?= $idx + 1 ?></td>
              <td><strong><?= e($adm['nama']) ?></strong></td>
              <td><code><?= e($adm['username']) ?></code></td>
              <td><?= e(format_tanggal($adm['created_at'])) ?></td>
              <td>
                <?php if ((int) $adm['id'] === (int) $_SESSION['admin_id']): ?>
                  <span class="badge badge-selesai">Sedang Aktif</span>
                <?php else: ?>
                  <form method="POST" action="" data-confirm-submit="Yakin ingin menghapus akun admin '<?= e($adm['username']) ?>'?">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $adm['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
