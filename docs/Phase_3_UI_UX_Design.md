# SpotFinder — Phase 3: UI/UX Design

> **Status:** Draft 0.1  
> **Tanggal:** 5 Desember 2026  
> **Prasyarat:** Phase 1 baseline 0.2 dan Phase 2 System Requirements 0.1  
> **Platform:** Android (Java + XML Layout) dan Admin Web Dashboard

## 1. Tujuan desain

UI/UX SpotFinder harus membantu pengguna menjawab tiga pertanyaan:
1. Tempat apa yang tersedia di sekitar kampus?
2. Apakah tempat tersebut sesuai dengan kebutuhan dan anggaran?
3. Apa pengalaman pengunjung lain, termasuk kelebihan dan kekurangannya?

Informasi WiFi, stop kontak, fasilitas, harga, suasana, rating per aspek, dan jumlah review harus mudah ditemukan.

### Prinsip desain
- **Simple:** layar tidak dipenuhi informasi yang tidak penting.
- **Scannable:** harga, rating, fasilitas, dan lokasi ringkas mudah dipindai.
- **Honest:** data belum diketahui tidak disamakan dengan fasilitas tidak tersedia.
- **Consistent:** tombol, warna, jarak, dan komponen seragam.
- **Accessible:** teks terbaca, kontras cukup, kontrol mudah disentuh.
- **Responsive:** dashboard nyaman digunakan pada laptop dan tablet.

## 2. Arah visual

### 2.1 Konsep
Arah visual yang disarankan: **modern, warm, clean, approachable**. Nuansanya dekat dengan coffee shop dan tempat berkumpul, tetapi tetap terlihat seperti aplikasi utilitas.

### 2.2 Palet warna awal

| Token | Nilai | Penggunaan |
|---|---|---|
| Primary | `#245B4A` | Tombol utama, navigasi aktif |
| Primary Dark | `#173F34` | Elemen primer gelap |
| Accent | `#E6A34A` | Aksen dan rating |
| Background | `#F7F7F4` | Latar utama |
| Surface | `#FFFFFF` | Card dan panel |
| Text Primary | `#202522` | Teks utama |
| Text Secondary | `#68716B` | Label dan deskripsi |
| Border | `#E3E7E3` | Garis pembatas |
| Success | `#2E7D5B` | Status berhasil |
| Warning | `#B7791F` | Peringatan |
| Error | `#B84040` | Error/tindakan destruktif |

Palet ini masih usulan dan perlu diuji kontrasnya. Jangan gunakan accent untuk teks kecil jika keterbacaannya rendah.

### 2.3 Tipografi dan spacing
- Android: Roboto/font bawaan sistem.
- Web: system font atau Roboto.
- Judul halaman: 22–24sp Android.
- Judul card: 16–18sp.
- Isi: 14–16sp.
- Metadata: minimal 12sp.
- Radius card: 12–16dp; tombol: 10–12dp.
- Padding card: 12–16dp; jarak section: 20–24dp.
- Target sentuh kontrol: idealnya 48dp.
- Gunakan shadow/elevation secara ringan.

## 3. Information Architecture

### 3.1 Android

```text
SpotFinder Android
├── Home
│   ├── Area label
│   ├── Search bar
│   ├── Quick filters
│   └── Place list
├── Explore / Search
│   ├── Search input
│   ├── Filter sheet
│   ├── Sort option
│   └── Search results
├── Favorites
│   └── Saved places
├── Profile
│   ├── User information
│   ├── My reviews
│   └── Login/Register or Logout
└── Place Detail
    ├── Summary
    ├── Price and address
    ├── Facilities
    ├── Rating breakdown
    ├── Pros and cons
    └── Reviews / Write review
```

Navigasi utama memakai Bottom Navigation empat menu:
1. **Beranda**
2. **Jelajahi**
3. **Favorit**
4. **Profil**

Place Detail dibuka dari Home/Search, bukan tab utama. Guest tetap dapat menjelajahi tempat dan membaca review. Favorit dan aktivitas menulis review memerlukan akun.

### 3.2 Admin Web Dashboard

