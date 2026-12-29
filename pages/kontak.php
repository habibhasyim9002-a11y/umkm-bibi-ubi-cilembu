<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$basePrefix = '../';
$pageTitle  = 'Kontak Kami — UBI CILEMBU';
$activePage = 'kontak';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="../index.php">Beranda</a> / <span>Kontak</span>
    </div>
    <h1>Hubungi UMKM UBI CILEMBU</h1>
    <p>Kami senang melayani pertanyaan seputar produk, pengiriman luar kota, maupun kerja sama reseller oleh-oleh.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-card">
        <div class="contact-icon">📱</div>
        <h3>Nomor WhatsApp</h3>
        <p style="color: var(--brown-muted);">0812-3456-7890 (Fast Response 08.00 - 20.00 WIB)</p>
        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="btn btn-primary btn-sm" style="margin-top: 8px; width: fit-content;">Chat Sekarang</a>
      </div>

      <div class="contact-card">
        <div class="contact-icon">📍</div>
        <h3>Alamat UMKM</h3>
        <p style="color: var(--brown-muted);">Jl. Raya Cilembu No. 48, Desa Cilembu, Kec. Pamulihan, Kabupaten Sumedang, Jawa Barat 45365</p>
      </div>

      <div class="contact-card">
        <div class="contact-icon">✉️</div>
        <h3>Email</h3>
        <p style="color: var(--brown-muted);">halo@ubicilembu-umkm.id</p>
        <a href="mailto:halo@ubicilembu-umkm.id" class="btn btn-outline btn-sm" style="margin-top: 8px; width: fit-content;">Kirim Email</a>
      </div>

      <div class="contact-card">
        <div class="contact-icon">📣</div>
        <h3>Media Sosial</h3>
        <p style="color: var(--brown-muted);">
          Instagram: <strong>@ubicilembu.sumedang</strong><br>
          TikTok: <strong>@ubicilembu.official</strong><br>
          Facebook: <strong>UMKM Ubi Cilembu Sumedang</strong>
        </p>
      </div>
    </div>

    <div class="card-box" style="margin-top: 36px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; background: var(--cream-alt);">
      <div>
        <h2 style="font-family: var(--font-display); font-size: 1.45rem; margin-bottom: 6px;">Ingin Langsung Memesan Oleh-Oleh Ubi Cilembu?</h2>
        <p style="color: var(--brown-muted);">Gunakan formulir pemesanan online kami untuk mencatat pesanan Anda secara instan.</p>
      </div>
      <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <a href="produk.php" class="btn btn-outline">Lihat Katalog</a>
        <a href="pemesanan.php" class="btn btn-primary">Pesan Sekarang</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
