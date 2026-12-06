# SpotFinder — Project Status

> **Terakhir diperbarui:** 5 Desember 2026
> **Dokumen ini adalah sumber kebenaran tunggal tentang status proyek.**
> Diperbarui setiap selesai milestone. Status jujur: tidak ada fitur yang ditandai selesai tanpa bukti eksekusi.

---

## 1. Ringkasan status

| Area | Status | Ringkasan |
|---|---|---|
| Dokumentasi Phase 1–3 | **Selesai (direkonsiliasi)** | Tiga dokumen baseline tersedia; 9 inkonsistensi diperbaiki dan dirujuk ke `AGENTS.md` sebagai keputusan final. |
| Dokumentasi Phase 4–8 | **Selesai** | `Phase_4..8`, `API_Contract.md`, `Database_Dictionary.md`, `Architecture.md`, `Setup_Guide_Windows.md`, `Testing_Guide.md`, `Deployment_Guide.md`, 7 ADR. |
| Database (migrasi + seeder) | **Selesai & teruji** | 12 tabel + constraint/CHECK; `migrate:fresh --seed` lulus; `ConstraintTest` membuktikan unique & CHECK ditolak database. |
| Backend Laravel API | **Selesai & teruji** | Seluruh endpoint `/api/v1/*`; **60 test lulus / 189 assertion**; curl 200/201/422 terverifikasi. |
| Admin dashboard (Blade + Bootstrap 5) | **Selesai & teruji** | Login session, 8 halaman, moderasi wajib alasan; `smoke-admin.sh` 10/10 OK; screenshot tersedia. |
| Android app (Java + XML) | **Selesai & teruji** | 13 layar; `assembleDebug` sukses; APK terpasang; login, tulis review, **upload foto review (≤1 MB)**, dan tolak foto >1 MB diverifikasi di emulator; data tercatat di database. |
| Postman collection | **Selesai** | 20 request dalam 5 folder; token disimpan otomatis. |
| Testing (Phase 7) | **Selesai (3 item manual terbuka)** | Backend 55/55, Android JVM 6/6, smoke admin 10/10, screenshot Android & admin. |
| Handover (Phase 8) | **Selesai** | README, setup, deploy, testing guide, checklist handover §9. |

> Catatan: nilai status di atas diisi berdasarkan eksekusi nyata. Bagian yang belum dapat dijalankan di lingkungan ini ditandai **Blocked** beserta alasannya (§5).

### 1.1 Perubahan terbaru — 7 Desember 2026

| Perubahan | Bukti |
|---|---|
| `.env` backend dipulihkan (`DB_PORT=3307`, `APP_KEY`) — sebelumnya hilang sehingga semua request 500 | `curl /api/v1/places` → 200 |
| Izin `ACCESS_LOCAL_NETWORK` untuk Android 17 (targetSdk 37) + dialog saat splash | uji di emulator: `<-- 200 OK` |
| Perbaikan `RatingBar` (style indikator → interaktif) di form review | tampilan `4 / 5`, review tersimpan |
| **Fitur baru: foto review maks 1 MB** — kolom `reviews.photo_path`/`photo_size`, upload multipart, tampil di aplikasi & admin | 3 test baru lulus; uji emulator 201 Created; foto >1 MB ditolak |
| Script bantu: `scripts/ensure-env.sh`, `scripts/db-peek.sh` | dijalankan & terverifikasi |
| Dokumen baru `docs/ARSITEKTUR_APLIKASI.md` (arsitektur + alur untuk presentasi) | — |
| Total test backend | **60 lulus / 189 assertion** |

---

## 2. Inventaris artefak

### 2.1 Artefak awal yang ditemukan (sebelum implementasi)

| File asli | Lokasi awal | Tindakan |
|---|---|---|
| `AGENTS.md.txt` | root `MAD/` | Dipindahkan ke `SpotFinder/AGENTS.md` (isi tidak diubah). |
| `docsAI_AGENT_EXECUTION_PLAN.md.txt` | root `MAD/` | Dipindahkan ke `SpotFinder/docs/AI_AGENT_EXECUTION_PLAN.md`. |
| `SpotFinder_Phase_1_Brainstorming_Revised.md` | root `MAD/` | Dipindahkan ke `docs/Phase_1_Brainstorming.md`, direkonsiliasi. |
| `SpotFinder_Phase_2_System_Requirements.md` | root `MAD/` | Dipindahkan ke `docs/Phase_2_System_Requirements.md`, direkonsiliasi. |
| `SpotFinder_Phase_3_UI_UX_Design.md` | root `MAD/` | Dipindahkan ke `docs/Phase_3_UI_UX_Design.md`, direkonsiliasi. |

Tidak ada kode, migration, SQL, atau proyek Android/Laravel yang sudah ada sebelumnya. Tidak ada repositori Git.

### 2.2 Artfak yang dibuat

```
SpotFinder/
├── AGENTS.md                     # instruksi proyek (baseline, tidak diubah)
├── README.md                     # pintu masuk handover
├── .gitignore
├── android-app/                  # proyek Android Java + XML
├── backend/spotfinder-backend/   # proyek Laravel 12 + Sanctum
├── database/
│   ├── schema.sql                # skema referensi (selaras migration)
│   └── sample_data.sql           # 12 tempat contoh + review + admin
├── docs/
│   ├── PROJECT_STATUS.md         # dokumen ini
│   ├── AI_AGENT_EXECUTION_PLAN.md
│   ├── Phase_1_Brainstorming.md
│   ├── Phase_2_System_Requirements.md
│   ├── Phase_3_UI_UX_Design.md
│   ├── Phase_4_Database_Design.md
│   ├── Phase_5_Backend_API_Design.md
│   ├── Phase_6_Android_Development.md
│   ├── Phase_7_Testing_Evaluation.md
│   ├── Phase_8_Final_Documentation.md
│   ├── API_Contract.md
│   ├── Database_Dictionary.md
│   ├── Architecture.md
│   ├── Setup_Guide_Windows.md
│   ├── Testing_Guide.md
│   ├── Deployment_Guide.md
│   ├── PANDUAN_LENGKAP.md      ← panduan menyeluruh (baca ini untuk memahami kode)
│   └── adr/
└── postman/SpotFinder_API.postman_collection.json
```

---

## 3. Audit konsistensi dokumentasi Phase 1–5 (hasil pemeriksaan)

Ditemukan 9 inkonsistensi. Semua sudah diperbaiki dengan cara menambahkan blok "Keputusan final" yang merujuk `AGENTS.md`, bukan menghapus riwayat diskusi.

| # | Temuan | Dampak | Resolusi |
|---|---|---|---|
| C1 | Phase 1 §10.3 menyebut rating hanya dari review "yang telah disetujui admin", bertentangan dengan keputusan publikasi langsung. | Aturan rating ambigu; implementasi bisa salah. | Phase 1 §10.3 diberi catatan: review aktif langsung dihitung; moderasi hanya mengeluarkan review yang disembunyikan. |
| C2 | Phase 2 §10 menyebut entitas `ReviewPros`, `ReviewCons`, `PlacePhotos`; `AGENTS.md` menetapkan 12 tabel dengan `review_points` dan tanpa `place_photos`. | Jumlah tabel tidak konsisten (13–15 vs 12). | Phase 2 §10 diperbarui ke 12 tabel final; pros/cons disatukan di `review_points`. |
| C3 | Phase 2 §9 memakai prefix `/api/...`; `AGENTS.md` menetapkan `/api/v1/...`. | Kontrak API tidak konsisten. | Phase 2 §9 ditandai superseded oleh `API_Contract.md` (`/api/v1`). |
| C4 | Phase 2 §12 (pertanyaan terbuka) memuat hal yang sudah diputuskan (satu review per user per tempat, foto ditunda, Blade, admin yang menambah tempat). | Pekerjaan bisa diulang/diragukan. | Phase 2 §12 diberi status keputusan final. |
| C5 | Phase 3 §12 pertanyaan terbuka: home = daftar umum vs rating tertinggi. | Sorting home tidak jelas. | Dikunci: rating tertinggi → jumlah review → nama (sesuai AGENTS §4). |
| C6 | Phase 3 §12.6 menyarankan semua aspek inti wajib; `AGENTS.md`: pengguna boleh memilih aspek yang dinilai. | Validasi form review bertentangan. | Dikunci: minimal satu aspek, maksimal semua; aspek yang tidak dinilai = tidak ada baris (NULL), bukan 0. |
| C7 | Phase 3 §5 memberi nomor AND-09 Favorit / AND-10 Profil, sedangkan §10 memakai AND-09 Profil / AND-10 My Reviews / AND-11 Favorit; `AGENTS.md` mensyaratkan 12 layar termasuk Edit Review. | Penomoran layar ganda; layar Edit Review hilang. | Penomoran diseragamkan: AND-09 Profil, AND-10 Review Saya, AND-11 Favorit, AND-12 Edit Review. |
| C8 | Phase 3 §10 mencantumkan "AND-04 Filter" sebagai layar, padahal §5 mendefinisikannya sebagai bottom sheet di Explore. | Desain navigasi tidak konsisten. | Dikunci: filter = bottom sheet di Explore/Home, bukan layar terpisah. |
| C9 | Phase 2/3 menyebut "Blade atau komponen setara" dan "frontend dashboard akan dipilih". | Stack belum final. | Dikunci: Laravel Blade + Bootstrap 5 (AGENTS §3). |

