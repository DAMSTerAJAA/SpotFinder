# SpotFinder — Phase 2: System Requirements

> **Status:** Draft 0.1  
> **Tanggal:** 2 Desember 2026  
> **Prasyarat:** Baseline Phase 1 versi 0.2  
> **Tujuan:** Mengubah konsep produk menjadi kebutuhan sistem yang dapat dirancang, diimplementasikan, dan diuji.

---

## 1. Ringkasan sistem

SpotFinder adalah sistem pencarian tempat nongkrong di sekitar satu kampus. Sistem terdiri dari:

1. **Android application** untuk pengguna umum, dibangun menggunakan Java dan XML Layout.
2. **Admin web dashboard** untuk mengelola tempat dan memoderasi konten.
3. **Backend REST API** menggunakan PHP Laravel.
4. **Database MySQL** sebagai penyimpanan data terpusat.

Android dan dashboard mengakses backend yang sama. Aplikasi Android tidak boleh terhubung langsung ke MySQL.

### 1.1 Tujuan sistem
- Membantu pengguna menemukan tempat sesuai kebutuhan.
- Menyediakan informasi tempat secara terstruktur.
- Memungkinkan pengguna memberikan rating dan review.
- Menyediakan alat bagi admin untuk menjaga kualitas data dan konten.
- Menyimpan seluruh data utama secara terpusat.

### 1.2 Batasan MVP
- Area terbatas di sekitar satu kampus.
- Lokasi ditampilkan sebagai alamat teks.
- Belum ada transaksi, pemesanan, atau pembayaran.
- Belum ada rekomendasi berbasis machine learning.
- Review langsung tampil setelah validasi dasar; admin dapat melakukan moderasi setelah publikasi.
- Admin menggunakan dashboard web terpisah.

---

## 2. Aktor sistem

| Aktor | Deskripsi |
|---|---|
| Guest | Pengguna yang belum login; dapat menjelajahi informasi publik |
| Registered User | Pengguna yang sudah memiliki akun; dapat membuat dan mengelola review serta favorit |
| Admin | Petugas yang mengelola data tempat dan memoderasi review |
| Backend System | Memvalidasi permintaan, menerapkan aturan bisnis, dan mengakses database |

### 2.1 Hak akses tingkat tinggi

| Aktivitas | Guest | Registered User | Admin |
|---|:---:|:---:|:---:|
| Melihat daftar tempat | ✓ | ✓ | ✓ |
| Mencari dan memfilter | ✓ | ✓ | ✓ |
| Melihat detail tempat | ✓ | ✓ | ✓ |
| Membaca review aktif | ✓ | ✓ | ✓ |
| Register dan login | ✓ | ✓ | Login admin |
| Membuat review | — | ✓ | Sesuai kebijakan |
| Mengubah review sendiri | — | ✓ | — |
| Menghapus review sendiri | — | ✓ | — |
| Menambah/mengubah tempat | — | — | ✓ |
| Menonaktifkan tempat | — | — | ✓ |
| Menyembunyikan review | — | — | ✓ |
| Melihat laporan konten | — | — | ✓ |
| Mengelola kategori/fasilitas | — | — | ✓ |

Catatan: apakah admin boleh menulis review sebagai pengguna biasa belum menjadi kebutuhan MVP dan sebaiknya dipisahkan dari akun admin.

---

## 3. Functional Requirements (FR)

Prioritas:
- **Must:** wajib ada untuk MVP.
- **Should:** penting, tetapi dapat menyusul jika waktu terbatas.
- **Could:** peningkatan opsional.

### 3.1 Akun dan autentikasi

| ID | Kebutuhan fungsional | Prioritas |
|---|---|---|
| FR-AUTH-01 | Sistem harus memungkinkan pengguna membuat akun menggunakan data yang diwajibkan. | Must |
| FR-AUTH-02 | Sistem harus memvalidasi format dan keunikan email atau identitas login. | Must |
| FR-AUTH-03 | Sistem harus memungkinkan pengguna login dan logout. | Must |
| FR-AUTH-04 | Sistem harus menyimpan password dalam bentuk hash, bukan teks biasa. | Must |
| FR-AUTH-05 | Sistem harus membedakan role pengguna dan admin. | Must |
| FR-AUTH-06 | Sistem harus menolak akses endpoint admin dari akun non-admin. | Must |
| FR-AUTH-07 | Pengguna dapat melihat dan memperbarui profil dasar. | Should |
| FR-AUTH-08 | Pengguna dapat meminta reset password melalui mekanisme yang ditetapkan. | Could |

