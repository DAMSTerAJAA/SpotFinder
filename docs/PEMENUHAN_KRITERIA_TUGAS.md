# Pemenuhan Kriteria Tugas & Alasan Pemilihan Database

> Dokumen ini memetakan **kriteria penilaian tugas** ke bagian aplikasi yang
> mengimplementasikannya, sehingga bisa ditunjukkan saat presentasi atau dilampirkan di laporan.
> Bagian akhir menjelaskan **alasan memilih MySQL** (bukan SQLite/Firebase) sesuai permintaan
> "state your reasoning in the report".

---

## 1. Ringkasan pemenuhan kriteria

| Kriteria | Status | Bukti (file / layar) |
|---|---|---|
| **Intent & Activity** | ✅ Terpenuhi | 9 Activity + 13 pemakaian `Intent` eksplisit (lihat §2) |
| **Form dengan Text Input** | ✅ | Login (email), Register (nama/email), Review (komentar, kelebihan, kekurangan) |
| **Form dengan Password Input** | ✅ | Login & Register (`android:inputType="textPassword"`) |
| **Form dengan Selection** | ✅ | **Spinner "Waktu kunjungan"** (review), ChipGroup pilihan fasilitas & urutan (filter), RatingBar 1–5 |
| **Form dengan Checkbox / Radio Button** | ✅ | **CheckBox "Saya akan datang lagi ke tempat ini"** (review) |
| **Form dengan Button** | ✅ | Masuk, Daftar, Pilih foto, Kirim review, Simpan, dan tombol aksi lain |
| **Database** | ✅ | MySQL 8.4.6 (lewat REST API Laravel) — alasan di §5 |
| **Alur kerja aplikasi** | ✅ | 7 alur terdokumentasi di `ARSITEKTUR_APLIKASI.md` §5 |
| **Estetika desain** | ✅ | Design token (warna, tipografi, kartu, chip), Material Components, tampilan konsisten |
| Komponen lain yang dipakai | ✅ | RecyclerView, ViewModel + LiveData, Retrofit, Spinner, CheckBox, RatingBar, Slider, Chip, Photo Picker, Material Card/Toolbar |

**Satu form memuat kelima komponen yang diminta** — form review:

```
Form "Tulis review"  (ReviewFormActivity)
├── Text Input      : Komentar, Kelebihan, Kekurangan       (TextInputEditText)
├── Password Input  : (tidak di form ini — ada di Login/Register)
├── Selection       : Spinner "Waktu kunjungan"             (Pagi/Siang/Sore/Malam)
│                     + RatingBar 6 aspek (1–5)
├── CheckBox        : "Saya akan datang lagi ke tempat ini"
└── Button          : "Pilih foto", "Kirim review"
```

Password input memang berada di form autentikasi (Login/Register) karena secara alur
memang di situ tempatnya. Jadi total aplikasi memenuhi semua komponen: **text input, password
input, selection, checkbox, button** — dan pada form review keempat di antaranya muncul bersamaan.

---

## 2. Intent & Activity

**9 Activity** (`AndroidManifest.xml`):

| Activity | Fungsi |
|---|---|
| `SplashActivity` | layar pembuka + permintaan izin jaringan lokal |
| `LoginActivity` | form login (email + password) |
| `RegisterActivity` | form registrasi (nama, email, password) |
| `MainActivity` | kerangka utama + bottom navigation (4 tab) |
| `PlaceDetailActivity` | detail tempat, rating aspek, daftar review |
| `CategoryActivity` | daftar tempat per kategori |
| `ReviewFormActivity` | **form utama**: rating, foto, Spinner, CheckBox, komentar |
| `ReviewListActivity` | daftar seluruh review sebuah tempat |
| `MyReviewsActivity` | review milik pengguna |

**Perpindahan antar Activity memakai `Intent` eksplisit**, dan data dikirim lewat `putExtra`:

| Dari → Ke | Data yang dikirim |
|---|---|
| Splash → Main | — |
| Main/Favorit → PlaceDetail | `extra_slug` (slug tempat) |
| PlaceDetail → ReviewForm | `place_slug`, `place_name`, `review_id`, `comment`, `pros`, `cons`, `ratings`, `photo_url`, `visit_time`, `would_return` |
| PlaceDetail → ReviewList | `slug`, `place_name` |
| Profil/ReviewList → Login | — (bila belum login) |
| Profil → MyReviews | — |
| Login ↔ Register | — |

