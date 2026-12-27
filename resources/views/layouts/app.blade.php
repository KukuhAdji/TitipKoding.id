<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'TitipKoding.id | Titip Kodingnya, Beres Tugasnya!' }}</title>
    <meta name="description" content="{{ $description ?? 'Software house independen untuk bantuan tugas koding kuliah dan sekolah, project web dan mobile UTS/UAS/skripsi, hingga website usaha. Mulai dari Rp25.000.' }}">
    <meta name="theme-color" content="#050914">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="TitipKoding.id">
    <meta property="og:title" content="TitipKoding.id | Titip Kodingnya, Beres Tugasnya!">
    <meta property="og:description" content="Bantuan tugas koding, project kuliah, sampai website usaha. Mulai dari Rp25.000, konsultasi dulu lewat DM Instagram @TitipKoding.id.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/og-titipkoding.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="TitipKoding.id | Titip Kodingnya, Beres Tugasnya!">
    <meta name="twitter:description" content="Bantuan tugas koding, project kuliah, sampai website usaha. Mulai dari Rp25.000.">
    <meta name="twitter:image" content="{{ asset('images/og-titipkoding.png') }}">

    <link rel="preload" href="{{ asset('fonts/PlusJakartaSans.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cosmos text-star font-sans antialiased selection:bg-cyan selection:text-cosmos">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <div class="cosmos-nebula" aria-hidden="true"></div>
    <canvas id="starfield-canvas" class="fixed inset-0 z-0 pointer-events-none" aria-hidden="true"></canvas>

    <div class="relative z-10 flex min-h-screen flex-col">
        @yield('content')
    </div>
</body>
</html>
