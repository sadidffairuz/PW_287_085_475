# Panduan Instalasi ExploreHub Week 9–12 (Windows + VS Code)

Ikuti berurutan. Folder Laravel adalah `laravel` (di dalam ZIP hasil ekstrak).

## A. Siapkan perangkat (cukup sekali)

1. **Install XAMPP** versi yang membawa PHP 8.2 atau lebih baru. Saat installer selesai, buka XAMPP Control Panel lalu Start pada **MySQL**. Apache tidak wajib dipakai karena Laravel akan dijalankan dengan `php artisan serve`.
2. **Periksa PHP.** Buka Command Prompt/PowerShell dan jalankan `php -v`. Jika perintah tidak dikenali, tambahkan `C:\xampp\php` ke Windows Environment Variables → Path, tutup lalu buka ulang terminal. Jalankan lagi `php -v`; pastikan versinya minimal 8.2.
3. **Aktifkan ekstensi PHP.** Buka `C:\xampp\php\php.ini`, cari dan pastikan baris ini aktif (tidak diawali titik koma): `extension=pdo_mysql`, `extension=fileinfo`, `extension=openssl`, `extension=mbstring`, `extension=curl`, `extension=zip`, `extension=gd`. Simpan dan buka ulang terminal.
4. **Install Composer** dari https://getcomposer.org/Composer-Setup.exe. Saat diminta lokasi PHP, pilih `C:\xampp\php\php.exe`. Selesai instalasi, buka terminal baru dan cek `composer --version`.
5. **Install VS Code** jika belum ada. Ekstensi yang disarankan: PHP Intelephense.

> Node.js tidak diperlukan untuk menjalankan backend paket ini karena tidak menggunakan proses build Vite/npm.

## B. Buka proyek

1. Ekstrak ZIP `ExploreHub-Week9-12.zip` ke folder yang mudah ditemukan, misalnya `D:\KULIAH\ExploreHub-Week9-12`.
2. VS Code → File → Open Folder → pilih folder `ExploreHub-Week9-12\laravel` (pastikan terlihat `artisan`, `composer.json`, `app`, `routes`).
3. VS Code → Terminal → New Terminal. Pastikan terminal berada di folder `laravel`.

## C. Install dependency dan buat konfigurasi

Jalankan satu per satu:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Jika file `.env` sudah ada, jangan ditimpa; cukup edit nilai yang diperlukan.

## D. Buat database MySQL

1. Pastikan MySQL di XAMPP Control Panel berstatus Running.
2. Buka browser: `http://localhost/phpmyadmin`.
3. Klik **New** → nama database `explorehub` → Collation `utf8mb4_unicode_ci` → Create.
4. Buka file `.env` di VS Code dan pastikan:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=explorehub
DB_USERNAME=root
DB_PASSWORD=
```

Jika MySQL-mu menggunakan password, isi `DB_PASSWORD` dengan password tersebut.
5. Ubah `JWT_SECRET` menjadi secret acak panjang (minimal 32 karakter). Jangan bagikan secret ini.
6. Jalankan:

```powershell
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
```

Seeder membuat kategori, destinasi dari dataset ExploreHub, provider demo, program petualangan, dan dua akun demo.

## E. Jalankan aplikasi

```powershell
php artisan serve
```

Buka:
- `http://127.0.0.1:8000` — katalog ExploreHub dari database.
- `http://127.0.0.1:8000/api/adventure-programs` — REST API katalog.
- `http://127.0.0.1:8000/up` — health check Laravel.

Untuk menghentikan server, tekan `Ctrl + C` di terminal.

## F. Uji JWT dan CRUD dengan Postman

1. Install/buka Postman.
2. Import file `docs/ExploreHub-Week9-12.postman_collection.json`.
3. Jalankan request **Week 11 - Login Admin**. Token otomatis disimpan ke collection variable jika response 200.
4. Coba request list categories, destinations, dan adventure programs.
5. Jalankan **Week 11 - Auth Me** untuk membuktikan Bearer Token diterima.
6. Untuk menambah program dengan gambar, buka request **Week 12 - Upload Program Image**. Pada form-data, pilih file gambar sendiri untuk key `image`. Field `image` harus bertipe File.
7. Gunakan JPG/JPEG/PNG/WEBP maksimal 2 MB. Uji juga request tanpa gambar atau file PDF untuk melihat response 422.
8. Setelah upload sukses, buka `http://127.0.0.1:8000`; gambar akan tampil pada kartu program yang tersimpan.

Akun demo lokal:
- Admin: `admin@explorehub.test` / `password`
- Customer: `customer@explorehub.test` / `password`

## G. Bukti yang disiapkan untuk presentasi

- Terminal: `php artisan migrate:status` (migration sukses).
- Terminal: `php artisan route:list --path=api` (route API terdaftar).
- phpMyAdmin: tunjukkan enam tabel domain: users, categories, destinations, providers, adventure_programs, bookings.
- Browser: katalog ExploreHub mengambil data dari database.
- Postman: login menghasilkan JWT, endpoint `/api/auth/me` sukses dengan Bearer Token, dan endpoint protected ditolak tanpa token.
- Postman: upload gambar sukses; path tersimpan di database; gambar tampil di halaman katalog.
- Postman: upload tanpa gambar / gambar bukan image / gambar lebih dari 2048 KB menghasilkan validasi 422.

## H. Troubleshooting umum

- `php is not recognized`: tambahkan `C:\xampp\php` ke PATH lalu buka terminal baru.
- `composer is not recognized`: install ulang Composer atau buka terminal baru.
- `could not find driver`: aktifkan `extension=pdo_mysql` pada php.ini yang digunakan Composer/PHP.
- `Unknown database 'explorehub'`: buat database melalui phpMyAdmin.
- `Access denied for user root`: sesuaikan DB_USERNAME/DB_PASSWORD.
- `No application encryption key`: jalankan `php artisan key:generate`.
- `Class ... not found`: pastikan `composer install` selesai tanpa error.
- gambar tidak muncul: jalankan `php artisan storage:link`; pastikan file ada di `storage/app/public/programs`.
- port 8000 dipakai: jalankan `php artisan serve --port=8001` lalu akses port 8001.
- `Nothing to migrate`: migration sudah pernah berjalan. Untuk database latihan yang boleh dihapus, `php artisan migrate:fresh --seed` dapat mengulang dari awal, tetapi **menghapus seluruh data**.
