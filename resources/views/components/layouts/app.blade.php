@props([
    'title' => null,
    'description' => null,
    'noindex' => false,
    'stickyHeader' => true,
])
@php
    $siteName = \App\Models\Setting::getValue('site_name', 'Sampein');
    $tagline = \App\Models\Setting::getValue('tagline', 'Belajar bareng, sampai bisa.');
    $footerText = \App\Models\Setting::getValue('footer_text', 'Sampein — Belajar bareng, sampai bisa. Platform latihan soal gratis untuk siswa SD & SMP.');
    $whatsapp = \App\Models\Setting::getValue('whatsapp_contact', '');
    $pageTitle = isset($title) ? "{$title} — {$siteName}" : "{$siteName} — {$tagline}";
    $pageDescription = $description ?? 'Platform latihan soal gratis untuk siswa SD dan SMP. Kerjakan soal pilihan ganda & esai, lihat skor langsung, dan pelajari pembahasannya!';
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
    @endif

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $siteName }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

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
            <p class="mt-4 text-sm text-ink/60">&copy; {{ date('Y') }} {{ $siteName }}.id — {{ $tagline }}</p>
        </div>
    </footer>
</body>
</html>
