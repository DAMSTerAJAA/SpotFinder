# SpotFinder — Phase 1: Brainstorming & Product Concept

> **Status:** Revised baseline 0.2  
> **Tanggal:** 2 Desember 2026 (revisi keputusan lanjutan)  
> **Tahap:** Phase 1 — Brainstorming & Concept  
> **Tujuan dokumen:** Menjadi dasar keputusan produk sebelum menyusun system requirements, desain UI/UX, database, backend, dan aplikasi Android.

> **Keputusan area (5 Desember 2026):** kampus ditetapkan **President University**; seluruh seed data memakai area `President University` dan Android menampilkan label `Area President University`. Blocker B1 ditutup.
>
> **Catatan rekonsiliasi (5 Desember 2026):** dokumen ini adalah baseline konsep. Bila ada pernyataan yang bertentangan dengan `AGENTS.md` §4 (Keputusan final), `AGENTS.md` yang berlaku. Rumus rating final ada di `docs/Phase_4_Database_Design.md` §9 dan `docs/ADR/ADR-004-rating-aggregation.md`.


---

## 1. Ringkasan proyek

**SpotFinder** adalah aplikasi Android untuk membantu pengguna menemukan dan membandingkan tempat nongkrong di area lokal tertentu, misalnya di sekitar kampus atau dalam satu kota.

Aplikasi berfokus pada informasi yang sering dibutuhkan sebelum seseorang memilih tempat: kisaran harga, WiFi, stop kontak, fasilitas, suasana, kenyamanan, dan pengalaman pengunjung lain. Pengguna dapat membaca ulasan serta memberikan rating dan review. Admin mengelola data tempat dan memoderasi kontribusi pengguna.

**Tagline kerja:** *Find your spot. Know before you go.*

Nama, tagline, dan cakupan geografis masih dapat disesuaikan.

## 2. Latar belakang masalah

Informasi tentang tempat nongkrong sering tersebar di berbagai sumber. Pengguna mungkin perlu membuka beberapa aplikasi, membaca ulasan panjang, mencari foto, atau bertanya langsung untuk mengetahui apakah suatu tempat sesuai dengan kebutuhannya.

Contoh kebutuhan:
- Mahasiswa mencari tempat mengerjakan tugas dengan WiFi stabil dan stop kontak.
- Sekelompok teman mencari tempat berkumpul dengan harga terjangkau.
- Freelancer mencari tempat yang nyaman untuk bekerja beberapa jam.
- Pengunjung ingin mengetahui suasana, fasilitas, dan kisaran biaya sebelum datang.

Informasi seperti “bagus” atau “recommended” belum tentu cukup. Sebuah tempat bisa memiliki suasana bagus tetapi WiFi buruk, atau harga terjangkau tetapi kurang nyaman untuk bekerja.

### Rumusan masalah awal

1. Bagaimana membantu pengguna menemukan tempat nongkrong sesuai kebutuhan dan anggaran?
2. Bagaimana menyajikan informasi tempat secara terstruktur agar mudah dibandingkan?
3. Bagaimana mengumpulkan pengalaman pengunjung melalui rating dan review yang relevan?
4. Bagaimana menjaga agar data tempat dan ulasan tetap tertata serta dapat dimoderasi?

## 3. Solusi yang ditawarkan

SpotFinder mengumpulkan informasi tempat nongkrong dalam satu aplikasi dengan:
- Pencarian tempat berdasarkan nama atau kata kunci.
- Filter berdasarkan kisaran harga, fasilitas, dan kebutuhan pengguna.
- Halaman detail yang memuat informasi tempat.
- Rating keseluruhan dan rating per aspek.
- Review berupa pengalaman, kelebihan, dan kekurangan.
- Fitur akun pengguna.
- Panel atau fungsi admin untuk mengelola tempat dan memoderasi konten.

SpotFinder membantu pengguna **membuat keputusan yang lebih terinformasi**. Aplikasi tidak menjamin bahwa setiap informasi selalu benar atau kondisi tempat tidak berubah; karena itu perlu tanggal pembaruan, moderasi, dan mekanisme pelaporan.

## 4. Sasaran pengguna

### 4.1 Pengguna utama
- Mahasiswa dan pelajar.
- Freelancer atau pekerja jarak jauh.
- Komunitas atau kelompok teman.
- Pengunjung umum yang ingin mencari tempat berkumpul.

