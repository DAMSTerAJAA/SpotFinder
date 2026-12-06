# SpotFinder — API Contract v1

> **Status:** Final 1.0 — disepakati 5 Desember 2026
> **Base URL (lokal):** `http://127.0.0.1:8000/api/v1` (emulator Android: `http://10.0.2.2:8000/api/v1`)
> **Format:** JSON, `Content-Type: application/json`, `Accept: application/json`
> **Autentikasi:** Laravel Sanctum, header `Authorization: Bearer <token>`

Dokumen ini adalah kontrak yang mengikat implementasi `backend/` dan `android-app/`. Perubahan breaking harus lewat ADR.

---

## 1. Amplop respons

Semua respons memakai bentuk seragam.

**Sukses**

```json
{
  "success": true,
  "message": "Daftar tempat berhasil diambil.",
  "data": [],
  "meta": { "page": 1, "per_page": 10, "total": 12, "last_page": 2 }
}
```

`meta` hanya ada pada endpoint berhalaman.

**Gagal**

```json
{
  "success": false,
  "message": "Data yang dikirim tidak valid.",
  "errors": { "ratings.wifi": ["The ratings.wifi field must be between 1 and 5."] }
}
```

`errors` berupa objek (bisa kosong).

### 1.1 Kode status

| Status | Arti |
|---|---|
| 200 | OK |
| 201 | Resource dibuat |
| 401 | Token tidak ada / tidak valid / password salah saat login |
| 403 | Terautentikasi tetapi tidak berhak / akun diblokir |
| 404 | Resource tidak ditemukan atau tempat nonaktif |
| 422 | Validasi gagal (termasuk review duplikat) |
| 429 | Rate limit login |
| 500 | Kesalahan server (pesan generik, tanpa stack trace) |

---

## 2. Autentikasi

### POST `/auth/register`

Publik.

```json
{
  "name": "Rani",
  "email": "rani@example.test",
  "password": "password123",
  "password_confirmation": "password123",
  "device_name": "android"
}
```

Aturan: `name` 2–80, `email` valid & unik, password ≥ 8 + konfirmasi.

**201**

```json
{
  "success": true,
  "message": "Registrasi berhasil.",
  "data": {
    "user": { "id": 7, "name": "Rani", "email": "rani@example.test", "role": "user", "is_blocked": false },
    "token": "7|xxxxxxxx"
  }
}
```

### POST `/auth/login`

```json
{ "email": "rani@example.test", "password": "password123", "device_name": "android" }
```

- `401` bila email/password salah.
- `403` bila akun diblokir.
- Token dengan `device_name` sama akan diganti (tidak menumpuk).

### POST `/auth/logout` — butuh token

Menghapus token yang sedang dipakai. `200` + `data: null`.

### GET `/auth/me` — butuh token

```json
{
  "success": true,
  "message": "Profil pengguna.",
  "data": {
    "user": { "id": 2, "name": "Rani", "email": "rani@example.test", "role": "user", "is_blocked": false },
    "stats": { "reviews": 3, "favorites": 1 }
  }
}
```

---

## 3. Tempat

### GET `/places`

Publik. Parameter query (semua opsional):

| Parameter | Tipe | Default | Keterangan |
|---|---|---|---|
| `q` | string | — | Cari pada name, description, address |
| `category` | string | — | Slug kategori |
| `price_min` | int | — | Harga minimum tempat ≥ nilai ini |
| `price_max` | int | — | Harga maksimum tempat ≤ nilai ini |
| `facilities[]` | string[] | — | Slug fasilitas; hanya status `available` yang cocok; bisa berulang |
| `sort` | enum | rating | `rating`, `price_asc`, `price_desc`, `name_asc`, `rating_asc` |
| `page` | int | 1 | |
| `per_page` | int | 10 | maks 50 |

Urutan default (Home): punya rating dulu → rating desc → jumlah review desc → nama asc.

**200**

```json
{
  "success": true,
  "message": "Daftar tempat berhasil diambil.",
  "data": [
    {
      "id": 1,
      "name": "Kopi Senja",
      "slug": "kopi-senja",
      "category": { "id": 1, "name": "Cafe", "slug": "cafe" },
      "address": "Jl. Kampus Raya No. 12",
      "area": "Sekitar Kampus",
      "price_min": 15000,
      "price_max": 35000,
      "opening_hours": "08.00 - 22.00",
      "rating_average": 4.17,
      "reviews_count": 3,
      "image_url": null,
      "facilities": [ { "key": "wifi", "name": "WiFi" }, { "key": "stop-kontak", "name": "Stop Kontak" } ]
    }
  ],
  "meta": { "page": 1, "per_page": 10, "total": 11, "last_page": 2 }
}
```

