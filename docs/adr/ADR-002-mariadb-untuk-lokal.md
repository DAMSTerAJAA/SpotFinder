# ADR-002 — MariaDB 10.4 untuk pengembangan lokal

**Tanggal:** 5 Desember 2026
**Status:** Diterima (sementara)

## Konteks

`AGENTS.md` §3 menetapkan MySQL 8.0.16+. Mesin ini hanya memiliki **MariaDB 10.4.32** dari XAMPP; MySQL Server 8 tidak terpasang dan memasangnya mengubah lingkungan sistem tanpa persetujuan pengguna.

## Keputusan

Skema diimplementasikan agar kompatibel dengan MySQL 8 **dan** MariaDB 10.4:

- InnoDB, `utf8mb4_unicode_ci`.
- Tidak memakai JSON column, generated column, atau fungsi khusus salah satu engine.
- CHECK constraint ditulis sebagai `ALTER TABLE … ADD CONSTRAINT … CHECK`, didukung keduanya.
- Index dan foreign key memakai sintaks standar.

## Konsekuensi

- Migrasi, seeder, dan 55 test berjalan nyata di MariaDB 10.4.
- Handover harus menjalankan `php artisan migrate --seed` di MySQL 8 untuk memastikan paritas (langkah ini masuk checklist Phase 8).
- `database/schema.sql` dapat diimpor ke MySQL 8 (tipe & constraint standar), tetapi klaim "sudah diuji di MySQL 8" **tidak** dibuat sampai benar-benar dijalankan.

---

## Addendum (5 Desember 2026) — sebagian digantikan ADR-008

MySQL **8.4.6** sudah dipasang secara portable di `C:\Users\ezeki\mysql8` (port **3307**) dan seluruh migrasi + seeder + 55 test dijalankan di sana dengan hasil lulus. Sejak itu, database utama pengembangan adalah MySQL 8; MariaDB 10.4 tetap tersedia di port 3306 sebagai cadangan bila MySQL 8 tidak dijalankan.

Keputusan skema pada ADR ini (kompatibel MySQL 8 **dan** MariaDB) tetap berlaku dan itulah yang membuat perpindahan berjalan tanpa perubahan migration.
