# SpotFinder — Phase 7: Testing & Evaluation

> **Status:** Dijalankan (bukti nyata, bukan rencana)
> **Tanggal:** 5 Desember 2026
> **Lingkungan:** Windows 11, PHP 8.2.12, Laravel 12.75, MariaDB 10.4.32, Android Emulator API 37 (Pixel 7)

---

## 1. Ringkasan hasil

| Suite | Perintah | Hasil |
|---|---|---|
| Backend feature/unit | `DB_PORT=3307 php artisan test` (MySQL 8.4.6) | **57 lulus / 0 gagal**, 175 assertion |
| Android unit (JVM) | `./gradlew testDebugUnitTest` | **6 lulus / 0 gagal** (`FormatterTest`) |
| Android UI (instrumentation) | `./gradlew connectedDebugAndroidTest` | **2 lulus / 0 gagal**: login lewat form + submit review lewat form |
| Android build | `./gradlew assembleDebug` | **BUILD SUCCESSFUL**, APK 7,4 MB |
| Android instalasi | `adb shell pm install -r` | `Success` |
| Android launch | `adb shell am start …SplashActivity` | `MainActivity` menjadi `ResumedActivity` |
| API manual (curl) | lihat §3 | 200/201/422 sesuai harapan |
| Admin dashboard smoke | `bash scripts/smoke-admin.sh` | **10/10 OK** |

Tidak ada hasil yang dilaporkan lulus tanpa benar-benar dijalankan.

---

## 2. Test backend (detail)

### 2.1 `AuthApiTest` (7 test)

| Skenario | Harapan | Status |
|---|---|---|
| Register valid | 201, token, password ter-hash | Lulus |
| Email duplikat | 422 + `errors.email` | Lulus |
| Login password salah | 401 | Lulus |
| Login valid | 200 + token | Lulus |
| Akun diblokir login | 403 | Lulus |
| `/auth/me` tanpa token | 401 | Lulus |
| Logout mencabut token | token terhapus (count 0) | Lulus |

### 2.2 `PlaceApiTest` (9 test)

| Skenario | Harapan | Status |
|---|---|---|
| Hanya tempat `active` | tempat nonaktif tidak muncul | Lulus |
| Urutan Home | berating dulu, lalu tanpa rating | Lulus |
| Pencarian nama & alamat | hasil relevan | Lulus |
| Filter kategori | hanya kategori itu | Lulus |
| Filter harga | `price_max` sesuai | Lulus |
| Filter fasilitas | hanya status `available` cocok (`unavailable`/`unknown` tidak) | Lulus |
| Hasil kosong | `data: []`, `meta.total: 0` | Lulus |
| Detail | `rating_average`, `aspect_scores`, status fasilitas | Lulus |
| Detail tempat nonaktif | 404 | Lulus |

### 2.3 `RatingCalculationTest` (6 test)

| Skenario | Harapan | Status |
|---|---|---|
| Mean-of-means, bukan mean semua skor | R1 (6×5) + R2 (1) → **3.00** | Lulus |
| Rata-rata aspek hanya dari yang menilai | WiFi 4.5 (2 penilai), Harga 2.0 (1), Kebersihan `null` | Lulus |
| Tempat tanpa review | `rating_average = null`, `count = 0` | Lulus |
| Review disembunyikan keluar dari rating | 4.0 → 3.0 | Lulus |
| Review dipulihkan kembali dihitung | `null` → 5.0 | Lulus |
| Review dihapus keluar dari rating | `null` + soft-deleted | Lulus |

### 2.4 `ReviewApiTest` (10 test)

