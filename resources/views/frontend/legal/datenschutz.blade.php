@extends('layouts.frontend')

@php
    $title = 'Datenschutz';
    $description = 'Datenschutzerklärung gemäß DSGVO.';
    $robots = 'noindex, follow';
@endphp

@section('content')
<x-legal-page title="Datenschutzerklärung" updatedAt="Juli 2026">
    <h2>1. Verantwortlicher</h2>
    <p>
        Verantwortlich für die Datenverarbeitung auf dieser Website ist:<br>
        {{ \App\Models\Setting::get('site_name', 'Harry Deutscher Reiseleiter Zanzibar') }},
        E-Mail: {{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}
    </p>

    <h2>2. Erhebung und Verarbeitung von Daten</h2>
    <p>
        Wir verarbeiten personenbezogene Daten, die Sie uns über Kontakt-, Buchungs- oder
        Newsletter-Formulare freiwillig zur Verfügung stellen, ausschließlich zum Zweck der
        Bearbeitung Ihrer Anfrage bzw. Buchung.
    </p>

    {{-- Section 3 is generated from the same configuration as section 4, so
         the two can no longer contradict each other. Previously this paragraph
         announced analytics and marketing cookies while section 4 stated that
         no such services were in use. --}}
    @php
        $trackingKeys = ['ga4_id','gtm_id','google_ads_id','meta_pixel_id','ms_clarity_id','tiktok_pixel_id','pinterest_tag_id'];
        $trackingActive = collect($trackingKeys)
            ->contains(fn ($k) => trim((string) \App\Models\Setting::get($k, '')) !== '');
    @endphp

    <h2>3. Cookies</h2>
    @if ($trackingActive)
        <p>
            Diese Website verwendet technisch notwendige Cookies und &ndash; ausschließlich mit Ihrer
            Einwilligung &ndash; Analyse- und Marketing-Cookies. Welche Dienste konkret eingesetzt werden,
            finden Sie in Abschnitt 4. Details finden Sie in unserer
            <a href="{{ route('legal.cookies') }}" class="underline" style="color:var(--zanzibar-primary);">Cookie-Richtlinie</a>.
        </p>
    @else
        <p>
            Diese Website verwendet derzeit ausschließlich technisch notwendige Cookies.
            Analyse- oder Marketing-Cookies werden derzeit nicht eingesetzt. Details finden Sie in unserer
            <a href="{{ route('legal.cookies') }}" class="underline" style="color:var(--zanzibar-primary);">Cookie-Richtlinie</a>.
        </p>
    @endif

    {{--
        Point 34 of the audit: the privacy policy must describe the tools that
        are ACTUALLY installed, not a generic list. The site loads each service
        only when its ID is configured in the admin panel, so the list below is
        generated from that same configuration. Naming a tool here that is not
        running (or running one that is not named) is a real compliance problem,
        and this keeps the two in lock-step automatically.
    --}}
    @php
        $activeTools = array_filter([
            'ga4_id'           => 'Google Analytics 4 (Google Ireland Limited)',
            'gtm_id'           => 'Google Tag Manager (Google Ireland Limited)',
            'google_ads_id'    => 'Google Ads inkl. Conversion-Messung (Google Ireland Limited)',
            'meta_pixel_id'    => 'Meta Pixel (Meta Platforms Ireland Limited)',
            'ms_clarity_id'    => 'Microsoft Clarity (Microsoft Ireland Operations Limited)',
            'tiktok_pixel_id'  => 'TikTok Pixel (TikTok Information Technologies UK Limited)',
            'pinterest_tag_id' => 'Pinterest Tag (Pinterest Europe Limited)',
        ], fn ($label, $key) => trim((string) \App\Models\Setting::get($key, '')) !== '', ARRAY_FILTER_USE_BOTH);
    @endphp

    <h2>4. Analyse- und Marketing-Dienste</h2>
    @if (count($activeTools) > 0)
        <p>
            Sofern Sie Ihre Einwilligung erteilt haben, setzen wir die folgenden Dienste ein, um unser
            Angebot zu verbessern und die Wirksamkeit unserer Werbung zu messen:
        </p>
        <ul>
            @foreach ($activeTools as $tool)
                <li>{{ $tool }}</li>
            @endforeach
        </ul>
        <p>
            Diese Dienste setzen Cookies und können Daten auch auf Servern außerhalb der Europäischen
            Union verarbeiten. Die Verarbeitung erfolgt ausschließlich auf Grundlage Ihrer Einwilligung
            nach Art. 6 Abs. 1 lit. a DSGVO. Ohne Ihre Einwilligung werden diese Dienste nicht geladen.
            Sie können Ihre Einwilligung jederzeit über die Cookie-Einstellungen widerrufen.
        </p>
    @else
        <p>
            Wir setzen derzeit <strong>keine</strong> Analyse-, Tracking- oder Marketing-Dienste ein.
            Es werden ausschließlich technisch notwendige Cookies verwendet, die für den Betrieb der
            Website erforderlich sind. Ein Tracking Ihres Verhaltens über mehrere Websites hinweg
            findet nicht statt.
        </p>
    @endif

    <h2>5. Ihre Rechte</h2>
    <p>
        Sie haben jederzeit das Recht auf Auskunft, Berichtigung, Löschung und Einschränkung der
        Verarbeitung Ihrer personenbezogenen Daten sowie ein Widerspruchsrecht gegen die
        Verarbeitung. Wenden Sie sich hierzu an {{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}.
    </p>

    <h2>6. Speicherdauer</h2>
    <p>
        Wir speichern personenbezogene Daten nur so lange, wie es für die jeweiligen Zwecke
        erforderlich ist oder gesetzliche Aufbewahrungspflichten dies vorschreiben.
    </p>
    {{-- Internal note (not rendered): this text should be reviewed by a
         German lawyer. The previous customer-facing "Diese Vorlage ersetzt
         keine Rechtsberatung" disclaimer has been removed - visitors must
         never see developer or template instructions. --}}
</x-legal-page>
@endsection
