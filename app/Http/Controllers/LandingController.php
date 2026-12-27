<?php

namespace App\Http\Controllers;

use App\Models\Advantage;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class LandingController extends Controller
{
    private const CACHE_KEY = 'landing_content_v1';
    private const STALE_KEY = 'landing_content_stale';

    public function index(): View
    {
        $data = Cache::get(self::CACHE_KEY);
        $dataState = 'live';

        if (! is_array($data)) {
            try {
                $data = $this->loadFromDatabase();
                Cache::put(self::CACHE_KEY, $data, now()->addHour());
                Cache::forever(self::STALE_KEY, $data);
            } catch (Throwable $exception) {
                Log::warning('Landing content database fallback triggered.', [
                    'error' => $exception->getMessage(),
                ]);

                $stale = Cache::get(self::STALE_KEY);
                if (is_array($stale)) {
                    $data = $stale;
                    $dataState = 'cached';
                } else {
                    $data = $this->emptyPayload();
                    $dataState = 'degraded';
                }
            }
        }

        $settings = $data['settings'] ?? [];
        $orderSteps = $this->decodeOrderSteps($settings['order_steps'] ?? null);

        $whatsappNumber = preg_replace('/\D+/', '', (string) ($settings['whatsapp_number'] ?? ''));
        $instagramDmUrl = $settings['instagram_dm_url'] ?? 'https://ig.me/m/titipkoding.id';
        $instagramProfileUrl = $settings['instagram_profile_url'] ?? 'https://instagram.com/titipkoding.id';
        $instagramHandle = $settings['instagram_handle'] ?? '@TitipKoding.id';

        return view('landing', [
            'advantages' => collect($data['advantages'] ?? []),
            'services' => collect($data['services'] ?? []),
            'projects' => collect($data['projects'] ?? []),
            'teamMembers' => collect($data['team_members'] ?? []),
            'settings' => $settings,
            'orderSteps' => $orderSteps,
            'instagramDmUrl' => $instagramDmUrl,
            'instagramProfileUrl' => $instagramProfileUrl,
            'instagramHandle' => $instagramHandle,
            'whatsappNumber' => $whatsappNumber !== '' ? $whatsappNumber : null,
            'dataState' => $dataState,
        ]);
    }

    public function sitemap(): Response
    {
        $baseUrl = rtrim(config('app.url', 'https://titipkoding.id'), '/');
        $lastMod = now()->toAtomString();

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url>
    <loc>{$baseUrl}/</loc>
    <lastmod>{$lastMod}</lastmod>
    <changefreq>weekly</changefreq>
    <priority>1.0</priority>
  </url>
</urlset>
XML;

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    private function loadFromDatabase(): array
    {
        return [
            'advantages' => Advantage::query()->orderBy('sort_order')->get()->toArray(),
            'services' => Service::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->toArray(),
            'projects' => Project::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get()
                ->toArray(),
            'team_members' => TeamMember::query()->orderBy('sort_order')->get()->toArray(),
            'settings' => SiteSetting::mapAll(),
        ];
    }

    private function emptyPayload(): array
    {
        return [
            'advantages' => [],
            'services' => [],
            'projects' => [],
            'team_members' => [],
            'settings' => [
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
            ],
        ];
    }

    private function decodeOrderSteps(?string $raw): array
    {
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && $decoded !== []) {
                return $decoded;
            }
        }

        return [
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
        ];
    }
}
