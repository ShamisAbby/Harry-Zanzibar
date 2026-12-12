@extends('layouts.admin')

@section('title', 'Message from '.$contactMessage->name)
@section('page-title', 'View message')

@section('content')
<div class="mb-4" style="display:flex;align-items:center;justify-content:space-between;gap:12px;max-width:42rem;">
    <a href="{{ route('admin.messages.index') }}" class="text-sm text-slate-500 hover:underline"><i class="fa-solid fa-arrow-left mr-1"></i> Back to list</a>
    <form action="{{ route('admin.messages.destroy', $contactMessage) }}" method="POST" style="display:inline;" data-confirm-title="Nachricht löschen?" data-confirm="Die Nachricht von {{ $contactMessage->name }} wird endgültig gelöscht.">
        @csrf @method('DELETE')
        <button type="submit" style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:9px;font-size:13px;font-weight:600;background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;cursor:pointer;"><i class="fa-solid fa-trash"></i> Löschen</button>
    </form>
</div>

<div class="max-w-2xl rounded-xl bg-white p-5 shadow-sm">
    <dl class="mb-4 grid grid-cols-2 gap-3 text-sm">
        <div><dt class="text-slate-400">Name</dt><dd class="font-medium">{{ $contactMessage->name }}</dd></div>
        <div><dt class="text-slate-400">E-Mail</dt><dd class="font-medium">{{ $contactMessage->email }}</dd></div>
        <div><dt class="text-slate-400">Subject</dt><dd class="font-medium">{{ $contactMessage->subject ?: '—' }}</dd></div>
        <div><dt class="text-slate-400">Received</dt><dd class="font-medium">{{ $contactMessage->created_at->format('d M Y, H:i') }}</dd></div>
    </dl>
    <div class="border-t border-slate-100 pt-4">
        <dt class="mb-1 text-slate-400">Message</dt>
        <dd class="whitespace-pre-line text-sm text-slate-700">{{ $contactMessage->message }}</dd>
    </div>
    <div class="mt-5 border-t border-slate-100 pt-4">
        <a href="mailto:{{ $contactMessage->email }}" class="rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">
            <i class="fa-solid fa-reply mr-1"></i> Reply by email
        </a>
    </div>
</div>
@endsection
