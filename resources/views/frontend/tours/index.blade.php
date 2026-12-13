@extends('layouts.frontend')

@php
    $description = match ($activeType ?? null) {
        'day-trip' => 'Tagesausflüge auf Sansibar mit deutschsprachigem Guide: Safari Blue, Mnemba Schnorcheln, Stone Town, Prison Island & Jozani Forest – privat und flexibel.',
        'multi-day' => 'Mehrtagestouren auf Sansibar und Safaris in Tansania – individuell geplant und persönlich auf Deutsch begleitet von Harry, Ihrem Reiseleiter vor Ort.',
        default => 'Alle Sansibar Touren im Überblick: Tagesausflüge und Mehrtagestouren, privat und persönlich geführt von Ihrem deutschsprachigen Guide Harry.',
    };
    $title = match ($activeType ?? null) {
        'day-trip' => 'Sansibar Tagesausflüge mit deutschem Guide',
        'multi-day' => 'Sansibar Mehrtagestouren & Rundreisen',
        default => 'Sansibar Touren & Ausflüge auf Deutsch',
    };
@endphp

@section('content')
{{-- Hero band. The site header is transparent with white text until the
     visitor scrolls, so this page previously opened on a near-white gradient
     and the logo and navigation were invisible against it. A dark image
     behind the header fixes that and gives the page a proper opening.
     The image is settings-driven (tours_hero_image) so it can be changed in
     the admin panel without touching this file. --}}
<x-page-hero
    eyebrow="Sansibar Touren"
    :title="$heading"
    subtitle="Von kompakten Tagesausflügen bis zu individuell geplanten Mehrtagesreisen – durchsuchen Sie unser komplettes Angebot."
    setting="tours_hero_image"
    image="images/harry-mit-gaesten.jpg" />

<div class="relative overflow-hidden pb-28 pt-14">
    <div class="pointer-events-none absolute -right-32 -top-32 size-96 rounded-full opacity-[.08] blur-3xl" style="background:var(--zanzibar-primary);" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-24 top-64 size-72 rounded-full opacity-[.10] blur-3xl" style="background:var(--zanzibar-secondary);" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


        <div data-reveal style="transition-delay:.08s;" class="mt-10 flex flex-wrap items-center gap-2">
            <a href="{{ route('tours.index') }}" class="rounded-full px-5 py-2 text-sm font-medium transition-all duration-300 {{ is_null($activeType) ? 'text-white shadow-md' : 'bg-black/5 text-[#0F172A]/70 hover:bg-black/10' }}" @if(is_null($activeType)) style="background-color:var(--zanzibar-primary);" @endif>Alle Touren</a>
            <a href="{{ route('tours.dayTrips') }}" class="rounded-full px-5 py-2 text-sm font-medium transition-all duration-300 {{ $activeType === 'day-trip' ? 'text-white shadow-md' : 'bg-black/5 text-[#0F172A]/70 hover:bg-black/10' }}" @if($activeType === 'day-trip') style="background-color:var(--zanzibar-primary);" @endif>Tagesausflüge</a>
            <a href="{{ route('tours.multiDay') }}" class="rounded-full px-5 py-2 text-sm font-medium transition-all duration-300 {{ $activeType === 'multi-day' ? 'text-white shadow-md' : 'bg-black/5 text-[#0F172A]/70 hover:bg-black/10' }}" @if($activeType === 'multi-day') style="background-color:var(--zanzibar-primary);" @endif>Mehrtagestouren</a>

            <form method="GET" class="ml-auto flex items-center gap-2">
                <label for="sort" class="text-sm text-[#0F172A]/60">Sortieren:</label>
                <select id="sort" name="sort" onchange="this.form.submit()" class="rounded-lg border border-black/10 px-3 py-2 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
                    <option value="">Empfohlen</option>
                    <option value="price_asc" @selected(request('sort')==='price_asc')>Preis aufsteigend</option>
                    <option value="price_desc" @selected(request('sort')==='price_desc')>Preis absteigend</option>
                    <option value="rating_desc" @selected(request('sort')==='rating_desc')>Beste Bewertung</option>
                    <option value="newest" @selected(request('sort')==='newest')>Neueste</option>
                </select>
            </form>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($tours as $i => $tour)
                <div data-reveal style="transition-delay:{{ min($i % 6, 5) * 0.06 }}s;"><x-tour-card :tour="$tour" /></div>
            @empty
                <p class="col-span-full py-12 text-center text-[#0F172A]/60">Aktuell sind keine Touren in dieser Kategorie verfügbar.</p>
            @endforelse
        </div>

        <div class="mt-14">
            {{ $tours->links() }}
        </div>
    </div>
</div>
@endsection