---

## 4. Audit lingkungan (diverifikasi dengan eksekusi perintah)

| Komponen | Kebutuhan | Terpasang | Status |
|---|---|---|---|
| OS | Windows lokal | Windows 11, shell git-bash | OK |
| PHP | 8.3+ | **8.2.12** (XAMPP, `C:\xampp\php\php.exe`) | ⚠ Tidak memenuhi 8.3+ |
| Composer | 2.x | 2.11.3 (`C:\Users\ezeki\composer.phar`, dipanggil via `php`) | OK (belum di PATH global) |
| Database | MySQL 8.0.16+ | **MySQL 8.4.6** portable (`C:\Users\ezeki\mysql8`, port **3307**) — utama. MariaDB 10.4.32 (XAMPP, 3306) sebagai cadangan | OK (memenuhi AGENTS §3) |
| Laravel | 13 jika PHP mendukung | **Laravel 12.x** dipilih otomatis oleh Composer karena PHP 8.2 | ⚠ Sesuai instruksi "Laravel 13 when the installed PHP version supports it" |
| Node.js / NPM | untuk aset | 22.20.0 / 10.9.3 | OK |
| JDK | Studio butuh ≥21 | 25.0.2 (PATH) + JBR 25.0.3 (Android Studio 2026.1.4) | OK |
| Android SDK | platform + build-tools | `android-37.0`, build-tools 36.0.0, platform-tools | OK |
| Emulator | AVD | `Pixel_7_API_37` (system-image android-37.0) | OK, dipakai untuk build & instrumentation test |
| Git | 2.x | 2.56.1 | OK, repo lokal (beberapa commit) |
| Jaringan | unduh paket | getcomposer.org / packagist / services.gradle.org = HTTP 200 | OK |

### 4.1 Keputusan kompromi lingkungan (lihat ADR)

- **ADR-001:** PHP 8.2 → Laravel 12 (bukan 13). Laravel 13 mensyaratkan PHP ≥ 8.3.
- **ADR-002:** MariaDB 10.4.32 digunakan sebagai pengganti MySQL 8.0.16 untuk pengembangan lokal; skema memakai fitur yang kompatibel dengan keduanya (tanpa JSON path, tanpa CHECK yang bergantung versi MySQL, tanpa generated column).
- **ADR-002 (addendum) / ADR-008:** MySQL 8.4.6 portable di port 3307 menjadi database utama; MariaDB 10.4 tetap tersedia sebagai cadangan.
- **ADR-003:** Composer dipasang sebagai `composer.phar` di home, bukan installer global, agar tidak mengubah lingkungan sistem tanpa persetujuan.
- **ADR-007:** build Android dari salinan lokal karena OneDrive Files On-Demand.

---

## 5. Blocker yang membutuhkan tindakan pengguna

