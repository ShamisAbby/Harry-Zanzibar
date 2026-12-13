@extends('layouts.frontend')

@php
    $title = $destination->meta_title ?: $destination->name.' – Sansibar entdecken';
    $description = $destination->meta_description ?: ($destination->intro ?: \Illuminate\Support\Str::limit(strip_tags((string) $destination->description), 155));
    $ogImage = $destination->image_url;
    $paragraphs = collect(preg_split("/\R{2,}/", trim((string) $destination->description)))->filter(fn ($p) => trim($p) !== '');
    $whatsapp = preg_replace('/\D/', '', (string) \App\Models\Setting::get('whatsapp_number', '255628256724'));
    $waText = rawurlencode('Hallo Harry, ich interessiere mich für eine Tour nach '.$destination->name.'.');
@endphp

@push('head')
<style>
    .dsp-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 2.5rem; }
    @media (min-width: 1024px) { .dsp-grid { grid-template-columns: minmax(0, 1fr) 21rem; gap: 4rem; align-items: start; } }
    .dsp-text p { font-size: 1.05rem; line-height: 1.85; color: var(--lg-text); }
    .dsp-text p + p { margin-top: 1.1rem; }
    .dsp-box { position: sticky; top: 6.5rem; padding: 1.75rem; border-radius: 1.2rem 1.2rem 3.5rem 1.2rem; background: var(--lg-teal); color: #fff; }
    .dsp-box h2 { font-family: 'Gloock', Georgia, serif; font-size: 1.5rem; line-height: 1.2; }
    .dsp-stat { display: flex; align-items: center; gap: .75rem; padding: .8rem 0; border-bottom: 1px solid rgba(255,255,255,.12); font-size: .92rem; }
    .dsp-stat svg { width: 1.2rem; height: 1.2rem; color: var(--lg-lime); flex: none; }
    .dsp-crumbs { display: flex; flex-wrap: wrap; gap: .45rem; font-size: .82rem; color: var(--lg-text); }
    .dsp-crumbs a { color: var(--lg-teal); font-weight: 600; text-decoration: none; }
    .dsp-crumbs a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')
<x-page-hero eyebrow="Reiseziel" :title="$destination->name" :subtitle="$destination->intro ?: $destination->tagline" :image="$destination->image_url" />

<section class="lg-sec" style="padding-bottom:3rem;">
    <div class="lg-wrap">
        <nav class="dsp-crumbs mb-8" aria-label="Brotkrumen">
            <a href="{{ route('home') }}">Home</a><span>/</span>
            <a href="{{ route('destinations.index') }}">Reiseziele</a><span>/</span>
            <span aria-current="page">{{ $destination->name }}</span>
        </nav>

        <div class="dsp-grid">
            <div data-reveal="left">
                @if ($destination->tagline)<span class="lg-eyebrow">{{ $destination->tagline }}</span>@endif
                <h2 class="lg-title">{{ $destination->name }} entdecken</h2>
                <div class="dsp-text mt-5">
                    @forelse ($paragraphs as $p)
                        <p>{!! nl2br(e(trim($p))) !!}</p>
                    @empty
                        <p>{{ $destination->intro }}</p>
                    @endforelse
                </div>
            </div>

            <aside data-reveal="right">
                <div class="dsp-box">
                    <span class="lg-eyebrow" style="color:var(--lg-lime);">Ihre Tour planen</span>
                    <h2 class="mt-2">{{ $destination->name }} mit Harry erleben</h2>
                    <div class="mt-4">
                        <div class="dsp-stat"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $tours->count() }} {{ $tours->count() === 1 ? 'passende Tour' : 'passende Touren' }}</div>
                        <div class="dsp-stat"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.97-4.03 9-9 9-1.5 0-2.9-.37-4.14-1.02L3 21l1.02-3.86A8.96 8.96 0 0 1 3 12c0-4.97 4.03-9 9-9s9 4.03 9 9Z"/></svg>Begleitung auf Deutsch</div>
                        <div class="dsp-stat" style="border:0;"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h14M6 17V9.5L8.5 5h7L18 9.5V17"/></svg>Abholung vom Hotel</div>
                    </div>
                    <div class="mt-5 flex flex-col gap-2.5">
                        <a href="{{ route('contact') }}" class="lg-btn lg-btn-lime" data-zw-track="enquiry_click" data-zw-label="destination-{{ $destination->slug }}">Unverbindlich anfragen</a>
                        <a href="https://wa.me/{{ $whatsapp }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer" class="lg-btn lg-btn-ghost" data-zw-track="whatsapp_click" data-zw-label="destination-{{ $destination->slug }}">Per WhatsApp fragen</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="lg-sec lg-sky" id="touren">
    <div class="lg-wrap">
        <div class="lg-head-c" data-reveal>
            <span class="lg-eyebrow">Touren</span>
            <h2 class="lg-title">Touren nach {{ $destination->name }}</h2>
        </div>
        @if ($tours->isNotEmpty())
            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($tours as $tour)
                    <div data-reveal style="transition-delay:{{ min($loop->index, 5) * .06 }}s;"><x-tour-card :tour="$tour" /></div>
                @endforeach
            </div>
        @else
            <div class="mx-auto mt-8 max-w-xl text-center" data-reveal>
                <p style="color:var(--lg-text);">Für {{ $destination->name }} planen wir Ihre Tour gern ganz individuell.</p>
                <a href="{{ route('contact') }}" class="lg-btn lg-btn-teal mt-5">Tour anfragen</a>
            </div>
        @endif
    </div>
</section>

@if ($others->isNotEmpty())
<section class="lg-sec">
    <div class="lg-wrap">
        <div class="flex flex-wrap items-end justify-between gap-4" data-reveal>
            <div>
                <span class="lg-eyebrow">Weiter entdecken</span>
                <h2 class="lg-title">Weitere Reiseziele</h2>
            </div>
            <a href="{{ route('destinations.index') }}" class="font-semibold underline underline-offset-4" style="color:var(--lg-teal);">Alle Reiseziele</a>
        </div>
        <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($others as $other)
                <div data-reveal style="transition-delay:{{ $loop->index * .06 }}s;"><x-destination-card :destination="$other" /></div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

@push('schema')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'TouristDestination',
            'name' => $destination->name,
            'description' => $description,
            'image' => $destination->image_url,
            'url' => route('destinations.show', $destination->slug),
            'containedInPlace' => ['@type' => 'Place', 'name' => 'Sansibar, Tansania'],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Reiseziele', 'item' => route('destinations.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $destination->name, 'item' => route('destinations.show', $destination->slug)],
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush
