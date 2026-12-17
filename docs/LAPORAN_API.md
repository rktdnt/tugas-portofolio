# Laporan Hasil Latihan Mandiri — Praktikum API (Pertemuan 12)

- **Nama:** Raya Mahardika Ibrahim
- **Repositori GitHub:** https://github.com/rktdnt/tugas-portofolio
- **Postman Collection:** [`docs/tugas-portofolio-api.postman_collection.json`](tugas-portofolio-api.postman_collection.json)
- **Laporan Word (.docx):** [`docs/Laporan_Praktikum_Pertemuan12_API.docx`](Laporan_Praktikum_Pertemuan12_API.docx)

---

## 1. Unit 1: Implementasi API Pihak Ketiga

### A. Banner Cuaca Jakarta (Open-Meteo API) dengan Penanganan Offline

Pada halaman utama (`/`), `PortfolioController::fetchJakartaWeather()` mengambil data suhu dan kecepatan angin Jakarta (`latitude=-6.21`, `longitude=106.85`) dari Open-Meteo dengan `Http::timeout(4)` dan `try/catch` sehingga aplikasi tetap berjalan normal ketika API tidak dapat dijangkau (mode offline).

**Screenshot Antarmuka (`/`):**

![Banner Cuaca Jakarta di Halaman Utama](screenshots/01-home-weather-banner.png)

**Source Code (`app/Http/Controllers/PortfolioController.php`):**

```php
private function fetchJakartaWeather(): ?array
{
    try {
        $response = Http::timeout(4)->get('https://api.open-meteo.com/v1/forecast', [
            'latitude' => -6.21,
            'longitude' => 106.85,
            'current' => 'temperature_2m,wind_speed_10m',
        ]);

        if (! $response->successful()) {
            return null;
        }

        $temperature = $response->json('current.temperature_2m');
        if ($temperature === null) {
            return null;
        }

        return [
            'temperature' => $temperature,
            'wind_speed' => $response->json('current.wind_speed_10m'),
        ];
    } catch (Throwable) {
        return null;
    }
}
```

### B. Dropdown Bertingkat Provinsi & Kota/Kabupaten (API Wilayah Indonesia)

Pada halaman kontak (`/kontak`), `ContactController::create()` memuat daftar provinsi dari `WilayahController::fetchProvinces()`. Ketika pengguna memilih provinsi, JavaScript memanggil endpoint internal `/wilayah/kota/{provinceId}` yang diteruskan oleh `WilayahController::cities()` ke API Wilayah Indonesia.

**Screenshot Antarmuka (`/kontak`):**

![Dropdown Provinsi dan Kota di Halaman Kontak](screenshots/02-kontak-wilayah-indonesia.png)

**Source Code (`app/Http/Controllers/WilayahController.php`):**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Throwable;

class WilayahController extends Controller
{
    private const BASE_URL = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    public static function fetchProvinces(): array
    {
        try {
            $response = Http::timeout(5)->get(self::BASE_URL.'/provinces.json');

            return $response->successful() && is_array($response->json())
                ? $response->json()
                : [];
        } catch (Throwable) {
            return [];
        }
    }

    public function cities(string $provinceId): JsonResponse
    {
        if (! ctype_digit($provinceId)) {
            return response()->json([]);
        }

        try {
            $response = Http::timeout(5)->get(self::BASE_URL."/regencies/{$provinceId}.json");

            return response()->json(
                $response->successful() && is_array($response->json()) ? $response->json() : []
            );
        } catch (Throwable) {
            return response()->json([]);
        }
    }
}
```

---

## 2. Unit 2 & 3: Membangun REST API, Pencarian (`?search=`), & API Explorer

### A. Routing & Endpoint REST API (`routes/api.php`)

```php
<?php

use App\Http\Controllers\Api\PortfolioApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('')->name('api.')->group(function (): void {
    Route::get('/portfolio', [PortfolioApiController::class, 'summary'])->name('portfolio');
    Route::get('/profile', [PortfolioApiController::class, 'profile'])->name('profile');
    Route::get('/projects', [PortfolioApiController::class, 'projects'])->name('projects.index');
    Route::get('/projects/{project}', [PortfolioApiController::class, 'showProject'])->name('projects.show');
    Route::get('/skills', [PortfolioApiController::class, 'skills'])->name('skills.index');
    Route::get('/educations', [PortfolioApiController::class, 'educations'])->name('educations.index');
    Route::get('/experiences', [PortfolioApiController::class, 'experiences'])->name('experiences.index');
    Route::post('/contact', [PortfolioApiController::class, 'storeContact'])->name('contact.store');
});
```

### B. Screenshot Antarmuka API Explorer (`/api-explorer`)

1. **`GET /api/portfolio` (HTTP 200 OK):**
   ![API Explorer GET /api/portfolio 200 OK](screenshots/03-api-explorer-get-portfolio-200.png)

2. **`GET /api/projects?search=API` (HTTP 200 OK):**
   ![API Explorer GET /api/projects?search=API 200 OK](screenshots/04-api-explorer-projects-search-200.png)

3. **`POST /api/contact` Validasi Gagal (HTTP 422 Unprocessable Content):**
   ![API Explorer POST /api/contact 422](screenshots/05-api-explorer-post-contact-422.png)

4. **`POST /api/contact` Berhasil Disimpan (HTTP 201 Created):**
   ![API Explorer POST /api/contact 201](screenshots/06-api-explorer-post-contact-201.png)

### C. Pengujian Otomatis (`php artisan test`)

Seluruh 23 test case (142 assertions) pada `tests/Feature/` lulus, mencakup:
- Endpoint `/api/portfolio`, `/api/profile`, `/api/projects` (filter & `?search=`), `/api/projects/{project}`, `/api/skills`, `/api/educations`, `/api/experiences`, dan `/api/contact` (`422` & `201`).
- Halaman `/api-explorer`.
- Banner cuaca Open-Meteo pada `/` beserta fallback mode offline.
- Dropdown Provinsi & endpoint `/wilayah/kota/{provinceId}` pada `/kontak` beserta fallback offline.
