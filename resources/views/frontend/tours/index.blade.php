@extends('layouts.frontend')

@php
    $title = $heading;
    $description = 'Alle Sansibar Touren im Überblick: Tagesausflüge und Mehrtagestouren, persönlich geführt von Ihrem deutschsprachigen Guide Harry.';
@endphp

@section('content')
<div class="pb-24 pt-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Sansibar Touren</span>
            <h1 class="mt-3 font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-accent);">{{ $heading }}</h1>
            <p class="mt-4 text-[#0F172A]/70">Von kompakten Tagesausflügen bis zu individuell geplanten Mehrtagesreisen – durchsuchen Sie unser komplettes Angebot an persönlich geführten Touren.</p>
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-2">
            <a href="{{ route('tours.index') }}" class="rounded-full px-5 py-2 text-sm font-medium transition {{ is_null($activeType) ? 'text-white' : 'bg-black/5 text-[#0F172A]/70 hover:bg-black/10' }}" @if(is_null($activeType)) style="background-color:var(--zanzibar-primary);" @endif>Alle Touren</a>
            <a href="{{ route('tours.dayTrips') }}" class="rounded-full px-5 py-2 text-sm font-medium transition {{ $activeType === 'day-trip' ? 'text-white' : 'bg-black/5 text-[#0F172A]/70 hover:bg-black/10' }}" @if($activeType === 'day-trip') style="background-color:var(--zanzibar-primary);" @endif>Tagesausflüge</a>
            <a href="{{ route('tours.multiDay') }}" class="rounded-full px-5 py-2 text-sm font-medium transition {{ $activeType === 'multi-day' ? 'text-white' : 'bg-black/5 text-[#0F172A]/70 hover:bg-black/10' }}" @if($activeType === 'multi-day') style="background-color:var(--zanzibar-primary);" @endif>Mehrtagestouren</a>

            <form method="GET" class="ml-auto flex items-center gap-2">
                <label for="sort" class="text-sm text-[#0F172A]/60">Sortieren:</label>
                <select id="sort" name="sort" onchange="this.form.submit()" class="rounded-lg border border-black/10 px-3 py-2 text-sm">
                    <option value="">Empfohlen</option>
                    <option value="price_asc" @selected(request('sort')==='price_asc')>Preis aufsteigend</option>
                    <option value="price_desc" @selected(request('sort')==='price_desc')>Preis absteigend</option>
                    <option value="rating_desc" @selected(request('sort')==='rating_desc')>Beste Bewertung</option>
                    <option value="newest" @selected(request('sort')==='newest')>Neueste</option>
                </select>
            </form>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($tours as $tour)
                <div data-reveal><x-tour-card :tour="$tour" /></div>
            @empty
                <p class="col-span-full py-12 text-center text-[#0F172A]/60">Aktuell sind keine Touren in dieser Kategorie verfügbar.</p>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $tours->links() }}
        </div>
    </div>
</div>
@endsection
