# SpotFinder — Database Dictionary

> Pendamping `Phase_4_Database_Design.md`. Tipe kolom mengikuti migration Laravel (MySQL/MariaDB).
> Semua tabel memakai InnoDB, `utf8mb4_unicode_ci`, primary key `BIGINT UNSIGNED AUTO_INCREMENT` kecuali disebut lain.

---

## 1. `users`

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | bigint unsigned | no | auto | PK |
| `name` | varchar(255) | no | — | Nama tampilan |
| `email` | varchar(255) | no | — | **UNIQUE**, dipakai login |
| `email_verified_at` | timestamp | yes | null | Tidak dipakai pada MVP |
| `password` | varchar(255) | no | — | Hash bcrypt |
| `role` | enum('user','admin') | no | `user` | Index |
| `is_blocked` | tinyint(1) | no | 0 | Index; blokir login API |
| `blocked_at` | timestamp | yes | null | Waktu blokir |
| `remember_token` | varchar(100) | yes | null | Session web |
| `created_at`, `updated_at` | timestamp | yes | null | |

## 2. `categories`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | no | PK |
| `name` | varchar(255) | no | **UNIQUE** |
| `slug` | varchar(255) | no | **UNIQUE**, dipakai filter API |
| `description` | varchar(255) | yes | |
| `created_at`, `updated_at` | timestamp | yes | |

## 3. `facilities`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | no | PK |
| `name` | varchar(255) | no | **UNIQUE** |
| `slug` | varchar(255) | no | **UNIQUE**, dipakai `facilities[]` di API |
| `icon` | varchar(255) | yes | Nama ikon (opsional) |
| `created_at`, `updated_at` | timestamp | yes | |

## 4. `places`

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | bigint unsigned | no | auto | PK |
| `category_id` | bigint unsigned | no | — | FK → `categories.id` (RESTRICT) |
| `name` | varchar(255) | no | — | Index |
| `slug` | varchar(255) | no | — | **UNIQUE**, route key API & admin |
| `description` | text | yes | null | |
| `address` | varchar(255) | no | — | Alamat teks (MVP tanpa peta) |
| `area` | varchar(255) | yes | null | Contoh: "Sekitar Kampus" |
| `price_min` | int unsigned | yes | null | Rupiah, estimasi |
| `price_max` | int unsigned | yes | null | ≥ `price_min` (validasi aplikasi) |
| `opening_hours` | varchar(255) | yes | null | Teks bebas |
| `status` | enum('active','inactive') | no | `active` | Index `(status, category_id)` |
| `rating_average` | decimal(3,2) | yes | null | **Cache** hasil `RatingService` |
| `reviews_count` | int unsigned | no | 0 | **Cache** jumlah review aktif |
| `rating_updated_at` | timestamp | yes | null | Kapan cache dihitung |
| `created_at`, `updated_at` | timestamp | yes | null | |

Index tambahan: `(price_min, price_max)`, `(rating_average, reviews_count)`.

## 5. `place_facilities`

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | bigint unsigned | no | auto | PK |
| `place_id` | bigint unsigned | no | — | FK → `places.id` CASCADE |
| `facility_id` | bigint unsigned | no | — | FK → `facilities.id` CASCADE |
| `status` | enum('available','unavailable','unknown') | no | `unknown` | Tri-state (BR-12) |
| `note` | varchar(255) | yes | null | Catatan admin |
| `created_at`, `updated_at` | timestamp | yes | | |

**UNIQUE** `(place_id, facility_id)`; index `(facility_id, status)`.

## 6. `rating_aspects`

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | bigint unsigned | no | auto | PK |
| `key` | varchar(255) | no | — | **UNIQUE**: `price`, `wifi`, `facility`, `comfort`, `cleanliness`, `atmosphere` |
| `name` | varchar(255) | no | — | Label Indonesia |
| `description` | varchar(255) | yes | null | |
| `sort_order` | smallint unsigned | no | 0 | Urutan tampil |
| `is_active` | tinyint(1) | no | 1 | Aspek nonaktif tidak muncul di form |
| `created_at`, `updated_at` | timestamp | yes | | |

