@extends('layouts.frontend')

@php
    $title = 'Buchen: '.$tour->title;
    $description = 'Unverbindliche Buchungsanfrage für '.$tour->title.' – Harry antwortet persönlich.';
    $robots = 'noindex, follow';
@endphp

@section('content')
<div class="pb-24 pt-32">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <nav class="text-sm text-[#0F172A]/60">
            <a href="{{ route('tours.show', $tour->slug) }}" class="hover:text-[color:var(--zanzibar-primary)]">{{ $tour->title }}</a>
            <span class="mx-2">/</span>
            <span class="text-[#0F172A]">Buchen</span>
        </nav>

        <div data-reveal class="mt-4 flex flex-col gap-8 sm:flex-row sm:items-start">
            <div class="flex-1">
                <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Buchungsanfrage</span>
                <h1 class="mt-3 text-balance font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">{{ $tour->title }}</h1>
                <p class="mt-3 text-[#0F172A]/70">
                    @if (! $tour->price_hidden)
                        Preis pro Person ab
                        <strong style="color:var(--zanzibar-primary);">{{ number_format((float) $tour->price_from, 0, ',', '.') }} {{ $tour->currency }}</strong>
                        &middot;
                    @else
                        <strong style="color:var(--zanzibar-primary);">Preis auf Anfrage</strong> &middot;
                    @endif
                    {{ $tour->duration_label }}
                </p>
                @if ($tour->price_hidden)
                    <p class="mt-2 text-sm text-[#0F172A]/60">
                        Der Preis hängt von der Personenzahl, dem Abholort und dem gewünschten Programm ab.
                    </p>
                @endif
            </div>
            <div class="zw-media-zoom h-32 w-full overflow-hidden rounded-2xl shadow-md sm:w-48">
                <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" class="size-full object-cover">
            </div>
        </div>

        <div data-reveal style="transition-delay:.1s;" class="mt-10 rounded-3xl border border-black/10 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="font-heading text-lg font-semibold" style="color:var(--zanzibar-accent);">Jetzt anfragen</h2>
            <p class="mt-1 text-sm text-[#0F172A]/60">
                Unverbindliche Anfrage für &bdquo;{{ $tour->title }}&ldquo; &ndash; Harry antwortet persönlich.
            </p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('booking.store', $tour->slug) }}" method="POST" class="mt-5 space-y-4">
                @csrf
                @include('partials.antispam')
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="customer_name" class="text-sm font-medium">Name</label>
                        <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" required class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
                    </div>
                    <div>
                        <label for="customer_email" class="text-sm font-medium">E-Mail</label>
                        <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" required class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
                    </div>
                </div>
                <div>
                    <label for="customer_phone" class="text-sm font-medium">Telefon (optional)</label>
                    <input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone') }}" class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="preferred_date" class="text-sm font-medium">Wunschdatum</label>
                        <input id="preferred_date" name="preferred_date" type="date" value="{{ old('preferred_date') }}" class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
                    </div>
                    <div>
                        <label for="travelers_count" class="text-sm font-medium">Personen</label>
                        <input id="travelers_count" name="travelers_count" type="number" min="1" max="50" value="{{ old('travelers_count', 1) }}" class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
                    </div>
                </div>
                <div>
                    <label for="message" class="text-sm font-medium">Nachricht (optional)</label>
                    <textarea id="message" name="message" rows="3" class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="zw-btn w-full rounded-full px-6 py-3 text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Buchungsanfrage senden</button>
            </form>

            <div class="mt-4 flex items-center gap-2 border-t border-black/10 pt-4 text-sm text-[#0F172A]/60">
                <span>Lieber direkt schreiben?</span>
                <a data-zw-track="whatsapp_click" data-zw-label="create.blade" href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}?text={{ rawurlencode('Hallo Harry! Ich interessiere mich für "'.$tour->title.'".') }}" target="_blank" rel="noopener noreferrer" class="zw-link-sweep inline-flex items-center gap-1 font-semibold text-[#25D366]">
                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
