# Jajanin

Jajanin adalah aplikasi marketplace kuliner berbasis Laravel untuk memesan makanan dari warung dan restoran lokal. Pelanggan dapat menjelajahi toko, memesan menu, dan membayar secara COD atau Midtrans, sementara admin dan pemilik restoran mengelola data melalui dashboard.

## Fitur

### Untuk Pelanggan
- Beranda, daftar toko, dan halaman detail toko berisi menu.
- Keranjang belanja yang disimpan di session: tambah, ubah jumlah, hapus item, dan kosongkan.
- Checkout dengan alamat kirim, nomor HP, catatan, serta pilihan pembayaran COD atau Midtrans (Snap).
- Riwayat dan detail pesanan.
- Edit profil dan data kontak.
- Registrasi, login (dibatasi 5 percobaan per menit), dan logout.

### Untuk Admin
- Dashboard ringkasan: jumlah menu, pendapatan dari pesanan selesai, jumlah pesanan, dan jumlah pelanggan.
- Data pelanggan: daftar, tambah, edit, serta aktif/nonaktifkan akun.
- Data restoran: daftar, tambah, edit, dan hapus.
- Kategori: daftar, tambah, edit, dan hapus.
- Menu: daftar, tambah, edit, dan hapus.
- Pesanan: daftar, detail, konfirmasi pembayaran, tolak, dan ubah status.

### Untuk Restoran (Pemilik Toko)
- Dashboard khusus untuk tokonya sendiri.
- Kelola menu milik toko sendiri.
- Lihat dan proses pesanan yang masuk ke tokonya.
- Lihat dan perbarui profil restoran.

Akses halaman diatur dengan middleware peran: halaman khusus admin memakai middleware `admin`, sedangkan halaman bersama admin dan restoran memakai `peran:admin,restoran`.

## Teknologi

- PHP 8.3+ dengan Laravel 13.
- MySQL untuk pengembangan; SQLite juga didukung.
- Vite dan Tailwind CSS 4 untuk aset frontend (lihat `package.json`).
- Midtrans PHP SDK untuk pembayaran online.

## Akun Uji

Setelah menjalankan `php artisan migrate --seed`, `DatabaseSeeder` membuat akun berikut. Semua akun memakai password yang sama: `password`.

| Nama | Peran | Email | Password |
| --- | --- | --- | --- |
| Admin Jajanin | Admin | admin@jajanin.com | password |
| Pelanggan Contoh | Pelanggan | pelanggan@jajanin.com | password |
| Bu Sari | Restoran | restoran1@jajanin.com | password |
| Pak Dani | Restoran | restoran2@jajanin.com | password |
| Pak Kumis | Restoran | restoran3@jajanin.com | password |
| Mas Bayu | Restoran | restoran4@jajanin.com | password |
| Abang Rudi | Restoran | restoran5@jajanin.com | password |
| Cak Imam | Restoran | restoran6@jajanin.com | password |

Seeder juga mengisi 6 kategori dan 6 toko; setiap toko memiliki pemilik dan 6 menu contoh.

## Kelola Pelanggan oleh Admin

Menu "Data Pelanggan" di sidebar admin hanya dapat diakses oleh akun berperan admin. Fitur yang tersedia:

- Melihat daftar pelanggan dengan paginasi 10 data per halaman (`GET /admin/pelanggan`).
- Menambah pelanggan baru melalui form (`GET /admin/pelanggan/create`) dan menyimpannya (`POST /admin/pelanggan`). Form meminta nama, email unik, no HP (opsional), alamat (opsional), serta password minimal 8 karakter beserta konfirmasinya; peran selalu disimpan sebagai `pelanggan`.
- Mengaktifkan atau menonaktifkan akun pelanggan (`PATCH /admin/pelanggan/{id}/status`). Akun yang nonaktif tidak dapat login.
- Mengedit data pelanggan melalui form (`GET /admin/pelanggan/{id}/edit`) dan menyimpannya (`PUT/PATCH /admin/pelanggan/{id}`). Nama wajib, email wajib dan unik (mengabaikan email pelanggan itu sendiri), no HP dan alamat opsional, serta password opsional (minimal 8 karakter beserta konfirmasinya, hanya diganti jika diisi); peran tidak dapat diubah dari form.
- Belum tersedia fitur hapus pelanggan.

## Keterbatasan

- Notifikasi pada ikon lonceng di header dashboard admin adalah contoh statis yang ditulis langsung di `resources/views/admin/layouts/header.blade.php`, bukan data dari database.
- Keranjang belanja disimpan di session, belum tersimpan di database.
- Pembayaran Midtrans memerlukan kredensial dari akun Midtrans yang diisi pada `.env`; tanpa kredensial tersebut, gunakan metode COD.
- Belum ada fitur lupa kata sandi maupun verifikasi email.

## Cara Menjalankan

Prasyarat: PHP 8.3+, Composer, Node.js dan npm, serta database (MySQL atau SQLite).

1. Pasang dependensi PHP:

   ```bash
   composer install
   ```

2. Salin `.env.example` menjadi `.env`, lalu buat application key:

   ```bash
   php artisan key:generate
   ```

3. Siapkan database:
   - `.env.example` memakai `DB_CONNECTION=sqlite` sebagai default, sehingga SQLite bisa langsung dipakai; pastikan file `database/database.sqlite` tersedia (buat jika belum ada).
   - Pengembangan proyek ini memakai MySQL dengan `DB_DATABASE=jajanin`; buat database tersebut terlebih dahulu.
   - Keduanya valid, sesuaikan pilihan Anda di `.env`.

4. Untuk mengaktifkan pembayaran Midtrans, isi variabel `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY` di `.env` dengan kunci dari [dashboard.sandbox.midtrans.com](https://dashboard.sandbox.midtrans.com) (Settings -> Access Keys), dan biarkan `MIDTRANS_IS_PRODUCTION=false`. Setelah mengubah `.env`, jalankan:

   ```bash
   php artisan config:clear
   ```

5. Jalankan migrasi dan seeder:

   ```bash
   php artisan migrate --seed
   ```

6. Pasang dan jalankan aset frontend:

   ```bash
   npm install
   npm run dev
   ```

7. Jalankan server aplikasi:

   ```bash
   php artisan serve
   ```

Alternatifnya, `composer run setup` menjalankan sebagian besar langkah di atas secara otomatis.

## Pengujian

```bash
php artisan test
```
