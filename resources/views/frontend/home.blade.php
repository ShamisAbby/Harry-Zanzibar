@extends('layouts.frontend')

@php
    $title = null;
    $description = 'Individuelle Sansibar Touren, Tagesausflüge und Insel-Erlebnisse mit einem deutschsprachigen Reiseleiter vor Ort.';
@endphp

@section('content')

{{-- ============ HERO ============ --}}
<section class="relative flex min-h-screen items-center overflow-hidden">
    <div class="absolute inset-0">
        @if ($heroSlides->isNotEmpty())
            <img src="{{ $heroSlides->first()->image_url }}" alt="Harry mit Gästen am Strand von Sansibar" class="size-full object-cover">
        @else
            <picture>
                <source srcset="{{ asset('images/hero-harry-guests.webp') }}" type="image/webp">
                <img src="{{ asset('images/hero-harry-guests.png') }}" alt="Harry mit Gästen am Strand von Sansibar" class="size-full object-cover">
            </picture>
        @endif
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-black/40"></div>

    {{-- Floating decorative tropical accents --}}
    <span class="zw-floating pointer-events-none absolute left-[6%] top-[22%] hidden text-3xl opacity-70 drop-shadow sm:block lg:text-4xl" aria-hidden="true">🌴</span>
    <span class="zw-floating-slow zw-floating-delay pointer-events-none absolute right-[8%] top-[18%] hidden text-2xl opacity-70 drop-shadow sm:block lg:text-3xl" aria-hidden="true">🐚</span>
    <span class="zw-floating zw-floating-delay-2 pointer-events-none absolute left-[10%] bottom-[28%] hidden text-2xl opacity-60 drop-shadow md:block" aria-hidden="true">⛵</span>
    <span class="zw-floating-slow pointer-events-none absolute right-[6%] bottom-[24%] hidden text-2xl opacity-60 drop-shadow md:block" aria-hidden="true">🐠</span>

    <div class="relative mx-auto max-w-5xl px-4 pt-24 text-center sm:px-6 lg:px-8">
        <p data-reveal class="mb-5 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-medium text-white backdrop-blur-sm">
            <span aria-hidden="true">⭐</span>
            Deutschsprachiger Reiseleiter auf Sansibar
        </p>

        <h1 data-reveal class="text-balance font-heading text-4xl font-semibold leading-[1.1] text-white sm:text-6xl lg:text-7xl" style="transition-delay:.08s;">
            Sansibar. Auf Deutsch.<br>
            <span class="font-script text-5xl font-normal sm:text-7xl lg:text-8xl" style="color:var(--zanzibar-secondary);">Persönlich erlebt.</span> <span aria-hidden="true">🌴</span>
        </h1>

        <p data-reveal class="mx-auto mt-6 max-w-2xl text-balance text-lg text-white/85" style="transition-delay:.16s;">
            {{ \App\Models\Setting::get('home_intro_text', 'Harry ist Ihr deutschsprachiger Ansprechpartner auf Sansibar – von Schnorcheltouren an traumhaften Riffen bis zu individuell geplanten Mehrtagesreisen entlang der schönsten Strände der Insel.') }}
        </p>

        <div data-reveal class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row" style="transition-delay:.24s;">
            <a href="{{ route('tours.index') }}" class="inline-flex h-12 items-center justify-center rounded-full px-8 text-base font-semibold text-white shadow-lg transition hover:-translate-y-0.5 hover:shadow-xl" style="background-color:var(--zanzibar-primary);">
                Touren entdecken
            </a>
            <a href="{{ route('contact') }}" class="inline-flex h-12 items-center justify-center gap-2 rounded-full bg-white px-8 text-base font-semibold shadow-lg transition hover:-translate-y-0.5 hover:shadow-xl" style="color:var(--zanzibar-accent);">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg>
                Direkt anfragen
            </a>
        </div>

        <div data-reveal class="mt-10 flex items-center justify-center gap-2 text-white/80" style="transition-delay:.32s;">
            <x-star-rating rating="4.9" />
            <span class="text-sm">4,9/5 aus über 500 Bewertungen</span>
        </div>
    </div>

    <x-torn-divider color="var(--zanzibar-bg)" class="absolute inset-x-0 bottom-0" />
</section>

