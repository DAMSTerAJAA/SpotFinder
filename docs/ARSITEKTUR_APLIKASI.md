# SpotFinder — Arsitektur Aplikasi & Panduan Presentasi

> Dokumen ini menjelaskan **apa saja yang ada di aplikasi, untuk apa, dan bagaimana alurnya** —
> ditujukan untuk presentasi ke dosen dan untuk kamu kuasai sendiri.
> Tidak fokus pada kode (untuk itu lihat `PANDUAN_LENGKAP.md`), tetapi pada **kegunaan bagian-bagian
> aplikasi dan alur kerja dari layar sampai database**.

Terakhir diperbarui: 7 Desember 2026 · versi aplikasi 1.0 + fitur foto review.

---

## Daftar isi

1. [Apa itu SpotFinder](#1-apa-itu-spotfinder)
2. [Sistem dalam satu gambar](#2-sistem-dalam-satu-gambar)
3. [Tiga komponen utama dan tanggung jawabnya](#3-tiga-komponen-utama-dan-tanggung-jawabnya)
4. [Peta file & folder (apa gunanya)](#4-peta-file--folder-apa-gunanya)
5. [Alur kerja detail (7 alur)](#5-alur-kerja-detail-7-alur)
6. [Model data & aturan integritas](#6-model-data--aturan-integritas)
7. [Aturan bisnis yang dibuktikan di aplikasi](#7-aturan-bisnis-yang-dibuktikan-di-aplikasi)
8. [Keputusan teknis dan alasannya](#8-keputusan-teknis-dan-alasannya)
9. [Keterbatasan saat ini & rencana pengembangan](#9-keterbatasan-saat-ini--rencana-pengembangan)
10. [Bagaimana proyek ini dibangun (AI agent + arahan manusia)](#10-bagaimana-proyek-ini-dibangun-ai-agent--arahan-manusia)
11. [Yang wajib dikuasai sebelum presentasi](#11-yang-wajib-dikuasai-sebelum-presentasi)
12. [Skenario demo 8–10 menit](#12-skenario-demo-810-menit)
13. [Istilah teknis singkat](#13-istilah-teknis-singkat)

---

## 1. Apa itu SpotFinder

**Masalah.** Mahasiswa sulit menemukan tempat nongkrong atau belajar di sekitar kampus yang cocok:
apakah ada WiFi, ada stop kontak, harga masih masuk akal, dan nyaman untuk waktu lama. Informasi
biasanya tersebar di grup chat dan tidak terstruktur.

**Solusi.** SpotFinder adalah aplikasi direktori tempat dengan **rating multi-aspek** (harga, WiFi,
fasilitas, kenyamanan, kebersihan, suasana) dan **review dengan foto**. Rating tidak memakai satu
bintang saja, tetapi enam aspek sehingga pengguna tahu *kenapa* sebuah tempat bagus.

**Ruang lingkup yang dikerjakan (MVP):**

| Bagian | Isi |
|---|---|
| Aplikasi Android (Java + XML) | jelajah tempat, cari & filter, detail + rating per aspek, tulis/ubah/hapus review **+ foto (maks 1 MB)**, favorit, lapor review, profil |
| REST API (Laravel 12) | 19 rute API: autentikasi token, tempat, review, favorit, meta, laporan |
| Dashboard admin (Blade) | kelola tempat/kategori/fasilitas, moderasi review (sembunyikan/pulihkan/hapus), kelola laporan & pengguna |
| Database | MySQL 8, 12 tabel domain (21 tabel termasuk tabel framework) |

**Angka ringkas untuk disebut saat presentasi:** 19 endpoint, 12 tabel domain, 6 aspek rating,
2 jenis pengguna (pengguna & admin), 1 foto per review (≤ 1 MB).

---

## 2. Sistem dalam satu gambar

```
                      HP / Emulator Android
              ┌───────────────────────────────────┐
              │  Aplikasi SpotFinder (Java+XML)   │
              │  Splash → Home/Explore → Detail   │
              │  → ReviewForm → Favorit → Profil  │
              └───────────────┬───────────────────┘
                              │  HTTP + JSON (Retrofit)
                              │  Authorization: Bearer <token>
                              ▼
        ┌────────────────────────────────────────────────────┐
        │            REST API — Laravel 12 (PHP 8.2)         │
        │  routes/api.php → Controller → Request(validasi)   │
        │  → Service (aturan bisnis) → Model (Eloquent)      │
        │  → Resource (bentuk JSON) → ApiResponse (amplop)   │
        └───────┬───────────────────────────────┬────────────┘
                │                               │
                ▼                               ▼
      ┌──────────────────┐          ┌────────────────────────────┐
      │  MySQL 8 (3307)  │          │ storage/app/public/reviews │
      │  12 tabel domain │          │  berkas foto review (≤1MB) │
      └──────────────────┘          └────────────────────────────┘
                ▲
                │  Blade + session (bukan token)
                │
      ┌────────────────────────────────┐
      │  Dashboard Admin (web)         │
      │  /admin — moderasi & kelola    │
      └────────────────────────────────┘
```

Poin yang penting dijelaskan: **aplikasi Android tidak pernah menyentuh database secara langsung**.
Semua lewat REST API. Database dan berkas foto hanya diakses backend. Dashboard admin adalah
aplikasi web terpisah yang memakai session login biasa (bukan token), karena itu dua "pintu" berbeda
ke backend yang sama.

---

## 3. Tiga komponen utama dan tanggung jawabnya

### 3.1 Aplikasi Android (klien)

- **Tugasnya:** menampilkan data dan mengirim aksi pengguna. Tidak menyimpan data bisnis.
- **Pola:** MVVM sederhana — Activity/Fragment (tampilan) → ViewModel (state + logika layar) →
  Repository (panggilan API) → API (Retrofit). Hasil masuk `LiveData`, jadi saat layar diputar
  ulang datanya tidak hilang dan tidak di-fetch dua kali.
- **Sesi:** token disimpan terenkripsi di perangkat (`EncryptedSharedPreferences` via `TokenManager`)
  dan otomatis ditempelkan pada setiap request oleh `AuthInterceptor`.
- **Yang tidak dimiliki:** peta sendiri, pembuatan tempat, moderasi. Semua itu ada di sisi lain.

### 3.2 REST API (Laravel)

- **Tugasnya:** satu-satunya pintu ke database; menegakkan aturan bisnis dan validasi.
- **Lapisan:** request masuk → `routes/api.php` → Controller (tipis, hanya HTTP) → Form Request
  (validasi) → Service (aturan bisnis: rating, review, filter) → Model/Eloquent (data) → API Resource
  (bentuk JSON) → `ApiResponse` (amplop `success/message/data/meta`).
- **Kenapa dipisah berlapis:** aturan bisnis (mis. "rating dihitung dari review aktif") tidak
  bergantung pada HTTP. Bisa diuji tanpa membuka browser atau emulator.
- **Autentikasi:** Laravel Sanctum — login menghasilkan token; setiap request non-publik wajib
  membawa token itu.

### 3.3 Dashboard admin (Blade)

- **Tugasnya:** pekerjaan "di belakang" yang tidak diberikan ke pengguna umum: mengelola tempat,
  kategori, fasilitas, memoderasi review, menangani laporan, memblokir pengguna.
- **Kenapa terpisah:** tanggung jawab dan risikonya berbeda. Menambah tempat berpengaruh ke semua
  pengguna, jadi harus lewat admin (data lebih terjaga kualitasnya, dan tidak ada spam tempat).
- **Cara masuk:** login session di `/admin` (akun `admin@spotfinder.test`), dijaga middleware
  `EnsureUserIsAdmin`.

### 3.4 Database + penyimpanan berkas

- **MySQL 8 (port 3307)** — 12 tabel domain. Tabel framework (session, cache, job) ikut ada karena
  Laravel membutuhkannya, tetapi bukan bagian model bisnis.
- **`storage/app/public/reviews/`** — berkas foto review. Database menyimpan **path + ukuran**,
  bukan isi gambarnya (alasannya di §8).
- **Backup sederhana:** dump SQL (`mysqldump`) + salin folder `storage/app/public`.

---

## 4. Peta file & folder (apa gunanya)

### 4.1 Tingkat proyek

| Path | Gunanya |
|---|---|
| `android-app/` | seluruh proyek Android (dibuka di Android Studio) |
| `backend/spotfinder-backend/` | seluruh proyek Laravel (API + dashboard admin) |
| `database/` | skema SQL (`schema.sql`) + catatan database |
| `docs/` | dokumentasi: panduan, kontrak API, arsitektur, ADR, bukti pengujian |
| `postman/` | koleksi Postman untuk mencoba API manual |

### 4.2 Android — `android-app/`

| Path | Gunanya |
|---|---|
| `app/build.gradle.kts` | identitas aplikasi (`applicationId`), versi SDK, `API_BASE_URL` (10.0.2.2), daftar library |
| `app/src/main/AndroidManifest.xml` | daftar Activity + izin: `INTERNET`, `ACCESS_NETWORK_STATE`, `ACCESS_LOCAL_NETWORK` (wajib di Android 17) |
| `data/api/ApiService.java` | **daftar endpoint** yang dipanggil aplikasi (satu method per endpoint) |
| `data/api/ApiClient.java` | pengaturan Retrofit/OkHttp: base URL, timeout, logger |
| `data/api/AuthInterceptor.java` | menempelkan token ke header setiap request |
| `data/local/TokenManager.java` | menyimpan/membaca token secara terenkripsi |
| `data/model/*.java` | bentuk data yang diterima dari API (Place, Review, ReviewPhoto, dll.) |
| `data/repository/*.java` | jembatan ViewModel ↔ API; juga membentuk payload (JSON atau multipart untuk foto) |
| `data/repository/ApiCallback.java` | menerjemahkan respons (termasuk 4xx) menjadi pesan siap tampil |
| `ui/splash/…` | layar pembuka + meminta izin jaringan lokal |
| `ui/auth/…` | login & registrasi |
| `ui/main/…` | kerangka utama (bottom navigation) + 4 tab: Beranda, Jelajahi, Favorit, Profil |
| `ui/place/…` | detail tempat + daftar review + tombol tulis review |
| `ui/review/…` | form review (rating + foto), daftar review, review saya |
| `ui/adapter/…` | menghubungkan daftar data ke RecyclerView (kartu tempat, kartu review) |
| `ui/viewmodel/…` | state tiap layar (loading/empty/error), bertahan saat rotasi |
| `util/Formatter.java` | format tanggal & harga gaya Indonesia |
| `util/ImageLoader.java` | memuat foto review dari URL (unduh di latar + cache), pengganti library Glide |
| `res/layout/*.xml` | tata letak tiap layar (`activity_*`, `fragment_*`, `item_*`) |
| `res/values/` | warna (design token), teks, tema |
| `app/src/androidTest/` | test UI otomatis (Espresso) |

### 4.3 Backend — `backend/spotfinder-backend/`

| Path | Gunanya |
|---|---|
| `.env` | konfigurasi rahasia lokal: koneksi DB, `APP_KEY`. **Wajib ada** — tanpa ini semua request 500 |
| `routes/api.php` | daftar 19 endpoint API + middleware per grup |
| `routes/web.php` | rute dashboard admin (Blade) |
| `app/Http/Controllers/Api/V1/` | controller API: Auth, Place, Review, Favorite, Report, Meta |
| `app/Http/Controllers/Admin/` | controller dashboard: Dashboard, Place, Review, Report, User, Category, Facility |
| `app/Http/Requests/Api/` | aturan validasi tiap endpoint (termasuk `photo` maks 1 MB) |
| `app/Http/Resources/` | mengubah model menjadi bentuk JSON yang stabil |
| `app/Http/Responses/ApiResponse.php` | amplop respons seragam (`success`, `message`, `data`, `meta`) |
| `app/Services/` | **aturan bisnis**: `PlaceFilterService` (filter/pencarian), `RatingService` (rumus rating), `ReviewService` (tulis review + foto, moderasi) |
| `app/Models/` | model Eloquent + relasi + scope (mis. `scopeActive`) |
| `app/Policies/ReviewPolicy.php` | aturan "hanya pemilik boleh ubah/hapus review" |
| `app/Http/Middleware/` | `EnsureUserIsAdmin`, `EnsureUserIsNotBlocked` |
| `app/Console/Commands/RecalculateRatings.php` | perintah `php artisan spotfinder:recalculate-ratings` |
| `database/migrations/` | sumber kebenaran skema (12 tabel domain + kolom foto) |
| `database/seeders/` | data contoh: 6 aspek, 5 kategori, 9 fasilitas, 6 akun, 12 tempat, 13 review |
| `resources/views/admin/` | tampilan dashboard (Blade) |
| `storage/app/public/reviews/` | berkas foto review |
| `storage/logs/laravel.log` | log error — tempat pertama melihat 500 |
| `public/storage` | symlink ke storage publik (dibuat `php artisan storage:link`) |
| `scripts/` | `ensure-env.sh` (pastikan `.env` siap), `db-peek.sh` (lihat isi DB), `smoke-admin.sh` (uji halaman admin) |
| `tests/` | test otomatis backend (feature + unit) |
| `phpunit.xml` | konfigurasi test (database terpisah `spotfinder_test`) |

### 4.4 Dokumentasi — `docs/`

| File | Isi | Dibaca saat |
|---|---|---|
| `PANDUAN_LENGKAP.md` | panduan teknis + bagian kode utama | mau paham kode |
| `ARSITEKTUR_APLIKASI.md` | **dokumen ini** — arsitektur & alur untuk presentasi | sebelum demo |
| `API_Contract.md` | kontrak endpoint: request/response/error | saat mengubah API |
| `Setup_Guide_Windows.md` | cara menyiapkan dari nol di Windows | mesin baru |
| `Testing_Guide.md` | cara menjalankan semua test | verifikasi |
| `Phase_1…Phase_8` | riwayat perancangan (kebutuhan → desain → implementasi) | menjawab "kenapa begini" |
| `adr/` | Architecture Decision Record (keputusan + alasannya) | menjawab "kenapa tidak cara lain" |
| `evidence/` | bukti uji (log test, tangkapan layar) | bukti klaim |
| `Database_Dictionary.md` | arti setiap kolom | saat ditanya struktur DB |

---

## 5. Alur kerja detail (7 alur)

> Format tiap alur: **yang dilihat pengguna → yang terjadi di aplikasi → di server → di database.**

### 5.0 Menyalakan sistem (yang dilakukan sebelum demo)

```
Terminal 1: database
  C:\Users\ezeki\mysql8\mysql-8.4.6-winx64\bin\mysqld.exe \
    --defaults-file=C:/Users/ezeki/mysql8/my.ini --console

Terminal 2: backend
  cd backend/spotfinder-backend
  php artisan serve --host=0.0.0.0 --port=8000

Terminal 3 (opsional): Android Studio → Run ▶ (emulator Pixel_7_API_37)
```

Saat pertama dibuka, aplikasi meminta izin **"nearby devices"** — itu izin
`ACCESS_LOCAL_NETWORK` yang wajib di Android 17 agar aplikasi boleh menghubungi `10.0.2.2`
(alamat komputer dari dalam emulator). Tanpa izin ini, semua request akan timeout walau backend hidup.

`--host=0.0.0.0` penting: server harus menerima koneksi dari "luar" dirinya sendiri, bukan hanya
`127.0.0.1`.

### 5.1 Registrasi & login (identitas)

1. **Pengguna:** mengisi email + password di layar Login/Register.
2. **Aplikasi:** `AuthRepository` → `POST /auth/login` atau `/auth/register`.
3. **Server:** `AuthController` memvalidasi, mencocokkan password (hash bcrypt), lalu membuat token
   Sanctum. Respons: data pengguna + token.
4. **Aplikasi:** token disimpan terenkripsi (`TokenManager`). Mulai sekarang `AuthInterceptor`
   menempelkan `Authorization: Bearer <token>` ke setiap request.
5. **Database:** `users` (akun, role: user/admin, `is_blocked`) dan `personal_access_tokens` (token).

**Kenapa token, bukan cookie?** Aplikasi mobile tidak punya "sesi browser". Token bisa disimpan
perangkat dan dikirim eksplisit, sehingga backend tetap stateless untuk klien mobile.

### 5.2 Menjelajah & mencari tempat

1. **Pengguna:** membuka tab Jelajahi, mengetik kata kunci, memilih filter kategori/harga/fasilitas,
   mengurutkan (rating/termurah/terbaru).
2. **Aplikasi:** `PlaceListViewModel` → `PlaceRepository.list(q, category, price_max, facilities, sort, page)`
   → `GET /places?...`.
3. **Server:** `PlaceController@index` → `PlaceFilterService` menyusun query: **hanya tempat aktif**,
   filter fasilitas (harus punya semuanya), pencarian nama/alamat, urutan, paginasi.
4. **Database:** membaca `places` + `categories` + `place_facilities` + `facilities`. Rating diambil
   dari **kolom cache** `places.rating_average` dan `places.reviews_count` — bukan dihitung ulang tiap
   request (ini yang membuat daftar tetap cepat).
5. **Aplikasi:** `PlaceAdapter` merender kartu; state kosong/error ditampilkan bila perlu.

### 5.3 Melihat detail tempat

1. **Pengguna:** menekan satu kartu tempat.
2. **Aplikasi:** `GET /places/{slug}` dan `GET /places/{slug}/reviews?page=1`.
3. **Server:** `PlaceDetailResource` mengirim detail + **skor per aspek** (`aspect_scores`) + fasilitas
   beserta statusnya. `RatingService::aspectScores()` mengembalikan `score: null` untuk aspek yang
   belum pernah dinilai — bukan 0, supaya UI bisa menampilkan "belum ada penilaian" (BR-11).
4. **Database:** `places`, `place_facilities`, `review_ratings`, `reviews` (hanya `active`,
   belum dihapus).
5. **Aplikasi:** menampilkan rating bintang, bar per aspek, kelebihan/kekurangan, dan kartu review
   (termasuk **foto** bila ada).

### 5.4 Menulis review + foto (fitur utama, termasuk fitur baru)

1. **Praktikal:** pengguna harus login (BR-02). Bila belum, aplikasi mengarahkan ke Login.
2. **Pengguna:** menekan "Tulis review", menilai minimal **satu** aspek dengan bintang, menulis
   komentar (opsional, ≥10 karakter bila diisi), menambah kelebihan/kekurangan (maks 5),
   memilih **waktu kunjungan** lewat Spinner (opsional), mencentang **"Saya akan datang lagi"**
   bila bersedia kembali, dan **memilih foto (opsional, maks 1 MB)**.
3. **Aplikasi — validasi lapis pertama:**
   - RatingBar hanya bisa ditekan karena memakai style interaktif (bukan `ratingBarStyleSmall`).
   - Foto dibaca lewat Photo Picker (`GetContent("image/*")`) — tidak perlu izin storage.
   - Ukuran foto dicek dari metadata; >1 MB langsung ditolak dengan pesan
     "Ukuran foto 1.2 MB, melebihi batas 1 MB" dan pratinjau tidak dipasang.
4. **Aplikasi — pengiriman:** tanpa foto → JSON biasa. Dengan foto → **multipart**
   (`ratings[wifi]=5`, `comment`, `pros[0]`, `cons[0]`, `photo=<berkas>`). Saat **mengubah** review
   yang menyertakan foto, aplikasi mengirim `POST /reviews/{id}` dengan field `_method=PUT`
   (method spoofing), karena PHP tidak membaca body multipart pada request `PUT`.
5. **Server — validasi lapis kedua:** `StoreReviewRequest` memeriksa `ratings` (aspek dikenal, 1–5),
   `comment` (10–2000), `pros/cons` (maks 5), `photo` (image, JPG/PNG/WEBP, **maks 1024 KB**).
6. **Server — simpan (atomik, satu transaksi):** `ReviewService` membuat review, menyimpan rating per
   aspek, menyimpan poin pro/con, menyimpan foto ke `storage/app/public/reviews/`, lalu mengisi
   `photo_path` + `photo_size`.
7. **Server — hitung ulang rating:** `RatingService::refreshPlace()` memperbarui
   `places.rating_average`, `places.reviews_count`, `places.rating_updated_at`.
8. **Database:** `reviews` (+ `photo_path`, `photo_size`), `review_ratings`, `review_points`, `places`
   (cache rating).
9. **Aplikasi:** menampilkan toast "Review berhasil dipublikasikan", menutup form, memuat ulang
   detail → review baru muncul dengan **fotonya** (dimuat `ImageLoader` dari `photo_url`).

**Aturan yang dijaga:** satu orang hanya boleh punya satu review per tempat — dijaga oleh
`UNIQUE(user_id, place_id)` di database, bukan hanya di aplikasi. Menulis ulang berarti mengubah
review yang ada.

**Rumus rating (untuk ditanyakan dosen):**

```
nilai satu review   = rata-rata skor aspek yang dinilai di review itu
rating tempat       = rata-rata dari nilai semua review aktif
skor per aspek      = rata-rata skor aspek tersebut, hanya dari review yang menilainya
hanya review status "active" dan belum dihapus yang dihitung
```

Contoh: review A menilai Harga 4 dan WiFi 5 → nilai 4.5. Review B menilai Harga 3, WiFi 4,
Kebersihan 5 → nilai 4.0. Rating tempat = (4.5 + 4.0) / 2 = **4.25**.

### 5.5 Favorit & profil

1. **Pengguna:** menekan ikon simpan di detail tempat, atau membuka tab Favorit.
2. **Aplikasi:** `POST/DELETE /favorites/{slug}`, `GET /favorites`.
3. **Server:** menambah/menghapus baris di `favorites` (unik per user+tempat).
4. **Database:** `favorites`.
5. **Profil:** menampilkan nama, email, jumlah review & favorit (`GET /auth/me`), serta daftar
   "Review saya" (`GET /me/reviews`) tempat pengguna bisa mengubah/menghapus review miliknya.

### 5.6 Melaporkan review → moderasi admin

1. **Pengguna:** menekan lama kartu review orang lain → dialog laporan → pilih alasan + keterangan.
2. **Aplikasi:** `POST /reviews/{id}/report`.
3. **Server:** menyimpan laporan; satu orang hanya bisa melaporkan review yang sama sekali (unik).
4. **Admin:** membuka `/admin/reports`, membaca laporan, lalu membuka review → memilih
   **Sembunyikan / Pulihkan / Hapus** dengan alasan wajib.
5. **Server:** `ReviewService::moderate()` mengubah status review, mencatat `moderation_logs`
   (audit: siapa, kapan, alasan), dan **menghitung ulang rating** tempat tersebut.
6. **Efek:** review `hidden` (atau dihapus) hilang dari daftar publik dan **tidak** ikut rating
   (BR-05, BR-06). Data tetap tersimpan untuk audit (soft delete).

### 5.7 Admin mengelola tempat (kenapa hanya admin)

1. **Admin:** login `/admin` (session), membuka menu Tempat → Tambah/Ubah.
2. **Server:** validasi `StorePlaceRequest`, simpan ke `places` (+ fasilitas di `place_facilities`).
3. **Database:** `places`, `place_facilities`.
4. **Efek:** tempat langsung muncul di aplikasi (bila `status = active`) — tanpa perlu build ulang.

**Kenapa pengguna tidak boleh menambah tempat:** kualitas data. Tempat yang salah/duplikat merusak
direktori untuk semua orang, dan butuh verifikasi (alamat, harga, fasilitas). Rencana ke depan:
"usulan tempat" oleh pengguna yang masuk antrean moderasi admin (§9).

---

## 6. Model data & aturan integritas

**12 tabel domain:**

| Tabel | Isi | Relasi |
|---|---|---|
| `users` | akun (nama, email, role, `is_blocked`) | 1:N review, favorit, laporan |
| `categories` | kategori tempat (Coffee Shop, Warung, …) | 1:N places |
| `places` | tempat + harga + status + **cache rating** | N:1 kategori |
| `facilities` | master fasilitas | N:M via `place_facilities` |
| `place_facilities` | status fasilitas per tempat | — |
| `rating_aspects` | 6 aspek rating | 1:N review_ratings |
| `reviews` | review + status + soft delete + **foto** + **waktu kunjungan & akan datang lagi** | N:1 user, N:1 place |
| `review_ratings` | skor 1–5 per aspek per review | — |
| `review_points` | kelebihan (`pro`) / kekurangan (`con`) | — |
| `favorites` | favorit pengguna | unik (user, place) |
| `reports` | laporan review | unik (review, reporter) |
| `moderation_logs` | audit tindakan admin | — |

**Constraint yang dijaga database (bukan cuma di aplikasi):**

- `users.email` unik; `places.slug` unik.
- `reviews (user_id, place_id)` unik → 1 review/orang/tempat.
- `review_ratings (review_id, rating_aspect_id)` unik; `CHECK (score BETWEEN 1 AND 5)`.
- `favorites (user_id, place_id)` unik; `reports (review_id, reporter_id)` unik.

**Status yang sering ditanyakan:**

| Kolom | Nilai | Arti |
|---|---|---|
| `places.status` | active / inactive | inactive tidak muncul di API publik |
| `reviews.status` | active / hidden | hidden tidak tampil & tidak dihitung |
| `reviews.deleted_at` | timestamp | soft delete — data tetap ada untuk audit |
| `place_facilities.status` | available / unavailable / unknown | "belum diketahui" ≠ "tidak tersedia" |
| `reviews.photo_path` | string / NULL | path berkas foto di `storage/app/public` |
| `reviews.visit_time` | pagi / siang / sore / malam / NULL | pilihan Spinner waktu kunjungan |
| `reviews.would_return` | 1 / 0 / NULL | CheckBox "akan datang lagi" |

---

## 7. Aturan bisnis yang dibuktikan di aplikasi

| Kode | Aturan | Dibuktikan di |
|---|---|---|
| BR-01 | Pengunjung tanpa akun boleh melihat tempat & review publik | API publik tanpa token; tab Jelajahi bisa dibuka tanpa login |
| BR-02 | Hanya pengguna login yang boleh menulis review | middleware `auth:sanctum` + redirect ke Login di aplikasi |
| BR-03 | Skala rating 1–5 | validasi `between:1,5` + `CHECK` di database + RatingBar stepSize=1 |
| BR-04 | Review langsung tayang setelah validasi | tidak ada status "pending"; `status=active` saat dibuat |
| BR-05 | Admin bisa menyembunyikan review | menu moderasi `/admin/reviews/{id}` |
| BR-06 | Review tidak aktif tidak tampil & tidak dihitung | `scopeActive` di query + `RatingService` memfilter status |
| BR-07 | Hanya pemilik boleh ubah/hapus review | `ReviewPolicy` → 403 bila bukan pemilik |
| BR-08 | Fungsi admin hanya setelah role diverifikasi backend | middleware `EnsureUserIsAdmin` (bukan hanya menyembunyikan menu) |
| BR-09 | Tempat nonaktif tidak muncul di pencarian publik | `PlaceFilterService` memfilter `status=active` |
| BR-10 | Rating agregat dari review aktif yang valid | `RatingService` (rumus §5.4) |
| BR-11 | Tanpa review → "belum ada rating", bukan 0 | `score: null` untuk aspek kosong, `rating_average: null` |
| BR-12 | Fasilitas punya 3 status | kolom `place_facilities.status` |
| BR-13 | Harga = estimasi yang dikelola admin | `places.price_min/price_max` hanya diubah lewat dashboard |
| BR-14 | Alamat teks cukup; peta belum syarat | detail tempat menampilkan alamat teks (§9 rencana peta) |

Business rule tambahan dari fitur baru: **foto review maksimal 1 MB** — divalidasi di aplikasi
(sebelum kirim) dan di server (`max:1024`), sehingga tidak bisa diakali dari klien lain.

---

## 8. Keputusan teknis dan alasannya

| Keputusan | Alasan | Konsekuensi |
|---|---|---|
| Backend API terpisah dari aplikasi (REST) | satu sumber data untuk Android + dashboard; mudah diuji dengan curl/Postman | perlu kontrak API yang dijaga (`API_Contract.md`) |
| Amplop respons seragam (`success/message/data/meta`) | klien hanya menulis satu penanganan respons | semua endpoint wajib lewat `ApiResponse` |
| Token Sanctum (bukan cookie/session) untuk mobile | klien mobile tidak punya sesi browser; token bisa disimpan terenkripsi | token bocor = akses bocor → disimpan di `EncryptedSharedPreferences`, bisa logout |
| Session biasa untuk dashboard admin | dashboard berbasis browser, CSRF mudah ditangani | dua mekanisme auth, dipisah per "pintu" |
| Rating **dicache** di kolom `places` | daftar tempat dibuka paling sering; hitung agregat tiap request akan lambat | harus diperbarui setiap review berubah; ada `artisan spotfinder:recalculate-ratings` untuk perbaikan |
| Satu review per orang per tempat | mencegah spam rating dan duplikat | mengubah review = update, bukan tambah |
| Soft delete + `moderation_logs` | audit: review yang dihapus tetap bisa diperiksa | query publik wajib memfilter `deleted_at` |
| Aturan rating di `RatingService`, bukan di controller | aturan yang sama dipakai create/update/moderate/command | controller tetap tipis |
| Foto: berkas di disk + path di DB | tabel tetap ringan, backup cepat, gambar bisa di-cache browser/aplikasi | perlu `storage:link`; berkas dan DB harus konsisten (dihapus bersama) |
| Batas 1 MB divalidasi dua lapis | kenyamanan (tolak cepat di HP) + keamanan (server otoritatif) | pesan error harus jelas di dua tempat |
| Tempat hanya dibuat admin | kualitas & kepercayaan data direktori | penambahan tempat tidak bisa dilakukan pengguna (§9) |
| Library gambar ditulis sendiri (`ImageLoader`) | menghindari dependensi tambahan; kebutuhan hanya 1 thumbnail per review | fitur terbatas (tanpa placeholder animasi/caching disk) |
| `usesCleartextTraffic` hanya untuk dev | backend lokal memakai HTTP | produksi wajib HTTPS dan flag dihapus |

---

## 9. Keterbatasan saat ini & rencana pengembangan

Jujur menyebutkan batasan justru menguatkan presentasi — menunjukkan kamu tahu posisi proyek.

| Keterbatasan | Dampak | Rencana |
|---|---|---|
| **Belum ada peta**; lokasi berupa alamat teks (sesuai BR-14) | pengguna tidak melihat titik lokasi | **integrasi Google Maps**: tombol "Buka di Maps" memakai `Intent` koordinat (tidak perlu membuat peta sendiri), atau embed Maps SDK bila ingin peta di dalam aplikasi |
| **Tempat hanya bisa ditambah admin** | pengguna tidak bisa mengusulkan tempat baru | fitur "usulan tempat" → masuk `reports`/tabel usulan → admin menyetujui |
| Foto 1 buah per review, tanpa kompresi otomatis | foto besar harus dikecilkan pengguna sendiri | kompresi di aplikasi + dukungan beberapa foto |
| Moderasi masih manual | review baru tayang sebelum diperiksa (BR-04) | kata terlarang otomatis, antrean review untuk admin |
| Belum ada notifikasi/email | pengguna tidak tahu review-nya disembunyikan | notifikasi in-app, email |
| Belum ada rate limiting & captcha | endpoint terbuka bisa disalahgunakan | `throttle` middleware per IP/user |
| Belum ada pencarian berdasarkan jarak | hanya filter kategori/harga/fasilitas | butuh koordinat tempat (menyambung ke rencana Maps) |
| Test UI terbatas pada alur utama | regresi di layar lain bisa lolos | tambah Espresso untuk form review & favorit |

---

## 10. Bagaimana proyek ini dibangun (AI agent + arahan manusia)

Bagian ini penting agar kamu bisa menjelaskan prosesnya dengan jujur dan percaya diri.

**Pembagian peran:**

- **Kamu (pengarah):** menentukan masalah yang diselesaikan, ruang lingkup MVP, aturan bisnis
  (rating multi-aspek, satu review per tempat, review langsung tayang, admin sebagai penjaga data),
  preferensi desain (warna, tata letak), prioritas fitur (mis. menambah foto review dengan batas
  1 MB), serta memutuskan apa yang **tidak** dikerjakan (peta, tempat oleh pengguna).
- **AI agent (pelaksana):** menerjemahkan arahan itu menjadi artefak: skema database, endpoint,
  validasi, komponen Android, dashboard admin, test, dan dokumentasi. Juga menjalankan verifikasi
  (migrasi, test, build APK, uji di emulator).

**Mengapa hasilnya bisa dipertanggungjawabkan** — karena setiap klaim punya bukti di repositori:

| Bukti | Di mana |
|---|---|
| Aturan bisnis tertulis sebelum kode | `docs/Phase_2_System_Requirements.md` (BR-01…BR-14) |
| Kontrak API disepakati dulu | `docs/API_Contract.md` |
| Keputusan teknis + alasannya | `docs/adr/` |
| Test otomatis (backend 60 test, 189 assertion) | `docs/evidence/`, `Testing_Guide.md` |
| Bukti uji manual di emulator | `docs/evidence/*.png`, `docs/screenshots/` |
| Riwayat migrasi database | `database/migrations/` |

**Cara menjawab bila ditanya "kamu menulis kodenya?"** — jawab apa adanya: *"Saya mengarahkan
desain, aturan bisnis, dan keputusan produk; implementasi kode dikerjakan bersama AI agent, dan saya
memverifikasi hasilnya lewat test otomatis, uji di emulator, dan pemeriksaan langsung ke database.
Yang saya pastikan paham adalah arsitektur, alur data, dan alasan setiap keputusan."* Lalu tunjukkan
satu alur (mis. §5.4) sambil menunjuk file yang berperan.

---

## 11. Yang wajib dikuasai sebelum presentasi

Centang satu per satu; jawaban singkat ada di bagian yang dirujuk.

**Arsitektur**

1. Tiga komponen: Android, REST API, dashboard admin — dan siapa yang menyentuh database. (§3)
2. Kenapa aplikasi tidak boleh langsung ke database. (§3.1)
3. Perbedaan autentikasi mobile (token) vs dashboard (session). (§5.1, §8)

**Data**

4. 12 tabel domain; 4 constraint penting (email unik, review unik per user+tempat, skor 1–5,
   favorit unik). (§6)
5. Arti `status` pada tempat & review, dan apa itu soft delete. (§6)
6. Rumus rating multi-aspek + kenapa dicache di `places`. (§5.4, §8)

**Alur**

7. Alur login → token → semua request berikutnya. (§5.1)
8. Alur jelajah: filter di server, rating dari cache. (§5.2)
9. Alur tulis review **dengan foto**: validasi dua lapis, multipart, berkas di disk, path di DB. (§5.4)
10. Alur moderasi: sembunyikan review → rating berubah → tercatat di log. (§5.6)

**Batasan & rencana**

11. Kenapa tempat hanya via admin, dan bagaimana rencana "usulan tempat". (§5.7, §9)
12. Kenapa belum ada peta dan bagaimana rencana Google Maps (Intent, tanpa peta sendiri). (§9)

**Teknis (pertanyaan lanjutan)**

13. Kenapa `php artisan serve --host=0.0.0.0` (bukan `127.0.0.1`). (§5.0)
14. Kenapa emulator memakai `10.0.2.2` dan butuh izin `ACCESS_LOCAL_NETWORK`. (§5.0)
15. Kenapa `.env` wajib ada (tanpa itu Laravel jatuh ke SQLite → 500). (§4.3)

---

## 12. Skenario demo 8–10 menit

Urutan yang aman (sudah diuji):

| Menit | Yang dilakukan | Yang dikatakan |
|---|---|---|
| 0–1 | Tunjukkan 3 terminal: MySQL, `php artisan serve`, emulator | "Tiga komponen: database, API, aplikasi. Aplikasi tidak pernah bicara ke database langsung." |
| 1–2 | Buka aplikasi → tab Jelajahi, ketik "kopi", pilih filter WiFi | "Filter dijalankan di server; rating dibaca dari cache agar daftar cepat." |
| 2–3 | Buka detail Kopi Senja | "Rating enam aspek; aspek yang belum dinilai tampil 'belum ada nilai', bukan 0." |
| 3–5 | Login (rani@example.test / password123) → Tulis review: beri bintang, **pilih foto <1 MB**, kirim | "Validasi dua lapis: aplikasi menolak >1 MB lebih dulu, server tetap memeriksa." |
| 5–6 | Coba pilih foto >1 MB | "Pesan muncul: ukuran 1.2 MB melebihi batas 1 MB — review tidak terkirim." |
| 6–7 | Kembali ke detail: review + foto muncul; buka terminal `bash scripts/db-peek.sh --watch` | "Baris `reviews` bertambah, `photo_path` terisi, `places.rating_average` berubah." |
| 7–8 | Buka `/admin` → Reviews → sembunyikan review itu | "Review hidden hilang dari publik dan tidak dihitung; tindakan tercatat di moderation_logs." |
| 8–9 | Kembali ke aplikasi (refresh) → rating turun lagi | "Cache rating dihitung ulang di server, bukan di aplikasi." |
| 9–10 | Tutup dengan batasan & rencana | "Peta akan memakai Google Maps via Intent; penambahan tempat tetap lewat admin agar data terjaga." |

**Persiapan 5 menit sebelum masuk:** nyalakan DB → backend → emulator, buka `db-peek.sh --watch` di
terminal terpisah, dan siapkan satu foto < 1 MB serta satu foto > 1 MB di galeri emulator.

---

## 13. Istilah teknis singkat

| Istilah | Arti singkat |
|---|---|
| REST API | cara dua program bertukar data lewat HTTP (endpoint + JSON) |
| Endpoint | satu "pintu" API, mis. `POST /places/{slug}/reviews` |
| Token (Sanctum) | tanda pengenal setelah login, dikirim di header `Authorization` |
| Middleware | penyaring request sebelum masuk controller (mis. wajib login, wajib admin) |
| Service | kelas berisi aturan bisnis (rating, review, filter) agar controller tetap tipis |
| Migration | file yang mendefinisikan perubahan skema database, bisa dijalankan berulang |
| Seeder | pengisi data contoh (aspek, kategori, tempat, review) |
| Soft delete | data "dihapus" hanya dengan menandai `deleted_at`, tetap ada untuk audit |
| Cache rating | nilai rating yang disimpan di `places` agar tidak dihitung tiap request |
| Multipart | format kirim form yang bisa membawa berkas (dipakai untuk foto) |
| Content URI | alamat berkas yang diberikan sistem Android (hasil Photo Picker) |
| LruCache | cache memori sederhana agar gambar tidak diunduh berulang |
| MVVM | pola aplikasi: View (XML) – ViewModel (state) – Model/Repository (data) |
| LiveData | wadah data yang memberi tahu layar saat isinya berubah |

---

## 14. Peta dokumen lain

| Ingin tahu… | Baca |
|---|---|
| cara menyalakan dari nol, masalah umum | `Setup_Guide_Windows.md` |
| kode per bagian (controller, service, activity) | `PANDUAN_LENGKAP.md` |
| detail request/response API | `API_Contract.md` |
| arti setiap kolom database | `Database_Dictionary.md` |
| cara menjalankan test & buktinya | `Testing_Guide.md`, `docs/evidence/` |
| alasan sebuah keputusan desain | `docs/adr/` |
| riwayat perancangan (kebutuhan → desain → implementasi) | `Phase_1` … `Phase_8` |