| Skenario | Harapan | Status |
|---|---|---|
| Guest membuat review | 401 | Lulus |
| Buat review aspek pilihan | 201, 2 rating, 2 poin, cache 4.5 | Lulus |
| Tanpa aspek | 422 `errors.ratings` | Lulus |
| Skor 6 dan 0 | 422 | Lulus |
| Key aspek asing (`parking`) | 422 | Lulus |
| Review ganda | 422, hanya 1 baris | Lulus |
| Update review sendiri | 200, rating dihitung ulang | Lulus |
| Update review orang lain | 403 | Lulus |
| Hapus review sendiri | 200, soft delete, rating null | Lulus |
| Review hidden tidak tampil publik | tidak muncul di list | Lulus |
| `/me/reviews` | hanya milik sendiri, `place_name` terisi | Lulus |

### 2.5 `FavoriteApiTest` (4 test)

Butuh login (401), tambah+list, idempoten (201 lalu 200, 1 baris), hapus. Semua lulus.

### 2.6 `ConstraintTest` (6 test) — integritas di level database

| Constraint | Hasil |
|---|---|
| `users.email` unik | QueryException |
| `places.slug` unik | QueryException |
| `reviews(user_id, place_id)` unik | QueryException |
| `favorites(user_id, place_id)` unik | QueryException |
| `score = 9` ditolak CHECK | QueryException |
| `score = 0` ditolak CHECK | QueryException |

### 2.7 `AdminDashboardTest` (10 test)

| Skenario | Harapan | Status |
|---|---|---|
| Guest ke `/admin` | redirect ke login | Lulus |
| Pengguna biasa ke `/admin` | 403 | Lulus |
| Login admin valid | redirect dashboard + authenticated | Lulus |
| Login pengguna biasa lewat form admin | error, tetap guest | Lulus |
| Tambah tempat, `price_max < price_min` | error validasi | Lulus |
| Tambah tempat valid | redirect + tersimpan | Lulus |
| Nonaktifkan tempat | status `inactive` | Lulus |
| Sembunyikan review | status hidden, rating null, `moderation_logs` tercatat | Lulus |
| Moderasi tanpa alasan | error `reason`, review tetap aktif | Lulus |
| Tangani laporan | status `reviewed`, `handled_by` terisi | Lulus |
| Blokir pengguna | `is_blocked`, token dicabut | Lulus |
| Blokir diri sendiri | error, tidak berubah | Lulus |

---

## 3. Verifikasi API manual (curl, server berjalan)

```
GET  /api/v1/places                              → 200, 11 tempat, urut rating desc
GET  /api/v1/places/kopi-senja                   → 200, rating 4.17, 8 fasilitas,
                                                   aspect_scores: price 3.5, wifi 4.33,
                                                   cleanliness 4.5
POST /api/v1/auth/login (rani)                   → 200 + token
POST /api/v1/places/nako-cafe/reviews            → 201, rating_average 4.5
POST /api/v1/places/nako-cafe/reviews (ulang)    → 422 "Kamu sudah menulis review…"
GET  /admin (tanpa sesi)                         → 302 → /admin/login
GET  /admin/login                                → 200
```

---

## 4. Test Android (JVM)

`FormatterTest` (6 test) mengunci aturan tampilan yang paling rawan salah:

| Test | Hasil |
|---|---|
| Format rentang harga Rupiah | Lulus |
| Harga tunggal (`max = null`) | Lulus |
| Harga tidak diketahui → `null` (bukan "Rp0") | Lulus |
| Rating tanpa review → "Belum ada rating" (bukan 0) | Lulus |
| Rating + jumlah review ("4,17 · 3 review") | Lulus |
| Parse tanggal ISO-8601 dengan timezone | Lulus |

Laporan XML: `app/build/test-results/testDebugUnitTest/TEST-com.spotfinder.app.util.FormatterTest.xml`
→ `tests="6" failures="0" errors="0"`.

---

## 5. Uji manual di emulator

### 5.1 Yang berhasil diverifikasi (screenshot di `docs/screenshots/`)

