# SpotFinder — Phase 8: Final Documentation & Handover

> **Status:** Final 1.0
> **Tanggal:** 5 Desember 2026
> **Untuk:** developer yang melanjutkan proyek (dosen, tim, atau pengembang berikutnya)

---

## 1. Ringkasan proyek

SpotFinder adalah aplikasi penemuan tempat nongkrong di sekitar kampus. Pengguna menjelajahi tempat, membandingkan harga dan fasilitas, membaca review, lalu menilai tempat berdasarkan aspek yang mereka anggap penting (harga, WiFi, fasilitas, kenyamanan, kebersihan, suasana). Admin mengelola data tempat dan memoderasi review melalui dashboard web.

Sistem terdiri dari tiga bagian yang berjalan bersama:

| Bagian | Teknologi | Lokasi |
|---|---|---|
| Aplikasi Android | Java, XML, Retrofit | `android-app/` |
| REST API | PHP 8.2, Laravel 12, Sanctum | `backend/spotfinder-backend/` |
| Dashboard admin | Laravel Blade, Bootstrap 5 | `backend/spotfinder-backend/resources/views/admin/` |
| Database | MySQL 8 / MariaDB 10.4 | 12 tabel domain |

---

## 2. Arsitektur final

```
Android ──HTTP/JSON + Bearer──► /api/v1/*  ─┐
                                            ├─► Services ─► Eloquent ─► MySQL
Admin browser ──HTTP + session──► /admin/* ─┘
```

- Android tidak pernah menyentuh database.
- Admin tidak memakai API JSON; token Android tidak berlaku untuk aksi admin.
- Semua perhitungan rating di server (`RatingService`), Android hanya menampilkan.
- Detail: `Architecture.md`, `Phase_5_Backend_API_Design.md`.

---

## 3. Status per fase

| Fase | Dokumen | Status | Bukti |
|---|---|---|---|
| 1 Brainstorming | `Phase_1_Brainstorming.md` | **Selesai** (direkonsiliasi) | 9 inkonsistensi diperbaiki, lihat `PROJECT_STATUS.md` §3 |
| 2 Requirements | `Phase_2_System_Requirements.md` | **Selesai** | FR/NFR/BR + acceptance criteria; tabel final 12 |
| 3 UI/UX | `Phase_3_UI_UX_Design.md` | **Selesai** | 12 layar Android + 8 halaman admin; penomoran diseragamkan |
| 4 Database | `Phase_4_Database_Design.md`, `Database_Dictionary.md`, `database/*.sql` | **Selesai** | `migrate:fresh --seed` lulus; constraint diuji |
| 5 Backend & API | `Phase_5_Backend_API_Design.md`, `API_Contract.md`, Postman | **Selesai** | 57 test lulus; curl 200/201/422 |
| 6 Android | `Phase_6_Android_Development.md` | **Selesai** | `assembleDebug` sukses, APK terpasang, 2 UI test (login & review) lulus |
| 7 Testing | `Phase_7_Testing_Evaluation.md`, `Testing_Guide.md` | **Selesai** | 57 backend + 6 unit + 2 UI test, smoke admin 10/10, screenshot, artifact di `docs/evidence/` |
| 8 Handover | dokumen ini, `README.md`, `Setup_Guide_Windows.md`, `Deployment_Guide.md` | **Selesai** | checklist §9 |

---

## 4. Cara menjalankan (ringkas)

```bash
# 1. Database
#    start MySQL (XAMPP Control Panel) lalu:
mysql -u root -e "CREATE DATABASE spotfinder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -e "CREATE DATABASE spotfinder_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Backend
cd backend/spotfinder-backend
php C:/Users/<user>/composer.phar install
cp .env.example .env && php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=0.0.0.0 --port=8000

# 3. Admin
#    http://127.0.0.1:8000/admin  → admin@spotfinder.test / admin12345

# 4. Android
cd android-app
export JAVA_HOME="/c/Program Files/Android/Android Studio/jbr"
./gradlew assembleDebug
adb install -r app/build/outputs/apk/debug/app-debug.apk
adb shell am start -n com.spotfinder.app/.ui.splash.SplashActivity
```

Detail dan troubleshooting: `Setup_Guide_Windows.md`.

---

## 5. Database

