# SpotFinder — Panduan Pengujian

> Cara menjalankan ulang seluruh pengujian, dan checklist manual untuk hal yang belum terekam otomatis.

---

## 1. Prasyarat

- Database `spotfinder` dan `spotfinder_test` sudah dibuat (`Setup_Guide_Windows.md` §3.2).
- MySQL/MariaDB berjalan.
- Composer tersedia (`php <path>/composer.phar`).

---

## 2. Test backend otomatis

```bash
cd backend/spotfinder-backend
DB_PORT=3307 php artisan test        # port 3307 = MySQL 8; tanpa prefix bila DB di 3306
```

Harapan: **57 lulus**, 0 gagal, ±175 assertion (dijalankan di MySQL 8.4.6).

Menjalankan sebagian:

```bash
php artisan test --filter=RatingCalculationTest
php artisan test --filter=AdminDashboardTest
php artisan test tests/Feature/ConstraintTest.php
```

Test memakai database `spotfinder_test` (lihat `phpunit.xml`), dan `RefreshDatabase` membuat ulang skema per test. Data di `spotfinder` tidak tersentuh.

### 2.1 Yang dicakup

| File | Fokus |
|---|---|
| `AuthApiTest` | register, login, blokir, logout, token |
| `PlaceApiTest` | filter, search, sort, detail, fasilitas tri-state |
| `RatingCalculationTest` | rumus mean-of-means, aspek null, hide/restore/delete |
| `ReviewApiTest` | validasi, duplikat, kepemilikan, hidden exclusion |
| `FavoriteApiTest` | idempotensi, list, hapus |
| `ConstraintTest` | unique + CHECK di level database |
| `AdminDashboardTest` | akses admin, CRUD tempat, moderasi, laporan, blokir |

---

## 3. Test Android (JVM)

```bash
cd android-app
export JAVA_HOME="/c/Program Files/Android/Android Studio/jbr"
./gradlew testDebugUnitTest
```

Laporan HTML: `app/build/reports/tests/testDebugUnitTest/index.html`.

Yang diuji: `FormatterTest` (6 test) — format harga, rating kosong bukan 0, tanggal ISO.

### 3.1 Test UI di emulator (Espresso)

```bash
adb reverse tcp:8000 tcp:8000        # bila build memakai 127.0.0.1
cd android-app
./gradlew connectedDebugAndroidTest -PapiBaseUrl=http://127.0.0.1:8000/api/v1/
```

Harapan: **2 lulus** — `AuthFlowTest` (login → Profil "Rani") dan `ReviewSubmitTest` (submit review → form menutup). Laporan: `app/build/reports/androidTests/connected/debug/index.html`.

Syarat: emulator/perangkat menyala, backend berjalan, akun `rani@example.test` ada, dan tempat `teras-kopi` ada di database.

---

## 4. Smoke test dashboard admin (HTTP)

Dengan backend berjalan:

```bash
cd backend/spotfinder-backend
bash scripts/smoke-admin.sh
```

Harapan: `exit=0` dan 10 baris `OK`.

Skrip melakukan: ambil CSRF token → login admin → GET setiap halaman admin → pastikan 200 & berisi teks kunci → pastikan akses anonim di-redirect (302).

---

## 5. Checklist uji manual (yang belum otomatis)

Perkiraan waktu: 15–20 menit. Jalankan di emulator/perangkat yang responsif.

### 5.1 Login & sesi

- [ ] Buka aplikasi → Profil → MASUK.
- [ ] Login `rani@example.test` / `password123` → kembali, profil menampilkan nama & email.
- [ ] Matikan aplikasi, buka lagi → tetap login (token tersimpan).
- [ ] Keluar → profil kembali menampilkan "Tamu"; Favorit menampilkan ajakan login.

### 5.2 Menulis review

- [ ] Buka tempat yang **belum** direview user tersebut → tombol "TULIS REVIEW".
- [ ] Kirim tanpa memilih aspek → muncul "Pilih minimal satu aspek untuk dinilai."
- [ ] Pilih WiFi = 5, isi komentar < 10 karakter → muncul pesan validasi komentar.
- [ ] Lengkapi → "Review berhasil dipublikasikan"; rating tempat di layar detail berubah.
- [ ] Kembali ke Home → urutan kartu dapat berubah sesuai rating baru.
- [ ] Buka tempat yang sama → tombol berubah menjadi "UBAH REVIEW"; ubah skor → rating berubah.

### 5.3 Review & moderasi

- [ ] Coba buat review kedua untuk tempat sama → pesan duplikat.
- [ ] Admin → Moderasi Review → sembunyikan review tadi dengan alasan → review hilang dari aplikasi dan rating turun.
- [ ] Admin → pulihkan → review dan rating kembali.

### 5.4 Favorit & laporan

- [ ] Simpan tempat → tombol berubah "Tersimpan di favorit"; Favorit menampilkan tempat.
- [ ] Hapus favorit → hilang dari daftar.
- [ ] Tekan lama review orang lain → dialog laporan → pilih alasan → pesan terima kasih.
- [ ] Admin → Laporan → ubah status ke "Sudah ditinjau".

### 5.5 State & ketahanan

- [ ] Hentikan backend → Home menampilkan "Tidak dapat terhubung ke server…" + COBA LAGI.
- [ ] Nyalakan backend → COBA LAGI memuat data.
- [ ] Cari kata yang tidak ada → "Belum ada tempat yang cocok dengan filter ini."
- [ ] Filter WiFi + harga → chip ringkasan filter tampil di Explore.
- [ ] Buka tempat tanpa review → "Belum ada rating"; aspek "Belum cukup penilaian".
- [ ] Buka tempat dengan fasilitas `unknown` (mis. Warung Nusantara → WiFi) → chip "(belum diketahui)", bukan "(tidak tersedia)".

### 5.6 Blokir akun

- [ ] Admin → Pengguna → Blokir `rani`.
- [ ] Di aplikasi (masih login) lakukan aksi apa pun → pesan akun diblokir; aplikasi meminta login lagi.
- [ ] Login ulang dengan akun itu → ditolak.

---

## 6. Regresi cepat setelah mengubah kode

```bash
# backend
php artisan test

# android
cd android-app && ./gradlew assembleDebug testDebugUnitTest
```

Keduanya harus hijau sebelum commit.

---

## 7. Data uji

- Reset ke data contoh: `php artisan migrate:fresh --seed`.
- Akun: `admin@spotfinder.test` / `admin12345`, `rani@example.test` / `password123` (dan `budi`, `sinta`, `dimas`, `yuni`).
- Recalculate rating setelah impor SQL manual: `php artisan spotfinder:recalculate-ratings`.

---

## 8. Interpretasi hasil

| Hasil | Arti |
|---|---|
| 57 backend + 6 unit + 2 UI lulus | tidak ada regresi pada aturan bisnis & tampilan |
| Test gagal di `ConstraintTest` | constraint database hilang/berubah — periksa migration |
| `RatingCalculationTest` gagal | rumus rating atau refresh cache rusak — periksa `RatingService` dan pemanggilan `refreshPlace()` |
| `AdminDashboardTest` gagal 403/302 | middleware `admin` atau route web berubah |
