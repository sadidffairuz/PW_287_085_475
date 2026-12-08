# ExploreHub — Penyelesaian Week 9 sampai Week 12

Paket lanjutan dari ZIP proyek ExploreHub asli. Folder `laravel/` adalah backend Laravel 12; folder `apps/explorehub/` berisi proyek sumber asli yang tetap disertakan sebagai arsip agar aset, halaman Booking, kode OOP, dan dokumentasi awal tidak hilang.

## Mulai dari sini

1. Baca [`INSTALL-WINDOWS.md`](INSTALL-WINDOWS.md) untuk instalasi PHP/XAMPP, Composer, database, VS Code, dan Postman.
2. Buka folder `laravel/` di VS Code.
3. Jalankan `composer install`, salin `.env.example` menjadi `.env`, lalu ikuti perintah migration dan seeding pada panduan.
4. Gunakan collection Postman di `docs/ExploreHub-Week9-12.postman_collection.json` untuk menguji API.

## Status isi paket

- Week 9: enam tabel domain, migrations, Eloquent Models dan relationships, seed data, CRUD API, API Resources.
- Week 10: controllers, API routes, request validation, JSON responses, pagination dan error 422.
- Week 11: JWT HS256, register/login, Bearer token, JWT middleware dan endpoint profil.
- Week 12: migration penambahan kolom `image`, upload file, validasi image maksimal 2048 KB, public storage, path database, tampilan gambar di Blade.

**Catatan pengujian:** seluruh file PHP yang ditulis telah diperiksa dengan `php -l` (syntax check). Runtime Laravel, koneksi MySQL, Composer install, migration, dan request Postman tetap perlu dijalankan di laptop karena dependency/vendor dan database lokal tidak ikut dibundel dalam ZIP.
