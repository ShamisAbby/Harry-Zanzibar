@extends('layouts.admin')

@section('title', 'Einstellungen')
@section('page-title', 'Einstellungen')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
    @csrf
    @method('PUT')

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700"><i class="fa-solid fa-house mr-1 text-[var(--zanzibar-primary)]"></i> Allgemein</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Website-Name</label>
                <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Kontakt-E-Mail</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Kontakt-Telefon</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">WhatsApp-Nummer</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Kontakt-Adresse</label>
                <input type="text" name="contact_address" value="{{ old('contact_address', $settings['contact_address']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Geschäftszeiten</label>
                <input type="text" name="business_hours" value="{{ old('business_hours', $settings['business_hours']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
        </div>
        <div class="mt-4">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="maintenance_mode" value="1" @checked(old('maintenance_mode', $settings['maintenance_mode']))
                       class="rounded border-slate-300 text-[var(--zanzibar-primary)] focus:ring-[var(--zanzibar-primary)]">
                Wartungsmodus aktivieren
            </label>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700"><i class="fa-solid fa-share-nodes mr-1 text-[var(--zanzibar-primary)]"></i> Social Media</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Instagram-URL</label>
                <input type="url" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Facebook-URL</label>
                <input type="url" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">TripAdvisor-URL</label>
                <input type="url" name="social_tripadvisor" value="{{ old('social_tripadvisor', $settings['social_tripadvisor']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">TikTok-URL</label>
                <input type="url" name="social_tiktok" value="{{ old('social_tiktok', $settings['social_tiktok']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">YouTube-URL</label>
                <input type="url" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">LinkedIn-URL</label>
                <input type="url" name="social_linkedin" value="{{ old('social_linkedin', $settings['social_linkedin']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Google-Bewertungslink</label>
                <input type="url" name="google_review_url" value="{{ old('google_review_url', $settings['google_review_url']) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700"><i class="fa-solid fa-chart-line mr-1 text-[var(--zanzibar-primary)]"></i> Tracking & Analytics</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach ([
                'ga4_id' => 'Google Analytics 4 ID',
                'gtm_id' => 'Google Tag Manager ID',
                'google_ads_id' => 'Google Ads ID',
                'meta_pixel_id' => 'Meta Pixel ID',
                'ms_clarity_id' => 'Microsoft Clarity ID',
                'bing_webmaster_id' => 'Bing Webmaster ID',
                'tiktok_pixel_id' => 'TikTok Pixel ID',
                'pinterest_tag_id' => 'Pinterest Tag ID',
                'google_site_verification' => 'Google Site Verification',
            ] as $key => $label)
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
                    <input type="text" name="{{ $key }}" value="{{ old($key, $settings[$key]) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">Speichern</button>
    </div>
</form>
@endsection
