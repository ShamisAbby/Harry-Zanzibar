@extends('layouts.frontend')

@php
    $title = 'Touren durchsuchen';
    $description = 'Durchsuchen Sie alle Sansibar Touren nach Stichwort, Ort oder Reisegruppengröße.';
    $robots = 'noindex, follow';
@endphp

@section('content')
<div class="pb-24 pt-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-reveal class="max-w-2xl">
            <span class="zw-eyebrow text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Suche</span>
            <h1 class="mt-4 text-balance font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-accent);">Finden Sie Ihre Tour</h1>
        </div>

        <form data-reveal style="transition-delay:.08s;" method="GET" action="{{ route('tours.search') }}" class="mt-8 grid grid-cols-1 gap-3 rounded-2xl border border-black/10 bg-white p-5 shadow-sm sm:grid-cols-[2fr_1fr_auto]">
            <input type="text" name="q" value="{{ $term }}" placeholder="z. B. Safari Blue, Stone Town, Schnorcheln …" class="rounded-lg border border-black/10 px-4 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
            <input type="number" name="travelers" min="1" max="50" value="{{ $travelers ?: '' }}" placeholder="Personen" class="rounded-lg border border-black/10 px-4 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
            <button type="submit" class="zw-btn rounded-lg px-6 py-2.5 text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Suchen</button>
        </form>

        <p class="mt-8 text-sm text-[#0F172A]/60">{{ $tours->total() }} Ergebnis(se) @if($term) für &bdquo;{{ $term }}&ldquo; @endif</p>

        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($tours as $i => $tour)
                <div data-reveal style="transition-delay:{{ min($i % 6, 5) * 0.06 }}s;"><x-tour-card :tour="$tour" /></div>
            @empty
                <p class="col-span-full py-12 text-center text-[#0F172A]/60">Keine Touren gefunden. Versuchen Sie einen anderen Suchbegriff.</p>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $tours->links() }}
        </div>
    </div>
</div>
@endsection
