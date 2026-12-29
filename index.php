<?php
declare(strict_types=1);
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/functions.php';

$basePrefix = '';
$pageTitle  = 'UBI CILEMBU — Manis Alami, Lezatnya Khas Cilembu';
$activePage = 'beranda';

$kategoriStmt = $pdo->query('
    SELECT k.*, COUNT(p.id) AS total_produk
    FROM kategori k
    LEFT JOIN produk p ON p.kategori_id = k.id
    GROUP BY k.id
    ORDER BY k.id ASC
');
$kategoriList = $kategoriStmt->fetchAll();

$produkStmt = $pdo->query('
    SELECT p.*, k.nama_kategori
    FROM produk p
    INNER JOIN kategori k ON k.id = p.kategori_id
    ORDER BY p.created_at DESC, p.id ASC
    LIMIT 6
');
$produkList = $produkStmt->fetchAll();

$categoryIcons = [
    'Ubi Cilembu Mentah'        => '🌱',
    'Ubi Cilembu Panggang'      => '🔥',
    'Keripik Ubi Cilembu'       => '🥨',
    'Stik Ubi'                  => '🍟',
    'Produk Olahan Ubi Lainnya' => '🍰',
];

require_once __DIR__ . '/includes/header.php';
?>

<!-- B. Hero Section -->
<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="hero-eyebrow">🍯 Oleh-Oleh Khas Desa Cilembu, Sumedang</span>
      <h1 class="hero-title">Nikmati <span>Manis Alami</span> Ubi Cilembu</h1>
      <p class="hero-desc">
        Dipanen langsung dari tanah subur lereng Cilembu dan diproses secara higienis. Menghadirkan lelehan madu karamel alami tanpa tambahan gula, hangat dan lezat untuk keluarga tercinta.
      </p>

      <div class="hero-cta">
        <a href="pages/produk.php" class="btn btn-primary btn-lg">Lihat Produk</a>
        <a href="pages/pemesanan.php" class="btn btn-outline btn-lg">Pesan Sekarang</a>
      </div>

      <div class="hero-stats">
        <div>
          <div class="hero-stat-value">100%</div>
          <div class="hero-stat-label">Asli Desa Cilembu</div>
        </div>
        <div>
          <div class="hero-stat-value">Tanpa Gula</div>
          <div class="hero-stat-label">Madu Alami Karamel</div>
        </div>
        <div>
          <div class="hero-stat-value">Fresh</div>
          <div class="hero-stat-label">Panggang Setiap Hari</div>
        </div>
      </div>
    </div>

    <div class="hero-media">
      <div class="hero-image-frame">
        <img src="assets/images/hero-ubi.jpg" alt="Ubi Cilembu Panggang Bermadu Khas Sumedang">
      </div>
      <div class="hero-floating-card">
        <div class="hero-floating-icon">🍯</div>
        <div>
          <strong style="display: block; font-size: 0.94rem;">Madu Alami Meleleh</strong>
          <span style="font-size: 0.8rem; color: var(--brown-muted);">Manis Alami, Lezatnya Khas Cilembu</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- C. Tentang Kami -->
<section class="section section-alt" id="tentang-kami">
  <div class="container about-grid reveal">
    <div class="about-media">
      <img src="assets/images/tentang-ubi.jpg" alt="Proses Sortir dan Pemanggangan UMKM Ubi Cilembu">
    </div>

    <div>
      <span class="section-kicker">Tentang UMKM Kami</span>
      <h2 class="section-title">Dari Petani Lokal Cilembu Hingga Meja Hangat Keluarga Anda</h2>
      <p style="color: var(--brown-muted); margin-bottom: 14px;">
        <strong>UMKM UBI CILEMBU</strong> berdiri sebagai pusat oleh-oleh dan produk olahan Ubi Cilembu khas Sumedang. Kami bermitra langsung dengan petani lokal untuk memastikan setiap umbi melewati masa pemeraman (<em>curing</em>) yang tepat sehingga menghasilkan rasa manis madu yang autentik.
      </p>
      <p style="color: var(--brown-muted);">
        Mulai dari ubi mentah grade pilihan, ubi panggang oven bersuhu terkontrol, hingga keripik, stik renyah, dan kue olahan—semuanya diolah tanpa pengawet maupun pemanis buatan.
      </p>

      <div class="about-highlights">
        <div class="about-highlight-item">
          <span class="about-highlight-icon">✔</span>
          <div>
            <strong>Ubi Pilihan Grade A</strong>
            <div style="font-size: 0.84rem; color: var(--brown-muted);">Disortir ketat bebas hama &amp; serat.</div>
          </div>
        </div>
        <div class="about-highlight-item">
          <span class="about-highlight-icon">✔</span>
          <div>
            <strong>Higienis &amp; Halal</strong>
            <div style="font-size: 0.84rem; color: var(--brown-muted);">Produksi harian bersih dan aman.</div>
          </div>
        </div>
      </div>

      <a href="pages/tentang.php" class="btn btn-secondary">Selengkapnya Tentang Kami</a>
    </div>
  </div>
</section>

<!-- D. Kategori Produk -->
<section class="section" id="kategori">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-kicker">Kategori Pilihan</span>
      <h2 class="section-title">Ragam Produk Khas Ubi Cilembu</h2>
      <p class="section-subtitle">Pilih kategori favorit Anda, dari ubi mentah siap panggang hingga camilan renyah dan aneka kue olahan.</p>
    </div>

    <div class="category-grid reveal">
      <?php foreach ($kategoriList as $kat): ?>
        <?php $icon = $categoryIcons[$kat['nama_kategori']] ?? '🍠'; ?>
        <a href="pages/produk.php?kategori=<?= (int) $kat['id'] ?>" class="category-card">
          <div class="category-icon"><?= $icon ?></div>
          <div class="category-name"><?= e($kat['nama_kategori']) ?></div>
          <p class="category-desc"><?= e($kat['deskripsi'] ?: 'Produk olahan Ubi Cilembu pilihan.') ?></p>
          <span class="badge badge-orange"><?= (int) $kat['total_produk'] ?> Produk</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- E. Produk Unggulan -->
<section class="section section-alt" id="produk-unggulan">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-kicker">Katalog Unggulan</span>
      <h2 class="section-title">Produk Terlaris &amp; Segar Hari Ini</h2>
      <p class="section-subtitle">Seluruh produk diambil langsung dari stok terbaru UMKM kami dan siap dikirim dengan kemasan aman.</p>
    </div>

    <?php if (empty($produkList)): ?>
      <div class="card-box" style="text-align: center;">
        <p>Belum ada produk yang tersedia saat ini.</p>
      </div>
    <?php else: ?>
      <div class="product-grid reveal">
        <?php foreach ($produkList as $prod): ?>
          <article class="product-card">
            <div class="product-thumb">
              <img src="<?= e(product_image_src($prod['gambar'])) ?>" alt="<?= e($prod['nama_produk']) ?>">
              <span class="product-cat-pill"><?= e($prod['nama_kategori']) ?></span>
            </div>
            <div class="product-body">
              <h3 class="product-title"><?= e($prod['nama_produk']) ?></h3>
              <p class="product-desc"><?= e($prod['deskripsi']) ?></p>

              <div class="product-meta">
                <span class="product-price"><?= format_rupiah($prod['harga']) ?></span>
                <?php if ((int) $prod['stok'] > 0): ?>
                  <span class="product-stock">Stok: <?= (int) $prod['stok'] ?></span>
                <?php else: ?>
                  <span class="product-stock out">Stok Habis</span>
                <?php endif; ?>
              </div>

              <div class="product-actions">
                <a href="pages/detail_produk.php?id=<?= (int) $prod['id'] ?>" class="btn btn-outline btn-sm">Detail</a>
                <?php if ((int) $prod['stok'] > 0): ?>
                  <a href="pages/pemesanan.php?produk_id=<?= (int) $prod['id'] ?>" class="btn btn-primary btn-sm">Pesan</a>
                <?php else: ?>
                  <button type="button" class="btn btn-outline-brown btn-sm" disabled style="opacity: 0.5; cursor: not-allowed;">Habis</button>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div style="text-align: center; margin-top: 38px;">
        <a href="pages/produk.php" class="btn btn-secondary btn-lg">Lihat Semua Produk &rarr;</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- F. Keunggulan Produk -->
<section class="section" id="keunggulan">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-kicker">Mengapa Memilih Kami</span>
      <h2 class="section-title">Keunggulan Produk UBI CILEMBU</h2>
      <p class="section-subtitle">Komitmen kualitas dari kebun hingga ke tangan pelanggan di seluruh Indonesia.</p>
    </div>

    <div class="features-grid reveal">
      <div class="feature-card">
        <div class="feature-icon">🌾</div>
        <h3>Bahan Pilihan</h3>
        <p>Menggunakan 100% Ubi Cilembu asli Sumedang yang dipanen tepat waktu dan disortir ketat.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🍯</div>
        <h3>Rasa Manis Alami</h3>
        <p>Mengeluarkan madu karamel alami saat dipanggang tanpa tambahan gula atau pemanis buatan.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🏆</div>
        <h3>Produk Berkualitas</h3>
        <p>Diolah higienis dengan pengemasan rapi dan kedap udara agar cita rasa tetap terjaga.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">💰</div>
        <h3>Harga Terjangkau</h3>
        <p>Harga langsung dari UMKM pengrajin sehingga ramah di kantong untuk konsumsi maupun oleh-oleh.</p>
      </div>
    </div>
  </div>
</section>

<!-- G. Cara Pemesanan -->
<section class="section section-alt" id="cara-pemesanan">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-kicker">Mudah &amp; Cepat</span>
      <h2 class="section-title">Cara Pemesanan Produk</h2>
      <p class="section-subtitle">Ikuti 5 langkah praktis berikut untuk memesan oleh-oleh Ubi Cilembu langsung dari UMKM kami.</p>
    </div>

    <div class="steps-grid reveal">
      <div class="step-card">
        <div class="step-number">1</div>
        <h3>Pilih Produk</h3>
        <p>Telusuri katalog produk dan pilih varian Ubi Cilembu favorit Anda.</p>
      </div>
      <div class="step-card">
        <div class="step-number">2</div>
        <h3>Tentukan Jumlah</h3>
        <p>Atur jumlah pesanan sesuai kebutuhan; total harga dihitung otomatis.</p>
      </div>
      <div class="step-card">
        <div class="step-number">3</div>
        <h3>Isi Data Pelanggan</h3>
        <p>Lengkapi nama, nomor WhatsApp aktif, alamat pengiriman, dan catatan.</p>
      </div>
      <div class="step-card">
        <div class="step-number">4</div>
        <h3>Konfirmasi Pesanan</h3>
        <p>Kirim pesanan Anda; sistem mencatat nomor pesanan secara instan.</p>
      </div>
      <div class="step-card">
        <div class="step-number">5</div>
        <h3>Diproses Admin</h3>
        <p>Admin kami segera memproses, mengemas, dan mengirimkan pesanan Anda.</p>
      </div>
    </div>

    <div style="text-align: center; margin-top: 34px;">
      <a href="pages/pemesanan.php" class="btn btn-primary btn-lg">Mulai Pesan Sekarang</a>
    </div>
  </div>
</section>

<!-- H. Kontak -->
<section class="section" id="kontak">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-kicker">Hubungi Kami</span>
      <h2 class="section-title">Kontak UMKM UBI CILEMBU</h2>
      <p class="section-subtitle">Siap melayani pesanan eceran, paket oleh-oleh, hingga kebutuhan reseller.</p>
    </div>

    <div class="contact-grid reveal">
      <div class="contact-card">
        <div class="contact-icon">📱</div>
        <h3>WhatsApp UMKM</h3>
        <p style="color: var(--brown-muted); font-size: 0.92rem;">0812-3456-7890</p>
        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" style="color: var(--orange-primary); font-weight: 600; font-size: 0.9rem;">Chat WhatsApp &rarr;</a>
      </div>
      <div class="contact-card">
        <div class="contact-icon">📍</div>
        <h3>Alamat Gerai &amp; Produksi</h3>
        <p style="color: var(--brown-muted); font-size: 0.92rem;">Jl. Raya Cilembu No. 48, Kec. Pamulihan, Kab. Sumedang, Jawa Barat</p>
      </div>
      <div class="contact-card">
        <div class="contact-icon">✉️</div>
        <h3>Email Resmi</h3>
        <p style="color: var(--brown-muted); font-size: 0.92rem;">halo@ubicilembu-umkm.id</p>
        <a href="mailto:halo@ubicilembu-umkm.id" style="color: var(--orange-primary); font-weight: 600; font-size: 0.9rem;">Kirim Email &rarr;</a>
      </div>
      <div class="contact-card">
        <div class="contact-icon">📣</div>
        <h3>Media Sosial</h3>
        <p style="color: var(--brown-muted); font-size: 0.92rem;">Instagram: @ubicilembu.sumedang<br>TikTok: @ubicilembu.official</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
