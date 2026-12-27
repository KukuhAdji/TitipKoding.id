# Panduan Deploy Aplikasi Laravel ke Vercel

Panduan ini menjelaskan penyebab error `[STATIC_BUILD_NO_OUT_DIR]` saat mengunggah Laravel langsung ke Vercel, serta cara resmi men-deploy Laravel (termasuk Laravel 13 + Tailwind CSS v4 + Supabase PostgreSQL) menggunakan fitur **Container Images (`Dockerfile.vercel`)** dengan **FrankenPHP**.

## 1. Kenapa Error `No Output Directory named "dist"` Terjadi?

Saat sebuah proyek Laravel diimpor ke Vercel tanpa konfigurasi container:
1. Vercel mendeteksi `package.json` yang memiliki `vite` dan script `"build": "vite build"`.
2. Vercel menganggap repositori tersebut adalah **aplikasi statis Vite** (SPA), bukan aplikasi backend PHP.
3. Vercel hanya menjalankan `npm install` dan `npm run build` (yang menghasilkan aset di `public/build/`), lalu mencari folder `dist/` yang memang tidak ada pada Laravel.
4. Meskipun `outputDirectory` diarahkan ke `public`, server PHP tidak akan berjalan sehingga file `index.php` tidak bisa dieksekusi.

## 2. Solusi Resmi: Vercel Container Image (`Dockerfile.vercel`)

Vercel mendukung **OCI Container Images** secara native untuk Vercel Functions. Begitu Vercel mendeteksi file `Dockerfile.vercel` di root proyek, Vercel otomatis:
- Membangun image Docker multi-stage Anda (Composer + Vite + FrankenPHP PHP 8.5).
- Mendorong image ke Vercel Container Registry (VCR).
- Menjalankan kontainer secara stateless (autoscaling dan scale-to-zero) dan meneruskan seluruh trafik HTTP ke port `80`.

Keunggulan memakai **FrankenPHP (`dunglas/frankenphp:php8.5-bookworm`)**:
- PHP tertanam langsung di dalam web server Caddy (tanpa PHP-FPM/FastCGI, sehingga bebas dari kelas kerentanan request smuggling PHP-FPM seperti `CVE-2026-129289`).
- Otomatis mendukung kompresi `zstd`, `brotli`, dan `gzip`.
- Dapat menggunakan PHP 8.5 terbaru secara konsisten dari build sampai runtime.

## 3. File yang Dibutuhkan di Root Proyek Laravel

### A. `Dockerfile.vercel`
Gunakan build 3 tahap agar image produksi ringan dan cepat:
1. **Stage `base`**: memasang ekstensi PHP (`pdo_pgsql`, `pgsql`, `intl`, `zip`, `bcmath`) dan menjalankan `composer install --no-dev --optimize-autoloader`.
2. **Stage `assets`**: menjalankan `npm ci` dan `npm run build` untuk menghasilkan `public/build`.
3. **Stage `production`**: menyalin kode aplikasi dan hasil build Vite, menyiapkan direktori writable `storage/` & `bootstrap/cache`, menjalankan `php artisan package:discover` dan `php artisan view:cache`, lalu menyalakan FrankenPHP di port `80`.

Lihat file aktual di [Dockerfile.vercel](Dockerfile.vercel).

### B. `Caddyfile`
Mengatur root ke `/app/public`, menonaktifkan `auto_https` (karena HTTPS sudah ditangani edge proxy Vercel), mempercayai `trusted_proxies`, dan menambahkan header cache jangka panjang untuk `/build/*` serta aset statis.

Lihat file aktual di [Caddyfile](Caddyfile).

### C. `docker/php.ini`
Menonaktifkan `expose_php` dan `display_errors`, mengarahkan `error_log` ke `/dev/stderr` (agar muncul di Vercel Runtime Logs), membatasi ukuran upload, serta mengaktifkan OPcache produksi.

Lihat file aktual di [docker/php.ini](docker/php.ini).

### D. `.dockerignore`
Mencegah `.env`, `.git`, `node_modules`, `vendor`, file tes, dan berkas mentah lokal ikut terbawa ke konteks build Docker.

Lihat file aktual di [.dockerignore](.dockerignore).

## 4. Penyesuaian Wajib di Kode Laravel

### A. Trust Proxy Vercel (`bootstrap/app.php`)
Vercel meneruskan trafik HTTPS lewat reverse proxy (`X-Forwarded-Proto: https`). Tanpa `trustProxies`, Laravel mengira request masih HTTP:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->trustProxies(at: '*');
})
```

### B. Paksa Skema HTTPS di Produksi (`app/Providers/AppServiceProvider.php`)
Pastikan seluruh URL yang dihasilkan `asset()`, `url()`, dan `@vite` memakai `https://`:

```php
if ($this->app->environment('production')) {
    URL::forceScheme('https');
}
```

