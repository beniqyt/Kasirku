# KasirKu – Aplikasi Kasir Berbasis Web

## 1. Nama Aplikasi

**KasirKu**

## 2. Deskripsi Aplikasi

KasirKu merupakan aplikasi kasir berbasis web yang dikembangkan untuk membantu pengelolaan kegiatan operasional toko, mulai dari pengelolaan data produk, kategori, pemasok, pembelian barang, transaksi penjualan, hingga laporan penjualan.

Aplikasi ini memiliki dua hak akses pengguna, yaitu **Admin** dan **Kasir**. Admin bertugas mengelola data dan memantau aktivitas toko, sedangkan Kasir bertugas melakukan transaksi penjualan.

### Fitur Aplikasi

**Admin:**
- Dashboard untuk melihat ringkasan aktivitas toko.
- Mengelola data kategori produk.
- Mengelola data produk dan stok barang.
- Mengelola data pemasok (supplier).
- Mengelola pembelian barang.
- Mengelola transaksi penjualan.
- Melihat laporan penjualan.

**Kasir:**
- Melakukan transaksi penjualan.
- Melihat daftar produk yang tersedia.
- Memproses transaksi berdasarkan stok produk.

## 3. Teknologi yang Digunakan

- Laravel 10
- PHP 8.1
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap/Tailwind CSS sesuai komponen tampilan yang digunakan.
- Composer
- Node.js dan NPM

## 4. Langkah Instalasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi KasirKu di komputer lokal.

### A. Persiapan

Pastikan perangkat sudah memiliki:
- PHP 8.1 atau lebih baru yang kompatibel.
- Composer.
- MySQL.
- Node.js dan NPM.
- Laragon atau aplikasi server lokal lainnya.

### B. Menjalankan Project

1. Salin atau ekstrak folder project KasirKu ke direktori server lokal.

   Contoh:
   `C:\laragon\www\KasirKu`

2. Buka terminal atau Command Prompt pada folder project.

3. Install dependency Laravel dengan perintah:

   ```bash
   composer install
   ```

4. Install dependency frontend:

   ```bash
   npm install
   ```

### C. Konfigurasi Database

1. Jalankan Laragon dan aktifkan Apache serta MySQL.
2. Buat database baru melalui phpMyAdmin.
3. Konfigurasikan koneksi database pada file `.env` sesuai pengaturan MySQL lokal.

   Sesuaikan bagian berikut dengan konfigurasi komputer masing-masing:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kasirku_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Pastikan nama database dan informasi koneksi sudah sesuai.

### D. Menjalankan Migration

Jalankan perintah berikut untuk membuat tabel database:

```bash
php artisan migrate
```

### E. Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Kemudian jalankan frontend:

```bash
npm run dev
```

Buka browser dan akses alamat:

`http://127.0.0.1:8000`

## 5. Akun Login Contoh

Berikut akun pengguna yang tersedia untuk pengujian aplikasi:

| Role | Email | Password |
|---|---|---|
| Admin | admin@kasirku.test | Belum ditentukan |
| Kasir | kasir@kasirku.test | KasirKu123! |

**Keterangan hak akses:**

- **Admin:** Memiliki akses untuk mengelola data produk, kategori, pemasok, pembelian, penjualan, dashboard, dan laporan.
- **Kasir:** Memiliki akses untuk melakukan transaksi penjualan dan tidak dapat membuka halaman khusus Admin.

Catatan: Password akun Admin perlu disesuaikan dengan password yang sudah dibuat di database.

## 6. Struktur Hak Akses

| Fitur                 | Admin |   Kasir |
|---|:---:|:---:|
| Dashboard Admin       | ✓     |      ✗ |
| Data Kategori         | ✓     |      ✗ |
| Data Produk           | ✓     |      ✗ |
| Data Pemasok          | ✓     |      ✗ |
| Pembelian Barang      | ✓     |      ✗ |
| Transaksi Penjualan   | ✓     |      ✓ |
| Laporan Penjualan     | ✓     |      ✗ |

## 7. Tujuan Aplikasi

Aplikasi KasirKu dibuat untuk membantu proses pengelolaan toko agar pencatatan produk, stok barang, pembelian, dan transaksi penjualan dapat dilakukan melalui satu sistem berbasis web. Selain itu, pembagian hak akses Admin dan Kasir bertujuan agar setiap pengguna dapat menjalankan tugas sesuai dengan tanggung jawabnya.