```text
Admin Dashboard
├── Login
└── Dashboard
    ├── Overview
    ├── Places
    │   ├── Place List
    │   ├── Add Place
    │   └── Edit Place
    ├── Reviews
    │   ├── Review List
    │   └── Review Detail / Moderation
    ├── Categories (Should)
    ├── Facilities (Should)
    └── Reports (Should)
```

## 4. User journey

### 4.1 Guest mencari tempat
1. Membuka aplikasi.
2. Melihat daftar tempat sekitar kampus.
3. Mengetik kata kunci atau membuka Jelajahi.
4. Memilih filter, misalnya WiFi tersedia dan kisaran harga.
5. Membandingkan card.
6. Membuka detail.
7. Membaca fasilitas, rating per aspek, dan review.
8. Memutuskan apakah tempat sesuai.

### 4.2 User menulis review
1. Login.
2. Membuka detail tempat.
3. Menekan “Tulis Review”.
4. Memberi rating per aspek.
5. Mengisi komentar, kelebihan, dan kekurangan.
6. Mengirim review.
7. Melihat konfirmasi review berhasil dipublikasikan.
8. Review langsung muncul setelah validasi server berhasil.

### 4.3 Admin memoderasi
1. Login dashboard web.
2. Membuka menu Reviews.
3. Mencari dan membuka review.
4. Memilih tindakan sembunyikan jika melanggar pedoman.
5. Mengisi alasan moderasi.
6. Mengonfirmasi tindakan.
7. Review tidak lagi muncul untuk publik dan tidak dihitung dalam rating.

## 5. Screen specification — Android

### AND-01 — Splash / Launch
**Tujuan:** identitas aplikasi saat dibuka.
- Logo/wordmark SpotFinder.
- Nama aplikasi.
- Loading indicator hanya jika inisialisasi memang berlangsung.
- Periksa sesi secara singkat lalu arahkan ke Home.
- Login tidak wajib untuk browsing.

### AND-02 — Home
**Elemen:**
- Judul “Cari tempat nongkrong”.
- Label area, misalnya “Sekitar kampus” (nama kampus ditentukan kemudian).
- Search bar.
- Quick filter: WiFi, Harga, Stop Kontak.
- Section daftar tempat.
- Bottom navigation.

Wireframe:

```text
┌────────────────────────────────┐
│ SpotFinder              [Me]   │
│ Cari tempat nongkrong          │
│ [Cari nama tempat...       🔍] │
│ [WiFi] [Murah] [Stop Kontak]   │
│                                │
│ Tempat di sekitar kampus       │
│ ┌────────────────────────────┐ │
│ │ [Foto]  Nama Tempat        │ │
│ │         ★ 4.5 · 24 review  │ │
│ │         Rp15rb–35rb        │ │
│ │         WiFi · AC · Socket│ │
│ └────────────────────────────┘ │
│ ┌────────────────────────────┐ │
│ │ [Foto]  Nama Tempat        │ │
│ │         ★ 4.2 · 18 review  │ │
│ │         Rp10rb–25rb        │ │
│ └────────────────────────────┘ │
│                                │
│ [Home] [Jelajah] [Favorit] [Me]│
└────────────────────────────────┘
```

**Perilaku:**
- Search membuka Explore dengan input aktif.
- Quick filter membuka hasil sesuai filter.
- Card membuka Place Detail.
- Jangan membuat rating atau data contoh palsu di tampilan produksi.

### AND-03 — Explore / Search
**Elemen:** input pencarian, tombol filter, sort (jika diaktifkan), chip filter aktif, hasil pencarian.
**Filter sheet:**
- Kisaran harga.
- WiFi: tersedia/tidak tersedia/belum diketahui.
- Stop kontak: tersedia/tidak tersedia/belum diketahui.
- Fasilitas lain yang didukung data.
- Terapkan dan Reset.

Filter dapat dikombinasikan. Tampilkan chip filter aktif. Jangan tampilkan filter yang belum didukung API/database.

### AND-04 — Place Card
- Foto/placeholder.
- Nama dan kategori.
- Rating dan jumlah review aktif.
- Kisaran harga.
- 2–3 fasilitas penting.
- Area/alamat ringkas.