| Langkah | Bukti |
|---|---|
| Splash → Main | `ResumedActivity=MainActivity` di logcat |
| Home memuat daftar tempat | 5 kartu tampil: Perpustakaan Kopi 4,60 · 1 review, Angkringan Kampus 4,50, Studio Brew 4,40, Teras Kopi 4,33, Ruang Kerja 24 4,25 — urutan sesuai aturan Home |
| Kartu menampilkan harga & fasilitas | "Rp15.000 – Rp40.000", "WiFi · Stop Kontak · AC" |
| Buka detail tempat | `GET /api/v1/places/perpustakaan-kopi` → 200; layar menampilkan rating, harga, alamat, deskripsi, 6 chip fasilitas |
| Rating per aspek | Harga 4.0, WiFi 5.0, Fasilitas 4.0, Kenyamanan 5.0, Suasana 5.0 dengan bar |
| Kelebihan/kekurangan | "+ Tenang" dan "Belum ada kekurangan yang dilaporkan." |
| Review tampil | Yuni · 5 Des 2026 · 4.60 · komentar + ringkasan aspek |
| Tombol aksi | SIMPAN, TULIS REVIEW, LAPORKAN REVIEW |
| State error jaringan | "Tidak dapat terhubung ke server. Pastikan backend berjalan." + COBA LAGI (terbukti saat backend tidak terjangkau) |
| Layar login | Field email/password, tombol MASUK, link "Buat akun" |

Logcat (bukti jaringan nyata):

```
I okhttp.OkHttpClient: --> GET http://127.0.0.1:8000/api/v1/places?page=1&per_page=10
I okhttp.OkHttpClient: <-- 200 OK http://127.0.0.1:8000/api/v1/places?page=1&per_page=10
I okhttp.OkHttpClient: <-- 200 OK http://127.0.0.1:8000/api/v1/places/perpustakaan-kopi
I okhttp.OkHttpClient: <-- 200 OK http://127.0.0.1:8000/api/v1/places/perpustakaan-kopi/reviews?page=1
```

### 5.2 Alur login & tulis review — diverifikasi lewat instrumentation test

Percobaan awal memakai `adb shell input text` gagal karena emulator API 37 di mesin ini lambat dan System UI/Launcher berulang kali ANR. Karena itu alur tersebut dipindahkan ke **instrumentation test (Espresso)** yang menggerakkan UI asli tanpa bergantung pada IME:

`app/src/androidTest/java/com/spotfinder/app/`

| Test | Langkah nyata yang dijalankan | Hasil |
|---|---|---|
| `AuthFlowTest` | Buka `LoginActivity` → isi email/password Rani → tekan MASUK → token tersimpan → buka `MainActivity` → tekan tab Profil → cek nama "Rani" | **Lulus (17,9 s)** |
| `ReviewSubmitTest` | Login via API untuk state, buka `ReviewFormActivity` (`teras-kopi`), tunggu aspek dari `/meta/aspects`, set rating WiFi = 5, isi komentar, tekan Kirim, tunggu activity menutup | **Lulus (6,1 s)** |

Bukti tambahan: setelah test, baris review benar-benar ada di MySQL 8:

```
id  name   place       comment
14  Rani   Teras Kopi  WiFi kencang dan tempatnya nyaman untuk kerja sore.
```

Artifact: `docs/evidence/android-instrumentation-tests.xml` (`tests="2" failures="0" errors="0"`).

Catatan teknis: Espresso **3.6.1 gagal di API 37** (`NoSuchMethodException: InputManager.getInstance`). Naik ke Espresso **3.7.0** + `androidx.test` 1.7.0/1.3.0 menyelesaikan masalah; versi itu yang dipakai proyek.

### 5.2.1 Yang tetap tidak diklaim

| Item | Kendala | Dampak |
|---|---|---|
| Rekaman layar (video) alur login/review | Emulator terlalu lambat untuk screenrecord + input bersamaan | Tidak ada video; bukti berupa XML test + baris database |
| Uji di perangkat fisik | Tidak ada perangkat terhubung saat pengerjaan | Perlu dijalankan pengguna (langkah di `Setup_Guide_Windows.md` §5.4) |

### 5.3 Catatan jaringan emulator

