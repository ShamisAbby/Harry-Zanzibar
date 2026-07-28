@extends('layouts.admin')

@section('title', 'Anfragen')
@section('page-title', 'Anfragen (verborgener Preis)')

@section('content')
<div class="mb-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Gesamt</div><div class="text-xl font-bold">{{ $stats['total'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Offen</div><div class="text-xl font-bold text-amber-600">{{ $stats['pending'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Kontaktiert</div><div class="text-xl font-bold text-blue-600">{{ $stats['contacted'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Konvertiert</div><div class="text-xl font-bold text-emerald-600">{{ $stats['converted'] }}</div></div>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Referenz, Name oder E-Mail…"
           class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Alle Status</option>
        @foreach (['pending' => 'Offen', 'contacted' => 'Kontaktiert', 'converted' => 'Konvertiert', 'closed' => 'Geschlossen'] as $value => $label)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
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
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aktionen</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($enquiries as $enquiry)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="px-4 py-2 font-medium text-slate-700">{{ $enquiry->reference }}</td>
                    <td class="px-4 py-2">{{ $enquiry->customer_name }}<div class="text-xs text-slate-400">{{ $enquiry->customer_email }}</div></td>
                    <td class="px-4 py-2 text-slate-500">{{ $enquiry->tour?->title ?? '—' }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ optional($enquiry->preferred_date)->format('d.m.Y') ?? '—' }}</td>
                    <td class="px-4 py-2">@include('admin.partials.status-badge', ['status' => $enquiry->status])</td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="text-[var(--zanzibar-primary)] hover:underline"><i class="fa-solid fa-eye"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Keine Anfragen gefunden.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $enquiries->links() }}</div>
@endsection
