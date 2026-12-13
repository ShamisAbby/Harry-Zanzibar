<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    @php
        $siteName = \App\Models\Setting::get('site_name', 'Harry Deutscher Reiseleiter Zanzibar');
        // Header, menus & footer texts (Admin → Site Content → Header & Footer)
        $lc = \App\Support\LayoutContent::get();
        $logoLight = \App\Support\LayoutContent::url($lc['logos']['logo_light']);
        $logoDark = \App\Support\LayoutContent::url($lc['logos']['logo_dark']);
        $logoDarkIsDefault = $lc['logos']['logo_dark'] === 'images/logo.png';
        $lhref = fn ($url) => \App\Support\LayoutContent::href($url);
        $whatsapp = \App\Models\Setting::get('whatsapp_number', '255628256724');
        $defaultDescription = 'Individuelle Sansibar Touren, Tagesausflüge und Insel-Erlebnisse mit einem deutschsprachigen Reiseleiter vor Ort.';
        // Titles that fit in Google: the short brand is added only while it fits
        $pageTitle = \App\Support\Seo::title($title ?? null, $siteName);
        $pageDescription = \App\Support\Seo::plain($description ?? $defaultDescription, 300);
        $canonicalUrl = \App\Support\Seo::canonical($canonical ?? null);
        $ogImage = \App\Support\Seo::absolute($ogImage ?? asset('images/og-default.jpg'));
        $seoBase = \App\Support\Seo::base();
        $contactEmail = \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com');
        $sameAs = array_values(array_filter([
            \App\Models\Setting::get('social_instagram'),
            \App\Models\Setting::get('social_facebook'),
            \App\Models\Setting::get('social_tripadvisor'),
            \App\Models\Setting::get('social_youtube'),
            \App\Models\Setting::get('social_tiktok'),
        ], fn ($u) => is_string($u) && str_starts_with($u, 'http')));
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @isset($keywords)
        <meta name="keywords" content="{{ $keywords }}">
    @endisset
    <meta name="robots" content="{{ $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="de" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">
    <link rel="sitemap" type="application/xml" href="{{ $seoBase }}/sitemap.xml">

    @if ($gsv = \App\Models\Setting::get('google_site_verification'))
        <meta name="google-site-verification" content="{{ trim(preg_replace('/^.*content="([^"]+)".*$/s', '$1', $gsv)) }}">
    @endif
    @if ($bing = \App\Models\Setting::get('bing_webmaster_id'))
        <meta name="msvalidate.01" content="{{ trim(preg_replace('/^.*content="([^"]+)".*$/s', '$1', $bing)) }}">
    @endif

    <!-- Open Graph / social sharing -->
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $title ?? $siteName }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="de_DE">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <meta name="geo.region" content="TZ-15">
    <meta name="geo.placename" content="Sansibar">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gloock&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Website + business details for Google (name in results, knowledge panel) -->
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => $seoBase.'/#website',
                'url' => $seoBase.'/',
                'name' => $siteName,
                'alternateName' => ['Harry Sansibar', 'Harry Zanzibar'],
                'inLanguage' => 'de-DE',
                'publisher' => ['@id' => $seoBase.'/#organization'],
            ],
            array_filter([
                '@type' => ['TravelAgency', 'LocalBusiness'],
                '@id' => $seoBase.'/#organization',
                'name' => $siteName,
                'alternateName' => 'Harry Sansibar',
                'url' => $seoBase.'/',
                'logo' => \App\Support\Seo::absolute($logoDark),
                'image' => [\App\Support\Seo::absolute(asset('images/harry-mit-gaesten.jpg')), \App\Support\Seo::absolute(asset('images/icon-512.png'))],
                'description' => $defaultDescription,
                'telephone' => '+'.$whatsapp,
                'email' => $contactEmail,
                'priceRange' => '$$',
                'currenciesAccepted' => 'EUR, USD',
                'knowsLanguage' => ['de', 'en', 'sw'],
                // No street address is published: there is no public office.
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Sansibar', 'addressRegion' => 'Zanzibar', 'addressCountry' => 'TZ'],
                'areaServed' => [
                    ['@type' => 'Place', 'name' => 'Sansibar'],
                    ['@type' => 'Country', 'name' => 'Tansania'],
                ],
                'contactPoint' => [[
                    '@type' => 'ContactPoint',
                    'contactType' => 'customer service',
                    'telephone' => '+'.$whatsapp,
                    'email' => $contactEmail,
                    'availableLanguage' => ['German', 'English'],
                ]],
                'founder' => ['@type' => 'Person', 'name' => 'Harry', 'jobTitle' => 'Deutschsprachiger Reiseleiter auf Sansibar', 'knowsLanguage' => ['de', 'en', 'sw']],
                'sameAs' => $sameAs ?: null,
            ]),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    @stack('schema')

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ══════════════════════════════════════════════════════════════
           DESIGN SYSTEM ("Letsgo"-style travel look)
           Deep teal + fresh lime on airy sky-blue, elegant Gloock serif
           headings with Plus Jakarta Sans body copy. The --zanzibar-*
           names are kept because every view already reads them.
           ══════════════════════════════════════════════════════════════ */
        :root {
            /* Brand colours come from Admin → Settings → Colors */
            @foreach (\App\Support\ThemeColors::cssVariables() as $var => $val)
            {{ $var }}: {{ $val }};
            @endforeach
            --lg-text: #4b5d66;
            --lg-line: #e3edf1;
            --lg-radius: 1rem;

            --zanzibar-primary: var(--lg-teal);
            --zanzibar-primary-light: var(--lg-teal-2);
            --zanzibar-secondary: var(--lg-lime);
            --zanzibar-secondary-light: var(--lg-lime-soft);
            --zanzibar-accent: var(--lg-teal);
            --zanzibar-sand: var(--lg-sky);
            --zanzibar-bg: var(--lg-sky);
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; color: var(--lg-teal); }
        .font-heading, .font-script { font-family: 'Gloock', Georgia, serif !important; font-weight: 400 !important; letter-spacing: -.01em; }
        .font-heading em, .font-heading i, .font-script { font-style: normal !important; }
        h1.font-heading, h2.font-heading { line-height: 1.12; }

        /* Overflow guard (see git history for the reasoning: `clip`, not `hidden`,
           so position:sticky keeps working). */
        html { overflow-x: clip; }
        body { overflow-x: clip; max-width: 100%; }
        img, video, iframe, svg, canvas { max-width: 100%; }
        img, video { height: auto; }

        [data-reveal] { opacity: 0; transform: translateY(28px); transition: opacity .8s cubic-bezier(.16,1,.3,1), transform .8s cubic-bezier(.16,1,.3,1); }
        [data-reveal].is-visible { opacity: 1; transform: translateY(0); }
        [data-reveal="left"] { transform: translateX(-32px); }
        [data-reveal="left"].is-visible { transform: translateX(0); }
        [data-reveal="right"] { transform: translateX(32px); }
        [data-reveal="right"].is-visible { transform: translateX(0); }
        [data-reveal="zoom"] { transform: scale(.94); }
        [data-reveal="zoom"].is-visible { transform: scale(1); }

        /* ── Shared building blocks ─────────────────────────────────── */
        .lg-wrap { width: 100%; max-width: 80rem; margin: 0 auto; padding: 0 1.25rem; }
        @media (min-width: 640px) { .lg-wrap { padding: 0 1.75rem; } }
        @media (min-width: 1024px) { .lg-wrap { padding: 0 2rem; } }
        .lg-sec { padding: clamp(4rem, 8vw, 7rem) 0; }
        .lg-sky { background: var(--lg-sky); position: relative; isolation: isolate; }
        /* Soft contour-line texture like the reference's map backgrounds */
        .lg-sky::before { content: ''; position: absolute; inset: 0; z-index: -1; opacity: .5; pointer-events: none;
            background-image: radial-gradient(circle at 20% 30%, transparent 0 38px, rgba(var(--lg-teal-rgb),.05) 39px 40px, transparent 41px 78px, rgba(var(--lg-teal-rgb),.05) 79px 80px, transparent 81px),
                              radial-gradient(circle at 80% 70%, transparent 0 58px, rgba(var(--lg-teal-rgb),.05) 59px 60px, transparent 61px 118px, rgba(var(--lg-teal-rgb),.05) 119px 120px, transparent 121px);
            background-size: 420px 420px, 520px 520px; }
        .lg-eyebrow, .zw-eyebrow { display: inline-block; font-size: .72rem; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; color: var(--lg-teal); }
        .zw-eyebrow { padding-bottom: 0; }
        .zw-eyebrow::after { display: none; }
        .lg-title { font-family: 'Gloock', Georgia, serif; font-weight: 400; color: var(--lg-teal); font-size: clamp(2rem, 4.4vw, 3.15rem); line-height: 1.12; letter-spacing: -.01em; margin-top: .6rem; }
        .lg-lead { color: var(--lg-text); font-size: clamp(.95rem, 1.4vw, 1.05rem); line-height: 1.75; }
        .lg-head-c { text-align: center; max-width: 46rem; margin: 0 auto; }

        /* Buttons — the reference's signature shape: three small corners
           and one generous bottom-right curve. */
        .zw-cta, .lg-btn { display: inline-flex; align-items: center; justify-content: center; gap: .55rem;
                  padding: .85rem 1.8rem; min-height: 3rem; border-radius: 6px 6px 26px 6px;
                  border: 1.5px solid transparent; font-family: 'Plus Jakarta Sans', sans-serif;
                  font-size: .92rem; font-weight: 600; letter-spacing: 0; text-transform: none;
                  text-decoration: none; cursor: pointer; white-space: nowrap; text-align: center;
                  transition: transform .3s cubic-bezier(.16,1,.3,1), box-shadow .3s ease, background-color .25s ease, border-color .25s ease, color .25s ease; }
        .zw-cta:hover, .lg-btn:hover { transform: translateY(-2px); }
        .zw-cta svg, .lg-btn svg { width: 15px; height: 15px; flex: none; }
        .zw-cta-gold, .lg-btn-lime { background: var(--lg-lime); border-color: var(--lg-lime); color: var(--lg-teal); }
        .zw-cta-gold:hover, .lg-btn-lime:hover { background: var(--lg-lime-d); border-color: var(--lg-lime-d); box-shadow: 0 12px 24px -14px rgba(var(--lg-teal-rgb),.55); }
        .zw-cta-solid, .lg-btn-teal { background: var(--lg-teal); border-color: var(--lg-teal); color: #fff; }
        .zw-cta-solid:hover, .lg-btn-teal:hover { background: var(--lg-teal-2); border-color: var(--lg-teal-2); box-shadow: 0 12px 24px -14px rgba(var(--lg-teal-rgb),.7); }
        .zw-cta-outline, .lg-btn-line { background: transparent; border-color: rgba(var(--lg-teal-rgb),.28); color: var(--lg-teal); }
        .zw-cta-outline:hover, .lg-btn-line:hover { background: var(--lg-teal); border-color: var(--lg-teal); color: #fff; }
        .zw-cta-ghost, .lg-btn-ghost { background: transparent; border-color: rgba(255,255,255,.7); color: #fff; }
        .zw-cta-ghost:hover, .lg-btn-ghost:hover { background: #fff; border-color: #fff; color: var(--lg-teal); }
        .zw-cta-row { display: flex; flex-direction: column; align-items: stretch; gap: .75rem; }
        @media (min-width: 640px) { .zw-cta-row { flex-direction: row; align-items: center; justify-content: center; gap: 1rem; } .zw-cta-row > .zw-cta { flex: 0 0 auto; } }
        /* Older one-off buttons across the views pick up the same shape */
        .zw-btn { transition: transform .3s cubic-bezier(.16,1,.3,1), box-shadow .3s ease, background-color .25s ease; border-radius: 6px 6px 22px 6px !important; letter-spacing: .02em !important; }
        .zw-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -14px rgba(var(--lg-teal-rgb),.55); }
        .zw-cta-btn { border-radius: 6px 6px 22px 6px !important; text-transform: none !important; letter-spacing: 0 !important; font-size: .9rem !important; font-weight: 600 !important; }

        .zw-card-lift { transition: transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s ease; }
        .zw-card-lift:hover { transform: translateY(-6px); box-shadow: 0 22px 44px -18px rgba(var(--lg-teal-rgb),.3); }
        .zw-link-sweep { position: relative; }
        .zw-link-sweep::after { content: ''; position: absolute; left: 0; right: 100%; bottom: -2px; height: 1px; background: currentColor; transition: right .32s cubic-bezier(.16,1,.3,1); }
        .zw-link-sweep:hover::after { right: 0; }
        .zw-media-zoom { overflow: hidden; }
        .zw-media-zoom img { transition: transform .7s cubic-bezier(.16,1,.3,1); }
        .zw-media-zoom:hover img { transform: scale(1.06); }
        .zw-scrollbar-hide { scrollbar-width: none; -ms-overflow-style: none; }
        .zw-scrollbar-hide::-webkit-scrollbar { display: none; }
        @keyframes zw-float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-12px) rotate(3deg); } }
        @keyframes zw-float-slow { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .zw-floating { animation: zw-float 6s ease-in-out infinite; }
        .zw-floating-slow { animation: zw-float-slow 8s ease-in-out infinite; }
        .zw-floating-delay { animation-delay: 1.2s; } .zw-floating-delay-2 { animation-delay: 2.4s; }
        @keyframes zw-bounce { 0%, 100% { transform: translateY(0); opacity: .6; } 50% { transform: translateY(8px); opacity: 1; } }
        .zw-bounce { animation: zw-bounce 2s ease-in-out infinite; }
        @keyframes lg-spin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) { .zw-floating, .zw-floating-slow, .zw-bounce, .lg-spin { animation: none !important; } }

        /* ── HEADER ─────────────────────────────────────────────────── */
        .lg-topbar { background: transparent; border-bottom: 1px solid rgba(255,255,255,.14); color: rgba(255,255,255,.88); font-size: .78rem;
                     max-height: 2.6rem; overflow: hidden; transition: max-height .3s ease, opacity .3s ease, border-color .3s ease; }
        .lg-topbar a { color: inherit; text-decoration: none; }
        .lg-topbar a:hover { color: var(--lg-lime); }
        #zw-header.is-scrolled .lg-topbar { max-height: 0; opacity: 0; border-color: transparent; }
        #zw-header { background-color: rgba(var(--lg-teal-rgb),0); transition: background-color .3s ease, box-shadow .3s ease; }
        #zw-header.is-scrolled { background-color: rgba(255,255,255,.96); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); box-shadow: 0 6px 24px -12px rgba(var(--lg-teal-rgb),.25); }
        /* Pages that don't open on a dark photo hero get the solid header from the start */
        #zw-header.is-solid { background-color: #fff; box-shadow: 0 6px 24px -14px rgba(var(--lg-teal-rgb),.25); }
        #zw-header.is-solid .lg-topbar { background: var(--lg-teal); border-color: transparent; }
        #zw-header.is-solid .lg-nav-link { color: var(--lg-teal); }
        #zw-header.is-solid .lg-nav-link:hover, #zw-header.is-solid .lg-nav-link.is-active { color: #3f7d8f; }
        #zw-header.is-solid .zw-brand-logo--light { opacity: 0; }
        #zw-header.is-solid .zw-brand-logo--dark { opacity: 1; }
        #zw-header.is-solid .lg-burger { color: var(--lg-teal); }
        @media (min-width: 1024px) { body.lg-solid-page main { padding-top: 2.5rem; } }
        .lg-nav-link { position: relative; display: inline-flex; align-items: center; gap: .3rem; height: 2.4rem; padding: 0 .85rem;
                       font-size: .9rem; font-weight: 500; color: rgba(255,255,255,.92); text-decoration: none; transition: color .2s ease; }
        .lg-nav-link:hover, .lg-nav-link.is-active { color: var(--lg-lime); }
        .lg-nav-link.is-active::after { content: ''; position: absolute; left: .85rem; right: .85rem; bottom: .2rem; height: 1.5px; background: currentColor; }
        #zw-header.is-scrolled .lg-nav-link { color: var(--lg-teal); }
        #zw-header.is-scrolled .lg-nav-link:hover, #zw-header.is-scrolled .lg-nav-link.is-active { color: #3f7d8f; }
        /* Tours dropdown */
        .lg-dd-caret { transition: transform .2s ease; }
        .lg-dd-wrap:hover .lg-dd-caret, .lg-dd-wrap:focus-within .lg-dd-caret { transform: rotate(180deg); }
        .lg-dd { position: absolute; left: 50%; top: 100%; z-index: 50; width: 36rem; padding-top: .85rem; /* hover bridge */
                 opacity: 0; visibility: hidden; transform: translate(-50%, 8px); transition: opacity .2s ease, transform .2s ease, visibility .2s; }
        .lg-dd::before { content: ''; position: absolute; top: .45rem; left: 50%; width: .9rem; height: .9rem; background: #fff; border-radius: 3px 0 0 0;
                         transform: translateX(-50%) rotate(45deg); }
        .group:hover > .lg-dd, .group:focus-within > .lg-dd { opacity: 1; visibility: visible; transform: translate(-50%, 0); }
        .lg-dd-inner, .lg-dd-foot { position: relative; background: #fff; }
        .lg-dd-inner { display: grid; grid-template-columns: minmax(0, 1fr) 12.5rem; gap: .75rem; padding: .85rem; border-radius: 1.1rem 1.1rem 0 0;
                       box-shadow: 0 28px 60px -24px rgba(var(--lg-teal-rgb),.45); }
        .lg-dd-eyebrow { padding: .35rem .7rem .5rem; font-size: .66rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; color: var(--lg-text); opacity: .7; }
        .lg-dd-item { display: flex; align-items: center; gap: .8rem; padding: .65rem .7rem; border-radius: .85rem; color: var(--lg-teal); text-decoration: none;
                      transition: background-color .18s ease; }
        .lg-dd-item:hover, .lg-dd-item:focus-visible, .lg-dd-item.is-current { background: var(--lg-sky-2); outline: none; }
        .lg-dd-ico { display: grid; place-items: center; width: 2.6rem; height: 2.6rem; flex: none; border-radius: .75rem; background: var(--lg-sky); color: var(--lg-teal);
                     transition: background-color .18s ease, transform .18s ease; }
        .lg-dd-ico svg { width: 1.2rem; height: 1.2rem; }
        .lg-dd-item:hover .lg-dd-ico, .lg-dd-item.is-current .lg-dd-ico { background: var(--lg-lime); transform: scale(1.05); }
        .lg-dd-txt { min-width: 0; flex: 1; }
        .lg-dd-txt b { display: flex; align-items: center; gap: .45rem; font-size: .92rem; font-weight: 600; }
        .lg-dd-txt em { padding: .05rem .45rem; border-radius: 99px; background: rgba(var(--lg-teal-rgb),.08); font-size: .68rem; font-style: normal; font-weight: 700; }
        .lg-dd-txt small { display: block; margin-top: .1rem; font-size: .76rem; color: var(--lg-text); line-height: 1.35; }
        .lg-dd-arrow { width: 1rem; height: 1rem; flex: none; opacity: 0; transform: translateX(-6px); transition: opacity .18s ease, transform .18s ease; }
        .lg-dd-item:hover .lg-dd-arrow, .lg-dd-item:focus-visible .lg-dd-arrow { opacity: 1; transform: none; }
        .lg-dd-feature { position: relative; display: block; overflow: hidden; border-radius: .9rem; min-height: 12rem; color: #fff; text-decoration: none; isolation: isolate; }
        .lg-dd-feature img { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(.16,1,.3,1); }
        .lg-dd-feature::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(to top, rgba(var(--lg-teal-rgb),.92) 0%, rgba(var(--lg-teal-rgb),.15) 60%, transparent); }
        .lg-dd-feature:hover img { transform: scale(1.07); }
        .lg-dd-feature-tag { position: absolute; top: .65rem; left: .65rem; padding: .2rem .55rem; border-radius: 99px; background: var(--lg-lime); color: var(--lg-teal); font-size: .66rem; font-weight: 700; }
        .lg-dd-feature-body { position: absolute; inset: auto .8rem .75rem; }
        .lg-dd-feature-body b { display: block; font-family: 'Gloock', Georgia, serif; font-weight: 400; font-size: 1.05rem; line-height: 1.2; }
        .lg-dd-feature-body small { display: block; margin-top: .25rem; font-size: .72rem; opacity: .85; }
        .lg-dd-foot { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .8rem 1.15rem; border-top: 1px solid var(--lg-line);
                      border-radius: 0 0 1.1rem 1.1rem; background: var(--lg-sky-2); box-shadow: 0 28px 60px -24px rgba(var(--lg-teal-rgb),.45); font-size: .78rem; color: var(--lg-text); }
        .lg-dd-foot a { display: inline-flex; align-items: center; gap: .35rem; flex: none; font-weight: 700; color: var(--lg-teal); text-decoration: none; }
        .lg-dd-foot a svg { width: .9rem; height: .9rem; transition: transform .18s ease; }
        .lg-dd-foot a:hover svg { transform: translateX(3px); }
        @media (prefers-reduced-motion: reduce) { .lg-dd, .lg-dd-feature img, .lg-dd-arrow, .lg-dd-ico { transition: none; } }
        .lg-icon-btn { display: inline-flex; align-items: center; justify-content: center; width: 2.6rem; height: 2.6rem; border-radius: 6px 6px 16px 6px;
                       background: var(--lg-lime); color: var(--lg-teal); transition: background-color .2s ease; }
        .lg-icon-btn:hover { background: var(--lg-lime-d); }
        .lg-burger { color: #fff; }
        #zw-header.is-scrolled .lg-burger { color: var(--lg-teal); }

        /* Logo swap: white over the hero, colour once the header is solid. */
        .zw-brand { display: grid; align-items: center; }
        .zw-brand-logo { grid-area: 1 / 1; height: 40px; width: auto; transition: opacity .3s ease; }
        @media (min-width: 640px) { .zw-brand-logo { height: 46px; } }
        .zw-brand-logo--dark { opacity: 0; }
        #zw-header.is-scrolled .zw-brand-logo--light { opacity: 0; }
        #zw-header.is-scrolled .zw-brand-logo--dark { opacity: 1; }
        .zw-drawer-logo { height: 34px; width: auto; }
        .zw-footer-logo { height: 46px; width: auto; }

        /* ── PAGE HERO (inner pages) ────────────────────────────────── */
        .zw-page-hero { position: relative; display: flex; align-items: center; min-height: 22rem; padding: 10.5rem 0 4.5rem; overflow: hidden; isolation: isolate; text-align: center; }
        @media (min-width: 768px) { .zw-page-hero { min-height: 27rem; padding: 12rem 0 5.5rem; } }
        .zw-page-hero-img { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; object-position: center 40%; }
        .zw-page-hero-scrim { position: absolute; inset: 0; z-index: -1; background: linear-gradient(180deg, rgba(var(--lg-teal-rgb),.82) 0%, rgba(var(--lg-teal-rgb),.55) 50%, rgba(var(--lg-teal-rgb),.78) 100%); }
        .zw-page-hero-tint { display: none; }
        .zw-page-hero-inner { position: relative; width: 100%; }
        .zw-page-hero-eyebrow { display: inline-block; margin-bottom: .9rem; font-size: .74rem; font-weight: 600; letter-spacing: .22em; text-transform: uppercase; color: var(--lg-lime); }
        .zw-page-hero-title { font-family: 'Gloock', Georgia, serif !important; font-weight: 400 !important; font-size: clamp(2.1rem, 5.4vw, 3.6rem); line-height: 1.1; color: #fff; }
        .zw-page-hero-sub { margin: 1.1rem auto 0; max-width: 42rem; font-size: 1.02rem; line-height: 1.75; color: rgba(255,255,255,.86); }
        .zw-page-hero-inner > .flex, .zw-page-hero-inner > div { justify-content: center; }

        /* ── TOUR CARD (x-tour-card) ────────────────────────────────── */
        .zw-tc { display: flex; flex-direction: column; height: 100%; overflow: hidden; background: #fff; border-radius: var(--lg-radius);
                 border: 1px solid var(--lg-line); box-shadow: 0 1px 2px rgba(var(--lg-teal-rgb),.04); transition: transform .4s cubic-bezier(.16,1,.3,1), box-shadow .4s ease; }
        .zw-tc:hover { transform: translateY(-6px); box-shadow: 0 24px 48px -22px rgba(var(--lg-teal-rgb),.38); }
        .zw-tc-media { position: relative; height: 15rem; flex: none; overflow: hidden; background: var(--lg-sky); }
        .zw-tc-media img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .7s cubic-bezier(.16,1,.3,1); }
        .zw-tc:hover .zw-tc-media img { transform: scale(1.06); }
        .zw-tc-media::after { content: ''; position: absolute; inset: auto 0 0 0; height: 45%; background: linear-gradient(to top, rgba(var(--lg-teal-rgb),.55), transparent); pointer-events: none; }
        .zw-tc-price-tag { position: absolute; left: .9rem; bottom: .9rem; z-index: 2; padding: .38rem .8rem; border-radius: 5px 5px 14px 5px;
                           font-size: .74rem; font-weight: 700; color: var(--lg-teal); background: var(--lg-lime); white-space: nowrap; }
        .zw-tc-price-tag span { color: var(--lg-teal); }
        .zw-tc-badge { position: absolute; top: .9rem; right: .9rem; z-index: 2; padding: .3rem .7rem; border-radius: 999px; font-size: .7rem; font-weight: 700; background: #fff; color: var(--lg-teal); }
        .zw-tc-body { display: flex; flex-direction: column; flex: 1 1 auto; padding: 1.3rem 1.4rem 1.4rem; }
        .zw-tc-meta { display: flex; align-items: center; gap: .9rem; margin-bottom: .6rem; min-height: 1rem; }
        .zw-tc-cat { font-size: .68rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; color: #3f7d8f; white-space: nowrap; }
        .zw-tc-dur { display: inline-flex; align-items: center; gap: .3rem; font-size: .76rem; color: var(--lg-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .zw-tc-dur svg { width: 13px; height: 13px; flex: none; }
        .zw-tc-title { font-family: 'Gloock', Georgia, serif; font-weight: 400; font-size: 1.32rem; line-height: 1.25; color: var(--lg-teal); }
        .zw-tc-title a { color: inherit; text-decoration: none; }
        .zw-tc-excerpt { margin-top: .5rem; font-size: .86rem; line-height: 1.6; color: var(--lg-text); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .zw-tc-foot { display: flex; align-items: flex-end; justify-content: space-between; gap: .75rem; margin-top: auto; padding-top: 1rem; border-top: 1px solid var(--lg-line); }
        .zw-tc-from { font-size: .66rem; letter-spacing: .08em; text-transform: uppercase; color: #7d8d94; }
        .zw-tc-amount { font-family: 'Gloock', Georgia, serif; font-size: 1.55rem; line-height: 1.1; color: var(--lg-teal); }
        .zw-tc-amount small { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .72rem; font-weight: 500; color: #7d8d94; margin-left: .15rem; }
        .zw-tc-btn { display: inline-flex; align-items: center; gap: .4rem; flex: none; padding: .55rem 1rem; border-radius: 5px 5px 16px 5px;
                     background: var(--lg-teal); font-size: .78rem; font-weight: 600; color: #fff; text-decoration: none; white-space: nowrap; transition: background-color .25s ease, color .25s ease; }
        .zw-tc-btn svg { width: 12px; height: 12px; flex: none; }
        .zw-tc-btn:hover, .zw-tc:hover .zw-tc-btn { background: var(--lg-lime); color: var(--lg-teal); }

        .prose h2 { font-family: 'Gloock', Georgia, serif; font-weight: 400; margin-top: 1.9rem; font-size: 1.5rem; color: var(--lg-teal); }
        .prose h3 { font-family: 'Gloock', Georgia, serif; font-weight: 400; margin-top: 1.5rem; font-size: 1.2rem; color: var(--lg-teal); }
        .prose p { margin-bottom: 1rem; line-height: 1.8; color: var(--lg-text); }
        .prose ul { margin-bottom: 1rem; list-style: disc; padding-left: 1.25rem; color: var(--lg-text); }
        .prose li { margin-bottom: .3rem; }
        .prose a { color: #2b6b7e; text-decoration: underline; text-underline-offset: 2px; }

        /* Forms on the public pages */
        main input[type="text"], main input[type="email"], main input[type="tel"], main input[type="number"], main input[type="date"],
        main select, main textarea { border-radius: .65rem; }
        main input:focus, main select:focus, main textarea:focus { outline: none; border-color: var(--lg-teal) !important; box-shadow: 0 0 0 3px rgba(var(--lg-teal-rgb),.12); }

        /* ── FOOTER ─────────────────────────────────────────────────── */
        .lg-foot { display: grid; grid-template-columns: 1fr; background: var(--lg-teal); color: rgba(255,255,255,.82); }
        @media (min-width: 1024px) { .lg-foot { grid-template-columns: minmax(0, 30%) minmax(0, 1fr); } }
        .lg-foot-media { position: relative; display: none; min-height: 100%; overflow: hidden; }
        .lg-foot-media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        @media (min-width: 1024px) { .lg-foot-media { display: block; } }
        .lg-foot-main { position: relative; overflow: hidden; padding: 4rem 1.25rem 2rem; }
        @media (min-width: 640px) { .lg-foot-main { padding: 4.5rem 2.5rem 2rem; } }
        @media (min-width: 1280px) { .lg-foot-main { padding: 4.5rem 4.5rem 2rem; } }
        .lg-foot-word { position: absolute; left: 1rem; bottom: -2.5rem; z-index: 0; font-family: 'Gloock', Georgia, serif; font-size: clamp(6rem, 17vw, 15rem);
                        line-height: 1; color: rgba(255,255,255,.035); white-space: nowrap; pointer-events: none; user-select: none; }
        .lg-foot-main > *:not(.lg-foot-word) { position: relative; z-index: 1; }
        .lg-foot h3 { font-family: 'Gloock', Georgia, serif; font-weight: 400; font-size: 1.35rem; color: #fff; }
        .lg-foot a { color: rgba(255,255,255,.8); text-decoration: none; transition: color .2s ease; }
        .lg-foot a:hover { color: var(--lg-lime); }
        .lg-foot-ico { display: inline-flex; align-items: center; justify-content: center; flex: none; width: 2.3rem; height: 2.3rem; border-radius: 6px 6px 14px 6px; background: var(--lg-lime); color: var(--lg-teal); }
        .lg-news input { width: 100%; height: 3rem; padding: 0 1rem; border: 0; border-radius: 6px; background: #fff; color: var(--lg-teal); font: inherit; font-size: .9rem; }
        .lg-news input:focus { outline: 3px solid rgba(var(--lg-lime-rgb),.55); }
        /* Footer on phones: compact layout */
        .lg-foot-short { display: none; }
        @media (max-width: 639px) {
            .lg-foot-main { padding: 2.25rem 1.1rem 6.5rem; }
            .lg-foot-word { font-size: 5.5rem; bottom: 4.5rem; left: 50%; transform: translateX(-50%); opacity: .55; }
            /* newsletter as a card, field + button on one line */
            .lg-foot-news { gap: 1rem; padding: 1.35rem 1.2rem 1.2rem; border: 0 !important; border-radius: 1.1rem 1.1rem 2rem 1.1rem; background: rgba(255,255,255,.07); }
            .lg-foot-news h2 { font-size: 1.3rem !important; margin-top: .5rem !important; }
            .lg-news-row { flex-direction: row !important; gap: .5rem !important; }
            .lg-news-row input { min-width: 0; height: 2.9rem; }
            .lg-news-row .lg-btn { min-height: 2.9rem !important; padding: 0 1.1rem; }
            /* link columns: two side by side, contact and tours full width */
            .lg-foot-cols { grid-template-columns: 1fr 1fr !important; gap: 2rem 1.25rem !important; padding: 2.25rem 0 2rem !important; }
            .lg-foot h3 { font-size: 1.12rem; }
            .lg-foot-links ul { margin-top: .9rem !important; }
            .lg-foot-links ul > li + li { margin-top: .55rem !important; }
            .lg-foot-links a { font-size: .9rem; }
            .lg-foot-contact, .lg-foot-tours { grid-column: 1 / -1; }
            /* contact: three big tap targets + the address */
            .lg-foot-contact ul { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .55rem; margin-top: .9rem !important; }
            .lg-foot-contact ul > li { margin: 0 !important; }
            .lg-foot-contact ul > li > a { flex-direction: column; justify-content: center; gap: .45rem !important; height: 100%; padding: .85rem .4rem; border-radius: .9rem .9rem 1.4rem .9rem;
                                          background: rgba(255,255,255,.07); font-size: .8rem; font-weight: 600; color: #fff; text-align: center; }
            .lg-foot-contact ul > li > a:active { background: rgba(255,255,255,.14); }
            .lg-foot-contact .lg-foot-long { display: none; }
            .lg-foot-contact .lg-foot-short { display: inline; }
            .lg-foot-contact .lg-foot-addr { grid-column: 1 / -1; justify-content: center; margin-top: .3rem !important; font-size: .85rem; }
            .lg-foot-contact .lg-foot-addr .lg-foot-ico { width: 1.9rem; height: 1.9rem; background: transparent; color: var(--lg-lime); }
            /* popular tours as chips */
            .lg-foot-tours ul { display: flex; flex-wrap: wrap; gap: .45rem; margin-top: .9rem !important; }
            .lg-foot-tours ul > li { margin: 0 !important; }
            .lg-foot-tours ul a { display: inline-flex; padding: .45rem .85rem; border-radius: 99px; border: 1px solid rgba(255,255,255,.22); font-size: .82rem; }
            /* bottom: centred */
            .lg-foot-bottom { align-items: center; gap: 1.1rem !important; padding-top: 1.6rem !important; text-align: center; }
            .lg-foot-brand { display: flex; flex-direction: column; align-items: center; }
            .lg-foot-social { order: -1; justify-content: center; }
            .lg-foot-legal { justify-content: center; margin-top: .75rem !important; font-size: .82rem; }
            .lg-foot-brand p { font-size: .8rem; }
        }
        .lg-social { display: inline-flex; align-items: center; justify-content: center; width: 2.4rem; height: 2.4rem; border-radius: 999px; border: 1px solid rgba(255,255,255,.35); }
        .lg-social:hover { background: var(--lg-lime); border-color: var(--lg-lime); color: var(--lg-teal) !important; }

        /* Whole-page fade on navigation */
        body { opacity: 0; transition: opacity .38s cubic-bezier(.4,0,.2,1); }
        body.zw-loaded { opacity: 1; }
        body.zw-leaving { opacity: 0; }
        @media (prefers-reduced-motion: reduce) { body { opacity: 1; transition: none; } }
        @media (scripting: none) { body { opacity: 1; transition: none; } }
        [data-parallax] { transform: translateY(calc(var(--zw-parallax-y, 0) * 1px)); will-change: transform; }
        @media (prefers-reduced-motion: reduce) { [data-parallax] { transform: none !important; } }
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
    <meta name="theme-color" content="{{ \App\Support\ThemeColors::current()['theme_primary'] }}">

</head>
<body class="bg-white antialiased">

<!-- ============ HEADER ============ -->
@php
    $contactEmail = \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com');
    $contactPhone = \App\Models\Setting::get('contact_phone', '+255 628 256 724');
    $navActive = fn (string ...$names) => request()->routeIs(...$names) ? 'is-active' : '';
@endphp
<header id="zw-header" class="fixed inset-x-0 top-0 z-50">
    <div class="lg-topbar hidden lg:block">
        <div class="lg-wrap flex h-10 items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <a href="mailto:{{ $contactEmail }}" class="inline-flex items-center gap-2">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    {{ $contactEmail }}
                </a>
                <a href="tel:+{{ $whatsapp }}" class="inline-flex items-center gap-2">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2Z"/></svg>
                    {{ $contactPhone }}
                </a>
            </div>
            <p class="hidden xl:block">{{ $lc['topbar']['promo'] }} <a href="{{ route('contact') }}" class="font-semibold underline underline-offset-2">{{ $lc['topbar']['promo_link'] }}</a></p>
            <div class="flex items-center gap-4">
                @foreach ($lc['topbar']['links'] as $tl)
                    <a href="{{ $lhref($tl['url']) }}">{{ $tl['label'] }}</a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg-wrap flex h-[4.5rem] items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="zw-brand leading-tight" aria-label="{{ $siteName }} – Startseite">
            <img src="{{ $logoLight }}" alt="{{ $siteName }}" class="zw-brand-logo zw-brand-logo--light" width="350" height="120" fetchpriority="high">
            <img src="{{ $logoDark }}" @if ($logoDarkIsDefault) srcset="{{ asset('images/logo@2x.png') }} 2x" @endif alt="" aria-hidden="true" class="zw-brand-logo zw-brand-logo--dark" width="350" height="120">
        </a>

        <nav class="hidden items-center lg:flex" aria-label="Hauptnavigation">
            <a href="{{ route('home') }}" class="lg-nav-link {{ $navActive('home') }}">{{ $lc['menu']['home'] }}</a>
            <a href="{{ route('about') }}" class="lg-nav-link {{ $navActive('about') }}">{{ $lc['menu']['about'] }}</a>
            @php
                // Tour menu data: counts per type + one featured tour. Cached for
                // 10 minutes so the menu adds no queries to most page views.
                $tourMenu = \Illuminate\Support\Facades\Cache::remember('nav.tour-menu', 600, function () {
                    try {
                        $count = fn ($type) => \App\Models\Tour::active()->whereHas('category', fn ($q) => $q->where('type', $type))->count();
                        $feat = \App\Models\Tour::active()->orderByDesc('is_featured')->orderBy('order')->first();
                        return [
                            'all' => \App\Models\Tour::active()->count(),
                            'day' => $count('day-trip'),
                            'multi' => $count('multi-day'),
                            'featured' => $feat ? ['title' => $feat->title, 'slug' => $feat->slug, 'image' => $feat->featured_image_url, 'duration' => $feat->duration_label, 'location' => $feat->location_name] : null,
                        ];
                    } catch (\Throwable $e) {
                        return ['all' => 0, 'day' => 0, 'multi' => 0, 'featured' => null];
                    }
                });
                $ddItems = [
                    ['route' => 'tours.index', 'title' => $lc['dropdown']['items'][0]['title'], 'text' => $lc['dropdown']['items'][0]['text'], 'count' => $tourMenu['all'],
                     'icon' => '<path d="M3 6h18M3 12h18M3 18h12"/>'],
                    ['route' => 'tours.dayTrips', 'title' => $lc['dropdown']['items'][1]['title'], 'text' => $lc['dropdown']['items'][1]['text'], 'count' => $tourMenu['day'],
                     'icon' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>'],
                    ['route' => 'tours.multiDay', 'title' => $lc['dropdown']['items'][2]['title'], 'text' => $lc['dropdown']['items'][2]['text'], 'count' => $tourMenu['multi'],
                     'icon' => '<path d="M3 20h18M5 20V9l7-5 7 5v11"/><path d="M10 20v-5h4v5"/>'],
                ];
            @endphp
            <div class="group relative lg-dd-wrap">
                <a href="{{ route('tours.index') }}" class="lg-nav-link {{ $navActive('tours.*') }}" aria-haspopup="true">
                    {{ $lc['menu']['tours'] }}
                    <svg class="lg-dd-caret size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </a>
                <div class="lg-dd" role="menu">
                    <div class="lg-dd-inner">
                        <div class="lg-dd-list">
                            <p class="lg-dd-eyebrow">{{ $lc['dropdown']['eyebrow'] }}</p>
                            @foreach ($ddItems as $item)
                                <a href="{{ route($item['route']) }}" role="menuitem" class="lg-dd-item {{ request()->routeIs($item['route']) ? 'is-current' : '' }}">
                                    <span class="lg-dd-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg></span>
                                    <span class="lg-dd-txt">
                                        <b>{{ $item['title'] }} @if ($item['count'])<em>{{ $item['count'] }}</em>@endif</b>
                                        <small>{{ $item['text'] }}</small>
                                    </span>
                                    <svg class="lg-dd-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            @endforeach
                        </div>
                        @if ($tourMenu['featured'])
                            <a href="{{ route('tours.show', $tourMenu['featured']['slug']) }}" class="lg-dd-feature" role="menuitem">
                                <img src="{{ $tourMenu['featured']['image'] }}" alt="" loading="lazy" decoding="async">
                                <span class="lg-dd-feature-tag">{{ $lc['dropdown']['badge'] }}</span>
                                <span class="lg-dd-feature-body">
                                    <b>{{ $tourMenu['featured']['title'] }}</b>
                                    <small>
                                        @if ($tourMenu['featured']['duration']){{ $tourMenu['featured']['duration'] }}@endif
                                        @if ($tourMenu['featured']['duration'] && $tourMenu['featured']['location']) · @endif
                                        @if ($tourMenu['featured']['location']){{ $tourMenu['featured']['location'] }}@endif
                                    </small>
                                </span>
                            </a>
                        @endif
                    </div>
                    <div class="lg-dd-foot">
                        <span>{{ $lc['dropdown']['foot_text'] }}</span>
                        <a href="{{ route('contact') }}">{{ $lc['dropdown']['foot_link'] }} <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                    </div>
                </div>
            </div>
            <a href="{{ route('safaris.redirect') }}" class="lg-nav-link">{{ $lc['menu']['safaris'] }}</a>
            <a href="{{ route('blog.index') }}" class="lg-nav-link {{ $navActive('blog.*') }}">{{ $lc['menu']['blog'] }}</a>
            <a href="{{ route('contact') }}" class="lg-nav-link {{ $navActive('contact') }}">{{ $lc['menu']['contact'] }}</a>
        </nav>

        <div class="hidden items-center gap-2.5 lg:flex">
            <a href="{{ route('contact') }}" class="lg-btn lg-btn-lime" style="min-height:2.6rem; padding:.55rem 1.3rem; font-size:.86rem;">{{ $lc['menu']['button'] }}</a>
            <a href="{{ route('wishlist.index') }}" class="lg-icon-btn" aria-label="Wunschliste">
                <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z"/></svg>
            </a>
        </div>

        <button id="zw-burger" type="button" class="lg-burger flex size-11 items-center justify-center rounded-lg lg:hidden" aria-label="Menü öffnen">
            <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M10 17h10"/></svg>
        </button>
    </div>
</header>

<!-- Mobile drawer -->
<div id="zw-drawer-overlay" class="fixed inset-0 z-[60] hidden bg-[rgba(var(--lg-teal-rgb),.5)]"></div>
<div id="zw-drawer" class="fixed inset-y-0 right-0 z-[70] flex w-80 max-w-[85vw] translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300">
    <div class="flex items-center justify-between border-b px-5 py-4" style="border-color:var(--lg-line);">
        <img src="{{ $logoDark }}" alt="{{ $siteName }}" class="zw-drawer-logo" width="350" height="120">
        <button id="zw-drawer-close" type="button" class="flex size-9 items-center justify-center rounded-full hover:bg-black/5" aria-label="Menü schließen">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>
    <nav class="flex flex-1 flex-col gap-0.5 overflow-y-auto p-4 text-[15px]" style="color:var(--lg-teal);">
        <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 font-medium hover:bg-[var(--lg-sky)]">{{ $lc['menu']['home'] }}</a>
        <a href="{{ route('about') }}" class="rounded-lg px-3 py-2.5 font-medium hover:bg-[var(--lg-sky)]">{{ $lc['menu']['about'] }}</a>
        <a href="{{ route('tours.index') }}" class="rounded-lg px-3 py-2.5 font-medium hover:bg-[var(--lg-sky)]">{{ $lc['dropdown']['items'][0]['title'] }}</a>
        <a href="{{ route('tours.dayTrips') }}" class="ml-3 rounded-lg px-3 py-2 text-sm hover:bg-[var(--lg-sky)]" style="color:var(--lg-text);">{{ $lc['dropdown']['items'][1]['title'] }}</a>
        <a href="{{ route('tours.multiDay') }}" class="ml-3 rounded-lg px-3 py-2 text-sm hover:bg-[var(--lg-sky)]" style="color:var(--lg-text);">{{ $lc['dropdown']['items'][2]['title'] }}</a>
        <a href="{{ route('safaris.redirect') }}" class="rounded-lg px-3 py-2.5 font-medium hover:bg-[var(--lg-sky)]">{{ $lc['menu']['safaris'] }}</a>
        <a href="{{ route('blog.index') }}" class="rounded-lg px-3 py-2.5 font-medium hover:bg-[var(--lg-sky)]">{{ $lc['menu']['blog'] }}</a>
        <a href="{{ route('reviews.index') }}" class="rounded-lg px-3 py-2.5 font-medium hover:bg-[var(--lg-sky)]">{{ $lc['menu']['reviews'] }}</a>
        <a href="{{ route('wishlist.index') }}" class="rounded-lg px-3 py-2.5 font-medium hover:bg-[var(--lg-sky)]">{{ $lc['menu']['wishlist'] }}</a>
        <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2.5 font-medium hover:bg-[var(--lg-sky)]">{{ $lc['menu']['contact'] }}</a>
        <a href="{{ route('contact') }}" class="lg-btn lg-btn-lime mt-5">{{ $lc['menu']['button'] }}</a>
    </nav>
    <div class="border-t px-5 py-4 text-sm" style="border-color:var(--lg-line); color:var(--lg-text);">
        <a href="tel:+{{ $whatsapp }}" class="block">{{ $contactPhone }}</a>
        <a href="mailto:{{ $contactEmail }}" class="mt-1 block">{{ $contactEmail }}</a>
    </div>
</div>

<!-- ============ MAIN ============ -->
<main>
    @yield('content')
</main>

<!-- ============ FOOTER ============ -->
@php
    $footerImgSrc = \App\Support\LayoutContent::url($lc['footer']['image']);
    $footerTours = \App\Models\Tour::active()->featured()->orderBy('order')->take(5)->get(['title', 'slug']);
@endphp
<footer class="lg-foot" id="newsletter">
    <div class="lg-foot-media" aria-hidden="true">
        <img src="{{ $footerImgSrc }}" alt="" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/harry-mit-gaesten.jpg') }}';">
    </div>

    <div class="lg-foot-main">
        <span class="lg-foot-word" aria-hidden="true">{{ $lc['footer']['word'] }}</span>

        {{-- Newsletter --}}
        <div class="lg-foot-news grid grid-cols-1 items-center gap-6 border-b border-white/10 pb-10 xl:grid-cols-2 xl:gap-10">
            <div>
                <span class="lg-eyebrow" style="color:rgba(255,255,255,.75);">{{ $lc['newsletter']['eyebrow'] }}</span>
                <h2 class="mt-3 text-[1.6rem] leading-tight text-white sm:text-[1.85rem]" style="font-family:'Gloock',Georgia,serif;">{!! nl2br(e($lc['newsletter']['title'])) !!}</h2>
            </div>
            <div>
                @if (session('newsletter_success'))
                    <div class="flex items-center gap-3 rounded-lg bg-white/10 px-5 py-4 text-sm font-medium text-white">
                        <svg class="size-5 shrink-0" style="color:var(--lg-lime);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                        {{ session('newsletter_success') }}
                    </div>
                @else
                    <form action="{{ route('newsletter.store') }}" method="POST" class="lg-news">
                        @csrf
                        @include('partials.antispam')
                        <div class="lg-news-row flex flex-col gap-3 sm:flex-row">
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ $lc['newsletter']['placeholder'] }}" aria-label="E-Mail-Adresse" required>
                            <button type="submit" class="lg-btn lg-btn-lime shrink-0" style="min-height:3rem;">{{ $lc['newsletter']['button'] }}</button>
                        </div>
                        @error('email')
                            <p class="mt-2 text-xs" style="color:var(--lg-lime);">{{ $message }}</p>
                        @enderror
                        <p class="mt-3 text-xs text-white/60">{{ $lc['newsletter']['note'] }} <a href="{{ route('legal.datenschutz') }}" class="underline underline-offset-2">{{ $lc['newsletter']['note_link'] }}</a>.</p>
                    </form>
                @endif
            </div>
        </div>

        {{-- Link columns --}}
        <div class="lg-foot-cols grid grid-cols-1 gap-10 py-12 sm:grid-cols-2 xl:grid-cols-[.85fr_.85fr_1.5fr_1.1fr]">
            @foreach ([['col1_title', 'col1_links'], ['col2_title', 'col2_links']] as [$colTitle, $colLinks])
                <div class="lg-foot-links">
                    <h3>{{ $lc['footer'][$colTitle] }}</h3>
                    <ul class="mt-5 space-y-3 text-[15px]">
                        @foreach ($lc['footer'][$colLinks] as $fl)
                            <li><a href="{{ $lhref($fl['url']) }}" @if (str_starts_with($fl['url'], 'http')) target="_blank" rel="noopener" @endif>{{ $fl['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <div class="lg-foot-contact">
                <h3>{{ $lc['footer']['contact_title'] }}</h3>
                <ul class="mt-5 space-y-3.5 text-[15px]">
                    <li>
                        <a data-zw-track="whatsapp_click" data-zw-label="footer" href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Hallo Harry, wir interessieren uns für eine private Tour auf Sansibar.') }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3">
                            <span class="lg-foot-ico"><svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Zm0 2a8 8 0 0 1 6.6 12.6l-.3.4.7 2.6-2.7-.7-.4.2A8 8 0 1 1 12 4Z"/></svg></span>
                            <span class="lg-foot-long">{{ $lc['footer']['whatsapp_label'] }}</span><span class="lg-foot-short">WhatsApp</span>
                        </a>
                    </li>
                    <li>
                        <a href="tel:+{{ $whatsapp }}" class="flex items-center gap-3">
                            <span class="lg-foot-ico"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2Z"/></svg></span>
                            <span class="lg-foot-long">{{ $contactPhone }}</span><span class="lg-foot-short">Anrufen</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $contactEmail }}" class="flex items-center gap-3" style="overflow-wrap:anywhere;">
                            <span class="lg-foot-ico"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
                            <span class="lg-foot-long">{{ $contactEmail }}</span><span class="lg-foot-short">E-Mail</span>
                        </a>
                    </li>
                    <li class="lg-foot-addr flex items-center gap-3">
                        <span class="lg-foot-ico"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                        {{ \App\Models\Setting::get('contact_address', 'Sansibar, Tansania') }}
                    </li>
                </ul>
            </div>
            <div class="lg-foot-tours">
                <h3>{{ $lc['footer']['tours_title'] }}</h3>
                <ul class="mt-5 space-y-3 text-[15px]">
                    @forelse ($footerTours as $footerTour)
                        <li><a href="{{ route('tours.show', $footerTour->slug) }}">{{ $footerTour->title }}</a></li>
                    @empty
                        <li><a href="{{ route('tours.index') }}">Alle Touren ansehen</a></li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="lg-foot-bottom flex flex-col gap-5 border-t border-white/10 pt-7 text-sm text-white/65 md:flex-row md:items-center md:justify-between">
            <div class="lg-foot-brand">
                <a href="{{ route('home') }}" class="mb-3 inline-block" aria-label="{{ $siteName }} – Startseite">
                    <img src="{{ $logoLight }}" alt="{{ $siteName }}" class="zw-footer-logo" width="350" height="120" loading="lazy" decoding="async">
                </a>
                <p>© {{ date('Y') }} {{ $siteName }}. {{ $lc['footer']['copyright'] }}</p>
                <p class="mt-1 text-white/55">Entwickelt von
                    <a href="https://shamisaziz.com" target="_blank" rel="noopener" class="font-semibold text-white/85 underline decoration-[var(--lg-lime)] decoration-2 underline-offset-4 transition hover:text-[var(--lg-lime)]">Shamis Aziz</a>
                </p>
                <div class="lg-foot-legal mt-2 flex flex-wrap gap-x-4 gap-y-1">
                    <a href="{{ route('legal.impressum') }}">Impressum</a>
                    <a href="{{ route('legal.datenschutz') }}">Datenschutz</a>
                    <a href="{{ route('legal.cookies') }}">Cookie-Richtlinie</a>
                    <a href="{{ route('legal.agb') }}">AGB</a>
                </div>
            </div>
            <div class="lg-foot-social flex items-center gap-2.5">
                @if (\App\Models\Setting::get('social_instagram'))
                    <a href="{{ \App\Models\Setting::get('social_instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="lg-social">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                    </a>
                @endif
                @if (\App\Models\Setting::get('social_facebook'))
                    <a href="{{ \App\Models\Setting::get('social_facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="lg-social">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z"/></svg>
                    </a>
                @endif
                @if (\App\Models\Setting::get('social_tripadvisor'))
                    <a href="{{ \App\Models\Setting::get('social_tripadvisor') }}" target="_blank" rel="noopener noreferrer" aria-label="TripAdvisor" class="lg-social">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="7" cy="13" r="3.5"/><circle cx="17" cy="13" r="3.5"/><path d="M3.5 9.5C6 7.5 9 6.5 12 6.5s6 1 8.5 3M12 9.5l-1.5 3.5h3Z"/></svg>
                    </a>
                @endif
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="lg-social">
                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Zm0 2a8 8 0 0 1 6.6 12.6l-.3.4.7 2.6-2.7-.7-.4.2A8 8 0 1 1 12 4Z"/></svg>
                </a>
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
            <button type="button" id="zw-cookie-reject" class="lg-btn lg-btn-line flex-1 sm:flex-none" style="min-height:2.75rem;">Nur notwendige</button>
            <button type="button" id="zw-cookie-accept" class="lg-btn lg-btn-teal flex-1 sm:flex-none" style="min-height:2.75rem;">Alle akzeptieren</button>
        </div>
    </div>
</div>

@if (session('csrf_expired'))
    <div id="zw-expired" role="alert" style="position:fixed; left:1rem; right:1rem; top:6.5rem; z-index:120; margin:0 auto; max-width:32rem; display:flex; align-items:flex-start; gap:.75rem; padding:1rem 1.1rem; border-radius:1rem; background:#fff; color:var(--lg-teal); font-size:.9rem; line-height:1.5; box-shadow:0 24px 50px -16px rgba(0,0,0,.35); border:1px solid rgba(0,0,0,.06);">
        <svg style="width:1.25rem; height:1.25rem; flex:none; margin-top:.1rem; color:#d97706;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 7v6M12 16.5v.5"/></svg>
        <p style="flex:1; margin:0;">{{ session('csrf_expired') }}</p>
        <button type="button" onclick="this.parentElement.remove()" style="flex:none; opacity:.6; background:none; border:0; cursor:pointer; font-size:1rem; color:inherit;" aria-label="Schließen">✕</button>
    </div>
@endif

<script>
/*
 * Keep form tokens fresh. A page left open for hours (or across an admin
 * login/logout in the same browser) holds an outdated CSRF token and the
 * server would answer "419 Page Expired". Right before a normal form is
 * sent, fetch the current token and put it into the form.
 */
(function () {
    var url = @json(route('csrf.refresh'));
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (e.defaultPrevented || !(form instanceof HTMLFormElement) || form.dataset.zwTokenFresh) return;
        var tokenInput = form.querySelector('input[name="_token"]');
        if (!tokenInput || (form.method || '').toLowerCase() !== 'post') return;
        e.preventDefault();
        var submitter = e.submitter;
        var send = function () {
            form.dataset.zwTokenFresh = '1';
            // keep the clicked button's name/value, which form.submit() would drop
            if (submitter && submitter.name) {
                var h = document.createElement('input');
                h.type = 'hidden'; h.name = submitter.name; h.value = submitter.value;
                form.appendChild(h);
            }
            HTMLFormElement.prototype.submit.call(form);
        };
        fetch(url, { credentials: 'same-origin', cache: 'no-store', headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                if (d && d.token) {
                    form.querySelectorAll('input[name="_token"]').forEach(function (i) { i.value = d.token; });
                    var meta = document.querySelector('meta[name="csrf-token"]'); if (meta) meta.content = d.token;
                }
            })
            .catch(function () {})
            .then(send);
    });
})();
</script>

@stack('scripts')

<script>
(function () {
    // ---- Whole-page fade transition ----
    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    requestAnimationFrame(function () { document.body.classList.add('zw-loaded'); });

    if (!prefersReducedMotion) {
        document.addEventListener('click', function (e) {
            if (e.defaultPrevented) return;   // another script (e.g. a carousel drag) already handled this click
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
    var firstBlock = document.querySelector('main > *');
    if (!firstBlock || !firstBlock.matches('.hm-hero, .zw-page-hero, [data-dark-hero]')) {
        header.classList.add('is-solid');
        document.body.classList.add('lg-solid-page');
    }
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