Aturan:
- Tanpa rating: “Belum ada rating”.
- Harga kosong: “Harga belum tersedia”.
- Tanpa foto: placeholder konsisten.
- Jangan membuat label “populer” tanpa aturan pengurutan yang jelas.

### AND-05 — Place Detail
Urutan informasi:
1. Foto utama atau placeholder.
2. Nama tempat dan kategori.
3. Rating keseluruhan dan jumlah review.
4. Kisaran harga.
5. Alamat teks.
6. Deskripsi.
7. Fasilitas.
8. Jam operasional jika tersedia.
9. Rating per aspek.
10. Ringkasan kelebihan/kekurangan dari review aktif.
11. Review terbaru.
12. Tombol Tulis Review untuk pengguna login.

Wireframe:

```text
┌────────────────────────────────┐
│ [Back]                 [Save]   │
│ ┌────────────────────────────┐ │
│ │       FOTO TEMPAT          │ │
│ └────────────────────────────┘ │
│ Nama Tempat                    │
│ Cafe · Area Kampus             │
│ ★ 4.5 (24 review)              │
│ Rp15.000 – Rp35.000            │
│ Alamat lengkap tempat          │
│                                │
│ Tentang tempat                 │
│ Deskripsi singkat...           │
│                                │
│ Fasilitas                      │
│ [WiFi] [Stop Kontak] [AC]      │
│                                │
│ Penilaian pengunjung           │
│ Harga             4.2 / 5      │
│ WiFi              4.7 / 5      │
│ Fasilitas         4.4 / 5      │
│ Kenyamanan        4.5 / 5      │
│                                │
│ Kelebihan dan kekurangan       │
│ + WiFi stabil                  │
│ - Cukup ramai saat sore        │
│                                │
│ Review                         │
│ [Review card...]               │
│ [          Tulis Review      ] │
└────────────────────────────────┘
```

Rating aspek tanpa data ditampilkan sebagai “Belum cukup penilaian”. Kelebihan/kekurangan berasal dari review aktif. Jangan tampilkan tombol peta/navigasi pada MVP.

### AND-06 — Login
- Email dan password.
- Toggle show/hide password.
- Tombol Login dan link Register.
- Validasi dasar di Android, validasi otoritatif di backend.
- Setelah berhasil, kembali ke halaman sebelumnya jika memungkinkan.

### AND-07 — Register
- Nama tampilan, email, password, konfirmasi password.
- Tombol Buat Akun dan link Login.
- Jangan meminta data pribadi yang tidak diperlukan.

### AND-08 — Review Form
- Nama tempat (read-only).
- Rating 1–5 untuk Harga, WiFi, Fasilitas, Kenyamanan, Kebersihan, Suasana.
- Komentar.
- Kelebihan dan kekurangan.
- Tombol Kirim Review.

Aturan:
- Jelaskan skala 1–5.
- Tampilkan nilai rating yang dipilih.
- Jelaskan field wajib/opsional.
- Cegah double submit.
- Jika gagal, pertahankan input.
- Jika sukses, tampilkan “Review berhasil dipublikasikan”.

### AND-11 — Favorites
- User login: daftar tempat tersimpan dan aksi hapus.
- Guest: penjelasan bahwa favorit memerlukan akun serta tombol Login/Register.

### AND-09 — Profile

### AND-10 — Review Saya (My Reviews)
**Tujuan:** daftar review milik pengguna, dengan aksi ubah dan hapus.
- Hanya untuk pengguna login.
- Setiap item menampilkan nama tempat, tanggal, rating ringkas, dan tombol Ubah/Hapus.
- Hapus memerlukan konfirmasi karena memengaruhi rating publik.

### AND-12 — Edit Review
**Tujuan:** mengubah review yang sudah ada.
- Form sama dengan AND-08, terisi data lama.
- Judul "Ubah review" dan tombol "Simpan perubahan".
- Perubahan langsung tampil setelah validasi server berhasil.
- Nama tampilan dan email.
- Menu Review Saya.
- Edit profil (Should).
- Logout.
- Guest melihat ajakan Login/Register, bukan profil palsu.

## 6. Screen specification — Admin Dashboard