### C. Session & Cache Stateless
Karena kontainer Vercel bersifat stateless dan bisa *scale-to-zero*:
- Gunakan `SESSION_DRIVER=cookie` dengan `SESSION_ENCRYPT=true` dan `SESSION_SECURE_COOKIE=true` agar sesi tidak hilang saat berpindah instance.
- Gunakan `LOG_CHANNEL=stderr` agar seluruh log error tampil di dashboard **Vercel Logs**.
- Untuk koneksi **Supabase PostgreSQL**, gunakan **Session Pooler** (port `5432`, username `postgres.<project-ref>`, `DB_SSLMODE=require`) agar kompatibel dengan IPv4 dan mendukung prepared statements.

## 5. Daftar Environment Variables di Vercel

Atur variabel berikut di **Project Settings > Environment Variables** (atau lewat Vercel CLI `vercel env add`), dengan tipe **Secret / Sensitive** untuk nilai rahasia:

| Variabel | Contoh Nilai | Tipe |
|---|---|---|
| `APP_NAME` | `TitipKoding.id` | Plain / Config |
| `APP_ENV` | `production` | Plain / Config |
| `APP_DEBUG` | `false` | Plain / Config |
| `APP_KEY` | `base64:...` (dari `php artisan key:generate --show`) | **Secret** |
| `APP_URL` | `https://titipkoding-id.vercel.app` | Plain / Config |
| `APP_LOCALE` | `id` | Plain / Config |
| `DB_CONNECTION` | `pgsql` | Plain / Config |
| `DB_HOST` | `aws-1-ap-southeast-1.pooler.supabase.com` | Plain / Config |
| `DB_PORT` | `5432` | Plain / Config |
| `DB_DATABASE` | `postgres` | Plain / Config |
| `DB_USERNAME` | `postgres.<project-ref>` | Plain / Config |
| `DB_PASSWORD` | `<password-supabase>` | **Secret** |
| `DB_SSLMODE` | `require` | Plain / Config |
| `SESSION_DRIVER` | `cookie` | Plain / Config |
| `SESSION_ENCRYPT` | `true` | Plain / Config |
| `SESSION_SECURE_COOKIE` | `true` | Plain / Config |
| `CACHE_STORE` | `file` | Plain / Config |
| `QUEUE_CONNECTION` | `sync` | Plain / Config |
| `LOG_CHANNEL` | `stderr` | Plain / Config |

## 6. Langkah Deploy ke Vercel

### Cara 1: Otomatis lewat GitHub (Disarankan)
1. Pastikan `Dockerfile.vercel`, `Caddyfile`, `docker/php.ini`, dan `.dockerignore` sudah di-push ke branch `main`.
2. Di Dashboard Vercel, klik **Add New > Project** lalu pilih repositori GitHub.
3. Pada **Framework Preset**, pilih **Container** (atau biarkan auto-detect dari `Dockerfile.vercel`; pastikan **Build Command** dan **Output Directory** kosong/default, tidak menimpa setting container).
4. Pilih **Function Region** yang dekat dengan database (misalnya **Singapore `sin1`** untuk Supabase `ap-southeast-1`).
5. Masukkan seluruh Environment Variables dari tabel di atas.
6. Klik **Deploy**. Setiap `git push` ke `main` berikutnya otomatis membangun ulang dan menayangkan versi baru.

### Cara 2: Lewat Vercel CLI
```bash
npm install -g vercel
vercel login
vercel link
vercel --prod
```

## 7. Checklist & Troubleshooting Umum

- **Error `STATIC_BUILD_NO_OUT_DIR` masih muncul setelah menambah `Dockerfile.vercel`:** cek **Project Settings > Build & Development Settings** di Vercel; pastikan **Framework Preset** diubah ke `Other`/`Container` (bukan `Vite`) dan hapus override manual pada `Build Command` atau `Output Directory`.
- **Aset CSS/JS gagal dimuat (`Mixed Content`):** pastikan `trustProxies(at: '*')`, `URL::forceScheme('https')`, dan `APP_URL=https://...` sudah diatur.
- **Database gagal konek (`could not translate host name`):** jangan pakai direct host `db.<ref>.supabase.co` yang hanya IPv6; gunakan host **Session Pooler** (`aws-*-<region>.pooler.supabase.com:5432`) dengan user `postgres.<project-ref>`.
- **Error 500 saat buka halaman:** cek **Vercel Dashboard > Logs** (karena `LOG_CHANNEL=stderr`, stack trace Laravel langsung muncul di sana) dan pastikan `APP_KEY` sudah diisi di Environment Variables.
- **Migrasi database:** jalankan `php artisan migrate --force` dan `php artisan db:seed --force` dari mesin lokal (dengan `.env` mengarah ke Supabase) atau dari CI pipeline, bukan di dalam `CMD` kontainer agar cold start tetap cepat.
