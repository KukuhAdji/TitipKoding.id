# Panduan Keamanan Produksi TitipKoding.id

Aplikasi ini dibangun di atas **Laravel 13.49+** dengan hardening bawaan untuk mencegah kerentanan PHP dan Laravel terbaru:

## 1. Tambalan Framework & Dependensi
- `laravel/framework` dikunci minimal `^13.49` (sudah menambal DoS JSON `GHSA-8h64-cpq2-9h2g`, Markdown Mail Precompilation Bypass `CVE-2026-142626`, Auth Bypass `CVE-2026-114509`, serta membawa `PreventRequestForgery` berbasis header `Sec-Fetch-Site` bawaan Laravel 13).
- Jalankan `composer audit` dan `npm audit` secara rutin sebelum deploy.

## 2. Hardening Aplikasi Laravel
- `App\Http\Middleware\GuardPayloadAndMethods`: memblokir metode `TRACE/TRACK/CONNECT`, membatasi ukuran body request maksimal 64 KB, dan menolak payload JSON yang rusak atau bersarang terlalu dalam.
- `App\Http\Middleware\SecurityHeaders`: menghapus header `X-Powered-By`, menerapkan `Content-Security-Policy` ketat tanpa `unsafe-eval` maupun `unsafe-inline` script (menggunakan `@alpinejs/csp`), `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`, `COOP/CORP`, serta `HSTS` saat HTTPS aktif.
- Rate limiting (`throttle:120,1`) terpasang di route utama `/` dan `/sitemap.xml`.

## 3. Keamanan Database Supabase PostgreSQL
- Seluruh tabel di schema `public` telah mengaktifkan **Row Level Security (RLS)** tanpa policy publik, dan hak akses role `anon` serta `authenticated` dicabut (`REVOKE ALL`).
- Koneksi menggunakan **Session Pooler** (port `5432`, `sslmode=require`) agar aman untuk prepared statements dan kompatibel dengan jaringan IPv4.
- Cache konten disimpan di store lokal (`CACHE_STORE=file`) lengkap dengan salinan stale cadangan sehingga halaman tetap bisa melayani pengunjung apabila database Supabase sedang dijeda.

## 4. Checklist Runtime Server Produksi (Wajib)
- **PHP Runtime:** gunakan **PHP 8.5.13+**, **8.4.28+**, atau **8.3.37+** untuk menutup kerentanan **PHP-FPM Request Smuggling (`CVE-2026-129289`)** dan advisory memori PHP 2026.
- **Nginx + PHP-FPM:** pastikan `fastcgi_keep_conn off;` pada blok location PHP.
- **php.ini:** set `expose_php = Off`, `display_errors = Off`, `log_errors = On`, dan batasi `upload_max_filesize` serta `post_max_size`.
- **Environment:** pastikan `APP_ENV=production`, `APP_DEBUG=false`, dan file `.env` tidak pernah masuk ke repositori Git.
