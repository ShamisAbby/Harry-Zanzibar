@extends('layouts.frontend')

@php
    $title = 'Vielen Dank für Ihre Anfrage';
    $description = 'Ihre Anfrage ist bei uns eingegangen. Harry und sein Team melden sich persönlich bei Ihnen.';
    // Never index a conversion destination: it has no search value and would
    // let people land here without converting, inflating the conversion count.
    $robots = 'noindex, follow';
    $waNumber = \App\Models\Setting::get('whatsapp_number', '255628256724');
    $waUrl = 'https://wa.me/'.$waNumber.'?text='.rawurlencode(
        'Hallo Harry, wir interessieren uns für eine private Tour auf Sansibar. '
        .'Unser Hotel ist … und wir sind … Personen.'
    );
@endphp

@section('content')
<div class="pb-24 pt-32">
    <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">

        <div class="mx-auto flex size-16 items-center justify-center rounded-full"
             style="background-color:color-mix(in srgb, var(--zanzibar-primary) 12%, white);">
            <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 style="color:var(--zanzibar-primary);"><path d="m5 13 4 4L19 7"/></svg>
        </div>

        <h1 class="mt-6 text-balance font-heading text-3xl font-semibold sm:text-4xl"
            style="color:var(--zanzibar-accent);">Vielen Dank für Ihre Anfrage</h1>

        <p class="mt-4 leading-relaxed text-[#0F172A]/70">
            Ihre Anfrage ist bei uns eingegangen. Harry oder ein deutschsprachiger Guide aus seinem Team
            meldet sich persönlich bei Ihnen – in der Regel innerhalb von 24 Stunden.
        </p>

        <p class="mt-3 leading-relaxed text-[#0F172A]/70">
            Sie erhalten von uns alle Informationen zur Tour, ein individuelles Angebot sowie die
            Zahlungs- und Stornierungsbedingungen, bevor Sie verbindlich buchen.
        </p>

        <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:justify-center">
            <a href="{{ $waUrl }}" target="_blank" rel="noopener"
               data-zw-track="whatsapp_click" data-zw-label="danke-seite"
               class="zw-btn inline-flex items-center justify-center gap-2 rounded-full px-7 py-3 text-sm font-semibold text-white"
               style="background-color:#25D366;">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.7 4.8-1.3A10 10 0 1 0 12 2Z"/></svg>
                Harry auf WhatsApp schreiben
            </a>
            <a href="{{ route('tours.index') }}"
               class="inline-flex items-center justify-center rounded-full border border-black/10 px-7 py-3 text-sm font-semibold text-[#0F172A] transition-colors hover:bg-black/5">
                Weitere Touren ansehen
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Conversion signal. Fires once, on the thank-you page only, so it counts a
     completed enquiry rather than a button click. The dataLayer push works for
     GA4 and Google Ads via Google Tag Manager; the gtag fallback covers a
     direct gtag.js install. Both are no-ops if no tag is configured. --}}
<script>
(function () {
    var payload = {
        event: 'generate_lead',
        lead_type: @json(session('enquiry_type', 'anfrage')),
        page_location: window.location.href
    };
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(payload);
    if (typeof window.gtag === 'function') {
        window.gtag('event', 'generate_lead', payload);
    }
})();
</script>
@endpush