Contoh nyata: `PlaceDetailActivity.openReviewForm()` membangun `Intent`, mengisi 8 `putExtra`,
lalu `startActivityForResult(...)`; setelah review tersimpan, hasilnya dikembalikan lewat
`setResult(RESULT_OK)` sehingga layar detail otomatis memuat ulang.

---

## 3. Komponen form — di mana persisnya

| Komponen | Lokasi | Detail |
|---|---|---|
| **Text Input** | `activity_login.xml`, `activity_register.xml`, `activity_review_form.xml` | email, nama, komentar, kelebihan, kekurangan |
| **Password Input** | `activity_login.xml` (baris 61), `activity_register.xml` (baris 64 & 79) | `inputType="textPassword"` (password + konfirmasi) |
| **Selection** | `activity_review_form.xml` → `Spinner` `spinnerVisitTime` dengan `@array/visit_time_labels`; `dialog_filters.xml` → `ChipGroup` + `Slider`; `item_rating_input.xml` → `RatingBar` | pilihan waktu kunjungan (Pagi/Siang/Sore/Malam), filter fasilitas & urutan, skor 1–5 |
| **CheckBox** | `activity_review_form.xml` → `MaterialCheckBox` `checkWouldReturn` | "Saya akan datang lagi ke tempat ini" |
| **Button** | semua form | `buttonSubmit`, `buttonPickPhoto`, `Masuk`, `Daftar`, tombol simpan/hapus review |

Nilai Spinner dan CheckBox **benar-benar dikirim dan disimpan** (bukan hiasan):

- Aplikasi: `ReviewFormActivity.submit()` → `ReviewFormViewModel.submit(..., visitTime, wouldReturn)`
- Repository: JSON `visit_time` / `would_return`, atau part multipart dengan nama sama
- Server: validasi `visit_time` ∈ {pagi, siang, sore, malam}, `would_return` boolean
- Database: kolom `reviews.visit_time`, `reviews.would_return`
- Tampilan: kartu review menampilkan `Kunjungan malam · akan datang lagi`

---

## 4. Bagaimana komponen lain mendukung alur

| Komponen | Dipakai untuk |
|---|---|
| `RecyclerView` + Adapter | daftar tempat (`PlaceAdapter`) dan daftar review (`ReviewAdapter`) |
| `ViewModel` + `LiveData` | state layar (loading/empty/error) bertahan saat rotasi |
| `Retrofit` + `OkHttp` + `Gson` | komunikasi ke REST API, termasuk upload multipart foto |
| `RatingBar` | input rating 6 aspek (interaktif), indikator di kartu review |
| `Chip` / `ChipGroup` | filter cepat (WiFi, Murah, Stop kontak) |
| `Slider` | batas harga pada dialog filter |
| `Spinner` | waktu kunjungan |
| `MaterialCheckBox` | penanda "akan datang lagi" |
| Photo Picker (`ActivityResultContracts.GetContent`) | memilih foto review tanpa izin storage |
| `MaterialCardView`, `MaterialToolbar`, `BottomNavigationView` | kerangka visual & navigasi |
| `TextInputLayout` | label dan pesan error pada input |

---

## 5. Alasan memilih MySQL (dan bukan SQLite atau Firebase)

### 5.1 Ringkas

| Opsi | Kenapa tidak dipilih |
|---|---|
| **SQLite (lokal di HP)** | Data harus **dibagi antar pengguna** (review, rating, favorit) dan **dikelola admin** lewat dashboard. SQLite hanya hidup di satu perangkat: review pengguna A tidak akan terlihat pengguna B, dan admin tidak bisa memoderasi. SQLite tetap dipakai Laravel **hanya untuk test otomatis** (in-memory, cepat). |
| **Firebase (Firestore/Realtime DB)** | Butuh koneksi langsung dari aplikasi ke layanan cloud dengan SDK Firebase; aturan akses ditulis di server Firebase, tidak ada validasi terpusat di kode. Untuk tugas ini kami butuh **validasi & aturan bisnis di satu tempat** (mis. "rating hanya dari review aktif", "satu review per orang per tempat") serta dashboard admin berbasis web. Menggunakan Firebase berarti menulis ulang seluruh lapisan aturan dan tidak memakai Laravel/PHP yang dipelajari di kelas. |
| **MongoDB/NoSQL** | Data bersifat relasional kuat (tempat–review–rating–aspek–favorit–laporan) dan butuh constraint (unik per user+tempat, skor 1–5, foreign key). Relational DB lebih tepat; MongoDB butuh validasi manual di aplikasi. |
| **MySQL 8 (dipilih)** | Relasional, mendukung constraint yang benar-benar menolak data salah (unique, CHECK, foreign key), mudah di-backup (`mysqldump`), tersedia di XAMPP/portable, dan menjadi standar industri untuk aplikasi web+API. |

