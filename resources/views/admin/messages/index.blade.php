@extends('layouts.admin')

@section('title', 'Messages')
@section('page-title', 'Kontaktnachrichten')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
            <option value="">All messages</option>
            <option value="unread" @selected(request('status') === 'unread')>Unread</option>
            <option value="read" @selected(request('status') === 'read')>Read</option>
        </select>
    </form>
    <p class="text-sm text-slate-500">{{ $unreadCount }} ungelesen</p>
</div>

@include('admin.partials.bulk-delete', ['action' => route('admin.messages.bulk-destroy'), 'noun' => 'Nachrichten'])

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3" style="width:36px;"><input type="checkbox" class="bd-check" data-bulk-all title="Alle auswählen"></th>
                <th class="px-4 py-3">Sender</th>
                <th class="px-4 py-3">Subject</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($messages as $message)
                <tr class="border-b border-slate-50 hover:bg-slate-50 {{ $message->is_read ? '' : 'bg-slate-50/60 font-semibold' }}">
                    <td class="px-4 py-2"><input type="checkbox" class="bd-check" data-bulk-item name="ids[]" value="{{ $message->id }}" form="bulk-delete-form"></td>
                    <td class="px-4 py-2 text-slate-700">{{ $message->name }}<div class="text-xs font-normal text-slate-400">{{ $message->email }}</div></td>
                    <td class="px-4 py-2 text-slate-600">{{ $message->subject ?: '(kein Subject)' }}</td>
                    <td class="px-4 py-2 font-normal text-slate-400">{{ $message->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-4 py-2">
                        @if ($message->is_read)
                            <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-500">Read</span>
                        @else
                            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">Unread</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-right font-normal">
                        <a href="{{ route('admin.messages.show', $message) }}" class="text-[var(--zanzibar-primary)] hover:underline"><i class="fa-solid fa-eye"></i></a>
                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="bd-row-del" data-confirm-title="Nachricht löschen?" data-confirm="Die Nachricht von {{ $message->name }} ({{ $message->email }}) wird endgültig gelöscht.">@csrf @method('DELETE')<button type="submit" title="Löschen"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No messages found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $messages->links() }}</div>
@endsection
