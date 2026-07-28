<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    @php
        $siteName = \App\Models\Setting::get('site_name', 'Harry Deutscher Reiseleiter Zanzibar');
        $whatsapp = \App\Models\Setting::get('whatsapp_number', '255628256724');
        $colorPrimary = \App\Models\Setting::get('color_primary', '#0E7490');
        $colorSecondary = \App\Models\Setting::get('color_secondary', '#F4B942');
        $colorAccent = \App\Models\Setting::get('color_accent', '#0F172A');
        $defaultDescription = 'Individuelle Sansibar Touren, Tagesausflüge und Insel-Erlebnisse mit einem deutschsprachigen Reiseleiter vor Ort.';
        $pageTitle = trim(($title ?? null) ? $title.' | '.$siteName : $siteName);
        $pageDescription = $description ?? $defaultDescription;
        $ogImage = $ogImage ?? asset('images/og-default.jpg');
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $robots ?? 'index, follow' }}">
    <link rel="canonical" href="{{ url()->current() }}">

    @if (\App\Models\Setting::get('google_site_verification'))
        <meta name="google-site-verification" content="{{ \App\Models\Setting::get('google_site_verification') }}">
    @endif

    <!-- Open Graph -->
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="de_DE">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Instrument+Sans:wght@400;500;600;700&family=Playball&display=swap" rel="stylesheet">

    <!-- Organization / TravelAgency JSON-LD -->
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        '@id' => config('app.url').'/#organization',
        'name' => $siteName,
        'alternateName' => 'Harry Sansibar',
        'url' => config('app.url'),
        'description' => $defaultDescription,
        'telephone' => '+'.$whatsapp,
        'email' => \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Nungwi',
            'addressRegion' => 'Sansibar',
            'addressCountry' => 'TZ',
        ],
        'sameAs' => array_values(array_filter([
            \App\Models\Setting::get('social_instagram'),
            \App\Models\Setting::get('social_facebook'),
            \App\Models\Setting::get('social_tripadvisor'),
        ])),
        'areaServed' => ['@type' => 'Place', 'name' => 'Sansibar, Tansania'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    @stack('schema')

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --zanzibar-primary: {{ $colorPrimary }};
            --zanzibar-secondary: {{ $colorSecondary }};
            --zanzibar-accent: {{ $colorAccent }};
            --zanzibar-bg: {{ \App\Models\Setting::get('color_bg', '#FAFAF8') }};
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
        .font-heading { font-family: 'Playfair Display', serif; }
        .font-script { font-family: 'Playball', cursive; line-height: 1; }

        [data-reveal] { opacity: 0; transform: translateY(28px); transition: opacity .8s cubic-bezier(.16,1,.3,1), transform .8s cubic-bezier(.16,1,.3,1); }
        [data-reveal].is-visible { opacity: 1; transform: translateY(0); }
        [data-reveal="left"] { transform: translateX(-32px); }
        [data-reveal="left"].is-visible { transform: translateX(0); }
        [data-reveal="right"] { transform: translateX(32px); }
        [data-reveal="right"].is-visible { transform: translateX(0); }
        [data-reveal="zoom"] { transform: scale(.92); }
        [data-reveal="zoom"].is-visible { transform: scale(1); }

        /* Glassmorphism header: transparent over the hero, frosted-glass once scrolled */
        #zw-header { background-color: rgba(15,23,42,0); backdrop-filter: blur(0px); }
        #zw-header.is-scrolled { background-color: rgba(255,255,255,.72); backdrop-filter: blur(16px) saturate(160%); -webkit-backdrop-filter: blur(16px) saturate(160%); box-shadow: 0 1px 24px rgba(15,23,42,.08); border-bottom: 1px solid rgba(255,255,255,.4); }
        #zw-header.is-scrolled .zw-nav-link { color: var(--zanzibar-accent); }
        #zw-header.is-scrolled .zw-brand-text { color: var(--zanzibar-accent); }
        #zw-header.is-scrolled .zw-brand-icon { color: var(--zanzibar-primary); }

        /* Gentle floating motion for decorative hero icons */
        @keyframes zw-float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-14px) rotate(4deg); } }
        @keyframes zw-float-slow { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .zw-floating { animation: zw-float 6s ease-in-out infinite; }
        .zw-floating-slow { animation: zw-float-slow 8s ease-in-out infinite; }
        .zw-floating-delay { animation-delay: 1.2s; }
        .zw-floating-delay-2 { animation-delay: 2.4s; }
        @media (prefers-reduced-motion: reduce) { .zw-floating, .zw-floating-slow { animation: none; } }

        /* Shared premium card hover: lift + deepen shadow */
        .zw-card-lift { transition: transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s ease; }
        .zw-card-lift:hover { transform: translateY(-6px); box-shadow: 0 20px 40px -12px rgba(15,23,42,.18); }

        .prose h2 { font-family: 'Playfair Display', serif; margin-top: 1.75rem; font-size: 1.25rem; font-weight: 600; }
        .prose p { margin-bottom: 1rem; line-height: 1.75; }
        .prose ul { margin-bottom: 1rem; list-style: disc; padding-left: 1.25rem; }
        .prose li { margin-bottom: .25rem; }
    </style>

    @stack('head')
</head>
<body class="bg-white text-[#0F172A] antialiased" style="color:var(--zanzibar-accent);">

<!-- ============ HEADER ============ -->
<header id="zw-header" class="fixed inset-x-0 top-0 z-50 transition-all duration-300">
    <div class="mx-auto flex h-18 max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:grid lg:grid-cols-[1fr_auto_1fr] lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 leading-tight">
            <svg class="zw-brand-icon size-9 shrink-0 text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3c-2 2-3 4-3 6.5S10 14 12 15c2-1 3-3 3-5.5S14 5 12 3Z"/><path d="M4 15c2.5 1.5 5 1.5 8 0s5.5-1.5 8 0M4 19c2.5 1.5 5 1.5 8 0s5.5-1.5 8 0"/></svg>
            <span class="zw-brand-text text-white transition-colors">
                <span class="font-script block text-2xl">Harry</span>
                <span class="-mt-1 block text-[9px] font-semibold uppercase tracking-[0.18em] opacity-90">Deutscher Reiseleiter</span>
                <span class="font-script block -mt-0.5 text-base">Sansibar</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex">
            <a href="{{ route('home') }}" class="zw-nav-link inline-flex h-9 items-center px-4 text-sm font-medium text-white/90 transition-colors hover:text-white">Home</a>
            <a href="{{ route('about') }}" class="zw-nav-link inline-flex h-9 items-center px-4 text-sm font-medium text-white/90 transition-colors hover:text-white">Über Harry</a>

            <div class="group relative">
                <button type="button" class="zw-nav-link inline-flex h-9 items-center gap-1 px-4 text-sm font-medium text-white/90 transition-colors hover:text-white">
                    Sansibar Touren
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="invisible absolute left-0 top-full w-56 rounded-xl border border-black/5 bg-white p-2 opacity-0 shadow-xl transition-all duration-150 group-hover:visible group-hover:opacity-100">
                    <a href="{{ route('tours.index') }}" class="block rounded-lg px-3 py-2 text-sm text-[#0F172A] hover:bg-[#0E7490]/10">Alle Touren</a>
                    <a href="{{ route('tours.dayTrips') }}" class="block rounded-lg px-3 py-2 text-sm text-[#0F172A] hover:bg-[#0E7490]/10">Tagesausflüge</a>
                    <a href="{{ route('tours.multiDay') }}" class="block rounded-lg px-3 py-2 text-sm text-[#0F172A] hover:bg-[#0E7490]/10">Mehrtagestouren</a>
                </div>
            </div>

            <a href="{{ route('safaris.redirect') }}" class="zw-nav-link inline-flex h-9 items-center px-4 text-sm font-medium text-white/90 transition-colors hover:text-white">Tansania Safaris</a>
            <a href="{{ route('blog.index') }}" class="zw-nav-link inline-flex h-9 items-center px-4 text-sm font-medium text-white/90 transition-colors hover:text-white">Blog</a>
            <a href="{{ route('contact') }}" class="zw-nav-link inline-flex h-9 items-center px-4 text-sm font-medium text-white/90 transition-colors hover:text-white">Kontakt</a>
        </nav>

        <div class="hidden items-center justify-self-end gap-3 lg:flex">
            <a href="{{ route('wishlist.index') }}" class="zw-nav-link flex size-9 items-center justify-center rounded-full text-white/90 transition-colors hover:text-white" aria-label="Wunschliste">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z"/></svg>
            </a>
            <a href="{{ route('tours.index') }}" class="rounded-full px-6 py-2.5 text-sm font-semibold text-white shadow-lg transition hover:opacity-90" style="background-color:var(--zanzibar-primary);">Touren entdecken</a>
        </div>

        <button id="zw-burger" type="button" class="flex size-10 items-center justify-center rounded-full text-white lg:hidden" aria-label="Menü öffnen">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>
</header>

<!-- Mobile drawer -->
<div id="zw-drawer-overlay" class="fixed inset-0 z-[60] hidden bg-black/50"></div>
<div id="zw-drawer" class="fixed inset-y-0 right-0 z-[70] w-80 max-w-[85vw] translate-x-full bg-white shadow-2xl transition-transform duration-300">
    <div class="flex items-center justify-between border-b border-black/10 px-5 py-4">
        <span class="font-script text-2xl" style="color:var(--zanzibar-accent);">Harry Sansibar</span>
        <button id="zw-drawer-close" type="button" class="flex size-9 items-center justify-center rounded-full hover:bg-black/5" aria-label="Menü schließen">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>
    <nav class="flex flex-col gap-1 overflow-y-auto p-4">
        <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-black/5">Home</a>
        <a href="{{ route('about') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-black/5">Über Harry</a>
        <a href="{{ route('tours.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-black/5">Alle Touren</a>
        <a href="{{ route('tours.dayTrips') }}" class="ml-3 rounded-lg px-3 py-2 text-sm text-[#0F172A]/70 hover:bg-black/5">Tagesausflüge</a>
        <a href="{{ route('tours.multiDay') }}" class="ml-3 rounded-lg px-3 py-2 text-sm text-[#0F172A]/70 hover:bg-black/5">Mehrtagestouren</a>
        <a href="{{ route('safaris.redirect') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-black/5">Tansania Safaris</a>
        <a href="{{ route('blog.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-black/5">Blog</a>
        <a href="{{ route('wishlist.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-black/5">Wunschliste</a>
        <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-black/5">Kontakt</a>
        <a href="{{ route('tours.index') }}" class="mt-4 rounded-full px-6 py-3 text-center text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Touren entdecken</a>
    </nav>
</div>

<!-- ============ MAIN ============ -->
<main>
    @yield('content')
</main>

<!-- ============ FOOTER DIVIDER (reef silhouette) ============ -->
<div class="bg-white">
    <x-reef-divider />
</div>

<!-- ============ FOOTER ============ -->
<footer class="text-white/80" style="background-color:var(--zanzibar-accent);">

    <!-- Contact bar: logo + location / email / phone / whatsapp -->
    <div class="border-b border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-7 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 text-white">
                <svg class="size-8 shrink-0" style="color:var(--zanzibar-secondary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3c-2 2-3 4-3 6.5S10 14 12 15c2-1 3-3 3-5.5S14 5 12 3Z"/><path d="M4 15c2.5 1.5 5 1.5 8 0s5.5-1.5 8 0M4 19c2.5 1.5 5 1.5 8 0s5.5-1.5 8 0"/></svg>
                <span class="font-script text-2xl">Harry Sansibar</span>
            </a>

            <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full text-[#0F172A]" style="background-color:var(--zanzibar-secondary);">
                        <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-white/50">Treffpunkt</p>
                        <p class="text-sm font-semibold text-white">{{ \App\Models\Setting::get('contact_address', 'Nungwi, Sansibar, Tansania') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full text-[#0F172A]" style="background-color:var(--zanzibar-secondary);">
                        <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    </span>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-white/50">E-Mail</p>
                        <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}" class="text-sm font-semibold text-white hover:underline">{{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}</a>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full text-[#0F172A]" style="background-color:var(--zanzibar-secondary);">
                        <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.5 2.1L8 9.7a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.7 2Z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-white/50">Telefon</p>
                        <a href="tel:+{{ $whatsapp }}" class="text-sm font-semibold text-white hover:underline">{{ \App\Models\Setting::get('contact_phone', '+255 628 256 724') }}</a>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full text-[#0F172A]" style="background-color:var(--zanzibar-secondary);">
                        <svg class="size-4.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Zm0 2a8 8 0 0 1 6.6 12.6l-.3.4.7 2.6-2.7-.7-.4.2A8 8 0 1 1 12 4Zm-3 3.7c-.2 0-.5 0-.7.3-.2.3-.9.8-.9 2s.9 2.3 1 2.5c.1.1 1.8 2.8 4.4 3.8 2.2.9 2.6.7 3.1.7.5 0 1.6-.6 1.8-1.3.2-.6.2-1.2.1-1.3-.1-.1-.3-.2-.6-.4-.3-.1-1.6-.8-1.9-.9-.3-.1-.4-.1-.6.1-.2.3-.7.9-.8 1-.2.2-.3.2-.6.1-.3-.1-1.2-.4-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.1.2-.3.2-.5.1-.2 0-.4 0-.5-.1-.1-.6-1.5-.9-2-.2-.5-.4-.4-.6-.4Z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-white/50">WhatsApp</p>
                        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-white hover:underline">Direkt chatten</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trust badges -->
    <div class="border-b border-white/10">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-8 gap-y-3 px-4 py-5 text-xs font-medium text-white/60 sm:px-6 lg:justify-start lg:px-8">
            <span class="flex items-center gap-1.5" style="color:var(--zanzibar-secondary);">
                @for ($i = 0; $i < 5; $i++)
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2Z"/></svg>
                @endfor
                <span class="ml-1 text-white/70">4.9/5 Google Bewertungen</span>
            </span>
            <span>500+ zufriedene Gäste</span>
            <span>100 % sichere Buchung</span>
            <span>Lokaler Experte</span>
            <span>Deutschsprachiger Guide</span>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-5 lg:gap-8">
            <div class="sm:col-span-2 lg:col-span-1">
                <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-white">Über Harry</h3>
                <span class="mt-2 block h-0.5 w-8 rounded-full" style="background-color:var(--zanzibar-secondary);"></span>
                <p class="mt-5 text-sm font-semibold text-white">Harry Deutscher Reiseleiter Sansibar</p>
                <p class="mt-1 text-sm text-white/60">Stone Town, Sansibar, Tansania</p>
                <p class="mt-4 text-sm leading-relaxed text-white/60">{{ $defaultDescription }}</p>
            </div>

            <div>
                <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-white">Schnelllinks</h3>
                <span class="mt-2 block h-0.5 w-8 rounded-full" style="background-color:var(--zanzibar-secondary);"></span>
                <ul class="mt-5 space-y-3.5 text-sm">
                    <li><a href="{{ route('home') }}" class="text-white/60 transition-colors hover:text-white">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-white/60 transition-colors hover:text-white">Über Harry</a></li>
                    <li><a href="{{ route('tours.index') }}" class="text-white/60 transition-colors hover:text-white">Sansibar Touren</a></li>
                    <li><a href="{{ route('safaris.redirect') }}" class="text-white/60 transition-colors hover:text-white">Tansania Safaris</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-white/60 transition-colors hover:text-white">Blog</a></li>
                    <li><a href="{{ route('gallery') }}" class="text-white/60 transition-colors hover:text-white">Galerie</a></li>
                    <li><a href="{{ route('contact') }}" class="text-white/60 transition-colors hover:text-white">Kontakt</a></li>
                    <li><a href="{{ route('home') }}#faq" class="text-white/60 transition-colors hover:text-white">FAQ</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-white">Beliebte Touren</h3>
                <span class="mt-2 block h-0.5 w-8 rounded-full" style="background-color:var(--zanzibar-secondary);"></span>
                <ul class="mt-5 space-y-3.5 text-sm">
                    @php $footerTours = \App\Models\Tour::active()->featured()->orderBy('order')->take(6)->get(['title', 'slug']); @endphp
                    @forelse ($footerTours as $footerTour)
                        <li><a href="{{ route('tours.show', $footerTour->slug) }}" class="text-white/60 transition-colors hover:text-white">{{ $footerTour->title }}</a></li>
                    @empty
                        <li><a href="{{ route('tours.index') }}" class="text-white/60 transition-colors hover:text-white">Alle Touren ansehen</a></li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-white">Newsletter</h3>
                <span class="mt-2 block h-0.5 w-8 rounded-full" style="background-color:var(--zanzibar-secondary);"></span>
                <p class="mt-5 text-sm text-white/60">Bleiben Sie informiert &ndash; Reise-Tipps &amp; exklusive Angebote.</p>
                <form action="{{ route('newsletter.store') }}" method="POST" class="mt-4 flex flex-col gap-2">
                    @csrf
                    <div class="flex overflow-hidden rounded-full bg-white/10 ring-1 ring-white/10 transition-shadow focus-within:shadow-[0_0_0_4px_rgba(244,185,66,.18)] focus-within:ring-2" style="--tw-ring-color:var(--zanzibar-secondary);">
                        <input type="email" name="email" required placeholder="Ihre E-Mail-Adresse"
                               class="w-full min-w-0 bg-transparent px-4 py-2.5 text-sm text-white placeholder:text-white/40 focus:outline-none">
                    </div>
                    <button type="submit"
                            class="rounded-full px-4 py-2.5 text-sm font-semibold text-[#0F172A] transition-transform hover:scale-[1.02]" style="background-color:var(--zanzibar-secondary);">
                        Anmelden
                    </button>
                    <p class="text-xs text-white/40">Wir schützen Ihre Daten und versenden keinen Spam.</p>
                </form>
            </div>

            <div>
                <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-white">Kontakt</h3>
                <span class="mt-2 block h-0.5 w-8 rounded-full" style="background-color:var(--zanzibar-secondary);"></span>
                <ul class="mt-5 space-y-3.5 text-sm text-white/60">
                    <li><a href="tel:+{{ $whatsapp }}" class="transition-colors hover:text-white">{{ \App\Models\Setting::get('contact_phone', '+255 628 256 724') }}</a></li>
                    <li><a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-white">WhatsApp Chat</a></li>
                    <li><a href="mailto:{{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}" class="transition-colors hover:text-white">{{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}</a></li>
                    <li>{{ \App\Models\Setting::get('contact_address', 'Nungwi, Sansibar, Tansania') }}</li>
                    <li>{{ \App\Models\Setting::get('business_hours', 'Mo–So 08:00–19:00 Uhr') }}</li>
                </ul>

                <h4 class="mt-6 text-xs font-semibold uppercase tracking-wider text-white/50">Folgen Sie uns</h4>
                <div class="mt-3 flex flex-wrap gap-2.5">
                    @if (\App\Models\Setting::get('social_facebook'))
                        <a href="{{ \App\Models\Setting::get('social_facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex size-8 items-center justify-center rounded-full bg-white/10 transition-all hover:scale-110 hover:bg-white/20">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z"/></svg>
                        </a>
                    @endif
                    @if (\App\Models\Setting::get('social_instagram'))
                        <a href="{{ \App\Models\Setting::get('social_instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="flex size-8 items-center justify-center rounded-full bg-white/10 transition-all hover:scale-110 hover:bg-white/20">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                        </a>
                    @endif
                    @if (\App\Models\Setting::get('social_tiktok'))
                        <a href="{{ \App\Models\Setting::get('social_tiktok') }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="flex size-8 items-center justify-center rounded-full bg-white/10 transition-all hover:scale-110 hover:bg-white/20">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18a4 4 0 1 0 4-4V3h3a5 5 0 0 0 5 5"/></svg>
                        </a>
                    @endif
                    @if (\App\Models\Setting::get('social_youtube'))
                        <a href="{{ \App\Models\Setting::get('social_youtube') }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="flex size-8 items-center justify-center rounded-full bg-white/10 transition-all hover:scale-110 hover:bg-white/20">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9v6l5-3Z" fill="currentColor" stroke="none"/></svg>
                        </a>
                    @endif
                    @if (\App\Models\Setting::get('social_linkedin'))
                        <a href="{{ \App\Models\Setting::get('social_linkedin') }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="flex size-8 items-center justify-center rounded-full bg-white/10 text-[10px] font-bold transition-all hover:scale-110 hover:bg-white/20">in</a>
                    @endif
                    @if (\App\Models\Setting::get('social_tripadvisor'))
                        <a href="{{ \App\Models\Setting::get('social_tripadvisor') }}" target="_blank" rel="noopener noreferrer" aria-label="TripAdvisor" class="flex size-8 items-center justify-center rounded-full bg-white/10 text-[10px] font-bold transition-all hover:scale-110 hover:bg-white/20">TA</a>
                    @endif
                    <a href="https://search.google.com/local/writereview?placeid={{ \App\Models\Setting::get('google_review_url', '') }}" target="_blank" rel="noopener noreferrer" aria-label="Google Rezension" class="flex size-8 items-center justify-center rounded-full bg-white/10 transition-all hover:scale-110 hover:bg-white/20">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2Z"/></svg>
                    </a>
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="flex size-8 items-center justify-center rounded-full bg-white/10 transition-all hover:scale-110 hover:bg-white/20">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.5 2.1L8 9.7a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.7 2Z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-14 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 border-t border-white/10 pt-8 text-sm text-white/50">
            <a href="{{ route('legal.impressum') }}" class="transition-colors hover:text-white">Impressum</a>
            <a href="{{ route('legal.datenschutz') }}" class="transition-colors hover:text-white">Datenschutz</a>
            <a href="{{ route('legal.cookies') }}" class="transition-colors hover:text-white">Cookie-Richtlinie</a>
            <a href="{{ route('legal.agb') }}" class="transition-colors hover:text-white">AGB</a>
        </div>

        <div class="mt-6 flex flex-col items-center justify-between gap-6 border-t border-white/10 pt-6 text-sm text-white/50 sm:flex-row">
            <p>© {{ date('Y') }} {{ $siteName }}. Alle Rechte vorbehalten.</p>
            <div class="flex flex-wrap items-center justify-center gap-2">
                @foreach (['M-Pesa', 'Tigo Pesa', 'Airtel Money', 'HaloPesa', 'PayPal', 'Visa', 'Mastercard'] as $pm)
                    <span class="rounded-md border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-medium text-white/60">{{ $pm }}</span>
                @endforeach
            </div>
        </div>
    </div>
</footer>

<!-- ============ FLOATING WHATSAPP ============ -->
<a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Hallo Harry! Ich interessiere mich für eine Sansibar Tour und hätte gerne mehr Informationen.') }}"
   target="_blank" rel="noopener noreferrer" aria-label="Über WhatsApp kontaktieren"
   class="fixed bottom-6 right-6 z-40 flex size-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg shadow-black/20 transition hover:scale-105">
    <span class="absolute inset-0 animate-ping rounded-full bg-[#25D366] opacity-40"></span>
    <svg class="relative size-7" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Zm0 2a8 8 0 0 1 6.6 12.6l-.3.4.7 2.6-2.7-.7-.4.2A8 8 0 1 1 12 4Zm-3 3.7c-.2 0-.5 0-.7.3-.2.3-.9.8-.9 2s.9 2.3 1 2.5c.1.1 1.8 2.8 4.4 3.8 2.2.9 2.6.7 3.1.7.5 0 1.6-.6 1.8-1.3.2-.6.2-1.2.1-1.3-.1-.1-.3-.2-.6-.4-.3-.1-1.6-.8-1.9-.9-.3-.1-.4-.1-.6.1-.2.3-.7.9-.8 1-.2.2-.3.2-.6.1-.3-.1-1.2-.4-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.1.2-.3.2-.5.1-.2 0-.4 0-.5-.1-.1-.6-1.5-.9-2-.2-.5-.4-.4-.6-.4Z"/></svg>
</a>

<!-- ============ COOKIE CONSENT BANNER ============ -->
<div id="zw-cookie-banner" class="fixed inset-x-0 bottom-0 z-[100] hidden border-t border-black/10 bg-white/95 p-4 backdrop-blur-sm sm:p-6">
    <div class="mx-auto flex max-w-7xl flex-col items-start gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
            <svg class="mt-0.5 size-5 shrink-0" style="color:var(--zanzibar-primary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="9" cy="10" r="1"/><circle cx="14" cy="8" r="1"/><circle cx="15" cy="14" r="1"/></svg>
            <p class="text-sm text-[#0F172A]/80">
                Wir verwenden Cookies, um unsere Website zu verbessern und die Nutzung zu analysieren. Details finden Sie in unserer
                <a href="{{ route('legal.cookies') }}" class="underline underline-offset-2 hover:text-[color:var(--zanzibar-primary)]">Cookie-Richtlinie</a>.
            </p>
        </div>
        <div class="flex w-full shrink-0 gap-2 sm:w-auto">
            <button type="button" id="zw-cookie-reject" class="flex-1 rounded-full border border-black/15 px-5 py-2.5 text-sm font-semibold sm:flex-none">Nur notwendige</button>
            <button type="button" id="zw-cookie-accept" class="flex-1 rounded-full px-5 py-2.5 text-sm font-semibold text-white sm:flex-none" style="background-color:var(--zanzibar-primary);">Alle akzeptieren</button>
        </div>
    </div>
</div>

@stack('scripts')

<script>
(function () {
    // ---- Header scroll state ----
    var header = document.getElementById('zw-header');
    var onScroll = function () {
        if (window.scrollY > 24) header.classList.add('is-scrolled');
        else header.classList.remove('is-scrolled');
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // ---- Mobile drawer ----
    var burger = document.getElementById('zw-burger');
    var drawer = document.getElementById('zw-drawer');
    var overlay = document.getElementById('zw-drawer-overlay');
    var closeBtn = document.getElementById('zw-drawer-close');
    function openDrawer() {
        drawer.classList.remove('translate-x-full');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeDrawer() {
        drawer.classList.add('translate-x-full');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
    }
    burger && burger.addEventListener('click', openDrawer);
    closeBtn && closeBtn.addEventListener('click', closeDrawer);
    overlay && overlay.addEventListener('click', closeDrawer);

    // ---- Fade-in-on-scroll reveal ----
    var revealEls = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealEls.length) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        revealEls.forEach(function (el) { io.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }

    // ---- Cookie consent ----
    var STORAGE_KEY = 'harry-zanzibar-cookie-consent';
    var banner = document.getElementById('zw-cookie-banner');
    var acceptBtn = document.getElementById('zw-cookie-accept');
    var rejectBtn = document.getElementById('zw-cookie-reject');

    function getConsent() {
        try {
            var raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (e) { return null; }
    }
    function saveConsent(state) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
            document.cookie = STORAGE_KEY + '=' + encodeURIComponent(JSON.stringify(state)) + ';path=/;max-age=31536000;SameSite=Lax';
        } catch (e) {}
        window.dispatchEvent(new CustomEvent('cookie-consent-change', { detail: state }));
    }

    var existing = getConsent();
    if (existing === null) {
        banner.classList.remove('hidden');
    } else {
        loadGatedScripts(existing);
    }

    acceptBtn && acceptBtn.addEventListener('click', function () {
        var state = { analytics: true, marketing: true };
        saveConsent(state);
        banner.classList.add('hidden');
        loadGatedScripts(state);
    });
    rejectBtn && rejectBtn.addEventListener('click', function () {
        var state = { analytics: false, marketing: false };
        saveConsent(state);
        banner.classList.add('hidden');
    });

    // ---- Gated analytics / marketing scripts ----
    function loadGatedScripts(consent) {
        if (!consent) return;

        var ga4 = @json(\App\Models\Setting::get('ga4_id', ''));
        var gtm = @json(\App\Models\Setting::get('gtm_id', ''));
        var msClarity = @json(\App\Models\Setting::get('ms_clarity_id', ''));
        var metaPixel = @json(\App\Models\Setting::get('meta_pixel_id', ''));
        var googleAds = @json(\App\Models\Setting::get('google_ads_id', ''));
        var tiktokPixel = @json(\App\Models\Setting::get('tiktok_pixel_id', ''));
        var pinterestTag = @json(\App\Models\Setting::get('pinterest_tag_id', ''));

        if (consent.analytics) {
            if (ga4) {
                var s1 = document.createElement('script');
                s1.async = true;
                s1.src = 'https://www.googletagmanager.com/gtag/js?id=' + ga4;
                document.head.appendChild(s1);
                window.dataLayer = window.dataLayer || [];
                function gtag(){ dataLayer.push(arguments); }
                gtag('js', new Date());
                gtag('config', ga4);
            }
            if (gtm) {
                var s2 = document.createElement('script');
                s2.innerHTML = '(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({"gtm.start":new Date().getTime(),event:"gtm.js"});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!="dataLayer"?"&l="+l:"";j.async=true;j.src="https://www.googletagmanager.com/gtm.js?id="+i+dl;f.parentNode.insertBefore(j,f);})(window,document,"script","dataLayer","' + gtm + '");';
                document.head.appendChild(s2);
            }
            if (msClarity) {
                var s3 = document.createElement('script');
                s3.innerHTML = '(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window, document, "clarity", "script", "' + msClarity + '");';
                document.head.appendChild(s3);
            }
        }

        if (consent.marketing) {
            if (metaPixel) {
                var s4 = document.createElement('script');
                s4.innerHTML = '!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version="2.0";n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,"script","https://connect.facebook.net/en_US/fbevents.js");fbq("init","' + metaPixel + '");fbq("track","PageView");';
                document.head.appendChild(s4);
            }
            if (googleAds) {
                var s5 = document.createElement('script');
                s5.async = true;
                s5.src = 'https://www.googletagmanager.com/gtag/js?id=' + googleAds;
                document.head.appendChild(s5);
            }
            if (tiktokPixel) {
                var s6 = document.createElement('script');
                s6.innerHTML = '!function (w, d, t) {w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.load=function(e){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{};ttq._i[e]=[];ttq._t=ttq._t||{};ttq._t[e]=+new Date;var o=d.createElement("script");o.type="text/javascript";o.async=!0;o.src=i+"?sdkid="+e;var a=d.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};ttq.load("' + tiktokPixel + '");}(window, document, "ttq");';
                document.head.appendChild(s6);
            }
            if (pinterestTag) {
                var s7 = document.createElement('script');
                s7.innerHTML = '!function(e){if(!window.pintrk){window.pintrk=function(){window.pintrk.queue.push(Array.prototype.slice.call(arguments))};var n=window.pintrk;n.queue=[],n.version="3.0";var t=document.createElement("script");t.async=!0,t.src=e;var r=document.getElementsByTagName("script")[0];r.parentNode.insertBefore(t,r)}}("https://s.pinimg.com/ct/core.js");pintrk("load","' + pinterestTag + '");pintrk("page");';
                document.head.appendChild(s7);
            }
        }
    }
})();
</script>
</body>
</html>
