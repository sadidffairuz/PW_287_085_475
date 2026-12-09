# ExploreHub — Panduan Week 13 (CORS & API Integration)

Week 13 melanjutkan proyek Week 9–12. Backend Laravel, database, endpoint REST API, JWT, dan upload gambar yang sudah ada tetap digunakan. Folder baru `frontend-week13/` adalah frontend khusus untuk menguji integrasi lintas origin.

## 1. Struktur tambahan

- `laravel/config/cors.php` — kebijakan CORS untuk endpoint API.
- `laravel/.env.example` — contoh daftar origin frontend yang diizinkan.
- `frontend-week13/index.html` — halaman katalog dan pengelolaan program.
- `frontend-week13/assets/app.js` — Fetch API, login JWT, GET, POST, PUT, DELETE.
- `frontend-week13/assets/style.css` — tampilan frontend.

## 2. Persiapan awal

Pastikan langkah Week 9–12 sudah dilakukan dan folder `laravel/` memiliki `.env`, `vendor/`, serta database `explorehub`.

Jika baru pertama kali menyiapkan project:

```powershell
cd laravel
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Buat database `explorehub` melalui phpMyAdmin. Periksa konfigurasi `.env`, terutama database dan `JWT_SECRET`. Tambahkan/cek konfigurasi CORS berikut:

```env
CORS_ALLOWED_ORIGINS=http://localhost:5500,http://127.0.0.1:5500,http://localhost:3000
```

Jalankan:

```powershell
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
```

Jika database sudah berisi data Week 9–12, jangan jalankan `migrate:fresh` karena perintah itu menghapus seluruh tabel dan data.

## 3. Jalankan backend Laravel

Buka terminal VS Code di folder `laravel` (folder yang memiliki file `artisan`), kemudian jalankan:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Biarkan terminal ini tetap berjalan. API berada di `http://127.0.0.1:8000/api`.

## 4. Jalankan frontend terpisah untuk menguji CORS

1. Buka folder utama `ExploreHub-Week9-12` di VS Code.
2. Pastikan ekstensi **Live Server** tersedia. Jika belum, instal ekstensi Live Server dari Extensions VS Code.
3. Buka `frontend-week13/index.html`.
4. Klik kanan dan pilih **Open with Live Server**.
5. Pastikan alamat browser menggunakan `http://127.0.0.1:5500` atau `http://localhost:5500`.
6. Di halaman ExploreHub, Base URL API tetap `http://127.0.0.1:8000`.
7. Klik **Hubungkan & Muat Data**.

Frontend dan API sekarang menggunakan port berbeda (5500 dan 8000). Karena origin berbeda, browser menjalankan pemeriksaan CORS. Jangan membuka file HTML dengan `file://` untuk pengujian ini.

## 5. Uji GET — Read

Saat halaman dibuka, frontend meminta:

```http
GET http://127.0.0.1:8000/api/adventure-programs
Accept: application/json
```

Data JSON dari Laravel ditampilkan sebagai kartu program. Tombol **Refresh** mengulangi request GET. Kategori dan destinasi juga dimuat dari `/api/categories` dan `/api/destinations` untuk pilihan form.

## 6. Uji JWT Authentication

Akun demo dari seeder:

| Role | Email | Password |
|---|---|---|
| Admin | admin@explorehub.test | password |
| Customer | customer@explorehub.test | password |

Login menggunakan akun admin. Laravel mengembalikan JWT. Frontend menyimpan token demo pada `localStorage` browser dan mengirimkannya pada request protected dengan header:

```http
Authorization: Bearer <token>
```

Penyimpanan token di localStorage digunakan untuk demonstrasi pembelajaran. Aplikasi produksi sebaiknya menerapkan strategi penyimpanan token yang lebih aman.

## 7. Uji CRUD

Setelah login sebagai admin, tombol pengelolaan aktif.

- **Create:** klik Tambah program, isi data, pilih kategori, destinasi, dan gambar. Gambar wajib untuk program baru (JPG/JPEG/PNG/WEBP, maksimal 2 MB). Frontend mengirim `POST /api/adventure-programs` menggunakan `FormData`.
- **Read:** daftar program ditampilkan dari `GET /api/adventure-programs`.
- **Update:** klik Edit. Perubahan dikirim sebagai `POST` dengan field `_method=PUT` dan `FormData` agar upload gambar tetap dapat diproses PHP/Laravel. Laravel memprosesnya sebagai `PUT`.
- **Delete:** klik Hapus dan konfirmasi. Frontend mengirim `DELETE /api/adventure-programs/{id}`.

Operasi tulis membutuhkan JWT. Jika muncul HTTP 401, login ulang. Jika muncul HTTP 422, periksa pesan validasi (misalnya gambar wajib ketika membuat program, slug harus unik, dan kategori/destinasi harus valid).

## 8. Cara membuktikan CORS

1. Buka Developer Tools browser (F12) → tab **Network**.
2. Muat ulang frontend atau klik Hubungkan & Muat Data.
3. Pilih request ke `127.0.0.1:8000`.
4. Periksa Response Headers. Untuk origin yang diizinkan, response memuat `Access-Control-Allow-Origin` dengan origin frontend.
5. Request dengan header `Authorization` atau `Content-Type` tertentu dapat diawali request `OPTIONS` (preflight).
6. Untuk uji penolakan, ubah sementara `CORS_ALLOWED_ORIGINS` pada `.env` agar tidak memuat origin frontend, lalu jalankan `php artisan config:clear` dan refresh. Browser akan menampilkan CORS error. Kembalikan daftar origin yang benar setelah pengujian.

CORS bukan autentikasi. Endpoint yang dilindungi tetap memerlukan JWT dan middleware Laravel.

## 9. Pengujian otomatis

Dari folder `laravel` jalankan:

```powershell
php artisan test
```

Test Week 13 menambahkan pemeriksaan response CORS dan preflight untuk origin `http://localhost:5500`. Jika konfigurasi origin diubah, sesuaikan juga origin pada test.

## 10. Bukti demo/presentasi

Tunjukkan urutan berikut:

1. Laravel berjalan pada port 8000 dan frontend pada port 5500.
2. GET berhasil dan kartu program tampil dari database.
3. DevTools Network memperlihatkan header CORS.
4. Login admin berhasil dan token JWT diterima.
5. Tambah program (POST), edit program (PUT), lalu hapus program (DELETE).
6. Protected request mengirim `Authorization: Bearer`.
7. `php artisan test` berhasil dan perubahan sudah di-commit/push ke repository.

## Troubleshooting singkat

- **CORS error:** pastikan origin di address bar persis tercantum di `CORS_ALLOWED_ORIGINS`, jalankan `php artisan config:clear`, dan refresh browser.
- **Failed to fetch:** pastikan Laravel aktif, Base URL benar, dan frontend dibuka melalui Live Server.
- **401 Unauthorized:** login kembali untuk memperoleh JWT baru.
- **422 Unprocessable Content:** baca pesan validasi; periksa slug, relasi kategori/destinasi, dan file gambar.
- **Gambar tidak muncul:** pastikan `php artisan storage:link` sudah dijalankan.
- **API 404:** jalankan `php artisan route:list --path=api` dari folder `laravel`.
