@props([
    'title' => null,
    'description' => null,
    'noindex' => false,
    'stickyHeader' => true,
    'canonical' => null,
    'ogType' => 'website',
])
@php
    $siteName = \App\Models\Setting::getValue('site_name', 'Sampein');
    $tagline = \App\Models\Setting::getValue('tagline', 'Belajar bareng, sampai bisa.');
    $footerText = \App\Models\Setting::getValue('footer_text', 'Sampein - Belajar bareng, sampai bisa. Platform latihan soal gratis untuk siswa SD & SMP.');
    $whatsapp = \App\Models\Setting::getValue('whatsapp_contact', '');
    $pageTitle = isset($title) ? "{$title} | {$siteName}" : "{$siteName} | {$tagline}";
    $pageDescription = $description ?? 'Platform latihan soal gratis untuk siswa SD dan SMP. Kerjakan soal pilihan ganda dan esai, lihat skor langsung, dan pelajari pembahasannya.';
    $canonicalUrl = $canonical ?? url()->current();
    $ogImage = asset('images/og-sampein.png');

    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => $siteName,
        'url' => url('/'),
        'logo' => asset('images/logo.svg'),
        'description' => $tagline . ' Platform latihan soal online gratis tanpa login untuk siswa SD dan SMP di Indonesia.',
        'areaServed' => 'ID',
    ];

    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $siteName,
        'alternateName' => 'Sampein.id',
        'url' => url('/'),
        'inLanguage' => 'id',
        'description' => $pageDescription,
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if (!empty($noindex))
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        <link rel="canonical" href="{{ $canonicalUrl }}">
    @endif

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="alternate" type="text/plain" title="LLMs.txt" href="{{ route('seo.llms') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @if (empty($noindex))
        <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @stack('structured-data')
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-ink antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-2xl focus:bg-brand focus:px-5 focus:py-3 focus:text-white focus:font-bold">
        Lewati ke konten utama
    </a>

    <header class="{{ $stickyHeader ? 'sticky top-0 z-30 bg-white/95 backdrop-blur' : 'bg-white' }} border-b border-purple-100">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 rounded-2xl py-1 pr-2 transition hover:opacity-90" aria-label="Beranda {{ $siteName }}">
                <img src="{{ asset('images/logo.svg') }}" alt="Logo {{ $siteName }}" class="h-11 w-11 shrink-0">
                <span class="text-2xl sm:text-3xl font-black tracking-tight text-brand-dark">
                    {{ $siteName }}<span class="text-lg sm:text-xl font-extrabold text-purple-400">.id</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden sm:flex items-center gap-4">
                <a href="{{ route('home') }}" class="inline-flex min-h-[48px] items-center rounded-2xl px-4 text-base font-bold text-brand-dark hover:bg-brand-soft transition">
                    Pilih Pelajaran
                </a>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-16 border-t border-purple-100 bg-brand-soft/70">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.svg') }}" alt="" class="h-8 w-8" aria-hidden="true">
                    <p class="text-base text-ink/80">{{ $footerText }}</p>
                </div>
                @if (!empty($whatsapp))
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex min-h-[48px] items-center justify-center rounded-2xl bg-white px-5 py-2 text-base font-bold text-brand border border-purple-200 hover:bg-purple-50 transition">
                        Hubungi Admin via WhatsApp
                    </a>
                @endif
            </div>
            <p class="mt-4 text-sm text-ink/60">&copy; {{ date('Y') }} {{ $siteName }}.id - {{ $tagline }}</p>
        </div>
    </footer>
</body>
</html>
