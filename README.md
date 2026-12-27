# TitipKoding.id

Landing page resmi **TitipKoding.id**, software house independen untuk pendampingan tugas koding, project web/mobile kuliah (UTS, UAS, skripsi), hingga pembuatan website usaha.

## Stack Teknis
- **Backend:** Laravel 13 (`^13.49`), PHP 8.3+ (disarankan 8.5.13+ di produksi)
- **Tampilan:** Blade Components, Tailwind CSS v4 (Vite 7)
- **Animasi & Interaksi:** GSAP + ScrollTrigger, Canvas 2D interactive starfield, Alpine.js CSP (`@alpinejs/csp`)
- **Database:** PostgreSQL (Supabase Session Pooler, port `5432`, `sslmode=require`, Row Level Security aktif)

## Instalasi Lokal
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Isi kredensial **Session Pooler** Supabase pada `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=aws-1-ap-southeast-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<password>
DB_SSLMODE=require
```

Jalankan migrasi, seeder, dan build aset:
```bash
php artisan migrate
php artisan db:seed
npm run build
php artisan serve
```

## Pengujian, Deploy, & Keamanan
- Jalankan `php artisan test` untuk memverifikasi halaman utama, `/sitemap.xml`, dan middleware keamanan.
- Lihat [DEPLOY-VERCEL.md](DEPLOY-VERCEL.md) untuk panduan lengkap deploy Laravel 13 ke Vercel menggunakan `Dockerfile.vercel` + FrankenPHP.
- Lihat [SECURITY.md](SECURITY.md) untuk checklist hardening server produksi (PHP runtime, Nginx FastCGI, CSP, dan Supabase RLS).
