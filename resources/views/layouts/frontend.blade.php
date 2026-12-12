<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    @php
        $siteName = \App\Models\Setting::get('site_name', 'Harry Deutscher Reiseleiter Zanzibar');
        $whatsapp = \App\Models\Setting::get('whatsapp_number', '255628256724');
        $colorPrimary = \App\Models\Setting::get('color_primary', '#1F4D3A');
        $colorPrimaryLight = \App\Models\Setting::get('color_primary_light', '#2D6B52');
        $colorSecondary = \App\Models\Setting::get('color_secondary', '#D4A017');
        $colorSecondaryLight = \App\Models\Setting::get('color_secondary_light', '#E8B84B');
        $colorAccent = \App\Models\Setting::get('color_accent', '#1A1A1A');
        $colorSand = \App\Models\Setting::get('color_sand', '#E9DFC8');
        $defaultDescription = 'Individuelle Sansibar Touren, Tagesausflüge und Insel-Erlebnisse mit einem deutschsprachigen Reiseleiter vor Ort.';
        // Append the site name only when the page title does not already carry
        // the brand. Every tour's stored meta_title ends with "| Harry Sansibar",
        // so the old unconditional concatenation produced
        // "… | Harry Sansibar | Harry Deutscher Reiseleiter Zanzibar" — 110+
        // characters, truncated mid-brand in Google.
        $pageTitle = trim($title ?? '');
        if ($pageTitle === '') {
            $pageTitle = $siteName;
        } elseif (stripos($pageTitle, 'Harry') === false) {
            $pageTitle .= ' | '.$siteName;
        }
        $pageDescription = $description ?? $defaultDescription;
        $ogImage = $ogImage ?? asset('images/og-default.jpg');
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @isset($keywords)
        <meta name="keywords" content="{{ $keywords }}">
    @endisset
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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Organization / TravelAgency JSON-LD -->
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        '@id' => config('app.url').'/#organization',
        'name' => $siteName,
        'alternateName' => 'Harry Sansibar',
        'url' => config('app.url'),
        // Google uses this for the knowledge panel / rich results.
        'logo' => asset('images/logo.png'),
        'image' => asset('images/icon-512.png'),
        'description' => $defaultDescription,
        'telephone' => '+'.$whatsapp,
        'email' => \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com'),
        // No street address is published: there is no public office. Stating a
        // private location as a business address would be inaccurate, and
        // inaccurate address data in schema can harm local search trust.
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Sansibar',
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
            --zanzibar-primary-light: {{ $colorPrimaryLight }};
            --zanzibar-secondary: {{ $colorSecondary }};
            --zanzibar-secondary-light: {{ $colorSecondaryLight }};
            --zanzibar-accent: {{ $colorAccent }};
            --zanzibar-sand: {{ $colorSand }};
            --zanzibar-bg: {{ \App\Models\Setting::get('color_bg', '#FAF8F1') }};
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Montserrat', ui-sans-serif, system-ui, sans-serif; }
        .font-heading { font-family: 'Cormorant Garamond', serif; }
        .font-script { font-family: 'Cormorant Garamond', serif; font-style: italic; font-weight: 500; line-height: 1; }

        /* ══ HORIZONTAL OVERFLOW GUARD ═══════════════════════════════
           The reveal animations below slide elements 32px left/right before
           they animate in, so anything sitting at the edge of the viewport
           pushes the document 32px wider and the page gets a horizontal
           scrollbar on mobile.

           MUST be `clip`, not `hidden`. Per spec, `overflow-x: hidden` forces
           the other axis to compute to `auto`, which turns the element into a
           scroll container and silently breaks `position: sticky` — the
           booking sidebar on the tour pages relies on it. `clip` blocks the
           horizontal scroll without creating a scroll container.

           Both html and body need it: the viewport takes its overflow from
           html, so setting it on body alone does not reliably clip. */
        html { overflow-x: clip; }
        body { overflow-x: clip; max-width: 100%; }

        /* Media can still blow out a container on its own. */
        img, video, iframe, svg, canvas { max-width: 100%; }
        img, video { height: auto; }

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

        /* Logo swap: white over the transparent hero header, full colour once
           the header becomes solid. Both are stacked in the same grid cell so
           the swap causes no layout shift. */
        /* Sizes are set here, not with Tailwind height utilities: the build
           purges classes that nothing used before, and `h-11` was absent from
           the compiled CSS, so the logo fell back to its intrinsic 120px and
           dominated the 72px header. Explicit CSS in this inline block always
           ships. */
        .zw-brand { display: grid; align-items: center; }
        .zw-brand-logo {
            grid-area: 1 / 1;
            height: 38px;
            width: auto;
            transition: opacity .3s ease;
        }
        @media (min-width: 640px) { .zw-brand-logo { height: 44px; } }
        .zw-brand-logo--dark { opacity: 0; }
        #zw-header.is-scrolled .zw-brand-logo--light { opacity: 0; }
        #zw-header.is-scrolled .zw-brand-logo--dark { opacity: 1; }

        .zw-footer-logo { height: 44px; width: auto; }

        /* ── Page hero band ───────────────────────────────────────────────
           For pages that would otherwise open on a light background, where the
           transparent header's white logo and navigation become unreadable.
           Top padding clears the 72px fixed header. */
        .zw-page-hero {
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: 20rem;
            padding: 9rem 0 3rem;
            overflow: hidden;
            isolation: isolate;
        }
        @media (min-width: 768px) {
            .zw-page-hero { min-height: 24rem; padding: 11rem 0 4rem; }
        }
        .zw-page-hero-img {
            position: absolute; inset: 0; z-index: -2;
            width: 100%; height: 100%;
            object-fit: cover; object-position: center 40%;
        }
        /* Darkest at the top, where the header sits. */
        .zw-page-hero-scrim {
            position: absolute; inset: 0; z-index: -1;
            background: linear-gradient(180deg, rgba(10,25,41,.74) 0%, rgba(10,25,41,.26) 42%, rgba(10,25,41,.58) 100%);
        }
        .zw-page-hero-tint {
            position: absolute; inset: 0; z-index: -1;
            background: linear-gradient(120deg, color-mix(in srgb, var(--zanzibar-accent) 38%, transparent), transparent 58%);
        }
        .zw-page-hero-inner { position: relative; width: 100%; }
        .zw-page-hero-eyebrow {
            display: inline-block;
            font-size: .75rem; font-weight: 700;
            letter-spacing: .22em; text-transform: uppercase;
            color: var(--zanzibar-secondary);
            margin-bottom: .75rem;
        }
        .zw-page-hero-title {
            font-size: clamp(2rem, 5vw, 3.25rem);
            font-weight: 600; line-height: 1.1;
            color: #fff;
            text-shadow: 0 2px 18px rgba(0,0,0,.35);
        }
        .zw-page-hero-sub {
            margin-top: 1rem; max-width: 40rem;
            font-size: 1.0625rem; line-height: 1.7;
            color: rgba(255,255,255,.88);
        }

        .zw-drawer-logo { height: 34px; width: auto; }
        #zw-header.is-scrolled .zw-brand-icon { color: var(--zanzibar-primary); }

        /* Gentle floating motion for decorative hero icons */
        @keyframes zw-float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-14px) rotate(4deg); } }
        @keyframes zw-float-slow { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .zw-floating { animation: zw-float 6s ease-in-out infinite; }
        .zw-floating-slow { animation: zw-float-slow 8s ease-in-out infinite; }
        .zw-floating-delay { animation-delay: 1.2s; }
        .zw-floating-delay-2 { animation-delay: 2.4s; }

        /* Hero scroll-cue bounce */
        @keyframes zw-bounce { 0%, 100% { transform: translateY(0); opacity: .6; } 50% { transform: translateY(8px); opacity: 1; } }
        .zw-bounce { animation: zw-bounce 2s ease-in-out infinite; }

        @media (prefers-reduced-motion: reduce) { .zw-floating, .zw-floating-slow, .zw-bounce { animation: none; } }

        /* Hide scrollbar on horizontal snap-scroll strips while staying scrollable */
        .zw-scrollbar-hide { scrollbar-width: none; -ms-overflow-style: none; }
        .zw-scrollbar-hide::-webkit-scrollbar { display: none; }

        /* Hero: hand-written CSS (not Tailwind utilities) so full-viewport
           sizing and the scroll-cue's bottom offset always work even before
           a fresh asset build picks up newer utility classes. */
        .zw-hero { position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden; height: 100vh; height: 100dvh; }
        .zw-hero-scroll-cue { position: absolute; left: 50%; bottom: 1.75rem; transform: translateX(-50%); z-index: 20; }
        @media (min-width: 640px) { .zw-hero-scroll-cue { bottom: 6rem; } }

        /* Shared premium card hover: lift + deepen shadow */
        .zw-card-lift { transition: transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s ease; }
        .zw-card-lift:hover { transform: translateY(-6px); box-shadow: 0 20px 40px -12px rgba(15,23,42,.18); }

        /* ── CTA BUTTONS ──────────────────────────────────────────────
           Hand-written pill buttons. Border widths and pill radii live
           here rather than in Tailwind utilities so outline variants can
           never render border-less regardless of the asset build. */
        .zw-cta { display: inline-flex; align-items: center; justify-content: center; gap: .55rem;
                  padding: .9rem 2rem; min-height: 3rem; border-radius: 999px;
                  border: 2px solid transparent; font-family: 'Montserrat', sans-serif;
                  font-size: .72rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase;
                  text-decoration: none; cursor: pointer; white-space: nowrap; text-align: center;
                  transition: transform .3s cubic-bezier(.16,1,.3,1), box-shadow .3s ease,
                              background-color .3s ease, border-color .3s ease, color .3s ease; }
        .zw-cta:hover { transform: translateY(-3px); }
        .zw-cta:active { transform: translateY(-1px); }
        .zw-cta svg { width: 14px; height: 14px; flex: none; }

        .zw-cta-solid   { background: var(--zanzibar-primary); border-color: var(--zanzibar-primary); color: #fff;
                          box-shadow: 0 10px 26px -12px rgba(0,0,0,.55); }
        .zw-cta-solid:hover { background: var(--zanzibar-accent); border-color: var(--zanzibar-accent);
                          box-shadow: 0 18px 34px -14px rgba(0,0,0,.6); }

        .zw-cta-gold    { background: var(--zanzibar-secondary); border-color: var(--zanzibar-secondary);
                          color: var(--zanzibar-accent); box-shadow: 0 10px 26px -12px rgba(0,0,0,.45); }
        .zw-cta-gold:hover { background: #fff; border-color: #fff; }

        .zw-cta-outline { background: transparent; border-color: rgba(0,0,0,.22); color: var(--zanzibar-accent); }
        .zw-cta-outline:hover { background: var(--zanzibar-accent); border-color: var(--zanzibar-accent); color: #fff; }

        /* On light-on-dark sections */
        .zw-cta-ghost   { background: transparent; border-color: rgba(255,255,255,.65); color: #fff; }
        .zw-cta-ghost:hover { background: #fff; border-color: #fff; color: var(--zanzibar-accent); }

        /* Stacked and full-width on phones, centred row from sm up. */
        .zw-cta-row { display: flex; flex-direction: column; align-items: stretch; gap: .75rem; }
        @media (min-width: 640px) {
            .zw-cta-row { flex-direction: row; align-items: center; justify-content: center; gap: 1rem; }
            .zw-cta-row > .zw-cta { flex: 0 0 auto; }
        }

        /* ── TOUR CARD ────────────────────────────────────────────────
           Hand-written so the card renders identically on every page
           that uses the tour-card component, independent of the
           Tailwind build. */
        .zw-tc { display: flex; flex-direction: column; height: 100%; overflow: hidden;
                 background: #fff; border-radius: 1rem; box-shadow: 0 2px 20px rgba(0,0,0,.08);
                 transition: transform .4s cubic-bezier(.25,.46,.45,.94), box-shadow .4s ease; }
        .zw-tc:hover { transform: translateY(-8px); box-shadow: 0 20px 50px rgba(0,0,0,.14); }

        .zw-tc-media { position: relative; height: 15rem; flex: none; overflow: hidden;
                       background: color-mix(in srgb, var(--zanzibar-primary) 8%, #fff); }
        .zw-tc-media img { width: 100%; height: 100%; object-fit: cover; display: block;
                           transition: transform .6s ease; }
        .zw-tc:hover .zw-tc-media img { transform: scale(1.06); }

        .zw-tc-price-tag { position: absolute; top: .875rem; left: .875rem; z-index: 2;
                           padding: .35rem .85rem; border-radius: 999px; font-size: .75rem;
                           font-weight: 700; color: #fff; background: var(--zanzibar-accent); white-space: nowrap; }
        .zw-tc-price-tag span { color: var(--zanzibar-secondary); }
        .zw-tc-badge { position: absolute; top: .875rem; right: .875rem; z-index: 2;
                       padding: .3rem .75rem; border-radius: 999px; font-size: .7rem; font-weight: 700;
                       background: var(--zanzibar-secondary); color: var(--zanzibar-accent); }

        .zw-tc-body { display: flex; flex-direction: column; flex: 1 1 auto; padding: 1.375rem 1.5rem; }
        .zw-tc-meta { display: flex; align-items: center; gap: .875rem; margin-bottom: .625rem; min-height: 1rem; }
        .zw-tc-cat { font-size: .625rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase;
                     color: var(--zanzibar-primary); white-space: nowrap; }
        .zw-tc-dur { display: inline-flex; align-items: center; gap: .3rem; font-size: .6875rem;
                     color: rgba(15,23,42,.5); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .zw-tc-dur svg { width: 12px; height: 12px; flex: none; }

        .zw-tc-title { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; font-weight: 700;
                       line-height: 1.25; color: var(--zanzibar-accent); }
        .zw-tc-title a { color: inherit; text-decoration: none; transition: color .25s ease; }
        .zw-tc:hover .zw-tc-title a { color: var(--zanzibar-primary); }

        .zw-tc-excerpt { margin-top: .5rem; font-size: .8125rem; line-height: 1.6; color: rgba(15,23,42,.55);
                         display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

        .zw-tc-foot { display: flex; align-items: flex-end; justify-content: space-between; gap: .75rem;
                      margin-top: auto; padding-top: 1rem; border-top: 1px solid rgba(0,0,0,.07); }
        .zw-tc-from { font-size: .625rem; letter-spacing: .06em; text-transform: uppercase; color: rgba(15,23,42,.45); }
        .zw-tc-amount { font-family: 'Cormorant Garamond', serif; font-size: 1.65rem; font-weight: 700;
                        line-height: 1.1; color: var(--zanzibar-primary); }
        .zw-tc-amount small { font-family: 'Montserrat', sans-serif; font-size: .7rem; font-weight: 500;
                              color: rgba(15,23,42,.45); margin-left: .1rem; }

        .zw-tc-btn { display: inline-flex; align-items: center; gap: .4rem; flex: none;
                     padding: .55rem 1.1rem; border: 1.5px solid rgba(0,0,0,.12); border-radius: 999px;
                     font-size: .6875rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
                     color: var(--zanzibar-accent); text-decoration: none; white-space: nowrap;
                     transition: background .25s ease, border-color .25s ease, color .25s ease; }
        .zw-tc-btn svg { width: 12px; height: 12px; flex: none; }
        .zw-tc-btn:hover, .zw-tc:hover .zw-tc-btn { background: var(--zanzibar-primary);
                     border-color: var(--zanzibar-primary); color: #fff; }

        .prose h2 { font-family: 'Playfair Display', serif; margin-top: 1.75rem; font-size: 1.25rem; font-weight: 600; }
        .prose p { margin-bottom: 1rem; line-height: 1.75; }
        .prose ul { margin-bottom: 1rem; list-style: disc; padding-left: 1.25rem; }
        .prose li { margin-bottom: .25rem; }

        /* ---- Site-wide luxury motion system ---- */

        /* Whole-page fade transition: fades in on load, fades out just before
           navigating away so every route change feels like one continuous,
           considered motion instead of a hard cut. */
        body { opacity: 0; transition: opacity .38s cubic-bezier(.4,0,.2,1); }
        body.zw-loaded { opacity: 1; }
        body.zw-leaving { opacity: 0; }
        @media (prefers-reduced-motion: reduce) {
            body { opacity: 1; transition: none; }
        }
        /* Safety net: .zw-loaded is added by JS. Without this, a blocked or
           failed script leaves every page as a blank white screen. */
        @media (scripting: none) {
            body { opacity: 1; transition: none; }
        }

        /* Parallax hero media: a background image/element that drifts slower
           than scroll for a subtle sense of depth. JS updates --zw-parallax-y. */
        [data-parallax] { transform: translateY(calc(var(--zw-parallax-y, 0) * 1px)); will-change: transform; }
        @media (prefers-reduced-motion: reduce) {
            [data-parallax] { transform: none !important; }
        }

        /* Refined hover sweep for inline text links */
        .zw-link-sweep { position: relative; }
        .zw-link-sweep::after {
            content: ''; position: absolute; left: 0; right: 100%; bottom: -2px; height: 1px;
            background: currentColor; transition: right .32s cubic-bezier(.16,1,.3,1);
        }
        .zw-link-sweep:hover::after { right: 0; }

        /* Primary CTA hover: gentle lift + soft glow, no bounce */
        .zw-btn { transition: transform .3s cubic-bezier(.16,1,.3,1), box-shadow .3s ease, opacity .3s ease; }
        .zw-btn:hover { transform: translateY(-3px); box-shadow: 0 14px 28px -10px rgba(15,23,42,.28); }
        .zw-btn:active { transform: translateY(-1px); }

        /* Image zoom-on-hover for hero/media panels */
        .zw-media-zoom { overflow: hidden; }
        .zw-media-zoom img { transition: transform .7s cubic-bezier(.16,1,.3,1); }
        .zw-media-zoom:hover img { transform: scale(1.06); }

        /* Section eyebrow underline accent, used across page headers */
        .zw-eyebrow { position: relative; padding-bottom: .5rem; }
        .zw-eyebrow::after { content: ''; position: absolute; left: 0; bottom: 0; width: 2.5rem; height: 2px; background: var(--zanzibar-secondary); border-radius: 999px; }
    </style>

    {{-- Second safety net for browsers without `@media (scripting: none)`. --}}
    <noscript><style>body { opacity: 1 !important; transition: none !important; }</style></noscript>

    @stack('head')
    @include('partials.tracking')
    {{-- Favicon set. The site previously declared none at all, so browsers
         fell back to a default globe and the tab was unbranded. Built from the
         circular mark; the .ico carries 16/32/48px for older browsers. --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#1B3A5C">

</head>
<body class="bg-white text-[#0F172A] antialiased" style="color:var(--zanzibar-accent);">

<!-- ============ HEADER ============ -->
<header id="zw-header" class="fixed inset-x-0 top-0 z-50 transition-all duration-300">
    <div class="mx-auto flex h-18 max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:grid lg:grid-cols-[1fr_auto_1fr] lg:px-8">
        <a href="{{ route('home') }}" class="zw-brand leading-tight" aria-label="{{ $siteName }} – Startseite">
            {{-- Two files rather than a CSS filter: the mark is multi-colour, so
                 filtering it to white would flatten the palm, sun and sea. The
                 white version shows over the hero, the full-colour one once the
                 header turns solid on scroll. --}}
            <img src="{{ asset('images/logo-white.png') }}" srcset="{{ asset('images/logo-white.png') }} 1x"
                 alt="{{ $siteName }}" class="zw-brand-logo zw-brand-logo--light" width="350" height="120" fetchpriority="high">
            <img src="{{ asset('images/logo.png') }}" srcset="{{ asset('images/logo@2x.png') }} 2x"
                 alt="" aria-hidden="true" class="zw-brand-logo zw-brand-logo--dark" width="350" height="120">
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
                    <a href="{{ route('tours.index') }}" class="block rounded-lg px-3 py-2 text-sm text-[#0F172A] hover:bg-black/5">Alle Touren</a>
                    <a href="{{ route('tours.dayTrips') }}" class="block rounded-lg px-3 py-2 text-sm text-[#0F172A] hover:bg-black/5">Tagesausflüge</a>
                    <a href="{{ route('tours.multiDay') }}" class="block rounded-lg px-3 py-2 text-sm text-[#0F172A] hover:bg-black/5">Mehrtagestouren</a>
                </div>
            </div>

            <a href="{{ route('safaris.redirect') }}" class="zw-nav-link inline-flex h-9 items-center px-4 text-sm font-medium text-white/90 transition-colors hover:text-white">Tansania Safaris</a>
            <a href="{{ route('contact') }}" class="zw-nav-link inline-flex h-9 items-center px-4 text-sm font-medium text-white/90 transition-colors hover:text-white">Kontakt</a>
        </nav>

        <div class="hidden items-center justify-self-end gap-3 lg:flex">
            <a href="{{ route('wishlist.index') }}" class="zw-nav-link flex size-9 items-center justify-center rounded-full text-white/90 transition-colors hover:text-white" aria-label="Wunschliste">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z"/></svg>
            </a>
            <a href="{{ route('tours.index') }}" class="zw-btn rounded-full px-6 py-2.5 text-sm font-semibold text-white shadow-lg" style="background-color:var(--zanzibar-primary);">Touren entdecken</a>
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
        {{-- Drawer sits on a white panel, so the full-colour logo is used. --}}
        <img src="{{ asset('images/logo.png') }}" alt="{{ $siteName }}" class="zw-drawer-logo" width="350" height="120">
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
        <a href="{{ route('wishlist.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-black/5">Wunschliste</a>
        <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-black/5">Kontakt</a>
        <a href="{{ route('tours.index') }}" class="mt-4 rounded-full px-6 py-3 text-center text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Touren entdecken</a>
    </nav>
</div>

<!-- ============ MAIN ============ -->
<main>
    @yield('content')
</main>

<!-- ============ FOOTER ============ -->
<footer class="relative text-white/80" style="background-color:var(--zanzibar-accent);">
    <div class="absolute inset-x-0 top-0 h-[3px]" style="background:linear-gradient(to right, var(--zanzibar-primary), var(--zanzibar-secondary), var(--zanzibar-primary));"></div>
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="inline-block" aria-label="{{ $siteName }} – Startseite">
                    {{-- White version: the footer background is the dark accent colour. --}}
                    <img src="{{ asset('images/logo-white.png') }}" alt="{{ $siteName }}"
                         class="zw-footer-logo" width="350" height="120" loading="lazy" decoding="async">
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-white/60">{{ $defaultDescription }}</p>
                <div class="mt-6 flex items-center gap-1" style="color:var(--zanzibar-secondary);">
                    @for ($i = 0; $i < 5; $i++)
                        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2Z"/></svg>
                    @endfor
                    <span class="ml-2 text-sm text-white/60">Bewertungen unserer Gäste auf Google &amp; TripAdvisor</span>
                </div>
                <div class="mt-6 flex gap-3">
                    @if (\App\Models\Setting::get('social_instagram'))
                        <a href="{{ \App\Models\Setting::get('social_instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="flex size-10 items-center justify-center rounded-full border border-white/20 text-white/70 transition-colors hover:text-[color:var(--zanzibar-accent)]" style="--tw-hover-bg:var(--zanzibar-secondary);" onmouseover="this.style.background='var(--zanzibar-secondary)';this.style.borderColor='var(--zanzibar-secondary)';" onmouseout="this.style.background='';this.style.borderColor='';">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                        </a>
                    @endif
                    @if (\App\Models\Setting::get('social_facebook'))
                        <a href="{{ \App\Models\Setting::get('social_facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex size-10 items-center justify-center rounded-full border border-white/20 text-white/70 transition-colors hover:text-[color:var(--zanzibar-accent)]" onmouseover="this.style.background='var(--zanzibar-secondary)';this.style.borderColor='var(--zanzibar-secondary)';" onmouseout="this.style.background='';this.style.borderColor='';">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="font-heading text-sm font-semibold uppercase tracking-wider" style="color:var(--zanzibar-secondary);">Schnellzugriff</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="text-white/60 hover:text-white">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-white/60 hover:text-white">Über Harry</a></li>
                    <li><a href="{{ route('tours.index') }}" class="text-white/60 hover:text-white">Sansibar Touren</a></li>
                    <li><a href="{{ route('safaris.redirect') }}" class="text-white/60 hover:text-white">Tansania Safaris</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-white/60 hover:text-white">Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="text-white/60 hover:text-white">Kontakt</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-heading text-sm font-semibold uppercase tracking-wider" style="color:var(--zanzibar-secondary);">Beliebte Touren</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    @php $footerTours = \App\Models\Tour::active()->featured()->orderBy('order')->take(5)->get(['title', 'slug']); @endphp
                    @forelse ($footerTours as $footerTour)
                        <li><a href="{{ route('tours.show', $footerTour->slug) }}" class="text-white/60 hover:text-white">{{ $footerTour->title }}</a></li>
                    @empty
                        <li><a href="{{ route('tours.index') }}" class="text-white/60 hover:text-white">Alle Touren ansehen</a></li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h3 class="font-heading text-sm font-semibold uppercase tracking-wider" style="color:var(--zanzibar-secondary);">Kontakt</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="text-white/60">{{ \App\Models\Setting::get('contact_address', 'Sansibar, Tansania') }}</li>
                    <li><a href="tel:+{{ $whatsapp }}" class="text-white/60 hover:text-white">{{ \App\Models\Setting::get('contact_phone', '+255 628 256 724') }}</a></li>
                    <li><a href="mailto:{{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}" class="text-white/60 hover:text-white">{{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 text-sm text-white/50 sm:flex-row">
            <p>© {{ date('Y') }} {{ $siteName }}. Alle Rechte vorbehalten.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('legal.impressum') }}" class="hover:text-white">Impressum</a>
                <a href="{{ route('legal.datenschutz') }}" class="hover:text-white">Datenschutz</a>
                <a href="{{ route('legal.cookies') }}" class="hover:text-white">Cookie-Richtlinie</a>
                <a href="{{ route('legal.agb') }}" class="hover:text-white">AGB</a>
            </div>
        </div>
    </div>
</footer>

<!-- ============ FLOATING WHATSAPP ============ -->
<a data-zw-track="whatsapp_click" data-zw-label="floating-button" href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Hallo Harry, wir interessieren uns für eine private Tour auf Sansibar. Unser Hotel ist … und wir sind … Personen.') }}"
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
    // ---- Whole-page fade transition ----
    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    requestAnimationFrame(function () { document.body.classList.add('zw-loaded'); });

    if (!prefersReducedMotion) {
        document.addEventListener('click', function (e) {
            var a = e.target.closest && e.target.closest('a[href]');
            if (!a) return;
            var url;
            try { url = new URL(a.href, window.location.href); } catch (err) { return; }

            var isSameOrigin = url.origin === window.location.origin;
            var isHashOnly = isSameOrigin && url.pathname === window.location.pathname && url.hash;
            var opensNewTab = a.target === '_blank' || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey;
            var isDownload = a.hasAttribute('download');
            var isSpecialScheme = /^(mailto:|tel:|javascript:)/i.test(a.getAttribute('href') || '');

            if (!isSameOrigin || isHashOnly || opensNewTab || isDownload || isSpecialScheme) return;

            e.preventDefault();
            document.body.classList.add('zw-leaving');
            window.setTimeout(function () { window.location.href = a.href; }, 220);
        });
    }

    // ---- Parallax hero media ----
    var parallaxEls = Array.prototype.slice.call(document.querySelectorAll('[data-parallax]'));
    if (parallaxEls.length && !prefersReducedMotion) {
        var ticking = false;
        var updateParallax = function () {
            var viewportH = window.innerHeight;
            parallaxEls.forEach(function (el) {
                var rect = el.getBoundingClientRect();
                // Only animate while the element is near the viewport.
                if (rect.bottom < 0 || rect.top > viewportH) return;
                var speed = parseFloat(el.getAttribute('data-parallax')) || 0.15;
                var offset = (rect.top - viewportH / 2) * speed;
                el.style.setProperty('--zw-parallax-y', offset.toFixed(1));
            });
            ticking = false;
        };
        window.addEventListener('scroll', function () {
            if (!ticking) { requestAnimationFrame(updateParallax); ticking = true; }
        }, { passive: true });
        window.addEventListener('resize', updateParallax);
        updateParallax();
    }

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

        // Tell Google Consent Mode about the choice. Storing the preference
        // locally is not enough: without this update the Google tags stay in
        // their denied default even after the visitor clicks "Akzeptieren".
        if (typeof window.gtag === 'function') {
            window.gtag('consent', 'update', {
                analytics_storage:  state.analytics ? 'granted' : 'denied',
                ad_storage:         state.marketing ? 'granted' : 'denied',
                ad_user_data:       state.marketing ? 'granted' : 'denied',
                ad_personalization: state.marketing ? 'granted' : 'denied'
            });
        }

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
