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
            <img src="{{ $heroSlides->first()->image_url }}" alt="Sansibar Strand" class="size-full object-cover">
        @else
            <div class="size-full" style="background: linear-gradient(135deg, var(--zanzibar-primary), var(--zanzibar-accent));"></div>
        @endif
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-black/40"></div>

    <div class="relative mx-auto max-w-5xl px-4 pt-24 text-center sm:px-6 lg:px-8">
        <p class="mb-5 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-medium text-white backdrop-blur-sm">
            <span class="size-2 rounded-full" style="background-color:var(--zanzibar-secondary);"></span>
            Deutschsprachiger Reiseleiter auf Sansibar
        </p>

        <h1 class="text-balance font-heading text-4xl font-semibold leading-[1.1] text-white sm:text-6xl lg:text-7xl">
            Sansibar. Auf Deutsch. Persönlich erlebt.
        </h1>

        <p class="mx-auto mt-6 max-w-2xl text-balance text-lg text-white/85">
            {{ \App\Models\Setting::get('home_intro_text', 'Individuelle Touren, Tagesausflüge und Reiseerlebnisse auf der Gewürzinsel – geplant und geführt von Harry, Ihrem deutschsprachigen Guide vor Ort.') }}
        </p>

        <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
            <a href="{{ route('tours.index') }}" class="inline-flex h-12 items-center justify-center rounded-full px-8 text-base font-semibold text-white shadow-lg transition hover:opacity-90" style="background-color:var(--zanzibar-primary);">
                Touren entdecken
            </a>
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-12 items-center justify-center gap-2 rounded-full border border-white/40 bg-white/5 px-8 text-base font-semibold text-white transition hover:bg-white/15">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                Direkt anfragen
            </a>
        </div>

        <div class="mt-10 flex items-center justify-center gap-2 text-white/80">
            <x-star-rating rating="4.9" />
            <span class="text-sm">4.9/5 aus über 500 Bewertungen</span>
        </div>
    </div>
</section>

{{-- ============ FEATURED TOURS ============ --}}
<section class="bg-white py-24 sm:py-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Erlebnisse</span>
            <h2 class="mt-3 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Unsere beliebtesten Touren & Ausflüge</h2>
            <p class="mt-4 text-[#0B3D4C]/70">Von entspannten Tagesausflügen bis zu individuell geplanten Mehrtagesreisen – jede Tour wird persönlich von Harry geführt.</p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($featuredTours as $tour)
                <div data-reveal><x-tour-card :tour="$tour" /></div>
            @empty
                <p class="col-span-full text-center text-[#0B3D4C]/60">Bald finden Sie hier unsere Touren.</p>
            @endforelse
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('tours.index') }}" class="inline-flex items-center justify-center rounded-full border-2 px-8 py-3 text-sm font-semibold transition hover:text-white" style="border-color:var(--zanzibar-primary); color:var(--zanzibar-primary);" onmouseover="this.style.backgroundColor='var(--zanzibar-primary)'" onmouseout="this.style.backgroundColor='transparent'">
                Alle Touren ansehen
            </a>
        </div>
    </div>
</section>

{{-- ============ WHY HARRY ============ --}}
<section class="py-24 sm:py-32" style="background-color:#FAF7F2;">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Warum Harry</span>
            <h2 class="mt-3 font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">Ihr persönlicher Zugang zu Sansibar</h2>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $reasons = [
                    ['title' => 'Wirklich auf Deutsch', 'text' => 'Keine Übersetzung, keine Missverständnisse – Harry und sein Team führen jede Tour persönlich auf Deutsch durch.', 'icon' => 'M5 8h14M5 8a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8'],
                    ['title' => '12+ Jahre vor Ort', 'text' => 'Über ein Jahrzehnt Erfahrung auf Sansibar bedeutet: die richtigen Orte, zur richtigen Zeit, abseits der Touristenmassen.', 'icon' => 'M12 2 2 7l10 5 10-5-10-5Zm0 10 10 5-10 5-10-5 10-5Z'],
                    ['title' => 'Persönlich geplant', 'text' => 'Jede Reise wird individuell auf Sie abgestimmt – für Familien, Flitterwöchner und Abenteurer gleichermaßen.', 'icon' => 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z'],
                    ['title' => 'Verlässlich & sicher', 'text' => 'Lizenzierte Guides, geprüfte Boote und Fahrzeuge, transparente Preise – Ihre Sicherheit hat Priorität.', 'icon' => 'M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Z'],
                ];
            @endphp
            @foreach ($reasons as $reason)
                <div data-reveal class="group rounded-2xl border border-black/10 bg-white p-6 transition-shadow hover:shadow-lg">
                    <div class="flex size-12 items-center justify-center rounded-xl" style="background-color:color-mix(in srgb, var(--zanzibar-primary) 12%, white); color:var(--zanzibar-primary);">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $reason['icon'] }}"/></svg>
                    </div>
                    <h3 class="mt-5 font-heading text-lg font-semibold" style="color:var(--zanzibar-accent);">{{ $reason['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#0B3D4C]/70">{{ $reason['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ STATS ============ --}}
<section class="py-24 text-white sm:py-28" style="background-color:var(--zanzibar-accent);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 lg:grid-cols-4">
            @foreach ([
                ['value' => '12+', 'label' => 'Jahre Erfahrung auf Sansibar'],
                ['value' => '4.800+', 'label' => 'Zufriedene Reisende'],
                ['value' => '25+', 'label' => 'Einzigartige Touren & Ausflüge'],
                ['value' => '4.9', 'label' => 'Ø Bewertung (Google & TripAdvisor)'],
            ] as $stat)
                <div class="text-center">
                    <div class="font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-secondary);">{{ $stat['value'] }}</div>
                    <p class="mt-2 text-sm text-white/70 sm:text-base">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ GALLERY TEASER ============ --}}
<section class="py-24 sm:py-32" style="background-color:#FAF7F2;">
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
<section class="py-24 sm:py-32" style="background-color:#FAF7F2;">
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
                <figure data-reveal class="flex h-full flex-col rounded-2xl border border-black/10 bg-white p-8">
                    <svg class="size-8" style="color:var(--zanzibar-primary); opacity:.3;" viewBox="0 0 24 24" fill="currentColor"><path d="M9 7H6a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v3H5v2h2a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Zm10 0h-3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v3h-2v2h2a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Z"/></svg>
                    <x-star-rating :rating="$t['rating']" size="size-3.5" />
                    <blockquote class="mt-4 flex-1 text-balance text-sm leading-relaxed text-[#0B3D4C]/90">&bdquo;{{ $t['quote'] }}&ldquo;</blockquote>
                    <figcaption class="mt-6 border-t border-black/10 pt-4">
                        <p class="font-heading font-semibold" style="color:var(--zanzibar-accent);">{{ $t['name'] }}</p>
                        <p class="text-xs text-[#0B3D4C]/60">{{ $t['origin'] }} &middot; {{ $t['tour'] }}</p>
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
<section class="bg-white py-24 sm:py-32">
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
