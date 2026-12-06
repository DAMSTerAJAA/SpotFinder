# SpotFinder — Phase 4: Database Design

> **Status:** Final 1.0
> **Tanggal:** 5 Desember 2026
> **Prasyarat:** `AGENTS.md` §7, Phase 2 (FR/NFR), Phase 3 (UI states)
> **Engine:** MySQL 8.0.16+ / MariaDB 10.4+ (lihat ADR-002), InnoDB, `utf8mb4_unicode_ci`
> **Sumber kebenaran skema:** Laravel migrations (`backend/spotfinder-backend/database/migrations`)

---

## 1. Prinsip desain

1. **Server adalah satu-satunya pemilik data.** Android tidak pernah menyentuh tabel; semua akses lewat API.
2. **Riwayat tidak dihapus fisik.** Review memakai *soft delete*; tempat dinonaktifkan lewat `status`; tindakan moderasi dicatat di `moderation_logs`.
3. **Data tidak diketahui ≠ data negatif.** Status fasilitas membedakan `available`, `unavailable`, dan `unknown`; aspek tanpa penilaian disimpan sebagai *tidak ada baris* (bukan skor 0).
4. **Integritas ditegakkan database.** Unique, foreign key, dan CHECK constraint dipasang di skema, bukan hanya di validasi aplikasi.
5. **Agregat rating diturunkan.** `places.rating_average` dan `places.reviews_count` hanyalah cache yang selalu dihitung ulang dari `reviews` + `review_ratings` (ADR-004).

---

## 2. ERD

```mermaid
erDiagram
    users ||--o{ reviews : "menulis"
    users ||--o{ favorites : "menyimpan"
    users ||--o{ reports : "melaporkan"
    users ||--o{ moderation_logs : "admin melakukan"

    categories ||--o{ places : "mengelompokkan"
    places ||--o{ place_facilities : "memiliki"
    facilities ||--o{ place_facilities : "dipakai"
    places ||--o{ reviews : "menerima"
    places ||--o{ favorites : "disimpan"

    reviews ||--o{ review_ratings : "berisi"
    rating_aspects ||--o{ review_ratings : "dinilai pada"
    reviews ||--o{ review_points : "berisi"
    reviews ||--o{ reports : "dilaporkan"
    reviews ||--o{ moderation_logs : "dimoderasi"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "user|admin"
        boolean is_blocked
        timestamp blocked_at
    }
    places {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        text description
        string address
        string area
        uint price_min
        uint price_max
        string opening_hours
        enum status "active|inactive"
        decimal rating_average "cache"
        uint reviews_count "cache"
    }
    reviews {
        bigint id PK
        bigint user_id FK
        bigint place_id FK
        text comment
        enum status "active|hidden"
        bigint moderated_by FK
        string moderation_reason
        timestamp moderated_at
        timestamp deleted_at
    }
    review_ratings {
        bigint id PK
        bigint review_id FK
        bigint rating_aspect_id FK
        tinyint score "CHECK 1..5"
    }
    review_points {
        bigint id PK
        bigint review_id FK
        enum type "pro|con"
        string content
    }
    place_facilities {
        bigint id PK
        bigint place_id FK
        bigint facility_id FK
        enum status "available|unavailable|unknown"
        string note
    }
    rating_aspects {
        bigint id PK
        string key UK
        string name
        smallint sort_order
        boolean is_active
    }
    favorites {
        bigint id PK
        bigint user_id FK
        bigint place_id FK
    }
    reports {
        bigint id PK
        bigint review_id FK
        bigint reporter_id FK
        enum reason
        text details
        enum status "open|reviewed|dismissed"
        bigint handled_by FK
        timestamp handled_at
    }
    moderation_logs {
        bigint id PK
        bigint admin_id FK
        bigint review_id FK
        enum action "hide|restore|delete"
        string reason
        timestamp created_at
    }
    categories {
        bigint id PK
        string name UK
        string slug UK
        string description
    }
    facilities {
        bigint id PK
        string name UK
        string slug UK
        string icon
    }
```

---

## 3. Daftar tabel (12)

