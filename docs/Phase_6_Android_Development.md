# SpotFinder — Phase 6: Android Development

> **Status:** Final 1.0 — build & instalasi terverifikasi
> **Tanggal:** 5 Desember 2026
> **Lokasi proyek:** `android-app/`
> **Stack:** Java 17, XML Layout, AndroidX, Material Components, Retrofit 2.11, Gson, ViewModel/LiveData

---

## 1. Toolchain yang dipakai (terverifikasi di mesin ini)

| Komponen | Versi |
|---|---|
| Android Studio | 2026.1.4 (AI-261.26222.65) |
| JDK | JetBrains Runtime 25.0.3 (bundled Studio) |
| Gradle | 9.6.0 (wrapper) |
| Android Gradle Plugin | 9.4.1 |
| compileSdk / targetSdk | 37 |
| minSdk | 24 |
| Build tools | 36.0.0 (dipakai otomatis oleh AGP) |
| Emulator | AVD `Pixel_7_API_37` (system image android-37.0) |

> Catatan: versi dikunci setelah memeriksa kompatibilitas, bukan ditebak. AGP 9.x + Gradle 9.6 + JDK 21+ adalah kombinasi yang dibutuhkan untuk compileSdk 37.

---

## 2. Struktur proyek

```text
android-app/
├── build.gradle.kts
├── settings.gradle.kts
├── gradle.properties
├── gradlew / gradlew.bat
├── local.properties               (tidak di-commit; sdk.dir)
└── app/
    ├── build.gradle.kts           (API_BASE_URL via buildConfigField)
    └── src/main/
        ├── AndroidManifest.xml
        ├── java/com/spotfinder/app/
        │   ├── SpotFinderApp.java
        │   ├── data/
        │   │   ├── api/{ApiClient,ApiService,AuthInterceptor}.java
        │   │   ├── local/TokenManager.java
        │   │   ├── model/*.java
        │   │   └── repository/{Auth,Place,Review,Favorite,Meta,Report}Repository.java + ResultCallback + ApiCallback
        │   ├── ui/
        │   │   ├── splash/SplashActivity.java
        │   │   ├── auth/{Login,Register}Activity.java
        │   │   ├── main/{MainActivity,HomeFragment,ExploreFragment,FavoritesFragment,ProfileFragment}.java
        │   │   ├── place/{PlaceDetailActivity,CategoryActivity}.java
        │   │   ├── review/{ReviewListActivity,ReviewFormActivity,MyReviewsActivity}.java
        │   │   ├── adapter/{PlaceAdapter,ReviewAdapter}.java
        │   │   ├── common/{UiState,ReportDialog}.java
        │   │   └── viewmodel/*.java
        │   └── util/Formatter.java
        └── res/
            ├── layout/   (18 layout)
            ├── drawable/ (14 vektor + shape)
            ├── menu/     (bottom_nav)
            └── values/   (colors, strings, themes)
```

---

## 3. Paket aplikasi dan konfigurasi

- `applicationId`: **`com.spotfinder.app`** (blocker B6 bila nama lain diwajibkan).
- `BuildConfig.API_BASE_URL` = `http://10.0.2.2:8000/api/v1/` — `10.0.2.2` adalah alias localhost host dari emulator.
- Untuk perangkat fisik, ubah `API_BASE_URL` ke IP LAN mesin backend lalu rebuild.
- `usesCleartextTraffic=true` hanya untuk pengembangan HTTP lokal; produksi wajib HTTPS.

Dependencies utama:

```kotlin
implementation("com.google.android.material:material:1.12.0")
implementation("androidx.recyclerview:recyclerview:1.3.2")
implementation("androidx.lifecycle:lifecycle-viewmodel:2.8.7")
implementation("com.squareup.retrofit2:retrofit:2.11.0")
implementation("com.squareup.retrofit2:converter-gson:2.11.0")
implementation("com.squareup.okhttp3:logging-interceptor:4.12.0")
implementation("androidx.security:security-crypto:1.1.0-alpha06")
```

---

## 4. Lapisan data

### 4.1 Retrofit