### 4.2 Kebutuhan pengguna

| Pengguna | Kebutuhan utama | Informasi yang penting |
|---|---|---|
| Mahasiswa | Belajar atau mengerjakan tugas | WiFi, stop kontak, suasana tenang, harga |
| Freelancer | Bekerja beberapa jam | WiFi, kenyamanan, meja, jam operasional |
| Kelompok teman | Berkumpul | Harga, kapasitas, suasana, lokasi |
| Pengunjung umum | Menemukan tempat baru | Foto, alamat, fasilitas, rating |

## 5. Nilai utama dan pembeda

Nilai utama SpotFinder adalah **informasi yang lebih spesifik daripada rating bintang umum**.

Contoh:
- Tempat A memiliki rating keseluruhan tinggi, tetapi WiFi sering dikeluhkan.
- Tempat B memiliki rating keseluruhan sedikit lebih rendah, tetapi lebih cocok untuk belajar karena suasananya tenang dan stop kontak tersedia.

Pengguna dapat mempertimbangkan aspek yang paling penting bagi kebutuhannya, bukan hanya mengurutkan tempat berdasarkan satu angka.

### Prinsip produk
1. **Useful:** setiap informasi harus membantu pengguna memilih tempat.
2. **Transparent:** rating dan review ditampilkan dengan konteks jumlah ulasan.
3. **Structured:** informasi fasilitas dan harga memakai format yang konsisten.
4. **Trustworthy:** pengguna dapat melaporkan informasi atau konten yang bermasalah.
5. **Manageable:** admin dapat mengelola data dan moderasi tanpa mengubah database secara manual.

## 6. Cakupan geografis

Keputusan final untuk MVP: **area sekitar kampus**. Nama kampus dan radius/area operasional persis masih perlu ditetapkan.

Kota atau area peluncuran pertama belum ditetapkan. Keputusan ini perlu dibuat sebelum pengumpulan data tempat dan pengujian lapangan.

### Alasan memulai secara lokal
- Data awal lebih mudah dikumpulkan dan diverifikasi.
- Pengujian dapat dilakukan langsung oleh tim.
- Cakupan lebih realistis untuk proyek akademik.
- Tim dapat mengevaluasi kualitas informasi sebelum memperluas wilayah.

### Batasan awal
- Prioritaskan area sekitar satu kampus sebagai wilayah awal.
- Jangan mengklaim cakupan seluruh Indonesia.
- Pastikan tempat contoh memiliki informasi yang cukup untuk demonstrasi.
- Lokasi dan koordinat dapat menjadi kebutuhan sistem berikutnya; integrasi peta belum wajib pada MVP.

## 7. Peran dan hak akses

| Peran | Hak akses utama |
|---|---|
| Pengunjung (belum login) | Melihat daftar, mencari, memfilter, dan membaca detail/review |
| Pengguna terdaftar | Semua hak pengunjung, serta membuat review, memberi rating, menyimpan favorit, dan melaporkan konten |
| Admin | Mengelola data tempat, kategori, fasilitas, serta memoderasi review dan laporan |

### Prinsip moderasi
- Review harus terkait dengan tempat yang tersedia.
- Pengguna harus login untuk membuat review.
- Review langsung tampil setelah berhasil dikirim dan lolos validasi dasar aplikasi.
- Admin dapat menyembunyikan atau menghapus konten yang melanggar pedoman setelah publikasi.
- Tindakan moderasi sebaiknya memiliki alasan dan catatan status.
- Review yang disembunyikan/dihapus tidak ikut dihitung dalam rating publik.
- Admin tidak boleh mengubah rating pengguna secara diam-diam.

## 8. Fitur dan prioritas produk

### 8.1 MVP — fitur inti versi pertama

| Fitur | Deskripsi | Prioritas |
|---|---|---|
| Daftar tempat | Menampilkan tempat yang tersedia | Must |
| Pencarian | Mencari berdasarkan nama/kata kunci | Must |
| Filter | Filter harga dan fasilitas inti | Must |
| Detail tempat | Profil, alamat, kisaran harga, fasilitas, jam operasional | Must |
| Rating dan review | Pengguna terdaftar memberi penilaian dan ulasan | Must |
| Rating per aspek | Harga, WiFi, fasilitas, kenyamanan, kebersihan, suasana | Must |
| Kelebihan dan kekurangan | Poin positif dan negatif dari pengalaman pengguna | Must |
| Register dan login | Akun pengguna | Must |
| Profil dan riwayat review | Melihat identitas dasar dan kontribusi sendiri | Should |
| Admin kelola tempat | Tambah, ubah, arsipkan/nonaktifkan tempat | Must |
| Moderasi review | Tinjau, sembunyikan, atau pulihkan review | Must |

