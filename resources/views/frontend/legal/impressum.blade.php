@extends('layouts.frontend')

@php
    $title = 'Impressum';
    $description = 'Impressum und Anbieterkennzeichnung gemäß § 5 TMG.';
    $robots = 'noindex, follow';
@endphp

@section('content')
<x-legal-page title="Impressum">
    {{--
        No placeholder text is rendered to visitors. Fields that require real
        company data (registered address, VAT/registration number, named
        representative) are only shown once the corresponding setting is filled
        in via the admin panel. An empty section is omitted entirely rather than
        displaying "[Straße, Hausnummer]" to a customer.
    --}}
    @php
        $impAddress  = trim((string) \App\Models\Setting::get('legal_address', ''));
        $impRep      = trim((string) \App\Models\Setting::get('legal_representative', ''));
        $impVat      = trim((string) \App\Models\Setting::get('legal_vat_id', ''));
        $impPhone    = trim((string) \App\Models\Setting::get('contact_phone', ''));
        $impEmail    = trim((string) \App\Models\Setting::get('contact_email', ''));
    @endphp

    <p>
        <strong>Harry Deutscher Reiseleiter Sansibar</strong><br>
        @if ($impAddress){!! nl2br(e($impAddress)) !!}<br>@endif
        Sansibar, Tansania
    </p>

    <h2>Kontakt</h2>
    <p>
        @if ($impPhone)Telefon: {{ $impPhone }}<br>@endif
        @if ($impEmail)E-Mail: {{ $impEmail }}@endif
    </p>

    @if ($impRep)
        <h2>Vertreten durch</h2>
        <p>{{ $impRep }}</p>
    @endif

    @if ($impVat)
        <h2>Umsatzsteuer-ID / Geschäftsregister</h2>
        <p>{{ $impVat }}</p>
    @endif

    <h2>Verantwortlich für den Inhalt</h2>
    <p>Harry Deutscher Reiseleiter Sansibar, Sansibar, Tansania</p>

    {{-- The EU Online Dispute Resolution platform has been discontinued, so the
         reference to it was removed. No replacement body is named because that
         requirement has not been verified for this business. --}}
    <h2>Streitschlichtung</h2>
    <p>
        Wir sind nicht verpflichtet und nicht bereit, an einem Streitbeilegungsverfahren vor einer
        Verbraucherschlichtungsstelle teilzunehmen.
    </p>
</x-legal-page>
@endsection