| # | Tabel | Migration | Keterangan |
|---|---|---|---|
| 1 | `users` | `0001_01_01_000000_create_users_table` | Ditambah `role`, `is_blocked`, `blocked_at` |
| 2 | `categories` | `2026_12_05_000001_create_categories_table` | |
| 3 | `facilities` | `2026_12_05_000002_create_facilities_table` | |
| 4 | `places` | `2026_12_05_000003_create_places_table` | + cache rating pada migration `...000012` |
| 5 | `place_facilities` | `2026_12_05_000004_create_place_facilities_table` | Pivot dengan status tri-state |
| 6 | `rating_aspects` | `2026_12_05_000005_create_rating_aspects_table` | 6 aspek aktif |
| 7 | `reviews` | `2026_12_05_000006_create_reviews_table` | Soft delete + status moderasi |
| 8 | `review_ratings` | `2026_12_05_000007_create_review_ratings_table` | CHECK `score BETWEEN 1 AND 5` |
| 9 | `review_points` | `2026_12_05_000008_create_review_points_table` | Menggantikan `review_pros`/`review_cons` |
| 10 | `favorites` | `2026_12_05_000009_create_favorites_table` | |
| 11 | `reports` | `2026_12_05_000010_create_reports_table` | |
| 12 | `moderation_logs` | `2026_12_05_000011_create_moderation_logs_table` | Audit moderasi |

Tabel pendukung framework (bukan domain): `personal_access_tokens` (Sanctum), `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`.

Rincian kolom ada di `docs/Database_Dictionary.md`.

---

## 4. Relasi dan perilaku foreign key

| Relasi | Kardinalitas | ON DELETE |
|---|---|---|
| `places.category_id → categories.id` | many-to-one | RESTRICT (kategori tidak boleh dihapus bila masih dipakai; ditegakkan juga di controller) |
| `place_facilities.place_id → places.id` | many-to-one | CASCADE |
| `place_facilities.facility_id → facilities.id` | many-to-one | CASCADE |
| `reviews.user_id → users.id` | many-to-one | CASCADE (menghapus akun menghapus review-nya — hanya dilakukan manual/admin) |
| `reviews.place_id → places.id` | many-to-one | CASCADE |
| `reviews.moderated_by → users.id` | many-to-one, nullable | SET NULL (jejak admin tidak memblokir penghapusan akun) |
| `review_ratings.review_id → reviews.id` | many-to-one | CASCADE |
| `review_ratings.rating_aspect_id → rating_aspects.id` | many-to-one | RESTRICT |
| `review_points.review_id → reviews.id` | many-to-one | CASCADE |
| `favorites.user_id/place_id` | many-to-one | CASCADE |
| `reports.review_id/reporter_id` | many-to-one | CASCADE |
| `reports.handled_by → users.id` | many-to-one, nullable | SET NULL |
| `moderation_logs.admin_id → users.id` | many-to-one | RESTRICT (audit tidak boleh yatim) |
| `moderation_logs.review_id → reviews.id` | many-to-one, nullable | CASCADE |

---

## 5. Constraint dan index

### 5.1 Unique

| Constraint | Alasan |
|---|---|
| `users.email` | Satu akun per email (FR-AUTH-02) |
| `places.slug` | URL/route stabil untuk detail tempat |
| `categories.name`, `categories.slug`, `facilities.name`, `facilities.slug` | Mencegah duplikasi master data |
| `reviews (user_id, place_id)` | Satu review per pengguna per tempat (AGENTS §4) |
| `review_ratings (review_id, rating_aspect_id)` | Satu skor per aspek per review |
| `favorites (user_id, place_id)` | Favorit idempoten |
| `place_facilities (place_id, facility_id)` | Satu status per fasilitas per tempat |
| `reports (review_id, reporter_id)` | Satu laporan per pengguna per review |
| `rating_aspects.key` | Kunci aspek stabil dipakai API |

### 5.2 CHECK

```sql
ALTER TABLE review_ratings
  ADD CONSTRAINT chk_review_ratings_score CHECK (score BETWEEN 1 AND 5);
```

Diuji: insert skor `0` dan `9` ditolak database (`tests/Feature/ConstraintTest.php`).

### 5.3 Index