### 8.2 Fitur lanjutan (di luar MVP)
- Peta interaktif dan petunjuk arah.
- Rekomendasi personal.
- Upload foto oleh pengguna.
- Verifikasi tempat oleh pengelola.
- Dashboard analitik admin.
- Notifikasi.
- Perbandingan beberapa tempat.
- Pelaporan perubahan harga atau fasilitas.

Fitur lanjutan hanya ditambahkan jika waktu, kebutuhan mata kuliah, dan kemampuan tim memungkinkan.

## 9. Rancangan informasi tempat

Setiap tempat idealnya memiliki informasi berikut:

| Kelompok | Data |
|---|---|
| Identitas | Nama, kategori, deskripsi |
| Lokasi | Alamat, area/kota, koordinat (jika tersedia) |
| Biaya | Kisaran harga atau estimasi pengeluaran |
| Operasional | Hari dan jam buka |
| Fasilitas | WiFi, stop kontak, AC, toilet, area indoor/outdoor, parkir, dan lainnya |
| Kesesuaian | Cocok untuk belajar, bekerja, berkumpul, atau bersantai |
| Media | Foto tempat |
| Reputasi | Rating agregat, jumlah review, daftar review |
| Status data | Status publikasi dan waktu pembaruan |

### Catatan kualitas data
- Kisaran harga harus diberi label sebagai estimasi, bukan harga pasti untuk semua menu.
- Informasi WiFi sebaiknya mencatat ketersediaan dan pengalaman kestabilan secara terpisah.
- Fasilitas perlu membedakan “tersedia” dari “telah dikonfirmasi”.
- Jam operasional dapat berubah; tampilkan sumber atau waktu pembaruan jika memungkinkan.
- Jangan menampilkan data kosong sebagai seolah-olah fasilitas tidak tersedia. Bedakan “tidak tersedia” dan “belum diketahui”.

## 10. Konsep rating dan review

### 10.1 Aspek rating awal
Skala 1–5 untuk:
1. Harga dan value for money.
2. WiFi.
3. Fasilitas.
4. Kenyamanan.
5. Kebersihan.
6. Suasana.

Pelayanan dapat dipertimbangkan sebagai aspek tambahan jika relevan dengan evaluasi tempat.

### 10.2 Aturan awal
- Satu review berisi rating per aspek dan komentar.
- Kelebihan dan kekurangan dapat ditulis sebagai poin singkat.
- Pengguna harus login untuk membuat review.
- Review menampilkan tanggal dibuat atau diperbarui.
- Jumlah review ditampilkan bersama rating agregat.
- Review yang disembunyikan atau dihapus oleh admin tidak ikut dihitung dalam rating publik.

### 10.3 Perhitungan rating
Untuk versi awal, rating per aspek dihitung dari rata-rata rating valid pada review **aktif**. Review tidak memerlukan persetujuan admin sebelum tampil (keputusan final: publikasi langsung setelah validasi server); review hanya keluar dari perhitungan bila admin menyembunyikan atau menghapusnya. Rating keseluruhan dihitung dari rata-rata nilai aspek yang tersedia pada review aktif — lihat rincian rumus di `Phase_4_Database_Design.md` §9.

Rumus konseptual:

`Rating aspek = jumlah nilai aspek yang valid / jumlah penilaian valid pada aspek tersebut`

`Rating keseluruhan = rata-rata dari (rata-rata aspek tiap review)`

Sistem harus menangani aspek yang belum memiliki penilaian; jangan membaginya dengan nol atau menganggap data kosong bernilai nol. Tampilkan jumlah ulasan agar pengguna memahami konteks skor.

Bobot aspek khusus atau algoritma rekomendasi belum ditetapkan dan tidak diperlukan untuk MVP.

### 10.4 Pedoman review
Review harus berdasarkan pengalaman atau informasi yang relevan, tidak mengandung spam, ujaran kebencian, data pribadi, atau promosi yang tidak relevan. Admin memoderasi berdasarkan pedoman yang transparan.

## 11. Alur pengguna utama

