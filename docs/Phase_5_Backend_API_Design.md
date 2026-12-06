# SpotFinder — Phase 5: Backend & API Design

> **Status:** Final 1.0 (diimplementasikan & diuji)
> **Tanggal:** 5 Desember 2026
> **Lokasi proyek:** `backend/spotfinder-backend`
> **Stack:** PHP 8.2.12, Laravel 12.75, Sanctum 4.5, MySQL/MariaDB, Blade + Bootstrap 5

---

## 1. Arsitektur backend

```
Android (Retrofit)  ─┐
                     ├─►  routes/api.php (prefix /api/v1)  ─►  Controllers (Api\V1)
Admin browser        ─┘                                        │
                     └─►  routes/web.php (prefix /admin)  ─►  Controllers (Admin)
                                                               │
                                                    ┌──────────┴──────────┐
                                                    │ Form Requests      │ validasi
                                                    │ Services           │ business logic
                                                    │ Policies           │ otorisasi
                                                    │ Models (Eloquent)  │ relasi
                                                    │ API Resources      │ format JSON
                                                    └──────────┬──────────┘
                                                               ▼
                                                            MySQL
```

Prinsip yang dipatuhi (`AGENTS.md` §5):

- Controller hanya mengoordinasikan HTTP; logika rating/review berada di `App\Services`.
- Validasi di `FormRequest` (API & admin), bukan di controller.
- Otorisasi kepemilikan review di `App\Policies\ReviewPolicy`.
- Format JSON seragam dari `App\Http\Responses\ApiResponse`.
- Penulisan multi-tabel dibungkus `DB::transaction`.

---

## 2. Struktur direktori (yang relevan)

```text
backend/spotfinder-backend/
├── app/
│   ├── Exceptions/ReviewAlreadyExistsException.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php                (AuthorizesRequests + ValidatesRequests)
│   │   │   ├── Api/V1/{Auth,Place,Review,Favorite,Report,Meta}Controller.php
│   │   │   └── Admin/{Auth,Dashboard,Place,Category,Facility,Review,Report,User}Controller.php
│   │   ├── Middleware/{EnsureUserIsAdmin,EnsureUserIsNotBlocked}.php
│   │   ├── Requests/Api/*.php
│   │   ├── Requests/Admin/*.php
│   │   ├── Resources/{User,PlaceSummary,PlaceDetail,Review}Resource.php
│   │   └── Responses/ApiResponse.php
│   ├── Models/{User,Category,Place,Facility,PlaceFacility,RatingAspect,Review,ReviewRating,ReviewPoint,Favorite,Report,ModerationLog}.php
│   ├── Policies/ReviewPolicy.php
│   └── Services/{RatingService,ReviewService,PlaceFilterService}.php
├── bootstrap/app.php            (routing api, alias middleware, render error JSON)
├── database/
│   ├── migrations/              (12 tabel domain + Sanctum + framework)
│   └── seeders/                 (aspek, kategori, fasilitas, user, tempat, review)
├── resources/views/admin/       (Blade + Bootstrap 5)
├── routes/{api,web}.php
└── tests/Feature/*.php          (57 test)
```

Perubahan struktur dari `AGENTS.md` §6: proyek Laravel berada di `backend/spotfinder-backend/` sesuai instruksi; tidak ada folder `public/` terpisah.

---

## 3. Instalasi & konfigurasi (ringkas)

Langkah lengkap ada di `docs/Setup_Guide_Windows.md`.

