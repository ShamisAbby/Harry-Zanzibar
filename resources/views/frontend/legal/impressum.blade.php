@extends('layouts.frontend')

@php
    $title = 'Impressum';
    $description = 'Impressum und Anbieterkennzeichnung gemäß § 5 TMG.';
    $robots = 'noindex, follow';
@endphp

@section('content')
<x-legal-page title="Impressum">
    <p>
        <strong>[PLATZHALTER &ndash; bitte durch die tatsächliche Firmierung ersetzen]</strong><br>
        Harry Deutscher Reiseleiter Sansibar<br>
        [Straße, Hausnummer]<br>
        Nungwi, Sansibar, Tansania
    </p>

    <h2>Kontakt</h2>
    <p>
        Telefon: {{ \App\Models\Setting::get('contact_phone', '+255 628 256 724') }}<br>
        E-Mail: {{ \App\Models\Setting::get('contact_email', 'harrisonharuna7@gmail.com') }}
    </p>

    <h2>Vertreten durch</h2>
    <p>[Name der verantwortlichen Person / Geschäftsführung]</p>

    <h2>Umsatzsteuer-ID / Geschäftsregister</h2>
    <p>[Falls zutreffend: Umsatzsteuer-Identifikationsnummer bzw. tansanische Gewerbe-/Handelsregisternummer einfügen]</p>

    <h2>Verantwortlich für den Inhalt nach § 55 Abs. 2 RStV</h2>
    <p>[Name, Anschrift wie oben]</p>

    <h2>Streitschlichtung</h2>
    <p>
        Die Europäische Kommission stellt eine Plattform zur Online-Streitbeilegung (OS) bereit.
        Wir sind nicht verpflichtet und nicht bereit, an einem Streitbeilegungsverfahren vor einer
        Verbraucherschlichtungsstelle teilzunehmen.
    </p>

    <p class="mt-8 text-xs text-[#0F172A]/50">
        Hinweis: Diese Seite enthält Platzhalter, die vor Veröffentlichung durch die rechtlich korrekten
        Angaben des Unternehmens ersetzt werden müssen.
    </p>
</x-legal-page>
@endsection
