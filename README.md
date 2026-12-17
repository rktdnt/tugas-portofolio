# Portofolio & Implementasi REST API (Laravel)

Repositori ini berisi aplikasi web portofolio berbasis **Laravel** yang dilengkapi dengan **REST API** serta antarmuka **API Explorer** (`/api-explorer`) untuk menguji endpoint secara interaktif langsung dari browser.

- **Link Repositori:** https://github.com/rktdnt/tugas-portofolio

## Daftar Endpoint REST API

| Method | Endpoint | Deskripsi |
| --- | --- | --- |
| `GET` | `/api/portfolio` | Ringkasan seluruh data portofolio (profil, proyek, skill, pendidikan, pengalaman) |
| `GET` | `/api/profile` | Data profil utama |
| `GET` | `/api/projects` | Daftar proyek (mendukung query `?featured=1`, `?kategori=...`, `?search=...`) |
| `GET` | `/api/projects/{project}` | Detail proyek berdasarkan ID |
| `GET` | `/api/skills` | Daftar skill (mendukung query `?kategori=spesialisasi\|metodologi`) |
| `GET` | `/api/educations` | Daftar riwayat pendidikan |
| `GET` | `/api/experiences` | Daftar pengalaman kerja & organisasi |
| `POST` | `/api/contact` | Mengirim pesan kontak baru ke basis data |

### Contoh Response (`GET /api/profile`)

```json
{
  "success": true,
  "message": "Data profil berhasil diambil.",
  "data": {
    "nama": "Raya Mahardika Ibrahim",
    "tagline": "Software Engineer • Backend Developer • AOSP Enthusiast",
    "domisili": "Jakarta, DKI Jakarta, ID"
  }
}
```

## Lokasi Source Code & Dokumentasi Praktikum

- **Laporan Hasil Latihan Mandiri (Markdown):** [`docs/LAPORAN_API.md`](docs/LAPORAN_API.md)
- **Laporan Hasil Latihan Mandiri (Word):** [`docs/Laporan_Praktikum_Pertemuan12_API.docx`](docs/Laporan_Praktikum_Pertemuan12_API.docx)
- **Postman Collection:** [`docs/tugas-portofolio-api.postman_collection.json`](docs/tugas-portofolio-api.postman_collection.json)
- **Screenshot Antarmuka:** [`docs/screenshots/`](docs/screenshots/)
- **Integrasi API Pihak Ketiga (Open-Meteo & Wilayah Indonesia):** `app/Http/Controllers/PortfolioController.php`, `app/Http/Controllers/WilayahController.php`, `app/Http/Controllers/ContactController.php`
- **Routing API:** `routes/api.php` dan `bootstrap/app.php`
- **Controller API:** `app/Http/Controllers/Api/PortfolioApiController.php`
- **Routing & Controller Web (API Explorer):** `routes/web.php` dan `app/Http/Controllers/PortfolioController.php`
- **Antarmuka API Explorer:** `resources/views/portfolio/api-explorer.blade.php`
- **Feature Tests:** `tests/Feature/PortfolioApiTest.php`

## Cara Menjalankan Secara Lokal & Mengambil Screenshot Interface

1. Pastikan dependensi terpasang dan environment sudah dikonfigurasi:
   ```bash
   composer install
   npm install && npm run build
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   ```
2. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
3. Buka halaman **API Explorer** di browser:
   ```
   http://127.0.0.1:8000/api-explorer
   ```
4. Pilih endpoint di panel kiri, klik **Kirim Request**, lalu ambil screenshot antarmuka beserta hasil JSON-nya.

## Menjalankan Pengujian

```bash
php artisan test tests/Feature/PortfolioApiTest.php
```
