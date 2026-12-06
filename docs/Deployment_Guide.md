# SpotFinder — Panduan Deployment

> **Penting:** `AGENTS.md` §15 melarang deployment publik tanpa persetujuan eksplisit pengguna. Dokumen ini adalah prosedur, **bukan** catatan bahwa deployment sudah dilakukan. Status saat ini: hanya berjalan lokal (`php artisan serve`).

---

## 1. Checklist sebelum deploy

| # | Item | Status awal |
|---|---|---|
| 1 | `.env` produksi dengan `APP_ENV=production`, `APP_DEBUG=false` | ☐ |
| 2 | `APP_KEY` baru (`php artisan key:generate`) | ☐ |
| 3 | Database MySQL 8 dengan user khusus (bukan `root`) | ☐ |
| 4 | HTTPS aktif di domain | ☐ |
| 5 | Password admin default diganti / akun seed dihapus | ☐ |
| 6 | `php artisan migrate --force` dijalankan | ☐ |
| 7 | `php artisan config:cache route:cache view:cache` | ☐ |
| 8 | Storage writable (`storage/`, `bootstrap/cache/`) | ☐ |
| 9 | Backup database + uji restore | ☐ |
| 10 | Android `API_BASE_URL` menunjuk domain HTTPS, `usesCleartextTraffic` dihapus | ☐ |
| 11 | Rate limit API dipasang (mis. `throttle:60,1`) | ☐ |
| 12 | Log rotation / monitoring | ☐ |

---

## 2. Persyaratan server

- PHP 8.3+ (8.2 masih didukung Laravel 12 tetapi 8.3+ disarankan), ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`, `bcmath`.
- MySQL 8.0.16+ (InnoDB, utf8mb4).
- Web server: Nginx atau Apache dengan document root ke `backend/spotfinder-backend/public`.
- Composer 2.x, Git.

---

## 3. Langkah deploy (Linux + Nginx, contoh)

```bash
# 1. Ambil kode
git clone <repo> /var/www/spotfinder
cd /var/www/spotfinder/backend/spotfinder-backend

# 2. Dependensi produksi
composer install --no-dev --optimize-autoloader

# 3. Environment
cp .env.example .env
php artisan key:generate
# edit .env: APP_ENV=production, APP_DEBUG=false, APP_URL=https://..., DB_*, SESSION_DRIVER=database

# 4. Database
php artisan migrate --force
# OPSIONAL: data contoh hanya untuk demo
# php artisan db:seed --force

# 5. Optimasi
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link

# 6. Permission
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### 3.1 Nginx

```nginx
server {
    listen 443 ssl http2;
    server_name spotfinder.example.com;
    root /var/www/spotfinder/backend/spotfinder-backend/public;

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* { deny all; }

    # SSL: gunakan certbot / sertifikat resmi
}
```

### 3.2 Apache (alternatif)

DocumentRoot ke `.../public`, `AllowOverride All`, aktifkan `mod_rewrite`, dan pastikan `.htaccess` bawaan Laravel ada.

---

## 4. Setelah deploy

```bash
# cek kesehatan
curl -s https://spotfinder.example.com/up            # 200
curl -s https://spotfinder.example.com/api/v1/places | head -c 200
curl -s -o /dev/null -w "%{http_code}\n" https://spotfinder.example.com/admin   # 302
```

Uji login admin, lalu **ganti password admin default**.

---

## 5. Android untuk produksi

1. Ubah base URL saat build:
   ```bash
   ./gradlew assembleRelease -PapiBaseUrl=https://spotfinder.example.com/api/v1/
   ```
2. Hapus `android:usesCleartextTraffic="true"` dari `AndroidManifest.xml`.
3. Buat keystore rilis dan konfigurasi `signingConfigs` (jangan commit keystore/password).
4. `./gradlew bundleRelease` → unggah AAB ke Play Console (butuh keputusan & akun pengguna; **belum dilakukan**).

---

## 6. Operasional

| Tugas | Perintah |
|---|---|
| Migrasi setelah update | `php artisan migrate --force` |
| Bersihkan cache | `php artisan optimize:clear` |
| Perbaiki cache rating | `php artisan spotfinder:recalculate-ratings` |
| Backup DB | `mysqldump -u <user> -p spotfinder > backup_$(date +%F).sql` |
| Lihat log | `tail -f storage/logs/laravel.log` |

### 6.1 Rekomendasi backup

- Harian: `mysqldump` ke penyimpanan terpisah, retensi 14 hari.
- Simpan `.env` terenkripsi di tempat aman (jangan di repo).
- Uji restore minimal sekali sebelum rilis.

---

## 7. Rollback

1. `git checkout <tag-sebelumnya>`
2. `composer install --no-dev --optimize-autoloader`
3. `php artisan migrate:rollback --step=<n>` **hanya jika** migration baru reversible dan data aman.
4. `php artisan optimize:clear && php artisan config:cache route:cache view:cache`

Bila rollback migration berisiko, pulihkan dari backup database.

---

## 8. Risiko yang diketahui

| Risiko | Mitigasi |
|---|---|
| Kredensial demo terpakai di produksi | wajib ganti/hapus akun seed |
| HTTP tanpa TLS | blokir di server, redirect 301 ke HTTPS |
| Token Sanctum tidak kedaluwarsa | aktifkan `expiration` di `config/sanctum.php` bila perlu |
| Cache rating drift setelah impor manual | jalankan `spotfinder:recalculate-ratings` |
| Folder proyek di OneDrive | jangan deploy dari folder tersinkronisasi |