| Tabel | Index | Dipakai untuk |
|---|---|---|
| `places` | `(status, category_id)` | Daftar tempat aktif per kategori |
| `places` | `(name)` | Pencarian nama |
| `places` | `(price_min, price_max)` | Filter harga |
| `places` | `(rating_average, reviews_count)` | Sorting Home |
| `place_facilities` | `(facility_id, status)` | Filter fasilitas tersedia |
| `reviews` | `(place_id, status, deleted_at)` | Daftar review publik + agregasi rating |
| `reviews` | `(user_id, status)` | Review saya |
| `users` | `(role)`, `(is_blocked)` | Otorisasi & manajemen pengguna |
| `reports` | `(status, created_at)` | Antrean laporan admin |
| `moderation_logs` | `(review_id, created_at)`, `(admin_id, created_at)` | Audit |

Pencarian teks memakai `LIKE '%term%'` pada `name`, `description`, dan `address`. Untuk dataset MVP (puluhan tempat) ini memadai; lihat §12 untuk opsi fulltext di masa depan.

---

## 6. Status dan arti

| Tabel.kolom | Nilai | Arti |
|---|---|---|
| `places.status` | `active` / `inactive` | `inactive` tidak muncul di API publik, tetap bisa diakses admin |
| `reviews.status` | `active` / `hidden` | `hidden` tidak tampil dan tidak dihitung; alasan tersimpan |
| `reviews.deleted_at` | timestamp | Review dihapus pengguna/admin; tetap tersimpan untuk audit |
| `place_facilities.status` | `available` / `unavailable` / `unknown` | Tiga keadaan wajib dibedakan di UI (BR-12) |
| `reports.status` | `open` / `reviewed` / `dismissed` | Antrean moderasi |
| `moderation_logs.action` | `hide` / `restore` / `delete` | Jejak tindakan |
| `users.role` | `user` / `admin` | Admin memakai dashboard web |
| `users.is_blocked` | boolean | Blokir login API + cabut token |

---

## 7. Alur tulis yang atomik

Semua operasi yang menyentuh lebih dari satu tabel dibungkus transaksi (`DB::transaction` di `ReviewService` / `PlaceController`):

1. **Buat review:** `reviews` → `review_ratings` → `review_points` → refresh cache `places`.
2. **Ubah review:** update `reviews` → hapus & tulis ulang `review_ratings`/`review_points` → refresh cache.
3. **Hapus review:** soft delete `reviews` → refresh cache (baris rating tetap ada untuk audit).
4. **Moderasi:** update `reviews` → insert `moderation_logs` → refresh cache.
5. **Simpan tempat + fasilitas:** upsert `places` → sync `place_facilities`.

Jika satu langkah gagal, seluruh perubahan dibatalkan.

---

## 8. Strategi moderasi dan audit

- Review **langsung aktif** setelah validasi server (BR-04). Tidak ada antrean persetujuan.
- Admin hanya dapat `hide`, `restore`, atau `delete`, selalu dengan alasan wajib (divalidasi ≥ 5 karakter).
- `moderation_logs` menyimpan admin, aksi, alasan, dan waktu — tidak pernah diedit.
- `reports` menyimpan laporan pengguna; satu pengguna tidak dapat melaporkan review yang sama dua kali.
- Review `hidden`/`deleted` otomatis keluar dari rating karena `RatingService` hanya membaca `status='active' AND deleted_at IS NULL`.

---

## 9. Perhitungan rating (baseline final)

Definisi:

- `r = review aktif` untuk tempat `p` (`status='active'`, `deleted_at IS NULL`).
- `S(r)` = himpunan skor aspek pada review `r` (hanya aspek yang benar-benar dinilai).
- `mean(r) = Σ S(r) / |S(r)|` (jika `|S(r)| = 0`, review tidak mungkin ada karena validasi minimal satu aspek).
- **Rating keseluruhan** `R(p) = mean({mean(r) : r ∈ reviews(p)})`.
- **Rating aspek** `A(p, a) = mean({score(r, a) : r ∈ reviews(p), a dinilai pada r})`.
- **Jumlah review** `N(p) = |reviews aktif(p)|`.

Konsekuensi yang disengaja: review dengan 1 aspek dan review dengan 6 aspek punya bobot sama pada rating keseluruhan. Ini mencegah pengguna yang mengisi banyak aspek mendominasi.

Contoh uji (`tests/Feature/RatingCalculationTest.php`):

