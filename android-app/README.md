# SpotFinder Android App

Aplikasi Android (Java + XML) untuk menjelajahi tempat nongkrong di sekitar kampus, membaca review, dan memberi rating per aspek.

## Menjalankan

1. Buka folder `android-app` di Android Studio (bukan root repo).
2. Pastikan `local.properties` berisi `sdk.dir` (dibuat otomatis oleh Android Studio).
3. Jalankan backend: `php artisan serve --host=0.0.0.0 --port=8000` dari `backend/spotfinder-backend`.
4. Emulator: base URL default `http://10.0.2.2:8000/api/v1/` (alias host emulator, sudah diset di `app/build.gradle.kts`), jadi tidak perlu `adb reverse`.
   Di AVD Android 17 (API 37) aplikasi otomatis meminta izin **Nearby devices / `ACCESS_LOCAL_NETWORK`** saat splash — setujui dialognya, kalau tidak `10.0.2.2` akan timeout walau backend hidup.
5. Build: `./gradlew assembleDebug` → `app/build/outputs/apk/debug/app-debug.apk`.
6. Install: `adb install -r app-debug.apk`, lalu buka aplikasi.

Perangkat fisik: ganti `API_BASE_URL` menjadi `http://<IP-LAN-mesin>:8000/api/v1/` dan jalankan backend dengan `--host=0.0.0.0`. Izin `ACCESS_LOCAL_NETWORK` juga wajib di Android 17.

## Akun demo

- Pengguna: `rani@example.test` / `password123`
- Admin (hanya web): `admin@spotfinder.test` / `admin12345`

## Catatan

- Folder proyek di OneDrive: Gradle 9.6 bisa gagal membaca resource XML (lihat `docs/adr/ADR-007-onedrive-build-mirror.md`). Build dari salinan lokal bila itu terjadi.
- `usesCleartextTraffic=true` hanya untuk pengembangan lokal; produksi wajib HTTPS.
