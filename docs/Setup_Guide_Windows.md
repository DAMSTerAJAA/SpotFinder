# SpotFinder — Panduan Setup di Windows

> Semua langkah di bawah sudah dijalankan di mesin ini (Windows 11, XAMPP). Perintah memakai git-bash; padanan PowerShell/cmd dicatat bila berbeda.
> Total waktu: ±20 menit (di luar unduhan).

---

## 0. Ringkasan kebutuhan

| Komponen | Versi yang diuji | Wajib? |
|---|---|---|
| Windows | 11 | ya |
| PHP | 8.2.12 (XAMPP) — 8.3+ disarankan | ya |
| Composer | 2.11.3 | ya |
| MySQL / MariaDB | MariaDB 10.4.32 (XAMPP) — MySQL 8.0.16+ disarankan | ya |
| Node.js | 22.20.0 | tidak (hanya untuk aset Vite bawaan Laravel) |
| JDK | 21+ (JBR 25 dari Android Studio) | ya untuk Android |
| Android Studio | 2026.1.4 | ya untuk Android |
| Android SDK | Platform 37, Build-tools 36, Platform-tools | ya untuk Android |
| Emulator | AVD API 37 | disarankan |
| Git | 2.56.1 | disarankan |

---

## 1. PHP

### 1.1 Cek

```bash
php -v
php -m | grep -E "pdo_mysql|mbstring|openssl|fileinfo|curl|zip"
```

Yang harus muncul: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`.

### 1.2 Bila belum ada

- **Cara termudah:** pasang [XAMPP](https://www.apachefriends.org/) (sudah termasuk PHP + MySQL/MariaDB). PHP berada di `C:\xampp\php`.
- **Disarankan (PHP 8.3+):** unduh PHP 8.3/8.4 *Thread Safe x64* dari [windows.php.net](https://windows.php.net/download/), ekstrak ke `C:\php`, lalu tambahkan `C:\php` ke `PATH`.
- Aktifkan ekstensi di `php.ini` dengan menghapus `;` pada: `extension=pdo_mysql`, `extension=mbstring`, `extension=openssl`, `extension=fileinfo`, `extension=curl`, `extension=zip`.

### 1.3 Verifikasi

```bash
php -v          # harus 8.2+ (idealnya 8.3+)
php -m | grep pdo_mysql
```

---

## 2. Composer

### 2.1 Cara yang dipakai di proyek ini (tanpa mengubah PATH)

```bash
cd ~
curl -sS -L -o composer.phar https://getcomposer.org/composer-stable.phar
php composer.phar --version
```

Panggil dengan `php C:/Users/<user>/composer.phar <perintah>`.

### 2.2 Cara global (opsional)

1. Unduh `composer-setup.php` dari [getcomposer.org/download](https://getcomposer.org/download/).
2. Jalankan: `php composer-setup.php --install-dir=C:\php --filename=composer`.
3. Pastikan `C:\php` ada di `PATH`, lalu `composer --version`.

---

## 3. MySQL 8 / MariaDB

Di mesin ini database utama adalah **MySQL 8.4.6 portable di port 3307** (lihat ADR-008). MariaDB dari XAMPP (port 3306) tetap tersedia sebagai cadangan. Pilih salah satu; skema sama.

### 3.1 MySQL 8 portable (yang dipakai proyek ini)

```bash
# unduh + ekstrak (sekali saja)
mkdir -p /c/Users/<user>/mysql8 && cd /c/Users/<user>/mysql8
curl -L -o mysql.zip "https://cdn.mysql.com//archives/mysql-8.4/mysql-8.4.6-winx64.zip"
powershell -NoProfile -Command "Expand-Archive -Path mysql.zip -DestinationPath . -Force"
```

`C:\Users\<user>\mysql8\my.ini`:

```ini
[mysqld]
basedir=C:/Users/<user>/mysql8/mysql-8.4.6-winx64
datadir=C:/Users/<user>/mysql8/data
port=3307
mysqlx=0
character-set-server=utf8mb4
collation-server=utf8mb4_unicode_ci
log-error=C:/Users/<user>/mysql8/mysqld.err
```

```bash
# inisialisasi (sekali) — root tanpa password, hanya untuk lokal
./mysql-8.4.6-winx64/bin/mysqld.exe --defaults-file=C:/Users/<user>/mysql8/my.ini --initialize-insecure --console