### WEB-01 — Layout umum
- Sidebar navigasi.
- Top bar dengan nama halaman dan akun admin.
- Konten utama.
- Breadcrumb jika diperlukan.
- Tabel dengan pencarian/filter.

### WEB-02 — Admin Login
- Email/username sesuai keputusan autentikasi.
- Password.
- Tombol Login.
- Pesan error.

### WEB-03 — Dashboard Overview
- Jumlah tempat aktif.
- Jumlah review aktif.
- Jumlah review tersembunyi.
- Shortcut Tambah Tempat dan Kelola Review.
- Jangan tampilkan metrik yang belum tersedia di backend.

### WEB-04 — Places Management
Tabel: nama, kategori, alamat ringkas, kisaran harga, status, aksi.
Form tambah/edit:
- Nama, kategori, deskripsi, alamat.
- Harga minimum dan maksimum.
- Jam operasional (opsional).
- Fasilitas dan statusnya.
- Status publikasi.

Validasi nama dan alamat wajib; harga minimum tidak boleh melebihi maksimum. Konfirmasi sebelum menonaktifkan tempat.

### WEB-05 — Review Moderation
Tabel: tempat, reviewer, rating, tanggal, status, aksi.
Detail: konten lengkap, rating per aspek, kelebihan/kekurangan, status, alasan moderasi, tombol tindakan.
Karena review langsung tampil, admin perlu filter aktif/tersembunyi dan pencarian.

### Rekomendasi teknologi dashboard
**Usulan:** Laravel Blade + Bootstrap 5 atau komponen setara. Ini terintegrasi dengan Laravel, cukup untuk CRUD/tabel, dan mengurangi kompleksitas deployment. Keputusan perlu dikonfirmasi sebelum implementasi.

## 7. Design system dan komponen

### 7.1 Android (Java + XML)
Komponen yang disarankan:
- `MaterialToolbar` — app bar.
- `BottomNavigationView` — navigasi utama.
- `TextInputLayout` + `TextInputEditText` — form.
- `MaterialButton` — tombol.
- `MaterialCardView` — card tempat/review.
- `Chip` / `ChipGroup` — filter dan fasilitas.
- `RecyclerView` — daftar.
- `ProgressBar` — loading.
- `Snackbar` — feedback singkat.
- `AlertDialog` — konfirmasi.
- `ConstraintLayout` atau `LinearLayout` — layout layar.

Gunakan Material Components for Android yang kompatibel dengan toolchain yang nanti dipilih. Jangan mengunci versi dependency sebelum versi Android Gradle Plugin, Gradle, dan JDK ditetapkan.

### 7.2 Web dashboard
- Sidebar dan top navigation.
- Summary cards.
- Data table dan pagination.
- Search dan filter.
- Form dengan label dan pesan validasi.
- Status badge.
- Modal konfirmasi.
- Alert success/error.

### 7.3 Konsistensi
- Tombol utama memakai satu gaya.
- Tombol destruktif dibedakan dan memerlukan konfirmasi.
- Status tidak hanya dibedakan dengan warna; sertakan teks.
- Ikon bermakna memiliki label/aksesibilitas.

## 8. UI States

Setiap layar yang mengambil data dari API harus menangani:

| State | Perilaku |
|---|---|
| Loading | Progress indicator/skeleton sederhana |
| Success | Data ditampilkan |
| Empty | Penjelasan dan tindakan berikutnya |
| Error | Pesan jelas dan tombol Coba Lagi |
| Offline | Pesan koneksi dan retry |
| Unauthorized | Login atau sesi berakhir |
| Forbidden | Pesan tidak memiliki akses |
| Validation error | Pesan dekat field terkait |
| Submitting | Tombol nonaktif sementara dan indikator proses |

Contoh empty state:
- “Belum ada tempat yang cocok dengan filter ini.”
- “Belum ada review untuk tempat ini.”
- “Kamu belum menyimpan tempat favorit.”

