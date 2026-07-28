@extends('layouts.admin')

@section('title', 'Nachrichten')
@section('page-title', 'Kontaktnachrichten')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
            <option value="">Alle Nachrichten</option>
            <option value="unread" @selected(request('status') === 'unread')>Ungelesen</option>
            <option value="read" @selected(request('status') === 'read')>Gelesen</option>
        </select>
    </form>
    <p class="text-sm text-slate-500">{{ $unreadCount }} ungelesen</p>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3">Absender</th>
                <th class="px-4 py-3">Betreff</th>
                <th class="px-4 py-3">Datum</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aktionen</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($messages as $message)
                <tr class="border-b border-slate-50 hover:bg-slate-50 {{ $message->is_read ? '' : 'bg-slate-50/60 font-semibold' }}">
                    <td class="px-4 py-2 text-slate-700">{{ $message->name }}<div class="text-xs font-normal text-slate-400">{{ $message->email }}</div></td>
                    <td class="px-4 py-2 text-slate-600">{{ $message->subject ?: '(kein Betreff)' }}</td>
                    <td class="px-4 py-2 font-normal text-slate-400">{{ $message->created_at->format('d.m.Y H:i') }}</td>
                    <td class="px-4 py-2">
                        @if ($message->is_read)
                            <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-500">Gelesen</span>
                        @else
                            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">Ungelesen</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-right font-normal">
                        <a href="{{ route('admin.messages.show', $message) }}" class="text-[var(--zanzibar-primary)] hover:underline"><i class="fa-solid fa-eye"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Keine Nachrichten gefunden.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $messages->links() }}</div>
@endsection
