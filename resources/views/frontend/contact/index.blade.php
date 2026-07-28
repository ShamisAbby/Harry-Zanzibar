@extends('layouts.frontend')

@php
    $title = 'Kontakt';
    $description = 'Kontaktieren Sie Harry direkt: per Formular, WhatsApp, Telefon oder E-Mail – für Fragen zu Touren, Buchungen oder individuellen Reiseplänen.';
@endphp

@section('content')
<div class="relative overflow-hidden pb-28 pt-40" style="background:linear-gradient(180deg, color-mix(in srgb, var(--zanzibar-primary) 7%, white) 0%, white 55%);">
    <div class="pointer-events-none absolute -right-32 -top-32 size-96 rounded-full opacity-[.08] blur-3xl" style="background:var(--zanzibar-primary);" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-reveal class="max-w-2xl">
            <span class="zw-eyebrow text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Kontakt</span>
            <h1 class="mt-4 text-balance font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-accent);">Sprechen Sie mit Harry</h1>
            <p class="mt-5 text-lg leading-relaxed text-[#0F172A]/70">
                Haben Sie Fragen zu einer Tour, möchten Sie eine individuelle Reise planen oder einfach
                mehr über Sansibar erfahren? Wir freuen uns auf Ihre Nachricht.
            </p>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-12 lg:grid-cols-3">
            <div data-reveal="left" class="lg:col-span-2">
                @if (session('success'))
                    <div class="rounded-3xl border border-black/10 bg-white p-8 text-center shadow-sm">
                        <svg class="mx-auto size-10 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                        <h3 class="mt-4 font-heading text-lg font-semibold" style="color:var(--zanzibar-accent);">Nachricht gesendet!</h3>
                        <p class="mt-2 text-sm text-[#0F172A]/70">{{ session('success') }}</p>
                    </div>
                @else
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4 rounded-3xl border border-black/10 bg-white p-8 shadow-sm">
                        @csrf
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="text-sm font-medium">Name</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
                                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="text-sm font-medium">E-Mail</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
                                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label for="subject" class="text-sm font-medium">Betreff (optional)</label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">
                        </div>
                        <div>
                            <label for="message" class="text-sm font-medium">Nachricht</label>
                            <textarea id="message" name="message" rows="5" required class="mt-1.5 w-full rounded-lg border border-black/10 px-3 py-2.5 text-sm transition-colors focus:border-[color:var(--zanzibar-primary)] focus:outline-none">{{ old('message') }}</textarea>
                            @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="zw-btn rounded-full px-8 py-3 text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Nachricht senden</button>
                    </form>
                @endif
            </div>

            <div data-reveal="right" class="space-y-6">
                <div class="zw-card-lift rounded-3xl border border-black/10 bg-white p-6 shadow-sm">
                    <h2 class="font-heading font-semibold" style="color:var(--zanzibar-accent);">Kontaktdaten</h2>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li class="flex items-start gap-2">
                            <svg class="mt-0.5 size-4 shrink-0" style="color:var(--zanzibar-primary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            {{ \App\Models\Setting::get('contact_address', 'Nungwi, Sansibar, Tansania') }}
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="size-4 shrink-0" style="color:var(--zanzibar-primary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.68 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.32 1.85.55 2.81.68A2 2 0 0 1 22 16.92Z"/></svg>
                            <a href="tel:+{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" class="zw-link-sweep transition-colors hover:text-[color:var(--zanzibar-primary)]">{{ \App\Models\Setting::get('contact_phone', '+255 628 256 724') }}</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="size-4 shrink-0" style="color:var(--zanzibar-primary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg>
                            <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}" class="zw-link-sweep transition-colors hover:text-[color:var(--zanzibar-primary)]">{{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="size-4 shrink-0" style="color:var(--zanzibar-primary);" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z"/></svg>
                            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '255628256724') }}" target="_blank" rel="noopener noreferrer" class="zw-link-sweep transition-colors hover:text-[color:var(--zanzibar-primary)]">WhatsApp-Chat starten</a>
                        </li>
                    </ul>
                </div>

                <div class="zw-card-lift rounded-3xl border border-black/10 bg-white p-6 shadow-sm">
                    <h2 class="flex items-center gap-2 font-heading font-semibold" style="color:var(--zanzibar-accent);">
                        <svg class="size-4" style="color:var(--zanzibar-primary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        Erreichbarkeit
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-[#0F172A]/70">
                        Täglich von 8:00 &ndash; 20:00 Uhr (Ostafrikanische Zeit).<br>
                        Bei dringenden Anliegen während einer laufenden Tour erreichen Sie uns jederzeit per WhatsApp.
                    </p>
                </div>

                <div class="overflow-hidden rounded-3xl border border-black/10 shadow-sm">
                    <iframe title="Standort Nungwi, Sansibar" src="https://www.openstreetmap.org/export/embed.html?bbox=39.24,-5.76,39.32,-5.70&marker=-5.7269,39.2925&layer=mapnik" class="h-56 w-full" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
