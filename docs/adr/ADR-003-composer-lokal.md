# ADR-003 — Composer sebagai `composer.phar` lokal

**Tanggal:** 5 Desember 2026
**Status:** Diterima

## Konteks

`composer` tidak ada di `PATH`. Installer global mengubah direktori sistem dan PATH pengguna.

## Keputusan

Mengunduh `composer-stable.phar` (2.11.3) ke `C:\Users\ezeki\composer.phar` dan memanggilnya dengan `php C:/Users/ezeki/composer.phar …`. Proyek tidak menyimpan binary ini (ada di `.gitignore` dan di luar repo).

## Konsekuensi

- Tidak ada perubahan global pada mesin.
- Semua perintah dokumentasi memakai bentuk `php <path>/composer.phar`.
- Pengguna dapat memasang Composer global nanti tanpa memengaruhi proyek.
