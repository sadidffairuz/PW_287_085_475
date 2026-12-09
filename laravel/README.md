# ExploreHub — Laravel 12 (Week 9–12)

Paket ini melanjutkan proyek ExploreHub yang dikirim pengguna. Identitas, warna, aset, dataset destinasi, class PHP OOP, dan halaman Booking lama dipertahankan di folder `legacy/` dan `public/explorehub/`. Backend Laravel berada di folder ini.

## Cakupan materi

- **Week 9 — Database & Eloquent:** migration, enam tabel utama, model, relasi Eloquent, seeder, pagination, CRUD API, API Resource.
- **Week 10 — Controller, Request, Validation & REST API:** controller terpisah, `apiResource`, JSON response, validasi request, status HTTP, error validasi 422.
- **Week 11 — JWT Authentication:** register/login, token JWT HS256, Bearer token, middleware `jwt`, endpoint `me` dan logout, endpoint tulis dilindungi.
- **Week 12 — File Upload & Storage:** kolom `image` di `adventure_programs`, upload multipart, validasi required/image/JPG/PNG/WEBP/max 2048 KB, simpan ke `storage/app/public/programs`, simpan path ke database, tampilkan gambar di Blade.

## Struktur tabel

`users`, `categories`, `destinations`, `providers`, `adventure_programs`, `bookings`.

Relasi: Category hasMany Destinations dan AdventurePrograms; Destination hasMany AdventurePrograms; Provider hasMany AdventurePrograms; User hasMany Bookings; AdventureProgram hasMany Bookings. Booking menyimpan user, program, tanggal, jumlah peserta, total harga, kode, status, dan catatan.

## Prasyarat Windows

1. PHP 8.2+ dengan ekstensi `pdo_mysql`, `fileinfo`, `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `curl` aktif.
2. Composer 2.x.
3. MySQL dari XAMPP atau Laragon.
4. VS Code.

## Instalasi cepat

Buka terminal VS Code di folder `laravel` (folder yang berisi `artisan` dan `composer.json`), lalu:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Buat database bernama `explorehub` di phpMyAdmin (`http://localhost/phpmyadmin`). Pastikan MySQL aktif. Periksa `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=explorehub
DB_USERNAME=root
DB_PASSWORD=
JWT_SECRET=isi-dengan-secret-panjang-acak
```

Ganti `JWT_SECRET` dengan string acak panjang milik sendiri, lalu:

```powershell
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`. Halaman katalog menampilkan data program dari database. `http://127.0.0.1:8000/api/adventure-programs` menampilkan JSON API.

> Jangan menjalankan `migrate:fresh` jika database berisi data yang ingin disimpan karena perintah itu menghapus tabel dan data. Untuk instalasi pertama yang masih kosong, `migrate --seed` sudah cukup.

## Akun demo

- Admin: `admin@explorehub.test` / `password`
- Customer: `customer@explorehub.test` / `password`

Gunakan hanya untuk demo lokal. Ganti password sebelum aplikasi dipublikasikan.

## Endpoint API

| Method | Endpoint | Akses | Fungsi |
|---|---|---|---|
| POST | `/api/auth/register` | Public | Daftar akun, sertakan `password_confirmation` |
| POST | `/api/auth/login` | Public | Login dan menerima JWT |
| GET | `/api/auth/me` | Bearer | Profil pengguna aktif |
| POST | `/api/auth/logout` | Bearer | Logout sisi client; hapus token dari client |
| GET | `/api/categories` | Public | Daftar kategori |
| GET | `/api/destinations` | Public | Daftar destinasi |
| GET | `/api/providers` | Public | Daftar provider |
| GET | `/api/adventure-programs` | Public | Daftar program dengan relasi |
| POST/GET/PUT/PATCH/DELETE | `/api/categories` | Tulis: Bearer | CRUD kategori |
| POST/GET/PUT/PATCH/DELETE | `/api/destinations` | Tulis: Bearer | CRUD destinasi |
| POST/GET/PUT/PATCH/DELETE | `/api/providers` | Tulis: Bearer | CRUD provider |
| POST/GET/PUT/PATCH/DELETE | `/api/adventure-programs` | Tulis: Bearer | CRUD program; create wajib upload gambar |
| GET/POST/PUT/PATCH/DELETE | `/api/bookings` | Bearer | CRUD booking; customer hanya melihat booking sendiri |

Route `show` untuk resource dapat diakses publik untuk katalog, sedangkan operasi tulis dilindungi JWT. Booking seluruhnya dilindungi JWT.

### Contoh alur Postman

1. `POST http://127.0.0.1:8000/api/auth/login`, Body → raw → JSON:

```json
{"email":"admin@explorehub.test","password":"password"}
```

2. Salin nilai `token` dari response. Untuk endpoint terlindungi, pilih Authorization → Bearer Token dan tempel token.
3. Untuk membuat program, gunakan `POST /api/adventure-programs`, Body → form-data. Field teks: `category_id`, `destination_id`, `provider_id`, `title`, `slug`, `description`, `price`, `rating`, `reviews_count`, `duration`, `difficulty`, `status`, `facilities[0]`. Field `image` harus bertipe **File**.
4. Gambar harus JPG/JPEG/PNG/WEBP dan maksimal 2048 KB. Jika validasi gagal, Laravel mengembalikan HTTP 422.
5. Path tersimpan di kolom `image`, contoh `programs/namafile.jpg`; file fisik ada di `storage/app/public/programs`. URL publik menggunakan `/storage/...` setelah `storage:link`.

## Contoh response

`GET /api/adventure-programs` mengembalikan data paginated JSON, termasuk `category`, `destination`, `provider`, `image`, dan `image_url`. Untuk error validasi, Laravel mengirim status 422 dan daftar `errors`.

## Halaman dan aset lama

- `public/explorehub/legacy-index.html` — landing page frontend lama.
- `public/explorehub/legacy-booking.html` — halaman Booking lama.
- `public/explorehub/assets/` — CSS, JavaScript, peta, dan dataset asli.
- `legacy-php-classes/` dan `legacy-docs/` — artefak OOP/SSR yang sudah ada sebelum Laravel.

Backend Laravel baru tidak menghapus atau menimpa implementasi lama. Halaman utama Laravel `/` adalah katalog Blade yang membaca data dari MySQL.

## Troubleshooting

- `could not find driver`: aktifkan `extension=pdo_mysql` di `php.ini`, restart terminal/web server.
- `Unknown database`: buat database `explorehub` di phpMyAdmin.
- `No application encryption key`: jalankan `php artisan key:generate`.
- gambar 404: jalankan `php artisan storage:link`, pastikan file ada di `storage/app/public/programs`.
- route API tidak muncul: pastikan `routes/api.php` dan konfigurasi `bootstrap/app.php` ada, lalu jalankan `php artisan route:list --path=api`.
- token invalid: periksa `JWT_SECRET` dan login ulang setelah mengganti secret.

## Week 13 — CORS & API Integration

Konfigurasi CORS tersedia di `config/cors.php`. Atur `CORS_ALLOWED_ORIGINS` di `.env` untuk origin frontend, misalnya `http://localhost:5500,http://127.0.0.1:5500`. Frontend terpisah tersedia di folder `../frontend-week13/`; panduan lengkap menjalankan dan menguji integrasi ada di `../WEEK13-GUIDE.md`.