Catatan: `rating_average` bernilai `null` bila belum ada review. `image_url` selalu `null` pada MVP.

### GET `/places/{slug}`

Publik. `404` bila slug tidak ada **atau** tempat berstatus `inactive`.

```json
{
  "success": true,
  "message": "Detail tempat.",
  "data": {
    "id": 1,
    "name": "Kopi Senja",
    "slug": "kopi-senja",
    "category": { "id": 1, "name": "Cafe", "slug": "cafe" },
    "description": "Cafe kecil dengan area indoor dan outdoor…",
    "address": "Jl. Kampus Raya No. 12",
    "area": "Sekitar Kampus",
    "price_min": 15000,
    "price_max": 35000,
    "opening_hours": "08.00 - 22.00",
    "rating_average": 4.17,
    "reviews_count": 3,
    "image_url": null,
    "facilities": [
      { "key": "wifi", "name": "WiFi", "status": "available", "note": null },
      { "key": "toilet", "name": "Toilet", "status": "unknown", "note": null }
    ],
    "aspect_scores": [
      { "key": "price", "name": "Harga", "score": 3.5, "ratings_count": 2 },
      { "key": "wifi", "name": "WiFi", "score": 4.33, "ratings_count": 3 },
      { "key": "cleanliness", "name": "Kebersihan", "score": null, "ratings_count": 0 }
    ],
    "summary": {
      "pros": ["WiFi stabil", "Banyak stop kontak"],
      "cons": ["Cukup ramai saat sore"]
    },
    "is_favorite": false
  }
}
```

Aturan data:
- `status` fasilitas ∈ `available | unavailable | unknown`. `unknown` **tidak** boleh diperlakukan sebagai tidak tersedia.
- `score: null` berarti belum ada penilaian untuk aspek itu — bukan 0.

### GET `/places/{slug}/reviews`

Publik. `page`, `per_page` (maks 50). Hanya review `active` & tidak terhapus.

```json
{
  "success": true,
  "message": "Daftar review berhasil diambil.",
  "data": [
    {
      "id": 14,
      "place_id": 1,
      "place_name": null,
      "user": { "id": 2, "name": "Rani" },
      "rating_average": 4.5,
      "ratings": [
        { "key": "price", "name": "Harga", "score": 4 },
        { "key": "wifi", "name": "WiFi", "score": 5 }
      ],
      "pros": ["WiFi kencang"],
      "cons": ["Musik agak keras"],
      "comment": "WiFi kencang dan harga masuk akal untuk mahasiswa.",
      "photo_url": null,
      "photo_size": null,
      "status": "active",
      "is_mine": false,
      "created_at": "2026-12-04T20:22:40+00:00",
      "updated_at": "2026-12-04T20:22:40+00:00"
    }
  ],
  "meta": { "page": 1, "per_page": 10, "total": 1, "last_page": 1 }
}
```

---

## 4. Review

### POST `/places/{slug}/reviews` — butuh token

Body JSON (tanpa foto):

```json
{
  "ratings": { "wifi": 5, "price": 4 },
  "comment": "WiFi kencang dan harga masuk akal.",
  "pros": ["WiFi kencang"],
  "cons": ["Musik agak keras"]
}
```

**Dengan foto** — kirim sebagai `multipart/form-data` pada endpoint yang sama:

```
ratings[price]=4
ratings[wifi]=5
comment=WiFi kencang dan harga masuk akal.
pros[0]=WiFi kencang
cons[0]=Musik agak keras
photo=@foto.jpg          ; wajib image, JPG/PNG/WEBP, maksimal 1024 KB (1 MB)
```

Foto disimpan di `storage/app/public/reviews/`, metadata di kolom
`reviews.photo_path` + `reviews.photo_size`. Respons memuat `photo_url` absolut
(host mengikuti request) dan `photo_size` dalam byte.

| Kondisi | Respons |
|---|---|
| `photo` > 1 MB | `422` · `{"photo": ["Ukuran foto maksimal 1 MB."]}` |
| `photo` bukan gambar / format lain | `422` · `{"photo": ["Format foto harus JPG, PNG, atau WEBP."]}` |

Aturan validasi (server otoritatif):