- `10.0.2.2` (gateway host) **timeout** pada build emulator ini, padahal `nc` dari shell emulator berhasil dan backend `0.0.0.0:8000` terbuka.
- Solusi yang dipakai & didokumentasikan: `adb reverse tcp:8000 tcp:8000` + build dengan `-PapiBaseUrl=http://127.0.0.1:8000/api/v1/`.
- Kedua jalur didukung oleh `app/build.gradle.kts` sehingga developer lain tidak terhalang.

---

## 6. Evaluasi keamanan

| Aspek | Uji | Hasil |
|---|---|---|
| Password hashing | Register lalu cek kolom `password` | Hash bcrypt, bukan teks biasa |
| Otorisasi server-side | User biasa `GET /admin` | 403 (bukan hanya tombol disembunyikan) |
| Kepemilikan review | Update review orang lain | 403 |
| Token dicabut saat blokir | Blokir user bertoken | `tokens()->count() == 0` |
| Middleware `not-blocked` | Token akun diblokir dipakai | 403 + token dihapus |
| Tidak ada data sensitif di respons | `UserResource` | hanya id, name, email, role, is_blocked |
| Rate limit login admin | 6 percobaan cepat | pesan "Terlalu banyak percobaan login" |
| Validasi ganda | Android + server | Server tetap menolak input tidak valid (422) |
| SQL injection | Semua query Eloquent/parameter binding | tidak ada raw concat input pengguna |
| Mass assignment | `$fillable` eksplisit di semua model | `role` tidak bisa diubah dari API register |

**Belum diuji** (di luar lingkup MVP, dicatat sebagai keterbatasan): pentest eksternal, CSRF pada API (tidak relevan karena token), HTTPS/TLS (lokal HTTP), audit dependency CVE.

---

## 7. Evaluasi usability (kualitatif, belum uji pengguna formal)

Belum ada sesi uji dengan pengguna nyata. Yang dapat diklaim hanya:

- Semua layar wajib Phase 3 ada dan dapat dibuka.
- Empty/loading/error state terlihat dan berbahasa Indonesia.
- Label membedakan "belum diketahui" dari "tidak tersedia" (diverifikasi di UI detail).
- Tidak ada angka rating palsu: tempat tanpa review menampilkan "Belum ada rating".

Uji usability formal (5 responden, skenario cari tempat & tulis review) tercatat sebagai pekerjaan lanjutan di `Phase_8` §7.

---

## 8. Bug yang ditemukan & diperbaiki selama pengembangan

| # | Bug | Penyebab | Perbaikan |
|---|---|---|---|
| 1 | `Undefined property: stdClass::$score` saat seeding | `pluck(DB::raw(...))` tanpa alias | `select(DB::raw('AVG(...) as mean'))->pluck('mean')` |
| 2 | `Call to undefined method Controller::authorize()` | Base `Controller` Laravel 12 tidak memakai trait | tambah `AuthorizesRequests, ValidatesRequests` |
| 3 | Test deactivate place 404 | Route memakai `{place:slug}` | test memakai `$place->slug` |
| 4 | Gradle gagal baca resource XML | OneDrive Files On-Demand | build dari salinan lokal (ADR-007) |
| 5 | Emulator `10.0.2.2` timeout | Build emulator/mesin | `adb reverse` + `-PapiBaseUrl` (ADR-007 catatan) |
| 6 | `php artisan serve --host=127.0.0.1` tidak bisa diakses emulator | bind hanya loopback | jalankan `--host=0.0.0.0` |

---

## 9. Kesimpulan Phase 7

- Semua test otomatis backend lulus di MySQL 8.4.6 dan mencakup skenario wajib Phase 7 (auth, places, reviews, rating, favorites, admin, constraint).
- Test Android JVM lulus untuk aturan tampilan kritis.
- Alur utama (Home → Detail → Review list) terbukti bekerja terhadap backend nyata di emulator.
- Alur login dan tulis review lewat UI **diverifikasi otomatis** (Espresso) dan hasilnya tercatat di database; tidak lagi menjadi celah.
