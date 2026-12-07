# SpotFinder

Aplikasi Android (Java + XML) untuk menemukan tempat nongkrong/belajar di sekitar kampus,
dengan **rating enam aspek** (harga, WiFi, fasilitas, kenyamanan, kebersihan, suasana),
review berfoto, favorit, dan **dashboard admin** untuk moderasi & pengelolaan data.

Proyek ini terdiri dari tiga bagian yang berjalan bersama:

| Bagian | Teknologi | Lokasi |
|---|---|---|
| Aplikasi Android | Java + XML, minSdk 24 / targetSdk 37, MVVM ringan + Retrofit | `android-app/` |
| REST API | Laravel 12 (PHP 8.2), Sanctum token, 19 endpoint | `backend/spotfinder-backend/` |
| Dashboard admin | Laravel Blade + Bootstrap (session login) | `backend/spotfinder-backend/resources/views/admin/` |
| Database | MySQL 8.4.6 (12 tabel domain) + penyimpanan foto | `database/` |

## Fitur

- **Jelajah tempat**: pencarian, filter kategori/harga/fasilitas, urutan, pagination
- **Detail tempat**: rating agregat + skor per aspek, status fasilitas, daftar review
- **Tulis review**: rating minimum satu aspek, komentar, kelebihan/kekurangan,
  **foto (maks 1 MB)**, **waktu kunjungan (Spinner)**, **penanda "akan datang lagi" (CheckBox)**
- **Favorit**, **laporan review**, **moderasi admin** (sembunyikan/pulihkan/hapus + audit log)
- **Admin**: kelola tempat, kategori, fasilitas, pengguna

## Menjalankan

```bash
# 1. Database (MySQL 8 portable, port 3307)
C:\Users\<user>\mysql8\mysql-8.4.6-winx64\bin\mysqld.exe --defaults-file=C:/Users/<user>/mysql8/my.ini --console

# 2. Backend
cd backend/spotfinder-backend
bash scripts/ensure-env.sh          # buat .env bila belum ada (DB_PORT=3307, APP_KEY)
php artisan migrate --seed          # skema + data contoh
php artisan storage:link            # agar foto review bisa diakses
php artisan serve --host=0.0.0.0 --port=8000

# 3. Android
#    Buka folder android-app di Android Studio → Run ▶ (emulator)
#    Base URL default: http://10.0.2.2:8000/api/v1/
```

Akun demo: `rani@example.test` / `password123` · admin: `admin@spotfinder.test` / `admin12345`.

## Dokumentasi

| Dokumen | Isi |
|---|---|
| `docs/ARSITEKTUR_APLIKASI.md` | arsitektur, peta file, 7 alur kerja, keputusan teknis, skenario demo |
| `docs/PEMENUHAN_KRITERIA_TUGAS.md` | pemetaan kriteria tugas + alasan memilih MySQL |
| `docs/PANDUAN_LENGKAP.md` | panduan teknis dan bagian kode utama |
| `docs/API_Contract.md` | kontrak endpoint (request/response/error) |
| `docs/Setup_Guide_Windows.md` | penyiapan dari nol di Windows |
| `docs/Testing_Guide.md` | cara menjalankan test + bukti hasil |
| `docs/adr/` | catatan keputusan arsitektur |

## Pengujian

```bash
cd backend/spotfinder-backend && DB_PORT=3307 php artisan test   # 62 test / 197 assertion
cd android-app && ./gradlew testDebugUnitTest                      # unit test JVM
bash backend/spotfinder-backend/scripts/smoke-admin.sh            # 10 cek halaman admin
bash backend/spotfinder-backend/scripts/db-peek.sh                # lihat isi database
```

## Catatan pengembangan

- Proyek berada di folder OneDrive; Gradle bisa gagal membaca resource dari sana.
  Bila itu terjadi, build dari salinan lokal (lihat `docs/adr/ADR-007-onedrive-build-mirror.md`).
- `usesCleartextTraffic=true` hanya untuk pengembangan lokal (HTTP). Produksi wajib HTTPS.
- Emulator Android 17 memerlukan izin **Nearby devices / `ACCESS_LOCAL_NETWORK`** agar dapat
  menghubungi `10.0.2.2`; aplikasi memintanya otomatis saat splash.