# jalankan server
./mysql-8.4.6-winx64/bin/mysqld.exe --defaults-file=C:/Users/<user>/mysql8/my.ini --console
```

Verifikasi: `./mysql-8.4.6-winx64/bin/mysql.exe -u root -P 3307 -h 127.0.0.1 -e "SELECT VERSION();"` → `8.4.6`.

> Jangan memakai `taskkill /IM mysqld.exe` untuk mematikan MySQL 8: perintah itu ikut mematikan MariaDB XAMPP. Hentikan lewat Ctrl+C di jendela tempat ia dijalankan, atau `mysqladmin shutdown`.

### 3.2 Mulai MariaDB (alternatif, XAMPP)

```bash
# git-bash
/c/xampp/mysql/bin/mysqld.exe --defaults-file=C:/xampp/mysql/bin/my.ini --standalone --console &
```

Atau jalankan **XAMPP Control Panel → MySQL → Start** (lebih mudah, tetap hidup setelah terminal ditutup).

Verifikasi:

```bash
/c/xampp/mysql/bin/mysql.exe -u root -e "SELECT VERSION();"
```

### 3.3 Buat database

MySQL 8 (port 3307):

```bash
M8=/c/Users/<user>/mysql8/mysql-8.4.6-winx64/bin/mysql.exe
$M8 -u root -P 3307 -h 127.0.0.1 -e "
CREATE DATABASE IF NOT EXISTS spotfinder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS spotfinder_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

MariaDB XAMPP (port 3306):

```bash
/c/xampp/mysql/bin/mysql.exe -u root -e "
CREATE DATABASE IF NOT EXISTS spotfinder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS spotfinder_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

`spotfinder_test` dipakai oleh `php artisan test` (lihat `phpunit.xml`).

### 3.4 Catatan port dan klaim kompatibilitas

- Proyek **berjalan di MySQL 8.4.6** (port 3307) — dibuktikan dengan migrasi, seed, dan 57 test di instance tersebut (`docs/evidence/mysql8-and-backend-tests.txt`).
- MariaDB 10.4 juga pernah dipakai penuh (migrasi, seed, 55 test) sebelum MySQL 8 dipasang, jadi skema terbukti kompatibel di kedua engine (ADR-002).
- Jika memakai MySQL 8 standar dari installer, port default 3306 — cukup ubah `DB_PORT` di `.env`.
- Hentikan MySQL 8 dengan Ctrl+C di jendela prosesnya. **Jangan** `taskkill /IM mysqld.exe`, karena akan ikut mematikan MariaDB XAMPP yang juga memakai nama proses sama.

---

## 4. Backend (Laravel)

```bash
cd "…/SpotFinder/backend/spotfinder-backend"

# 1. dependensi
php C:/Users/<user>/composer.phar install

# 2. environment
bash scripts/ensure-env.sh      # buat .env dari .env.example bila hilang (+ APP_KEY, DB_PORT=3307)
# atau manual:
# cp .env.example .env
# php artisan key:generate

# 3. sesuaikan .env (DB_*)
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3307          # 3306 bila memakai MariaDB XAMPP
#    DB_DATABASE=spotfinder
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. skema + data contoh
php artisan migrate:fresh --seed