| Review | Skor aspek | mean |
|---|---|---|
| R1 | 5,5,5,5,5,5 | 5.00 |
| R2 | 1 | 1.00 |

`R(p) = (5.00 + 1.00) / 2 = 3.00` — **bukan** `31/7 = 4.43`.

Kasus kosong: tempat tanpa review → `R(p) = NULL`, `N(p) = 0`; UI menampilkan "Belum ada rating" (bukan 0).

### 9.1 Implementasi

- `App\Services\RatingService::overallForPlace()` dan `aspectScores()` menghitung dari tabel.
- `refreshPlace()` menulis `places.rating_average`, `places.reviews_count`, `places.rating_updated_at`.
- Cache diperbarui **di dalam transaksi** setiap review berubah, sehingga urutan operasi tidak boleh dilewati.
- Perbaikan massal: `php artisan spotfinder:recalculate-ratings`.

### 9.2 SQL acuan

```sql
-- Rating keseluruhan: rata-rata dari rata-rata tiap review
SELECT ROUND(AVG(t.review_mean), 2) AS rating_average
FROM (
    SELECT rr.review_id, AVG(rr.score) AS review_mean
    FROM review_ratings rr
    JOIN reviews r ON r.id = rr.review_id
    WHERE r.place_id = ? AND r.status = 'active' AND r.deleted_at IS NULL
    GROUP BY rr.review_id
) t;

-- Rating per aspek: hanya review yang menilai aspek tersebut
SELECT a.key, a.name, ROUND(AVG(rr.score), 2) AS score, COUNT(*) AS ratings_count
FROM rating_aspects a
LEFT JOIN review_ratings rr ON rr.rating_aspect_id = a.id
LEFT JOIN reviews r ON r.id = rr.review_id
     AND r.status = 'active' AND r.deleted_at IS NULL
WHERE a.is_active = 1 AND (r.place_id = ? OR rr.id IS NULL)
GROUP BY a.id, a.key, a.name, a.sort_order
ORDER BY a.sort_order;
```

---

## 10. Aturan sorting Home

`scopeOrderedByRating()`:

```sql
ORDER BY rating_average IS NULL ASC,  -- yang punya rating lebih dulu
         rating_average DESC,          -- rating tertinggi
         reviews_count DESC,           -- jumlah review terbanyak
         name ASC;                     -- nama A–Z
```

Tidak ada ambang minimum jumlah review pada MVP (AGENTS §4). Tempat tanpa rating tetap tampil di urutan akhir, bukan disembunyikan.

Sort alternatif pada API: `sort=price_asc`, `price_desc`, `name_asc`, `rating_asc`. Tanpa parameter → urutan Home di atas.

---

## 11. Sample data

`database/sample_data.sql` (dihasilkan dari seeder yang sama) berisi:

- 6 aspek rating: `price`, `wifi`, `facility`, `comfort`, `cleanliness`, `atmosphere`.
- 5 kategori, 9 fasilitas.
- 12 tempat (11 aktif, 1 nonaktif `halaman-belakang`).
- 6 akun: 1 admin (`admin@spotfinder.test`), 5 pengguna.
- 13 review dengan kombinasi aspek berbeda (termasuk review 2 aspek dan review 6 aspek) untuk menguji rumus rating.

Data tempat bersifat **contoh fiktif** yang realistis; nama kampus dan data nyata adalah blocker B1/B2 di `PROJECT_STATUS.md`.

---

## 12. Keputusan dan batasan

| Topik | Keputusan |
|---|---|
| JSON columns | Tidak dipakai — lebih mudah divalidasi & di-query |
| Fulltext search | Ditunda; `LIKE` cukup untuk MVP. Bila data > ~5.000 tempat, tambahkan FULLTEXT index + `MATCH … AGAINST` |
| Foto tempat | Tidak ada tabel `place_photos` (ditunda) |
| Rating cache | Ada (`places.rating_*`) tetapi selalu diturunkan; sumber kebenaran tetap `reviews`/`review_ratings` (ADR-004) |
| Timezone | Disimpan UTC oleh Laravel; ditampilkan lokal di klien |
| Riwayat harga | Tidak ada; harga adalah snapshot terakhir yang dikelola admin |
