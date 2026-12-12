@extends('layouts.frontend')

@php
    $title = 'Anfragestatus';
    $description = 'Status Ihrer individuellen Anfrage bei Harry Sansibar.';
    $robots = 'noindex, nofollow';

    $statusConfig = [
        'pending' => [
            'color' => '#F4B942',
            'icon' => 'M12 6v6l4 2M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z',
            'title' => 'Anfrage eingegangen',
            'text' => 'Harry meldet sich innerhalb von 24 Stunden persönlich mit einem individuellen Angebot bei Ihnen.',
        ],
        'confirmed' => [
            'color' => '#2F855A',
            'icon' => 'm9 12 2 2 4-4M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z',
            'title' => 'Angebot bestätigt',
            'text' => 'Wir freuen uns auf Sie! Sie erhalten alle Details auch per E-Mail.',
        ],
        'cancelled' => [
            'color' => '#C53030',
            'icon' => 'M18 6 6 18M6 6l12 12',
            'title' => 'Anfrage storniert',
            'text' => 'Diese Anfrage wurde storniert. Bei Fragen kontaktieren Sie uns gerne.',
        ],
        'completed' => [
            'color' => '#0E7490',
            'icon' => 'm9 12 2 2 4-4M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z',
            'title' => 'Reise abgeschlossen',
            'text' => 'Wir hoffen, Sie hatten eine wundervolle Zeit auf Sansibar!',
        ],
    ];

    $state = $enquiry ? ($statusConfig[$enquiry->status] ?? $statusConfig['pending']) : null;
@endphp

@section('content')
<div class="flex min-h-screen items-center justify-center px-4 pb-16 pt-24">
    <div data-reveal="zoom" class="w-full max-w-lg rounded-3xl border border-black/10 bg-white p-8 text-center shadow-xl shadow-black/5">
        @if (!$enquiry)
            <svg class="mx-auto size-12 text-[#0F172A]/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3M12 17h.01"/></svg>
            <h1 class="mt-4 font-heading text-2xl font-semibold" style="color:var(--zanzibar-accent);">Anfrage nicht gefunden</h1>
            <p class="mt-2 text-sm text-[#0F172A]/60">
                Wir konnten unter dieser Referenz keine Anfrage finden. Bitte prüfen Sie den Link aus
                Ihrer Bestätigungs-E-Mail.
            </p>
        @else
            <svg class="mx-auto size-12" style="color:{{ $state['color'] }};" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="{{ $state['icon'] }}"/></svg>
            <h1 class="mt-4 font-heading text-2xl font-semibold" style="color:var(--zanzibar-accent);">{{ $state['title'] }}</h1>
            <p class="mt-2 text-sm text-[#0F172A]/60">{{ $state['text'] }}</p>

            <div class="mt-6 space-y-2 rounded-xl bg-black/5 p-5 text-left text-sm">
                <p><span class="text-[#0F172A]/60">Referenz:</span> <strong>{{ $enquiry->reference }}</strong></p>
                @if ($enquiry->tour)
                    <p><span class="text-[#0F172A]/60">Tour:</span> {{ $enquiry->tour->title }}</p>
                @endif
                @if ($enquiry->preferred_date)
                    <p><span class="text-[#0F172A]/60">Datum:</span> {{ $enquiry->preferred_date->translatedFormat('d.m.Y') }}</p>
                @endif
                @if ($enquiry->travelers_count)
                    <p><span class="text-[#0F172A]/60">Personen:</span> {{ $enquiry->travelers_count }}</p>
                @endif
            </div>
        @endif

        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
            <a href="{{ route('tours.index') }}" class="zw-btn rounded-full px-6 py-3 text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Weitere Touren entdecken</a>
            <a data-zw-track="whatsapp_click" data-zw-label="confirmation.blade" href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" target="_blank" rel="noopener noreferrer" class="zw-btn rounded-full border border-black/15 px-6 py-3 text-sm font-semibold text-[#0F172A]">WhatsApp Kontakt</a>
        </div>
    </div>
</div>
@endsection