{{-- ============ TRUST BADGES — floating card overlapping hero/tours boundary ============ --}}
<section class="relative z-10" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto -mt-16 max-w-6xl px-4 sm:-mt-20 sm:px-6 lg:px-8">
        <div data-reveal="zoom" class="rounded-[28px] bg-white p-6 shadow-2xl shadow-black/10 sm:p-8">
            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:grid-cols-5">
                @php
                    $trustBadges = [
                        ['text' => 'Deutschsprachiger Reiseleiter', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4 0-8 2-8 5v1h16v-1c0-3-4-5-8-5Z'],
                        ['text' => 'Individuelle Privattouren', 'icon' => 'M8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 0a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM4 20c0-3 2-5 4-5s4 2 4 5m0 0c0-3 2-5 4-5s4 2 4 5'],
                        ['text' => 'Lokales Wissen & Insider-Tipps', 'icon' => 'M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Zm0-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z'],
                        ['text' => 'Sicher & Zuverlässig', 'icon' => 'M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Zm-1.5 12.5L7 11l1.4-1.4 2.1 2.1 4.6-4.6L16.5 8.5l-6 6Z'],
                        ['text' => 'Faire Preise & Transparenz', 'icon' => 'M20.6 12.4 12.4 20.6a2 2 0 0 1-2.8 0l-6.2-6.2a2 2 0 0 1 0-2.8L11.6 3.4A2 2 0 0 1 13 3H19a2 2 0 0 1 2 2v6a2 2 0 0 1-.4 1.4ZM16 8h.01'],
                    ];
                @endphp
                @foreach ($trustBadges as $badge)
                    <div class="group flex flex-col items-center gap-2.5 text-center">
                        <div class="flex size-11 items-center justify-center rounded-full transition-transform duration-300 group-hover:scale-110" style="background-color:color-mix(in srgb, var(--zanzibar-primary) 10%, white); color:var(--zanzibar-primary);">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $badge['icon'] }}"/></svg>
                        </div>
                        <p class="text-xs font-medium leading-tight text-[#0F172A]/80 sm:text-sm">{{ $badge['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ FEATURED TOURS ============ --}}
<section class="py-20 sm:py-24" style="background-color:var(--zanzibar-bg);">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <span class="pointer-events-none absolute -left-2 bottom-8 text-3xl opacity-40 sm:text-4xl" aria-hidden="true">🐚</span>
        <span class="pointer-events-none absolute -right-2 top-16 text-3xl opacity-40 sm:text-4xl" aria-hidden="true">⭐</span>

        <div class="mx-auto max-w-2xl text-center">
            <h2 class="flex items-center justify-center gap-3 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">
                <span aria-hidden="true" style="color:var(--zanzibar-primary);">〜</span>
                Beliebte Touren auf Sansibar
                <span aria-hidden="true">🌴</span>
            </h2>
            <p class="mt-4 text-[#0F172A]/70">Entdecken Sie die Highlights der Gewürzinsel mit unseren beliebtesten Touren.</p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($featuredTours as $tour)
                <div data-reveal><x-tour-card :tour="$tour" /></div>
            @empty
                <p class="col-span-full text-center text-[#0F172A]/60">Bald finden Sie hier unsere Touren.</p>
            @endforelse
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('tours.index') }}" class="inline-flex items-center gap-2 rounded-full px-8 py-3 text-sm font-semibold text-white shadow-lg transition hover:opacity-90" style="background-color:var(--zanzibar-primary);">
                Alle Touren ansehen
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ============ ÜBER HARRY ============ --}}
<section class="relative overflow-hidden py-20 text-white sm:py-28" style="background-color:var(--zanzibar-accent);">
    <x-torn-divider color="var(--zanzibar-bg)" class="absolute inset-x-0 top-0" flip />

    <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-14 px-4 pt-8 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div data-reveal="left">
            <h2 class="flex items-center gap-3 font-heading text-3xl font-semibold sm:text-4xl">
                Über Harry
                <span aria-hidden="true" style="color:var(--zanzibar-secondary);">〜</span>
            </h2>
            <p class="mt-5 max-w-lg leading-relaxed text-white/80">
                Jambo! Ich bin Harry, Ihr deutschsprachiger Reiseleiter auf Sansibar. Mit Leidenschaft zeige ich Ihnen meine Heimat – echt, persönlich und mit vielen Geschichten, die Sie in keinem Reiseführer finden.
            </p>

            <ul class="mt-7 space-y-4">
                @foreach ([
                    ['text' => 'Über 10 Jahre Erfahrung', 'icon' => 'M12 8v4l3 2M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Z'],
                    ['text' => 'Persönliche Betreuung', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8c0-3.3 3.1-6 7-6s7 2.7 7 6'],
                    ['text' => 'Maßgeschneiderte Touren', 'icon' => 'M4 21v-6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v6M8 13V7a4 4 0 1 1 8 0v6'],
                ] as $point)
                    <li class="flex items-center gap-3">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full" style="background-color:rgba(255,255,255,.1); color:var(--zanzibar-secondary);">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $point['icon'] }}"/></svg>
                        </span>
                        <span class="text-white/90">{{ $point['text'] }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex items-center gap-6">
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 rounded-full px-7 py-3 text-sm font-semibold text-white shadow-lg transition hover:opacity-90" style="background-color:var(--zanzibar-primary);">
                    Mehr über mich
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <span class="font-script text-4xl" style="color:var(--zanzibar-secondary);">Harry</span>
            </div>
        </div>

        <div data-reveal="right" class="relative mx-auto max-w-md">
            <picture>
                <source srcset="{{ asset('images/about-harry-polaroid.webp') }}" type="image/webp">
                <img src="{{ asset('images/about-harry-polaroid.png') }}" alt="Harry an einem Strand auf Sansibar" class="w-full rounded-lg shadow-2xl">
            </picture>
        </div>
    </div>

    {{-- ============ STATS STRIP (nested, still inside navy section) ============ --}}
    <div class="relative mt-20 border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-8 lg:grid-cols-4">
                @foreach ([
                    ['label' => '100% individuell', 'sub' => 'Ihre Wünsche stehen im Mittelpunkt', 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8c0-3.3 3.1-6 7-6s7 2.7 7 6'],
                    ['label' => 'Beste Preise', 'sub' => 'Faire Preise ohne versteckte Kosten', 'icon' => 'M20.6 12.4 12.4 20.6a2 2 0 0 1-2.8 0l-6.2-6.2a2 2 0 0 1 0-2.8L11.6 3.4A2 2 0 0 1 13 3H19a2 2 0 0 1 2 2v6a2 2 0 0 1-.4 1.4ZM16 8h.01'],
                    ['label' => 'Flexibel & spontan', 'sub' => 'Touren nach Ihrem Zeitplan', 'icon' => 'M12 8v4l3 2M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Z'],
                    ['label' => 'Top Bewertungen', 'sub' => 'Zufriedene Gäste empfehlen mich weiter', 'icon' => 'm12 2 3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2Z'],
                ] as $stat)
                    <div class="flex items-center gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full" style="background-color:rgba(255,255,255,.08); color:var(--zanzibar-secondary);">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ $stat['icon'] }}"/></svg>
                        </span>
                        <div>
                            <p class="font-heading text-sm font-semibold text-white">{{ $stat['label'] }}</p>
                            <p class="text-xs text-white/60">{{ $stat['sub'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ CTA BANNER ============ --}}
<section class="relative overflow-hidden py-20 sm:py-24">
    <div class="absolute inset-0">
        <img src="{{ asset('storage/'.\App\Models\Setting::get('cta_image', 'tours/jozani.jpg')) }}" alt="" class="size-full object-cover">
    </div>
    <div class="absolute inset-0" style="background-color:rgba(11,61,76,.72);"></div>

    <div class="relative mx-auto flex max-w-5xl flex-col items-center gap-6 px-4 text-center sm:px-6 lg:flex-row lg:justify-between lg:text-left lg:px-8">
        <div>
            <h2 class="font-heading text-2xl font-semibold text-white sm:text-3xl">Bereit für Ihr Abenteuer auf Sansibar?</h2>
            <p class="mt-2 text-white/80">Schreiben Sie mir und ich plane Ihre persönliche Traumtour.</p>
        </div>
        <div class="flex shrink-0 flex-col gap-3 sm:flex-row">
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-12 items-center justify-center gap-2 rounded-full px-7 text-sm font-semibold text-white shadow-lg transition hover:opacity-90" style="background-color:var(--zanzibar-primary);">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                WhatsApp schreiben
            </a>
            <a href="{{ route('contact') }}" class="inline-flex h-12 items-center justify-center gap-2 rounded-full bg-white px-7 text-sm font-semibold shadow-lg transition hover:bg-white/90" style="color:var(--zanzibar-accent);">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg>
                Direkt anfragen
            </a>
        </div>
    </div>
</section>

{{-- ============ GALLERY TEASER ============ --}}
<section class="py-24 sm:py-32" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Impressionen</span>
                <h2 class="mt-3 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Sansibar in Bildern</h2>
            </div>
            <a href="{{ route('gallery') }}" class="text-sm font-semibold underline-offset-4 hover:underline" style="color:var(--zanzibar-primary);">Ganze Galerie ansehen &rarr;</a>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @php
                $teaserImages = [
                    ['label' => 'Kendwa Sandbank', 'src' => \App\Models\Setting::get('hero_image_1', 'tours/safari-blue.jpg')],
                    ['label' => 'Safari Blue Tour', 'src' => \App\Models\Setting::get('hero_image_2', 'tours/mnemba.jpg')],
                    ['label' => 'Nord-Sansibar', 'src' => \App\Models\Setting::get('hero_image_3', 'tours/nord-sansibar.jpg')],
                    ['label' => 'Stone Town', 'src' => \App\Models\Setting::get('about_image', 'tours/stone-town.jpg')],
                    ['label' => 'Jozani Regenwald', 'src' => \App\Models\Setting::get('cta_image', 'tours/jozani.jpg')],
                ];
            @endphp
            @foreach ($teaserImages as $i => $img)
                <div data-reveal class="group overflow-hidden rounded-2xl {{ $i === 0 ? 'col-span-2 row-span-2' : '' }}">
                    <img src="{{ asset('storage/'.$img['src']) }}" alt="{{ $img['label'] }}" loading="lazy" class="aspect-square size-full object-cover transition-transform duration-500 group-hover:scale-105">
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="py-24 sm:py-32" style="background-color:var(--zanzibar-bg);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Stimmen unserer Gäste</span>
            <h2 class="mt-3 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Was Reisende über uns sagen</h2>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $testimonials = [
                    ['name' => 'Sabine & Markus, Wien', 'origin' => 'Österreich', 'quote' => 'Harry hat uns Sansibar auf Deutsch so nahegebracht, wie es kein Reiseführer könnte. Safari Blue war der Höhepunkt unserer Flitterwochen.', 'rating' => 5, 'tour' => 'Safari Blue & Nord-Sansibar Kombireise'],
                    ['name' => 'Familie Weber, München', 'origin' => 'Deutschland', 'quote' => 'Mit zwei Kindern war uns wichtig, dass alles reibungslos läuft. Harry hat jedes Detail durchdacht – von der Abholung bis zum letzten Sonnenuntergang.', 'rating' => 5, 'tour' => 'Jozani Forest & Gewürztour'],
                    ['name' => 'Thomas Keller, Zürich', 'origin' => 'Schweiz', 'quote' => 'Persönlicher, authentischer und professioneller geht es nicht. Die Mnemba-Tour war eines der eindrücklichsten Erlebnisse meines Lebens.', 'rating' => 5, 'tour' => 'Mnemba Island Schnorcheltour'],
                ];
            @endphp
            @foreach ($testimonials as $t)
                <figure data-reveal class="zw-card-lift flex h-full flex-col rounded-3xl border border-black/5 bg-white p-8 shadow-sm">
                    <svg class="size-8" style="color:var(--zanzibar-primary); opacity:.3;" viewBox="0 0 24 24" fill="currentColor"><path d="M9 7H6a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v3H5v2h2a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Zm10 0h-3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v3h-2v2h2a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Z"/></svg>
                    <x-star-rating :rating="$t['rating']" size="size-3.5" />
                    <blockquote class="mt-4 flex-1 text-balance text-sm leading-relaxed text-[#0F172A]/90">&bdquo;{{ $t['quote'] }}&ldquo;</blockquote>
                    <figcaption class="mt-6 border-t border-black/10 pt-4">
                        <p class="font-heading font-semibold" style="color:var(--zanzibar-accent);">{{ $t['name'] }}</p>
                        <p class="text-xs text-[#0F172A]/60">{{ $t['origin'] }} &middot; {{ $t['tour'] }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ LATEST BLOG ============ --}}