| ID | Blocker | Dampak | Opsi | Status |
|---|---|---|---|---|
| B1 | ~~Nama kampus & batas area~~ | — | Ditetapkan: **President University** (area = "President University"). | **Selesai** — 12 tempat di-seed dengan area tersebut; label Android `Area President University`. |
| B2 | **Data tempat nyata** di sekitar kampus. | Seed data hanya contoh fiktif yang realistis. | (a) Pengguna menyuplai daftar tempat; (b) admin memasukkan lewat dashboard. | Terbuka — alur admin CRUD sudah siap. |
| B3 | **PHP 8.3+** tidak terpasang. | Laravel 13 tidak dapat dipakai; beberapa fitur 8.3 tidak tersedia. | (a) Upgrade XAMPP/PHP ke 8.4; (b) lanjut dengan Laravel 12 (dipakai sekarang). | Terbuka — pekerjaan berjalan di Laravel 12. |
| B4 | ~~MySQL 8.0.16+ tidak terpasang~~ | — | Sudah dipasang MySQL 8.4.6 portable (port 3307). | **Selesai** — migrasi + seed + 57 test lulus di MySQL 8 (`docs/evidence/mysql8-and-backend-tests.txt`). |
| B5 | **Composer belum di PATH** global. | Perintah `composer` gagal di terminal baru. | (a) Pengguna menambahkan `C:\xampp\php` + alias composer; (b) pakai `php C:\Users\ezeki\composer.phar`. | Terbuka — dokumentasi setup memakai bentuk (b). |
| B6 | ~~Nama package final~~ | — | Ditetapkan: **Mobile Application Development Final Project** → `applicationId`/`namespace` = `com.presidentuniversity.madfinal`, label launcher "MAD Final Project". | **Selesai** — build, unit test, dan 2 UI test lulus setelah rename. |
| B7 | **Akun GitHub / repositori remote** untuk handover. | Tidak ada remote; repo hanya lokal. | Pengguna membuat repo dan menambahkan remote. | Terbuka — tidak diminta melakukan push. |

---

## 6. Bukti verifikasi

| Verifikasi | Perintah | Hasil |
|---|---|---|
| Versi PHP | `php -v` | PHP 8.2.12 |
| Composer | `php composer.phar --version` | Composer 2.11.3 |
| Laravel | `php artisan --version` | Laravel Framework 12.75.0 |
| Migrasi + seeder | `php artisan migrate:fresh --seed` | 17 migrasi + 6 seeder DONE |
| Test backend (MySQL 8) | `DB_PORT=3307 php artisan test` | **57 passed (175 assertions)**, 0 gagal |
| MySQL 8 paritas | `migrate:fresh --seed` + query `information_schema` | MySQL 8.4.6, 12 tabel domain, CHECK `score between 1 and 5` aktif |
| Recalculate rating | `php artisan spotfinder:recalculate-ratings` | "Selesai: 12 tempat dihitung ulang." |
| API tempat | `curl /api/v1/places` | 200, 11 tempat aktif, urut rating desc |
| API detail | `curl /api/v1/places/kopi-senja` | 200, rating 4.17, aspek & fasilitas lengkap |
| API buat review | `POST /places/nako-cafe/reviews` | 201, rating 4.5 |
| API review ganda | `POST` kedua kali | 422 duplikat |
| Smoke admin | `bash scripts/smoke-admin.sh` | 10 baris OK, exit 0; anonim → 302 |
| Android unit | `./gradlew testDebugUnitTest` | 6/6 lulus (`FormatterTest`) |
| Android build | `./gradlew assembleDebug` | BUILD SUCCESSFUL, APK 7,4 MB, package `com.presidentuniversity.madfinal` |
| Android install | `adb shell pm install -r` | `Success`, paket `com.spotfinder.app` |
| Android runtime | logcat | `--> GET …/places` → `<-- 200 OK`; Home & Detail merender data nyata |
| Navigasi Android | `dumpsys activity` | `PlaceDetailActivity` resumed setelah kartu diketuk |
| Test UI Android (instrumentation) | `./gradlew connectedDebugAndroidTest` | **2/2 lulus** (setelah perbaikan guard token): login UI → Profil "Rani"; submit review → form menutup, review tersimpan |
| Screenshot | `adb exec-out screencap` | `docs/screenshots/android-*.png` |
| Screenshot admin | browser headless | `docs/screenshots/admin-*.png` |
| Bukti mentah | XML test & log | `docs/evidence/android-instrumentation-tests.xml`, `docs/evidence/mysql8-and-backend-tests.txt` |

## 7. Tindakan berikutnya (urut prioritas)

1. Pengguna memutuskan B1, B2, B3, B5–B7. Yang tersisa hanya keputusan produk/identitas, bukan fungsionalitas.
2. Ganti seed data contoh dengan data tempat nyata (B2) dan tetapkan nama area (B1).
3. Pindahkan proyek keluar OneDrive (L8) lalu tambah CI: `php artisan test` + `gradlew testDebugUnitTest connectedDebugAndroidTest` (L10).
4. Buat repo Git remote untuk handover (B7) — repo lokal sudah diinisialisasi.
5. Upgrade PHP ke 8.3+ bila ingin Laravel 13 (B3).