### Alur A — mencari tempat
1. Pengguna membuka aplikasi.
2. Aplikasi menampilkan daftar tempat.
3. Pengguna memasukkan kata kunci atau memilih filter.
4. Aplikasi menampilkan hasil yang sesuai.
5. Pengguna membuka detail tempat.
6. Pengguna membaca fasilitas, kisaran harga, rating, dan review.
7. Pengguna memutuskan apakah tempat tersebut sesuai.

### Alur B — memberikan review
1. Pengguna login.
2. Pengguna membuka detail tempat.
3. Pengguna memilih untuk menulis review.
4. Pengguna memberi rating per aspek.
5. Pengguna menulis komentar, kelebihan, dan kekurangan.
6. Pengguna mengirim review.
7. Review langsung dipublikasikan setelah validasi dasar berhasil.
8. Review yang tampil dan berstatus aktif masuk perhitungan rating. Jika kemudian disembunyikan admin, review tidak lagi dihitung.

### Alur C — moderasi admin
1. Admin login melalui dashboard web terpisah.
2. Admin membuka daftar review, laporan, atau data tempat melalui dashboard web.
3. Admin membaca konten dan konteksnya.
4. Admin menyetujui, menyembunyikan, atau menolak konten dengan alasan.
5. Status konten diperbarui dan perubahan tercatat.

## 12. Teknologi yang telah dipilih

| Bagian | Pilihan |
|---|---|
| Platform | Android |
| Bahasa Android | Java |
| Layout | XML Layout |
| IDE target | Android Studio |
| Backend | PHP Laravel |
| Database | MySQL |
| Komunikasi | REST API berbasis JSON |
| HTTP client Android | Retrofit (pilihan awal, dikonfirmasi pada tahap teknis) |
| Version control | Git |
| Repository | GitHub (disarankan) |

### Arsitektur tingkat tinggi

`Android App (Java + XML) → REST API (Laravel) → MySQL

Admin Dashboard (Web) → REST API/Laravel → MySQL`

Android tidak terhubung langsung ke MySQL. Kredensial database hanya disimpan di sisi server. Laravel menangani autentikasi, validasi, aturan bisnis, otorisasi, dan akses database.

### Pemisahan proyek
- `android-app/`: source Android yang dibuka melalui Android Studio.
- `backend/`: aplikasi Laravel.
- `database/`: dokumentasi skema, data contoh, dan/atau ekspor SQL.
- `docs/`: seluruh dokumentasi proyek.
- `design/`: wireframe dan aset desain.

Versi Android Gradle Plugin, Gradle, JDK, Android SDK, Laravel, PHP, dan MySQL akan ditentukan dan dicatat pada tahap perancangan teknis. Jangan mengunci versi secara acak sebelum memeriksa kompatibilitas.

## 13. Batasan dan hal yang belum termasuk

Untuk menjaga proyek tetap terukur, MVP tidak wajib mencakup:
- Pemesanan meja atau transaksi.
- Pembayaran digital.
- Chat langsung dengan pemilik tempat.
- Pelacakan lokasi real-time.
- Sistem rekomendasi berbasis machine learning.
- Integrasi otomatis dengan semua platform peta atau ulasan.
- Dashboard web admin penuh tidak termasuk aplikasi Android; dashboard web terpisah tetap menjadi bagian dari sistem MVP dengan fungsi pengelolaan tempat dan moderasi review.

## 14. Risiko awal dan mitigasi

| Risiko | Dampak | Mitigasi awal |
|---|---|---|
| Data tempat tidak akurat | Pengguna kehilangan kepercayaan | Admin memverifikasi data awal dan menyediakan waktu pembaruan |
| Review palsu atau spam | Rating tidak representatif | Login, moderasi, pelaporan, dan aturan review |
| Review masih sedikit | Rating kurang bermakna | Tampilkan jumlah review dan status belum cukup data |
| Cakupan terlalu luas | Data dan pengujian sulit | Mulai dari satu area lokal |
| Fitur terlalu banyak | MVP tidak selesai | Terapkan prioritas Must/Should/Could |
| Backend dan Android tidak sinkron | Integrasi gagal | Tetapkan kontrak API dan format JSON |
| Perpindahan Linux ke Windows | Build atau konfigurasi bermasalah | Gunakan Gradle Wrapper, Git, relative path, dan dokumentasi environment |

## 15. Indikator keberhasilan awal

