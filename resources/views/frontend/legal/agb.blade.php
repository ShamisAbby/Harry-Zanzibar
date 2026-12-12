@extends('layouts.frontend')

@php
    $title = 'AGB';
    $description = 'Allgemeine Geschäftsbedingungen für Buchungen bei Harry Sansibar.';
    $robots = 'noindex, follow';
@endphp

@section('content')
<x-legal-page title="Allgemeine Geschäftsbedingungen" updatedAt="Juli 2026">
    <h2>1. Geltungsbereich</h2>
    <p>
        Diese Allgemeinen Geschäftsbedingungen gelten für alle Buchungen von Touren, Ausflügen und
        Reiseleistungen über {{ \App\Models\Setting::get('site_name', 'Harry Deutscher Reiseleiter Zanzibar') }}.
    </p>

    <h2>2. Buchung und Anfrage</h2>
    <p>
        Eine Buchungsanfrage über unsere Website stellt ein unverbindliches Angebot dar. Der
        Vertrag kommt erst mit unserer persönlichen Bestätigung (per E-Mail oder WhatsApp) zustande.
    </p>

    <h2>3. Zahlung</h2>
    <p>
        Die Zahlungsbedingungen werden dem Gast vor der Buchung schriftlich mitgeteilt.
    </p>

    <h2>4. Stornierung</h2>
    <p>
        Die jeweiligen Stornierungsbedingungen werden dem Gast vor der verbindlichen Buchung
        mitgeteilt und hängen von der gebuchten Leistung ab.
    </p>

    <h2>5. Haftung</h2>
    <p>
        Die Teilnahme an Touren erfolgt auf eigene Verantwortung. Wir empfehlen den Abschluss einer
        Reise- und Unfallversicherung für Ihren Aufenthalt.
    </p>

    <h2>6. Anwendbares Recht</h2>
    <p>Es gilt das Recht der Vereinigten Republik Tansania.</p>
    {{-- Internal note (not rendered): this text should be reviewed by a
         German lawyer. The previous customer-facing "Diese Vorlage ersetzt
         keine Rechtsberatung" disclaimer has been removed - visitors must
         never see developer or template instructions. --}}
</x-legal-page>
@endsection
