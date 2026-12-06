# ADR-005 — Admin memakai Blade + session, bukan API JSON

**Tanggal:** 5 Desember 2026
**Status:** Diterima

## Konteks

`AGENTS.md` §10 menetapkan dashboard admin berbasis Laravel Blade + Bootstrap 5. Phase 2 sempat menggambarkan endpoint `/api/admin/*` sebagai JSON.

## Keputusan

- Admin hanya memakai **web route** (`/admin/*`) dengan session guard dan middleware `admin`.
- Tidak ada endpoint admin di `/api/v1`. Token Android tidak dapat dipakai untuk aksi administratif.
- Form memakai CSRF token; aksi destruktif memakai konfirmasi dan (untuk moderasi) alasan wajib.

## Konsekuensi

- Permukaan serangan lebih kecil: API hanya untuk pengguna Android.
- Dua mekanisme auth (session web vs token API) dipisahkan jelas; `bootstrap/app.php` mengarahkan guest API ke JSON 401, guest web ke halaman login.
- Dashboard tidak dapat dipakai sebagai SPA; itu di luar lingkup MVP.
