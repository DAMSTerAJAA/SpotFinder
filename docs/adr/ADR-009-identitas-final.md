# ADR-009 — Identitas final: nama proyek, package, dan area kampus

**Tanggal:** 5 Desember 2026
**Status:** Diterima

## Konteks

`AGENTS.md` §4 menetapkan baseline teknis tetapi tidak menetapkan tiga hal yang hanya bisa diputuskan pemilik proyek:

1. Nama kampus/area operasional (blocker B1).
2. Nama akhir proyek & package Android (blocker B6).
3. Cara memenuhi syarat mata kuliah: Android Studio + Java/XML + database bebas.

## Keputusan

| Item | Nilai |
|---|---|
| Nama proyek | **Mobile Application Development Final Project** |
| Area/kampus | **President University** |
| Android `applicationId` & `namespace` | `com.presidentuniversity.madfinal` |
| Label launcher | **MAD Final Project** (`@string/app_label`) |
| Nama lengkap di Splash | `@string/app_full_name` = "Mobile Application Development Final Project" |
| Nama merek di UI | "SpotFinder" (judul layar, tagline) |
| Data tempat | **dummy** (12 tempat realistis di sekitar kampus; bukan data lapangan) |
| Remote Git | belum ada (repo lokal saja) |
| Upgrade PHP/MySQL | **tidak diperlukan**: dosen mensyaratkan Android Studio + Java/XML + database bebas; MySQL 8.4.6 sudah terpasang dan dipakai |

## Konsekuensi

- Seluruh 55 file Java dan test dipindahkan ke package baru (`com.presidentuniversity.madfinal`) dengan `grep`+`git mv`; `assembleDebug`, 6 unit test, dan 2 UI test lulus setelah rename.
- DB lama tetap valid: hanya kolom `places.area` yang diubah menjadi `President University` (data review tidak hilang).
- Karena `applicationId` berubah, aplikasi lama (`com.spotfinder.app`) dan baru dapat terpasang berdampingan; uninstall yang lama agar tidak bingung saat demo.
- "SpotFinder" dipertahankan sebagai nama produk di dalam aplikasi; nama resmi mata kuliah tampil di splash dan label launcher.
- Data dummy berarti angka rating/review hanya untuk demonstrasi; jangan diklaim sebagai data nyata.