### 3.2 Penjelajahan, pencarian, dan filter tempat

| ID | Kebutuhan fungsional | Prioritas |
|---|---|---|
| FR-PLACE-01 | Sistem harus menampilkan daftar tempat berstatus aktif/publik. | Must |
| FR-PLACE-02 | Sistem harus menampilkan informasi ringkas setiap tempat. | Must |
| FR-PLACE-03 | Sistem harus menyediakan pencarian berdasarkan nama tempat atau kata kunci. | Must |
| FR-PLACE-04 | Sistem harus menyediakan filter berdasarkan kategori. | Should |
| FR-PLACE-05 | Sistem harus menyediakan filter kisaran harga. | Must |
| FR-PLACE-06 | Sistem harus menyediakan filter fasilitas inti, seperti WiFi dan stop kontak. | Must |
| FR-PLACE-07 | Sistem harus menampilkan pesan yang sesuai ketika hasil pencarian kosong. | Must |
| FR-PLACE-08 | Sistem harus menyediakan pagination atau mekanisme pemuatan bertahap untuk daftar panjang. | Should |
| FR-PLACE-09 | Sistem dapat menyediakan pengurutan berdasarkan rating atau harga. | Should |

### 3.3 Detail tempat

| ID | Kebutuhan fungsional | Prioritas |
|---|---|---|
| FR-DETAIL-01 | Sistem harus menampilkan nama, kategori, deskripsi, dan alamat tempat. | Must |
| FR-DETAIL-02 | Sistem harus menampilkan kisaran harga. | Must |
| FR-DETAIL-03 | Sistem harus menampilkan fasilitas yang diketahui. | Must |
| FR-DETAIL-04 | Sistem harus menampilkan jam operasional jika data tersedia. | Should |
| FR-DETAIL-05 | Sistem harus menampilkan rating keseluruhan dan jumlah review aktif. | Must |
| FR-DETAIL-06 | Sistem harus menampilkan rating per aspek jika tersedia. | Must |
| FR-DETAIL-07 | Sistem harus menampilkan review aktif dan kelebihan/kekurangan. | Must |
| FR-DETAIL-08 | Sistem harus membedakan informasi yang belum diketahui dari fasilitas yang tidak tersedia. | Must |

### 3.4 Review dan rating

| ID | Kebutuhan fungsional | Prioritas |
|---|---|---|
| FR-REV-01 | Hanya pengguna yang login yang dapat mengirim review. | Must |
| FR-REV-02 | Pengguna dapat memberi rating skala 1–5 pada aspek yang ditentukan. | Must |
| FR-REV-03 | Pengguna dapat menulis komentar review. | Must |
| FR-REV-04 | Pengguna dapat menambahkan poin kelebihan dan kekurangan. | Must |
| FR-REV-05 | Sistem harus memvalidasi kelengkapan dan batas panjang input review. | Must |
| FR-REV-06 | Review yang berhasil divalidasi langsung berstatus aktif dan dapat ditampilkan. | Must |
| FR-REV-07 | Pengguna dapat mengubah atau menghapus review miliknya sendiri. | Should |
| FR-REV-08 | Sistem harus menghitung rating agregat hanya dari review aktif yang valid. | Must |
| FR-REV-09 | Sistem harus menampilkan tanggal review dan identitas publik pengguna yang aman. | Must |
| FR-REV-10 | Pengguna dapat melaporkan review yang dianggap tidak pantas atau tidak relevan. | Should |
| FR-REV-11 | Sistem harus mengecualikan review yang disembunyikan/dihapus dari rating publik. | Must |

### 3.5 Favorit dan profil

| ID | Kebutuhan fungsional | Prioritas |
|---|---|---|
| FR-USER-01 | Pengguna dapat melihat profil dasarnya. | Should |
| FR-USER-02 | Pengguna dapat melihat riwayat review miliknya. | Should |
| FR-USER-03 | Pengguna dapat menyimpan tempat ke daftar favorit. | Should |
| FR-USER-04 | Pengguna dapat menghapus tempat dari favorit. | Should |

### 3.6 Dashboard admin

