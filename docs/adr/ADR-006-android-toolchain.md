# ADR-006 — Toolchain Android: AGP 9.4.1 / Gradle 9.6 / compileSdk 37

**Tanggal:** 5 Desember 2026
**Status:** Diterima

## Konteks

Android Studio 2026.1.4 membawa JBR 25 dan Android SDK Platform 37. AGP versi lama tidak mendukung compileSdk 37; Gradle 8.x tidak mendukung JDK 25.

## Keputusan

- AGP **9.4.1**, Gradle **9.6.0** (wrapper, checksum dipatok), JDK dari Android Studio (25.0.3).
- `compileSdk = 37`, `targetSdk = 37`, `minSdk = 24`, Java 17 source/target compatibility.
- Dependensi: Material 1.12.0, Retrofit 2.11.0, Gson converter, OkHttp logging 4.12.0, security-crypto 1.1.0-alpha06.

## Konsekuensi

- Build berhasil dan APK terpasang di emulator API 37.
- Kombinasi ini lebih baru dari tutorial umum; developer yang memakai Android Studio lebih lama harus menyesuaikan versi AGP/Gradle dan compileSdk (lihat `Setup_Guide_Windows.md`).
- Tidak memakai Kotlin (sesuai `AGENTS.md`: Java + XML).
