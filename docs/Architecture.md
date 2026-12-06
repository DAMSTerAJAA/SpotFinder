# SpotFinder — Arsitektur

> Ringkas dan dapat ditindaklanjuti. Detail per lapisan ada di Phase 4/5/6.

---

## 1. Gambaran sistem

```mermaid
flowchart LR
    U[Pengguna<br/>Android app] -->|HTTPS / JSON<br/>Bearer token| API[Laravel REST API<br/>/api/v1]
    A[Admin<br/>browser] -->|HTTPS / session<br/>CSRF| WEB[Laravel web routes<br/>/admin]
    API --> SVC[Services<br/>Rating / Review / Filter]
    WEB --> SVC
    SVC --> DB[(MySQL 8<br/>12 tabel domain)]
```

Aturan yang tidak boleh dilanggar:

1. Android **tidak pernah** terhubung ke MySQL.
2. Admin **tidak** memakai API JSON; hanya web route dengan session.
3. Semua perhitungan rating terjadi di server; Android hanya menampilkan.

---

## 2. Komponen

| Komponen | Teknologi | Tanggung jawab |
|---|---|---|
| Android app | Java 17, XML, Retrofit, LiveData | 12 layar, konsumsi API, state handling |
| REST API | Laravel 12, Sanctum | Auth token, tempat, review, favorit, meta |
| Admin dashboard | Laravel Blade, Bootstrap 5 | CRUD, moderasi, laporan, pengguna |
| Domain services | PHP | Rating aggregation, review write, filtering |
| Database | MySQL 8.4.6 (port 3307 lokal) / MariaDB 10.4 (cadangan) | Sumber kebenaran data |

---

## 3. Lapisan backend

```
Route → Middleware → FormRequest → Controller → Service → Model → DB
                                        ↳ Policy (ownership)
                                        ↳ ApiResponse (format)
```

| Lapisan | Contoh | Aturan |
|---|---|---|
| Route | `routes/api.php`, `routes/web.php` | prefix `/api/v1` dan `/admin` |
| Middleware | `auth:sanctum`, `not-blocked`, `admin` | otorisasi di server |
| FormRequest | `StoreReviewRequest`, `Admin\StorePlaceRequest` | semua validasi |
| Controller | `Api\V1\PlaceController`, `Admin\ReviewController` | tipis, tanpa logika bisnis |
| Service | `RatingService`, `ReviewService`, `PlaceFilterService` | logika bisnis, transaksi |
| Policy | `ReviewPolicy` | kepemilikan |
| Resource | `PlaceSummaryResource`, `ReviewResource` | bentuk JSON stabil |

---

## 4. Alur data kunci

### 4.1 Membaca daftar tempat (Home)

```
Android → GET /api/v1/places
  PlaceFilterService: active + filter + ORDER BY rating_average IS NULL,
                      rating_average DESC, reviews_count DESC, name
  → PlaceSummaryResource (rating & count dari cache places)
```

### 4.2 Menulis review

```
Android → POST /api/v1/places/{slug}/reviews (Bearer)
  StoreReviewRequest: minimal 1 aspek, skor 1..5, komentar 10..2000
  ReviewService::create (DB::transaction)
     ├─ cek review aktif yang sudah ada → tolak 422
     ├─ insert reviews (status=active)
     ├─ insert review_ratings (hanya aspek yang dipilih)
     ├─ insert review_points (pro/con)
     └─ RatingService::refreshPlace → update places.rating_* cache
  → 201 ReviewResource
```

### 4.3 Moderasi

```
Admin (session) → PATCH /admin/reviews/{id}/moderate {action, reason}
  ReviewService::moderate
     ├─ hide/restore/delete pada reviews
     ├─ insert moderation_logs (audit)
     └─ RatingService::refreshPlace
  → redirect + flash message
```

---

## 5. Model data (ringkas)

`users` —1:N→ `reviews` —1:N→ `review_ratings` ←N:1— `rating_aspects`
`places` —1:N→ `reviews`; `places` —N:M→ `facilities` (via `place_facilities`)
`reviews` —1:N→ `review_points`, `reports`, `moderation_logs`
`users` —N:M→ `places` (via `favorites`)

Detail kolom: `Database_Dictionary.md`.

---

## 6. Keputusan arsitektur penting

| Keputusan | ADR |
|---|---|
| Laravel 12 di PHP 8.2 | ADR-001 |
| MariaDB lokal, skema kompatibel MySQL 8 | ADR-002 |
| Cache rating di `places` | ADR-004 |
| Admin Blade + session | ADR-005 |
| AGP 9.4.1 / Gradle 9.6 / SDK 37 | ADR-006 |
| Build Android dari salinan lokal | ADR-007 |

---

## 7. Batasan yang disengaja (MVP)

- Tanpa GPS/peta; lokasi berupa alamat teks + label area.
- Tanpa upload foto; selalu placeholder.
- Tanpa notifikasi, chat, pembayaran, rekomendasi ML.
- Satu review per pengguna per tempat (edit, bukan tambah).
- Tidak ada antrean persetujuan review; moderasi pascapublikasi.

---

## 8. Kesiapan produksi (belum dilakukan)

| Item | Status |
|---|---|
| HTTPS/TLS | belum (lokal HTTP) |
| `APP_DEBUG=false`, `APP_ENV=production` | belum |
| Queue worker untuk job async | belum (sync) |
| Backup database terjadwal | belum |
| Monitoring & log aggregation | belum |
| Rate limit API global | belum (hanya login admin) |

Checklist ada di `Deployment_Guide.md`.