| ID | Kebutuhan fungsional | Prioritas |
|---|---|---|
| FR-ADMIN-01 | Admin dapat login melalui dashboard web. | Must |
| FR-ADMIN-02 | Admin dapat melihat daftar tempat. | Must |
| FR-ADMIN-03 | Admin dapat menambahkan tempat baru. | Must |
| FR-ADMIN-04 | Admin dapat mengubah informasi tempat. | Must |
| FR-ADMIN-05 | Admin dapat menonaktifkan atau mengarsipkan tempat. | Must |
| FR-ADMIN-06 | Admin dapat mengelola kategori dan daftar fasilitas. | Should |
| FR-ADMIN-07 | Admin dapat melihat daftar review. | Must |
| FR-ADMIN-08 | Admin dapat menyembunyikan review yang melanggar pedoman. | Must |
| FR-ADMIN-09 | Admin dapat melihat laporan konten dari pengguna. | Should |
| FR-ADMIN-10 | Sistem harus mencatat tindakan moderasi, waktu, admin, dan alasan. | Should |
| FR-ADMIN-11 | Admin dapat memulihkan review yang sebelumnya disembunyikan jika keputusan moderasi dibatalkan. | Should |

---

## 4. Non-Functional Requirements (NFR)

| ID | Kategori | Kebutuhan |
|---|---|---|
| NFR-SEC-01 | Security | Password harus di-hash menggunakan mekanisme aman dari framework. |
| NFR-SEC-02 | Security | Semua endpoint yang memerlukan akun harus memeriksa autentikasi. |
| NFR-SEC-03 | Security | Endpoint admin harus memeriksa role/otorisasi di server, bukan hanya menyembunyikan tombol di UI. |
| NFR-SEC-04 | Security | Validasi input dilakukan di backend meskipun Android juga melakukan validasi. |
| NFR-SEC-05 | Security | Kredensial database dan secret tidak boleh disimpan di source code Android atau repository publik. |
| NFR-SEC-06 | Security | Komunikasi produksi harus menggunakan HTTPS. |
| NFR-PERF-01 | Performance | Daftar tempat harus menggunakan pagination agar data besar tidak dimuat sekaligus. |
| NFR-PERF-02 | Performance | Query pencarian dan filter harus menggunakan indeks database yang sesuai setelah skema ditetapkan. |
| NFR-REL-01 | Reliability | Kegagalan jaringan harus ditangani dengan pesan yang jelas dan opsi mencoba kembali. |
| NFR-REL-02 | Reliability | Sistem harus menjaga konsistensi rating ketika review dibuat, diubah, atau disembunyikan. |
| NFR-USE-01 | Usability | Navigasi inti harus mudah dipahami oleh pengguna baru. |
| NFR-USE-02 | Usability | Data kosong, loading, error, dan hasil pencarian kosong harus memiliki tampilan yang jelas. |
| NFR-COMP-01 | Compatibility | Aplikasi Android harus dapat dibangun melalui Android Studio pada Windows dengan versi toolchain yang terdokumentasi. |
| NFR-COMP-02 | Compatibility | Proyek Android harus menggunakan Gradle Wrapper dan path relatif. |
| NFR-MAINT-01 | Maintainability | Kode Android, backend, dan dokumentasi dipisahkan dalam struktur folder yang jelas. |
| NFR-MAINT-02 | Maintainability | Endpoint API dan format respons didokumentasikan. |
| NFR-DATA-01 | Data Integrity | Relasi database menggunakan foreign key dan aturan validasi yang sesuai. |
| NFR-DATA-02 | Data Integrity | Data yang belum diketahui tidak boleh otomatis dianggap tidak tersedia. |

Target angka performa (misalnya waktu respons) sebaiknya ditetapkan setelah lingkungan pengujian dan spesifikasi perangkat/server diketahui, agar tidak membuat target yang tidak realistis.

---

## 5. Business Rules (BR)