12 tabel: `users`, `categories`, `places`, `facilities`, `place_facilities`, `rating_aspects`, `reviews`, `review_ratings`, `review_points`, `favorites`, `reports`, `moderation_logs`.

- Skema otoritatif: migration Laravel.
- Artefak referensi: `database/schema.sql`, `database/sample_data.sql`.
- Rumus rating: mean aspek per review → mean antar review; aspek tanpa penilaian = tidak ada baris (bukan 0).
- Constraint penting: `reviews(user_id, place_id)` unik, `review_ratings.score` CHECK 1..5, `favorites(user_id, place_id)` unik.

Detail: `Phase_4_Database_Design.md`, `Database_Dictionary.md`.

---

## 6. API

Base: `http://127.0.0.1:8000/api/v1`. Auth: `Authorization: Bearer <token>`.

| Grup | Endpoint |
|---|---|
| Auth | `POST /auth/register`, `POST /auth/login`, `POST /auth/logout`, `GET /auth/me` |
| Tempat | `GET /places`, `GET /places/{slug}`, `GET /places/{slug}/reviews` |
| Review | `POST /places/{slug}/reviews`, `PUT/PATCH /reviews/{id}`, `DELETE /reviews/{id}`, `GET /me/reviews`, `POST /reviews/{id}/report` |
| Favorit | `GET /favorites`, `POST /favorites/{slug}`, `DELETE /favorites/{slug}` |
| Meta | `GET /meta/categories`, `/meta/facilities`, `/meta/aspects` |

Amplop respons: `{success, message, data, meta?}` / `{success:false, message, errors}`.
Kontrak lengkap: `API_Contract.md`. Koleksi uji: `postman/SpotFinder_API.postman_collection.json`.

---

## 7. Panduan pengguna

### 7.1 Pengguna Android

1. Buka aplikasi → daftar tempat diurutkan rating tertinggi.
2. Ketuk kartu → detail: harga, alamat, fasilitas, rating per aspek, kelebihan/kekurangan, review.
3. "Jelajahi" untuk mencari dan memfilter (harga, fasilitas, urutan).
4. Masuk/Daftar untuk menulis review, menyimpan favorit, dan melihat review sendiri.
5. Tulis review: pilih aspek yang relevan (minimal satu), beri skor 1–5, tulis komentar, tambah kelebihan/kekurangan.
6. Review langsung tampil; dapat diubah atau dihapus dari halaman detail atau "Review saya".

### 7.2 Admin

1. Buka `/admin`, login.
2. **Tempat**: tambah/ubah, atur fasilitas (tersedia / tidak tersedia / belum diketahui), nonaktifkan tempat yang tutup.
3. **Moderasi Review**: filter aktif/tersembunyi/terhapus, tinjau detail, sembunyikan atau pulihkan dengan alasan (wajib). Setiap tindakan tercatat.
4. **Laporan**: tinjau laporan pengguna, tandai selesai atau abaikan.
5. **Pengguna**: blokir akun bermasalah (token Android otomatis dicabut).
6. **Kategori/Fasilitas**: kelola master data; kategori yang masih dipakai tidak dapat dihapus.

---

## 8. Screenshot

Tersedia di `docs/screenshots/`:

| File | Isi |
|---|---|
| `android-home.png` | Home dengan daftar tempat terurut rating |
| `android-place-detail-top.png` | Detail tempat: rating, harga, fasilitas, aspek |
| `android-place-detail-reviews.png` | Review + tombol simpan/tulis review |
| `android-login.png` | Layar login |
| `android-error-state.png` | State error jaringan + Coba Lagi |
| `admin-dashboard.png` | Ringkasan admin (kartu statistik + review terbaru) |
| `admin-places.png` | Manajemen tempat (tabel, filter, badge status, pagination) |
| `admin-review-moderation.png` | Detail review + panel moderasi & riwayat |

Screenshot dashboard admin diambil via browser headless setelah login (Bootstrap 5 ter-render benar).

---

## 9. Checklist handover

