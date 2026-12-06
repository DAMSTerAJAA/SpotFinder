# ADR-008 — MySQL 8.4 portable di port 3307 sebagai database utama

**Tanggal:** 5 Desember 2026
**Status:** Diterima
**Menggantikan sebagian:** ADR-002

## Konteks

`AGENTS.md` §3 mensyaratkan MySQL 8.0.16+. Mesin pengembangan hanya memiliki MariaDB 10.4 dari XAMPP, sehingga ADR-002 memakai MariaDB sebagai kompromi. Pemilik proyek kemudian meminta MySQL 8 benar-benar dipasang dan sisa pekerjaan dilanjutkan.

Kendala: MySQL Installer (MSI) membutuhkan hak administrator dan mengubah layanan sistem. Port 3306 sudah dipakai MariaDB.

## Keputusan

- Memasang **MySQL Community Server 8.4.6** dari arsip ZIP (bukan MSI) ke `C:\Users\ezeki\mysql8\mysql-8.4.6-winx64`.
- Data directory terpisah: `C:\Users\ezeki\mysql8\data`, dikonfigurasi lewat `C:\Users\ezeki\mysql8\my.ini`.
- Berjalan di **port 3307** (tanpa konflik dengan MariaDB 3306), `mysqlx=0`, `utf8mb4_unicode_ci`.
- Root tanpa password **hanya untuk lokal**; instance tidak diekspos ke jaringan (`bind-address` default = localhost).
- `.env` lokal diarahkan ke `DB_PORT=3307`. `phpunit.xml` tetap default 3306 sehingga portabel untuk developer lain; di mesin ini test dijalankan `DB_PORT=3307 php artisan test`.

## Konsekuensi

- Migrasi, seeder, 55 feature test, dan seluruh alur aplikasi berjalan nyata di MySQL 8.4.6 (bukti: `docs/evidence/mysql8-and-backend-tests.txt`).
- CHECK constraint `chk_review_ratings_score` terpasang dan terlihat di `information_schema.check_constraints`.
- Tidak ada perubahan kode/skema yang diperlukan — bukti bahwa keputusan "skema kompatibel dua engine" di ADR-002 tepat.
- Instance ini **tidak** terdaftar sebagai Windows Service: harus dijalankan manual (`mysqld --defaults-file=... --console`) atau didaftarkan lewat `mysqld --install` bila diinginkan.
- Untuk handover ke mesin lain, cukup pasang MySQL 8 standar di port 3306; `.env` tinggal menyesuaikan `DB_PORT`.