| ID | Aturan bisnis |
|---|---|
| BR-01 | Pengunjung tanpa akun boleh melihat daftar, detail tempat, dan review publik. |
| BR-02 | Hanya pengguna terautentikasi yang boleh membuat review. |
| BR-03 | Rating menggunakan skala bilangan 1 sampai 5. |
| BR-04 | Review langsung dipublikasikan setelah lolos validasi dasar server. |
| BR-05 | Admin dapat menyembunyikan review yang melanggar pedoman. |
| BR-06 | Review yang tidak aktif tidak ditampilkan kepada publik dan tidak masuk perhitungan rating. |
| BR-07 | Pengguna hanya boleh mengubah atau menghapus review miliknya sendiri. |
| BR-08 | Admin hanya dapat mengakses fungsi administratif setelah otorisasi role diverifikasi backend. |
| BR-09 | Tempat nonaktif tidak muncul pada pencarian publik, tetapi dapat tetap tersimpan untuk keperluan administrasi. |
| BR-10 | Rating agregat dihitung dari review aktif yang valid. |
| BR-11 | Jika belum ada review, tampilkan status “Belum ada rating”, bukan rating 0. |
| BR-12 | Fasilitas memiliki status setidaknya: tersedia, tidak tersedia, atau belum diketahui. |
| BR-13 | Kisaran harga ditampilkan sebagai estimasi yang disediakan/dikelola admin. |
| BR-14 | Alamat teks merupakan informasi lokasi MVP; peta dan navigasi belum menjadi syarat. |

---

## 6. Use Case

### 6.1 Daftar use case

| ID | Use case | Aktor |
|---|---|---|
| UC-01 | Menjelajahi daftar tempat | Guest, Registered User |
| UC-02 | Mencari tempat | Guest, Registered User |
| UC-03 | Memfilter tempat | Guest, Registered User |
| UC-04 | Melihat detail tempat | Guest, Registered User |
| UC-05 | Register | Guest |
| UC-06 | Login | Guest, Registered User, Admin |
| UC-07 | Membuat review | Registered User |
| UC-08 | Mengubah/menghapus review sendiri | Registered User |
| UC-09 | Menyimpan favorit | Registered User |
| UC-10 | Mengelola tempat | Admin |
| UC-11 | Memoderasi review | Admin |
| UC-12 | Meninjau laporan konten | Admin |

### 6.2 Use case diagram

```mermaid
flowchart LR
    G[Guest]
    U[Registered User]
    A[Admin]

    subgraph S[SpotFinder System]
      UC1([Browse Places])
      UC2([Search and Filter])
      UC3([View Place Detail])
      UC4([Register / Login])
      UC5([Create Review])
      UC6([Manage Own Review])
      UC7([Manage Favorites])
      UC8([Manage Places])
      UC9([Moderate Reviews])
      UC10([Review Reports])
    end

    G --> UC1
    G --> UC2
    G --> UC3
    G --> UC4

    U --> UC1
    U --> UC2
    U --> UC3
    U --> UC5
    U --> UC6
    U --> UC7

    A --> UC4
    A --> UC8
    A --> UC9
    A --> UC10
```

---

## 7. Activity Flow utama

### 7.1 Alur mencari tempat

```mermaid
flowchart TD
    A([Start]) --> B[Open SpotFinder]
    B --> C[Show place list]
    C --> D{Search or filter?}
    D -->|Yes| E[Enter keyword / choose filters]
    E --> F[Send request to API]
    D -->|No| G[Choose a place]
    F --> H{Results found?}
    H -->|Yes| I[Show filtered results]
    H -->|No| J[Show empty state]
    J --> C
    I --> G
    G --> K[Show place detail and reviews]
    K --> L([End])
```

### 7.2 Alur membuat review

```mermaid
flowchart TD
    A([Start]) --> B[Open place detail]
    B --> C{User logged in?}
    C -->|No| D[Ask user to login]
    D --> E[Login / Register]
    E --> F[Return to place detail]
    C -->|Yes| G[Open review form]
    F --> G
    G --> H[Enter ratings and comments]
    H --> I[Submit review]
    I --> J[Backend validates request]
    J --> K{Valid?}
    K -->|No| L[Show validation errors]
    L --> G
    K -->|Yes| M[Save active review]
    M --> N[Update rating aggregate]
    N --> O[Show review publicly]
    O --> P([End])
```

### 7.3 Alur moderasi admin

```mermaid
flowchart TD
    A([Start]) --> B[Admin login to web dashboard]
    B --> C[Open review/report list]
    C --> D[Inspect review]
    D --> E{Violates guidelines?}
    E -->|No| F[Keep review active]
    E -->|Yes| G[Hide review and record reason]
    G --> H[Exclude review from public rating]
    F --> I[Finish]
    H --> I
```

