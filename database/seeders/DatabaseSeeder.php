<?php

namespace Database\Seeders;

use App\Models\Advantage;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSiteSettings();
        $this->seedAdvantages();
        $this->seedServices();
        $this->seedProjects();
        $this->seedTeamMembers();

        // Clear cached landing payloads so updated DB rows show immediately.
        Cache::forget('landing_content_v1');
        Cache::forget('landing_content_stale');
    }

    private function seedSiteSettings(): void
    {
        $settings = [
            'brand_name' => 'TitipKoding.id',
            'tagline' => 'Titip Kodingnya, Beres Tugasnya!',
            'hero_subtitle' => 'Bantuan tugas koding, project kuliah, sampai website usaha.',
            'starting_price' => '25000',
            'starting_price_label' => 'Rp25.000',
            'instagram_handle' => '@TitipKoding.id',
            'instagram_dm_url' => 'https://ig.me/m/titipkoding.id',
            'instagram_profile_url' => 'https://instagram.com/titipkoding.id',
            'whatsapp_number' => '',
            'response_hours' => '',
            'order_steps' => json_encode([
                [
                    'title' => 'Kirim kebutuhan',
                    'description' => 'Ceritakan tugas, project, atau website yang kamu butuhkan lewat DM Instagram.',
                ],
                [
                    'title' => 'Sepakati harga & tenggat',
                    'description' => 'Kami hitung biaya mulai Rp25.000 sesuai tingkat kesulitan, beserta batas revisi dan jadwalnya.',
                ],
                [
                    'title' => 'Proses pengerjaan',
                    'description' => 'Kode dikerjakan rapi dan progresnya bisa kamu pantau selama pengerjaan berlangsung.',
                ],
                [
                    'title' => 'Serah terima & penjelasan',
                    'description' => 'Hasil diserahkan lengkap bersama penjelasan alur kode, cara menjalankan, dan revisi sesuai kesepakatan.',
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }

    private function seedAdvantages(): void
    {
        $rows = [
            [
                'sort_order' => 1,
                'title' => 'Harga ramah kantong',
                'description' => 'Mulai dari Rp25.000, disesuaikan dengan tingkat kesulitan.',
                'icon' => 'price',
            ],
            [
                'sort_order' => 2,
                'title' => 'Konsultasi dulu',
                'description' => 'Ceritakan kebutuhanmu lewat DM sebelum memutuskan.',
                'icon' => 'chat',
            ],
            [
                'sort_order' => 3,
                'title' => 'Dijelaskan, bukan sekadar diserahkan',
                'description' => 'Kamu mendapat penjelasan alur dan cara menjalankan kode.',
                'icon' => 'code',
            ],
            [
                'sort_order' => 4,
                'title' => 'Revisi jelas',
                'description' => 'Batas dan jumlah revisi disepakati di awal.',
                'icon' => 'check',
            ],
        ];

        Advantage::query()->whereNotIn('sort_order', [1, 2, 3, 4])->delete();

        foreach ($rows as $row) {
            Advantage::query()->updateOrCreate(
                ['sort_order' => $row['sort_order']],
                $row
            );
        }
    }

    private function seedServices(): void
    {
        $rows = [
            [
                'sort_order' => 1,
                'title' => 'Tugas koding kuliah & sekolah',
                'description' => 'Bantuan dan pendampingan tugas pemrograman untuk kebutuhan belajar.',
                'examples' => [
                    'Debugging error dan perbaikan logika program',
                    'Latihan algoritma, struktur data, dan pemrograman berorientasi objek',
                    'Penjelasan alur kode agar kamu siap saat diminta menjelaskan',
                ],
                'wa_message' => 'Halo TitipKoding.id, saya mau konsultasi tugas koding kuliah/sekolah.',
                'is_active' => true,
            ],
            [
                'sort_order' => 2,
                'title' => 'Web & mobile project UTS, UAS, skripsi',
                'description' => 'Project website atau aplikasi mobile untuk kebutuhan akademik.',
                'examples' => [
                    'Aplikasi web full-stack dengan database relasional dan autentikasi',
                    'Integrasi computer vision, peta GIS, atau sistem informasi berbasis web',
                    'Pendampingan cara menjalankan kode, dokumentasi, dan persiapan demo',
                ],
                'wa_message' => 'Halo TitipKoding.id, saya mau konsultasi project web/mobile untuk UTS/UAS/skripsi.',
                'is_active' => true,
            ],
            [
                'sort_order' => 3,
                'title' => 'Website usaha & bisnis',
                'description' => 'Company profile, landing page, katalog, atau sistem sederhana.',
                'examples' => [
                    'Landing page dan company profile yang cepat diakses lewat ponsel',
                    'Website katalog layanan, jadwal booking, atau ruang ulasan pelanggan',
                    'Pengaturan domain, SEO dasar, dan kemudahan pembaruan konten',
                ],
                'wa_message' => 'Halo TitipKoding.id, saya mau konsultasi pembuatan website usaha/bisnis.',
                'is_active' => true,
            ],
        ];

        Service::query()->whereNotIn('sort_order', [1, 2, 3])->delete();

        foreach ($rows as $row) {
            Service::query()->updateOrCreate(
                ['sort_order' => $row['sort_order']],
                $row
            );
        }
    }

    private function seedProjects(): void
    {
        $rows = [
            [
                'slug' => 'fotokita-photobooth',
                'title' => 'FotoKitaPhotobooth',
                'category' => 'web',
                'summary' => 'Website bisnis photobooth untuk pernikahan, ulang tahun, dan acara spesial. Menampilkan galeri momen, informasi paket, serta ruang ulasan pelanggan lengkap dengan unggah foto tanpa login.',
                'tech_stack' => ['Laravel', 'Tailwind CSS', 'Vite'],
                'screenshot_path' => '/images/portfolio/fotokita-photobooth.webp',
                'demo_url' => 'https://fotokita-photobooth.vercel.app',
                'year' => 2026,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'karsa-nirmala',
                'title' => 'Karsa Nirmala',
                'category' => 'web',
                'summary' => 'Sistem cerdas pengelolaan sampah dan ekonomi sirkular. Memindai 13 kelas sampah lewat kamera dengan MobileNetV2, memetakan 15 Bank Sampah Surabaya via Leaflet GIS, dan memuat marketplace daur ulang.',
                'tech_stack' => ['Laravel', 'Tailwind CSS', 'MobileNetV2', 'Leaflet GIS', 'Supabase'],
                'screenshot_path' => '/images/portfolio/karsa-nirmala.webp',
                'demo_url' => 'https://karsa-nirmala.vercel.app',
                'year' => 2026,
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'emoarc',
                'title' => 'EmoARC',
                'category' => 'web',
                'summary' => 'Platform web computer vision untuk mendeteksi tujuh kelas ekspresi wajah secara langsung lewat kamera atau unggah citra tanpa login, memadukan ekstraktor ResNet50 dan ArcFace Margin.',
                'tech_stack' => ['Laravel', 'Tailwind CSS', 'ResNet50', 'ArcFace', 'Railway'],
                'screenshot_path' => '/images/portfolio/emoarc.webp',
                'demo_url' => 'https://emoarc-resnet50-production-83417c41.up.railway.app',
                'year' => 2026,
                'is_published' => true,
                'sort_order' => 3,
            ],
        ];

        Project::query()->whereNotIn('slug', array_column($rows, 'slug'))->delete();

        foreach ($rows as $row) {
            Project::query()->updateOrCreate(
                ['slug' => $row['slug']],
                $row
            );
        }
    }

    private function seedTeamMembers(): void
    {
        TeamMember::query()->whereNotIn('sort_order', [1])->delete();

        TeamMember::query()->updateOrCreate(
            ['sort_order' => 1],
            [
                'name' => 'Hashi Abyadh',
                'photo_path' => '/images/team/hashi-abyadh.webp',
                'education' => 'Informatics Student',
                'achievements' => [
                    'Salah satu juara pada kompetisi Gayatama 5 International Web Technology Competition',
                ],
                'linkedin_url' => null,
                'github_url' => null,
                'sort_order' => 1,
            ]
        );
    }
}
