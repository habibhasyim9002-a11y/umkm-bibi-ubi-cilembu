# UMKM Ubi Cilembu — Katalog & Pemesanan Online

Proyek akhir mata kuliah Pemrograman Web Dasar (tugas individu)
Nama: Habib Hasyim | NIM: 2511102441324

## Deskripsi Singkat

Website ini dibuat untuk UMKM Ubi Cilembu, usaha oleh-oleh khas Sumedang yang menjual ubi cilembu mentah, ubi panggang madu, keripik ubi, stik ubi, dan beberapa olahan ubi lainnya. Tema yang saya pilih adalah **Katalog & Pemesanan UMKM**.

Pengunjung bisa melihat katalog produk, mencari produk, memfilter berdasarkan kategori, lalu memesan langsung lewat form pemesanan. Admin punya halaman sendiri untuk mengelola produk, kategori, dan pesanan yang masuk.

Teknologi yang dipakai: HTML5, CSS3 native (tanpa Bootstrap/Tailwind), PHP native tanpa framework, dan MySQL dengan PDO. Sedikit JavaScript dipakai untuk hitung total pesanan otomatis, preview gambar, dan menu mobile.

## Fitur

**Halaman pengunjung**
- Beranda, tentang kami, dan kontak
- Katalog produk dengan pencarian (SQL `LIKE`), filter kategori, dan urut harga
- Detail produk
- Form pemesanan (bisa pilih lebih dari satu produk, stok dicek, total dihitung otomatis)
- Register dan login pelanggan, serta riwayat pesanan

**Halaman admin**
- Register, login, dan logout memakai `$_SESSION` dan `password_hash()` / `password_verify()`
- Dashboard ringkasan produk, kategori, dan status pesanan
- CRUD produk (tambah, lihat, edit, hapus) dengan upload foto produk
- CRUD kategori (produk dan kategori berelasi lewat foreign key)
- Kelola pesanan: lihat detail, ubah status (Pending, Diproses, Selesai), dan hapus
- Kelola akun admin

**Keamanan dasar**
- Semua query yang memakai input pengguna memakai prepared statements (PDO)
- Output ditampilkan dengan `htmlspecialchars()` lewat fungsi `e()`
- Upload gambar divalidasi ekstensi (JPG, JPEG, PNG, WEBP), tipe file, dan ukuran maksimal 2 MB
- Halaman admin diproteksi session, form diamankan dengan token CSRF

## Struktur Folder

```
project-ubi-cilembu/
├── admin/            # halaman admin (dashboard, produk, kategori, pesanan, kelola admin)
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   ├── images/       # gambar bawaan produk
│   └── uploads/      # foto produk yang diunggah admin
├── auth/             # login, register, logout (admin dan pelanggan)
├── config/koneksi.php
├── includes/         # header, footer, dan fungsi bantu
├── pages/            # produk, detail produk, pemesanan, riwayat, tentang, kontak
├── database.sql      # file ekspor database
├── index.php         # halaman utama
└── README.md
```

## Cara Instalasi di Localhost

Kebutuhan: XAMPP atau Laragon dengan PHP 8 ke atas dan MySQL/MariaDB.

### Dengan XAMPP

1. Salin folder proyek ke `C:\xampp\htdocs\` dan beri nama `project-ubi-cilembu`.
2. Buka XAMPP Control Panel, lalu klik Start pada **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, lalu klik tab **Import** dan pilih file `database.sql` dari folder proyek. File ini sudah membuat database `db_umkm_ubi_cilembu` beserta tabel dan data contoh, jadi tidak perlu membuat database manual.
4. Cek pengaturan koneksi di `config/koneksi.php`. Bawaannya host `127.0.0.1`, port `3306`, user `root`, password kosong. Ubah kalau MySQL kamu berbeda.
5. Buka di browser:
   - Website: `http://localhost/project-ubi-cilembu/`
   - Login admin: `http://localhost/project-ubi-cilembu/auth/login.php`

### Dengan Laragon

1. Salin folder proyek ke `C:\laragon\www\` dan beri nama `project-ubi-cilembu`.
2. Klik **Start All** di Laragon.
3. Import `database.sql` lewat phpMyAdmin atau HeidiSQL.
4. Buka `http://localhost/project-ubi-cilembu/` (atau `http://project-ubi-cilembu.test`).

Kalau mau import lewat terminal: `mysql -u root -p < database.sql`

## Akun Demo

**Admin** (login di `auth/login.php`)
- Username: `admin`
- Password: `admin123`

**Pelanggan** (login di `auth/user_login.php`, opsional, supaya data pemesan terisi otomatis)
- Username: `rina`
- Password: `user123`

## Catatan

Produk yang sudah pernah dipesan tidak bisa dihapus supaya riwayat pesanan tetap utuh. Kalau tidak dijual lagi, cukup ubah stoknya menjadi 0.
