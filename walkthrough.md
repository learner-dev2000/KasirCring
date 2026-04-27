# Walkthrough: Sistem Informasi Kasir (POS)

Selamat! Seluruh tahapan pembuatan purwarupa Sistem Informasi Kasir telah selesai diimplementasikan berdasarkan rancangan awal dan catatan persetujuan Anda.

## Ringkasan Pekerjaan

Semua file telah dibuat dari awal (from scratch) menggunakan pendekatan **PHP Prosedural Murni** dan **Vanilla CSS (Light Mode)**. Kami juga memastikan bahwa:
1. **Tidak ada satupun emoji** di antarmuka (UI).
2. Nama database yang digunakan adalah `kasir_ver2_db`.
3. Skema database disimpan dalam `schema_kasir_ver2.sql`.

Berikut adalah komponen yang telah dibangun:

### Tahap 1: Database & Koneksi
- **[schema_kasir_ver2.sql](file:///Users/azuresky/Herd/kasir_ver2/schema_kasir_ver2.sql)**: Berisi script untuk membuat database `kasir_ver2_db`, tabel `users`, `barang`, `transaksi`, dan `detail_transaksi`, lengkap dengan data dummy awal.
- **[koneksi.php](file:///Users/azuresky/Herd/kasir_ver2/koneksi.php)**: Script untuk menjembatani komunikasi PHP dengan MySQL.

### Tahap 2: Autentikasi
- **[auth.php](file:///Users/azuresky/Herd/kasir_ver2/auth.php)**: Blok kode validasi session untuk memblokir akses jika user belum login.
- **[login.php](file:///Users/azuresky/Herd/kasir_ver2/login.php)** & **[logout.php](file:///Users/azuresky/Herd/kasir_ver2/logout.php)**: Menangani alur masuk dan keluar sistem.

### Tahap 3: CRUD Manajemen Gudang
- **[barang.php](file:///Users/azuresky/Herd/kasir_ver2/barang.php)**: Menampilkan seluruh data barang dari database.
- **[tambah_barang.php](file:///Users/azuresky/Herd/kasir_ver2/tambah_barang.php)**: Form untuk menambah item baru.
- **[edit_barang.php](file:///Users/azuresky/Herd/kasir_ver2/edit_barang.php)**: Mengubah harga, nama, dan stok item.
- **[hapus_barang.php](file:///Users/azuresky/Herd/kasir_ver2/hapus_barang.php)**: Mengeksekusi instruksi `DELETE FROM` (Hard Delete) secara permanen.

### Tahap 4: Kasir & Transaksi (Etalase)
- **[index.php](file:///Users/azuresky/Herd/kasir_ver2/index.php)**: Bertindak sebagai Etalase Kasir yang menampilkan pilihan barang serta Keranjang Belanja.
- **[keranjang.php](file:///Users/azuresky/Herd/kasir_ver2/keranjang.php)** & **[hapus_keranjang.php](file:///Users/azuresky/Herd/kasir_ver2/hapus_keranjang.php)**: Logika manipulasi data dalam `$_SESSION['keranjang']`.
- **[checkout.php](file:///Users/azuresky/Herd/kasir_ver2/checkout.php)**: Logika penting untuk menyimpan data `$_SESSION` keranjang ke dalam tabel `transaksi` dan `detail_transaksi` di database, memotong jumlah stok, dan mengarahkan ke halaman struk.
- **[struk.php](file:///Users/azuresky/Herd/kasir_ver2/struk.php)**: Halaman statis sederhana untuk menampilkan detail belanja berdasarkan ID transaksi terakhir dengan kueri `JOIN`.
- **[style.css](file:///Users/azuresky/Herd/kasir_ver2/style.css)**: Tema Light Mode murni tanpa Tailwind, menerapkan warna biru (`primary`) minimalis untuk navigasi yang jelas.

## Panduan Verifikasi Manual

1. **Siapkan Database**:
   - Buka aplikasi **Sequel Ace** di Mac Anda.
   - Buat database `kasir_ver2_db` dan jalankan script yang ada di dalam `schema_kasir_ver2.sql`. Ini akan membuat tabel-tabel serta 1 akun dummy: **Username: admin | Password: admin123**
2. **Jalankan Aplikasi**:
   - Buka browser dan arahkan ke alamat web server lokal Anda yang dikelola oleh Laravel Herd (misal: `http://kasir_ver2.test/`).
3. **Uji Coba Fungsionalitas**:
   - Pastikan halaman dialihkan ke `login.php` jika belum login.
   - Login dengan akun dummy, lalu uji fitur Tambah Barang dan Etalase. Pastikan jika Anda checkout, stok barang di tabel berkurang secara benar dan Anda dapat melihat struk dicetak.

Selamat mengeksplorasi kode yang telah dihasilkan secara prosedural ini!