---

## 8. Acceptance Criteria MVP

Kriteria berikut digunakan untuk menentukan apakah fitur dapat dianggap selesai.

### 8.1 Daftar dan pencarian tempat
- Daftar hanya menampilkan tempat aktif.
- Pencarian nama/kata kunci menghasilkan data yang relevan.
- Filter harga dan fasilitas dapat digunakan bersama.
- Ketika tidak ada hasil, aplikasi menampilkan pesan yang sesuai.
- Kegagalan jaringan tidak membuat aplikasi tertutup secara tiba-tiba.

### 8.2 Detail tempat
- Detail menampilkan nama, alamat, kisaran harga, fasilitas, rating, dan jumlah review jika data tersedia.
- Informasi yang belum tersedia ditampilkan sebagai “Belum diketahui” atau tidak ditampilkan dengan jelas, bukan dianggap tidak ada.
- Review tersembunyi tidak muncul pada halaman publik.

### 8.3 Review
- Guest yang mencoba mengirim review diarahkan untuk login.
- Rating di luar skala 1–5 ditolak oleh backend.
- Review valid langsung tampil.
- Review yang disembunyikan admin tidak tampil untuk publik dan tidak dihitung pada rating.
- Pengguna tidak dapat mengubah review milik pengguna lain.

### 8.4 Admin
- Admin dapat login ke dashboard.
- Admin dapat menambah, mengubah, dan menonaktifkan tempat.
- Admin dapat menyembunyikan review dan mencatat alasan.
- Pengguna biasa tidak dapat mengakses endpoint admin meskipun mengirim request secara manual.

### 8.5 Integrasi dan portabilitas
- Android memperoleh data melalui REST API, bukan koneksi langsung ke MySQL.
- Backend menyimpan data pada MySQL.
- Proyek Android dapat dibuka melalui Android Studio pada Windows menggunakan konfigurasi dan versi toolchain yang didokumentasikan.
- Tidak ada secret atau password database di repository.

---

## 9. Gambaran endpoint API awal

> **Superseded (5 Desember 2026):** tabel di bawah adalah draf awal. Kontrak final memakai prefix `/api/v1/` dan didokumentasikan di `docs/API_Contract.md`. Endpoint admin **tidak** diekspos sebagai API JSON; admin memakai web route pada dashboard Blade.

| Method | Endpoint konseptual | Akses | Tujuan |
|---|---|---|---|
| GET | `/api/places` | Public | Daftar, pencarian, filter |
| GET | `/api/places/{id}` | Public | Detail tempat |
| GET | `/api/places/{id}/reviews` | Public | Review aktif |
| POST | `/api/register` | Public | Membuat akun |
| POST | `/api/login` | Public | Login |
| POST | `/api/logout` | Authenticated | Logout |
| POST | `/api/places/{id}/reviews` | User | Membuat review |
| PUT | `/api/reviews/{id}` | Owner | Mengubah review sendiri |
| DELETE | `/api/reviews/{id}` | Owner | Menghapus review sendiri |
| GET | `/api/me` | Authenticated | Profil pengguna |
| GET | `/api/admin/places` | Admin | Daftar tempat untuk admin |
| POST | `/api/admin/places` | Admin | Menambah tempat |
| PUT | `/api/admin/places/{id}` | Admin | Mengubah tempat |
| DELETE/PATCH | `/api/admin/places/{id}` | Admin | Menonaktifkan tempat |
| GET | `/api/admin/reviews` | Admin | Daftar review untuk moderasi |
| PATCH | `/api/admin/reviews/{id}/status` | Admin | Mengubah status review |

### Prinsip respons API
- Gunakan JSON secara konsisten.
- Gunakan HTTP status code yang sesuai.
- Sertakan pesan error yang dapat dipahami.
- Validasi harus dilakukan di backend.
- Jangan mengirim password atau data rahasia dalam respons.
- Terapkan pagination pada daftar.

Contoh bentuk respons konseptual:

```json
{
  "success": true,
  "message": "Places retrieved successfully",
  "data": [],
  "meta": {
    "page": 1,
    "per_page": 10,
    "total": 0
  }
}
```

---

## 10. Kebutuhan data tingkat tinggi

Entitas final (12 tabel, sesuai `AGENTS.md` §7 dan `database/schema.sql`):

