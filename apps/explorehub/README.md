# ExploreHub — Proyek Terpadu Pemrograman Web (Week 1–7 & Week 9–13)

**Satu aplikasi Laravel 13 utuh** yang menyatukan seluruh fitur **ExploreHub** dari sebelum UTS (Week 1–7: Beranda, Peta Leaflet, Booking) dan sesudah UTS (Week 9–13: Database, Eloquent, CRUD, Controller, Validation, RESTful API, JWT Auth, File Upload & Storage, serta Fetch API Integration + CORS).

Cukup jalankan **1 perintah** (`php artisan serve`) dan buka **`http://127.0.0.1:8000`**.

---

## 🧭 Daftar Halaman dalam Satu Aplikasi

| URL | Fungsi | Materi |
| --- | --- | --- |
| `/` | Beranda editorial ExploreHub + katalog program langsung dari database | Week 1–7 + Week 9–12 |
| `/program` | Manajemen Program (CRUD lengkap, pencarian, validasi, upload & preview gambar) | Week 9–12 |
| `/program/create` | Form tambah program + upload gambar (`required\|image\|max:2048`) | Week 9–12 |
| `/program/{id}` | Detail program + path database & URL publik gambar | Week 9–12 |
| `/program/{id}/edit` | Edit program + ganti gambar (opsional) | Week 9–12 |
| `/integrasi` | Halaman Integrasi API: Login JWT, uji `401`, CRUD `FormData` via `fetch()`, & Inspector HTTP/JSON | Week 11–13 |
| `/maps` | Peta eksplorasi interaktif Leaflet | Week 1–7 |
| `/booking` | Formulir reservasi & konfirmasi WhatsApp | Week 1–7 |

---

## 🔌 Daftar Endpoint REST API

| Method | Endpoint | Auth | Fungsi | Status Code |
| --- | --- | --- | --- | --- |
| `POST` | `/api/login` | Publik | Login & buat JWT Bearer Token | `200` / `401` / `422` |
| `GET` | `/api/me` | `jwt.auth` | Info user aktif dari token | `200` / `401` |
| `GET` | `/api/programs` | `jwt.auth` | Ambil semua program | `200` / `401` |
| `POST` | `/api/programs` | `jwt.auth` | Tambah program + gambar (`multipart/form-data`) | `201` / `401` / `422` |
| `GET` | `/api/programs/{id}` | `jwt.auth` | Detail 1 program | `200` / `401` / `404` |
| `PUT` / `PATCH` | `/api/programs/{id}` | `jwt.auth` | Update program (ganti gambar opsional) | `200` / `401` / `404` / `422` |
| `DELETE` | `/api/programs/{id}` | `jwt.auth` | Hapus program & file gambar di storage | `200` / `401` / `404` |

*(Konfigurasi **CORS** aktif di `config/cors.php` untuk origin `http://localhost:3000`, `127.0.0.1:3000`, `5173`, `8080`.)*

---

## 💻 Cara Menjalankan (Cukup 1 Terminal!)

```powershell
cd "D:\KULIAH\PEMROGRAMAN WEB\ExploreHub_Sprint02_Editorial_UnifiedTheme"
php artisan serve
```

Buka browser di **`http://127.0.0.1:8000`**.

### Akun Demo JWT Login (untuk `/integrasi` & `POST /api/login`)
- **Email:** `user@example.com`
- **Password:** `password`

> File asli tugas sebelum UTS (PHP MVC manual Week 1–7) tetap tersimpan aman di folder `_arsip_sebelum_uts/`.
