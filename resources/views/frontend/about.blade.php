@extends('layouts.frontend')

@php
    $title = 'Über Harry';
    $description = 'Lernen Sie Harry kennen: deutschsprachiger, lizenzierter Reiseleiter auf Sansibar für Gäste aus Deutschland, Österreich und der Schweiz.';
@endphp

@section('content')
<div class="pb-24 pt-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            <div data-reveal="left">
                <span class="zw-eyebrow text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Über Harry</span>
                <h1 class="mt-4 text-balance font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-accent);">Meine Mission: Sansibar wirklich erlebbar machen</h1>
                <p class="mt-5 leading-relaxed text-[#0F172A]/70">
                    Hallo und herzlich willkommen. Mein Name ist Harry. Ich bin ein deutschsprachiger und lizenzierter Reiseleiter auf Sansibar
                    und begleite seit vielen Jahren Gäste aus Deutschland, Österreich und der Schweiz.
                </p>
                <p class="mt-4 leading-relaxed text-[#0F172A]/70">
                    Gemeinsam mit meinem Team organisiere ich alles von der Abholung am Flughafen bis zum Abflug zurück – individuell auf Ihre
                    Wünsche zugeschnitten, damit Sie einen unvergesslichen Urlaub auf Sansibar erleben. Mein Ziel ist es, dass sich jeder Gast
                    nicht wie ein Tourist, sondern wie ein Freund fühlt, der die Insel von einem Einheimischen gezeigt bekommt.
                </p>
                <p class="mt-4 leading-relaxed text-[#0F172A]/70">
                    {{ \App\Models\Setting::get('about_intro_text') }}
                </p>
            </div>
            <div data-reveal="right" style="transition-delay:.1s;" class="zw-media-zoom relative aspect-[4/5] overflow-hidden rounded-3xl shadow-2xl shadow-black/10">
                @php $aboutImage = \App\Models\Setting::get('about_image'); @endphp
                @if ($aboutImage)
                    <img data-parallax="0.08" src="{{ asset('storage/'.$aboutImage) }}" alt="Harry, deutschsprachiger Reiseleiter auf Sansibar" class="size-full scale-110 object-cover">
                @else
                    <div class="size-full" style="background: linear-gradient(135deg, var(--zanzibar-primary), var(--zanzibar-accent));"></div>
                @endif
            </div>
        </div>

        <div data-reveal="zoom" class="mt-20 grid grid-cols-2 gap-8 rounded-3xl p-10 text-white shadow-xl sm:grid-cols-4" style="background: linear-gradient(135deg, var(--zanzibar-accent), color-mix(in srgb, var(--zanzibar-accent) 80%, var(--zanzibar-primary)));">
            @foreach ([
                ['value' => '12+', 'label' => 'Jahre Erfahrung'],
                ['value' => '4.800+', 'label' => 'Zufriedene Gäste'],
                ['value' => '25+', 'label' => 'Touren im Angebot'],
                ['value' => '4.9', 'label' => 'Ø Bewertung'],
            ] as $stat)
                <div class="text-center">
                    <div class="font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-secondary);">{{ $stat['value'] }}</div>
                    <p class="mt-2 text-xs text-white/70 sm:text-sm">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-24">
            <h2 data-reveal class="text-center font-heading text-3xl font-semibold" style="color:var(--zanzibar-accent);">Meine Werte</h2>
            <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['title' => 'Persönlich auf Deutsch', 'text' => 'Direkte Kommunikation ohne Übersetzung.', 'icon' => 'M5 8h14M5 8a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8'],
                    ['title' => 'Lokale Expertise', 'text' => '12+ Jahre Erfahrung vor Ort auf Sansibar.', 'icon' => 'M12 2 2 7l10 5 10-5-10-5Zm0 10 10 5-10 5-10-5 10-5Z'],
                    ['title' => 'Mit Leidenschaft', 'text' => 'Jede Tour wird mit echtem Herzblut geplant.', 'icon' => 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z'],
                    ['title' => 'Verlässlich', 'text' => 'Lizenzierte Guides und transparente Preise.', 'icon' => 'M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5l-8-3Z'],
                ] as $i => $value)
                    <div data-reveal style="transition-delay:{{ $i * 0.08 }}s;" class="zw-card-lift rounded-2xl p-6 text-center">
                        <div class="mx-auto flex size-12 items-center justify-center rounded-xl" style="background-color:color-mix(in srgb, var(--zanzibar-primary) 12%, white); color:var(--zanzibar-primary);">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $value['icon'] }}"/></svg>
                        </div>
                        <h3 class="mt-4 font-heading font-semibold" style="color:var(--zanzibar-accent);">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-sm text-[#0F172A]/70">{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-24">
            <h2 data-reveal class="text-center font-heading text-3xl font-semibold" style="color:var(--zanzibar-accent);">Mein Weg</h2>
            <div class="mx-auto mt-12 max-w-2xl space-y-8 border-l border-black/10 pl-8">
                @foreach ([
                    ['year' => '2014', 'text' => 'Harry zieht nach Sansibar und beginnt als lokaler Guide zu arbeiten.'],
                    ['year' => '2017', 'text' => 'Gründung des eigenen Tourenservices für deutschsprachige Reisende.'],
                    ['year' => '2020', 'text' => 'Erweiterung um Mehrtagesreisen und individuelle Reiseplanung.'],
                    ['year' => '2026', 'text' => 'Über 4.800 zufriedene Gäste und ein festes Team lokaler Guides.'],
                ] as $item)
                    <div data-reveal="left" class="relative">
                        <span class="absolute -left-[41px] flex size-6 items-center justify-center rounded-full text-xs font-bold text-white shadow-md" style="background-color:var(--zanzibar-primary);">&bull;</span>
                        <p class="font-heading font-semibold" style="color:var(--zanzibar-primary);">{{ $item['year'] }}</p>
                        <p class="mt-1 text-sm leading-relaxed text-[#0F172A]/70">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