### 5.2 Alasan lebih rinci

1. **Sifat data: banyak relasi.** Tempat punya banyak review; review punya banyak rating per aspek;
   tempat punya banyak fasilitas. Relasi ini dijaga database: hapus tempat → review & rating ikut
   terhapus (`cascadeOnDelete`), dan skor di luar 1–5 ditolak `CHECK`.
2. **Aturan bisnis perlu ditegakkan di server, bukan di klien.** "Satu review per orang per tempat"
   dijaga `UNIQUE(user_id, place_id)`; "hanya review aktif yang dihitung" dijaga query server. Ini
   jauh lebih aman daripada menyimpan data di perangkat.
3. **Data harus multi-pengguna & multi-klien.** Android **dan** dashboard admin membaca sumber data
   yang sama. Satu database di server memastikan keduanya konsisten (rating yang dihitung server
   langsung terlihat di aplikasi).
4. **Konsistensi & transaksi.** Menyimpan review = menulis 3 tabel (review, rating, poin) sekaligus.
   MySQL + transaksi Eloquent menjamin semua berhasil atau semua batal.
5. **Performa baca.** Daftar tempat dibuka paling sering; rating disimpan sebagai cache di kolom
   `places.rating_average` sehingga query daftar tetap ringan. Ini pola normal di MySQL.
6. **Operasional.** Backup = `mysqldump` + salin folder foto; restore mudah; bisa dibuka dengan alat
   apa pun (phpMyAdmin, MySQL Workbench, DBeaver). Instalasi di Windows memakai MySQL portabel tanpa
   perlu hak admin.
7. **Nilai akademis & praktik industri.** MySQL/Laravel adalah stack yang umum dipakai, sehingga
   pengerjaan tugas sekaligus melatih pola yang relevan (migration, seeder, relasi, transaksi).

### 5.3 Catatan penting untuk dosen

- Aplikasi Android **tidak** menghubungi MySQL langsung. Akses dilakukan lewat REST API Laravel
  (`/api/v1/*`) — praktik yang benar untuk aplikasi mobile (kredensial database tidak pernah ikut
  di APK).
- Foto review **tidak** disimpan sebagai BLOB di MySQL; berkasnya di `storage/app/public/reviews`,
  sedangkan MySQL menyimpan `photo_path` + `photo_size`. Alasannya: tabel tetap ringan, backup
  cepat, dan gambar bisa di-cache oleh aplikasi.
- SQLite tetap dipakai di lingkungan **test** (`RefreshDatabase`, in-memory) agar test cepat dan
  tidak menyentuh data asli.

---

## 6. Daftar cepat saat ditanya penguji

| Pertanyaan | Jawaban singkat |
|---|---|
| Intent dipakai di mana? | 13 tempat, memindahkan layar sambil membawa data (`putExtra`) — mis. detail tempat → form review |
| Ada berapa Activity? | 9, terdaftar di `AndroidManifest.xml` |
| Form-nya di mana? | `ReviewFormActivity` (rating, foto, Spinner, CheckBox, komentar, tombol), plus Login/Register |
| Password input? | Login & Register (`inputType="textPassword"`, ada konfirmasi password) |
| Selection? | Spinner waktu kunjungan + RatingBar + Chip filter |
| Checkbox? | "Saya akan datang lagi" di form review |
| Databasenya apa? | MySQL 8.4.6 di server, diakses melalui REST API Laravel |
| Kenapa bukan SQLite? | Data harus dibagi antar pengguna & dikelola admin — SQLite hanya satu perangkat |
| Kenapa bukan Firebase? | Butuh validasi & aturan bisnis terpusat + dashboard web; Firebase akan memindahkan logika ke klien |
| Datanya tersimpan di mana saja? | 12 tabel domain di MySQL + berkas foto di `storage/app/public/reviews` |