# 5. jalankan server
php artisan serve --host=0.0.0.0 --port=8000
```

Cek:

```bash
curl -s http://127.0.0.1:8000/api/v1/places | head -c 200
```

Buka dashboard admin: <http://127.0.0.1:8000/admin> → login `admin@spotfinder.test` / `admin12345`.

> `--host=0.0.0.0` wajib bila Android di emulator/perangkat lain harus mengakses server. `127.0.0.1` saja tidak dapat dijangkau dari emulator pada beberapa konfigurasi.

### 4.1 Menjalankan test backend

```bash
php artisan test
```

Butuh database `spotfinder_test` (dibuat pada §3.3). Konfigurasi ada di `phpunit.xml` (default port 3306); bila MySQL 8 di port lain, jalankan:

```bash
DB_PORT=3307 php artisan test
```

`phpunit.xml` sengaja tidak dipatok ke 3307 agar portabel untuk developer lain.

### 4.2 Melihat perubahan database saat memakai aplikasi

Script `scripts/db-peek.sh` membaca kredensial dari `.env`, jadi port tidak perlu diisi manual.

```bash
cd backend/spotfinder-backend

bash scripts/db-peek.sh            # jumlah baris tiap tabel + 5 review terbaru
bash scripts/db-peek.sh --watch    # layar berganti tiap 5 detik; Ctrl+C berhenti
bash scripts/db-peek.sh --watch 2  # interval 2 detik
bash scripts/db-peek.sh --sql "SELECT id,email,role FROM users"
```

Query manual (tanpa script):

```bash
M8="C:/Users/ezeki/mysql8/mysql-8.4.6-winx64/bin/mysql.exe"
$M8 -h 127.0.0.1 -P 3307 -u root --table spotfinder -e "SELECT COUNT(*) FROM reviews;"
$M8 -h 127.0.0.1 -P 3307 -u root --table spotfinder -e "SELECT * FROM review_ratings ORDER BY id DESC LIMIT 5;"
```

Lewat Laravel (tanpa menulis SQL): `php artisan db:show`, `php artisan db:table reviews`.
Dashboard admin juga menampilkan data yang sama: <http://127.0.0.1:8000/admin/reviews>.

Alur yang mudah dipakai saat demo: buka `--watch` di satu terminal, lalu kirim review dari aplikasi — angka `reviews`/`review_ratings` dan baris terbaru berubah dalam beberapa detik.

---

## 5. Android

### 5.1 Prasyarat

- Android Studio terpasang (termasuk JBR).
- SDK Platform 37 + Build-tools 36 + Platform-tools terpasang (SDK Manager).
- AVD dibuat (mis. Pixel 7 API 37).

Cek dari terminal:

```bash
"$LOCALAPPDATA/Android/Sdk/platform-tools/adb.exe" devices
ls "$LOCALAPPDATA/Android/Sdk/platforms"      # harus ada android-37.0
```

### 5.2 Konfigurasi SDK path

Buka folder `android-app` di Android Studio — `local.properties` dibuat otomatis. Bila build dari terminal, buat manual:

```properties
sdk.dir=C\:\\Users\\<user>\\AppData\\Local\\Android\\Sdk
```

### 5.3 Build

```bash
cd android-app
export JAVA_HOME="/c/Program Files/Android/Android Studio/jbr"
./gradlew assembleDebug
```

APK: `app/build/outputs/apk/debug/app-debug.apk`.

### 5.4 Base URL API

| Skenario | Perintah |
|---|---|
| Emulator API ≤ 36, host `10.0.2.2` | default (tanpa flag) |
| Emulator Android 17 (API 37, AVD `Pixel_7_API_37`) | default (tanpa flag) — **setujui dialog "Allow … nearby devices"** saat pertama dibuka |
| Bila dialog ditolak | `adb shell pm grant com.presidentuniversity.madfinal android.permission.ACCESS_LOCAL_NETWORK` atau reset lewat Settings → Apps → MAD Final Project → Permissions → Nearby devices |
| Perangkat fisik via Wi-Fi | `./gradlew assembleDebug -PapiBaseUrl=http://<IP-LAN>:8000/api/v1/` (izin yang sama tetap diperlukan di Android 17) |

