# ADR-001 — Laravel 12 pada PHP 8.2

**Tanggal:** 5 Desember 2026
**Status:** Diterima

## Konteks

`AGENTS.md` §3 menetapkan "PHP 8.3+" dan "Laravel 13 when the installed PHP version supports it". Lingkungan lokal hanya memiliki PHP **8.2.12** (XAMPP, Windows). Laravel 13 mensyaratkan PHP ≥ 8.3.

## Keputusan

Memakai **Laravel 12.75** dengan PHP 8.2.12 untuk seluruh implementasi dan pengujian. Laravel 13 tidak dipasang.

## Konsekuensi

- Semua fitur yang dipakai (Sanctum, FormRequest, Policy, Resources, Blade, PHPUnit) tersedia di Laravel 12.
- Beberapa fitur bahasa PHP 8.3/8.4 (typed class constants, `json_validate`, `#[\Override]`) tidak dapat dipakai.
- Upgrade ke Laravel 13 = naikkan PHP ke 8.3+ lalu `composer require laravel/framework:^13.0`. Kode tidak memakai API yang berubah antar 12/13.
- Blocker B3 di `PROJECT_STATUS.md` tetap terbuka; ini keputusan kompromi lingkungan, bukan perubahan produk.