Indikator berikut merupakan target evaluasi proyek, bukan klaim hasil yang sudah dicapai.

- Pengguna dapat menemukan tempat melalui pencarian.
- Filter harga dan fasilitas menghasilkan daftar yang sesuai.
- Halaman detail menampilkan informasi penting dengan jelas.
- Pengguna terdaftar dapat mengirim rating dan review.
- Rating agregat berubah sesuai review valid.
- Admin dapat mengelola tempat dan memoderasi review.
- Data tetap tersimpan di MySQL dan dapat diakses melalui REST API.
- Proyek Android dapat dibuka dan di-build pada lingkungan Windows yang memenuhi versi dependensi.
- Pengujian dengan calon pengguna menunjukkan bahwa informasi yang disediakan membantu proses memilih tempat.

## 16. Keputusan yang sudah disepakati

| Topik | Keputusan |
|---|---|
| Nama proyek | SpotFinder |
| Jenis proyek | Aplikasi mobile pencari tempat nongkrong |
| Cakupan | Lokal — sekitar satu kampus |
| Backend | PHP Laravel |
| Android | Java + XML Layout |
| Database | MySQL |
| Kontribusi | Pengguna login dapat memberikan review yang langsung tampil setelah validasi dasar |
| Administrasi | Dashboard web terpisah untuk admin mengelola data tempat dan memoderasi review |

## 17. Pertanyaan terbuka untuk diselesaikan

Pertanyaan ini tidak menghalangi penyusunan konsep, tetapi harus dijawab sebelum tahap terkait dimulai.

1. Nama kampus dan batas area operasional yang tepat masih perlu ditetapkan.
2. Apakah pengunjung tanpa akun boleh melihat seluruh detail dan review? Rekomendasi: ya.
3. Pengguna dapat mengusulkan tempat baru atau hanya admin yang menambahkan? Rekomendasi: admin mengelola data pada MVP.
4. Detail teknologi frontend dashboard web akan ditetapkan pada tahap teknis.
5. Format alamat teks dan struktur wilayah (jalan, kelurahan, kecamatan, kota) perlu ditetapkan pada desain database.

## 18. Output Phase 1

Phase 1 dianggap selesai ketika tim menyetujui:
- Nama dan tujuan produk.
- Rumusan masalah.
- Target pengguna.
- Cakupan geografis awal.
- Peran dan hak akses tingkat tinggi.
- Daftar fitur MVP dan fitur lanjutan.
- Konsep rating dan review.
- Teknologi utama.
- Batasan dan pertanyaan terbuka yang perlu diputuskan.

## 19. Tahap berikutnya

**Phase 2 — System Requirements** akan menerjemahkan konsep ini menjadi spesifikasi yang dapat diuji, meliputi:
- Functional Requirements (FR).
- Non-Functional Requirements (NFR).
- Use Case dan aktor.
- User flow yang lebih rinci.
- Aturan bisnis.
- Acceptance criteria untuk setiap fitur MVP.

---

*Dokumen ini adalah baseline konseptual. Perubahan keputusan pada fase berikutnya harus dicatat agar implementasi Android, backend Laravel, database MySQL, dan dokumentasi tetap konsisten.*


## 20. Keputusan lanjutan Phase 1 (disepakati)

| Topik | Keputusan |
|---|---|
| Area peluncuran | Sekitar satu kampus |
| Publikasi review | Langsung tampil setelah validasi dasar |
| Moderasi | Admin dapat menyembunyikan/menghapus review setelah publikasi |
| Platform admin | Dashboard web terpisah |
| Lokasi pada MVP | Alamat teks; integrasi peta ditunda |
| Backend bersama | Android dan dashboard memakai Laravel/MySQL yang sama |

### Implikasi keputusan

- API harus membedakan akses pengguna dan admin melalui autentikasi serta otorisasi berbasis peran.
- Endpoint publik hanya mengembalikan review yang berstatus aktif.
- Pengiriman review harus divalidasi di server sebelum disimpan dan ditampilkan.
- Dashboard admin memerlukan fungsi untuk mencari, melihat, menyembunyikan, dan memulihkan atau menghapus review sesuai kebijakan.
- Alamat tempat perlu disimpan sebagai data terstruktur secukupnya agar dapat dicari dan difilter, walaupun peta belum digunakan.
- Karena review langsung tampil, mekanisme pelaporan dan moderasi pascapublikasi menjadi penting.