> **Android 17 memblokir jaringan lokal.** Mulai API 37 akses ke alamat RFC1918 — termasuk
> `10.0.2.2` (emulator) dan IP LAN — diblokir kecuali aplikasi memegang izin
> `android.permission.ACCESS_LOCAL_NETWORK`. Izin ini sudah dideklarasikan di
> `AndroidManifest.xml` dan diminta otomatis oleh `SplashActivity`. Tanpa izin, OkHttp gagal
> dengan `SocketTimeoutException` setelah 20 detik walau backend hidup dan `adb shell nc`
> berhasil — karena shell bukan aplikasi dan tidak terkena aturan ini.


### 5.5 Pasang & jalankan

```bash
ADB="$LOCALAPPDATA/Android/Sdk/platform-tools/adb.exe"
$ADB install -r app/build/outputs/apk/debug/app-debug.apk
$ADB shell am start -n com.spotfinder.app/.ui.splash.SplashActivity
```

> Bila `adb install` gagal dengan `Broken pipe`, gunakan jalur push + `pm install`:
> ```bash
> $ADB push app/build/outputs/apk/debug/app-debug.apk /data/local/tmp/app.apk
> $ADB shell pm install -r -t /data/local/tmp/app.apk
> ```

### 5.6 Test unit Android

```bash
./gradlew testDebugUnitTest
# laporan: app/build/test-results/testDebugUnitTest/
```

---

## 6. Masalah umum

| Gejala | Penyebab | Solusi |
|---|---|---|
| `composer: command not found` | Composer belum di PATH | pakai `php <path>/composer.phar` |
| `could not find driver` (SQLSTATE) | `pdo_mysql` mati | aktifkan di `php.ini`, restart terminal |
| `SQLSTATE[HY000] [2002]` | MySQL belum jalan | start MySQL (XAMPP Control Panel) |
| `php artisan serve` tidak bisa diakses emulator | bind `127.0.0.1` | pakai `--host=0.0.0.0` |
| Aplikasi menampilkan "Tidak dapat terhubung ke server" — backend balas **HTTP 500** | `.env` hilang (salinan folder/re-sync OneDrive) sehingga Laravel jatuh ke SQLite (`DB_CONNECTION` default) / `APP_KEY` kosong | `cp .env.example .env`, set `DB_PORT=3307`, `php artisan key:generate`, lalu `config:clear`/`cache:clear`/`view:clear` |
| Aplikasi menampilkan "Tidak dapat terhubung ke server" — backend balas **200** dari `adb shell nc` | izin `ACCESS_LOCAL_NETWORK` belum diberikan (Android 17 / targetSdk 37) | setujui dialog saat splash, atau `pm grant com.presidentuniversity.madfinal android.permission.ACCESS_LOCAL_NETWORK` |
| `Please provide a valid cache path` | `storage/framework/views` belum ada | `mkdir -p storage/framework/{views,cache/data,sessions}` |
| `Cannot snapshot …res\drawable\…xml: not a regular file` | OneDrive Files On-Demand | build dari salinan lokal (ADR-007) |
| `adb: device offline` | emulator masih boot | tunggu `sys.boot_completed=1` |
| Emulator lambat / ANR berulang | RAM host terbatas | beri `-memory 4096 -cores 4`, tutup aplikasi lain |
| `419 Page Expired` saat POST admin | cookie/CSRF tidak tersimpan | pastikan `SESSION_DRIVER=database` dan cookie jar aktif (curl: `-c/-b`) |

---

## 7. Urutan startup harian (ringkas)

1. Start MySQL.
2. `cd backend/spotfinder-backend && php artisan serve --host=0.0.0.0 --port=8000`
3. Start emulator dari Android Studio (atau `emulator -avd Pixel_7_API_37`).
4. `adb reverse tcp:8000 tcp:8000` (bila memakai build `127.0.0.1`).
5. Buka aplikasi SpotFinder.
