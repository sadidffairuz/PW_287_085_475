# Batu Rafting: Re-engineering Website

Re-engineering website [baturafting.co.id](https://baturafting.co.id/) menjadi aplikasi web **PHP (OOP + MVC)** dengan tampilan clean modern dan panel admin. **Tanpa database**: data disimpan sebagai file JSON, jadi langsung bisa dijalankan dan diisi lewat halaman admin.

## Cara menjalankan

Syarat: **PHP 8.0 atau lebih baru** (cek dengan `php -v`).

**Opsi 1: PHP built-in server (paling mudah, cocok untuk VS Code)**
1. Buka folder ini di VS Code, lalu buka Terminal (`` Ctrl+` ``).
2. Jalankan:
   ```
   php -S localhost:8000 -t public
   ```
   (atau klik dua kali `jalankan.bat` di Windows / jalankan `./jalankan.sh` di Mac/Linux)
3. Buka http://localhost:8000

**Opsi 2: XAMPP / Laragon**
1. Salin folder ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Pastikan `mod_rewrite` aktif dan `AllowOverride All`.
3. Buka `http://localhost/baturafting-reengineering/public/`

> Belum punya PHP? Pasang XAMPP atau Laragon (keduanya sudah termasuk PHP), atau unduh PHP dari php.net lalu tambahkan ke PATH.

## Akun admin (dummy)

- Alamat: `/admin`
- Username: `admin`
- Password: `admin123` (ubah di `app/config.php`)

## Fitur

**Publik:** beranda dengan alur trip interaktif, daftar paket (data dari API, filter & cari), detail paket + kalkulator harga + formulir booking, galeri dengan lightbox, artikel, kontak.

**Admin:** dashboard (statistik & grafik), CRUD paket / artikel / galeri, daftar booking + ubah status, pesan masuk, pengaturan situs, dan tombol **reset ke data dummy**.

## Struktur folder

```
public/            <- satu-satunya folder yang diakses browser
  index.php        <- front controller (semua request masuk ke sini)
  assets/          <- css, js, gambar
app/
  core/            <- Router, Controller, Model (dasar), Storage (JSON), Auth
  models/          <- Package, Article, GalleryItem, Booking, Message, Setting   (M)
  controllers/     <- HomeController, PackageController, ... dan admin/          (C)
  views/           <- layouts, partials, halaman publik & admin                  (V)
  helpers.php      <- fungsi prosedural (format rupiah, CSRF, flash, dll.)
  routes.php       <- daftar URL
storage/
  seed/            <- data dummy awal (jangan dihapus)
  data/            <- data yang sedang dipakai (dibuat otomatis dari seed)
docs/              <- product canvas & panduan tugas week 1-7
```

## Catatan teknis

- **Tanpa database:** `storage/data/*.json`. Hapus file di folder itu atau klik "Reset ke data dummy" di admin untuk mengembalikan data awal.
- **Keamanan dasar:** semua output di-escape (`e()`), formulir POST dilindungi token CSRF, area admin dilindungi session, login dibatasi 5 kali percobaan.
- **Gambar:** URL gambar mengarah ke file di website lama. Jika gagal dimuat (offline / diblokir), tampil gradasi + ikon kategori. Ganti URL gambar lewat admin.
- **Demo API:** buka `/paket?delay=2000` untuk melihat loading state, dan `/paket?error=1` untuk melihat error handling.

## Alur commit yang disarankan (satu commit per sprint)

```
git init
git add . && git commit -m "week 1: product canvas dan struktur repository"
# lalu commit bertahap sesuai docs/02-panduan-tugas-week-1-7.md
```
