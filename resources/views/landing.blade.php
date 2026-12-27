@extends('layouts.app')

@section('content')
    <x-navbar :instagram-dm-url="$instagramDmUrl" />

    <main id="main-content" tabindex="-1" class="flex-1">
        @if ($dataState === 'cached')
            <div role="status" class="mx-auto mt-4 max-w-[1152px] px-5 sm:px-8">
                <p class="rounded-xl border border-line-control bg-surface px-4 py-3 text-sm text-mist">
                    Menampilkan salinan data terbaru sementara koneksi database sedang dipulihkan.
                </p>
            </div>
        @elseif ($dataState === 'degraded')
            <div role="alert" class="mx-auto mt-4 max-w-[1152px] px-5 sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-cyan bg-surface px-4 py-3 text-sm text-star">
                    <p>Sebagian konten belum dapat dimuat dari database. Kamu tetap bisa menghubungi kami lewat DM Instagram.</p>
                    <a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center rounded-full border border-line-control px-4 text-sm font-semibold text-koding-soft hover:border-cyan hover:text-cyan">
                        Muat ulang
                    </a>
                </div>
            </div>
        @endif

        <x-hero
            :tagline="$settings['tagline'] ?? 'Titip Kodingnya, Beres Tugasnya!'"
            :subtitle="$settings['hero_subtitle'] ?? 'Bantuan tugas koding, project kuliah, sampai website usaha.'"
            :instagram-dm-url="$instagramDmUrl"
        />

        <x-advantages
            :advantages="$advantages"
            :starting-price="(int) ($settings['starting_price'] ?? 25000)"
            :starting-price-label="$settings['starting_price_label'] ?? 'Rp25.000'"
            :instagram-dm-url="$instagramDmUrl"
        />

        <x-services
            :services="$services"
            :instagram-dm-url="$instagramDmUrl"
            :whatsapp-number="$whatsappNumber"
        />

        <x-portfolio
            :projects="$projects"
            :instagram-dm-url="$instagramDmUrl"
        />

        <x-team
            :team-members="$teamMembers"
        />

        <x-contact
            :starting-price-label="$settings['starting_price_label'] ?? 'Rp25.000'"
            :instagram-handle="$instagramHandle"
            :instagram-dm-url="$instagramDmUrl"
            :instagram-profile-url="$instagramProfileUrl"
            :whatsapp-number="$whatsappNumber"
            :response-hours="$settings['response_hours'] ?? ''"
            :order-steps="$orderSteps"
        />
    </main>

    <x-footer
        :tagline="$settings['tagline'] ?? 'Titip Kodingnya, Beres Tugasnya!'"
        :instagram-handle="$instagramHandle"
        :instagram-profile-url="$instagramProfileUrl"
    />
@endsection
