# Sistem Informasi Kasir (Point of Sale) - Implementation Plan

Rencana implementasi untuk membangun purwarupa Sistem Informasi Kasir (POS) menggunakan PHP Native (Prosedural), MySQLi, dan Vanilla CSS (Light Mode), sesuai dengan kebutuhan yang diberikan.

## User Review Required
- **Konfirmasi Struktur File:** Silakan periksa struktur file di bawah ini. Apakah penamaan file sudah sesuai dengan yang Anda harapkan?
- **Desain CSS:** Apakah ada warna spesifik atau pedoman desain khusus untuk "Light Mode minimalis" ini, selain menggunakan warna terang dan bersih tanpa emoji?

## Proposed Changes

Aplikasi ini akan dibangun dari awal (from scratch) di direktori `/Users/azuresky/Herd/kasir_ver2` dan akan mengikuti aturan mutlak (strict rules):
- Tidak menggunakan pendekatan OOP (harus PHP Prosedural murni).
- **TIDAK ADA** emoticon/emoji pada UI, tombol, pesan, maupun alert.
- Validasi form secara ketat menggunakan HTML murni (`required`, `type="number"`, dsb.).

### Tahap 1: Database & Koneksi
Skema database akan dibuat dalam satu file SQL untuk dieksekusi di Sequel Ace, dan file koneksi PHP akan dibuat.

#### [NEW] `schema.sql`
Script SQL berisi perintah `CREATE TABLE` untuk 4 tabel target:
- `barang` (id, nama_barang, harga, stok)
- `transaksi` (id, tanggal, total_bayar)
- `detail_transaksi` (id, id_transaksi, id_barang, qty)
- `users` (id, username, password)

#### [NEW] `koneksi.php`
File untuk menghubungkan aplikasi PHP dengan database `kasir_db` menggunakan `mysqli_connect()`.

---

### Tahap 2: Autentikasi (Keamanan Akses)

#### [NEW] `login.php`
Form login sederhana menggunakan HTML dan proses pengecekan ke tabel `users`. Menyimpan status login di dalam `$_SESSION`.

#### [NEW] `logout.php`
File untuk menghancurkan (destroy) session dan mengarahkan kembali ke halaman login.

#### [NEW] `auth.php`
Satu blok instruksi sederhana untuk memeriksa apakah `$_SESSION['user_id']` sudah ada. Jika tidak, akan diarahkan ke `login.php`. File ini akan di-`include` di setiap halaman yang membutuhkan proteksi.

---

### Tahap 3: CRUD Manajemen Gudang
Modul pengelolaan tabel `barang`.

#### [NEW] `barang.php`
Halaman utama gudang yang menampilkan daftar barang dari database dalam bentuk tabel. Terdapat tombol untuk "Tambah", "Edit", dan "Hapus".

#### [NEW] `tambah_barang.php`
Form untuk menambahkan barang baru ke database. Menggunakan validasi HTML `required` dan `type="number"`.

#### [NEW] `edit_barang.php`
Form untuk mengubah data barang. Mengambil data berdasarkan `id` barang.

#### [NEW] `hapus_barang.php`
Logika untuk menghapus data barang (Hard Delete: `DELETE FROM barang WHERE id = ...`).

---

### Tahap 4: Kasir & Transaksi (Etalase)
Halaman utama kasir untuk melakukan penjualan.

#### [NEW] `index.php`
Halaman kasir (Etalase). Menampilkan daftar barang, form input qty, dan tombol "Tambah ke Keranjang". Di halaman yang sama, ditampilkan juga isi "Keranjang Belanja" (menggunakan `$_SESSION['keranjang']`) dan tombol Checkout.

#### [NEW] `keranjang.php`
Logika untuk memproses penambahan data barang ke dalam session keranjang.

#### [NEW] `hapus_keranjang.php`
Logika untuk menghapus item tertentu dari session keranjang.

#### [NEW] `checkout.php`
Logika untuk memproses keranjang:
- Simpan ke `transaksi` untuk mendapatkan `id_transaksi`.
- Simpan setiap item di keranjang ke `detail_transaksi`.
- Kurangi stok di tabel `barang`.
- Kosongkan session keranjang.
- Redirect ke halaman cetak struk.

#### [NEW] `struk.php`
Menampilkan struk sederhana yang diambil berdasarkan `id` transaksi terakhir, menggunakan query `JOIN` ke tabel `detail_transaksi` dan `barang`.

---

### Assets / Styling

#### [NEW] `style.css`
File Vanilla CSS untuk mengatur antarmuka aplikasi. Menggunakan tema Light Mode yang minimalis, font yang mudah dibaca (sans-serif modern), tombol dengan efek hover halus, dan desain layout tabel serta form yang rapi dan profesional. Tanpa emoji atau hiasan berlebihan.

## Verification Plan

### Manual Verification
1. Menjalankan file `schema.sql` di Sequel Ace untuk membuat tabel database beserta dummy user.
2. Membuka URL Herd (misal: `http://kasir_ver2.test/`) di browser.
3. Mencoba login dan memastikan proteksi halaman berjalan.
4. Menambahkan, mengedit, dan menghapus barang di menu Gudang, memastikan form HTML mencegah submit kosong atau teks pada harga/stok.
5. Melakukan simulasi transaksi di Etalase: menambahkan barang ke keranjang, memastikan keranjang tersimpan di session, checkout, memastikan stok berkurang di database, dan melihat struk.
6. Memastikan tidak ada emoji di seluruh halaman.