## 7. `reviews`

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | bigint unsigned | no | auto | PK |
| `user_id` | bigint unsigned | no | — | FK → `users.id` CASCADE |
| `place_id` | bigint unsigned | no | — | FK → `places.id` CASCADE |
| `comment` | text | yes | null | 10–2000 karakter bila diisi |
| `status` | enum('active','hidden') | no | `active` | |
| `moderated_by` | bigint unsigned | yes | null | FK → `users.id` SET NULL |
| `moderation_reason` | varchar(255) | yes | null | Wajib diisi admin |
| `moderated_at` | timestamp | yes | null | |
| `created_at`, `updated_at` | timestamp | yes | | |
| `deleted_at` | timestamp | yes | null | **Soft delete** |

**UNIQUE** `(user_id, place_id)`. Index `(place_id, status, deleted_at)`, `(user_id, status)`.

> Karena UNIQUE tetap berlaku pada baris soft-deleted, membuat review baru untuk pasangan yang sama akan **memulihkan** baris lama (`ReviewService`), bukan menambah baris.

## 8. `review_ratings`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | no | PK |
| `review_id` | bigint unsigned | no | FK → `reviews.id` CASCADE |
| `rating_aspect_id` | bigint unsigned | no | FK → `rating_aspects.id` RESTRICT |
| `score` | tinyint unsigned | no | **CHECK 1..5** (`chk_review_ratings_score`) |
| `created_at`, `updated_at` | timestamp | yes | |

**UNIQUE** `(review_id, rating_aspect_id)`; index `(rating_aspect_id, score)`.
Aspek yang tidak dinilai = **tidak ada baris** (bukan skor 0).

## 9. `review_points`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | no | PK |
| `review_id` | bigint unsigned | no | FK → `reviews.id` CASCADE |
| `type` | enum('pro','con') | no | Kelebihan / kekurangan |
| `content` | varchar(255) | no | Satu poin per baris |
| `created_at`, `updated_at` | timestamp | yes | |

Index `(review_id, type)`.

## 10. `favorites`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | no | PK |
| `user_id` | bigint unsigned | no | FK → `users.id` CASCADE |
| `place_id` | bigint unsigned | no | FK → `places.id` CASCADE |
| `created_at`, `updated_at` | timestamp | yes | |

**UNIQUE** `(user_id, place_id)`.

## 11. `reports`

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| `id` | bigint unsigned | no | auto | PK |
| `review_id` | bigint unsigned | no | — | FK → `reviews.id` CASCADE |
| `reporter_id` | bigint unsigned | no | — | FK → `users.id` CASCADE |
| `reason` | enum('spam','abuse','off_topic','personal_info','other') | no | `other` | |
| `details` | text | yes | null | Maks 500 karakter |
| `status` | enum('open','reviewed','dismissed') | no | `open` | Index `(status, created_at)` |
| `handled_by` | bigint unsigned | yes | null | FK → `users.id` SET NULL |
| `handled_at` | timestamp | yes | null | |
| `created_at`, `updated_at` | timestamp | yes | | |

**UNIQUE** `(review_id, reporter_id)`.

## 12. `moderation_logs`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| `id` | bigint unsigned | no | PK |
| `admin_id` | bigint unsigned | no | FK → `users.id` RESTRICT |
| `review_id` | bigint unsigned | yes | FK → `reviews.id` CASCADE |
| `action` | enum('hide','restore','delete') | no | |
| `reason` | varchar(255) | yes | Alasan admin |
| `created_at` | timestamp | no | `useCurrent()`; tabel tanpa `updated_at` |

Index `(review_id, created_at)`, `(admin_id, created_at)`.

---

## 13. Tabel framework (tidak didokumentasikan rinci)

`personal_access_tokens` (Sanctum), `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`.

---

## 14. Query yang sering dipakai

```sql
-- Daftar tempat aktif, urutan Home
SELECT * FROM places WHERE status = 'active'
ORDER BY rating_average IS NULL, rating_average DESC, reviews_count DESC, name;

-- Pencarian + filter kategori
SELECT p.* FROM places p
JOIN categories c ON c.id = p.category_id
WHERE p.status = 'active' AND c.slug = 'cafe' AND p.name LIKE '%kopi%';

-- Tempat dengan WiFi tersedia
SELECT DISTINCT p.* FROM places p
JOIN place_facilities pf ON pf.place_id = p.id
JOIN facilities f ON f.id = pf.facility_id
WHERE p.status = 'active' AND f.slug = 'wifi' AND pf.status = 'available';

-- Review publik sebuah tempat
SELECT r.* FROM reviews r
WHERE r.place_id = 1 AND r.status = 'active' AND r.deleted_at IS NULL
ORDER BY r.created_at DESC;
```