@if ($latestPosts->isNotEmpty())
<section class="bg-white py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Vom Blog</span>
                <h2 class="mt-3 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Reisetipps & Insider-Wissen</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold underline-offset-4 hover:underline" style="color:var(--zanzibar-primary);">Alle Artikel &rarr;</a>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($latestPosts as $post)
                <x-blog-card :post="$post" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ FAQ ============ --}}
<section id="faq" class="scroll-mt-24 bg-white py-24 sm:py-32">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Häufige Fragen</span>
            <h2 class="mt-3 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Gut zu wissen</h2>
        </div>

        <x-faq-accordion :faqs="[
            ['question' => 'Sprechen die Reiseleiter wirklich Deutsch?', 'answer' => 'Ja. Harry und sein Team führen alle Touren persönlich auf Deutsch durch – keine Übersetzung, keine Missverständnisse, sondern echte Kommunikation auf Augenhöhe.'],
            ['question' => 'Wie läuft die Buchung und Bezahlung ab?', 'answer' => 'Sie stellen eine Anfrage über das Buchungsformular oder WhatsApp, erhalten eine persönliche Bestätigung mit allen Details und bezahlen bequem vor Ort oder per Überweisung.'],
            ['question' => 'Sind die Touren auch für Familien mit Kindern geeignet?', 'answer' => 'Absolut. Viele unserer Ausflüge, etwa Safari Blue oder Prison Island, sind bei Familien besonders beliebt. Wir passen Tempo und Programm gerne an Kinder an.'],
            ['question' => 'Was ist, wenn ich auch eine Tansania-Safari machen möchte?', 'answer' => 'Unsere Safari-Erlebnisse auf dem Festland organisieren wir über unsere Schwesterseite Safari Mit Harry – wir verlinken Sie dorthin, sobald Sie Interesse haben.'],
        ]" />
    </div>
</section>

{{-- ============ NEWSLETTER ============ --}}
@include('frontend.partials.newsletter')

@endsection
