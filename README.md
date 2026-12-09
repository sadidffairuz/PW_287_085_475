# ExploreHub — Penyelesaian Week 9 sampai Week 13

Paket lanjutan dari proyek ExploreHub. Folder `laravel/` adalah backend Laravel 12; folder `apps/explorehub/` mempertahankan proyek sumber; folder `frontend-week13/` menambahkan frontend untuk integrasi REST API lintas origin.

## Mulai dari sini

1. Baca [`INSTALL-WINDOWS.md`](INSTALL-WINDOWS.md) untuk instalasi PHP/XAMPP, Composer, database, VS Code, dan Postman.
2. Ikuti [`WEEK13-GUIDE.md`](WEEK13-GUIDE.md) untuk menjalankan backend Laravel dan frontend Week 13.
3. Buka folder `laravel/` di VS Code untuk menjalankan perintah Artisan.
4. Buka `frontend-week13/index.html` menggunakan Live Server agar frontend dan API berjalan pada origin berbeda dan CORS dapat diuji.

## Status isi paket

- Week 9: migrations, enam tabel domain, Eloquent Models dan relationships, seed data, CRUD API, API Resources.
- Week 10: controllers, API routes, request validation, JSON responses, pagination dan error 422.
- Week 11: JWT HS256, register/login, Bearer token, JWT middleware dan endpoint profil.
- Week 12: migration kolom `image`, upload file, validasi image maksimal 2048 KB, public storage, path database, tampilan gambar di Blade.
- Week 13: konfigurasi CORS, frontend terpisah, Fetch API GET, POST FormData, PUT method spoofing, DELETE, JWT Bearer, tampilan katalog dan pengujian CORS.

**Catatan:** `vendor/`, `.env`, dan database lokal tidak dibundel. Jalankan `composer install`, atur `.env`, dan siapkan MySQL pada laptop. Runtime Laravel, migration, koneksi database, pengujian browser, serta push Git tetap perlu dilakukan di laptop.
