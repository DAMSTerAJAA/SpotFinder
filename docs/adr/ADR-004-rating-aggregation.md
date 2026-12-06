# ADR-004 — Cache agregat rating pada tabel `places`

**Tanggal:** 5 Desember 2026
**Status:** Diterima

## Konteks

Home harus mengurutkan berdasarkan rating keseluruhan, lalu jumlah review, lalu nama — yaitu agregat lintas dua tabel (`reviews`, `review_ratings`). Menghitung agregat secara korelatif pada setiap query daftar membuat SQL kompleks dan sorting/pagination mahal.

## Keputusan

- Sumber kebenaran tetap `reviews` + `review_ratings`.
- `places.rating_average`, `places.reviews_count`, `places.rating_updated_at` adalah **cache** yang selalu ditulis ulang oleh `RatingService::refreshPlace()` di dalam transaksi yang sama dengan perubahan review.
- Command `php artisan spotfinder:recalculate-ratings` memperbaiki cache bila ada data yang diubah di luar aplikasi.

## Konsekuensi

- Query daftar menjadi sederhana dan cepat: `ORDER BY rating_average IS NULL, rating_average DESC, reviews_count DESC, name`.
- Konsistensi bergantung pada setiap jalur tulis memanggil `refreshPlace()`. Jalur yang ada: create, update, delete, moderasi (hide/restore/delete), dan seeder.
- Test `RatingCalculationTest` memverifikasi nilai cache setelah setiap operasi, termasuk hide/restore/delete.
- Risiko drift dimitigasi oleh command perbaikan dan oleh fakta cache tidak pernah dibaca untuk perhitungan, hanya untuk sorting/tampilan daftar.