- `ApiClient` singelton menyusun OkHttp + `AuthInterceptor` + Gson.
- `AuthInterceptor` menambahkan `Authorization: Bearer <token>` dan `Accept: application/json` jika token tersedia.
- `ApiService` mendeklarasikan seluruh endpoint `/api/v1` (lihat `API_Contract.md`).

### 4.2 Model

Model Gson memetakan respons API 1:1 (field `snake_case` memakai `@SerializedName`). Contoh: `PlaceDetail`, `PlaceSummary`, `Review`, `AspectScore`, `FacilityItem`, `Meta`.

Penting: `AspectScore.score` bertipe `Double` (nullable) sehingga aspek tanpa penilaian tidak berubah menjadi `0`.

### 4.3 Repository & callback

Setiap repository mengembalikan `ResultCallback<T>`:

```java
void onSuccess(T data, Meta meta, String message);
void onError(String message, Map<String, List<String>> fieldErrors);
```

`ApiCallback` menangani respons sukses dan error 4xx/5xx: body error diparse menjadi `message` + `errors` sehingga UI dapat menampilkan pesan validasi dari server tanpa parsing manual.

### 4.4 Token storage

`TokenManager` memakai **EncryptedSharedPreferences** (AES256-GCM, MasterKey). Jika keystore perangkat gagal, sistem fallback ke `SharedPreferences` mode private dan mencatat warning — aplikasi tidak crash.

---

## 5. ViewModel

| ViewModel | Tanggung jawab |
|---|---|
| `PlaceListViewModel` | Daftar tempat + filter + pagination (`loadMore`) untuk Home, Explore, Category |
| `PlaceDetailViewModel` | Detail tempat, daftar review, toggle favorit |
| `AuthViewModel` | Login/register, menyimpan sesi, error per field |
| `ReviewFormViewModel` | Memuat meta aspek, submit create/update |
| `FavoritesViewModel` | Daftar favorit |
| `MyReviewsViewModel` | Daftar review sendiri + hapus |

Semua memakai `LiveData` dan bertahan saat rotasi layar.

---

## 6. Layar yang diimplementasikan (12 + pendukung)

| ID | Layar | Activity/Fragment | Status |
|---|---|---|---|
| AND-01 | Splash | `SplashActivity` | ✅ |
| AND-02 | Home | `HomeFragment` | ✅ |
| AND-03 | Explore/Search | `ExploreFragment` | ✅ |
| AND-04 | Filter | `dialog_filters.xml` (bottom dialog dari Explore) | ✅ |
| AND-05 | Place Detail | `PlaceDetailActivity` | ✅ |
| AND-06 | Login | `LoginActivity` | ✅ |
| AND-07 | Register | `RegisterActivity` | ✅ |
| AND-08 | Review Form | `ReviewFormActivity` (mode buat) | ✅ |
| AND-09 | Profile | `ProfileFragment` | ✅ |
| AND-10 | Review Saya | `MyReviewsActivity` | ✅ |
| AND-11 | Favorites | `FavoritesFragment` | ✅ |
| AND-12 | Edit Review | `ReviewFormActivity` (mode ubah) | ✅ |
| extra | Review List | `ReviewListActivity` | ✅ |
| extra | Category Results | `CategoryActivity` | ✅ |

### 6.1 State handling

Setiap layar data menangani:

- **Loading** — `ProgressBar` di tengah.
- **Empty** — teks penjelasan (`Belum ada tempat yang cocok…`).
- **Error** — pesan + tombol "Coba lagi"; pesan jaringan dibedakan ("Tidak dapat terhubung ke server…").
- **Unauthorized** — token dibersihkan dan pengguna diarahkan login saat aksi memerlukan akun.
- **Submitting** — tombol dinonaktifkan, progress tampil.

### 6.2 Aturan tampilan rating

- `rating_average == null` → "Belum ada rating" (bukan 0).
- Aspek `score == null` → "Belum cukup penilaian" + bar kosong.
- Fasilitas `unknown` → label "(belum diketahui)" dan alpha lebih rendah; tidak disamakan dengan "(tidak tersedia)".
- Harga kosong → "Harga belum tersedia".
- Foto selalu placeholder (ikon pin) — tidak ada URL gambar palsu.

