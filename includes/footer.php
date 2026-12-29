<?php
$basePrefix = $basePrefix ?? '';
?>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a href="<?= e($basePrefix) ?>index.php" class="brand-logo" style="margin-bottom: 14px;">
          <span class="brand-icon">🍠</span>
          <span class="brand-text">
            <span class="brand-title">UBI CILEMBU</span>
            <span class="brand-subtitle" style="color: var(--orange-bright);">Pusat Oleh-Oleh &amp; Olahan</span>
          </span>
        </a>
        <p style="font-size: 0.92rem; color: rgba(255,251,245,0.75); max-width: 320px;">
          UMKM oleh-oleh khas Sumedang yang menghadirkan Ubi Cilembu pilihan bermadu alami, ubi panggang oven, keripik renyah, stik ubi, dan aneka olahan tradisional higienis.
        </p>
      </div>

      <div>
        <h4>Navigasi</h4>
        <ul class="footer-links">
          <li><a href="<?= e($basePrefix) ?>index.php">Beranda</a></li>
          <li><a href="<?= e($basePrefix) ?>pages/tentang.php">Tentang Kami</a></li>
          <li><a href="<?= e($basePrefix) ?>pages/produk.php">Katalog Produk</a></li>
          <li><a href="<?= e($basePrefix) ?>pages/pemesanan.php">Pesan Produk</a></li>
          <li><a href="<?= e($basePrefix) ?>pages/kontak.php">Kontak Kami</a></li>
        </ul>
      </div>

      <div>
        <h4>Kategori Produk</h4>
        <ul class="footer-links">
          <li><a href="<?= e($basePrefix) ?>pages/produk.php?kategori=1">Ubi Cilembu Mentah</a></li>
          <li><a href="<?= e($basePrefix) ?>pages/produk.php?kategori=2">Ubi Cilembu Panggang</a></li>
          <li><a href="<?= e($basePrefix) ?>pages/produk.php?kategori=3">Keripik Ubi Cilembu</a></li>
          <li><a href="<?= e($basePrefix) ?>pages/produk.php?kategori=4">Stik Ubi</a></li>
          <li><a href="<?= e($basePrefix) ?>pages/produk.php?kategori=5">Produk Olahan Lainnya</a></li>
        </ul>
      </div>

      <div>
        <h4>Informasi Kontak</h4>
        <ul class="footer-links" style="color: rgba(255,251,245,0.78);">
          <li>📍 Jl. Raya Cilembu No. 48, Pamulihan, Kab. Sumedang, Jawa Barat</li>
          <li>📱 WhatsApp: 0812-3456-7890</li>
          <li>✉️ Email: halo@ubicilembu-umkm.id</li>
          <li>🕒 Buka: Senin - Minggu (08.00 - 20.00 WIB)</li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> UMKM UBI CILEMBU. Seluruh hak cipta dilindungi.</p>
      <p>Manis Alami, Lezatnya Khas Cilembu — Sumedang, Jawa Barat</p>
    </div>
  </div>
</footer>

<script src="<?= e($basePrefix) ?>assets/js/script.js"></script>
</body>
</html>