```bash
cd backend/spotfinder-backend
php C:/Users/<user>/composer.phar install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

`.env` penting:

```dotenv
APP_NAME="SpotFinder"
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=mysql
DB_DATABASE=spotfinder
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
```

`.env.example` memuat placeholder aman (tanpa kredensial nyata).

---

## 4. Migrasi

Urutan migration (lihat `Phase_4` §3). Yang perlu dicatat:

- `users` dimodifikasi pada migration bawaan (kolom `role`, `is_blocked`, `blocked_at`).
- CHECK constraint rating ditambahkan via `DB::statement` setelah `review_ratings` dibuat, sehingga berlaku juga di MySQL 8.
- Cache rating ditambahkan pada migration terpisah `..._add_rating_cache_to_places`.

Perintah yang sudah dijalankan dan lulus:

```bash
php artisan migrate:fresh --seed
```

---

## 5. Model dan relasi

| Model | Relasi penting |
|---|---|
| `User` | `reviews()`, `favorites()`, `reports()`, `isAdmin()`, `isBlocked()` |
| `Place` | `category()`, `facilities()` (pivot `place_facilities` + status), `placeFacilities()`, `reviews()`, `activeReviews()`, scope `active()`, `orderedByRating()` |
| `Review` | `user()`, `place()`, `ratings()`, `points()`, `reports()`, `moderator()`, scope `active()`/`hidden()`, `SoftDeletes` |
| `ReviewRating` | `review()`, `aspect()` |
| `ReviewPoint` | `review()` |
| `Facility` | `places()`, `placeFacilities()` |
| `Category` | `places()` |
| `Favorite` / `Report` / `ModerationLog` | relasi ke `User`/`Place`/`Review` |

Route model binding untuk `Place` memakai **`slug`** (`getRouteKeyName()`), bukan id.

---

## 6. Services

### 6.1 `RatingService`

- `overallForPlace(int $placeId): ?float` — mean dari mean tiap review.
- `aspectScores(int $placeId): array` — semua aspek aktif; `score=null` bila belum ada penilaian.
- `activeReviewCount(int $placeId): int`
- `refreshPlace(Place $place)` — tulis cache `rating_average`, `reviews_count`, `rating_updated_at`.
- `refreshAll(): int` — dipakai seeder & command perbaikan.

### 6.2 `ReviewService`

- `create(User, Place, array): Review` — transaksi: buat/pulihkan review, tulis ratings + points, refresh cache. Melempar `ReviewAlreadyExistsException` bila sudah ada review aktif.
- `update(Review, array): Review` — mengganti seluruh set rating/poin.
- `delete(Review): void` — soft delete + refresh cache.
- `moderate(Review, User $admin, string $action, ?string $reason): Review` — `hide`/`restore`/`delete`, menulis `moderation_logs`, refresh cache.

### 6.3 `PlaceFilterService`

Membangun query daftar tempat: pencarian (`name/description/address`), kategori, rentang harga, fasilitas (hanya `available`), dan sorting (`rating` default, `price_asc`, `price_desc`, `name_asc`, `rating_asc`).

---

## 7. Autentikasi & otorisasi

| Area | Mekanisme |
|---|---|
| API Android | Sanctum personal access token (`Authorization: Bearer …`) |
| Admin web | Session guard `web` + login form; rate limit 5 percobaan/menit/IP |
| Middleware | `auth:sanctum`, `not-blocked` (API), `auth`, `admin` (web) |
| Kepemilikan review | `ReviewPolicy::update/delete` → hanya pemilik; admin tidak mengedit review lewat API |
| Blokir akun | Login ditolak (`403`), token dicabut saat blokir, middleware mencabut token aktif bila masih dipakai |

Tidak ada endpoint admin di API JSON. Admin memakai web route sehingga token Android tidak bisa dipakai untuk aksi admin.

---

## 8. Daftar endpoint (ringkas)

Kontrak detail ada di `docs/API_Contract.md`. Ringkasan:

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/api/v1/auth/register` | publik |
| POST | `/api/v1/auth/login` | publik |
| POST | `/api/v1/auth/logout` | token |
| GET | `/api/v1/auth/me` | token |
| GET | `/api/v1/places` | publik (q, category, price, facilities, sort, page) |
| GET | `/api/v1/places/{slug}` | publik |
| GET | `/api/v1/places/{slug}/reviews` | publik |
| POST | `/api/v1/places/{slug}/reviews` | token |
| PUT/PATCH | `/api/v1/reviews/{id}` | token + pemilik |
| DELETE | `/api/v1/reviews/{id}` | token + pemilik |
| GET | `/api/v1/me/reviews` | token |
| POST | `/api/v1/reviews/{id}/report` | token |
| GET | `/api/v1/favorites` | token |
| POST/DELETE | `/api/v1/favorites/{slug}` | token |
| GET | `/api/v1/meta/{categories,facilities,aspects}` | publik |

