# Panduan Lengkap SpotFinder

> **Mobile Application Development Final Project**
> Aplikasi Android + REST API Laravel + MySQL + dashboard admin
> Kampus: **President University**
> Terakhir diperbarui: 5 Desember 2026

Dokumen ini ditulis untuk **membaca proyek dari nol sampai paham**: apa yang dibangun, bagaimana menjalankannya, di mana kode pentingnya, dan mengapa keputusannya begitu. Kalau kamu hanya punya 10 menit sebelum demo, lompat ke **§15 Checklist demo**.

---

## Daftar isi

1. [Apa proyek ini (dan bagian mana yang dinilai)](#1-apa-proyek-ini-dan-bagian-mana-yang-dinilai)
2. [Arsitektur dalam satu gambar](#2-arsitektur-dalam-satu-gambar)
3. [Cara menjalankan (5 langkah)](#3-cara-menjalankan-5-langkah)
4. [Struktur folder dan fungsinya](#4-struktur-folder-dan-fungsinya)
5. [Alur satu request, dari layar ke database](#5-alur-satu-request-dari-layar-ke-database)
6. [Bagian kode utama — Backend](#6-bagian-kode-utama--backend)
7. [Bagian kode utama — Android](#7-bagian-kode-utama--android)
8. [Database: 12 tabel dan rumus rating](#8-database-12-tabel-dan-rumus-rating)
9. [Daftar API](#9-daftar-api)
10. [Pengujian: apa yang diuji dan bagaimana](#10-pengujian-apa-yang-diuji-dan-bagaimana)
11. [Keputusan desain dan alasannya](#11-keputusan-desain-dan-alasannya)
12. [Masalah yang pernah terjadi dan solusinya](#12-masalah-yang-pernah-terjadi-dan-solusinya)
13. [Batasan dan rencana lanjutan](#13-batasan-dan-rencana-lanjutan)
14. [Glosarium](#14-glosarium)
15. [Checklist demo ke dosen](#15-checklist-demo-ke-dosen)

> Untuk presentasi (tanpa fokus kode): **`docs/ARSITEKTUR_APLIKASI.md`** — arsitektur, peta file,
> 7 alur kerja, keputusan teknis, keterbatasan & rencana, serta skenario demo 8–10 menit.
> Untuk persiapan maju presentasi: **`docs/MODUL_PRESENTASI.md`** — script per segmen, urutan demo,
> narasi AI agent, 42 kemungkinan pertanyaan + jawaban, isi slide, dan kartu contekan.
> Untuk laporan: **`docs/PEMENUHAN_KRITERIA_TUGAS.md`** — pemetaan kriteria tugas + alasan MySQL.

---

## 1. Apa proyek ini (dan bagian mana yang dinilai)

**SpotFinder** membantu mahasiswa menemukan tempat nongkrong/belajar di sekitar kampus President University: melihat harga, fasilitas (WiFi, stop kontak, AC), dan review orang lain, lalu menilai tempat berdasarkan aspek yang mereka pedulikan.

Yang **dinilai sebagai aplikasi Android** adalah folder `android-app/` — dibuka di Android Studio, dibuat dengan **Java + XML**, bukan WebView dan bukan aplikasi web.

Dua bagian lain adalah **infrastruktur pendukung**, diwajibkan oleh `AGENTS.md`:

| Bagian | Teknologi | Siapa yang memakai |
|---|---|---|
| `android-app/` | Java 17 + XML, Retrofit | Pengguna (mahasiswa) — **ini deliverable utama** |
| `backend/spotfinder-backend/` | PHP 8.2 + Laravel 12 + Sanctum | Aplikasi Android (lewat REST API) |
| Dashboard `/admin` | Laravel Blade + Bootstrap 5 | Admin/dosen saat menilai pengelolaan data |

Tanpa backend, aplikasi Android tidak punya data. Tapi tidak ada website untuk pengguna umum — satu-satunya antarmuka pengguna adalah aplikasi Android.

**Fitur MVP (semua sudah jalan):**

- Daftar tempat diurutkan rating tertinggi → jumlah review → nama.
- Pencarian nama/alamat, filter kategori, harga, dan fasilitas.
- Detail tempat: harga, jam buka, fasilitas dengan tiga status (tersedia / tidak tersedia / belum diketahui), rating per aspek, kelebihan–kekurangan, review.
- Registrasi & login (token), profil, favorit, review saya.
- Tulis/ubah/hapus review dengan rating per aspek (opsional, minimal satu).
- Lapor review, moderasi oleh admin, blokir akun.

---

## 2. Arsitektur dalam satu gambar

```
┌────────────────────────┐        HTTP + JSON        ┌──────────────────────────┐
│  Android (Java + XML)  │  Authorization: Bearer    │  Laravel 12 /api/v1      │
│  Retrofit + LiveData   │ ────────────────────────► │  Sanctum, Policy,        │
└────────────────────────┘                           │  Service, Resource       │
                                                     └───────────┬──────────────┘
┌────────────────────────┐        HTTP + session                 │ Eloquent
│  Browser admin         │ ────────────────────────► /admin      │
│  Blade + Bootstrap 5   │        CSRF token                     ▼
└────────────────────────┘                          ┌──────────────────────────┐
                                                    │  MySQL 8.4.6 (12 tabel)  │
                                                    └──────────────────────────┘
```

Aturan yang tidak boleh dilanggar:

1. Android **tidak pernah** konek langsung ke MySQL.
2. Admin **tidak** memakai API JSON; token Android tidak bisa dipakai untuk aksi admin.
3. **Semua** perhitungan rating di server; Android hanya menampilkan angka.

---

## 3. Cara menjalankan (5 langkah)

### 3.1 Prasyarat

- Windows + PHP 8.2+ (XAMPP) + Composer
- MySQL 8 (di proyek ini: portable di port **3307**) atau MariaDB XAMPP (3306)
- Android Studio 2026.1+ dengan SDK Platform 37, JDK 21+, emulator/perangkat

### 3.2 Langkah

```bash
# ── 1. Database ────────────────────────────────────────────────
cd /c/Users/ezeki/mysql8
./mysql-8.4.6-winx64/bin/mysqld.exe --defaults-file=C:/Users/ezeki/mysql8/my.ini --console
# (biarkan jendela ini terbuka)

# ── 2. Backend ─────────────────────────────────────────────────
cd "…/SpotFinder/backend/spotfinder-backend"
php artisan migrate:fresh --seed        # sekali saja / saat reset data
php artisan serve --host=0.0.0.0 --port=8000

# ── 3. Cek backend ─────────────────────────────────────────────
curl http://127.0.0.1:8000/api/v1/places
# buka http://127.0.0.1:8000/admin

# ── 4. Android ─────────────────────────────────────────────────
# Android Studio → Open → pilih folder android-app
# Emulator: jalankan (base URL default 10.0.2.2)
# Android 17 (API 37) memblokir 10.0.2.2 kecuali izin ACCESS_LOCAL_NETWORK:
# saat pertama dibuka, setujui dialog "Allow … to find, connect to … nearby devices".
# (Izin ini sudah dideklarasikan dan diminta otomatis oleh SplashActivity.)
# Alternatif tanpa dialog: adb reverse tcp:8000 tcp:8000 + build -PapiBaseUrl=http://127.0.0.1:8000/api/v1/
./gradlew assembleDebug

# ── 5. Pasang & buka ───────────────────────────────────────────
adb install -r app/build/outputs/apk/debug/app-debug.apk
adb shell am start -n com.presidentuniversity.madfinal/.ui.splash.SplashActivity
```

### 3.3 Akun demo

| Peran | Email | Password | Dipakai di |
|---|---|---|---|
| Admin | `admin@spotfinder.test` | `admin12345` | `/admin` (browser) |
| Pengguna | `rani@example.test` | `password123` | Aplikasi Android |
| Pengguna lain | `budi@`, `sinta@`, `dimas@`, `yuni@example.test` | `password123` | — |

> Untuk HP fisik: ganti `-PapiBaseUrl=http://<IP-LAN>:8000/api/v1/`, pastikan HP & laptop satu Wi-Fi, dan izinkan port 8000 di Windows Firewall.

---

## 4. Struktur folder dan fungsinya

```
SpotFinder/
├── AGENTS.md                     ← aturan & keputusan final proyek (dibaca lebih dulu)
├── README.md                     ← pintu masuk singkat
├── android-app/                  ← APLIKASI ANDROID (deliverable utama)
│   ├── app/src/main/java/com/presidentuniversity/madfinal/
│   │   ├── data/                 ← lapisan data (API, model, repository, token)
│   │   ├── ui/                   ← layar, adapter, ViewModel
│   │   └── util/                 ← formatter harga/tanggal
│   ├── app/src/main/res/         ← layout XML, warna, string, ikon
│   └── app/src/androidTest/      ← Espresso (test UI di emulator)
│
├── backend/spotfinder-backend/   ← REST API + dashboard admin
│   ├── app/Http/Controllers/     ← Api/V1/* dan Admin/*
│   ├── app/Http/Requests/        ← validasi (Form Request)
│   ├── app/Http/Resources/       ← bentuk JSON
│   ├── app/Models/               ← 12 model Eloquent
│   ├── app/Services/             ← logika bisnis (rating, review, filter)
│   ├── app/Policies/             ← siapa boleh ubah review siapa
│   ├── database/migrations/      ← skema (sumber kebenaran DB)
│   ├── database/seeders/         ← data contoh
│   ├── resources/views/admin/    ← tampilan Blade dashboard
│   ├── routes/api.php            ← endpoint /api/v1
│   ├── routes/web.php            ← route /admin
│   └── tests/Feature/            ← 60 test otomatis
│
├── database/
│   ├── schema.sql                ← dump skema dari MySQL 8 (untuk dibaca/diimpor)
│   └── sample_data.sql           ← data contoh
├── docs/                         ← Phase 1–8, ADR, panduan, bukti
├── postman/                      ← koleksi uji API
└── scripts/                      ← smoke test dashboard admin
```

**Cara membaca proyek dengan cepat:**

1. `AGENTS.md` — batasan & keputusan (10 menit).
2. `docs/Phase_1` → `Phase_8` — kronologi keputusan.
3. `routes/api.php` + `API_Contract.md` — bentuk sistem dari luar.
4. `app/Services/RatingService.php` — inti aturan bisnis.
5. `android-app/.../ui/main/HomeFragment.java` — contoh layar paling representatif.

---

## 5. Alur satu request, dari layar ke database

Contoh: pengguna membuka **Home**.

```
1. MainActivity membuat HomeFragment
2. HomeFragment membuat PlaceListViewModel (bertahan saat rotasi)
3. ViewModel memanggil PlaceRepository.list(...)
4. Repository memanggil ApiService.places(...)  →  Retrofit
5. AuthInterceptor menambahkan header (jika ada token)
6. Laravel: routes/api.php → PlaceController@index
7. PlaceFilterService menyusun query (active + filter + urutan)
8. Eloquent mengambil dari MySQL (rating dari cache kolom places)
9. PlaceSummaryResource mengubah model → array JSON
10. ApiResponse membungkus {success, message, data, meta}
11. ApiCallback mem-parse JSON (atau error 4xx) → ResultCallback
12. ViewModel menaruh hasil di LiveData
13. HomeFragment meng-observe LiveData → PlaceAdapter → RecyclerView
```

Karena semuanya lewat `LiveData`, saat layar diputar ulang datanya tidak hilang dan tidak di-fetch dua kali.

---

## 6. Bagian kode utama — Backend

### 6.1 `routes/api.php` — daftar pintu masuk

```php
Route::prefix('v1')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login',    [AuthController::class, 'login']);

    Route::get('places',                    [PlaceController::class, 'index']);
    Route::get('places/{place:slug}',       [PlaceController::class, 'show']);
    Route::get('places/{place:slug}/reviews', [PlaceController::class, 'reviews']);

    Route::middleware(['auth:sanctum', 'not-blocked'])->group(function () {
        Route::post('places/{place:slug}/reviews', [ReviewController::class, 'store']);
        Route::put('reviews/{review}',             [ReviewController::class, 'update']);
        Route::delete('reviews/{review}',          [ReviewController::class, 'destroy']);
        Route::get('favorites',                    [FavoriteController::class, 'index']);
        // ...
    });
});
```

**Kenapa `{place:slug}`?** URL jadi enak dibaca (`/places/kopi-senja`) dan stabil walau id database berubah. Model `Place` menetapkan `getRouteKeyName() = 'slug'`.

**Kenapa ada middleware `not-blocked`?** Akun yang diblokir harus langsung ditolak walau tokennya masih valid (token juga dicabut saat blokir).

### 6.2 `bootstrap/app.php` — pusat konfigurasi HTTP

Isinya: mendaftarkan route API, alias middleware (`admin`, `not-blocked`), dan **mengubah exception menjadi JSON** yang seragam:

```php
$exceptions->render(function (ValidationException $e, Request $request) {
    return ApiResponse::error('Data yang dikirim tidak valid.', $e->errors(), 422);
});
```

Tanpa ini, aplikasi Android akan menerima halaman HTML error, bukan JSON — dan parsing-nya gagal.

### 6.3 Controller — tipis, hanya mengatur HTTP

Contoh `Api/V1/PlaceController@index`:

```php
$filters = [ 'q' => ..., 'category' => ..., 'price_min' => ..., 'sort' => ... ];
$perPage = min(max((int) $request->query('per_page', 10), 1), 50);
$paginator = $filterService->query($filters)->paginate($perPage);

return ApiResponse::success(
    PlaceSummaryResource::collection($paginator->items())->resolve(),
    'Daftar tempat berhasil diambil.',
    200,
    ['page' => ..., 'total' => ..., 'last_page' => ...]
);
```

Perhatikan: **tidak ada logika bisnis** di controller. Semua penyaringan ada di `PlaceFilterService`, bentuk output di Resource.

### 6.4 `app/Http/Requests/*` — validasi

Contoh `Api/StoreReviewRequest`:

| Aturan | Kode |
|---|---|
| Minimal satu aspek dinilai | `'ratings' => ['required','array','min:1']` |
| Hanya aspek aktif | key dicek terhadap tabel `rating_aspects` |
| Skor 1–5 | `"ratings.{$key}" => ['nullable','integer','between:1,5']` |
| Komentar 10–2000 bila diisi | `['nullable','string','min:10','max:2000']` |
| Maks 5 poin pro/con | `'pros' => ['nullable','array','max:5']` |

**Kenapa tidak di controller?** Karena validasi ini dipakai ulang (create & update) dan pesan errornya otomatis menjadi `errors` di JSON 422. Android menampilkan pesan itu apa adanya.

### 6.5 `app/Services/RatingService.php` — jantung aturan rating

Rumus yang dipakai (dan yang diuji):

```
mean(review)   = rata-rata skor aspek yang benar-benar dinilai pada review itu
rating(tempat) = rata-rata dari mean(review)     ← mean-of-means
skor(aspek)    = rata-rata skor aspek tsb, hanya dari review yang menilainya
```

Implementasi inti:

```php
public function reviewMeans(int $placeId)
{
    return ReviewRating::query()
        ->join('reviews', 'reviews.id', '=', 'review_ratings.review_id')
        ->where('reviews.place_id', $placeId)
        ->where('reviews.status', Review::STATUS_ACTIVE)
        ->whereNull('reviews.deleted_at')          // review dihapus tidak dihitung
        ->groupBy('review_ratings.review_id')
        ->select(DB::raw('AVG(review_ratings.score) as mean'))
        ->pluck('mean');
}

public function overallForPlace(int $placeId): ?float
{
    $means = $this->reviewMeans($placeId);
    return $means->isEmpty() ? null : round((float) $means->avg(), 2);
}
```

Contoh angka (ada di `RatingCalculationTest`):

| Review | Aspek yang dinilai | mean |
|---|---|---|
| R1 | 5,5,5,5,5,5 | 5,00 |
| R2 | 1 | 1,00 |

Hasil: **(5,00 + 1,00) / 2 = 3,00** — bukan rata-rata 7 skor mentah (4,43). Artinya satu review dengan 6 aspek tidak mendominasi dibanding review yang hanya menilai 1 aspek.

`aspectScores()` mengembalikan **semua** aspek aktif; yang belum dinilai punya `score: null` supaya UI menulis "Belum cukup penilaian", bukan 0.

`refreshPlace()` menyimpan hasil ke kolom cache `places.rating_average` & `reviews_count` (dipanggil setiap review berubah, di dalam transaksi).

### 6.6 `app/Services/ReviewService.php` — tulis review secara atomik

```php
return DB::transaction(function () use ($user, $place, $data) {
    $existing = Review::withTrashed()
        ->where('user_id', $user->id)->where('place_id', $place->id)->first();

    if ($existing && $existing->deleted_at === null) {
        throw new ReviewAlreadyExistsException();   // 422, satu review per tempat
    }
    // jika dulu dihapus → dipulihkan, bukan diduplikasi (unique constraint tetap berlaku)
    ...
    $this->syncRatings($review, $data['ratings']);
    $this->syncPoints($review, $data['pros'] ?? [], $data['cons'] ?? []);
    $this->ratingService->refreshPlace($place);
    return $review;
});
```

`moderate()` menangani `hide / restore / delete`, **wajib alasan**, menulis `moderation_logs`, lalu menghitung ulang rating.

### 6.7 Model — relasi & scope

`app/Models/Place.php`:

```php
public function scopeOrderedByRating(Builder $query): Builder
{
    return $query
        ->orderByRaw('rating_average IS NULL ASC')  // yang punya rating dulu
        ->orderByDesc('rating_average')
        ->orderByDesc('reviews_count')
        ->orderBy('name');
}
```

`Review` memakai `SoftDeletes`; `active()` = `status='active'` + belum dihapus. `ReviewPoint` menyimpan `pro`/`con` (menggantikan tabel `review_pros`/`review_cons` di draf awal).

### 6.8 `app/Http/Resources/*` — bentuk JSON

Resource memisahkan **model** dari **kontrak API**. Contoh `PlaceDetailResource` menambahkan field yang dihitung saat request (`aspect_scores`, `is_favorite`) tanpa mengubah model. Ini yang membuat Android punya tipe data stabil.

### 6.9 `app/Http/Responses/ApiResponse.php`

Membungkus semua respons:

```json
{ "success": true, "message": "...", "data": {...}, "meta": {...} }
{ "success": false, "message": "...", "errors": { "ratings.wifi": ["..."] } }
```

Konsistensi ini yang dipakai `ApiCallback` di Android untuk menampilkan pesan error dari server tanpa parsing khusus.

### 6.10 `app/Policies/ReviewPolicy.php`

```php
public function update(User $user, Review $review): bool
{
    return $user->id === $review->user_id && ! $user->isBlocked() && $review->isActive();
}
```

Dicek dengan `$this->authorize('update', $review)` → 403 bila bukan pemilik. **Otorisasi di server**, bukan sekadar menyembunyikan tombol di aplikasi.

### 6.11 Admin: controller + Blade

- `routes/web.php` → prefix `/admin` dengan middleware `auth` + `admin`.
- `Admin\PlaceController` menangani CRUD tempat + sinkronisasi fasilitas tri-state.
- `Admin\ReviewController` menangani daftar & moderasi (alasan wajib ≥ 5 karakter).
- Layout: `resources/views/admin/layouts/app.blade.php` (sidebar hijau, Bootstrap 5 dari CDN).
- Tabel memakai `{{ $places->links() }}` (Bootstrap pagination, di-set di `AppServiceProvider`).

### 6.12 Migrations & seeders

- Migration = sumber kebenaran skema. 12 tabel domain + tabel framework.
- `CHECK (score BETWEEN 1 AND 5)` ditambahkan lewat `DB::statement` (bukan validasi aplikasi saja).
- Seeder: 6 aspek, 5 kategori, 9 fasilitas, 6 akun, 12 tempat (1 nonaktif), 13 review dengan kombinasi aspek berbeda.

### 6.13 Artisan command

```bash
php artisan spotfinder:recalculate-ratings   # hitung ulang cache rating semua tempat
```

Dipakai bila data diubah di luar aplikasi (mis. impor SQL manual).

### 6.14 Foto review — dari galeri ke MySQL (fitur tambahan)

Pengguna dapat melampirkan **satu foto** pada review, maksimum **1 MB**, format JPG/PNG/WEBP.

```
1. ReviewFormActivity → tombol "Pilih foto" → ActivityResultContracts.GetContent("image/*")
   (memakai Photo Picker Android; tidak butuh izin storage)
2. Ukuran dibaca lewat ContentResolver (kolom OpenableColumns.SIZE) → >1 MB langsung ditolak
3. Foto valid ditampilkan sebagai pratinjau + info "nama • xx KB"
4. Saat Kirim: ReviewRepository menyusun multipart
   (ratings[wifi]=5, comment, pros[i], cons[i], photo=<bytes>)
5. Laravel: StoreReviewRequest memvalidasi `photo` → image, mimes:jpg,jpeg,png,webp, max:1024
6. ReviewService::applyPhoto → disimpan ke disk `storage/app/public/reviews/<hash>.png`
7. Kolom `reviews.photo_path` + `reviews.photo_size` menyimpan metadata; review lama tetap utuh
8. ReviewResource mengirim `photo_url` (absolute, host mengikuti request: 127.0.0.1 atau 10.0.2.2)
9. ReviewAdapter memuat gambar lewat `util/ImageLoader.java` (HttpURLConnection + LruCache,
   tanpa library tambahan) dan menampilkannya di kartu review
10. Admin melihat foto yang sama di /admin/reviews/{id}
```

**Kenapa file di disk, bukan BLOB di MySQL?** Isi gambar 1 MB × ratusan review membuat tabel cepat
besar dan lambat di-backup. Praktik umum: file di storage, metadata + path di database. Yang
disimpan di MySQL adalah `photo_path` dan `photo_size`, jadi datanya tetap terlacak dan bisa dihapus
bersama review. Jumlah kolom/berkas bisa diverifikasi dengan `scripts/db-peek.sh`.

**Prasyarat sekali saja:** `php artisan storage:link` (membuat `public/storage` → `storage/app/public`).
Sudah dijalankan di mesin ini; di mesin lain wajib diulang bila foto ingin tampil.

**Saat mengubah review:** memilih foto baru akan mengganti file lama (file lama dihapus). Bila tidak
memilih foto, foto lama tetap dipakai.

---

## 7. Bagian kode utama — Android

### 7.1 `app/build.gradle.kts` — identitas & konfigurasi

```kotlin
android {
    namespace = "com.presidentuniversity.madfinal"
    compileSdk = 37

    defaultConfig {
        applicationId = "com.presidentuniversity.madfinal"
        minSdk = 24            // Android 7.0+
        targetSdk = 37

        val apiBaseUrl = (project.findProperty("apiBaseUrl") as String?)
            ?: "http://10.0.2.2:8000/api/v1/"
        buildConfigField("String", "API_BASE_URL", "\"$apiBaseUrl\"")
    }
}
```

**Kenapa base URL bisa di-override?** Karena alamat backend berbeda untuk emulator (`10.0.2.2`), emulator dengan `adb reverse` (`127.0.0.1`), dan HP fisik (IP LAN). Satu baris build, tanpa mengubah kode.

### 7.2 `AndroidManifest.xml`

- `INTERNET` + `ACCESS_NETWORK_STATE`.
- `android:name=".SpotFinderApp"` (menginisialisasi `TokenManager`).
- `usesCleartextTraffic="true"` **hanya untuk pengembangan HTTP lokal**.
- Splash adalah launcher; aktivitas lain tidak diekspor (kecuali splash).

### 7.3 `data/api/ApiService.java` — deklarasi endpoint

```java
@GET("places")
Call<ApiResponse<List<PlaceSummary>>> places(
        @Query("q") String q,
        @Query("category") String category,
        @Query("price_max") Integer priceMax,
        @Query("sort") String sort,
        @Query("facilities[]") List<String> facilities,
        @Query("page") int page,
        @Query("per_page") int perPage);
```

Retrofit mengubah ini menjadi HTTP call; tidak ada `HttpURLConnection` manual.

### 7.4 `data/api/ApiClient.java` + `AuthInterceptor.java`

```java
Request request = original.newBuilder()
        .header("Authorization", "Bearer " + token)
        .header("Accept", "application/json")
        .build();
```

Interceptor menambahkan token ke **setiap** request, jadi Activity/ViewModel tidak perlu memikirkan header. Timeout 20 detik — di emulator lambat ini penting.

### 7.5 `data/local/TokenManager.java` — penyimpanan token

Memakai **EncryptedSharedPreferences** (AES256-GCM) dengan fallback ke `SharedPreferences` private bila keystore bermasalah, supaya aplikasi tidak crash di perangkat tertentu.

```java
public void saveSession(String token, int userId, String name, String email) { ... }
public boolean isLoggedIn() { String t = getToken(); return t != null && !t.isEmpty(); }
```

### 7.6 `data/model/*` — kelas data

Model Gson 1:1 dengan JSON (`@SerializedName("rating_average")`). Poin penting: `AspectScore.score` bertipe `Double` (nullable) supaya "belum ada penilaian" tidak berubah jadi `0`.

### 7.7 `data/repository/*` + `ApiCallback.java`

Repository menyembunyikan detail HTTP. Semua mengembalikan satu bentuk callback:

```java
void onSuccess(T data, Meta meta, String message);
void onError(String message, Map<String, List<String>> fieldErrors);
```

`ApiCallback` membaca body error 4xx/5xx dan mengeluarkan `message` + `errors` — jadi layar bisa menampilkan pesan validasi server (mis. "Pilih minimal satu aspek") tanpa logika tambahan.

### 7.8 `ui/viewmodel/PlaceListViewModel.java`

```java
public void refresh() {
    loading.setValue(true);
    repository.list(query, category, priceMax, sort, facilities, 1, new ResultCallback<List<PlaceSummary>>() {
        @Override public void onSuccess(List<PlaceSummary> data, Meta meta, String message) {
            loading.setValue(false);
            places.setValue(data);
            lastPage = meta == null || meta.lastPage <= 1;
            empty.setValue(data == null || data.isEmpty());
        }
        @Override public void onError(String message, Map<String, List<String>> errors) {
            loading.setValue(false);
            error.setValue(message);
        }
    });
}
```

ViewModel memegang state (loading/empty/error/data) sehingga Fragment cukup meng-observe. `loadMore()` dipakai untuk pagination saat scroll.

### 7.9 `ui/main/HomeFragment.java` — contoh layar

Bagian pentingnya:

1. Membuat adapter + LayoutManager.
2. `addOnScrollListener` → memanggil `loadMore()` saat mendekati item terakhir.
3. `SwipeRefreshLayout` → `refresh()`.
4. Chip filter (WiFi / Murah / Stop kontak) → mengubah filter lalu fetch ulang.
5. `observe()` memetakan `LiveData` ke elemen UI (progress, empty, error+retry).

```java
viewModel.getError().observe(getViewLifecycleOwner(), message -> {
    if (message == null) { binding.errorView.setVisibility(View.GONE); return; }
    binding.textError.setText(message);
    binding.errorView.setVisibility(View.VISIBLE);
});
```

### 7.10 `ui/adapter/PlaceAdapter.java`

Memetakan `PlaceSummary` ke `item_place.xml`. Aturan tampilan yang dijaga:

```java
binding.textRating.setText(Formatter.rating(place.ratingAverage, place.reviewsCount));
binding.textPrice.setText(price != null ? price : "Harga belum tersedia");
```

`Formatter.rating(null, 0)` → **"Belum ada rating"**, bukan "0,00". Ini diuji unit test.

### 7.11 Layout XML & design token

- `res/values/colors.xml`: hijau `#245B4A`, aksen `#E6A34A`, latar `#F7F7F4`.
- `res/values/themes.xml`: Material Components, `NoActionBar`.
- Kartu memakai `Widget.SpotFinder.Card` (radius 14dp, stroke 1dp).
- Status kosong/loading/error konsisten di setiap layar.

### 7.12 Navigasi

- Bottom navigation: Beranda / Jelajahi / Favorit / Profil (Fragment).
- Detail tempat: `Intent` + `EXTRA_SLUG`.
- Form review: `Intent` dengan slug, nama tempat, dan (mode edit) id review + rating lama.
- Hasil form dikembalikan lewat `startActivityForResult` → detail dimuat ulang agar rating terlihat berubah.

### 7.13 `androidTest/*` — test UI nyata (Espresso)

| File | Isi |
|---|---|
| `AuthFlowTest.java` | isi form login → tekan MASUK → token tersimpan → buka Profil → teks "Rani" tampil |
| `ReviewSubmitTest.java` | buka form (`teras-kopi`), set rating WiFi lewat `ViewAction` khusus, submit, pastikan form menutup |
| `TestSupport.java` | helper login via API + hapus review lama agar test bisa diulang |

Jalankan:

```bash
adb reverse tcp:8000 tcp:8000
./gradlew connectedDebugAndroidTest -PapiBaseUrl=http://127.0.0.1:8000/api/v1/
```

---

## 8. Database: 12 tabel dan rumus rating

| Tabel | Isi | Relasi penting |
|---|---|---|
| `users` | akun + role + status blokir | 1:N review, favorit, laporan |
| `categories` | kategori tempat | 1:N places |
| `places` | tempat + harga + status + cache rating | N:1 kategori |
| `facilities` | master fasilitas | N:M via `place_facilities` |
| `place_facilities` | status fasilitas per tempat (3 nilai) | — |
| `rating_aspects` | 6 aspek: price, wifi, facility, comfort, cleanliness, atmosphere | 1:N review_ratings |
| `reviews` | review + status + soft delete + foto | N:1 user, N:1 place |
| `review_ratings` | skor 1–5 per aspek per review | — |
| `review_points` | kelebihan (`pro`) / kekurangan (`con`) | — |
| `favorites` | favorit pengguna | unik (user, place) |
| `reports` | laporan review | unik (review, reporter) |
| `moderation_logs` | audit tindakan admin | — |

**Constraint yang dijaga database (bukan hanya aplikasi):**

- `users.email` unik, `places.slug` unik.
- `reviews (user_id, place_id)` unik → satu review per orang per tempat.
- `review_ratings (review_id, rating_aspect_id)` unik.
- `CHECK (score BETWEEN 1 AND 5)`.
- `favorites (user_id, place_id)` unik.

**Status yang sering ditanya:**

| Kolom | Nilai | Arti |
|---|---|---|
| `places.status` | active / inactive | inactive tidak muncul di API publik |
| `reviews.status` | active / hidden | hidden tidak tampil & tidak dihitung |
| `reviews.deleted_at` | timestamp | soft delete, data tetap ada untuk audit |
| `place_facilities.status` | available / unavailable / unknown | "belum diketahui" ≠ "tidak tersedia" |

Detail kolom: `docs/Database_Dictionary.md`. Skema SQL: `database/schema.sql` (dump dari MySQL 8, sudah diuji impor).

---

## 9. Daftar API

Base: `http://127.0.0.1:8000/api/v1` · Auth: `Authorization: Bearer <token>`

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/auth/register` | publik |
| POST | `/auth/login` | publik |
| POST | `/auth/logout` | token |
| GET | `/auth/me` | token |
| GET | `/places?q=&category=&price_max=&facilities[]=&sort=&page=` | publik |
| GET | `/places/{slug}` | publik |
| GET | `/places/{slug}/reviews` | publik |
| POST | `/places/{slug}/reviews` | token — JSON, atau **multipart** bila menyertakan foto |
| PUT/PATCH | `/reviews/{id}` | token + pemilik (JSON atau multipart) |
| DELETE | `/reviews/{id}` | token + pemilik |
| GET | `/me/reviews` | token |
| POST | `/reviews/{id}/report` | token |
| GET | `/favorites` | token |
| POST/DELETE | `/favorites/{slug}` | token |
| GET | `/meta/categories` · `/meta/facilities` · `/meta/aspects` | publik |

Contoh respons detail tempat (dipotong):

```json
{
  "success": true,
  "data": {
    "name": "Kopi Senja",
    "rating_average": 4.17,
    "reviews_count": 3,
    "area": "President University",
    "price_min": 15000, "price_max": 35000,
    "facilities": [
      { "key": "wifi", "name": "WiFi", "status": "available" },
      { "key": "toilet", "name": "Toilet", "status": "unknown" }
    ],
    "aspect_scores": [
      { "key": "price", "name": "Harga", "score": 3.5, "ratings_count": 2 },
      { "key": "cleanliness", "name": "Kebersihan", "score": null, "ratings_count": 0 }
    ]
  }
}
```

Kontrak lengkap + contoh error: `docs/API_Contract.md`. Koleksi Postman: `postman/SpotFinder_API.postman_collection.json`.

**Foto review di JSON review** (fitur tambahan): setiap objek review memuat
`"photo_url": "http://10.0.2.2:8000/storage/reviews/<hash>.png"` dan `"photo_size": 57303`
(null bila tanpa foto). Unggah lewat `multipart/form-data` dengan field `photo`;
batas 1 MB divalidasi di aplikasi **dan** di server (`max:1024`).

---

## 10. Pengujian: apa yang diuji dan bagaimana

| Lapisan | Perintah | Jumlah | Hasil |
|---|---|---|---|
| Backend (feature/unit) | `DB_PORT=3307 php artisan test` | 60 test | **lulus**, 189 assertion |
| Android unit (JVM) | `./gradlew testDebugUnitTest` | 6 test | **lulus** |
| Android UI (emulator) | `./gradlew connectedDebugAndroidTest` | 2 test | **lulus** |
| Dashboard admin | `bash scripts/smoke-admin.sh` | 10 cek | **OK** |
| API manual | curl | — | 200 / 201 / 422 sesuai skenario |

Yang **khusus** diuji karena rawan salah:

1. Rumus rating mean-of-means vs mean-of-all-scores.
2. Aspek tanpa penilaian → `null` (bukan 0).
3. Review `hidden` dan `deleted` keluar dari rating.
4. Satu review per pengguna per tempat; update/delete hanya oleh pemilik.
5. Unique & CHECK constraint ditolak di level database.
6. Admin: akses non-admin 403, moderasi tanpa alasan ditolak, blokir mencabut token.
7. UI: login lewat form benar-benar menyimpan token; submit review benar-benar menutup form dan menulis baris di database.

Bukti mentah: `docs/evidence/` (XML test, output test, query `information_schema`), screenshot di `docs/screenshots/`.

---

## 11. Keputusan desain dan alasannya

| Keputusan | Alasan | ADR |
|---|---|---|
| Laravel 12 di PHP 8.2 | Mesin hanya punya PHP 8.2; Laravel 13 butuh 8.3+ | ADR-001 |
| MySQL 8.4.6 portable (port 3307) | Memenuhi syarat "MySQL 8" tanpa installer/admin, tanpa bentrok MariaDB | ADR-008 |
| Skema kompatibel MySQL **dan** MariaDB | Pindah engine tanpa ubah migration (terbukti) | ADR-002 |
| Cache rating di tabel `places` | Sorting Home butuh agregat; menghitung ulang tiap query mahal | ADR-004 |
| Rating = mean-of-means | Mencegah review dengan banyak aspek mendominasi | Phase 4 §9 |
| Aspek opsional (minimal satu) | Pengguna hanya menilai yang ia pahami | AGENTS §4 |
| Publikasi review langsung | Tidak ada antrean admin; moderasi pasca-publikasi + laporan | AGENTS §4 |
| Admin Blade + session, bukan API | Permukaan serangan lebih kecil; token Android tak bisa jadi admin | ADR-005 |
| AGP 9.4.1 / Gradle 9.6 / compileSdk 37 | Kombinasi yang cocok dengan Android Studio 2026.1 + JDK 25 | ADR-006 |
| Build Android dari salinan lokal | OneDrive Files On-Demand membuat Gradle gagal snapshot XML | ADR-007 |

Semua ADR ada di `docs/adr/`.

---

## 12. Masalah yang pernah terjadi dan solusinya

| Gejala | Penyebab | Solusi |
|---|---|---|
| `composer: command not found` | belum di PATH | `php C:/Users/<user>/composer.phar …` |
| Gradle: `not a regular file` | folder OneDrive | build dari `C:\Users\<user>\spotfinder-build\android-app` |
| Emulator: "Tidak dapat terhubung ke server" | (1) `.env` hilang → backend balas 500, atau (2) Android 17 menolak `10.0.2.2` karena izin `ACCESS_LOCAL_NETWORK` belum diberikan | (1) `cp .env.example .env` + `DB_PORT=3307` + `key:generate`; (2) setujui dialog saat splash / `pm grant com.presidentuniversity.madfinal android.permission.ACCESS_LOCAL_NETWORK` |
| `adb install` → `Broken pipe` | emulator lambat / path MSYS | `adb push` ke `/data/local/tmp` lalu `pm install -r -t` |
| Espresso: `NoSuchMethodException: InputManager.getInstance` | Espresso 3.6.1 tidak kompatibel API 37 | naik ke Espresso **3.7.0** |
| Admin POST → 419 | cookie/CSRF tidak tersimpan (curl) | pakai `-c/-b` cookie jar, ambil `_token` dari form |
| Rating tempat terlihat 0 setelah impor SQL | cache tidak dihitung ulang | `php artisan spotfinder:recalculate-ratings` |
| `taskkill /IM mysqld.exe` mematikan dua database | MariaDB & MySQL 8 sama-sama `mysqld.exe` | hentikan lewat Ctrl+C / `mysqladmin shutdown` |
| Tombol "Ubah/Hapus" tidak muncul di review sendiri | endpoint daftar review bersifat publik, guard `web` tidak membaca Bearer token | gunakan `$request->user('sanctum')` (sudah diperbaiki + dites) |
| Bintang rating tidak bisa ditekan (tidak muncul apa-apa) | `RatingBar` memakai style `ratingBarStyleSmall`, yang menurut dokumentasi Android hanya untuk indikator dan tidak mendukung interaksi | pakai style default (`ratingBarStyle`) + `android:isIndicator="false"` — sudah diperbaiki di `item_rating_input.xml` |
| Upload foto ditolak "Ukuran foto maksimal 1 MB" | file > 1024 KB (validasi server `max:1024`) | kompres/perkecil foto; aplikasi juga menolak sebelum dikirim bila ukuran > 1 MB |
| Foto tersimpan di DB tetapi tidak tampil di aplikasi/browser | `public/storage` belum ada (symlink) | `php artisan storage:link` di `backend/spotfinder-backend` |
| Foto tidak tampil hanya di emulator | `photo_url` memakai host yang salah (`localhost`) | pastikan backend diakses lewat `10.0.2.2`; `photo_url` mengikuti host request, jadi otomatis benar |
| Ubah review + foto → `422 "Data yang dikirim tidak valid"` | PHP **tidak** mengisi `$_POST` untuk body multipart pada request `PUT` | kirim `POST /reviews/{id}` dengan field `_method=PUT` (method spoofing) — sudah diterapkan di `ReviewRepository.update()` |

---

## 13. Batasan dan rencana lanjutan

**Batasan MVP (disengaja, bukan bug):**

- Tanpa GPS/peta — lokasi berupa alamat teks + area.
- Tanpa foto tempat — selalu placeholder.
- Tanpa notifikasi, chat, pembayaran, rekomendasi personal.
- Pencarian `LIKE '%kata%'` — cukup untuk puluhan tempat, bukan ribuan.
- Token Sanctum belum diberi kedaluwarsa.
- Belum ada HTTPS di lokal (produksi wajib; lihat `Deployment_Guide.md`).

**Rencana lanjutan (kalau proyek diteruskan):**

1. Foto tempat + moderasi gambar.
2. Peta & jarak dari kampus.
3. Fulltext search + sinonim.
4. Notifikasi saat review dimoderasi.
5. CI (GitHub Actions) menjalankan 60 test + 6 unit + 2 UI test.

---

## 14. Glosarium

| Istilah | Arti di proyek ini |
|---|---|
| **Aspek** | Dimensi penilaian: harga, WiFi, fasilitas, kenyamanan, kebersihan, suasana |
| **Mean-of-means** | Rating tempat = rata-rata dari rata-rata tiap review (bukan rata-rata semua skor) |
| **Sanctum** | Paket Laravel untuk token API (`Bearer …`) |
| **Soft delete** | Baris tidak dihapus fisik; diberi `deleted_at` agar tetap bisa diaudit |
| **Policy** | Kelas yang menentukan boleh/tidaknya aksi (mis. ubah review orang lain) |
| **Form Request** | Kelas validasi Laravel yang dipanggil sebelum controller |
| **Resource** | Kelas yang mengubah model menjadi JSON (kontrak API) |
| **Service** | Kelas logika bisnis (rating, review, filter) yang dipakai controller & command |
| **ViewModel** | Penjaga state layar yang bertahan saat rotasi |
| **Repository** | Lapisan pemanggil API yang dipakai ViewModel |
| **LiveData** | Objek data yang bisa di-observe UI secara reaktif |
| **Instrumentation test** | Test yang berjalan di emulator dan menggerakkan UI asli (Espresso) |
| **Cache rating** | Kolom `places.rating_average/reviews_count` hasil hitung ulang, bukan sumber kebenaran |

---

## 15. Checklist demo ke dosen

**Persiapan (5 menit sebelum):**

```bash
# 1. MySQL 8 hidup
cd /c/Users/ezeki/mysql8 && ./mysql-8.4.6-winx64/bin/mysqld.exe --defaults-file=C:/Users/ezeki/mysql8/my.ini --console

# 2. Backend hidup
cd "…/backend/spotfinder-backend" && php artisan serve --host=0.0.0.0 --port=8000

# 3. Emulator + aplikasi
adb reverse tcp:8000 tcp:8000
adb shell am start -n com.presidentuniversity.madfinal/.ui.splash.SplashActivity
```

**Urutan demonstrasi (7 menit):**

1. **Home** — tunjukkan urutan berdasarkan rating dan label "Area President University".
2. **Filter** — chip WiFi + Murah, tunjukkan hasil berubah dan ringkasan filter.
3. **Detail** — rating per aspek, fasilitas (sebutkan beda "belum diketahui" vs "tidak tersedia"), review + kelebihan/kekurangan.
4. **Login** — `rani@example.test` / `password123`.
5. **Tulis review** — pilih 2 aspek, isi komentar, kirim → rating tempat berubah di layar.
6. **Ubah review** — buka lagi, ubah skor, simpan.
7. **Favorit** — simpan tempat, buka tab Favorit.
8. **Admin** — buka `http://127.0.0.1:8000/admin`, login admin, sembunyikan review tadi dengan alasan → tunjukkan review hilang & rating turun.
9. **Bukti teknis** (kalau ditanya) — jalankan `DB_PORT=3307 php artisan test` (57 lulus) dan tunjukkan `docs/evidence/`.

**Pertanyaan yang mungkin muncul:**

| Pertanyaan | Jawaban singkat |
|---|---|
| "Ini web atau Android?" | Aplikasinya Android native (Java + XML). Laravel hanya API + dashboard admin. |
| "Kenapa rating begitu?" | Rata-rata dari rata-rata review, supaya review 1 aspek dan 6 aspek berbobot sama. |
| "Kalau dua orang review tempat sama?" | Boleh; satu orang hanya satu review per tempat (unique constraint). |
| "Bagaimana mencegah review palsu?" | Laporan pengguna + moderasi admin + audit log; tidak ada antrean persetujuan. |
| "Database-nya apa?" | MySQL 8.4.6, 12 tabel, constraint di level database. |
| "Cara jalankan di laptop lain?" | `docs/Setup_Guide_Windows.md`. |