| # | Tabel | Fungsi |
|---|---|---|
| 1 | `users` | Akun pengguna dan admin (role, status blokir) |
| 2 | `categories` | Kategori tempat |
| 3 | `places` | Data tempat, harga, alamat, status publikasi |
| 4 | `facilities` | Master fasilitas (WiFi, stop kontak, AC, …) |
| 5 | `place_facilities` | Fasilitas per tempat + status `available`/`unavailable`/`unknown` |
| 6 | `rating_aspects` | Master aspek rating (harga, WiFi, fasilitas, kenyamanan, kebersihan, suasana) |
| 7 | `reviews` | Review pengguna; status `active`/`hidden`, soft delete |
| 8 | `review_ratings` | Skor 1–5 per aspek per review |
| 9 | `review_points` | Poin kelebihan (`pro`) dan kekurangan (`con`) — menggantikan `ReviewPros`/`ReviewCons` |
| 10 | `favorites` | Tempat favorit pengguna |
| 11 | `moderation_logs` | Audit tindakan moderasi admin |
| 12 | `reports` | Laporan pengguna terhadap review |

`PlacePhotos` **tidak** dibuat pada MVP: foto ditunda dan Android memakai placeholder. Relasi, tipe data, constraint, dan index dibahas di `Phase_4_Database_Design.md`.

---

## 11. Kebutuhan UI tingkat tinggi

### Android
1. Splash/loading state.
2. Home/list tempat.
3. Search dan filter.
4. Detail tempat.
5. Daftar review.
6. Form review.
7. Register/login.
8. Profil dan riwayat review.
9. Favorit (jika masuk MVP).

### Admin dashboard web
1. Login admin.
2. Ringkasan dashboard sederhana.
3. Daftar dan form tempat.
4. Pengelolaan kategori/fasilitas.
5. Daftar review.
6. Detail review dan tindakan moderasi.
7. Daftar laporan jika fitur report disetujui.

Desain visual dan navigasi rinci ditetapkan pada Phase 3 — UI/UX Design.

---

## 12. Pertanyaan terbuka — status keputusan final

> Semua pertanyaan di bawah sudah diputuskan oleh `AGENTS.md` §4. Bagian ini dipertahankan sebagai riwayat; nilai "Rekomendasi" lama tidak lagi berlaku bila bertentangan.

Hal-hal berikut perlu diputuskan sebelum implementasi terkait:

1. **Area kampus:** nama kampus dan batas area pencarian. → **Terbuka (blocker B1)**: MVP memakai label generik "Sekitar Kampus".
2. **Akun pengguna:** apakah login memakai email dan password saja? → **Dikunci**: email + password, token Sanctum.
3. **Review per tempat:** apakah satu pengguna boleh memiliki lebih dari satu review untuk tempat yang sama? Rekomendasi: satu review aktif per pengguna per tempat; pengguna mengedit review yang sudah ada.
4. **Edit review:** apakah perubahan review langsung tampil atau perlu penanda “diperbarui”? Rekomendasi: langsung tampil setelah validasi dan catat waktu pembaruan.
5. **Foto:** apakah upload foto masuk MVP? Rekomendasi: tunda untuk mengurangi kompleksitas.
6. **Admin dashboard:** → **Dikunci**: Laravel Blade + Bootstrap 5 dengan session auth.
7. **Pengusulan tempat:** → **Dikunci**: hanya admin yang menambah tempat pada MVP.

---

## 13. Output Phase 2

Phase 2 dapat dianggap selesai setelah:
- FR dan NFR disetujui.
- Aktor dan hak akses disepakati.
- Business rules disetujui.
- Use case dan activity flow ditinjau.
- Acceptance criteria MVP dapat diuji.
- Pertanyaan terbuka yang memengaruhi arsitektur sudah diputuskan atau diberi status.

## 14. Tahap berikutnya

**Phase 3 — UI/UX Design**
- Information architecture.
- User journey.
- Navigasi aplikasi Android.
- Wireframe setiap layar.
- Design system dan komponen XML.
- Wireframe dashboard admin.
- State loading, empty, error, dan success.

---

*Dokumen ini merupakan spesifikasi awal. Jika kebutuhan berubah, perbarui ID requirement dan acceptance criteria agar implementasi serta pengujian tetap dapat ditelusuri.*