---

## 9. Validasi

| Request | Aturan utama |
|---|---|
| `RegisterRequest` | name 2–80; email unik; password ≥ 8 + confirmed |
| `LoginRequest` | email valid; password wajib |
| `StoreReviewRequest` | ratings array ≥ 1; key aspek aktif; skor integer 1–5; comment 10–2000; pros/cons ≤ 5 item × 255 |
| `StoreReportRequest` | reason enum; details ≤ 500 |
| `Admin\StorePlaceRequest` | name/address wajib; `price_max ≥ price_min`; status enum; fasilitas enum tri-state |
| `Admin\StoreCategoryRequest` / `StoreFacilityRequest` | nama unik (mengabaikan record yang sedang diedit) |

Pesan validasi berbahasa Indonesia pada aturan yang penting bagi pengguna.

---

## 10. Penanganan error

`bootstrap/app.php` memetakan exception ke amplop JSON untuk request `api/*`:

| Exception | Status | Pesan |
|---|---|---|
| `ValidationException` | 422 | "Data yang dikirim tidak valid." + `errors` |
| `AuthenticationException` | 401 | "Silakan login terlebih dahulu." |
| `AuthorizationException` / `AccessDeniedHttpException` | 403 | "Kamu tidak berhak melakukan tindakan ini." |
| `ReviewAlreadyExistsException` | 422 | Pesan spesifik duplikasi review |
| `ModelNotFoundException` / `NotFoundHttpException` | 404 | "Data tidak ditemukan." |
| `ThrottleRequestsException` | 429 | "Terlalu banyak permintaan…" |

Stack trace hanya muncul saat `APP_DEBUG=true` di lingkungan lokal; produksi memakai `APP_DEBUG=false`.

---

## 11. Dashboard admin (Blade)

| Halaman | Route | Fungsi |
|---|---|---|
| Login | `/admin/login` | Session login, hanya role admin |
| Ringkasan | `/admin` | Statistik tempat/review/laporan + review terbaru |
| Tempat | `/admin/places` | Tabel + filter status; form tambah/ubah dengan fasilitas tri-state |
| Nonaktifkan | `PATCH /admin/places/{slug}/deactivate` | Konfirmasi; tempat hilang dari API publik |
| Kategori | `/admin/categories` | CRUD; tolak hapus bila masih dipakai |
| Fasilitas | `/admin/facilities` | CRUD |
| Moderasi review | `/admin/reviews`, `/admin/reviews/{id}` | Filter aktif/tersembunyi/terhapus; aksi wajib alasan; riwayat moderasi |
| Laporan | `/admin/reports` | Ubah status laporan |
| Pengguna | `/admin/users` | Cari, blokir/aktifkan (tidak bisa blokir diri sendiri) |

Semua route dilindungi `auth` + `admin`. Pengguna biasa yang mengetik URL langsung mendapat `403`.

---

## 12. Postman

Koleksi: `postman/SpotFinder_API.postman_collection.json`

- Variabel `base_url` = `http://127.0.0.1:8000/api/v1`.
- Request login menyimpan token ke variabel koleksi secara otomatis (script test).
- Folder: Auth, Places, Reviews, Favorites, Meta.

---

## 13. Bukti eksekusi

| Perintah | Hasil |
|---|---|
| `php artisan migrate:fresh --seed` | 17 migrasi + 6 seeder DONE |
| `php artisan test` | **57 test lulus, 175 assertion** |
| `curl /api/v1/places` | 200, data terurut sesuai aturan Home |
| `curl POST /api/v1/places/{slug}/reviews` (token) | 201, rating tempat berubah |
| `curl POST` review kedua | 422 duplikat |

Detail hasil per skenario ada di `Phase_7_Testing_Evaluation.md`.
