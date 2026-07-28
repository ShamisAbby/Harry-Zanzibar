@extends('layouts.admin')

@section('title', 'Buchungen')
@section('page-title', 'Buchungen')

@section('content')
<div class="mb-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Gesamt</div><div class="text-xl font-bold">{{ $stats['total'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Offen</div><div class="text-xl font-bold text-amber-600">{{ $stats['pending'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Bestätigt</div><div class="text-xl font-bold text-emerald-600">{{ $stats['confirmed'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Abgeschlossen</div><div class="text-xl font-bold text-blue-600">{{ $stats['completed'] }}</div></div>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Referenz, Name oder E-Mail…"
           class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Alle Status</option>
        @foreach (['pending' => 'Offen', 'confirmed' => 'Bestätigt', 'completed' => 'Abgeschlossen', 'cancelled' => 'Storniert'] as $value => $label)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="source" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Alle Quellen</option>
        @foreach (['website' => 'Website', 'whatsapp' => 'WhatsApp', 'phone' => 'Telefon', 'email' => 'E-Mail'] as $value => $label)
            <option value="{{ $value }}" @selected(request('source') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">Filtern</button>
</form>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3">Referenz</th>
                <th class="px-4 py-3">Kunde</th>
                <th class="px-4 py-3">Tour</th>
                <th class="px-4 py-3">Datum</th>
                <th class="px-4 py-3">Preis</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aktionen</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="px-4 py-2 font-medium text-slate-700">{{ $booking->reference }}</td>
                    <td class="px-4 py-2">{{ $booking->customer_name }}<div class="text-xs text-slate-400">{{ $booking->customer_email }}</div></td>
                    <td class="px-4 py-2 text-slate-500">{{ $booking->tour?->title ?? '—' }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ optional($booking->preferred_date)->format('d.m.Y') ?? '—' }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ $booking->total_price ? number_format($booking->total_price, 0).' €' : '—' }}</td>
                    <td class="px-4 py-2">@include('admin.partials.status-badge', ['status' => $booking->status])</td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="mr-2 text-[var(--zanzibar-primary)] hover:underline"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('admin.bookings.pdf', $booking) }}" class="text-slate-500 hover:underline"><i class="fa-solid fa-file-pdf"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Keine Buchungen gefunden.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $bookings->links() }}</div>
@endsection