| # | Item | Status |
|---|---|---|
| 1 | Dokumen Phase 1–8 ada dan konsisten | ✅ |
| 2 | README + panduan setup + panduan deploy | ✅ |
| 3 | Migration & seeder berjalan dari nol | ✅ (`migrate:fresh --seed`) |
| 4 | Test backend lulus | ✅ 57/57 |
| 5 | Test Android lulus | ✅ 6/6 unit + 2/2 UI |
| 6 | APK dapat di-build & dipasang | ✅ |
| 7 | Komunikasi Android ↔ API terbukti | ✅ logcat 200 OK |
| 8 | Dashboard admin dapat diakses & dilindungi | ✅ smoke 10/10 |
| 9 | Postman collection siap | ✅ |
| 10 | ADR untuk setiap keputusan baseline | ✅ 7 ADR |
| 11 | Kredensial demo terdokumentasi | ✅ |
| 12 | Repo Git dengan remote | ❌ belum (blocker B7) — repo lokal sudah ada |
| 13 | Screenshot admin | ✅ |
| 14 | Uji usability dengan pengguna | ❌ belum (di luar lingkup MVP) |
| 15 | Data tempat nyata | ❌ belum (blocker B2) |

---

## 10. Keterbatasan yang diketahui

| # | Keterbatasan | Dampak | Tindakan lanjutan |
|---|---|---|---|
| L1 | PHP 8.2 → Laravel 12 (bukan 13) | tidak memakai fitur PHP 8.3+ | upgrade PHP lalu framework (ADR-001) |
| ~~L2~~ | ~~Diuji di MariaDB, bukan MySQL 8~~ | — | **Selesai**: MySQL 8.4.6 dipasang (port 3307); migrasi, seed, 57 test lulus di sana |
| L3 | Tanpa GPS/peta | lokasi hanya alamat teks | fitur fase berikut |
| L4 | Tanpa upload foto | selalu placeholder | perlu storage + moderasi gambar |
| L5 | Review tanpa antrean persetujuan | konten muncul langsung | moderasi pascapublikasi + laporan |
| L6 | Pencarian `LIKE %term%` | tidak skalabel >5.000 tempat | FULLTEXT index |
| L7 | Token Sanctum tanpa kedaluwarsa | sesi panjang | atur `expiration` |
| L8 | Build Android butuh salinan lokal (OneDrive) | langkah build tambahan | pindahkan proyek ke `C:\dev` |
| ~~L9~~ | ~~Login/tulis review via UI belum terekam~~ | — | **Selesai**: diverifikasi Espresso (`AuthFlowTest`, `ReviewSubmitTest`); review tercatat di DB |
| L10 | Belum ada CI | regresi bergantung pada disiplin lokal | tambah GitHub Actions |

---

## 11. Rencana pengembangan lanjutan

**Prioritas tinggi (menutup celah MVP)**

1. (Selesai) MySQL 8 sudah dipasang dan diuji; lihat ADR-008 dan `docs/evidence/mysql8-and-backend-tests.txt`.
2. Pindahkan proyek keluar OneDrive; tambahkan CI (`php artisan test` + `gradlew testDebugUnitTest`).
3. Lengkapi screenshot admin & rekam alur login/tulis review.
4. Isi data tempat nyata sekitar kampus (B2) dan tetapkan nama area (B1).

**Prioritas sedang**

5. Foto tempat (upload admin, penyimpanan, placeholder fallback).
6. Pencarian fulltext + sinonim.
7. Ekspor laporan moderasi (CSV) untuk audit.
8. Halaman "Tentang & pedoman review" di aplikasi.

**Jangka panjang (di luar MVP)**

9. Peta & koordinat, jarak dari kampus.
10. Rekomendasi personal berbasis preferensi aspek.
11. Notifikasi (review dibalas/dimoderasi, tempat favorit berubah).
12. Moderasi berbasis antrean + peran moderator terpisah.

---

## 12. Kesimpulan

Seluruh delapan fase memiliki dokumentasi dan artefak implementasi yang dapat dijalankan. Backend, database, dashboard admin, dan aplikasi Android berfungsi serta saling terhubung, dengan pengujian otomatis yang lulus dan bukti eksekusi nyata (test run, logcat, screenshot, smoke test).

Yang belum selesai bersifat lingkungan dan cakupan, bukan kerangka kerja: PHP/MySQL versi target, data tempat nyata, screenshot admin, uji pengguna, dan repositori remote. Semuanya tercatat sebagai blocker atau keterbatasan dengan langkah lanjutan yang jelas, bukan diklaim selesai.

Proyek siap diserahkan kepada developer lain dengan panduan `Setup_Guide_Windows.md` dan `Testing_Guide.md`.