| Aturan | Pesan/HTTP |
|---|---|
| `ratings` wajib objek, minimal 1 aspek | 422 `ratings` |
| Key aspek harus ada di `rating_aspects` aktif | 422 |
| Skor bilangan bulat 1–5 | 422 `ratings.<key>` |
| `comment` opsional, 10–2000 karakter bila diisi | 422 `comment` |
| `pros`/`cons` maks 5 item, tiap item ≤ 255 | 422 |
| Satu review per pengguna per tempat | 422 `Kamu sudah menulis review untuk tempat ini…` |
| Akun diblokir | 403 |

**201** — review aktif langsung tampil dan dihitung.

Bila pengguna pernah menghapus review-nya untuk tempat yang sama, review lama dipulihkan (bukan duplikat).

### PUT/PATCH `/reviews/{id}` — butuh token, pemilik

Body sama dengan create. Mengganti seluruh ratings/points (bukan merge parsial). `403` bila bukan pemilik.

### DELETE `/reviews/{id}` — butuh token, pemilik

Soft delete. Review keluar dari daftar publik dan rating. `200` + `data: null`.

### GET `/me/reviews` — butuh token

Review milik pengguna (termasuk yang sudah dihapus? **tidak** — hanya yang belum dihapus). Urut terbaru. `place_name` terisi.

### POST `/reviews/{id}/report` — butuh token

```json
{ "reason": "spam", "details": "Promosi di komentar" }
```

`reason` ∈ `spam | abuse | off_topic | personal_info | other`. Satu laporan per pengguna per review (`422` bila duplikat).

---

## 5. Favorit

| Method | Endpoint | Body | Respons |
|---|---|---|---|
| GET | `/favorites?page=1` | — | Daftar `PlaceSummary`, `meta.total` |
| POST | `/favorites/{slug}` | — | `201` saat baru, `200` bila sudah ada; `data.is_favorite=true` |
| DELETE | `/favorites/{slug}` | — | `200`, `data.is_favorite=false` |

Operasi idempoten; tidak error saat menambah dua kali.

---

## 6. Meta (untuk filter & form)

| Endpoint | Isi |
|---|---|
| GET `/meta/categories` | `[{id,name,slug,description}]` |
| GET `/meta/facilities` | `[{id,name,slug,icon}]` |
| GET `/meta/aspects` | `[{key,name,description}]` (hanya `is_active=1`, urut `sort_order`) |

Android memakai endpoint ini untuk membangun filter dan form review, sehingga tidak ada daftar aspek hardcoded.

---

## 7. Rate limit dan keamanan

- Login API: throttle default Laravel (`throttle` tidak dipasang pada API; login admin web dibatasi 5 percobaan/menit per IP).
- Token disimpan di `personal_access_tokens`, dapat dicabut (logout atau blokir akun).
- Respons tidak pernah memuat `password`, `remember_token`, atau stack trace.
- Semua endpoint tulis memerlukan token; otorisasi kepemilikan review diperiksa Policy di server.
- HTTP produksi wajib HTTPS (lihat `Deployment_Guide.md`).

---

## 8. Kontrak untuk admin

Dashboard admin **tidak** memakai JSON API. Semua operasi admin memakai web route Blade dengan session auth + middleware `admin`:

| Route | Fungsi |
|---|---|
| `GET/POST /admin/login` | Login admin |
| `GET /admin` | Ringkasan statistik |
| `GET /admin/places`, `POST /admin/places` | Daftar & tambah tempat |
| `PUT /admin/places/{slug}` | Ubah tempat |
| `PATCH /admin/places/{slug}/deactivate|activate` | Nonaktifkan/aktifkan |
| `GET /admin/reviews`, `GET /admin/reviews/{id}` | Moderasi |
| `PATCH /admin/reviews/{id}/moderate` | `action=hide|restore|delete` + `reason` wajib |
| `PATCH /admin/reports/{id}` | Ubah status laporan |
| `PATCH /admin/users/{id}/block` | Blokir/aktifkan pengguna |

Akses non-admin ke route ini menghasilkan `403` walau URL ditebak langsung (diuji di `AdminDashboardTest`).

---

## 9. Contoh konsumsi cepat (curl)

```bash
# Login
TOKEN=$(curl -s -X POST http://127.0.0.1:8000/api/v1/auth/login \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"email":"rani@example.test","password":"password123","device_name":"curl"}' \
  | php -r '$d=json_decode(stream_get_contents(STDIN),true); echo $d["data"]["token"];')

# Daftar tempat
curl -s "http://127.0.0.1:8000/api/v1/places?q=kopi" -H "Accept: application/json"

# Tulis review
curl -s -X POST http://127.0.0.1:8000/api/v1/places/kopi-senja/reviews \
  -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"ratings":{"wifi":5},"comment":"WiFi kencang di sini."}'
```
