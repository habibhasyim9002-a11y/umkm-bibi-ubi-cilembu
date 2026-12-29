<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$basePrefix = '../';
$pageTitle  = 'Tentang Kami — UBI CILEMBU';
$activePage = 'tentang';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="../index.php">Beranda</a> / <span>Tentang Kami</span>
    </div>
    <h1>Tentang UMKM UBI CILEMBU</h1>
    <p>Mengangkat cita rasa autentik Ubi Cilembu khas Sumedang ke pasar modern dengan standar kualitas dan kebersihan terbaik.</p>
  </div>
</section>

<section class="section">
  <div class="container about-grid">
    <div class="about-media">
      <img src="../assets/images/tentang-ubi.jpg" alt="Dapur Produksi UMKM Ubi Cilembu">
    </div>
    <div>
      <span class="section-kicker">Warisan Rasa Sumedang</span>
      <h2 class="section-title">Manis Alami, Lezatnya Khas Cilembu</h2>
      <p style="color: var(--brown-muted); margin-bottom: 14px;">
        Ubi Cilembu dikenal luas sebagai varietas ubi jalar istimewa yang hanya menghasilkan rasa madu karamel terbaik ketika ditanam di tanah dan iklim khas Desa Cilembu, Kecamatan Pamulihan, Kabupaten Sumedang.
      </p>
      <p style="color: var(--brown-muted); margin-bottom: 14px;">
        <strong>UMKM UBI CILEMBU</strong> hadir untuk menjembatani hasil panen petani lokal dengan pelanggan di seluruh Indonesia. Setiap umbi melewati proses penjemuran dan penyimpanan selama 2–3 minggu sebelum dipanggang atau diolah agar kandungan gulanya berubah menjadi madu alami yang harum dan lembut.
      </p>
      <p style="color: var(--brown-muted); margin-bottom: 24px;">
        Selain ubi mentah dan ubi panggang oven, kami terus berinovasi menghadirkan keripik ubi renyah, stik ubi gurih-manis, serta kue olahan seperti brownies ubi Cilembu yang digemari segala usia.
      </p>
      <div style="display: flex; flex-wrap: wrap; gap: 12px;">
        <a href="produk.php" class="btn btn-primary">Jelajahi Produk Kami</a>
        <a href="pemesanan.php" class="btn btn-outline">Pesan Oleh-Oleh</a>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="section-kicker">Nilai &amp; Komitmen</span>
      <h2 class="section-title">Standar Kualitas Kami</h2>
    </div>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">🌱</div>
        <h3>Panen Terpilih</h3>
        <p>Hanya umbi matang optimal dan berukuran seragam yang lolos seleksi untuk dijual ke pelanggan.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🔥</div>
        <h3>Pemanggangan Tepat</h3>
        <p>Dipanggang bertahap pada suhu ideal hingga tekstur lembut dan madu karamelnya keluar sempurna.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">📦</div>
        <h3>Kemasan Aman</h3>
        <p>Menggunakan besek bambu tradisional serta pouch kedap udara agar produk tiba dengan kondisi prima.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🤝</div>
        <h3>Memberdayakan Petani</h3>
        <p>Setiap pembelian Anda turut mendukung kesejahteraan petani lokal dan pengrajin kuliner Sumedang.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
