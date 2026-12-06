# ADR-007 — Build Android dari salinan lokal (OneDrive Files On-Demand)

**Tanggal:** 5 Desember 2026
**Status:** Diterima sementara (bukan keputusan produk)

## Konteks

Proyek berada di `C:\Users\<user>\OneDrive\Documents\FOLDER KIEL\KULYEAH\MAD\SpotFinder`. Gradle 9.6 gagal pada `generateDebugResources`:

```
java.io.IOException: Cannot snapshot …\res\drawable\bg_placeholder.xml: not a regular file
```

File XMLOneDrive berstatus *cloud placeholder* (Files On-Demand); Java NIO tidak menganggapnya regular file, sementara `cat`/bash dapat membacanya.

## Keputusan

- Source tetap di lokasi proyek.
- Build dijalankan dari salinan lokal di `C:\Users\<user>\spotfinder-build\android-app` yang dibuat dengan menyalin seluruh source (tanpa `build/`, `.gradle/`).
- APK hasil build disalin kembali ke `android-app/app/build/outputs/apk/debug/app-debug.apk`.

## Konsekuensi

- Developer lain yang memakai folder non-OneDrive tidak perlu langkah ini.
- Rekomendasi jangka panjang: pindahkan proyek ke `C:\dev\SpotFinder` atau matikan Files On-Demand untuk folder proyek.
- Backend Laravel tidak terpengaruh (PHP membaca file dengan cara berbeda).
