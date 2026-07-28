@extends('layouts.admin')

@section('title', 'Nachricht von '.$contactMessage->name)
@section('page-title', 'Nachricht ansehen')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.messages.index') }}" class="text-sm text-slate-500 hover:underline"><i class="fa-solid fa-arrow-left mr-1"></i> Zurück zur Übersicht</a>
</div>

<div class="max-w-2xl rounded-xl bg-white p-5 shadow-sm">
    <dl class="mb-4 grid grid-cols-2 gap-3 text-sm">
        <div><dt class="text-slate-400">Name</dt><dd class="font-medium">{{ $contactMessage->name }}</dd></div>
        <div><dt class="text-slate-400">E-Mail</dt><dd class="font-medium">{{ $contactMessage->email }}</dd></div>
        <div><dt class="text-slate-400">Betreff</dt><dd class="font-medium">{{ $contactMessage->subject ?: '—' }}</dd></div>
        <div><dt class="text-slate-400">Empfangen</dt><dd class="font-medium">{{ $contactMessage->created_at->format('d.m.Y H:i') }}</dd></div>
    </dl>
    <div class="border-t border-slate-100 pt-4">
        <dt class="mb-1 text-slate-400">Nachricht</dt>
        <dd class="whitespace-pre-line text-sm text-slate-700">{{ $contactMessage->message }}</dd>
    </div>
    <div class="mt-5 border-t border-slate-100 pt-4">
        <a href="mailto:{{ $contactMessage->email }}" class="rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">
            <i class="fa-solid fa-reply mr-1"></i> Per E-Mail antworten
        </a>
    </div>
</div>
@endsection