## 9. Aksesibilitas dan usability
- Pastikan kontras teks/latar memadai.
- Jangan mengandalkan warna saja untuk status.
- Sediakan content description untuk gambar/ikon bermakna.
- Gunakan target sentuh ideal 48dp.
- Dukung ukuran font sistem tanpa memotong informasi.
- Label form harus tetap terlihat, jangan hanya placeholder.
- Pesan error harus menjelaskan cara memperbaiki input.
- Hindari istilah teknis pada pesan untuk pengguna umum.

## 10. Daftar layar dan prioritas

| ID | Platform | Layar | Prioritas |
|---|---|---|---|
| AND-01 | Android | Splash/Launch | Must |
| AND-02 | Android | Home | Must |
| AND-03 | Android | Explore/Search | Must |
| AND-04 | Android | Filter (bottom sheet di Home/Explore) | Must |
| AND-05 | Android | Place Detail | Must |
| AND-06 | Android | Login | Must |
| AND-07 | Android | Register | Must |
| AND-08 | Android | Review Form | Must |
| AND-09 | Android | Profile | Must |
| AND-10 | Android | Review Saya | Must |
| AND-11 | Android | Favorites | Must |
| WEB-01 | Web | Admin Login | Must |
| WEB-02 | Web | Admin Overview | Should |
| WEB-03 | Web | Places List | Must |
| WEB-04 | Web | Add/Edit Place | Must |
| WEB-05 | Web | Reviews List | Must |
| WEB-06 | Web | Review Moderation Detail | Must |
| WEB-07 | Web | Category/Facility Management | Should |
| WEB-08 | Web | Reports | Should |

## 11. Pemetaan requirement ke layar

| Requirement Phase 2 | Layar |
|---|---|
| FR-PLACE-01 sampai FR-PLACE-09 | Home, Explore, Filter |
| FR-DETAIL-01 sampai FR-DETAIL-08 | Place Detail |
| FR-AUTH-01 sampai FR-AUTH-08 | Login, Register, Profile |
| FR-REV-01 sampai FR-REV-11 | Review Form, Place Detail, My Reviews |
| FR-USER-01 sampai FR-USER-04 | Profile, Favorites |
| FR-ADMIN-01 sampai FR-ADMIN-11 | Admin Dashboard, Places, Reviews |

## 12. Keputusan desain final

| # | Pertanyaan | Keputusan |
|---|---|---|
| 1 | Nama kampus/area | **Terbuka (B1)**. Label memakai string `Sekitar Kampus` agar mudah diganti; tidak menghambat implementasi. |
| 2 | Urutan Home | Rating tertinggi → jumlah review → nama A–Z; tempat tanpa rating selalu di belakang (AGENTS.md §4). |
| 3 | Foto tempat | Ditunda. Selalu tampilkan placeholder konsisten; tidak ada upload foto. |
| 4 | Dashboard | Laravel Blade + Bootstrap 5. |
| 5 | Profil/favorit/riwayat review | Masuk MVP (Must) sesuai `AGENTS.md` §9 karena termasuk 12 layar wajib. |
| 6 | Aspek wajib? | **Tidak**. Pengguna memilih aspek mana yang dinilai, minimal satu. Aspek yang tidak dinilai tidak dikirim (bukan 0) dan tampil "Belum cukup penilaian". |
| 7 | Layar filter terpisah | Tidak. Filter berupa bottom sheet/dialog di Home/Explore (AND-04 bukan layar mandiri). |

## 13. Output Phase 3

Phase 3 dianggap selesai setelah:
- Information Architecture disetujui.
- Navigasi Android disetujui.
- Daftar layar MVP disetujui.
- Wireframe Android dan dashboard ditinjau.
- Komponen dan design system disepakati.
- State loading/empty/error/success ditentukan.
- Keputusan dashboard frontend dan kebutuhan foto dicatat.

## 14. Tahap berikutnya

**Phase 4 — Database Design**
- ERD final.
- Definisi tabel dan kolom.
- Primary key dan foreign key.
- Constraint dan index.
- Aturan status tempat dan review.
- Strategi agregasi rating.
- SQL schema dan sample seed data.
- Pemetaan model Laravel ke kebutuhan API.

---

*Dokumen ini adalah spesifikasi desain awal, bukan aset Figma atau layout XML final. Wireframe dapat diterjemahkan ke Figma dan Android XML setelah disetujui.*