### 6.3 Form review

- Enam aspek dimuat dari `GET /meta/aspects` (tidak hardcoded).
- RatingBar 0–5; nilai 0 berarti aspek tidak dinilai dan tidak dikirim.
- Validasi klien: minimal satu aspek, komentar ≥ 10 karakter bila diisi, maks 5 poin pro/con.
- Validasi server tetap otoritatif; pesan server ditampilkan pada `textError`.

---

## 7. Alur komunikasi dengan backend

```
Splash → MainActivity (guest boleh)
Home ──GET /places?sort=rating──► daftar terurut rating
Kartu tempat → PlaceDetailActivity ──GET /places/{slug}──► detail + aspek + fasilitas
PlaceDetail ──GET /places/{slug}/reviews──► 3 review terbaru
Tulis/Ubah review ──POST/PUT──► 201/200 → detail dimuat ulang (rating berubah)
Favorit ──POST/DELETE /favorites/{slug}──► tombol berubah
Login/Register ──POST /auth/*──► token disimpan → semua request berikut memakai Bearer
```

---

## 8. Build dan menjalankan

```bash
cd android-app
export JAVA_HOME="/c/Program Files/Android/Android Studio/jbr"
./gradlew assembleDebug
```

Hasil: `app/build/outputs/apk/debug/app-debug.apk` (7,4 MB).

Instalasi ke emulator:

```bash
adb install -r app-debug.apk
adb shell am start -n com.spotfinder.app/.ui.splash.SplashActivity
```

### 8.1 Catatan lingkungan penting (OneDrive)

Proyek berada di folder OneDrive dengan *Files On-Demand*. Gradle 9.6 gagal membaca sebagian file XML (`java.io.IOException: … not a regular file`) karena file bersifat *cloud placeholder*. Solusi yang dipakai: build di salinan lokal (`C:\Users\<user>\spotfinder-build\android-app`) lalu salin source kembali bila ada perubahan. **Rekomendasi: pindahkan proyek ke `C:\dev\SpotFinder`.**

---

## 9. Pengujian UI otomatis (instrumentation)

Selain unit test JVM, UI asli diuji dengan **Espresso 3.7.0** (`androidTest`) di emulator API 37:

| Test | Cakupan |
|---|---|
| `AuthFlowTest` | Isi form login, tekan MASUK, token tersimpan, buka Profil, nama "Rani" tampil |
| `ReviewSubmitTest` | Buka form review, tunggu aspek dari `meta/aspects`, set rating WiFi, isi komentar, submit, form menutup |

Perintah:

```bash
adb reverse tcp:8000 tcp:8000
./gradlew connectedDebugAndroidTest -PapiBaseUrl=http://127.0.0.1:8000/api/v1/
```

Hasil: **2/2 lulus**. Catatan: Espresso 3.6.1 tidak kompatibel dengan API 37 (`InputManager.getInstance` sudah dihapus) — wajib 3.7.0+.

## 10. Bukti eksekusi

| Verifikasi | Perintah | Hasil |
|---|---|---|
| Kompilasi | `./gradlew assembleDebug` | **BUILD SUCCESSFUL** (36 task) |
| Ukuran APK | `ls -lh app-debug.apk` | 7,4 MB |
| Instalasi | `adb shell pm install -r /data/local/tmp/app.apk` | `Success`; `pm list packages` memuat `com.spotfinder.app` |
| Launch | `adb shell am start -n com.spotfinder.app/.ui.splash.SplashActivity` | Activity menjadi `ResumedActivity`, logcat memuat `START … MainActivity` |
| UI test (login + review) | `./gradlew connectedDebugAndroidTest` | **2/2 lulus**; review hasil UI tercatat di MySQL 8 (`reviews.id = 14`) |
| Komunikasi API | endpoint `http://10.0.2.2:8000/api/v1/places` diuji dari host & emulator | 200 |

Status uji UI terperinci ada di `Phase_7_Testing_Evaluation.md` (termasuk keterbatasan emulator pada mesin ini).
