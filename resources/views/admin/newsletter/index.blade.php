@extends('layouts.admin')

@section('title', 'Newsletter')
@section('page-title', 'Newsletter-Abonnenten')

@section('content')
<div class="mb-4 grid grid-cols-3 gap-4">
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Gesamt</div><div class="text-xl font-bold">{{ $stats['total'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Aktiv</div><div class="text-xl font-bold text-emerald-600">{{ $stats['active'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Abgemeldet</div><div class="text-xl font-bold text-slate-400">{{ $stats['unsubscribed'] }}</div></div>
</div>

<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="E-Mail suchen…"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
        <button type="submit" class="rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">Suchen</button>
    </form>
    <a href="{{ route('admin.newsletter.export') }}" class="rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
        <i class="fa-solid fa-file-csv mr-1"></i> CSV exportieren
    </a>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3">E-Mail</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Sprache</th>
                <th class="px-4 py-3">Angemeldet</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($subscribers as $subscriber)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="px-4 py-2 font-medium text-slate-700">{{ $subscriber->email }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ $subscriber->name ?: '—' }}</td>
                    <td class="px-4 py-2 text-slate-500 uppercase">{{ $subscriber->locale ?: '—' }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ optional($subscriber->subscribed_at)->format('d.m.Y') ?? '—' }}</td>
                    <td class="px-4 py-2">
                        @if ($subscriber->unsubscribed_at)
                            <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-500">Abgemeldet</span>
                        @else
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Aktiv</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Keine Abonnenten gefunden.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $subscribers->links() }}</div>
@endsection
