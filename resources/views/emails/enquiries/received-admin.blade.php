<x-mail::message>
# Neue Anfrage: {{ $enquiry->reference }}

<x-mail::panel>
**Kunde:** {{ $enquiry->customer_name }}<br>
**E-Mail:** {{ $enquiry->customer_email }}<br>
@if ($enquiry->customer_phone)
**Telefon:** {{ $enquiry->customer_phone }}<br>
@endif
@if ($enquiry->tour)
**Tour:** {{ $enquiry->tour->title }}<br>
@endif
@if ($enquiry->preferred_date)
**Wunschdatum:** {{ $enquiry->preferred_date->format('d.m.Y') }}<br>
@endif
@if ($enquiry->travelers_count)
**Personen:** {{ $enquiry->travelers_count }}<br>
@endif
</x-mail::panel>

@if ($enquiry->message)
**Nachricht:**

{{ $enquiry->message }}
@endif

<x-mail::button :url="config('app.url') . '/admin/enquiries/' . $enquiry->id">
Anfrage im Adminbereich öffnen
</x-mail::button>
</x-mail::message>
